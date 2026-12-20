<?php

namespace Database\Seeders\Pivots;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Catálogo pivot — listados de comprobantes (pedidos / presupuestos) bajo menú Pedidos.
 */
final class PivotCatalogListadosComprobanteSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('pq_pivots_consultas')) {
            return;
        }

        $this->seedPedidosIngresados();
        $this->seedPedidosPendientes();
        $this->seedPresupuestosActivos();
        $this->seedPresupuestosCerrados();
    }

    private function seedPedidosIngresados(): void
    {
        $consultaId = 'CONSULTA_PEDIDOS_INGRESADOS';

        $this->upsertConsulta($consultaId, [
            'nombre' => 'Pedidos ingresados',
            'descripcion' => 'Listado pedidos ingresados — pivot menú Pedidos',
            'fuente_tipo' => 'service',
            'fuente_nombre' => 'pedidos_ingresados',
            'procedimiento_host' => 'pw_pedidosingresados',
            'pivot_habilitado' => true,
            'admite_drilldown' => false,
            'pivot_base_json' => [
                'filas' => ['codCliente', 'razonSocial'],
                'columnas' => ['estado'],
                'valores' => [['campoId' => 'total', 'agregacion' => 'sum']],
                'filtrosInternos' => [],
                'mostrarSubtotales' => true,
                'mostrarTotalesGenerales' => true,
            ],
        ]);

        $this->seedComprobanteCampos($consultaId);
        $this->seedRestricciones($consultaId);
    }

    private function seedPedidosPendientes(): void
    {
        $consultaId = 'CONSULTA_PEDIDOS_PENDIENTES';

        $this->upsertConsulta($consultaId, [
            'nombre' => 'Pedidos pendientes',
            'descripcion' => 'Listado pedidos pendientes — pivot menú Pedidos',
            'fuente_tipo' => 'service',
            'fuente_nombre' => 'pedidos_pendientes',
            'procedimiento_host' => 'pw_pedidospendientes',
            'pivot_habilitado' => true,
            'admite_drilldown' => false,
            'pivot_base_json' => [
                'filas' => ['codCliente', 'razonSocial'],
                'columnas' => ['estado'],
                'valores' => [['campoId' => 'total', 'agregacion' => 'sum']],
                'filtrosInternos' => [],
                'mostrarSubtotales' => true,
                'mostrarTotalesGenerales' => true,
            ],
        ]);

        $this->seedComprobanteCampos($consultaId);
        $this->seedRestricciones($consultaId);
    }

    private function seedPresupuestosActivos(): void
    {
        $consultaId = 'CONSULTA_PRESUPUESTOS_ACTIVOS';

        $this->upsertConsulta($consultaId, [
            'nombre' => 'Presupuestos activos',
            'descripcion' => 'Presupuestos ingresados (activos) — pivot',
            'fuente_tipo' => 'service',
            'fuente_nombre' => 'presupuestos_activos',
            'procedimiento_host' => 'pw_presupuestosingresados',
            'pivot_habilitado' => true,
            'admite_drilldown' => false,
            'pivot_base_json' => [
                'filas' => ['codCliente', 'razonSocial'],
                'columnas' => [],
                'valores' => [['campoId' => 'total', 'agregacion' => 'sum']],
                'filtrosInternos' => [],
                'mostrarSubtotales' => true,
                'mostrarTotalesGenerales' => true,
            ],
        ]);

        $this->seedComprobanteCampos($consultaId);
        $this->seedRestricciones($consultaId);
    }

    private function seedPresupuestosCerrados(): void
    {
        $consultaId = 'CONSULTA_PRESUPUESTOS_CERRADOS';

        $this->upsertConsulta($consultaId, [
            'nombre' => 'Presupuestos cerrados',
            'descripcion' => 'Presupuestos cerrados — pivot',
            'fuente_tipo' => 'service',
            'fuente_nombre' => 'presupuestos_cerrados',
            'procedimiento_host' => 'pw_presupuestosingresados',
            'pivot_habilitado' => true,
            'admite_drilldown' => false,
            'pivot_base_json' => [
                'filas' => ['codCliente', 'razonSocial'],
                'columnas' => [],
                'valores' => [['campoId' => 'total', 'agregacion' => 'sum']],
                'filtrosInternos' => [],
                'mostrarSubtotales' => true,
                'mostrarTotalesGenerales' => true,
            ],
        ]);

        $this->seedComprobanteCampos($consultaId);
        $this->seedRestricciones($consultaId);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function upsertConsulta(string $consultaId, array $attributes): void
    {
        $pivotBase = $attributes['pivot_base_json'];
        unset($attributes['pivot_base_json']);

        DB::table('pq_pivots_consultas')->updateOrInsert(
            ['consulta_id' => $consultaId],
            array_merge([
                'version_definicion' => 1,
                'activo' => true,
                'configuracion_general_json' => json_encode([
                    'mostrarGrillaYPivot' => true,
                    'vistaInicial' => 'grilla',
                ], JSON_THROW_ON_ERROR),
                'exportacion_json' => json_encode([
                    'excelBasicoHabilitado' => true,
                    'excelFormateadoHabilitado' => true,
                    'incluirFiltrosAplicados' => true,
                    'incluirMetadatos' => true,
                ], JSON_THROW_ON_ERROR),
                'persistencia_json' => json_encode([
                    'habilitarDiseños' => true,
                ], JSON_THROW_ON_ERROR),
                'fecha_creacion' => now(),
                'usuario_creacion' => 'seed',
            ], $attributes, [
                'consulta_id' => $consultaId,
                'pivot_base_json' => json_encode($pivotBase, JSON_THROW_ON_ERROR),
            ])
        );
    }

    private function seedComprobanteCampos(string $consultaId): void
    {
        $dimension = ['fila', 'columna', 'valor'];
        $metrica = ['fila', 'columna', 'valor'];

        $campos = [
            ['codCliente', 'Cliente', 'string', 'dimension', $dimension, null, 10],
            ['razonSocial', 'Razón social', 'string', 'dimension', $dimension, null, 20],
            ['nombreFantasia', 'Nombre comercial', 'string', 'dimension', $dimension, null, 30],
            ['numero', 'Número', 'string', 'dimension', $dimension, null, 40],
            ['codPedido', 'Cód. comprobante', 'string', 'dimension', $dimension, null, 50],
            ['estado', 'Estado', 'number', 'dimension', $metrica, null, 60],
            ['fecha', 'Fecha', 'date', 'dimension', ['fila', 'columna'], null, 70],
            ['total', 'Total', 'number', 'metrica', $metrica, 'sum', 80],
            ['totalIva', 'Total c/ IVA', 'number', 'metrica', $metrica, 'sum', 90],
            ['importe', 'Importe', 'number', 'metrica', $metrica, 'sum', 100],
            ['codVended', 'Vendedor', 'string', 'dimension', $dimension, null, 110],
            ['vendedorDescripcion', 'Nombre vendedor', 'string', 'dimension', $dimension, null, 120],
        ];

        foreach ($campos as [$campoId, $nombreVisible, $tipoDato, $rolCampo, $roles, $agregacionDefault, $orden]) {
            $payload = [
                'nombre_tecnico' => $campoId,
                'nombre_visible' => $nombreVisible,
                'tipo_dato' => $tipoDato,
                'rol_campo' => $rolCampo,
                'roles_permitidos_json' => json_encode($roles, JSON_THROW_ON_ERROR),
                'orden' => $orden,
                'activo' => true,
                'agregacion_default' => $agregacionDefault,
                'agregaciones_permitidas_json' => $agregacionDefault !== null
                    ? json_encode(['sum', 'avg', 'min', 'max', 'count'], JSON_THROW_ON_ERROR)
                    : null,
                'formato_json' => null,
                'plantilla_global_id' => $agregacionDefault !== null ? 'PLANTILLA_METRICA_NUM' : null,
                'override_json' => null,
            ];

            DB::table('pq_pivots_campos')->updateOrInsert(
                [
                    'consulta_id' => $consultaId,
                    'campo_id' => $campoId,
                ],
                array_merge($payload, [
                    'consulta_id' => $consultaId,
                    'campo_id' => $campoId,
                ])
            );
        }
    }

    private function seedRestricciones(string $consultaId): void
    {
        DB::table('pq_pivots_validaciones')
            ->where('consulta_id', $consultaId)
            ->where('tipo_validacion', 'restricciones')
            ->delete();

        DB::table('pq_pivots_validaciones')->insert([
            'consulta_id' => $consultaId,
            'tipo_validacion' => 'restricciones',
            'configuracion_json' => json_encode([
                'maximoFilas' => 10,
                'maximoColumnas' => 10,
                'maximoMetricas' => 15,
                'maximoRegistrosBase' => 5000,
                'bloquearSiExcedeVolumen' => true,
                'requiereFiltroPrevio' => false,
            ], JSON_THROW_ON_ERROR),
            'activo' => true,
        ]);
    }
}