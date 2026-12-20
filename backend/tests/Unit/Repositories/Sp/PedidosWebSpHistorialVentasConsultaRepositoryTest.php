<?php

declare(strict_types=1);

namespace Tests\Unit\Repositories\Sp;

use App\Models\User;
use App\Repositories\Sp\PedidosWebSpHistorialVentasConsultaRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

final class PedidosWebSpHistorialVentasConsultaRepositoryTest extends TestCase
{
    public function testListPaginatedReturnsEnvelopeShapeWhenSpDesplegado(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlsrv') {
            $this->markTestSkipped('Solo sqlsrv.');
        }

        if (! Schema::hasTable('pq_pedidosweb_ventadetallada') || ! $this->spDesplegado()) {
            $this->markTestSkipped('SP pq_sp_pedidosweb_historial_ventas_list no desplegado.');
        }

        $user = User::query()->where('codigo', 'supervisor.mvp')->first();
        if ($user === null) {
            $this->markTestSkipped('Falta usuario supervisor.mvp');
        }

        $repo = $this->app->make(PedidosWebSpHistorialVentasConsultaRepository::class);
        $result = $repo->listPaginated((int) $user->id, null, null, null, 30, 1, 20);

        $this->assertArrayHasKey('items', $result);
        $this->assertArrayHasKey('page', $result);
        $this->assertArrayHasKey('metadata', $result);
        $this->assertSame(1, $result['page']);
        $this->assertSame(20, $result['page_size']);
    }

    private function spDesplegado(): bool
    {
        $row = DB::selectOne(
            "SELECT 1 AS ok FROM sys.procedures WHERE name = 'pq_sp_pedidosweb_historial_ventas_list'",
        );

        return $row !== null;
    }
}