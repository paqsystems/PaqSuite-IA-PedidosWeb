<?php

namespace App\Services\PedidosWeb;

use App\Models\User;
use App\Repositories\Sp\PedidosWebSpHistorialVentasConsultaRepository;
use App\Services\Visibility\PedidosWebVisibilityGuard;
use App\Support\ConsultaPaginacion;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

/**
 * Consulta historial de ventas detallado — columnas ERP.
 *
 * @see docs/02-producto/PedidosWeb/consulta-historial-ventas.md
 */
final class HistorialVentasConsultaService
{
    public function __construct(
        private readonly PedidosWebVisibilityGuard $visibilityGuard,
        private readonly PedidosWebParameterService $parameterService,
        private readonly PedidosWebSpHistorialVentasConsultaRepository $historialVentasConsultaRepository,
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function listar(User $user, array $filters): array
    {
        if (! Schema::hasTable('pq_pedidosweb_ventadetallada')) {
            return $this->emptyResult($filters);
        }

        $dias = $this->parameterService->getDiasVentasDetalladas();
        $page = ConsultaPaginacion::resolvePage($filters['page'] ?? null);
        $pageSize = ConsultaPaginacion::resolvePageSize($filters['page_size'] ?? null);
        $codCliente = $this->resolveCodCliente($user, $filters);
        [$fechaDesde, $fechaHasta] = $this->resolveFechas($filters);

        $pageData = $this->historialVentasConsultaRepository->listPaginated(
            (int) $user->id,
            $codCliente,
            $fechaDesde,
            $fechaHasta,
            $dias,
            $page,
            $pageSize,
        );

        return [
            'items' => $pageData['items'],
            'page' => $pageData['page'],
            'page_size' => $pageData['page_size'],
            'total' => $pageData['total'],
            'total_pages' => $pageData['total_pages'],
            'metadata' => [
                'fecha_proceso' => $pageData['metadata']['fecha_proceso'],
                'dias_ventas_detalladas' => $dias,
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function resolveCodCliente(User $user, array $filters): ?string
    {
        $codCliente = filled($filters['cod_cliente'] ?? null)
            ? trim((string) $filters['cod_cliente'])
            : null;

        if ($codCliente !== null) {
            $this->visibilityGuard->ensureCodClienteVisible($user, $codCliente);

            return $codCliente;
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{0: string|null, 1: string|null}
     */
    private function resolveFechas(array $filters): array
    {
        $fechaDesde = filled($filters['fecha_desde'] ?? null)
            ? Carbon::parse((string) $filters['fecha_desde'])->toDateString()
            : null;
        $fechaHasta = filled($filters['fecha_hasta'] ?? null)
            ? Carbon::parse((string) $filters['fecha_hasta'])->toDateString()
            : null;

        return [$fechaDesde, $fechaHasta];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    private function emptyResult(array $filters): array
    {
        $page = ConsultaPaginacion::resolvePage($filters['page'] ?? null);
        $pageSize = ConsultaPaginacion::resolvePageSize($filters['page_size'] ?? null);
        $dias = $this->parameterService->getDiasVentasDetalladas();

        return [
            'items' => [],
            'page' => $page,
            'page_size' => $pageSize,
            'total' => 0,
            'total_pages' => 0,
            'metadata' => [
                'fecha_proceso' => null,
                'dias_ventas_detalladas' => $dias,
            ],
        ];
    }
}