<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use Illuminate\Support\Carbon;

final class PedidosWebSpChequesConsultaRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
    ) {}

    /**
     * @return array{
     *   items: list<array<string, mixed>>,
     *   page: int,
     *   page_size: int,
     *   total: int,
     *   total_pages: int,
     *   metadata: array{fecha_proceso: string|null}
     * }
     */
    public function listPaginated(int $userId, ?string $codCliente, int $page, int $pageSize): array
    {
        $page = max(1, $page);
        $pageSize = min(100, max(1, $pageSize));

        $rows = $this->spCaller->call('pq_sp_pedidosweb_cheques_list', [
            'user_id' => $userId,
            'cod_cliente' => filled($codCliente) ? trim($codCliente) : null,
            'page' => $page,
            'page_size' => $pageSize,
        ]);

        $total = $rows === [] ? 0 : (int) ($rows[0]->total ?? 0);
        $fechaProceso = $rows === [] ? null : ($rows[0]->fecha_proceso_metadata ?? null);
        $totalPages = $pageSize > 0 ? (int) max(1, (int) ceil($total / $pageSize)) : 1;

        $items = array_map(
            fn (object $row): array => $this->mapRow($row),
            $rows,
        );

        return [
            'items' => $items,
            'page' => $page,
            'page_size' => $pageSize,
            'total' => $total,
            'total_pages' => $totalPages,
            'metadata' => [
                'fecha_proceso' => $fechaProceso !== null && $fechaProceso !== ''
                    ? (string) $fechaProceso
                    : null,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function mapRow(object $row): array
    {
        return [
            'interno' => (string) ($row->interno ?? ''),
            'numero' => (string) ($row->numero ?? ''),
            'codCliente' => (string) ($row->cod_cliente ?? ''),
            'nombreCliente' => (string) ($row->nombre_cliente ?? ''),
            'banco' => (string) ($row->banco ?? ''),
            'fecha' => $this->safeIsoDate($row->fecha ?? null),
            'importe' => round((float) ($row->importe ?? 0), 2),
            'origen' => (string) ($row->origen ?? ''),
            'estado' => (string) ($row->estado ?? ''),
        ];
    }

    private function safeIsoDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return Carbon::parse((string) $value)->toIso8601String();
        } catch (\Throwable) {
            return null;
        }
    }
}