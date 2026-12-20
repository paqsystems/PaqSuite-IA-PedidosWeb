<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use App\Support\SqlSchemaPresence;

final class PedidosWebSpDashboardRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
    ) {}

    public function hasPedidosTables(): bool
    {
        return SqlSchemaPresence::hasTable('pq_pedidosweb_pedidoscabecera');
    }

    /**
     * @return array{
     *     presupuesto_cantidad: int,
     *     presupuesto_importe: float,
     *     presupuesto_unidades: float,
     *     ingresados_cantidad: int,
     *     ingresados_importe: float,
     *     ingresados_unidades: float,
     *     pendientes_cantidad: int,
     *     pendientes_importe: float,
     *     pendientes_unidades: float
     * }
     */
    public function getKpis(int $userId, string $inactividadUmbral): array
    {
        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_dashboard_kpis_get', [
            'user_id' => $userId,
            'inactividad_umbral' => $inactividadUmbral,
        ]);

        if ($row === null) {
            return $this->emptyKpis();
        }

        return [
            'presupuesto_cantidad' => (int) ($row->presupuesto_cantidad ?? 0),
            'presupuesto_importe' => (float) ($row->presupuesto_importe ?? 0),
            'presupuesto_unidades' => (float) ($row->presupuesto_unidades ?? 0),
            'ingresados_cantidad' => (int) ($row->ingresados_cantidad ?? 0),
            'ingresados_importe' => (float) ($row->ingresados_importe ?? 0),
            'ingresados_unidades' => (float) ($row->ingresados_unidades ?? 0),
            'pendientes_cantidad' => (int) ($row->pendientes_cantidad ?? 0),
            'pendientes_importe' => (float) ($row->pendientes_importe ?? 0),
            'pendientes_unidades' => (float) ($row->pendientes_unidades ?? 0),
        ];
    }

    /**
     * @return array{cod_client: string, razon_social: string, importe: float}
     */
    public function getTopCliente(int $userId, string $bucket, string $inactividadUmbral): array
    {
        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_dashboard_top_cliente_get', [
            'user_id' => $userId,
            'bucket' => $bucket,
            'inactividad_umbral' => $inactividadUmbral,
        ]);

        if ($row === null) {
            return [
                'cod_client' => '',
                'razon_social' => '',
                'importe' => 0.0,
            ];
        }

        return [
            'cod_client' => trim((string) ($row->cod_cliente ?? '')),
            'razon_social' => trim((string) ($row->razon_social ?? '')),
            'importe' => (float) ($row->importe ?? 0),
        ];
    }

    /**
     * @return list<array{estado: int, cantidad: int, importe: float, unidades: float}>
     */
    public function listMesEnCurso(int $userId): array
    {
        $rows = $this->spCaller->call('pq_sp_pedidosweb_dashboard_mes_en_curso_list', [
            'user_id' => $userId,
        ]);

        return array_values(array_map(static function (object $row): array {
            return [
                'estado' => (int) ($row->estado ?? 0),
                'cantidad' => (int) ($row->cantidad ?? 0),
                'importe' => (float) ($row->importe ?? 0),
                'unidades' => (float) ($row->unidades ?? 0),
            ];
        }, $rows));
    }

    /**
     * @return array{
     *     presupuesto_cantidad: int,
     *     presupuesto_importe: float,
     *     presupuesto_unidades: float,
     *     ingresados_cantidad: int,
     *     ingresados_importe: float,
     *     ingresados_unidades: float,
     *     pendientes_cantidad: int,
     *     pendientes_importe: float,
     *     pendientes_unidades: float
     * }
     */
    private function emptyKpis(): array
    {
        return [
            'presupuesto_cantidad' => 0,
            'presupuesto_importe' => 0.0,
            'presupuesto_unidades' => 0.0,
            'ingresados_cantidad' => 0,
            'ingresados_importe' => 0.0,
            'ingresados_unidades' => 0.0,
            'pendientes_cantidad' => 0,
            'pendientes_importe' => 0.0,
            'pendientes_unidades' => 0.0,
        ];
    }
}