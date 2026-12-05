<?php

declare(strict_types=1);

namespace Tests\Unit\Repositories\Sp;

use App\Repositories\Sp\PedidosWebSpCargaCatalogoRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

final class PedidosWebSpCargaCatalogoRepositoryTest extends TestCase
{
    public function testListPerfilesReturnsArrayWhenTableMissing(): void
    {
        Schema::shouldReceive('hasTable')->with('pq_pedidosweb_perfil')->andReturn(false);

        $repo = $this->app->make(PedidosWebSpCargaCatalogoRepository::class);

        self::assertSame([], $repo->listPerfiles());
    }

    public function testListDireccionesEntregaUsesSpCallerOnSqlite(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            self::markTestSkipped('Fixture sqlite de catálogos carga.');
        }

        if (! Schema::hasTable('pq_pedidosweb_clientesde')) {
            self::markTestSkipped('Tabla pq_pedidosweb_clientesde ausente en sqlite de tests.');
        }

        $repo = $this->app->make(PedidosWebSpCargaCatalogoRepository::class);
        $rows = $repo->listDireccionesEntrega('CLI-TEST-INEXISTENTE');

        self::assertIsArray($rows);
    }

    public function testSearchTransportesReturnsEmptyForBlankQuery(): void
    {
        $repo = $this->app->make(PedidosWebSpCargaCatalogoRepository::class);

        self::assertSame([], $repo->searchTransportes('   '));
    }
}