<?php

namespace App\Services\ExcelImport\Gen;

use App\Repositories\Sp\ExcelImport\PedidosWebSpExcelImportRepository;
use App\Services\ExcelImport\ExcelColumnI18nResolver;
use PaqSuite\LaravelCore\ExcelImport\Contracts\ExcelImportAuditPort;
use PaqSuite\LaravelCore\ExcelImport\Contracts\ExcelImportRepository;
use PaqSuite\LaravelCore\ExcelImport\Contracts\ExcelWorkbookParser;
use PaqSuite\LaravelCore\ExcelImport\Dto\ExcelImportBatch;
use PaqSuite\LaravelCore\ExcelImport\Dto\ExcelImportContext;
use PaqSuite\LaravelCore\ExcelImport\Dto\RowValidationResult;
use PaqSuite\LaravelCore\ExcelImport\ExcelImportCapabilityGuard;
use PaqSuite\LaravelCore\ExcelImport\ExcelImportException;
use PaqSuite\LaravelCore\ExcelImport\ExcelImportHandlerRegistry;

/**
 * Validación GEN con encabezados i18n (host) y reglas de lote PEDIDO_INDIVIDUAL.
 */
final class PedidosWebExcelImportValidationOrchestrator
{
    public function __construct(
        private readonly ExcelImportRepository $repository,
        private readonly ExcelImportHandlerRegistry $handlers,
        private readonly ExcelWorkbookParser $parser,
        private readonly ExcelImportCapabilityGuard $guard,
        private readonly ExcelColumnI18nResolver $columnI18nResolver,
        private readonly PedidosWebGenBatchLotValidator $batchLotValidator,
        private readonly ?ExcelImportAuditPort $audit = null,
    ) {
    }

    public function validate(
        string $path,
        string $fileName,
        string $mimeType,
        string $processCode,
        int|string|null $companyId,
        int|string $userId,
        ?string $sheetName = null,
    ): ExcelImportBatch {
        $this->guard->ensureEnabled();
        $this->assertXlsx($fileName, $mimeType);

        $process = $this->repository->findProcess($processCode);
        if ($process === null || ! $process->active) {
            throw ExcelImportException::fromCode(4609);
        }

        $proceso = $this->resolveActiveProcesoWithCampos($processCode);
        if ($proceso === null) {
            throw ExcelImportException::fromCode(4609);
        }

        $campos = $proceso->campos;
        $handler = $this->handlers->resolve($processCode);
        $batchId = self::uuid();
        $fileSize = is_file($path) ? (int) filesize($path) : 0;
        $pending = new ExcelImportBatch(
            $batchId,
            $processCode,
            $companyId,
            $userId,
            'pending',
            $fileSize,
            fileName: $fileName,
            sheetName: $sheetName ?? $process->sheetName,
        );
        $this->repository->createBatch($pending);
        $this->repository->transition($batchId, 'pending', 'validating');

        try {
            $workbook = $this->parser->parse($path, $sheetName ?? $process->sheetName);
            $headerMap = $this->headerMapFromList($workbook->headers);
            if ($this->columnI18nResolver->validateStructure($processCode, $headerMap, $campos) !== null) {
                throw ExcelImportException::fromCode(4606);
            }

            $rows = array_values(array_filter(
                $workbook->rows,
                static fn (array $row): bool => array_filter(
                    $row,
                    static fn (mixed $value): bool => $value !== null && $value !== '',
                ) !== [],
            ));
            if ($rows === []) {
                throw ExcelImportException::fromCode(4606);
            }

            $validRows = 0;
            $errorRows = 0;
            $context = new ExcelImportContext(
                $processCode,
                $batchId,
                $companyId,
                $userId,
                'sync',
                $process->allowPartial,
            );

            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2;
                $handlerResult = $handler->validateRow($row, $rowNumber, $context);
                $validation = new RowValidationResult(
                    $handlerResult->normalized,
                    $handlerResult->errors,
                );
                $this->repository->stageRow($batchId, $rowNumber, $row, $validation);
                $validation->isValid() ? $validRows++ : $errorRows++;
            }

            if ($processCode === 'PEDIDO_INDIVIDUAL') {
                $this->batchLotValidator->applyPedidoIndividual($batchId);
                $counts = $this->countStagedRowsByValidity($batchId);
                $validRows = $counts['valid'];
                $errorRows = $counts['invalid'];
            }

            $fields = [
                'totalRows' => count($rows),
                'validRows' => $validRows,
                'errorRows' => $errorRows,
                'sheetName' => $workbook->sheetName,
                'validatedAt' => now(),
            ];
            $this->repository->transition($batchId, 'validating', 'validated', $fields);
            $this->audit?->record(
                'excelImport.batchValidated',
                'ok',
                $batchId,
                $companyId,
                $userId,
                ['processCode' => $processCode, ...$fields],
            );

            return new ExcelImportBatch(
                $batchId,
                $processCode,
                $companyId,
                $userId,
                'validated',
                $fileSize,
                count($rows),
                $validRows,
                $errorRows,
                fileName: $fileName,
                sheetName: $workbook->sheetName,
            );
        } catch (ExcelImportException $exception) {
            $this->repository->transition($batchId, 'validating', 'invalid');
            $this->audit?->record(
                'excelImport.batchFailed',
                'error',
                $batchId,
                $companyId,
                $userId,
                ['processCode' => $processCode],
            );
            throw $exception;
        } catch (\Throwable) {
            $this->repository->transition($batchId, 'validating', 'invalid');
            throw ExcelImportException::fromCode(4606);
        }
    }

    private function resolveActiveProcesoWithCampos(string $processCode): ?\App\Models\PqExcelProceso
    {
        if ($this->repository instanceof PedidosWebSpExcelImportRepository) {
            return $this->repository->findActiveProcesoWithCampos($processCode);
        }

        return null;
    }

    /**
     * @return array{valid: int, invalid: int}
     */
    private function countStagedRowsByValidity(string $batchId): array
    {
        if ($this->repository instanceof PedidosWebSpExcelImportRepository) {
            return $this->repository->countStagedRowsByValidity($batchId);
        }

        return ['valid' => 0, 'invalid' => 0];
    }

    /**
     * @param list<string> $headers
     * @return array<string, int>
     */
    private function headerMapFromList(array $headers): array
    {
        $map = [];
        foreach ($headers as $index => $header) {
            $label = trim((string) $header);
            if ($label === '') {
                continue;
            }
            if (isset($map[$label])) {
                return ['__DUPLICATE__' => 0];
            }
            $map[$label] = $index + 1;
        }

        return $map;
    }

    private function assertXlsx(string $fileName, string $mimeType): void
    {
        if (
            strtolower(pathinfo($fileName, PATHINFO_EXTENSION)) !== 'xlsx'
            || $mimeType !== 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        ) {
            throw ExcelImportException::fromCode(4605);
        }
    }

    private static function uuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        $hex = bin2hex($bytes);

        return sprintf('%s-%s-%s-%s-%s', substr($hex, 0, 8), substr($hex, 8, 4), substr($hex, 12, 4), substr($hex, 16, 4), substr($hex, 20));
    }
}