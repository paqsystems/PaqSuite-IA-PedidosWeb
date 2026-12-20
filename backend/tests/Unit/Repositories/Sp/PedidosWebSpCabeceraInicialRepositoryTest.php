<?php

declare(strict_types=1);

namespace Tests\Unit\Repositories\Sp;

use App\Repositories\Sp\PedidosWebSpCabeceraInicialRepository;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

final class PedidosWebSpCabeceraInicialRepositoryTest extends TestCase
{
    public function testGetClienteReturnsNullWhenTableMissing(): void
    {
        Schema::shouldReceive('hasTable')->with('pq_pedidosweb_clientes')->andReturn(false);

        $repo = $this->app->make(PedidosWebSpCabeceraInicialRepository::class);

        self::assertNull($repo->getClienteForCabeceraInicial('CLI-1'));
    }

    public function testGetClienteReturnsNullForEmptyCodigo(): void
    {
        $repo = $this->app->make(PedidosWebSpCabeceraInicialRepository::class);

        self::assertNull($repo->getClienteForCabeceraInicial('   '));
    }
}