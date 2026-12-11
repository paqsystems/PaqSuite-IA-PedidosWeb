<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\Pivots\PivotMetadataResolver;

$consultaId = $argv[1] ?? 'CONSULTA_PEDIDOS_PENDIENTES';

try {
    $meta = app(PivotMetadataResolver::class)->resolveMetadata($consultaId);
    echo 'OK pivotHabilitado=', $meta['pivotHabilitado'] ? 'true' : 'false', PHP_EOL;
    echo 'mostrarGrillaYPivot=', ($meta['configuracionGeneral']['mostrarGrillaYPivot'] ?? false) ? 'true' : 'false', PHP_EOL;
    echo 'campos=', count($meta['campos']), PHP_EOL;
} catch (Throwable $e) {
    echo 'ERROR: ', $e->getMessage(), PHP_EOL;
    exit(1);
}