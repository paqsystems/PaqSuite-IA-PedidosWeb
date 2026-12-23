<?php

declare(strict_types=1);

/**
 * Aplica conexión tenant en scripts CLI de mantenimiento (subproceso del deploy).
 * Variables: PAQSUITE_MAINTENANCE_CLIENTE, PAQSUITE_MAINTENANCE_PROYECTO (default pedidosweb).
 */
use App\Support\Tenancy\TenantDatabaseSwitcher;
use Illuminate\Contracts\Foundation\Application;
use PaqSuite\LaravelCore\Tenancy\InstalacionResolver;

/** @param Application $app */
return static function (Application $app): bool {
    $cliente = getenv('PAQSUITE_MAINTENANCE_CLIENTE');
    if ($cliente === false || trim($cliente) === '') {
        return false;
    }

    $cliente = strtoupper(trim($cliente));
    $proyecto = trim(getenv('PAQSUITE_MAINTENANCE_PROYECTO') ?: 'pedidosweb');

    $instalacion = $app->make(InstalacionResolver::class)->resolve($cliente, $proyecto);
    if ($instalacion === null || ! $instalacion->habilitado) {
        fwrite(STDERR, "Instalación no resuelta: {$cliente}|{$proyecto}\n");

        return false;
    }

    if (! $app->make(TenantDatabaseSwitcher::class)->applyToDefaultConnection($instalacion)) {
        fwrite(STDERR, "No se pudo aplicar conexión tenant\n");

        return false;
    }

    echo "Tenant maintenance connection: {$cliente}|{$proyecto}\n";

    return true;
};