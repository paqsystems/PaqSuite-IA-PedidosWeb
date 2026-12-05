<?php

declare(strict_types=1);

namespace Tests\Unit\Repositories\Sp;

use App\Repositories\Sp\PedidosWebSpPedidoReadRepository;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

final class PedidosWebSpPedidoReadRepositoryTest extends TestCase
{
    public function testFindCabeceraReturnsNullWhenTableMissing(): void
    {
        Schema::shouldReceive('hasTable')->with('pq_pedidosweb_pedidoscabecera')->andReturn(false);

        $repo = $this->app->make(PedidosWebSpPedidoReadRepository::class);

        self::assertNull($repo->findCabeceraByCodPedido('PED-1'));
    }

    public function testFindCabeceraReturnsNullForEmptyCodigo(): void
    {
        $repo = $this->app->make(PedidosWebSpPedidoReadRepository::class);

        self::assertNull($repo->findCabeceraByCodPedido('   '));
    }

    public function testFindWithDetalleReturnsNullWhenCabeceraMissing(): void
    {
        Schema::shouldReceive('hasTable')->with('pq_pedidosweb_pedidoscabecera')->andReturn(false);

        $repo = $this->app->make(PedidosWebSpPedidoReadRepository::class);

        self::assertNull($repo->findWithDetalle('PED-404'));
    }
}