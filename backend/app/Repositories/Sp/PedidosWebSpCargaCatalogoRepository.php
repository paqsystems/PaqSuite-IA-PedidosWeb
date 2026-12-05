<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use App\Models\PqPedidoswebClienteDireccionEntrega;
use App\Support\SqlSchemaPresence;

final class PedidosWebSpCargaCatalogoRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
    ) {}

    /**
     * @return list<array{cod_perfil: string, descripcion: string}>
     */
    public function listPerfiles(): array
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_perfil')) {
            return [];
        }

        $rows = $this->spCaller->call('pq_sp_pedidosweb_carga_perfiles_list', []);

        return array_map(static fn (object $row): array => [
            'cod_perfil' => (string) ($row->cod_perfil ?? ''),
            'descripcion' => (string) ($row->descripcion ?? ''),
        ], $rows);
    }

    /**
     * @return list<array{codigo: int, descripcion: string}>
     */
    public function listCondicionesVenta(): array
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_condventa')) {
            return [];
        }

        $rows = $this->spCaller->call('pq_sp_pedidosweb_carga_condventa_list', []);

        return array_map(static fn (object $row): array => [
            'codigo' => (int) ($row->codigo ?? 0),
            'descripcion' => (string) ($row->descripcion ?? ''),
        ], $rows);
    }

    /**
     * @return list<array{codigo: string, descripcion: string}>
     */
    public function listTransportes(): array
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_transportes')) {
            return [];
        }

        $rows = $this->spCaller->call('pq_sp_pedidosweb_carga_transportes_list', []);

        return array_map(static fn (object $row): array => [
            'codigo' => (string) ($row->codigo ?? ''),
            'descripcion' => (string) ($row->descripcion ?? ''),
        ], $rows);
    }

    /**
     * @return list<array{cod_lista: int, descripcion: string, moneda: int, incluye_iva: bool}>
     */
    public function listListasPrecios(): array
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_listaprecios')) {
            return [];
        }

        $rows = $this->spCaller->call('pq_sp_pedidosweb_carga_listaprecios_list', []);

        return array_map(static fn (object $row): array => [
            'cod_lista' => (int) ($row->cod_lista ?? 0),
            'descripcion' => (string) ($row->descripcion ?? ''),
            'moneda' => (int) ($row->moneda ?? 1),
            'incluye_iva' => (bool) ($row->incluye_iva ?? false),
        ], $rows);
    }

    /**
     * @return list<array{id_de: int, direccion: string, localidad: string, habitual: bool}>
     */
    public function listDireccionesEntrega(string $codCliente): array
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_clientesde')) {
            return [];
        }

        $codCliente = trim($codCliente);
        if ($codCliente === '') {
            return [];
        }

        $rows = $this->spCaller->call('pq_sp_pedidosweb_carga_direcciones_entrega_list', [
            'cod_client' => $codCliente,
        ]);

        return array_map(static fn (object $row): array => [
            'id_de' => (int) ($row->id_de ?? 0),
            'direccion' => trim((string) ($row->direccion ?? '')),
            'localidad' => (string) ($row->localidad ?? ''),
            'habitual' => PqPedidoswebClienteDireccionEntrega::isHabitualFlag($row->habitual ?? false),
        ], $rows);
    }
}