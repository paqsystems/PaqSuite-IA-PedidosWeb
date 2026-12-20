<?php

namespace Tests\Unit\Config;

use App\Services\Config\ParametrosConsultaService;
use PaqSuite\LaravelCore\Parametros\Contracts\ParametroRepository;
use PaqSuite\LaravelCore\Parametros\ParametroAuditEmitter;
use PaqSuite\LaravelCore\Parametros\ParametroReader;
use PaqSuite\LaravelCore\Parametros\ParametroService;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ParametrosConsultaServiceTest extends TestCase
{
    #[Test]
    public function listarPorProgramaReturnsEmptyWhenRepositoryEmpty(): void
    {
        $repository = $this->createMock(ParametroRepository::class);
        $repository->method('listByPrograma')->willReturn([]);

        $parametroService = new ParametroService(
            $repository,
            new ParametroReader($repository),
            new ParametroAuditEmitter(null),
        );

        $service = new ParametrosConsultaService($parametroService, $repository);
        $resultado = $service->listarPorPrograma('PedidosWeb');

        $this->assertSame([], $resultado['items']);
        $this->assertSame('PedidosWeb', $resultado['programa']);
        $this->assertSame(0, $resultado['total']);
    }
}