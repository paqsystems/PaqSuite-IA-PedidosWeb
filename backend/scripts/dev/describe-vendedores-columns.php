<?php

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$cols = Illuminate\Support\Facades\DB::select(
    "SELECT c.name, c.is_nullable
     FROM sys.columns c
     INNER JOIN sys.tables t ON c.object_id = t.object_id
     WHERE t.name = 'pq_pedidosweb_vendedores'
     ORDER BY c.column_id"
);

foreach ($cols as $col) {
    echo $col->name.' nullable='.($col->is_nullable ? 'Y' : 'N').PHP_EOL;
}