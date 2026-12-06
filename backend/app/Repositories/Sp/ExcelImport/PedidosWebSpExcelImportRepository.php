<?php

namespace App\Repositories\Sp\ExcelImport;

use App\Models\PqExcelProceso;
use Illuminate\Support\Facades\DB;
use PaqSuite\LaravelCore\ExcelImport\Contracts\ExcelImportRepository;
use PaqSuite\LaravelCore\ExcelImport\Dto\ExcelImportBatch;
use PaqSuite\LaravelCore\ExcelImport\Dto\ExcelImportColumn;
use PaqSuite\LaravelCore\ExcelImport\Dto\ExcelImportProcess;
use PaqSuite\LaravelCore\ExcelImport\Dto\ExcelImportRowError;
use PaqSuite\LaravelCore\ExcelImport\Dto\RowValidationResult;
use PaqSuite\LaravelCore\Parametros\Contracts\ParametroRepository;

/**
 * Adapter GEN-14 (CC #38): staging en pq_excel_batches*; catálogo legacy pq_excel_procesos(_campos).
 */
final class PedidosWebSpExcelImportRepository implements ExcelImportRepository
{
    public function __construct(private readonly ParametroRepository $parametros)
    {
    }

    /**
     * Modelo legacy con relación `campos` para servicios estructurales del host (GEN-14).
     */
    public function findActiveProcesoWithCampos(string $processCode): ?PqExcelProceso
    {
        return PqExcelProceso::query()
            ->where('codigo_proceso', $processCode)
            ->where('activo', true)
            ->with([
                'campos' => static fn ($query) => $query
                    ->where('activo', true)
                    ->orderBy('orden_campo'),
            ])
            ->first();
    }

    /**
     * @return array{valid: int, invalid: int}
     */
    public function countStagedRowsByValidity(string $batchId): array
    {
        $valid = (int) DB::table('pq_excel_batch_rows')
            ->where('batch_id', $batchId)
            ->where('is_valid', true)
            ->count();
        $invalid = (int) DB::table('pq_excel_batch_rows')
            ->where('batch_id', $batchId)
            ->where('is_valid', false)
            ->count();

        return ['valid' => $valid, 'invalid' => $invalid];
    }

    public function findProcess(string $processCode): ?ExcelImportProcess
    {
        $proceso = DB::table('pq_excel_procesos')->where('codigo_proceso', $processCode)->first();
        if ($proceso === null || ! (bool) ($proceso->activo ?? true)) {
            return null;
        }

        $procesoId = (int) $proceso->id;
        $columns = DB::table('pq_excel_procesos_campos')
            ->where('id_proceso', $procesoId)
            ->where('activo', true)
            ->orderBy('orden_campo')
            ->orderBy('id')
            ->get()
            ->map(function ($column) use ($processCode): ExcelImportColumn {
                $interno = (string) $column->nombre_campo_interno;

                return new ExcelImportColumn(
                    $interno,
                    (string) $column->nombre_columna_excel,
                    $this->mapDataType((string) $column->tipo_dato),
                    (bool) $column->es_columna_obligatoria_estructural,
                    'excelImport.column.'.$processCode.'.'.$this->captionSuffix($interno),
                    null,
                    isset($column->cantidad_decimales) ? (int) $column->cantidad_decimales : null,
                );
            })
            ->all();

        $booleanFormat = match ((string) ($proceso->formato_booleano_plantilla ?? '0_1')) {
            'verdadero_falso' => ExcelImportProcess::BOOLEAN_FORMAT_VERDADERO_FALSO,
            default => ExcelImportProcess::BOOLEAN_FORMAT_0_1,
        };

        return new ExcelImportProcess(
            (string) $proceso->codigo_proceso,
            (string) ($proceso->procedimiento_host ?? ''),
            (bool) ($proceso->permite_procesamiento_parcial ?? false),
            $columns,
            $proceso->nombre_hoja_default,
            $proceso->handler_backend,
            true,
            $booleanFormat,
        );
    }

