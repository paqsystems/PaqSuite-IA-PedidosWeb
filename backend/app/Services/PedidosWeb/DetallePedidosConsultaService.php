<?php

namespace App\Services\PedidosWeb;

use App\Models\User;
use App\Repositories\Sp\PedidosWebSpDetallePedidosConsultaRepository;
use App\Services\Visibility\PedidosWebVisibilityGuard;
use App\Support\ConsultaFechaProcesoFormatter;
use App\Support\ConsultaPaginacion;
use Illuminate\Support\Facades\Schema;

final class DetallePedidosConsultaService
{
    public function __construct(
        private readonly PedidosWebVisibilityGuard $pedidosWebVisibilityGuard,
        private readonly PedidosWebSpDetallePedidosConsultaRepository $detallePedidosConsultaRepository,
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function listar(User $user, array $filters): array
    {
        $page = ConsultaPaginacion::resolvePage($filters['page'] ?? null);
        $pageSize = ConsultaPaginacion::resolvePageSize($filters['page_size'] ?? null);

        if (! Schema::hasTable('pq_pedidosweb_pedidosdetalle')
            || ! Schema::hasTable('pq_pedidosweb_pedidoscabecera')) {
            return $this->emptyResult($page, $pageSize);
        }

        $codCliente = $this->resolveCodCliente($user, $filters);
        $codPedido = filled($filters['cod_pedido'] ?? null) ? trim((string) $filters['cod_pedido']) : null;
        $estado = filled($filters['estado'] ?? null) ? (int) $filters['estado'] : null;
        $q = filled($filters['q'] ?? null) ? trim((string) $filters['q']) : null;

        $pageData = $this->detallePedidosConsultaRepository->listPaginated(
            (int) $user->id,
            $codCliente,
            $codPedido,
            $estado,
            $q,
            $page,
            $pageSize,
        );

        return [
            ...$pageData,
            'metadata' => [
                'fecha_proceso' => ConsultaFechaProcesoFormatter::now(),
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function resolveCodCliente(User $user, array $filters): ?string
    {
        if (! filled($filters['cod_cliente'] ?? null)) {
            return null;
        }

        $codCliente = trim((string) $filters['cod_cliente']);
        $this->pedidosWebVisibilityGuard->ensureCodClienteVisible($user, $codCliente);

        return $codCliente;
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
                'fecha_proceso' => ConsultaFechaProcesoFormatter::now(),
            ],
        ];
    }
}