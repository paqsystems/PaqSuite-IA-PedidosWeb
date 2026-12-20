<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Config;
use Tests\TestCase;

final class ValidatePaqTenantTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Config::set('paqsuite.deploy.mode', 'legacy_single_db');
        Config::set('paqsuite_tenant.allowedClients', ['desarrollo', 'demo']);
    }

    public function testLoginAcceptsTenantHeaderCaseInsensitive(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'usuario' => 'no-existe',
            'password' => 'x',
        ], [
            'X-Paq-Cliente' => 'DESARROLLO',
        ]);

        $this->assertNotEquals(400, $response->getStatusCode());
    }

    public function testLoginRejectsUnknownTenant(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'usuario' => 'x',
            'password' => 'x',
        ], [
            'X-Paq-Cliente' => 'UNKNOWN_TENANT',
        ]);

        $response->assertStatus(400);
    }
}