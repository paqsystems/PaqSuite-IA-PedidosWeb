<?php

declare(strict_types=1);

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Services\Menu\AuthorizedMenuBuilder;
use Illuminate\Support\Facades\DB;

echo 'DB='.config('database.connections.sqlsrv.database').PHP_EOL;
echo 'HOST='.config('database.connections.sqlsrv.host').PHP_EOL.PHP_EOL;

$rows = DB::table('pq_menus')->where('enabled', true)->orderBy('id')->get();

$roots = $rows->filter(static fn ($r) => (int) $r->idparent === 0);
$children = $rows->filter(static fn ($r) => (int) $r->idparent !== 0);
$withRoute = $rows->filter(static fn ($r) => trim((string) ($r->routeName ?? '')) !== '');
$tipoP = $rows->filter(static fn ($r) => strtoupper(trim((string) ($r->tipo_proceso ?? ''))) === 'P');

echo 'enabled='.$rows->count().' roots='.$roots->count().' children='.$children->count();
echo ' withRoute='.$withRoute->count().' tipo_proceso=P='.$tipoP->count().PHP_EOL.PHP_EOL;

$missingRouteChildren = $children->filter(static fn ($r) => trim((string) ($r->routeName ?? '')) === ''
    && strtoupper(trim((string) ($r->tipo_proceso ?? ''))) !== 'P');

echo 'children SIN routeName ni tipo P (no navegan): '.$missingRouteChildren->count().PHP_EOL;
foreach ($missingRouteChildren->take(15) as $r) {
    echo "  id={$r->id} parent={$r->idparent} proc={$r->procedimiento} text={$r->text}".PHP_EOL;
}

echo PHP_EOL.'--- Raíces y hijos (muestra) ---'.PHP_EOL;
foreach ($roots as $root) {
    $kids = $rows->filter(static fn ($r) => (int) $r->idparent === (int) $root->id);
    echo "ROOT {$root->id} {$root->text} ({$root->procedimiento}) hijos={$kids->count()}".PHP_EOL;
    foreach ($kids->take(8) as $k) {
        $route = $k->routeName ?? '';
        $tipo = $k->tipo_proceso ?? '';
        echo "  - {$k->id} {$k->text} route={$route} tipo={$tipo} proc={$k->procedimiento}".PHP_EOL;
    }
}

$codigo = $argv[1] ?? 'supervisor.mvp';
$user = User::query()->where('codigo', $codigo)->first();
if ($user === null) {
    echo PHP_EOL."Usuario {$codigo} no encontrado".PHP_EOL;
    exit(1);
}

echo PHP_EOL."Usuario API: {$codigo}".PHP_EOL;

$tree = app(AuthorizedMenuBuilder::class)->buildForUser($user);
$flat = [];
$walk = static function (array $nodes) use (&$walk, &$flat): void {
    foreach ($nodes as $node) {
        $flat[] = $node;
        if (! empty($node['children'])) {
            $walk($node['children']);
        }
    }
};
$walk($tree);

$processes = array_filter($flat, static fn (array $n) => ($n['nodeType'] ?? '') === 'process');
$groups = array_filter($flat, static fn (array $n) => ($n['nodeType'] ?? '') === 'group');

echo PHP_EOL."API tree {$codigo}: roots=".count($tree).' flat='.count($flat);
echo ' process='.count($processes).' group='.count($groups).PHP_EOL;

$noRouteProcess = array_filter($processes, static fn (array $n) => empty($n['routeName']));
if ($noRouteProcess !== []) {
    echo 'PROCESOS sin routeName en API:'.count($noRouteProcess).PHP_EOL;
}