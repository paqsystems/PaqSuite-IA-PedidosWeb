<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use Illuminate\Support\Carbon;

final class PedidosWebSpHistorialVentasConsultaRepository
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
    public function listPaginated(
        int $userId,
        ?string $codCliente,
        ?string $fechaDesde,
        ?string $fechaHasta,
        int $dias,
        int $page,
        int $pageSize,
    ): array {
        $page = max(1, $page);
        $pageSize = min(100, max(1, $pageSize));
        $dias = max(1, $dias);

        $rows = $this->spCaller->call('pq_sp_pedidosweb_historial_ventas_list', [
            'user_id' => $userId,
            'cod_cliente' => filled($codCliente) ? trim($codCliente) : null,
            'fecha_desde' => filled($fechaDesde) ? $fechaDesde : null,
            'fecha_hasta' => filled($fechaHasta) ? $fechaHasta : null,
            'dias' => $dias,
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
            'codCliente' => (string) ($row->cod_cli ?? ''),
            'razonSocial' => (string) ($row->razon_soci ?? ''),
            'nRemito' => (string) ($row->n_remito ?? ''),
            'tipo' => (string) ($row->t_comp ?? ''),
            'numero' => (string) ($row->n_comp ?? ''),
            'fechaEmision' => $this->formatFechaCalendario($row->fecha_emi ?? null),
            'condVta' => $row->cond_vta !== null ? (int) $row->cond_vta : null,
            'porcDesc' => round((float) ($row->porc_desc ?? 0), 2),
            'cotiz' => round((float) ($row->cotiz ?? 0), 2),
            'moneda' => (string) ($row->moneda ?? ''),
            'totalComp' => round((float) ($row->total_comp ?? 0), 2),
            'codTransp' => (string) ($row->cod_transp ?? ''),
            'nomTransp' => (string) ($row->nom_transp ?? ''),
            'codArticulo' => (string) ($row->cod_articu ?? ''),
            'descripcion' => (string) ($row->descripcio ?? ''),
            'codDep' => (string) ($row->cod_dep ?? ''),
            'um' => (string) ($row->um ?? ''),
            'cantidad' => round((float) ($row->cantidad ?? 0), 2),
            'precio' => round((float) ($row->precio ?? 0), 2),
            'totSinImp' => round((float) ($row->tot_s_imp ?? 0), 2),
            'nCompRem' => (string) ($row->n_comp_rem ?? ''),
            'cantRem' => round((float) ($row->cant_rem ?? 0), 2),
            'fechaRem' => $this->formatFechaCalendario($row->fecha_rem ?? null),
        ];
    }

    private function formatFechaCalendario(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return Carbon::parse((string) $value)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }
}