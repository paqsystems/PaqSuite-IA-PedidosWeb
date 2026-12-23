<?php

declare(strict_types=1);

/**
 * Despliega pq_sp_pedidosweb_parametros_* en la BD tenant actual (sqlsrv).
 * Idempotente. Usar tras installation:update si falta cabecera/dashboard por parámetros.
 */

require dirname(__DIR__, 2) . '/vendor/autoload.php';
$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$bootstrapTenant = require __DIR__.'/bootstrap-maintenance-tenant-connection.php';
$bootstrapTenant($app);

use App\Support\Installation\PedidosWebSdkSqlDeployer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

if (DB::connection()->getDriverName() !== 'sqlsrv') {
    echo "skip: not sqlsrv\n";
    exit(0);
}

if (! Schema::hasTable('PQ_parametros_gral') && ! Schema::hasTable('pq_parametros_gral')) {
    echo "skip: no PQ_parametros_gral\n";
    exit(0);
}

$path = database_path('sp/pq_sp_pedidosweb_parametros_core.sql');
if (! is_readable($path)) {
    fwrite(STDERR, "missing {$path}\n");
    exit(1);
}

echo 'DB: ', DB::connection()->getDatabaseName(), PHP_EOL;

$sql = (string) file_get_contents($path);
$batches = 0;
foreach (PedidosWebSdkSqlDeployer::splitGoBatches($sql) as $batch) {
    if ($batch === '') {
        continue;
    }
    DB::unprepared($batch);
    $batches++;
}

echo "parametros SP batches: {$batches}\nOK\n";