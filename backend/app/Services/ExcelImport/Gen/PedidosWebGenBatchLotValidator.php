<?php

namespace App\Services\ExcelImport\Gen;

use App\Repositories\Sp\ExcelImport\PedidosWebSpExcelImportRepository;
use App\Services\ExcelImport\Dto\ExcelRowError;
use App\Services\ExcelImport\PedidoIndividual\PedidoIndividualLotValidator;
use PaqSuite\LaravelCore\ExcelImport\Dto\ExcelImportRowError;

/**
 * Aplica reglas de lote PEDIDO_INDIVIDUAL sobre staging GEN (errores por fila).
 */
final class PedidosWebGenBatchLotValidator
{
    public function __construct(
        private readonly PedidosWebSpExcelImportRepository $repository,
        private readonly PedidoIndividualLotValidator $lotValidator,
    ) {
    }

    public function applyPedidoIndividual(string $batchId): void
    {
        $staged = $this->repository->allStagedRows($batchId);
        if ($staged === []) {
            return;
        }

        $parsed = array_map(static function (array $item): array {
            return [
                'numeroFilaExcel' => $item['rowNumber'],
                'tieneError' => ! $item['isValid'],
                'datosNormalizados' => $item['normalized'],
                'errores' => [],
            ];
        }, $staged);

        $wasValid = [];
        foreach ($staged as $item) {
            $wasValid[$item['rowNumber']] = $item['isValid'];
        }

        $after = $this->lotValidator->apply($parsed);
        foreach ($after as $row) {
            $rowNumber = (int) $row['numeroFilaExcel'];
            if (! ($row['tieneError'] ?? false)) {
                continue;
            }
            if (! ($wasValid[$rowNumber] ?? false)) {
                continue;
            }

            $genErrors = array_map(
                static function (array $legacyError): ExcelImportRowError {
                    $code = $legacyError['code'] ?? '';
                    $messageKey = match ($code) {
                        'PEDIDO_CLIENTE_DISTINTO' => 'excelImport.pedidoIndividual.clienteDistinto',
                        'PEDIDO_CABECERA_INCOHERENTE' => 'excelImport.pedidoIndividual.cabeceraIncoherente',
                        default => 'excelImport.error.business',
                    };

                    return new ExcelImportRowError(
                        (int) $legacyError['rowNumber'],
                        (string) ($legacyError['column'] ?? 'row'),
                        $messageKey,
                        isset($legacyError['text']) ? ['text' => $legacyError['text']] : [],
                    );
                },
                $this->mapLegacyErrors($row),
            );

            $this->repository->invalidateRow($batchId, $rowNumber, $genErrors, $row['datosNormalizados'] ?? []);
        }

        $this->repository->refreshBatchRowCounts($batchId);
    }

    /**
     * @param array<string, mixed> $row
     * @return list<array{rowNumber: int, column: ?string, code: ?string, text: string}>
     */
    private function mapLegacyErrors(array $row): array
    {
        $out = [];
        foreach ($row['errores'] ?? [] as $error) {
            if (! $error instanceof ExcelRowError) {
                continue;
            }
            $out[] = [
                'rowNumber' => (int) $row['numeroFilaExcel'],
                'column' => $error->nombreCampoInterno ?? 'row',
                'code' => $error->codigoError,
                'text' => $error->mensajeError,
            ];
        }

        return $out;
    }
}