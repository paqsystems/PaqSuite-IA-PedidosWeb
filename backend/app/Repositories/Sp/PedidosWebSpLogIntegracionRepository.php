<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use Illuminate\Support\Carbon;

final class PedidosWebSpLogIntegracionRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
    ) {}

    /**
     * @param  array<string, mixed>|null  $payload
     */
    public function insert(
        string $tipo,
        string $severidad,
        string $origen,
        string $mensaje,
        ?array $payload = null,
        bool $procesado = false,
    ): void {
        $this->spCaller->call('pq_sp_pedidosweb_log_integracion_insert', [
            'tipo' => $tipo,
            'severidad' => $severidad,
            'origen' => $origen,
            'mensaje' => $mensaje,
            'payload' => $payload !== null ? json_encode($payload, JSON_THROW_ON_ERROR) : null,
            'procesado' => $procesado ? 1 : 0,
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{
     *   items: list<array{id_log: int, fecha: string|null, tipo: string, severidad: string, origen: string, mensaje: string, procesado: bool}>,
     *   page: int,
     *   page_size: int,
     *   total: int,
     *   total_pages: int
     * }
     */
    public function listPaginated(array $filters): array
    {
        $page = max(1, (int) ($filters['page'] ?? 1));
        $pageSize = min(100, max(1, (int) ($filters['page_size'] ?? 20)));

        $procesado = null;
        if (($filters['procesado'] ?? null) !== null && $filters['procesado'] !== '') {
            $procesado = filter_var($filters['procesado'], FILTER_VALIDATE_BOOLEAN) ? 1 : 0;
        }

        $rows = $this->spCaller->call('pq_sp_pedidosweb_log_integracion_list', [
            'fecha_desde' => filled($filters['fecha_desde'] ?? null) ? (string) $filters['fecha_desde'] : null,
            'fecha_hasta' => filled($filters['fecha_hasta'] ?? null) ? (string) $filters['fecha_hasta'] : null,
            'tipo' => filled($filters['tipo'] ?? null) ? (string) $filters['tipo'] : null,
            'severidad' => filled($filters['severidad'] ?? null) ? (string) $filters['severidad'] : null,
            'origen' => filled($filters['origen'] ?? null) ? trim((string) $filters['origen']) : null,
            'procesado' => $procesado,
            'page' => $page,
            'page_size' => $pageSize,
        ]);

        $total = $rows === [] ? 0 : (int) ($rows[0]->total ?? 0);
        $itemRows = $rows;
        $totalPages = $pageSize > 0 ? (int) max(1, (int) ceil($total / $pageSize)) : 1;

        $items = array_map(
            fn (object $row): array => [
                'id_log' => (int) $row->id_log,
                'fecha' => $this->formatFecha($row->fecha ?? null),
                'tipo' => (string) $row->tipo,
                'severidad' => (string) $row->severidad,
                'origen' => (string) $row->origen,
                'mensaje' => (string) $row->mensaje,
                'procesado' => (bool) $row->procesado,
            ],
            $itemRows,
        );

        return [
            'items' => $items,
            'page' => $page,
            'page_size' => $pageSize,
            'total' => $total,
            'total_pages' => $totalPages,
        ];
    }

    private function formatFecha(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return Carbon::parse((string) $value)->toIso8601String();
    }
}