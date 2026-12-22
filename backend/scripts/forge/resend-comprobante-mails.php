<?php

declare(strict_types=1);

/**
 * Reenvío de mail de comprobante por tenant (CLI Forge).
 *
 * Uso:
 *   php scripts/forge/resend-comprobante-mails.php QUENTO 2026-12-15 13:33 [--dry-run]
 */

$backendDir = is_file(getcwd() . '/vendor/autoload.php')
    ? getcwd()
    : dirname(__DIR__, 2);

require $backendDir . '/vendor/autoload.php';

$app = require $backendDir . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Contracts\PedidosWeb\PedidoRepositoryInterface;
use App\Models\PqPedidoswebPedidoCabecera;
use App\Models\User;
use App\Services\PedidosWeb\ComprobanteMailService;
use App\Support\Tenancy\TenantDatabaseSwitcher;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use PaqSuite\LaravelCore\Tenancy\InstalacionResolver;

$cliente = strtoupper(trim((string) ($argv[1] ?? '')));
$dateArg = trim((string) ($argv[2] ?? ''));
$timeArg = trim((string) ($argv[3] ?? '00:00'));
$dryRun = in_array('--dry-run', array_slice($argv, 4), true) || in_array('--dry-run', $argv, true);

if ($cliente === '' || $dateArg === '') {
    fwrite(STDERR, "Usage: php scripts/forge/resend-comprobante-mails.php CLIENTE YYYY-MM-DD [HH:MM] [--dry-run]\n");
    exit(1);
}

$instalacion = $app->make(InstalacionResolver::class)->resolve($cliente, 'pedidosweb');
if ($instalacion === null || ! $instalacion->habilitado) {
    fwrite(STDERR, "Instalación no resuelta: {$cliente}\n");
    exit(1);
}

if (! $app->make(TenantDatabaseSwitcher::class)->applyToDefaultConnection($instalacion)) {
    fwrite(STDERR, "No se pudo aplicar conexión tenant\n");
    exit(1);
}

$tz = (string) config('app.timezone', 'UTC');
$since = Carbon::parse($dateArg.' '.$timeArg, $tz);

$headerName = (string) config('paqsuite_tenant.headerName', 'X-Paq-Cliente');
$request = Request::create('/', 'GET');
$request->headers->set($headerName, $cliente);
$app->instance('request', $request);

$sinceSql = $since->format('Y-m-d H:i:s');

$rows = DB::table('pq_pedidosweb_pedidoscabecera')
    ->select(['cod_pedido', 'estado', 'nro_visible', 'fecha_modif', 'cod_usuario_web'])
    ->whereDate('fecha_modif', $since->toDateString())
    ->where('fecha_modif', '>=', $sinceSql)
    ->whereIn('estado', [0, -1])
    ->orderBy('fecha_modif')
    ->get();

echo 'BD='.(string) config('database.connections.'.config('database.default').'.database').PHP_EOL;
echo 'since='.$since->toDateTimeString().' ('.$tz.')'.PHP_EOL;
echo 'pedidos_encontrados='.$rows->count().PHP_EOL;

if ($rows->isEmpty()) {
    exit(0);
}

foreach ($rows as $row) {
    echo sprintf(
        "  - %s nro=%s actividad=%s usuario=%s\n",
        (string) $row->cod_pedido,
        (string) $row->nro_visible,
        (string) $row->fecha_modif,
        (string) $row->cod_usuario_web
    );
}

if ($dryRun) {
    echo "DRY-RUN: no se envió mail.\n";
    exit(0);
}

/** @var PedidoRepositoryInterface $pedidoRepository */
$pedidoRepository = $app->make(PedidoRepositoryInterface::class);
/** @var ComprobanteMailService $mailService */
$mailService = $app->make(ComprobanteMailService::class);

$ok = 0;
$fail = 0;

foreach ($rows as $row) {
    $codPedido = (string) $row->cod_pedido;
    $comprobante = $pedidoRepository->findWithDetalle($codPedido);

    if ($comprobante === null) {
        echo "FAIL {$codPedido}: comprobante no encontrado\n";
        $fail++;
        continue;
    }

    $comprobante->load([
        'cliente',
        'cliente.vendedor',
        'vendedor',
        'transporte',
        'listaPrecios',
        'condicionVenta',
    ]);

    $loginCode = trim((string) ($comprobante->cod_usuario_web ?? ''));
    $user = $loginCode !== ''
        ? User::query()->where('codigo', $loginCode)->first()
        : null;

    if ($user === null) {
        echo "FAIL {$codPedido}: usuario no resuelto (cod_usuario_web={$loginCode})\n";
        $fail++;
        continue;
    }

    $detalle = $comprobante->detalles
        ->map(static fn ($renglon): array => [
            'cod_articulo' => (string) $renglon->cod_articulo,
            'descripcion_articulo' => (string) ($renglon->descripcion_articulo ?? ''),
            'cantidad' => (float) $renglon->cantidad,
            'cantidad_venta' => (float) ($renglon->cantidad_venta ?? $renglon->cantidad),
            'porc_bonif' => (float) $renglon->porc_bonif,
            'precio' => (float) $renglon->precio,
            'precio_neto' => (float) $renglon->precio_neto,
            'importe_neto' => (float) $renglon->importe_neto,
            'importe_total' => (float) $renglon->importe_total,
        ])
        ->values()
        ->all();

    $tipoComprobante = (int) $comprobante->estado === 99 ? 'presupuesto' : 'pedido';
    $accionComprobante = 'ingresado';

    if ($comprobante->fecha_creacion !== null
        && $comprobante->fecha_modif !== null
        && $comprobante->fecha_modif->gt($comprobante->fecha_creacion->copy()->addSeconds(3))
    ) {
        $accionComprobante = 'modificado';
    }

    $sent = $mailService->enviarComprobante(
        $comprobante,
        $detalle,
        $tipoComprobante,
        $accionComprobante,
        $user
    );

    if ($sent) {
        echo "OK {$codPedido} nro={$comprobante->nro_visible}\n";
        $ok++;
    } else {
        echo "FAIL {$codPedido} (enviarComprobante=false)\n";
        $fail++;
    }
}

echo "resumen: ok={$ok} fail={$fail}\n";
exit($fail > 0 ? 1 : 0);