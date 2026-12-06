<?php

declare(strict_types=1);

namespace Tests\Unit\Repositories\Sp;

use App\Repositories\Sp\PedidosWebSpStockConsultaRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

final class PedidosWebSpStockConsultaRepositoryTest extends TestCase
{
    public function testListPaginatedReturnsEnvelopeShapeWhenSpDesplegado(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlsrv') {
            $this->markTestSkipped('Solo sqlsrv.');
        }

        if (! Schema::hasTable('pq_pedidosweb_stock') || ! $this->stockListSpDesplegado()) {
            $this->markTestSkipped('SP pq_sp_pedidosweb_stock_list no desplegado.');
        }

        $repo = $this->app->make(PedidosWebSpStockConsultaRepository::class);
        $result = $repo->listPaginated([], 1, 20);

        $this->assertArrayHasKey('items', $result);
        $this->assertArrayHasKey('page', $result);
        $this->assertArrayHasKey('metadata', $result);
        $this->assertSame(1, $result['page']);
        $this->assertSame(20, $result['page_size']);
    }

    private function stockListSpDesplegado(): bool
    {
        $row = DB::selectOne(
            "SELECT 1 AS ok FROM sys.procedures WHERE name = 'pq_sp_pedidosweb_stock_list'",
        );

        return $row !== null;
    }
}