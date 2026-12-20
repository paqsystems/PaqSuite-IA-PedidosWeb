<?php

namespace App\Console\Commands;

use App\Support\Tenancy\TenantDatabaseSwitcher;
use Illuminate\Console\Command;
use PaqSuite\LaravelCore\Tasks\Backup\RdsDeferredBackupExecutionPoller;
use PaqSuite\LaravelCore\Tasks\Repositories\TaskDefinitionRepository;
use PaqSuite\LaravelCore\Tasks\TaskExecutionService;
use PaqSuite\LaravelCore\Tenancy\InstalacionResolver;

/**
 * GEN-13 PedidosWeb: polling RDS diferido (backup manual) y ejecución de definiciones due.
 */
final class PedidosWebTasksRunDueCommand extends Command
{
    protected $signature = 'pedidosweb:tasks-run-due
                            {--dry-run : Lista definiciones due sin ejecutar}
                            {--skip-poll : No ejecutar RdsDeferredBackupExecutionPoller}
                            {--cliente= : Tenant MONO (obligatorio en multi_instalacion si no hay loop)}';

    protected $description = 'Tareas programadas: poll backups RDS manuales y ejecutar definiciones due';

    public function handle(
        RdsDeferredBackupExecutionPoller $rdsPoller,
        TaskDefinitionRepository $definitionRepository,
        TaskExecutionService $executionService,
        InstalacionResolver $instalacionResolver,
        TenantDatabaseSwitcher $tenantDatabaseSwitcher,
    ): int {
        $mode = strtolower(trim((string) config('paqsuite.deploy.mode', 'legacy_single_db')));
        $clienteOption = trim((string) $this->option('cliente'));

        if ($mode === 'multi_instalacion') {
            $clientes = $clienteOption !== ''
                ? [$clienteOption]
                : $this->activeInstalacionClientCodes();

            if ($clientes === []) {
                $this->error('multi_instalacion: sin tenants activos en paqsuite.instalaciones');

                return self::FAILURE;
            }

            $exit = self::SUCCESS;
            foreach ($clientes as $cliente) {
                $this->info("==> tasks-run-due tenant {$cliente}");
                $instalacion = $instalacionResolver->resolve($cliente, (string) config('paqsuite.proyecto', 'pedidosweb'));
                if ($instalacion === null || ! $instalacion->habilitado) {
                    $this->warn("  Tenant omitido (no resuelto o inactivo): {$cliente}");
                    continue;
                }
                if (! $tenantDatabaseSwitcher->applyToDefaultConnection($instalacion)) {
                    $this->error("  No se pudo aplicar conexión para {$cliente}");
                    $exit = self::FAILURE;
                    continue;
                }
                $tenantExit = $this->runDueForCurrentConnection(
                    $rdsPoller,
                    $definitionRepository,
                    $executionService,
                );
                if ($tenantExit !== self::SUCCESS) {
                    $exit = $tenantExit;
                }
            }

            return $exit;
        }

        return $this->runDueForCurrentConnection($rdsPoller, $definitionRepository, $executionService);
    }

    /**
     * @return list<string>
     */
    private function activeInstalacionClientCodes(): array
    {
        $proyecto = strtoupper(trim((string) config('paqsuite.proyecto', 'pedidosweb')));
        $clientes = [];
        foreach (config('paqsuite.instalaciones', []) as $key => $meta) {
            if (! is_array($meta) || ! ($meta['activo'] ?? true)) {
                continue;
            }
            $parts = explode('|', (string) $key, 2);
            if (count($parts) !== 2) {
                continue;
            }
            if (strtoupper(trim($parts[1])) !== $proyecto) {
                continue;
            }
            $clientes[] = strtoupper(trim($parts[0]));
        }

        return array_values(array_unique($clientes));
    }

    private function runDueForCurrentConnection(
        RdsDeferredBackupExecutionPoller $rdsPoller,
        TaskDefinitionRepository $definitionRepository,
        TaskExecutionService $executionService,
    ): int {
        if (! $this->option('skip-poll')) {
            $polled = $rdsPoller->pollOpenRdsBackups();
            if ($polled > 0) {
                $this->info("Backups RDS cerrados por scheduler: {$polled}.");
            }
        }

        $tzName = (string) config('paqsuite.tasks.scheduleTimezone', config('app.timezone', 'UTC'));
        $scheduleTz = new \DateTimeZone($tzName !== '' ? $tzName : 'UTC');
        $asOf = new \DateTimeImmutable('now', $scheduleTz);

        if ($this->option('dry-run')) {
            $due = $definitionRepository->listDueDefinitions($asOf);
            $this->info('Due definitions: '.count($due));
            foreach ($due as $row) {
                $this->line(sprintf(
                    '  #%d %s next=%s',
                    (int) ($row['id'] ?? $row['taskDefinitionId'] ?? 0),
                    (string) ($row['taskTitle'] ?? ''),
                    (string) ($row['nextRunAt'] ?? ''),
                ));
            }

            return self::SUCCESS;
        }

        $batches = $executionService->runDue($asOf);
        $this->info('Executed batches: '.count($batches));
        foreach ($batches as $batch) {
            $this->line(sprintf(
                '  definition=%d batch=%d',
                (int) ($batch['definitionId'] ?? 0),
                (int) ($batch['batchId'] ?? 0),
            ));
        }

        return self::SUCCESS;
    }
}
