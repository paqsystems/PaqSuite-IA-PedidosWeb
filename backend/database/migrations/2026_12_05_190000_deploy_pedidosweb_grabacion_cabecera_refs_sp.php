<?php

use App\Support\Installation\PedidosWebSdkSqlDeployer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * CC #29 slice B-3 — SP validación refs cabecera grabación.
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

        if (! Schema::hasColumn('pq_pedidosweb_clientes', 'inhabilitado')) {
            DB::unprepared(
                'ALTER TABLE dbo.pq_pedidosweb_clientes ADD inhabilitado BIT NOT NULL '
                .'CONSTRAINT DF_pq_pedidosweb_clientes_inhabilitado DEFAULT (0);'
            );
        }

        $path = database_path('sp/pq_sp_pedidosweb_grabacion_cabecera_refs_core.sql');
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