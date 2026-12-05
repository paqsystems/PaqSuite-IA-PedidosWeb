<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use App\Models\PqPedidoswebPedidoCabecera;
use App\Models\PqPedidoswebPedidoDetalle;
use App\Support\SqlSchemaPresence;
use Illuminate\Database\Eloquent\Collection;

final class PedidosWebSpPedidoReadRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
    ) {}

    public function findCabeceraByCodPedido(string $codPedido): ?PqPedidoswebPedidoCabecera
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_pedidoscabecera')) {
            return null;
        }

        $codPedido = trim($codPedido);
        if ($codPedido === '') {
            return null;
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_pedido_cabecera_get', [
            'cod_pedido' => $codPedido,
        ]);

        if ($row === null) {
            return null;
        }

        return $this->hydrateCabeceraFromRow($row);
    }

    public function findCabeceraByCodPedidoForUpdate(string $codPedido): ?PqPedidoswebPedidoCabecera
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_pedidoscabecera')) {
            return null;
        }

        $codPedido = trim($codPedido);
        if ($codPedido === '') {
            return null;
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_pedido_cabecera_get_lock', [
            'cod_pedido' => $codPedido,
        ]);

        if ($row === null) {
            return null;
        }

        return $this->hydrateCabeceraFromRow($row);
    }

    /**
     * @return Collection<int, PqPedidoswebPedidoDetalle>
     */
    public function findDetalleByCodPedido(string $codPedido): Collection
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_pedidosdetalle')) {
            return new Collection([]);
        }

        $codPedido = trim($codPedido);
        if ($codPedido === '') {
            return new Collection([]);
        }

        $rows = $this->spCaller->call('pq_sp_pedidosweb_pedido_detalle_list', [
            'cod_pedido' => $codPedido,
        ]);

        $detalles = [];
        foreach ($rows as $row) {
            $detalles[] = $this->hydrateDetalle($row);
        }

        return new Collection($detalles);
    }

    public function findWithDetalle(string $codPedido): ?PqPedidoswebPedidoCabecera
    {
        $cabecera = $this->findCabeceraByCodPedido($codPedido);
        if ($cabecera === null) {
            return null;
        }

        $cabecera->setRelation('detalles', $this->findDetalleByCodPedido($codPedido));

        return $cabecera;
    }

    public function hydrateCabeceraFromRow(object $row): PqPedidoswebPedidoCabecera
    {
        $model = new PqPedidoswebPedidoCabecera();
        $model->forceFill($this->rowToAttributes($row, [
            'cod_pedido',
            'cod_cliente',
            'fecha',
            'nivel',
            'observaciones',
            'incluye_iva',
            'moneda',
            'estado',
            'tal_pedido_tango',
            'nro_pedido_tango',
            'cod_usuario_web',
            'fecha_modif',
            'total',
            'total_iva',
            'leyenda_1',
            'leyenda_2',
            'leyenda_3',
            'leyenda_4',
            'leyenda_5',
            'descuento',
            'bonif_1',
            'bonif_2',
            'bonif_3',
            'cod_perfil',
            'cod_vended',
            'cod_condvta',
            'id_de',
            'cod_transpor',
            'lista_precios',
            'expreso',
            'expreso_dire',
            'fecha_entrega',
            'nro_visible',
            'usuario_creacion',
            'fecha_creacion',
            'usuario_modificacion',
            'fechahora_inicio_proceso',
            'fechahora_ultima_actividad',
            'origen_comprobante',
            'cod_pedido_origen',
            'cod_presupuesto_origen',
        ]));
        $model->exists = true;

        return $model;
    }

    private function hydrateDetalle(object $row): PqPedidoswebPedidoDetalle
    {
        $model = new PqPedidoswebPedidoDetalle();
        $model->forceFill($this->rowToAttributes($row, [
            'cod_pedido',
            'renglon',
            'cod_articulo',
            'cantidad',
            'cantidad_venta',
            'bonificacion',
            'porc_bonif',
            'precio',
            'precio_neto',
            'precio_bruto',
            'porc_iva',
            'iva',
            'descripcion_articulo',
            'importe_lista',
            'importe_neto',
            'importe_total',
            'descuento_origen',
            'precio_origen',
        ]));
        $model->exists = true;

        return $model;
    }

    /**
     * @param  list<string>  $columns
     * @return array<string, mixed>
     */
    private function rowToAttributes(object $row, array $columns): array
    {
        $attributes = [];
        foreach ($columns as $column) {
            if (! property_exists($row, $column)) {
                continue;
            }
            $attributes[$column] = $row->{$column};
        }

        return $attributes;
    }
}