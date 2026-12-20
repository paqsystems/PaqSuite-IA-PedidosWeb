<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

final class PedidosWebSpStockConsultaRepository
{
    private const LOOKUP_JSON_MAX_BYTES = 65536;

    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return array{
     *   items: list<array<string, mixed>>,
     *   page: int,
     *   page_size: int,
     *   total: int,
     *   total_pages: int,
     *   metadata: array{fecha_proceso: string|null}
     * }
     */
    public function listPaginated(array $filters, int $page, int $pageSize): array
    {
        $page = max(1, $page);
        $pageSize = min(100, max(1, $pageSize));

        $q = filled($filters['q'] ?? null) ? trim((string) $filters['q']) : null;

        $rows = $this->spCaller->call('pq_sp_pedidosweb_stock_list', [
            'q' => $q,
            'incluir_comprometido_web' => 1,
            'page' => $page,
            'page_size' => $pageSize,
        ]);

        return $this->envelopeFromRows($rows, $page, $pageSize);
    }

    /**
     * @param  list<string>  $codigos
     * @return array<string, array{disponibleNeto: float, disponibleNetoBase: float|null}>
     */
    public function lookupDisponibilidadPorCodigos(array $codigos, bool $incluirComprometidoWeb): array
    {
        $codigos = $this->normalizeCodigos($codigos);
        if ($codigos === []) {
            return [];
        }

        $json = $this->encodeCodigosJson($codigos);
        if ($json === null) {
            return [];
        }

        try {
            $rows = $this->spCaller->call('pq_sp_pedidosweb_stock_disponibilidad_lookup', [
                'codigos_json' => $json,
                'incluir_comprometido_web' => $incluirComprometidoWeb ? 1 : 0,
            ]);
        } catch (\Throwable) {
            return [];
        }

        $resultado = [];
        foreach ($rows as $row) {
            $mapped = $this->mapRow($row);
            $resultado[$mapped['codArticulo']] = [
                'disponibleNeto' => $mapped['disponibleNeto'],
                'disponibleNetoBase' => $mapped['disponibleNetoBase'],
            ];
        }

        return $resultado;
    }

    /**
     * @param  list<object>  $rows
     * @return array{
     *   items: list<array<string, mixed>>,
     *   page: int,
     *   page_size: int,
     *   total: int,
     *   total_pages: int,
     *   metadata: array{fecha_proceso: string|null}
     * }
     */
    private function envelopeFromRows(array $rows, int $page, int $pageSize): array
    {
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
        $codBase = trim((string) ($row->cod_base ?? ''));
        $hasBase = $codBase !== '';

        return [
            'codArticulo' => (string) $row->cod_articulo,
            'descripcion' => (string) ($row->descripcion ?? ''),
            'stock' => $this->roundDecimal($row->stock),
            'comprometido' => $this->roundDecimal($row->comprometido),
            'comprometidoWeb' => $this->roundDecimal($row->comprometido_web),
            'disponibleNeto' => $this->roundDecimal($row->disponible_neto),
            'codBase' => $hasBase ? $codBase : null,
            'stockBase' => $hasBase && $row->stock_base !== null ? $this->roundDecimal($row->stock_base) : null,
            'comprometidoBase' => $hasBase && $row->comprometido_base !== null ? $this->roundDecimal($row->comprometido_base) : null,
            'comprometidoBaseWeb' => $hasBase && $row->comprometido_base_web !== null ? $this->roundDecimal($row->comprometido_base_web) : null,
            'disponibleNetoBase' => $hasBase && $row->disponible_neto_base !== null ? $this->roundDecimal($row->disponible_neto_base) : null,
        ];
    }

    /**
     * @param  list<string>  $codigos
     * @return list<string>
     */
    private function normalizeCodigos(array $codigos): array
    {
        return array_values(array_unique(array_filter(array_map(
            static fn (mixed $codigo): string => trim((string) $codigo),
            $codigos
        ), static fn (string $codigo): bool => $codigo !== '')));
    }

    /**
     * @param  list<string>  $codigos
     */
    private function encodeCodigosJson(array $codigos): ?string
    {
        try {
            $json = json_encode($codigos, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        } catch (\JsonException) {
            return null;
        }

        if (strlen($json) > self::LOOKUP_JSON_MAX_BYTES) {
            return null;
        }

        return $json;
    }

    private function roundDecimal(mixed $value): float
    {
        return round((float) $value, 2);
    }
}