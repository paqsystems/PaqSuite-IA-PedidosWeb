<?php

namespace App\Services\PedidosWeb;

use App\Repositories\Sp\PedidosWebSpStockConsultaRepository;
use App\Support\ConsultaPaginacion;
use Illuminate\Support\Facades\Schema;

/**
 * Consulta de stock — agregación en SQL (una pasada por página).
 *
 * @see docs/02-producto/PedidosWeb/consulta-stock.md
 */
final class StockConsultaService
{
    public function __construct(
        private readonly PedidosWebSpStockConsultaRepository $stockConsultaRepository,
    ) {}

    /**
     * Disponibilidad informativa para listbox de carga (solo stock ERP, sin pedidos web).
     *
     * @param  list<string>  $codigos
     * @return array<string, array{disponibleNeto: float, disponibleNetoBase: float|null}>
     *
     * @see docs/02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md §3.1
     */
    public function lookupDisponibilidadCargaPorCodigos(array $codigos): array
    {
        if (! Schema::hasTable('pq_pedidosweb_stock')) {
            return [];
        }

        return $this->stockConsultaRepository->lookupDisponibilidadPorCodigos($codigos, incluirComprometidoWeb: false);
    }

    /**
     * Disponibilidad informativa con pedidos web (consulta stock y refresh por codigos).
     *
     * @param  list<string>  $codigos
     * @return array<string, array{disponibleNeto: float, disponibleNetoBase: float|null}>
     */
    public function lookupDisponibilidadPorCodigos(array $codigos): array
    {
        if (! Schema::hasTable('pq_pedidosweb_stock')) {
            return [];
        }

        return $this->stockConsultaRepository->lookupDisponibilidadPorCodigos($codigos, incluirComprometidoWeb: true);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function listar(array $filters): array
    {
        $page = ConsultaPaginacion::resolvePage($filters['page'] ?? null);
        $pageSize = ConsultaPaginacion::resolvePageSize($filters['page_size'] ?? null);

        if (! Schema::hasTable('pq_pedidosweb_stock')) {
            return $this->emptyResult($page, $pageSize);
        }

        return $this->stockConsultaRepository->listPaginated($filters, $page, $pageSize);
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyResult(int $page, int $pageSize): array
    {
        return [
            'items' => [],
            'page' => $page,
            'page_size' => $pageSize,
            'total' => 0,
            'total_pages' => 0,
            'metadata' => [
                'fecha_proceso' => null,
            ],
        ];
    }
}