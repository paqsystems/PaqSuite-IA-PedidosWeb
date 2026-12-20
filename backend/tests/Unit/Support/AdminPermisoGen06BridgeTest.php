<?php

namespace Tests\Unit\Support;

use App\Support\Admin\AdminPermisoGen06Bridge;
use PHPUnit\Framework\TestCase;

final class AdminPermisoGen06BridgeTest extends TestCase
{
    public function testNormalizeCreatePayloadAcceptsSdkAndLegacyKeys(): void
    {
        $sdk = AdminPermisoGen06Bridge::normalizeCreatePayload([
            'userId' => 10,
            'rolId' => 20,
        ]);
        $this->assertSame(['idUsuario' => 10, 'idRol' => 20], $sdk);

        $legacy = AdminPermisoGen06Bridge::normalizeCreatePayload([
            'idUsuario' => 3,
            'idRol' => 4,
        ]);
        $this->assertSame(['idUsuario' => 3, 'idRol' => 4], $legacy);
    }

    public function testMapListItemForSdkExposesGenFields(): void
    {
        $mapped = AdminPermisoGen06Bridge::mapListItemForSdk([
            'id' => 1,
            'idUsuario' => 5,
            'usuarioCodigo' => 'u.demo',
            'usuarioNombre' => 'Demo',
            'idRol' => 7,
            'rolNombre' => 'Vendedor',
            'empresaId' => 8,
            'empresaNombre' => 'Empresa MONO',
        ]);

        $this->assertSame('u.demo', $mapped['usuario']);
        $this->assertSame(5, $mapped['userId']);
        $this->assertSame('Vendedor', $mapped['rolCodigo']);
        $this->assertSame(8, $mapped['empresaId']);
    }
}