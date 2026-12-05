<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use Illuminate\Support\Facades\Schema;

final class PedidosWebSpGrabacionValidacionRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
    ) {}

    /**
     * @return object{
     *   cliente_exists: bool,
     *   cliente_habilitado: bool,
     *   vendedor_exists: bool,
     *   perfil_exists: bool,
     *   condventa_exists: bool,
     *   transporte_exists: bool,
     *   direccion_exists: bool,
     *   lista_exists: bool
     * }|null null si no hay tablas de negocio para validar
     */
    public function checkCabeceraReferencias(
        string $codCliente,
        string $codVended,
        string $codPerfil,
        int $codCondvta,
        string $codTranspor,
        int $idDe,
        int $listaPrecios,
    ): ?object {
        if (! $this->shouldRunCabeceraRefsCheck($codCliente, $codVended, $codPerfil, $codCondvta, $codTranspor, $idDe, $listaPrecios)) {
            return null;
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_grabacion_cabecera_refs_check', [
            'cod_client' => trim($codCliente),
            'cod_vended' => trim($codVended),
            'cod_perfil' => trim($codPerfil),
            'cod_condvta' => $codCondvta,
            'cod_transpor' => trim($codTranspor),
            'id_de' => $idDe,
            'lista_precios' => $listaPrecios,
        ]);

        if ($row === null) {
            return (object) [
                'cliente_exists' => true,
                'cliente_habilitado' => true,
                'vendedor_exists' => true,
                'perfil_exists' => true,
                'condventa_exists' => true,
                'transporte_exists' => true,
                'direccion_exists' => true,
                'lista_exists' => true,
            ];
        }

        return (object) [
            'cliente_exists' => (bool) ($row->cliente_exists ?? true),
            'cliente_habilitado' => (bool) ($row->cliente_habilitado ?? true),
            'vendedor_exists' => (bool) ($row->vendedor_exists ?? true),
            'perfil_exists' => (bool) ($row->perfil_exists ?? true),
            'condventa_exists' => (bool) ($row->condventa_exists ?? true),
            'transporte_exists' => (bool) ($row->transporte_exists ?? true),
            'direccion_exists' => (bool) ($row->direccion_exists ?? true),
            'lista_exists' => (bool) ($row->lista_exists ?? true),
        ];
    }

    private function shouldRunCabeceraRefsCheck(
        string $codCliente,
        string $codVended,
        string $codPerfil,
        int $codCondvta,
        string $codTranspor,
        int $idDe,
        int $listaPrecios,
    ): bool {
        if ($codCliente !== '' && Schema::hasTable('pq_pedidosweb_clientes')) {
            return true;
        }

        if ($codVended !== '' && Schema::hasTable('pq_pedidosweb_vendedores')) {
            return true;
        }

        if ($codPerfil !== '' && Schema::hasTable('pq_pedidosweb_perfil')) {
            return true;
        }

        if ($codCondvta > 0 && Schema::hasTable('pq_pedidosweb_condventa')) {
            return true;
        }

        if ($codTranspor !== '' && Schema::hasTable('pq_pedidosweb_transportes')) {
            return true;
        }

        if ($idDe > 0 && $codCliente !== '' && Schema::hasTable('pq_pedidosweb_clientesde')) {
            return true;
        }

        if ($listaPrecios > 0 && Schema::hasTable('pq_pedidosweb_listaprecios')) {
            return true;
        }

        return false;
    }
}