<?php

namespace Tests\Unit;

use App\Support\Tenancy\PaqTenantRouteMiddleware;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

final class PaqTenantRouteMiddlewareTest extends TestCase
{
    public function testLegacyModeUsesAllowlistMiddleware(): void
    {
        Config::set('paqsuite.deploy.mode', 'legacy_single_db');

        $this->assertSame(['paq.tenant.legacy'], PaqTenantRouteMiddleware::stack());
    }

    public function testMultiInstalacionUsesSdkMiddleware(): void
    {
        Config::set('paqsuite.deploy.mode', 'multi_instalacion');

        $this->assertSame(
            ['paqsuite.instalacion', 'paqsuite.instalacion.db'],
            PaqTenantRouteMiddleware::stack()
        );
    }
}