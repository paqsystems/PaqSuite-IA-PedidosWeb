<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use Illuminate\Support\Carbon;
use InvalidArgumentException;

final class PedidosWebSpComprobanteConsultaRepository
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
     *   total_pages: int
     * }
     */
    public function listPaginated(
        int $userId,
        string $listado,
        ?int $estado,
        ?string $codCliente,
        int $page,
        int $pageSize,
        string $codigoKey = 'codPedido',
    ): array {
        if (! in_array($listado, ['ingresados', 'pendientes', 'presupuesto'], true)) {
            throw new InvalidArgumentException('Listado de comprobantes no soportado.');
        }

        if ($listado === 'presupuesto' && $estado === null) {
            throw new InvalidArgumentException('Estado requerido para listado presupuesto.');
        }

        $page = max(1, $page);
        $pageSize = min(100, max(1, $pageSize));

        $rows = $this->spCaller->call('pq_sp_pedidosweb_comprobante_list', [
            'user_id' => $userId,
            'listado' => $listado,
            'estado' => $listado === 'presupuesto' ? $estado : null,
            'cod_cliente' => filled($codCliente) ? trim($codCliente) : null,
            'page' => $page,
            'page_size' => $pageSize,
        ]);

        $total = $rows === [] ? 0 : (int) ($rows[0]->total ?? 0);
        $totalPages = $pageSize > 0 ? (int) max(1, (int) ceil($total / $pageSize)) : 1;

        $includeCierre = $listado === 'presupuesto' && $estado !== null && $estado !== 99;

        $items = array_map(function (object $row) use ($codigoKey, $includeCierre): array {
            $item = $this->mapComprobanteRow($row, $codigoKey);
            if ($includeCierre) {
                $cierre = $this->mapPresupuestoCierreFromRow($row);
                if ($cierre !== null) {
                    $item['cierre'] = $cierre;
                }
            }

            return $item;
        }, $rows);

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
    public function mapComprobanteRow(object $row, string $codigoKey = 'codPedido'): array
    {
        $codPedido = (string) ($row->cod_pedido ?? '');

        return [
            $codigoKey => $codPedido,
            'codCliente' => (string) ($row->cod_cliente ?? ''),
            'razonSocial' => (string) ($row->cliente_nombre ?? ''),
            'nombreFantasia' => $this->resolveNombreFantasia($row),
            'fecha' => $this->formatDateTime($row->fecha ?? null),
            'nivel' => isset($row->nivel) ? (int) $row->nivel : null,
            'observaciones' => (string) ($row->observaciones ?? ''),
            'incluyeIva' => filter_var($row->incluye_iva ?? false, FILTER_VALIDATE_BOOLEAN),
            'moneda' => (int) ($row->moneda ?? 1),
            'estado' => (int) ($row->estado ?? 0),
            'fechaModif' => $this->formatDateTime($row->fecha_modif ?? null),
            'total' => (float) ($row->total ?? 0),
            'totalIva' => (float) ($row->total_iva ?? 0),
            'leyenda1' => (string) ($row->leyenda_1 ?? ''),
            'leyenda2' => (string) ($row->leyenda_2 ?? ''),
            'leyenda3' => (string) ($row->leyenda_3 ?? ''),
            'leyenda4' => (string) ($row->leyenda_4 ?? ''),
            'leyenda5' => (string) ($row->leyenda_5 ?? ''),
            'descuento' => (float) ($row->descuento ?? 0),
            'bonif1' => (float) ($row->bonif_1 ?? 0),
            'bonif2' => (float) ($row->bonif_2 ?? 0),
            'bonif3' => (float) ($row->bonif_3 ?? 0),
            'codPerfil' => (string) ($row->cod_perfil ?? ''),
            'perfilDescripcion' => (string) ($row->perfil_descripcion ?? ''),
            'codVended' => (string) ($row->cod_vended ?? ''),
            'vendedorDescripcion' => (string) ($row->vendedor_nombre ?? ''),
            'codCondvta' => isset($row->cod_condvta) ? (int) $row->cod_condvta : null,
            'condicionVentaDescripcion' => (string) ($row->condventa_descripcion ?? ''),
            'idDe' => isset($row->id_de) ? (int) $row->id_de : null,
            'direccionEntregaDescripcion' => (string) ($row->direccion_entrega ?? ''),
            'codTranspor' => (string) ($row->cod_transpor ?? ''),
            'transporteDescripcion' => (string) ($row->transporte_descripcion ?? ''),
            'listaPrecios' => isset($row->lista_precios) ? (int) $row->lista_precios : null,
            'listaPreciosDescripcion' => (string) ($row->listaprecios_descripcion ?? ''),
            'expreso' => (string) ($row->expreso ?? ''),
            'expresoDire' => (string) ($row->expreso_dire ?? ''),
            'fechaEntrega' => $this->formatDateTime($row->fecha_entrega ?? null),
            'usuarioCreacion' => (string) ($row->usuario_creacion ?? ''),
            'fechaCreacion' => $this->formatDateTime($row->fecha_creacion ?? null),
            'usuarioModificacion' => (string) ($row->usuario_modificacion ?? ''),
            'fechahoraInicioProceso' => $this->formatDateTime($row->fechahora_inicio_proceso ?? null),
            'fechahoraUltimaActividad' => $this->formatDateTime($row->fechahora_ultima_actividad ?? null),
            'numeroVisible' => (int) ($row->nro_visible ?? 0),
            'guidSufijo' => strtoupper(substr($codPedido, -6)),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function mapPresupuestoCierreFromRow(object $row): ?array
    {
        if ((int) ($row->estado ?? 0) !== 98) {
            return null;
        }

        if (! filled($row->cierre_tipo_cierre ?? null)) {
            return null;
        }

        return [
            'tipoCierre' => (string) $row->cierre_tipo_cierre,
            'idMotivo' => isset($row->cierre_id_motivo) ? (int) $row->cierre_id_motivo : null,
            'motivoDescripcion' => (string) ($row->cierre_motivo_descripcion ?? ''),
            'fechaCierre' => $this->formatDateTime($row->cierre_fecha_cierre ?? null),
            'codPedidoGenerado' => filled($row->cierre_cod_pedido_generado ?? null)
                ? (string) $row->cierre_cod_pedido_generado
                : null,
            'observacion' => (string) ($row->cierre_observacion ?? ''),
        ];
    }

    private function resolveNombreFantasia(object $row): string
    {
        $fantasia = trim((string) ($row->cliente_fantasia ?? ''));
        if ($fantasia !== '') {
            return $fantasia;
        }

        return (string) ($row->cliente_nombre ?? '');
    }

    private function formatDateTime(mixed $value): ?string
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