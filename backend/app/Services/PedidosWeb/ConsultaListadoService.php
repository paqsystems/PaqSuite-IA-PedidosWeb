<?php

namespace App\Services\PedidosWeb;

use App\Models\PqPedidoswebClienteDireccionEntrega;
use App\Models\PqPedidoswebPedidoCabecera;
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
     * @return array<string, mixed>
     */
    public function mapComprobanteForConsulta(PqPedidoswebPedidoCabecera $item, string $codigoKey = 'codPedido'): array
    {
        return $this->mapComprobanteItem($item, $codigoKey);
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

    /**
     * @return array<string, mixed>
     */
    private function mapComprobanteItem(PqPedidoswebPedidoCabecera $item, string $codigoKey): array
    {
        return [
            $codigoKey => (string) $item->cod_pedido,
            'codCliente' => (string) $item->cod_cliente,
            'razonSocial' => (string) ($item->cliente?->nombre ?? ''),
            'nombreFantasia' => $this->resolveNombreFantasia($item),
            'fecha' => optional($item->fecha)?->toIso8601String(),
            'nivel' => $item->nivel !== null ? (int) $item->nivel : null,
            'observaciones' => (string) ($item->observaciones ?? ''),
            'incluyeIva' => (bool) $item->incluye_iva,
            'moneda' => (int) ($item->moneda ?? 1),
            'estado' => (int) $item->estado,
            'fechaModif' => optional($item->fecha_modif)?->toIso8601String(),
            'total' => (float) $item->total,
            'totalIva' => (float) ($item->total_iva ?? 0),
            'leyenda1' => (string) ($item->leyenda_1 ?? ''),
            'leyenda2' => (string) ($item->leyenda_2 ?? ''),
            'leyenda3' => (string) ($item->leyenda_3 ?? ''),
            'leyenda4' => (string) ($item->leyenda_4 ?? ''),
            'leyenda5' => (string) ($item->leyenda_5 ?? ''),
            'descuento' => (float) ($item->descuento ?? 0),
            'bonif1' => (float) ($item->bonif_1 ?? 0),
            'bonif2' => (float) ($item->bonif_2 ?? 0),
            'bonif3' => (float) ($item->bonif_3 ?? 0),
            'codPerfil' => (string) ($item->cod_perfil ?? ''),
            'perfilDescripcion' => (string) ($item->perfil?->descripcion ?? ''),
            'codVended' => (string) ($item->cod_vended ?? ''),
            'vendedorDescripcion' => (string) ($item->vendedor?->nombre ?? ''),
            'codCondvta' => $item->cod_condvta !== null ? (int) $item->cod_condvta : null,
            'condicionVentaDescripcion' => (string) ($item->condicionVenta?->descripcion ?? ''),
            'idDe' => $item->id_de !== null ? (int) $item->id_de : null,
            'direccionEntregaDescripcion' => $this->resolveDireccionEntregaDescripcion($item),
            'codTranspor' => (string) ($item->cod_transpor ?? ''),
            'transporteDescripcion' => (string) ($item->transporte?->descripcion ?? ''),
            'listaPrecios' => $item->lista_precios !== null ? (int) $item->lista_precios : null,
            'listaPreciosDescripcion' => (string) ($item->listaPrecios?->descripcion ?? ''),
            'expreso' => (string) ($item->expreso ?? ''),
            'expresoDire' => (string) ($item->expreso_dire ?? ''),
            'fechaEntrega' => optional($item->fecha_entrega)?->toIso8601String(),
            'usuarioCreacion' => (string) ($item->usuario_creacion ?? ''),
            'fechaCreacion' => optional($item->fecha_creacion)?->toIso8601String(),
            'usuarioModificacion' => (string) ($item->usuario_modificacion ?? ''),
            'fechahoraInicioProceso' => optional($item->fechahora_inicio_proceso)?->toIso8601String(),
            'fechahoraUltimaActividad' => optional($item->fechahora_ultima_actividad)?->toIso8601String(),
            'numeroVisible' => (int) ($item->nro_visible ?? 0),
            'guidSufijo' => strtoupper(substr((string) $item->cod_pedido, -6)),
        ];
    }

    private function resolveNombreFantasia(PqPedidoswebPedidoCabecera $item): string
    {
        $fantasia = trim((string) ($item->cliente?->fantasia ?? ''));

        if ($fantasia !== '') {
            return $fantasia;
        }

        return (string) ($item->cliente?->nombre ?? '');
    }

    private function resolveDireccionEntregaDescripcion(PqPedidoswebPedidoCabecera $item): string
    {
        if ($item->id_de === null || ! filled($item->cod_cliente)) {
            return '';
        }

        return (string) (PqPedidoswebClienteDireccionEntrega::query()
            ->where('cod_client', $item->cod_cliente)
            ->where('id_de', $item->id_de)
            ->value('direccion') ?? '');
    }
}