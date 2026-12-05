<?php

declare(strict_types=1);

namespace Tests\Unit\Repositories\Sp;

use App\Repositories\Sp\PedidosWebSpClienteRepository;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

final class PedidosWebSpClienteRepositoryTest extends TestCase
{
    public function testFindByCodClientReturnsNullWhenTableMissing(): void
    {
        Schema::shouldReceive('hasTable')->with('pq_pedidosweb_clientes')->andReturn(false);

        $repo = $this->app->make(PedidosWebSpClienteRepository::class);

        self::assertNull($repo->findByCodClient('CLI-1'));
    }

    public function testFindByCodClientReturnsNullForEmptyCodigo(): void
    {
        $repo = $this->app->make(PedidosWebSpClienteRepository::class);

        self::assertNull($repo->findByCodClient('   '));
    }

    public function testListDireccionesEntregaReturnsEmptyWhenTableMissing(): void
    {
        Schema::shouldReceive('hasTable')->with('pq_pedidosweb_clientesde')->andReturn(false);

        $repo = $this->app->make(PedidosWebSpClienteRepository::class);

        self::assertCount(0, $repo->listDireccionesEntrega('CLI-1'));
    }
}