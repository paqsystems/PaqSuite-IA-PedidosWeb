<?php

namespace Tests\Unit\Support;

use App\Support\Admin\AdminRoleGen06Bridge;
use PHPUnit\Framework\TestCase;

final class AdminRoleGen06BridgeTest extends TestCase
{
    public function testNormalizeUpsertPayloadMapsCodigoNombre(): void
    {
        $mapped = AdminRoleGen06Bridge::normalizeUpsertPayload([
            'codigo' => 'VEN_ACOT',
            'nombre' => 'Vendedor acotado',
            'accesoTotal' => true,
        ]);

        $this->assertSame('Vendedor acotado', $mapped['nombreRol']);
        $this->assertSame('VEN_ACOT', $mapped['descripcionRol']);
        $this->assertTrue($mapped['accesoTotal']);
    }

    public function testMapListItemForSdkUsesDescripcionAsCodigo(): void
    {
        $item = AdminRoleGen06Bridge::mapListItemForSdk([
            'id' => 5,
            'nombreRol' => 'Supervisor',
            'descripcionRol' => 'SUP',
            'accesoTotal' => true,
            'enUso' => true,
        ]);

        $this->assertSame('SUP', $item['codigo']);
        $this->assertSame('Supervisor', $item['nombre']);
        $this->assertTrue($item['activo']);
    }
}