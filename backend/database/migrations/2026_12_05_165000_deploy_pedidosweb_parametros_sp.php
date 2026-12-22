<?php

use App\Support\Installation\PedidosWebSdkSqlDeployer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * CC #29 / ST — SP parámetros PedidosWeb (CabeceraInicial, dashboard umbral, etc.).
 * Debe existir antes de catálogos de carga y flujos que llaman PedidosWebParameterService.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'sqlsrv') {
            return;
        }

        if (! Schema::hasTable('PQ_parametros_gral') && ! Schema::hasTable('pq_parametros_gral')) {
            return;
        }

        $path = database_path('sp/pq_sp_pedidosweb_parametros_core.sql');
        if (! is_readable($path)) {
            return;
        }

        $sql = (string) file_get_contents($path);
        foreach (PedidosWebSdkSqlDeployer::splitGoBatches($sql) as $batch) {
            if ($batch === '') {
                continue;
            }
            DB::unprepared($batch);
        }
    }

    public function down(): void
    {
        // Sin DROP de procedimientos en downgrade.
    }
};