<?php

namespace Tests\Unit\Services\PedidosWeb\CargaAsistente;

use App\Repositories\Sp\PedidosWebSpCargaCatalogoRepository;
use App\Services\PedidosWeb\ArticuloCargaLookupService;
use App\Services\PedidosWeb\CargaAsistente\CargaAsistenteConsultaFormatting;
use App\Services\PedidosWeb\CargaAsistente\Tools\CargaAsistenteArticuloTool;
use App\Services\PedidosWeb\CargaAsistente\Tools\CargaAsistenteCabeceraTool;
use App\Services\PedidosWeb\PedidosWebParameterService;
use Tests\TestCase;

final class CargaAsistenteToolsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config()->set('paqsuite_pedidosweb.readFromErp', false);
    }

    public function testMutateRemoveAmbiguousRenglonesReturnsChoiceFromDraftOnly(): void
    {
        $tool = new CargaAsistenteArticuloTool(
            $this->app->make(ArticuloCargaLookupService::class),
            new PedidosWebParameterService(),
        );

        $result = $tool->mutateExistingRenglon(
            $this->draftWithRenglones([
                [
                    'renglon' => 1,
                    'codArticulo' => 'AB 3000',
                    'descripcion' => 'ARROZ BASMATI30 KG',
                    'cantidad' => 123,
                    'precio' => 3941,
                    'porcBonif' => 0,
                ],
                [
                    'renglon' => 2,
                    'codArticulo' => 'AB 0501',
                    'descripcion' => 'ARROZ BASMATI5 KG',
                    'cantidad' => 122,
                    'precio' => 3941,
                    'porcBonif' => 0,
                ],
            ], 'V'),
            'remove',
            'arroz',
        );

        $this->assertSame('pedidos.carga.asistente.elegirRenglon', $result['replyText']);
        $this->assertSame('needsChoice', $result['actions'][0]['resultado'] ?? null);
        $this->assertSame('renglonExistente', $result['pendingChoice']['kind'] ?? null);
        $this->assertCount(2, $result['pendingChoice']['options'] ?? []);
        $this->assertStringContainsString('cant 123', (string) ($result['pendingChoice']['options'][0]['label'] ?? ''));
    }

    public function testMutateNotFoundUsesConQReplyKeyAndPayload(): void
    {
        $tool = new CargaAsistenteArticuloTool(
            $this->app->make(ArticuloCargaLookupService::class),
            new PedidosWebParameterService(),
        );

        $result = $tool->mutateExistingRenglon(
            $this->draftWithRenglones([
                [
                    'renglon' => 1,
                    'codArticulo' => 'ATS 0500',
                    'descripcion' => 'ALMENDRA TOSTADA',
                    'cantidad' => 10,
                    'precio' => 100,
                    'porcBonif' => 3,
                ],
            ], 'V'),
            'remove',
            'arroz',
        );

        $this->assertSame('pedidos.carga.asistente.renglonNoEncontradoConQ', $result['replyText']);
        $this->assertSame('arroz', $result['actions'][0]['payload']['q'] ?? null);
    }

    public function testMutateUpdateDeniedForClienteProfile(): void
    {
        $tool = new CargaAsistenteArticuloTool(
            $this->app->make(ArticuloCargaLookupService::class),
            new PedidosWebParameterService(),
        );

        $result = $tool->mutateExistingRenglon(
            $this->draftWithRenglones([
                [
                    'renglon' => 1,
                    'codArticulo' => 'ABC',
                    'descripcion' => 'Articulo ABC',
                    'cantidad' => 1,
                    'precio' => 10,
                    'porcBonif' => 0,
                ],
            ], 'C'),
            'update',
            'ABC',
            false,
            null,
            1500.0,
            null,
        );

        $this->assertSame('pedidos.carga.asistente.denied', $result['replyText']);
        $this->assertSame('denied', $result['actions'][0]['resultado'] ?? null);
    }

    public function testAddRenglonDeniedForClienteWhenPrecioOverride(): void
    {
        $tool = new CargaAsistenteArticuloTool(
            $this->app->make(ArticuloCargaLookupService::class),
            new PedidosWebParameterService(),
        );

        $result = $tool->addRenglon(
            $this->draftWithRenglones([], 'C'),
            'ABC',
            2.0,
            1500.0,
            null,
        );

        $this->assertSame('pedidos.carga.asistente.denied', $result['replyText']);
        $this->assertSame('denied', $result['actions'][0]['resultado'] ?? null);
    }

    public function testAddRenglonDeniedForClienteWhenBonifOverride(): void
    {
        $tool = new CargaAsistenteArticuloTool(
            $this->app->make(ArticuloCargaLookupService::class),
            new PedidosWebParameterService(),
        );

        $result = $tool->addRenglon(
            $this->draftWithRenglones([], 'C'),
            'ABC',
            1.0,
            null,
            10.0,
        );

        $this->assertSame('pedidos.carga.asistente.denied', $result['replyText']);
        $this->assertSame('denied', $result['actions'][0]['resultado'] ?? null);
    }

    public function testCabeceraBonifDeniedForClienteProfile(): void
    {
        $tool = $this->cabeceraTool();
        $result = $tool->setCampoLibre('bonif1', 5, [
            'perfilUsuario' => 'C',
            'readOnly' => false,
            'codCliente' => 'C1',
            'cabecera' => [],
            'renglones' => [],
            'modo' => 'nuevo',
            'codLista' => 1,
        ]);

        $this->assertSame('pedidos.carga.asistente.denied', $result['replyText']);
        $this->assertSame('denied', $result['actions'][0]['resultado'] ?? null);
    }

    public function testSetCampoLibreRecortaLeyendaASesentaSinValidationError(): void
    {
        $tool = $this->cabeceraTool();
        $largo = str_repeat('L', 61);

        $result = $tool->setCampoLibre('leyenda1', $largo, $this->draftWithRenglones([], 'V'));

        $this->assertSame('Campo actualizado.', $result['replyText']);
        $this->assertSame('ok', $result['actions'][0]['resultado'] ?? null);
        $this->assertNotSame('validationError', $result['actions'][0]['resultado'] ?? null);
        $this->assertSame(str_repeat('L', 60), $result['actions'][0]['payload']['value'] ?? null);
        $this->assertSame(60, mb_strlen((string) ($result['actions'][0]['payload']['value'] ?? '')));
    }

    public function testSetCampoLibreConservaLeyendaDeSesenta(): void
    {
        $tool = $this->cabeceraTool();
        $exacto = str_repeat('K', 60);

        $result = $tool->setCampoLibre('leyenda2', $exacto, $this->draftWithRenglones([], 'V'));

        $this->assertSame('ok', $result['actions'][0]['resultado'] ?? null);
        $this->assertSame($exacto, $result['actions'][0]['payload']['value'] ?? null);
    }

    public function testChooseOptionAplicaEquivalenciaVentasAlAgregar(): void
    {
        config()->set('paqsuite_pedidosweb.defaults.CargaUnidadesVenta', 1);

        $tool = new CargaAsistenteArticuloTool(
            $this->app->make(ArticuloCargaLookupService::class),
            new PedidosWebParameterService(),
        );

        $result = $tool->chooseOption(
            $this->draftWithRenglones([], 'V'),
            [
                'kind' => 'articulo',
                'options' => [
                    [
                        'n' => 1,
                        'code' => 'ART-EQ',
                        'descripcion' => 'Articulo con equivalencia',
                        'precio' => 100,
                        'equivalenciaVentas' => 5,
                    ],
                ],
                'cantidad' => 4,
            ],
            1,
        );

        $this->assertSame('addRenglon', $result['actions'][0]['action'] ?? null);
        $this->assertSame(20.0, (float) ($result['actions'][0]['payload']['cantidad'] ?? 0));
        $this->assertSame(4.0, (float) ($result['actions'][0]['payload']['cantidadVenta'] ?? 0));
        $this->assertSame(5.0, (float) ($result['actions'][0]['payload']['equivalenciaVentas'] ?? 0));
    }

    public function testConsultaFormattingDateOnlyAndTotals(): void
    {
        $this->assertSame('2026-07-13', CargaAsistenteConsultaFormatting::formatDateOnly('2026-07-13 15:30:00'));
        $this->assertSame('2026-08-13', CargaAsistenteConsultaFormatting::formatDateOnly('2026-08-13T10:00:00'));
        $this->assertNull(CargaAsistenteConsultaFormatting::formatDateOnly(null));

        $this->assertSame([], CargaAsistenteConsultaFormatting::totalsIfMultiple([
            ['saldo' => 10],
        ], 'saldo'));

        $this->assertSame(
            ['saldo' => 150.5],
            CargaAsistenteConsultaFormatting::totalsIfMultiple([
                ['saldo' => 100.5],
                ['saldo' => 50],
            ], 'saldo'),
        );

        $this->assertSame(
            ['importe' => 250.25],
            CargaAsistenteConsultaFormatting::totalsIfMultiple([
                ['importe' => 200],
                ['importe' => 50.25],
            ], 'importe'),
        );
    }

    public function testPreferCloserArticuloCandidatesSortsWithoutCollapsing(): void
    {
        $tool = new CargaAsistenteArticuloTool(
            $this->app->make(ArticuloCargaLookupService::class),
            new PedidosWebParameterService(),
        );

        $method = new \ReflectionMethod(CargaAsistenteArticuloTool::class, 'preferCloserArticuloCandidates');
        $method->setAccessible(true);

        $candidates = [
            [
                'codArticulo' => 'BBFN40',
                'descripcion' => 'BRAZO NOAR 40 CM CURVO',
            ],
            [
                'codArticulo' => 'BBFN15',
                'descripcion' => 'BRAZO NOAR 15 CM',
            ],
            [
                'codArticulo' => 'BBFN41',
                'descripcion' => 'BRAZO NOAR 40 CM RECTO',
            ],
        ];

        /** @var list<array<string, mixed>> $sorted */
        $sorted = $method->invoke($tool, 'brazo noar', $candidates);

        $this->assertCount(3, $sorted);
        $this->assertSame('BBFN15', $sorted[0]['codArticulo']);
        $this->assertSame(
            ['BBFN15', 'BBFN40', 'BBFN41'],
            array_column($sorted, 'codArticulo'),
        );
    }

    /**
     * @param  list<array<string, mixed>>  $renglones
     * @return array{
     *     modo: string|null,
     *     perfilUsuario: string|null,
     *     codCliente: string|null,
     *     cabecera: array<string, mixed>,
     *     renglones: list<array<string, mixed>>,
     *     readOnly: bool,
     *     codLista: int
     * }
     */
    private function cabeceraTool(): CargaAsistenteCabeceraTool
    {
        return new CargaAsistenteCabeceraTool(
            new PedidosWebParameterService(),
            $this->app->make(PedidosWebSpCargaCatalogoRepository::class),
        );
    }

    private function draftWithRenglones(array $renglones, string $perfilUsuario): array
    {
        return [
            'modo' => 'nuevo',
            'perfilUsuario' => $perfilUsuario,
            'codCliente' => 'C1',
            'cabecera' => [],
            'renglones' => $renglones,
            'readOnly' => false,
            'codLista' => 1,
        ];
    }
}
