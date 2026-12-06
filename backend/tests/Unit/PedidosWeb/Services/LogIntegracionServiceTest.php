<?php

namespace Tests\Unit\PedidosWeb\Services;

use App\Services\PedidosWeb\LogIntegracionService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LogIntegracionServiceTest extends TestCase
{
    #[Test]
    public function listarIntegracionContraBaseSiSpDesplegado(): void
    {
        if (! Schema::hasTable('pq_pedidosweb_logs_integracion')) {
            $this->markTestSkipped('Tabla pq_pedidosweb_logs_integracion no disponible.');
        }

        if (DB::connection()->getDriverName() === 'sqlsrv' && ! $this->spLogIntegracionDesplegado()) {
            $this->markTestSkipped('SP pq_sp_pedidosweb_log_integracion_list no desplegado.');
        }

        $service = $this->app->make(LogIntegracionService::class);
        $resultado = $service->listar([]);

        $this->assertSame(1, $resultado['page']);
        $this->assertSame(20, $resultado['page_size']);
        $this->assertArrayHasKey('items', $resultado);
        $this->assertArrayHasKey('metadata', $resultado);
    }

    private function spLogIntegracionDesplegado(): bool
    {
        $row = DB::selectOne(
            "SELECT 1 AS ok FROM sys.procedures WHERE name = 'pq_sp_pedidosweb_log_integracion_list'",
        );

        return $row !== null;
    }
}