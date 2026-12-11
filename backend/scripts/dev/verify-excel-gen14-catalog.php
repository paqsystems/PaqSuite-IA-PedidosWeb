<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$procesos = DB::table('pq_excel_procesos')->select('codigo_proceso', 'codigo', 'menu_process_code', 'is_active')->get();
echo 'pq_excel_procesos: ', $procesos->count(), PHP_EOL;
foreach ($procesos as $p) {
    echo ' - ', $p->codigo_proceso, ' menu=', $p->menu_process_code ?? '?', PHP_EOL;
}

$cols = DB::table('pq_excel_proceso_columnas')->count();
echo 'pq_excel_proceso_columnas: ', $cols, PHP_EOL;

try {
    $rows = DB::select('EXEC dbo.pq_sp_excel_process_get @process_code = ?', ['PEDIDO_INDIVIDUAL']);
    echo 'SP pq_sp_excel_process_get PEDIDO_INDIVIDUAL: ', count($rows), ' header row(s)', PHP_EOL;
} catch (Throwable $e) {
    echo 'SP error: ', $e->getMessage(), PHP_EOL;
    exit(1);
}

echo "OK\n";