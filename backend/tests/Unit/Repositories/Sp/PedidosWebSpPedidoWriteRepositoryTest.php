<?php

declare(strict_types=1);

namespace Tests\Unit\Repositories\Sp;

use App\Repositories\Sp\PedidosWebSpPedidoWriteRepository;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

final class PedidosWebSpPedidoWriteRepositoryTest extends TestCase
{
    public function testInsertCabeceraReturnsNullWhenTableMissing(): void
    {
        Schema::shouldReceive('hasTable')->with('pq_pedidosweb_pedidoscabecera')->andReturn(false);

        $repo = $this->app->make(PedidosWebSpPedidoWriteRepository::class);

        self::assertNull($repo->insertCabecera(['cod_pedido' => 'PED-1']));
    }

    public function testReplaceCabeceraReturnsFalseForEmptyCodigo(): void
    {
        $repo = $this->app->make(PedidosWebSpPedidoWriteRepository::class);

        self::assertFalse($repo->replaceCabecera('   ', ['cod_cliente' => 'CLI']));
    }

    public function testSyncDetalleNoOpsWhenTableMissing(): void
    {
        Schema::shouldReceive('hasTable')->with('pq_pedidosweb_pedidosdetalle')->andReturn(false);

        $repo = $this->app->make(PedidosWebSpPedidoWriteRepository::class);
        $repo->syncDetalle('PED-1', [['renglon' => 1]]);

        self::assertTrue(true);
    }

    public function testAllocateNextNumeroVisibleDefaultsWhenTableMissing(): void
    {
        Schema::shouldReceive('hasTable')->with('pq_pedidosweb_pedidoscabecera')->andReturn(false);

        $repo = $this->app->make(PedidosWebSpPedidoWriteRepository::class);

        self::assertSame(1, $repo->allocateNextNumeroVisible());
    }
}