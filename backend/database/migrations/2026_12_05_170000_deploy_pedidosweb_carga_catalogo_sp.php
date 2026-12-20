<?php

use App\Support\Installation\PedidosWebSdkSqlDeployer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * CC #29 slice B-1 — SP catálogos carga.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'sqlsrv') {
            return;
        }

        if (
            ! Schema::hasTable('pq_pedidosweb_perfil')
            && ! Schema::hasTable('pq_pedidosweb_condventa')
            && ! Schema::hasTable('pq_pedidosweb_clientesde')
        ) {
            return;
        }

        $path = database_path('sp/pq_sp_pedidosweb_carga_catalogo_core.sql');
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