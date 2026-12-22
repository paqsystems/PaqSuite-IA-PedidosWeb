<?php

namespace App\Console\Commands;

use App\Support\Tenancy\TenantDatabaseSwitcher;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use PaqSuite\LaravelCore\Tenancy\InstalacionResolver;

/**
 * Mantenimiento idempotente por tenant (multi_instalacion): menús + SP parámetros CC #29.
 */
final class PedidosWebTenantMaintenanceCommand extends Command
{
    protected $signature = 'paqsuite:pedidosweb:tenant-maintenance
                            {--cliente= : Código EMPRESAS_CONEXION (ej. QUENTO)}
                            {--proyecto=pedidosweb : Proyecto}
                            {--skip-installation-update : No ejecutar installation:update después}';

    protected $description = 'Backfill pq_menus + deploy SP parametros en BD tenant; opcional installation:update';

    public function handle(
        InstalacionResolver $instalacionResolver,
        TenantDatabaseSwitcher $tenantDatabaseSwitcher,
    ): int {
        $cliente = strtoupper(trim((string) $this->option('cliente')));
        $proyecto = trim((string) $this->option('proyecto'));

        if ($cliente === '') {
            $this->error('Indicar --cliente=');

            return self::FAILURE;
        }

        $instalacion = $instalacionResolver->resolve($cliente, $proyecto);
        if ($instalacion === null || ! $instalacion->habilitado) {
            $this->error("Instalación no resuelta o inactiva: {$cliente}|{$proyecto}");

            return self::FAILURE;
        }

        if (! $tenantDatabaseSwitcher->applyToDefaultConnection($instalacion)) {
            $this->error('No se pudo aplicar conexión tenant');

            return self::FAILURE;
        }

        $defaultConnection = (string) config('database.default');
        $this->info('BD tenant: '.(string) config("database.connections.{$defaultConnection}.database"));

        $backfillScript = base_path('scripts/forge/backfill-pq-menus-label-keys.php');
        if (is_file($backfillScript)) {
            $this->line('→ backfill pq_menus');
            passthru(PHP_BINARY.' '.escapeshellarg($backfillScript));
        }

        $parametrosScript = base_path('scripts/forge/deploy-pedidosweb-parametros-sp.php');
        if (is_file($parametrosScript)) {
            $this->line('→ deploy SP parametros');
            passthru(PHP_BINARY.' '.escapeshellarg($parametrosScript));
        }

        if ($this->option('skip-installation-update')) {
            return self::SUCCESS;
        }

        $this->line('→ installation:update');
        $code = Artisan::call('paqsuite:installation:update', [
            '--cliente' => $cliente,
            '--proyecto' => $proyecto,
            '--non-interactive' => true,
        ]);
        $this->line(trim(Artisan::output()));

        return $code === 0 ? self::SUCCESS : self::FAILURE;
    }
}