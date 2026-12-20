<?php

namespace App\Services\PedidosWeb;

use App\Repositories\Sp\PedidosWebSpArticuloCargaLookupRepository;
use App\Support\SqlSchemaPresence;

/**
 * Lookup de artículos para carga de comprobante — contrato API; lectura vía SP (CC #29 C-2).
 *
 * @see docs/02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md §3
 */
final class ArticuloCargaLookupService
{
    public function __construct(
        private readonly PedidosWebSpArticuloCargaLookupRepository $cargaLookupRepository,
    ) {}

    /**
     * @param  list<string>  $codigos
     * @return list<array{
     *     codArticulo: string,
     *     descripcion: string,
     *     porcIva: float,
     *     bonificacion: float,
     *     precio: float,
     *     disponibleNeto: float,
     *     disponibleNetoBase: float|null,
     *     equivalenciaVentas: float,
     *     stockeable: bool,
     *     especial: bool
     * }>
     */
    public function buscar(
        ?string $q,
        int $pageSize,
        int $codLista,
        array $codigos = [],
        bool $soloCatalogo = false,
    ): array {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_articulos')) {
            return [];
        }

        $rows = $this->cargaLookupRepository->buscar($q, $pageSize, $codLista, $codigos, $soloCatalogo);

        return array_map(function (object $row): array {
            $disponibleNetoBase = $row->disponible_neto_base ?? null;

            return [
                'codArticulo' => (string) $row->codigo,
                'descripcion' => (string) ($row->descripcion ?? ''),
                'porcIva' => round((float) ($row->porc_iva ?? 0), 4),
                'bonificacion' => round((float) ($row->bonificacion ?? 0), 4),
                'precio' => round((float) ($row->precio ?? 0), 2),
                'equivalenciaVentas' => CargaUnidadesVentaConverter::resolveEquivalenciaVentas(
                    $row->equivalencia_ventas ?? 1,
                ),
                'disponibleNeto' => round((float) ($row->disponible_neto ?? 0), 2),
                'disponibleNetoBase' => $disponibleNetoBase !== null
                    ? round((float) $disponibleNetoBase, 2)
                    : null,
                'stockeable' => filter_var($row->stockeable ?? true, FILTER_VALIDATE_BOOLEAN),
                'especial' => filter_var($row->especial ?? false, FILTER_VALIDATE_BOOLEAN),
            ];
        }, $rows);
    }
}