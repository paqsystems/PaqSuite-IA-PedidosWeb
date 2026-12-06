<?php

namespace App\Services\PedidosWeb;

use App\Models\User;
use App\Repositories\Sp\PedidosWebSpComprobanteConsultaRepository;
use App\Services\Visibility\PedidosWebVisibilityGuard;
use App\Services\Visibility\VisibilityPermissionGuard;
use App\Support\ConsultaFechaProcesoFormatter;
use App\Support\ConsultaPaginacion;
use Illuminate\Support\Facades\Schema;

final class ConsultaListadoService
{
    public function __construct(
        private readonly PedidosWebParameterService $parameterService,
        private readonly PedidosWebVisibilityGuard $pedidosWebVisibilityGuard,
        private readonly VisibilityPermissionGuard $visibilityPermissionGuard,
        private readonly StockConsultaService $stockConsultaService,
        private readonly DeudaConsultaService $deudaConsultaService,
        private readonly ChequesConsultaService $chequesConsultaService,
        private readonly HistorialVentasConsultaService $historialVentasConsultaService,
        private readonly PedidosWebSpComprobanteConsultaRepository $comprobanteConsultaRepository,
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function pedidosIngresados(User $user, array $filters): array
    {
        $pageData = $this->listComprobantes($user, $filters, 'ingresados', null, 'codPedido');
        $permisos = $this->resolveCargaPermisos($user);
        $noModifica = $this->parameterService->getNoModificaPedido();
        $noElimina = $this->parameterService->getNoEliminaPedido();

        return [
            ...$pageData,
            'items' => array_map(function (array $item) use ($permisos, $noModifica, $noElimina): array {
                $estado = (int) $item['estado'];

                return [
                    ...$item,
                    'puedeEditar' => $permisos['modi'] && ! $noModifica && in_array($estado, [0, -1], true),
                    'puedeEliminar' => $permisos['baja'] && ! $noElimina && $estado === 0,
                    'puedeCopiar' => $permisos['alta'],
                ];
            }, $pageData['items']),
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function pedidosPendientes(User $user, array $filters): array
    {
        $pageData = $this->listComprobantes($user, $filters, 'pendientes', null, 'codPedido');
        $permisos = $this->resolveCargaPermisos($user);

        return [
            ...$pageData,
            'items' => array_map(fn (array $item): array => [
                ...$item,
                'puedeEditar' => false,
                'puedeEliminar' => false,
                'puedeCopiar' => $permisos['alta'],
            ], $pageData['items']),
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function presupuestos(User $user, array $filters): array
    {
        $estado = (int) ($filters['estado'] ?? 99);
        $pageData = $this->listComprobantes($user, $filters, 'presupuesto', $estado, 'codPresupuesto');
        $permisos = $this->resolveCargaPermisos($user);
        $noModifica = $this->parameterService->getNoModificaPedido();
        $esActivo = $estado === 99;

        return [
            ...$pageData,
            'items' => array_map(function (array $item) use ($permisos, $noModifica, $esActivo): array {
                $cierre = $item['cierre'] ?? null;
                unset($item['cierre']);

                $row = [
                    ...$item,
                    'puedeEditar' => $esActivo && $permisos['modi'] && ! $noModifica,
                    'puedeConvertir' => $esActivo && $permisos['alta'],
                    'puedeCerrar' => $esActivo && $permisos['modi'],
                    'puedeCopiar' => $esActivo && $permisos['alta'],
                ];

                if (! $esActivo && is_array($cierre)) {
                    $row['cierre'] = $cierre;
                }

                return $row;
            }, $pageData['items']),
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function stock(array $filters): array
    {
        return $this->stockConsultaService->listar($filters);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function deuda(User $user, array $filters): array
    {
        return $this->deudaConsultaService->listar($user, $filters);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function cheques(User $user, array $filters): array
    {
        return $this->chequesConsultaService->listar($user, $filters);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function historialVentas(User $user, array $filters): array
    {
        return $this->historialVentasConsultaService->listar($user, $filters);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{
     *   items: list<array<string, mixed>>,
     *   page: int,
     *   page_size: int,
     *   total: int,
     *   total_pages: int,
     *   metadata: array{fecha_proceso: string}
     * }
     */
    private function listComprobantes(
        User $user,
        array $filters,
        string $listado,
        ?int $estado,
        string $codigoKey,
    ): array {
        $page = ConsultaPaginacion::resolvePage($filters['page'] ?? null);
        $pageSize = ConsultaPaginacion::resolvePageSize($filters['page_size'] ?? null);

        if (! Schema::hasTable('pq_pedidosweb_pedidoscabecera')) {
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

        $codCliente = $this->resolveCodCliente($user, $filters);

        $pageData = $this->comprobanteConsultaRepository->listPaginated(
            (int) $user->id,
            $listado,
            $estado,
            $codCliente,
            $page,
            $pageSize,
            $codigoKey,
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
     * @return array{alta: bool, modi: bool, baja: bool}
     */
    private function resolveCargaPermisos(User $user): array
    {
        $procedimiento = (string) config('paqsuite_visibility.procedimientos.cargaComprobantes');

        return [
            'alta' => $this->visibilityPermissionGuard->hasPermission($user, $procedimiento, 'alta'),
            'modi' => $this->visibilityPermissionGuard->hasPermission($user, $procedimiento, 'modi'),
            'baja' => $this->visibilityPermissionGuard->hasPermission($user, $procedimiento, 'baja'),
        ];
    }
}