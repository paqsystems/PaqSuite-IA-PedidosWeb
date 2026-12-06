<?php

declare(strict_types=1);

namespace Tests\Unit\Repositories\Sp;

use App\Models\User;
use App\Repositories\Sp\PedidosWebSpDetallePedidosConsultaRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

final class PedidosWebSpDetallePedidosConsultaRepositoryTest extends TestCase
{
    public function testListPaginatedReturnsEnvelopeShapeWhenSpDesplegado(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlsrv') {
            $this->markTestSkipped('Solo sqlsrv.');
        }

        if (! Schema::hasTable('pq_pedidosweb_pedidosdetalle') || ! $this->spDesplegado()) {
            $this->markTestSkipped('SP pq_sp_pedidosweb_detalle_pedidos_list no desplegado.');
        }

        $user = User::query()->where('codigo', 'supervisor.mvp')->first();
        if ($user === null) {
            $this->markTestSkipped('Falta usuario supervisor.mvp');
        }

        $repo = $this->app->make(PedidosWebSpDetallePedidosConsultaRepository::class);
        $result = $repo->listPaginated((int) $user->id, null, null, null, null, 1, 20);

        $this->assertArrayHasKey('items', $result);
        $this->assertSame(1, $result['page']);
        $this->assertSame(20, $result['page_size']);
    }

    public function testResolveEspecialArticuloDesdeFilaSp(): void
    {
        $repo = $this->app->make(PedidosWebSpDetallePedidosConsultaRepository::class);

        $this->assertSame('*', $repo->resolveEspecialArticulo((object) ['articulo_especial' => 1]));
        $this->assertSame('', $repo->resolveEspecialArticulo((object) ['articulo_especial' => 0]));
        $this->assertSame('', $repo->resolveEspecialArticulo((object) []));
    }

    private function spDesplegado(): bool
    {
        $row = DB::selectOne(
            "SELECT 1 AS ok FROM sys.procedures WHERE name = 'pq_sp_pedidosweb_detalle_pedidos_list'",
        );

        return $row !== null;
    }
}