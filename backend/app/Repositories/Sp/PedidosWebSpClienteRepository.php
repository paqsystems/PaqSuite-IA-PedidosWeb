<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use App\Models\PqPedidoswebCliente;
use App\Models\PqPedidoswebClienteDireccionEntrega;
use App\Support\SqlSchemaPresence;
use Illuminate\Support\Collection;

final class PedidosWebSpClienteRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
    ) {}

    public function findByCodClient(string $codClient): ?PqPedidoswebCliente
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_clientes')) {
            return null;
        }

        $codClient = trim($codClient);
        if ($codClient === '') {
            return null;
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_cliente_get', [
            'cod_client' => $codClient,
        ]);

        return $row === null ? null : $this->hydrateCliente($row);
    }

    /**
     * @return Collection<int, PqPedidoswebClienteDireccionEntrega>
     */
    public function listDireccionesEntrega(string $codClient): Collection
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_clientesde')) {
            return new Collection;
        }

        $codClient = trim($codClient);
        if ($codClient === '') {
            return new Collection;
        }

        $rows = $this->spCaller->call('pq_sp_pedidosweb_cliente_direcciones_list', [
            'cod_client' => $codClient,
        ]);

        return (new Collection($rows))
            ->map(fn (object $row): PqPedidoswebClienteDireccionEntrega => $this->hydrateDireccion($row))
            ->values();
    }

    private function hydrateCliente(object $row): PqPedidoswebCliente
    {
        return $this->hydrateModel(new PqPedidoswebCliente(), $row, [
            'cod_client',
            'nombre',
            'fantasia',
            'cod_vended',
            'lista_precios',
            'cod_condvta',
            'cod_transpor',
            'bonificacion',
            'nivel',
            'expreso',
            'expreso_dire',
            'cod_login',
            'e_mail',
            'razon_soci',
            'leyenda_1',
            'leyenda_2',
            'leyenda_3',
            'leyenda_4',
            'leyenda_5',
        ]);
    }

    private function hydrateDireccion(object $row): PqPedidoswebClienteDireccionEntrega
    {
        return $this->hydrateModel(new PqPedidoswebClienteDireccionEntrega(), $row, [
            'cod_client',
            'id_de',
            'cod_DE',
            'direccion',
            'localidad',
            'c_postal',
            'cod_provin',
            'habitual',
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