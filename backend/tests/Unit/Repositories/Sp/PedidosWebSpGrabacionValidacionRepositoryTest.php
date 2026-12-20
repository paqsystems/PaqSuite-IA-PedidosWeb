<?php

declare(strict_types=1);

namespace Tests\Unit\Repositories\Sp;

use App\Repositories\Sp\PedidosWebSpGrabacionValidacionRepository;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

final class PedidosWebSpGrabacionValidacionRepositoryTest extends TestCase
{
    public function testCheckCabeceraReferenciasReturnsNullWhenNoTables(): void
    {
        Schema::shouldReceive('hasTable')->andReturn(false);

        $repo = $this->app->make(PedidosWebSpGrabacionValidacionRepository::class);

        self::assertNull($repo->checkCabeceraReferencias('', '', '', 0, '', 0, 0));
    }
}