    public function parameter(string $program, string $key): string|int|null
    {
        if ($program === 'ExcelImport' && $key === 'ExcelImportEnabled') {
            return (bool) config('paqsuite_mvp.excelImportEnabled') ? 'S' : 'N';
        }

        $row = $this->parametros->get($program, $key);
        if ($row === null) {
            return null;
        }

        $valor = $row['valor'] ?? $row['valorInt'] ?? null;

        if (is_int($valor)) {
            return $valor;
        }
        if (is_string($valor) || is_numeric($valor)) {
            return is_numeric($valor) && ! is_string($valor) ? (int) $valor : (string) $valor;
        }

        return null;
    }

    public function createBatch(ExcelImportBatch $batch): void
    {
        DB::table('pq_excel_batches')->insert([
            'id' => $batch->batchId,
            'process_code' => $batch->processCode,
            'company_id' => $batch->companyId === null ? null : (int) $batch->companyId,
            'created_by_user_id' => (int) $batch->createdByUserId,
            'status' => $batch->status,
            'mode' => $batch->mode,
            'sheet_name' => $batch->sheetName,
            'original_file_name' => $batch->fileName,
            'file_size_bytes' => $batch->fileSizeBytes,
            'total_rows' => $batch->totalRows,
            'valid_rows' => $batch->validRows,
            'error_rows' => $batch->errorRows,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function findBatch(string $batchId, int|string|null $companyId): ?ExcelImportBatch
    {
        $row = $this->findBatchRow($batchId, $companyId);

        return $row === null ? null : $this->toBatchDto($row);
    }

    public function stageRow(string $batchId, int $rowNumber, array $raw, RowValidationResult $validation): void
    {
        DB::table('pq_excel_batch_rows')->insert([
            'batch_id' => $batchId,
            'row_number' => $rowNumber,
            'raw_json' => json_encode($raw, JSON_UNESCAPED_UNICODE),
            'normalized_json' => json_encode($validation->normalized, JSON_UNESCAPED_UNICODE),
            'is_valid' => $validation->isValid(),
            'created_at' => now(),
        ]);

        foreach ($validation->errors as $error) {
            DB::table('pq_excel_batch_row_errors')->insert([
                'batch_id' => $batchId,
                'row_number' => $error->rowNumber,
                'column_key' => $error->column,
                'message_key' => $error->messageKey,
                'params_json' => $error->params === [] ? null : json_encode($error->params, JSON_UNESCAPED_UNICODE),
                'created_at' => now(),
            ]);
        }
    }

    public function transition(string $batchId, string $expectedStatus, string $status, array $fields = []): bool
    {
        $map = [
            'totalRows' => 'total_rows',
            'validRows' => 'valid_rows',
            'errorRows' => 'error_rows',
            'processedRows' => 'processed_rows',
            'failedRows' => 'failed_rows',
            'mode' => 'mode',
            'sheetName' => 'sheet_name',
            'messageKey' => 'message_key',
            'validatedAt' => 'validated_at',
            'processedAt' => 'processed_at',
        ];

        $values = ['status' => $status, 'updated_at' => now()];

        foreach ($map as $key => $column) {
            if (! array_key_exists($key, $fields)) {
                continue;
            }
            $value = $fields[$key];
            $values[$column] = $value instanceof \DateTimeInterface
                ? $value->format('Y-m-d H:i:s')
                : $value;
        }

        if (array_key_exists('resultPayload', $fields)) {
            $values['result_payload_json'] = json_encode($fields['resultPayload'], JSON_UNESCAPED_UNICODE);
        }

        return DB::table('pq_excel_batches')
            ->where('id', $batchId)
            ->where('status', $expectedStatus)
            ->update($values) > 0;
    }

    public function errors(string $batchId, int $page, int $pageSize): array
    {
        return DB::table('pq_excel_batch_row_errors')
            ->where('batch_id', $batchId)
            ->orderBy('row_number')
            ->orderBy('id')
            ->forPage($page, $pageSize)
            ->get()
            ->map(static function ($row): ExcelImportRowError {
                $params = json_decode((string) ($row->params_json ?? '[]'), true);

                return new ExcelImportRowError(
                    (int) $row->row_number,
                    (string) $row->column_key,
                    (string) $row->message_key,
                    is_array($params) ? $params : [],
                );
            })
            ->all();
    }

    public function errorsCount(string $batchId): int
    {
        return (int) DB::table('pq_excel_batch_row_errors')->where('batch_id', $batchId)->count();
    }

    /**
     * @return list<array{rowNumber: int, normalized: array<string, mixed>}>
     */
    /**
     * @return list<array{rowNumber: int, isValid: bool, normalized: array<string, mixed>}>
     */
    public function allStagedRows(string $batchId): array
    {
        return DB::table('pq_excel_batch_rows')
            ->where('batch_id', $batchId)
            ->orderBy('row_number')
            ->get()
            ->map(static function ($row): array {
                $normalized = json_decode((string) ($row->normalized_json ?? '{}'), true);

                return [
                    'rowNumber' => (int) $row->row_number,
                    'isValid' => (bool) $row->is_valid,
                    'normalized' => is_array($normalized) ? $normalized : [],
                ];
            })
            ->all();
    }

    /**
     * @param list<ExcelImportRowError> $errors
     * @param array<string, mixed> $normalized
     */
    public function invalidateRow(string $batchId, int $rowNumber, array $errors, array $normalized): void
    {
        DB::table('pq_excel_batch_rows')
            ->where('batch_id', $batchId)
            ->where('row_number', $rowNumber)
            ->update([
                'is_valid' => false,
                'normalized_json' => json_encode($normalized, JSON_UNESCAPED_UNICODE),
            ]);

        foreach ($errors as $error) {
            DB::table('pq_excel_batch_row_errors')->insert([
                'batch_id' => $batchId,
                'row_number' => $error->rowNumber,
                'column_key' => $error->column,
                'message_key' => $error->messageKey,
                'params_json' => $error->params === [] ? null : json_encode($error->params, JSON_UNESCAPED_UNICODE),
                'created_at' => now(),
            ]);
        }
    }

    public function refreshBatchRowCounts(string $batchId): void
    {
        $valid = (int) DB::table('pq_excel_batch_rows')
            ->where('batch_id', $batchId)
            ->where('is_valid', true)
            ->count();
        $total = (int) DB::table('pq_excel_batch_rows')
            ->where('batch_id', $batchId)
            ->count();
        $errors = max(0, $total - $valid);

        DB::table('pq_excel_batches')
            ->where('id', $batchId)
            ->update([
                'valid_rows' => $valid,
                'error_rows' => $errors,
                'updated_at' => now(),
            ]);
    }

    public function validRows(string $batchId): array
    {
        return DB::table('pq_excel_batch_rows')
            ->where('batch_id', $batchId)
            ->where('is_valid', true)
            ->orderBy('row_number')
            ->get()
            ->map(static function ($row): array {
                $normalized = json_decode((string) ($row->normalized_json ?? '{}'), true);

                return [
                    'rowNumber' => (int) $row->row_number,
                    'normalized' => is_array($normalized) ? $normalized : [],
                ];
            })
            ->all();
    }

    public function purgeStaging(int $olderThanDays): int
    {
        $threshold = now()->subDays(max(1, $olderThanDays));
        $batches = DB::table('pq_excel_batches')->where('created_at', '<', $threshold)->get();
        if ($batches->isEmpty()) {
            return 0;
        }

        $purged = 0;
        $abandoned = ['validated', 'invalid', 'validating', 'cancelled'];

        foreach ($batches as $batch) {
            $batchId = (string) $batch->id;
            DB::table('pq_excel_batch_row_errors')->where('batch_id', $batchId)->delete();
            DB::table('pq_excel_batch_rows')->where('batch_id', $batchId)->delete();
            $purged++;

            if (
                in_array((string) $batch->status, $abandoned, true)
                && $batch->processed_at === null
            ) {
                DB::table('pq_excel_batches')->where('id', $batchId)->update([
                    'status' => 'cancelled',
                    'updated_at' => now(),
                ]);
            }
        }

        return $purged;
    }

  /**
     * @return array{items: list<array<string, mixed>>, total: int}
     */
    public function listBatches(int|string|null $companyId, ?string $processCode, int $page, int $pageSize): array
    {
        $query = DB::table('pq_excel_batches');

        if ($companyId !== null) {
            $query->where('company_id', (int) $companyId);
        }

        if ($processCode !== null && $processCode !== '') {
            $query->where('process_code', $processCode);
        }

        $total = (clone $query)->count();
        $items = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->forPage($page, $pageSize)
            ->get()
            ->map(fn ($batch): array => $this->toBatchRow($batch))
            ->all();

        return ['items' => $items, 'total' => $total];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function batchRow(string $batchId, int|string|null $companyId): ?array
    {
        $row = $this->findBatchRow($batchId, $companyId);

        return $row === null ? null : $this->toBatchRow($row);
    }

    private function findBatchRow(string $batchId, int|string|null $companyId): ?object
    {
        $query = DB::table('pq_excel_batches')->where('id', $batchId);

        if ($companyId !== null) {
            $query->where(function ($q) use ($companyId): void {
                $q->where('company_id', (int) $companyId)->orWhereNull('company_id');
            });
        }

        return $query->first();
    }

    private function toBatchDto(object $row): ExcelImportBatch
    {
        return new ExcelImportBatch(
            (string) $row->id,
            (string) $row->process_code,
            $row->company_id,
            (int) $row->created_by_user_id,
            (string) $row->status,
            (int) $row->file_size_bytes,
            (int) $row->total_rows,
            (int) $row->valid_rows,
            (int) $row->error_rows,
            $row->mode,
            $row->original_file_name,
            $row->sheet_name,
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function toBatchRow(object $row): array
    {
        $process = $this->findProcess((string) $row->process_code);
        $payload = null;
        if (! empty($row->result_payload_json)) {
            $decoded = json_decode((string) $row->result_payload_json, true);
            $payload = is_array($decoded) ? $decoded : null;
        }

        return [
            'batchId' => (string) $row->id,
            'processCode' => (string) $row->process_code,
            'companyId' => $row->company_id,
            'status' => (string) $row->status,
            'mode' => $row->mode,
            'allowPartial' => $process?->allowPartial ?? false,
            'fileName' => $row->original_file_name,
            'sheetName' => $row->sheet_name,
            'fileSizeBytes' => (int) $row->file_size_bytes,
            'totalRows' => (int) $row->total_rows,
            'validRows' => (int) $row->valid_rows,
            'errorRows' => (int) $row->error_rows,
            'processedRows' => $row->processed_rows === null ? null : (int) $row->processed_rows,
            'failedRows' => $row->failed_rows === null ? null : (int) $row->failed_rows,
            'messageKey' => $row->message_key,
            'data' => $payload,
            'createdAt' => isset($row->created_at) ? (string) $row->created_at : null,
            'validatedAt' => isset($row->validated_at) ? (string) $row->validated_at : null,
            'processedAt' => isset($row->processed_at) ? (string) $row->processed_at : null,
        ];
    }

    private function mapDataType(string $tipo): string
    {
        return match ($tipo) {
            'entero' => 'int',
            'decimal' => 'decimal',
            'fecha' => 'date',
            'booleano' => 'bool',
            default => 'string',
        };
    }

    private function captionSuffix(string $interno): string
    {
        return match ($interno) {
            'cod_cliente' => 'codCliente',
            'cod_articulo' => 'codArticulo',
            'cod_condvta' => 'codCondvta',
            'cod_transpor' => 'codTranspor',
            'cod_lista' => 'codLista',
            'cod_perfil' => 'codPerfil',
            'fecha_entrega' => 'fechaEntrega',
            'bonif_renglon' => 'bonifRenglon',
            'precio_lista' => 'precioLista',
            'expreso_dire' => 'expresoDire',
            'id_de' => 'idDe',
            default => $interno,
        };
    }
}