<?php

declare(strict_types=1);

namespace Tests\Unit\Repositories\Sp;

use App\Models\User;
use App\Repositories\Sp\PedidosWebSpVisibleClientsRepository;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class PedidosWebSpVisibleClientsRepositoryTest extends TestCase
{
    public function testListCodClientsForSupervisorMvpWhenSpDesplegado(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlsrv') {
            $this->markTestSkipped('Solo sqlsrv con SP A-0 desplegado.');
        }

        if (! $this->spDesplegado()) {
            $this->markTestSkipped('SP/fn visibilidad CC29 A-0 no desplegados.');
        }

        $user = User::query()->where('codigo', 'supervisor.mvp')->first();
        if ($user === null) {
            $this->markTestSkipped('Falta usuario supervisor.mvp');
        }

        $repo = $this->app->make(PedidosWebSpVisibleClientsRepository::class);
        $codes = $repo->listCodClientsForUser((int) $user->id);

        $this->assertNotEmpty($codes);
        $this->assertContainsOnly('string', $codes);
    }

    public function testAssertCommercialProfileMatchesListCardinalityForVendedor(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlsrv' || ! $this->spDesplegado()) {
            $this->markTestSkipped('SP/fn visibilidad CC29 A-0 no desplegados.');
        }

        $user = User::query()->where('codigo', 'supervisor.mvp')->first();
        if ($user === null) {
            $this->markTestSkipped('Falta usuario supervisor.mvp');
        }

        $repo = $this->app->make(PedidosWebSpVisibleClientsRepository::class);
        $repo->assertCommercialProfile((int) $user->id);
        $codes = $repo->listCodClientsForUser((int) $user->id);

        $this->assertGreaterThan(1, count($codes));
    }

    private function spDesplegado(): bool
    {
        $proc = DB::selectOne(
            "SELECT 1 AS ok FROM sys.procedures WHERE name = 'pq_sp_pedidosweb_visible_clientes_for_user'",
        );
        $fn = DB::selectOne(
            "SELECT 1 AS ok FROM sys.objects WHERE name = 'fn_pq_pedidosweb_visible_clientes' AND type IN ('IF', 'TF', 'FN')",
        );

        return $proc !== null && $fn !== null;
    }
}