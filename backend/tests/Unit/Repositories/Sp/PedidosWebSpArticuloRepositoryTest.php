<?php

declare(strict_types=1);

namespace Tests\Unit\Repositories\Sp;

use App\Repositories\Sp\PedidosWebSpArticuloRepository;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

final class PedidosWebSpArticuloRepositoryTest extends TestCase
{
    public function testFindByCodigoReturnsNullWhenTableMissing(): void
    {
        Schema::shouldReceive('hasTable')->with('pq_pedidosweb_articulos')->andReturn(false);

        $repo = $this->app->make(PedidosWebSpArticuloRepository::class);

        self::assertNull($repo->findByCodigo('ART-1'));
    }

    public function testFindByCodigoReturnsNullForEmptyCodigo(): void
    {
        $repo = $this->app->make(PedidosWebSpArticuloRepository::class);

        self::assertNull($repo->findByCodigo('   '));
    }

    public function testFindPrecioListaReturnsNullWhenListaInvalida(): void
    {
        $repo = $this->app->make(PedidosWebSpArticuloRepository::class);

        self::assertNull($repo->findPrecioLista(0, 'ART-1'));
    }
}