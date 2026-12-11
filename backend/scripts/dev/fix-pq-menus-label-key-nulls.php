<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

if (! Schema::hasTable('pq_menus') || ! Schema::hasColumn('pq_menus', 'label_key')) {
    echo "pq_menus / label_key no existe\n";
    exit(0);
}

$codeColumn = Schema::hasColumn('pq_menus', 'menu_codigo')
    ? 'menu_codigo'
    : (Schema::hasColumn('pq_menus', 'codigo') ? 'codigo' : null);

$rows = DB::table('pq_menus')
    ->where(function ($q) {
        $q->whereNull('label_key')->orWhere('label_key', '');
    })
    ->get(['id', 'label_key', $codeColumn ?? 'id']);

$updated = 0;
foreach ($rows as $row) {
    $code = $codeColumn !== null ? trim((string) ($row->{$codeColumn} ?? '')) : '';
    if ($code === '') {
        $code = 'node_'.$row->id;
    }
    $labelKey = 'menu.' . preg_replace('/[^a-zA-Z0-9._-]+/', '_', $code);
    DB::table('pq_menus')->where('id', $row->id)->update(['label_key' => $labelKey]);
    $updated++;
}

echo "pq_menus label_key backfill: {$updated} filas\n";
echo 'restantes null: ', DB::table('pq_menus')->whereNull('label_key')->orWhere('label_key', '')->count(), PHP_EOL;