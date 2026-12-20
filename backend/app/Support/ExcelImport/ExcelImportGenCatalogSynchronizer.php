<?php

declare(strict_types=1);

namespace App\Support\ExcelImport;

use App\Models\PqExcelProceso;
use App\Models\PqExcelProcesoCampo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Proyecta catálogo host (pq_excel_procesos / pq_excel_procesos_campos) a columnas GEN-14
 * consumidas por pq_sp_excel_core (PQ_EXCEL_PROCESOS / PQ_EXCEL_PROCESO_COLUMNAS).
 */
final class ExcelImportGenCatalogSynchronizer
{
    public function syncAllActiveProcesses(): int
    {
        if (! $this->genTablesReady()) {
            return 0;
        }

        $synced = 0;
        foreach (
            PqExcelProceso::query()->where('activo', true)->get() as $proceso
        ) {
            $this->syncProcessRow($proceso);
            $synced += $this->syncColumnRows($proceso);
        }

        return $synced;
    }

    public function syncProcessCode(string $codigoProceso): void
    {
        if (! $this->genTablesReady()) {
            return;
        }

        $proceso = PqExcelProceso::query()
            ->where('codigo_proceso', $codigoProceso)
            ->where('activo', true)
            ->first();

        if ($proceso === null) {
            DB::table('pq_excel_proceso_columnas')->where('proceso_codigo', $codigoProceso)->delete();

            return;
        }

        $this->syncProcessRow($proceso);
        $this->syncColumnRows($proceso);
    }

    private function genTablesReady(): bool
    {
        return Schema::hasTable('pq_excel_procesos')
            && Schema::hasColumn('pq_excel_procesos', 'menu_process_code')
            && Schema::hasTable('pq_excel_proceso_columnas');
    }

    private function syncProcessRow(PqExcelProceso $proceso): void
    {
        $codigo = (string) $proceso->codigo_proceso;

        DB::table('pq_excel_procesos')
            ->where('id', $proceso->id)
            ->update([
                'menu_process_code' => (string) ($proceso->procedimiento_host ?? ''),
                'handler_class' => $proceso->handler_backend,
                'allow_partial' => (bool) $proceso->permite_procesamiento_parcial,
                'sheet_name' => $proceso->nombre_hoja_default,
                'is_active' => (bool) $proceso->activo,
            ]);
    }

    private function syncColumnRows(PqExcelProceso $proceso): int
    {
        $codigo = (string) $proceso->codigo_proceso;
        $now = now()->format('Y-m-d H:i:s');

        DB::table('pq_excel_proceso_columnas')->where('proceso_codigo', $codigo)->delete();

        $campos = PqExcelProcesoCampo::query()
            ->where('id_proceso', $proceso->id)
            ->where('activo', true)
            ->orderBy('orden_campo')
            ->orderBy('id')
            ->get();

        $rows = [];
        foreach ($campos as $campo) {
            $interno = (string) $campo->nombre_campo_interno;
            $rows[] = [
                'proceso_codigo' => $codigo,
                'column_key' => $interno,
                'header' => (string) $campo->nombre_columna_excel,
                'caption_key' => 'excelImport.column.'.$codigo.'.'.$this->captionSuffix($interno),
                'data_type' => $this->mapDataType((string) $campo->tipo_dato),
                'is_required' => (bool) $campo->es_columna_obligatoria_estructural,
                'orden' => (int) $campo->orden_campo,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($rows !== []) {
            DB::table('pq_excel_proceso_columnas')->insert($rows);
        }

        return count($rows);
    }

    private function mapDataType(string $tipo): string
    {
        return match ($tipo) {
            'entero' => 'int',
            'decimal' => 'decimal',
            'fecha' => 'date',
            'booleano' => 'bool',
            default => 'string',
        };
    }

    private function captionSuffix(string $interno): string
    {
        return match ($interno) {
            'cod_cliente' => 'codCliente',
            'cod_articulo' => 'codArticulo',
            'cod_condvta' => 'codCondvta',
            'cod_transpor' => 'codTranspor',
            'cod_lista' => 'codLista',
            'cod_perfil' => 'codPerfil',
            'fecha_entrega' => 'fechaEntrega',
            'bonif_renglon' => 'bonifRenglon',
            'precio_lista' => 'precioLista',
            'expreso_dire' => 'expresoDire',
            'id_de' => 'idDe',
            default => $interno,
        };
    }
}