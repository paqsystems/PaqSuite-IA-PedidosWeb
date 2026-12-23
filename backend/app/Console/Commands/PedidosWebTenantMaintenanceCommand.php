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
    /**
     * Migraciones host en BD tenant antes de GEN-34 (evita truncar pq_installation_run_step.kind).
     *
     * @var list<string>
     */
    private const PRE_INSTALLATION_ALIGN_PATHS = [
        'database/migrations/2026_11_04_100000_align_pq_empresa_gen06_for_sp.php',
        'database/migrations/2026_11_04_100001_add_pq_parametros_gral_sp_compat_columns.php',
        'database/migrations/2026_11_04_100002_create_pq_emission_tables.php',
        'database/migrations/2026_11_04_100003_align_pq_emission_jobs_for_framework_gen15.php',
        'database/migrations/2026_11_04_100004_backfill_pq_menus_label_key_columns.php',
        'database/migrations/2026_11_04_100005_rebuild_pq_empresa_unified_gen06.php',
        'database/migrations/2026_11_04_100006_add_pq_menus_sp_compat_columns.php',
        'database/migrations/2026_11_04_100007_add_pq_empresa_legacy_sp_aliases.php',
        'database/migrations/2026_11_04_100008_add_users_gen06_sp_compat_columns.php',
        'database/migrations/2026_11_04_100009_users_gen06_physical_login_columns.php',
        'database/migrations/2026_11_04_100010_align_pq_grid_layouts_gen11_sp.php',
        'database/migrations/2026_11_04_100011_add_pq_grid_layout_last_used_created_at.php',
        'database/migrations/2026_11_04_100012_pq_grid_layouts_physical_user_id.php',
        'database/migrations/2026_11_04_100013_gen10_pq_parametros_gral_bridge.php',
        'database/migrations/2026_11_04_100014_add_pq_menus_codigo_alias.php',
        'database/migrations/2026_11_04_100015_widen_pq_installation_run_step_kind.php',
    ];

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

        foreach (self::PRE_INSTALLATION_ALIGN_PATHS as $migrationPath) {
            $fullPath = base_path($migrationPath);
            if (! is_file($fullPath)) {
                $this->warn("Sin migración align: {$migrationPath}");

                continue;
            }
            $this->line("→ migrate {$migrationPath}");
            $migrateCode = Artisan::call('migrate', [
                '--force' => true,
                '--path' => $migrationPath,
            ]);
            $migrateOutput = trim(Artisan::output());
            if ($migrateOutput !== '') {
                $this->line($migrateOutput);
            }
            if ($migrateCode !== 0) {
                $this->error("migrate falló: {$migrationPath}");

                return self::FAILURE;
            }
        }

        putenv('PAQSUITE_MAINTENANCE_CLIENTE='.$cliente);
        putenv('PAQSUITE_MAINTENANCE_PROYECTO='.$proyecto);

        $backfillScript = base_path('scripts/forge/backfill-pq-menus-label-keys.php');
        if (is_file($backfillScript)) {
            $this->line('→ backfill pq_menus');
            $backfillCode = 0;
            passthru(PHP_BINARY.' '.escapeshellarg($backfillScript), $backfillCode);
            if ($backfillCode !== 0) {
                $this->error('backfill pq_menus falló');

                return self::FAILURE;
            }
        }

        $parametrosScript = base_path('scripts/forge/deploy-pedidosweb-parametros-sp.php');
        if (is_file($parametrosScript)) {
            $this->line('→ deploy SP parametros');
            $parametrosCode = 0;
            passthru(PHP_BINARY.' '.escapeshellarg($parametrosScript), $parametrosCode);
            if ($parametrosCode !== 0) {
                $this->error('deploy SP parametros falló');

                return self::FAILURE;
            }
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