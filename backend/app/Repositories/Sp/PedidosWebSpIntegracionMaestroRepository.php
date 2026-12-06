<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use App\Services\PedidosWeb\Integracion\Maestros\IntegracionMaestroLoteContext;

final class PedidosWebSpIntegracionMaestroRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
    ) {}

    /**
     * @param  array<string, mixed>  $item
     * @return array{status: string, clave: string|null, error_code: string|null, operation: string}
     */
    public function apply(
        string $procedure,
        IntegracionMaestroLoteContext $context,
        array $item,
    ): array {
        $rows = $this->spCaller->callProcedurePositional($procedure, [
            $context->batchId,
            $context->tenant,
            $context->modo,
            $context->fechaProceso,
            $context->origen,
            json_encode($item, JSON_THROW_ON_ERROR),
        ]);

        $row = $rows[0] ?? null;

        return [
            'status' => (string) ($row->status ?? 'applied'),
            'clave' => isset($row->clave) ? (string) $row->clave : null,
            'error_code' => isset($row->error_code) ? (string) $row->error_code : null,
            'operation' => (string) ($row->operation ?? 'modified'),
        ];
    }

    /**
     * @return array<int, array{status: string, clave: string|null, error_code: string|null, operation: string}>
     */
    public function finalize(
        string $procedure,
        IntegracionMaestroLoteContext $context,
    ): array {
        $rows = $this->spCaller->callProcedurePositional($procedure, [
            $context->batchId,
            $context->tenant,
            $context->recurso,
            $context->origen,
        ]);

        return array_map(static fn (object $row): array => [
            'status' => (string) ($row->status ?? 'omitted'),
            'clave' => isset($row->clave) ? (string) $row->clave : null,
            'error_code' => isset($row->error_code) ? (string) $row->error_code : null,
            'operation' => (string) ($row->operation ?? 'deleted'),
        ], $rows);
    }
}