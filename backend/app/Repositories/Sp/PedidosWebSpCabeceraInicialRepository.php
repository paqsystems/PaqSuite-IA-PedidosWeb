<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use App\Support\SqlSchemaPresence;

final class PedidosWebSpCabeceraInicialRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
    ) {}

    /**
     * Fila de cliente + lista de precios resuelta + dirección habitual para `buildForCliente`.
     *
     * @return array<string, mixed>|null null si el cliente no existe
     */
    public function getClienteForCabeceraInicial(string $codCliente): ?array
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_clientes')) {
            return null;
        }

        $codCliente = trim($codCliente);
        if ($codCliente === '') {
            return null;
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_cabecera_inicial_cliente_get', [
            'cod_client' => $codCliente,
        ]);

        if ($row === null) {
            return null;
        }

        return [
            'cod_client' => (string) ($row->cod_client ?? ''),
            'razon_soci' => (string) ($row->razon_soci ?? ''),
            'nombre' => (string) ($row->nombre ?? ''),
            'cod_vended' => $row->cod_vended ?? null,
            'vendedor_nombre' => (string) ($row->vendedor_nombre ?? ''),
            'cod_condvta' => (int) ($row->cod_condvta ?? 0),
            'cod_transpor' => $row->cod_transpor ?? null,
            'expreso' => $row->expreso ?? null,
            'expreso_dire' => $row->expreso_dire ?? null,
            'nivel' => (int) ($row->nivel ?? 0),
            'bonificacion' => (float) ($row->bonificacion ?? 0),
            'leyenda_1' => $row->leyenda_1 ?? null,
            'leyenda_2' => $row->leyenda_2 ?? null,
            'leyenda_3' => $row->leyenda_3 ?? null,
            'leyenda_4' => $row->leyenda_4 ?? null,
            'leyenda_5' => $row->leyenda_5 ?? null,
            'lista_cod_lista' => isset($row->lista_cod_lista) ? (int) $row->lista_cod_lista : null,
            'lista_descripcion' => (string) ($row->lista_descripcion ?? ''),
            'lista_moneda' => (int) ($row->lista_moneda ?? 1),
            'lista_incluye_iva' => (bool) ($row->lista_incluye_iva ?? false),
            'id_de_habitual' => isset($row->id_de_habitual) ? (int) $row->id_de_habitual : null,
            'direccion_habitual' => trim((string) ($row->direccion_habitual ?? '')),
        ];
    }
}