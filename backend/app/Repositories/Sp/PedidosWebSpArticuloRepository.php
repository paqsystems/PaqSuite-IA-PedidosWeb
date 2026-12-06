<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use App\Models\PqPedidoswebArticulo;
use App\Models\PqPedidoswebDescuentoCantidad;
use App\Models\PqPedidoswebListaPreciosArticulo;
use App\Models\PqPedidoswebStock;
use App\Support\SqlSchemaPresence;

final class PedidosWebSpArticuloRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
    ) {}

    public function findByCodigo(string $codigo): ?PqPedidoswebArticulo
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_articulos')) {
            return null;
        }

        $codigo = trim($codigo);
        if ($codigo === '') {
            return null;
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_articulo_get', [
            'codigo' => $codigo,
        ]);

        return $row === null ? null : $this->hydrateArticulo($row);
    }

    public function findPrecioLista(int $codLista, string $codArticulo): ?PqPedidoswebListaPreciosArticulo
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_listaprecios_articulos')) {
            return null;
        }

        $codArticulo = trim($codArticulo);
        if ($codArticulo === '' || $codLista <= 0) {
            return null;
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_articulo_precio_lista_get', [
            'cod_lista' => $codLista,
            'cod_articulo' => $codArticulo,
        ]);

        return $row === null ? null : $this->hydratePrecioLista($row);
    }

    public function findStock(string $codArticulo): ?PqPedidoswebStock
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_stock')) {
            return null;
        }

        $codArticulo = trim($codArticulo);
        if ($codArticulo === '') {
            return null;
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_articulo_stock_get', [
            'cod_articulo' => $codArticulo,
        ]);

        return $row === null ? null : $this->hydrateStock($row);
    }

    public function findDescuentoCantidad(string $codArticulo, float $cantidad): ?PqPedidoswebDescuentoCantidad
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_descuentocantidad')) {
            return null;
        }

        $codArticulo = trim($codArticulo);
        if ($codArticulo === '') {
            return null;
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_articulo_descuento_cantidad_get', [
            'cod_articulo' => $codArticulo,
            'cantidad' => $cantidad,
        ]);

        return $row === null ? null : $this->hydrateDescuentoCantidad($row);
    }

    private function hydrateArticulo(object $row): PqPedidoswebArticulo
    {
        return $this->hydrateModel(new PqPedidoswebArticulo(), $row, [
            'codigo',
            'descripcion',
            'bonificacion',
            'usa_esc',
            'base',
            'valor1',
            'valor2',
            'porc_iva',
            'equivalencia_ventas',
            'stockeable',
            'especial',
        ]);
    }

    private function hydratePrecioLista(object $row): PqPedidoswebListaPreciosArticulo
    {
        return $this->hydrateModel(new PqPedidoswebListaPreciosArticulo(), $row, [
            'cod_lista',
            'cod_articulo',
            'precio',
        ]);
    }

    private function hydrateStock(object $row): PqPedidoswebStock
    {
        return $this->hydrateModel(new PqPedidoswebStock(), $row, [
            'cod_articulo',
            'stock',
            'comprometido',
            'uma_fecha',
        ]);
    }

    private function hydrateDescuentoCantidad(object $row): PqPedidoswebDescuentoCantidad
    {
        return $this->hydrateModel(new PqPedidoswebDescuentoCantidad(), $row, [
            'cod_articu',
            'cantidad',
            'descuento',
        ]);
    }

    /**
     * @param  list<string>  $columns
     */
    private function hydrateModel(object $model, object $row, array $columns): object
    {
        $attributes = [];
        foreach ($columns as $column) {
            if (property_exists($row, $column)) {
                $attributes[$column] = $row->{$column};
            }
        }

        $model->forceFill($attributes);
        $model->exists = true;

        return $model;
    }
}