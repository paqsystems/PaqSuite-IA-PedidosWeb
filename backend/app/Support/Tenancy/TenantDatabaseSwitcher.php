<?php

namespace App\Support\Tenancy;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use PaqSuite\LaravelCore\Tenancy\InstalacionRecord;
use Throwable;

/**
 * Aplica conexión operativa por InstalacionRecord (misma lógica que ApplyInstalacionDatabaseMiddleware).
 */
final class TenantDatabaseSwitcher
{
    public function applyToDefaultConnection(InstalacionRecord $instalacion): bool
    {
        if ($instalacion->isGatewayMode()) {
            return true;
        }

        $default = (string) config('database.default');
        $driver = (string) config("database.connections.{$default}.driver");
        if ($driver !== 'sqlsrv') {
            return true;
        }

        $host = $instalacion->host;
        $databaseName = $instalacion->databaseName;
        if ($host === null || $host === '' || $databaseName === null || $databaseName === '') {
            return false;
        }

        config([
            "database.connections.{$default}.host" => $host,
            "database.connections.{$default}.port" => $instalacion->port ?? 1433,
            "database.connections.{$default}.database" => $databaseName,
            "database.connections.{$default}.username" => $instalacion->username
                ?? config("database.connections.{$default}.username"),
            "database.connections.{$default}.password" => $this->resolveConnectionPassword(
                $instalacion->password,
                (string) config("database.connections.{$default}.password", ''),
            ),
        ]);

        DB::purge($default);

        return true;
    }

    private function resolveConnectionPassword(?string $instalacionPassword, string $configuredPassword): string
    {
        if ($instalacionPassword === null || $instalacionPassword === '') {
            return $configuredPassword;
        }

        try {
            return Crypt::decryptString($instalacionPassword);
        } catch (Throwable) {
            return $instalacionPassword !== '' ? $instalacionPassword : $configuredPassword;
        }
    }
}