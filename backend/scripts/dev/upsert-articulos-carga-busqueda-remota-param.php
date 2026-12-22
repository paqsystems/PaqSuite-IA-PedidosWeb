<?php

declare(strict_types=1);

/**
 * Upsert del parámetro ArticulosCargaBusquedaRemota en PQ_parametros_gral.
 *
 * Uso:
 *   php scripts/dev/upsert-articulos-carga-busqueda-remota-param.php --database=pedidosweb_paqsystems_demo --valor=true
 */

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$backend = dirname(__DIR__, 2);
require $backend.'/vendor/autoload.php';
$app = require_once $backend.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$database = 'pedidosweb_paqsystems_demo';
$valorBool = true;

foreach (array_slice($argv, 1) as $arg) {
    if (str_starts_with($arg, '--database=')) {
        $database = substr($arg, strlen('--database='));
    }
    if (str_starts_with($arg, '--valor=')) {
        $raw = strtolower(substr($arg, strlen('--valor=')));
        $valorBool = in_array($raw, ['1', 'true', 'yes', 'si', 'sí'], true);
    }
}

config(['database.connections.sqlsrv.database' => $database]);
DB::purge('sqlsrv');

if (! Schema::connection('sqlsrv')->hasTable('PQ_parametros_gral')) {
    fwrite(STDERR, "No existe PQ_parametros_gral en {$database}\n");
    exit(1);
}

$caption = 'Búsqueda remota de artículos en carga de pedidos';
$tooltip = 'Si está activo, el catálogo de artículos en la pantalla de carga no se precarga completo: el operador busca con al menos 4 caracteres y confirma con Enter, Tab o flechas. Recomendado en instalaciones con catálogos muy grandes. Si está inactivo, se mantiene la precarga local del catálogo (comportamiento habitual).';

$exists = DB::connection('sqlsrv')->table('PQ_parametros_gral')
    ->where('Programa', 'PedidosWeb')
    ->where('Clave', 'ArticulosCargaBusquedaRemota')
    ->exists();

if ($exists) {
    DB::connection('sqlsrv')->table('PQ_parametros_gral')
        ->where('Programa', 'PedidosWeb')
        ->where('Clave', 'ArticulosCargaBusquedaRemota')
        ->update([
            'tipo_valor' => 'B',
            'Valor_Bool' => $valorBool,
            'CAPTION' => $caption,
            'TOOLTIP' => $tooltip,
        ]);
    echo "UPDATE OK en {$database} (Valor_Bool=".($valorBool ? '1' : '0').")\n";
} else {
    DB::connection('sqlsrv')->table('PQ_parametros_gral')->insert([
        'Programa' => 'PedidosWeb',
        'Clave' => 'ArticulosCargaBusquedaRemota',
        'tipo_valor' => 'B',
        'Valor_String' => null,
        'Valor_Text' => null,
        'Valor_Int' => null,
        'Valor_DateTime' => null,
        'Valor_Bool' => $valorBool,
        'Valor_Decimal' => null,
        'CAPTION' => $caption,
        'TOOLTIP' => $tooltip,
    ]);
    echo "INSERT OK en {$database} (Valor_Bool=".($valorBool ? '1' : '0').")\n";
}

$row = DB::connection('sqlsrv')->table('PQ_parametros_gral')
    ->where('Programa', 'PedidosWeb')
    ->where('Clave', 'ArticulosCargaBusquedaRemota')
    ->first(['Clave', 'CAPTION', 'Valor_Bool']);

echo json_encode($row, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)."\n";