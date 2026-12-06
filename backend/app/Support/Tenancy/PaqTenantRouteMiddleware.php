<?php

namespace App\Support\Tenancy;

final class PaqTenantRouteMiddleware
{
    /**
     * @return list<string>
     */
    public static function stack(): array
    {
        $mode = strtolower(trim((string) config('paqsuite.deploy.mode', 'legacy_single_db')));

        if ($mode === 'multi_instalacion') {
            return ['paqsuite.instalacion', 'paqsuite.instalacion.db'];
        }

        return ['paq.tenant.legacy'];
    }
}