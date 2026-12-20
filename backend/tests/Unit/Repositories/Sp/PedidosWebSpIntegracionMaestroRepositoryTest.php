<?php

declare(strict_types=1);

namespace Tests\Unit\Repositories\Sp;

use App\Repositories\Sp\PedidosWebSpCaller;
use App\Repositories\Sp\PedidosWebSpIntegracionMaestroRepository;
use App\Services\PedidosWeb\Integracion\Maestros\IntegracionMaestroLoteContext;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PedidosWebSpIntegracionMaestroRepositoryTest extends TestCase
{
    #[Test]
    public function applyReturnsDefaultsWhenDriverHasNoSpResult(): void
    {
        if (DB::connection()->getDriverName() === 'sqlsrv') {
            $this->markTestSkipped('Smoke SP maestros diferido; en sqlsrv el EXEC es real.');
        }

        $repo = $this->app->make(PedidosWebSpIntegracionMaestroRepository::class);
        $context = new IntegracionMaestroLoteContext(
            batchId: 'batch-1',
            tenant: 'desarrollo',
            recurso: 'provincias',
            modo: 'snapshot',
            fechaProceso: '2026-06-01T00:00:00Z',
            origen: 'erp-test',
        );

        $result = $repo->apply('pq_sp_integracion_maestros_provincias_apply', $context, ['codProvin' => '01']);

        self::assertSame('applied', $result['status']);
        self::assertSame('modified', $result['operation']);
    }

    #[Test]
    public function invalidProcedureNameIsRejectedByCaller(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $caller = new PedidosWebSpCaller();
        $caller->callProcedurePositional('pq_sp;drop', []);
    }
}