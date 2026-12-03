<?php

namespace App\Services\ExcelImport\Gen;

use App\Models\PqExcelProceso;
use App\Models\User;
use App\Repositories\Sp\ExcelImport\PedidosWebSpExcelImportRepository;
use App\Services\ExcelImport\Dto\ExcelRowError;
use App\Services\ExcelImport\PedidoIndividual\PedidoIndividualRowResolver;
use Illuminate\Support\Facades\Auth;
use PaqSuite\LaravelCore\ExcelImport\Contracts\ExcelImportHandler;
use PaqSuite\LaravelCore\ExcelImport\Dto\BatchProcessResult;
use PaqSuite\LaravelCore\ExcelImport\Dto\ExcelImportBatch;
use PaqSuite\LaravelCore\ExcelImport\Dto\ExcelImportContext;
use PaqSuite\LaravelCore\ExcelImport\Dto\ExcelImportRowError;
use PaqSuite\LaravelCore\ExcelImport\Dto\RowValidationResult;

/**
 * processCode=PEDIDO_INDIVIDUAL (GEN-14 CC #38).
 */
final class PedidoIndividualGenExcelImportHandler implements ExcelImportHandler
{
    public function __construct(
        private readonly PedidosWebSpExcelImportRepository $excelRepository,
        private readonly PedidoIndividualRowResolver $rowResolver,
        private readonly PedidosWebGenExcelStructuralRowService $structuralRowService,
    ) {
    }

    public function validateRow(array $row, int $rowNumber, ExcelImportContext $context): RowValidationResult
    {
        $process = $this->excelRepository->findProcess($context->processCode);
        if ($process === null) {
            return new RowValidationResult([], [
                new ExcelImportRowError($rowNumber, 'process', 'excelImport.error.4609'),
            ]);
        }

        $proceso = PqExcelProceso::query()
            ->where('codigo_proceso', $context->processCode)
            ->where('activo', true)
            ->first();
        if ($proceso === null) {
            return new RowValidationResult([], [
                new ExcelImportRowError($rowNumber, 'process', 'excelImport.error.4609'),
            ]);
        }

        $structural = $this->structuralRowService->normalize($proceso, $row);
        $errors = $this->mapStructuralErrors($structural['errors'], $rowNumber);
        $normalized = $structural['normalized'];
        if ($this->isEmptyRow($normalized) && $errors === []) {
            return new RowValidationResult([]);
        }

        if ($errors !== []) {
            return new RowValidationResult($normalized, $errors);
        }

        $user = $this->resolveUser();
        if ($user === null) {
            return new RowValidationResult($normalized, [
                new ExcelImportRowError($rowNumber, 'auth', 'auth.unauthenticated'),
            ]);
        }

        $businessErrors = $this->rowResolver->validateBusinessRow($normalized, $user);

        return new RowValidationResult(
            $normalized,
            array_map(
                fn (ExcelRowError $error): ExcelImportRowError => new ExcelImportRowError(
                    $rowNumber,
                    (string) ($error->nombreCampoInterno ?? 'row'),
                    $this->businessMessageKey($error),
                    $this->businessMessageParams($error),
                ),
                $businessErrors,
            ),
        );
    }

    public function processBatch(ExcelImportBatch $batch, ExcelImportContext $context): BatchProcessResult
    {
        $user = $this->resolveUser();
        if ($user === null) {
            return new BatchProcessResult('failed', $batch->totalRows, 0, $batch->validRows, messageKey: 'auth.unauthenticated');
        }

        $staged = $this->excelRepository->validRows($batch->batchId);
        $normalizedRows = array_map(static fn (array $item): array => $item['normalized'], $staged);

        if ($normalizedRows === []) {
            return new BatchProcessResult('failed', $batch->totalRows, 0, 0, messageKey: 'excelImport.process.noValidRows');
        }

        $enriched = [];
        foreach ($normalizedRows as $row) {
            $enriched[] = $this->rowResolver->enrichRow($row, $user);
        }

        return new BatchProcessResult(
            $batch->errorRows > 0 ? 'partial' : 'done',
            $batch->totalRows,
            count($enriched),
            $batch->errorRows,
            ['rows' => $enriched],
            'excelImport.processed',
        );
    }

    public function describeTemplate(ExcelImportContext $context): ?array
    {
        $process = $this->excelRepository->findProcess($context->processCode);
        $sheet = $process?->sheetName;

        return ['sheetName' => $sheet !== null && trim($sheet) !== '' ? $sheet : 'Hoja1'];
    }

    /**
     * @param array<string, mixed> $row
     */
    private function isEmptyRow(array $row): bool
    {
        foreach ($row as $value) {
            if ($value !== null && $value !== '') {
                return false;
            }
        }

        return true;
    }

    /**
     * @param list<ExcelRowError> $errors
     * @return list<ExcelImportRowError>
     */
    private function mapStructuralErrors(array $errors, int $rowNumber): array
    {
        return array_map(
            static fn (ExcelRowError $error): ExcelImportRowError => new ExcelImportRowError(
                $rowNumber,
                (string) ($error->nombreCampoInterno ?? 'row'),
                'excelImport.error.business',
                [
                    'text' => $error->mensajeError,
                    'column' => $error->nombreColumnaExcel,
                ],
            ),
            $errors,
        );
    }

    private function businessMessageKey(ExcelRowError $error): string
    {
        return match ($error->codigoError) {
            'PEDIDO_CLIENTE_DISTINTO' => 'excelImport.pedidoIndividual.clienteDistinto',
            'PEDIDO_CABECERA_INCOHERENTE' => 'excelImport.pedidoIndividual.cabeceraIncoherente',
            default => 'excelImport.error.business',
        };
    }

    /**
     * @return array<string, string|null>
     */
    private function businessMessageParams(ExcelRowError $error): array
    {
        if ($error->codigoError !== null && $error->codigoError !== '') {
            return [];
        }

        return [
            'text' => $error->mensajeError,
            'column' => $error->nombreColumnaExcel,
        ];
    }

    private function resolveUser(): ?User
    {
        $user = Auth::user();

        return $user instanceof User ? $user : null;
    }
}