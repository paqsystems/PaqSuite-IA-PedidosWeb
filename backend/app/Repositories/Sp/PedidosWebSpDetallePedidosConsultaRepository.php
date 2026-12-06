<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

final class PedidosWebSpDetallePedidosConsultaRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
        private readonly PedidosWebSpComprobanteConsultaRepository $comprobanteConsultaRepository,
    ) {}

    /**
     * @return array{
     *   items: list<array<string, mixed>>,
     *   page: int,
     *   page_size: int,
     *   total: int,
     *   total_pages: int
     * }
     */
    public function listPaginated(
        int $userId,
        ?string $codCliente,
        ?string $codPedido,
        ?int $estado,
        ?string $q,
        int $page,
        int $pageSize,
    ): array {
        $page = max(1, $page);
        $pageSize = min(100, max(1, $pageSize));

        $rows = $this->spCaller->call('pq_sp_pedidosweb_detalle_pedidos_list', [
            'user_id' => $userId,
            'cod_cliente' => filled($codCliente) ? trim($codCliente) : null,
            'cod_pedido' => filled($codPedido) ? trim($codPedido) : null,
            'estado' => $estado,
            'q' => filled($q) ? trim($q) : null,
            'page' => $page,
            'page_size' => $pageSize,
        ]);

        $total = $rows === [] ? 0 : (int) ($rows[0]->total ?? 0);
        $totalPages = $pageSize > 0 ? (int) max(1, (int) ceil($total / $pageSize)) : 1;

        $items = array_map(
            fn (object $row): array => $this->mapDetalleItem($row),
            $rows,
        );

        return [
            'items' => $items,
            'page' => $page,
            'page_size' => $pageSize,
            'total' => $total,
            'total_pages' => $totalPages,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function mapDetalleItem(object $row): array
    {
        return [
            ...$this->comprobanteConsultaRepository->mapComprobanteRow($row, 'codPedido'),
            'renglon' => (int) ($row->renglon ?? 0),
            'codArticulo' => (string) ($row->cod_articulo ?? ''),
            'descripcionArticulo' => $this->resolveDescripcionArticulo($row),
            'cantidad' => (float) ($row->cantidad ?? 0),
            'cantidadVenta' => (float) ($row->cantidad_venta ?? $row->cantidad ?? 0),
            'porcBonif' => (float) ($row->porc_bonif ?? 0),
            'precioLista' => $this->resolvePrecioLista($row),
            'precioNeto' => (float) ($row->precio_neto ?? 0),
            'importeBruto' => (float) ($row->precio_bruto ?? 0),
            'importeNeto' => (float) ($row->importe_neto ?? 0),
            'ivaNeto' => (float) ($row->iva ?? 0),
            'importeNetoConIva' => (float) ($row->importe_total ?? 0),
            'especial' => $this->resolveEspecialArticulo($row),
        ];
    }

    public function resolveEspecialArticulo(object $row): string
    {
        if (! isset($row->articulo_especial)) {
            return '';
        }

        return filter_var($row->articulo_especial, FILTER_VALIDATE_BOOLEAN) ? '*' : '';
    }

    private function resolveDescripcionArticulo(object $row): string
    {
        if (filled($row->descripcion_articulo ?? null)) {
            return (string) $row->descripcion_articulo;
        }

        return (string) ($row->articulo_descripcion ?? '');
    }

    private function resolvePrecioLista(object $row): float
    {
        if (isset($row->precio) && $row->precio !== null && $row->precio !== '') {
            return (float) $row->precio;
        }

        return (float) ($row->importe_lista ?? 0);
    }
}