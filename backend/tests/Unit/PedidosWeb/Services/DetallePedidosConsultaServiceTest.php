<?php

namespace Tests\Unit\PedidosWeb\Services;

use App\Repositories\Sp\PedidosWebSpDetallePedidosConsultaRepository;
use Tests\TestCase;

final class DetallePedidosConsultaServiceTest extends TestCase
{
    public function testResolveEspecialArticuloDelegadoAlRepositorioSp(): void
    {
        $repo = $this->app->make(PedidosWebSpDetallePedidosConsultaRepository::class);

        $this->assertSame('*', $repo->resolveEspecialArticulo((object) ['articulo_especial' => true]));
        $this->assertSame('', $repo->resolveEspecialArticulo((object) ['articulo_especial' => false]));
        $this->assertSame('', $repo->resolveEspecialArticulo((object) []));
    }
}