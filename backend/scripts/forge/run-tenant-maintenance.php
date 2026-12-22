<?php

declare(strict_types=1);

/**
 * Uso: php scripts/forge/run-tenant-maintenance.php QUENTO [pedidosweb]
 * Backfill menús + SP parametros + installation:update en la BD del tenant.
 */

require dirname(__DIR__, 2) . '/vendor/autoload.php';
$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cliente = strtoupper(trim((string) ($argv[1] ?? '')));
$proyecto = trim((string) ($argv[2] ?? 'pedidosweb'));

if ($cliente === '') {
    fwrite(STDERR, "Usage: php scripts/forge/run-tenant-maintenance.php CLIENTE [proyecto]\n");
    exit(1);
}

$exit = $kernel->call('paqsuite:pedidosweb:tenant-maintenance', [
    '--cliente' => $cliente,
    '--proyecto' => $proyecto,
]);

echo $kernel->output();
exit($exit);