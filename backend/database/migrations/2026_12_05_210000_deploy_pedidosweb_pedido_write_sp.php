<?php

use App\Support\Installation\PedidosWebSdkSqlDeployer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * CC #29 slice B-5 — SP grabación cabecera/detalle comprobante.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'sqlsrv') {
            return;
        }

        if (! Schema::hasTable('pq_pedidosweb_pedidoscabecera')) {
            return;
        }

        $path = database_path('sp/pq_sp_pedidosweb_pedido_write_core.sql');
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