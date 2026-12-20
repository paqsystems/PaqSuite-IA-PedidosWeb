<?php

namespace App\Services\PedidosWeb;

use App\Models\User;
use App\Repositories\Sp\PedidosWebSpDashboardRepository;
use App\Repositories\Sp\PedidosWebSpVisibleClientsRepository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

final class DashboardOperativoService
{
    /** @var list<int> */
    private const ESTADOS_MES_EN_CURSO = [0, 1, 2, 3, 98, 99];

    public function __construct(
        private readonly PedidosWebSpVisibleClientsRepository $visibleClientsRepository,
        private readonly PedidosWebSpDashboardRepository $dashboardRepository,
        private readonly PedidosWebParameterService $parameterService,
    ) {}

    /**
     * Indica si un pedido en estado 0 o -1 cuenta para KPI pedidos ingresados (regla AMB-C09).
     */
    public static function pedidoIngresadoCuentaEnKpi(
        int $estado,
        ?Carbon $ultimaActividad,
        Carbon $now,
        int $minutosWeb
    ): bool {
        if ($estado === 0) {
            return true;
        }

        if ($estado !== -1) {
            return false;
        }

        if ($ultimaActividad === null) {
            return true;
        }

        return $ultimaActividad->lt($now->copy()->subMinutes($minutosWeb));
    }

    /**
     * @return array<string, mixed>
     */
    public function obtener(User $user): array
    {
        if (! $this->dashboardRepository->hasPedidosTables()) {
            return $this->emptyResult();
        }

        $userId = (int) $user->id;
        if ($this->visibleClientsRepository->listCodClientsForUser($userId) === []) {
            return $this->emptyResult();
        }

        $now = Carbon::now();
        $inactividadUmbral = $now->copy()->subMinutes($this->parameterService->getMinutosWeb())->format('Y-m-d H:i:s');

        $kpis = $this->dashboardRepository->getKpis($userId, $inactividadUmbral);

        return [
            'moneda' => [
                'simbolo' => $this->parameterService->getMonedaSimbolo(),
                'codigo' => $this->parameterService->getMonedaCodigo(),
            ],
            'presupuestosActivos' => [
                'cantidad' => $kpis['presupuesto_cantidad'],
                'importe' => $kpis['presupuesto_importe'],
                'unidades' => $kpis['presupuesto_unidades'],
            ],
            'pedidosIngresados' => [
                'cantidad' => $kpis['ingresados_cantidad'],
                'importe' => $kpis['ingresados_importe'],
                'unidades' => $kpis['ingresados_unidades'],
            ],
            'pedidosPendientes' => [
                'cantidad' => $kpis['pendientes_cantidad'],
                'importe' => $kpis['pendientes_importe'],
                'unidades' => $kpis['pendientes_unidades'],
            ],
            'topClientePresupuestos' => $this->dashboardRepository->getTopCliente($userId, 'presupuesto', $inactividadUmbral),
            'topClientePedidosIngresados' => $this->dashboardRepository->getTopCliente($userId, 'ingresados', $inactividadUmbral),
            'fechaCalculo' => $now->toIso8601String(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function resumenMensual(User $user): array
    {
        $now = Carbon::now();

        if (! $this->dashboardRepository->hasPedidosTables()) {
            return $this->emptyMesEnCursoResult($now);
        }

        $userId = (int) $user->id;
        if ($this->visibleClientsRepository->listCodClientsForUser($userId) === []) {
            return $this->emptyMesEnCursoResult($now);
        }

        $rows = (new Collection($this->dashboardRepository->listMesEnCurso($userId)))
            ->keyBy(static fn (array $row): int => $row['estado']);

        return [
            'anio' => (int) $now->year,
            'mes' => (int) $now->month,
            'porEstado' => $this->mapPorEstado($rows),
            'fechaCalculo' => $now->toIso8601String(),
        ];
    }

    /**
     * @param  Collection<int, array{estado: int, cantidad: int, importe: float, unidades: float}>  $rowsByEstado
     * @return list<array<string, int|float>>
     */
    private function mapPorEstado(Collection $rowsByEstado): array
    {
        $porEstado = [];

        foreach (self::ESTADOS_MES_EN_CURSO as $estado) {
            $row = $rowsByEstado->get($estado);
            $porEstado[] = [
                'estado' => $estado,
                'cantidad' => (int) ($row['cantidad'] ?? 0),
                'importe' => (float) ($row['importe'] ?? 0),
                'unidades' => (float) ($row['unidades'] ?? 0),
            ];
        }

        return $porEstado;
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyMesEnCursoResult(Carbon $now): array
    {
        return [
            'anio' => (int) $now->year,
            'mes' => (int) $now->month,
            'porEstado' => $this->mapPorEstado(new Collection),
            'fechaCalculo' => $now->toIso8601String(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyResult(): array
    {
        return [
            'moneda' => [
                'simbolo' => $this->parameterService->getMonedaSimbolo(),
                'codigo' => $this->parameterService->getMonedaCodigo(),
            ],
            'presupuestosActivos' => ['cantidad' => 0, 'importe' => 0, 'unidades' => 0],
            'pedidosIngresados' => ['cantidad' => 0, 'importe' => 0, 'unidades' => 0],
            'pedidosPendientes' => ['cantidad' => 0, 'importe' => 0, 'unidades' => 0],
            'topClientePresupuestos' => ['cod_client' => '', 'razon_social' => '', 'importe' => 0],
            'topClientePedidosIngresados' => ['cod_client' => '', 'razon_social' => '', 'importe' => 0],
            'fechaCalculo' => now()->toIso8601String(),
        ];
    }
}