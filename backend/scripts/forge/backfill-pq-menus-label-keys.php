<?php

declare(strict_types=1);

/**
 * Reparación idempotente antes de installation:update en BDs tenant legacy.
 * Evita fallo GEN menús: ALTER label_key / labelKey NOT NULL con filas NULL.
 *
 * Uso (conexión sqlsrv ya apuntando a la BD tenant):
 *   php scripts/forge/backfill-pq-menus-label-keys.php
 */

require dirname(__DIR__, 2) . '/vendor/autoload.php';
$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$bootstrapTenant = require __DIR__.'/bootstrap-maintenance-tenant-connection.php';
$bootstrapTenant($app);

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

if (DB::connection()->getDriverName() !== 'sqlsrv') {
    echo "skip: not sqlsrv\n";
    exit(0);
}

if (! Schema::hasTable('pq_menus')) {
    echo "skip: no pq_menus\n";
    exit(0);
}

$dbName = DB::connection()->getDatabaseName();
echo "DB: {$dbName}\n";

if (Schema::hasColumn('pq_menus', 'label_key')) {
    $updated = DB::update(
        "UPDATE dbo.pq_menus
         SET label_key = 'menu.' + COALESCE(NULLIF(LTRIM(RTRIM(procedimiento)), ''), 'node_' + CAST(id AS NVARCHAR(20)))
         WHERE label_key IS NULL OR label_key = ''"
    );
    echo "label_key backfill rows: {$updated}\n";
}

if (Schema::hasColumn('pq_menus', 'labelKey')) {
    $updatedKey = DB::update(
        "UPDATE dbo.pq_menus
         SET labelKey = COALESCE(
             NULLIF(LTRIM(RTRIM(labelKey)), ''),
             label_key,
             'menu.' + COALESCE(NULLIF(LTRIM(RTRIM(procedimiento)), ''), 'node_' + CAST(id AS NVARCHAR(20)))
         )
         WHERE labelKey IS NULL OR labelKey = ''"
    );
    echo "labelKey backfill rows: {$updatedKey}\n";
}

echo "OK\n";