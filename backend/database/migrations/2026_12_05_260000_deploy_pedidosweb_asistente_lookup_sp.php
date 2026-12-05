<?php

use App\Support\Installation\PedidosWebSdkSqlDeployer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * CC #29 slice C-4 — SP búsqueda clientes visibles (asistente carga).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'sqlsrv') {
            return;
        }

        if (! Schema::hasTable('pq_pedidosweb_clientes')) {
            return;
        }

        $path = database_path('sp/pq_sp_pedidosweb_visible_clientes_core.sql');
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
    }
};