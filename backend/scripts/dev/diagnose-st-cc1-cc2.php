<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo 'DB: ', DB::connection()->getDriverName(), ' / ', DB::connection()->getDatabaseName(), PHP_EOL;
echo 'PIVOTS_ENABLED config: ', config('paqsuite_mvp.pivotsEnabled') ? 'true' : 'false', PHP_EOL;

foreach (['pq_pivots_consultas', 'PQ_parametros_gral', 'PQ_PARAMETROS_GRAL'] as $table) {
    echo 'Schema has ', $table, ': ', Schema::hasTable($table) ? 'yes' : 'no', PHP_EOL;
}

try {
    $pivotCount = DB::table('pq_pivots_consultas')->where('activo', true)->count();
    echo 'pq_pivots_consultas activos: ', $pivotCount, PHP_EOL;
    foreach (
        [
            'CONSULTA_DEUDA',
            'CONSULTA_DETALLE_PEDIDOS',
            'CONSULTA_PEDIDOS_INGRESADOS',
            'CONSULTA_PEDIDOS_PENDIENTES',
            'CONSULTA_PRESUPUESTOS_ACTIVOS',
        ] as $consultaId
    ) {
        $row = DB::table('pq_pivots_consultas')->where('consulta_id', $consultaId)->first();
        echo $consultaId, ': ', $row ? 'found pivot_habilitado=' . ($row->pivot_habilitado ?? '?') : 'NOT FOUND', PHP_EOL;
    }
} catch (Throwable $e) {
    echo 'pq_pivots error: ', $e->getMessage(), PHP_EOL;
}

$paramTables = array_column(
    DB::select("SELECT name FROM sys.tables WHERE name LIKE '%parametros%' OR name LIKE '%PARAMETROS%' ORDER BY name"),
    'name'
);
echo 'Tablas parametro-like: ', $paramTables === [] ? '(ninguna)' : implode(', ', $paramTables), PHP_EOL;

$paramTable = Schema::hasTable('PQ_parametros_gral') ? 'PQ_parametros_gral' : (Schema::hasTable('PQ_PARAMETROS_GRAL') ? 'PQ_PARAMETROS_GRAL' : null);
if ($paramTable) {
    $count = DB::table($paramTable)->whereRaw('LOWER(Programa) = ?', ['pedidosweb'])->count();
    echo $paramTable, ' PedidosWeb rows: ', $count, PHP_EOL;
}

try {
    $repo = app(PaqSuite\LaravelCore\Parametros\Contracts\ParametroRepository::class);
    $items = $repo->listByPrograma('PedidosWeb');
    echo 'ParametroRepository list PedidosWeb: ', count($items), ' items', PHP_EOL;
} catch (Throwable $e) {
    echo 'ParametroRepository error: ', $e->getMessage(), PHP_EOL;
}

try {
    $sp = app(App\Repositories\Sp\PedidosWebSpCaller::class);
    $rows = $sp->call('pq_sp_pedidosweb_parametros_list', ['programa' => 'PedidosWeb']);
    echo 'SP parametros_list rows: ', count($rows), PHP_EOL;
} catch (Throwable $e) {
    echo 'SP parametros_list error: ', $e->getMessage(), PHP_EOL;
}