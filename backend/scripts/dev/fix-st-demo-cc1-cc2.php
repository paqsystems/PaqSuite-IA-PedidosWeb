<?php

declare(strict_types=1);

/**
 * Reparación idempotente ST CC #1 (catálogo pivot) y CC #2 (SP + PQ_parametros_gral + seed).
 * No ejecuta bootstrap destructivo ni DROP de tablas PedidosWeb.
 */

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\Seed\PedidosWebDevSchemaBootstrap;
use App\Services\Seed\PqParametrosGralPedidosWebSeeder;
use Database\Seeders\Pivots\PivotCatalogPilotSeeder;
use Illuminate\Support\Facades\DB;

echo 'DB: ', DB::connection()->getDatabaseName(), PHP_EOL;

echo "→ Seed catálogo pivot (PivotCatalogPilotSeeder)...", PHP_EOL;
(new PivotCatalogPilotSeeder())->run();
echo "  OK", PHP_EOL;

$sqlPath = dirname(__DIR__, 2) . '/database/sp/pq_sp_pedidosweb_parametros_core.sql';
if (! is_file($sqlPath)) {
    fwrite(STDERR, "No se encontró SP: {$sqlPath}\n");
    exit(1);
}
echo '→ Desplegar SP parametros...', PHP_EOL;
$sql = (string) file_get_contents($sqlPath);
$batches = preg_split('/^\s*GO\s*$/mi', $sql) ?: [];
foreach ($batches as $batch) {
    $batch = trim($batch);
    if ($batch === '') {
        continue;
    }
    DB::unprepared($batch);
}
echo '  OK (', count(array_filter($batches, static fn ($b) => trim((string) $b) !== '')), ' batches)', PHP_EOL;

echo '→ PQ_parametros_gral (create if missing) + seed claves PedidosWeb...', PHP_EOL;
app(PedidosWebDevSchemaBootstrap::class)->ensureParametrosGralTable();
$jsonPath = dirname(base_path()) . '/docs/backend/seed/PQ_PARAMETROS_GRAL/PQ_PARAMETROS_GRAL.PedidosWeb.seed.json';
$inserted = app(PqParametrosGralPedidosWebSeeder::class)->insertMissingFromJsonFile($jsonPath);
echo "  insertMissing: {$inserted} filas nuevas", PHP_EOL;

echo PHP_EOL . '--- Diagnóstico ---', PHP_EOL;
passthru(PHP_BINARY . ' ' . escapeshellarg(__DIR__ . '/diagnose-st-cc1-cc2.php'));