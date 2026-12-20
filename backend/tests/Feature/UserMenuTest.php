<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Security\UserRoleUnionService;
use Tests\TestCase;

final class UserMenuTest extends TestCase
{
    private string $seedPassword;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedPassword = (string) config('paqsuite_seed.mvpPassword');

        $this->artisan('paqsuite:seed-menus-mvp')->assertExitCode(0);
        $this->artisan('paqsuite:seed-seguridad-mvp')->assertExitCode(0);
    }

    public function testSupervisorReceivesAllEnabledMvpMenuItems(): void
    {
        $response = $this->getJson('/api/v1/user/menu', $this->authHeadersFor('supervisor.mvp'));

        $response->assertOk()
            ->assertJsonPath('error', 0);

        $items = $response->json('resultado.items');
        $this->assertIsArray($items);

        $returnedProcedimientos = collect($this->flattenProcedimientos($items));
        $securityAdminEnabled = (bool) config('paqsuite_mvp.securityAdminEnabled');
        foreach (config('paqsuite_mvp.menuItems', []) as $menuItem) {
            $procedimiento = (string) $menuItem['procedimiento'];
            if (
                ! $securityAdminEnabled
                && in_array(
                    $procedimiento,
                    ['grp_seguridad', 'pw_adminroles', 'pw_adminpermisos', 'pw_adminempresas', 'pw_adminusuarios'],
                    true,
                )
            ) {
                continue;
            }

            $this->assertTrue(
                $returnedProcedimientos->contains($procedimiento),
                "Falta procedimiento {$procedimiento} en menu supervisor"
            );
        }
    }

    public function testVendedorAcotadoReceivesSubsetMenu(): void
    {
        $response = $this->getJson('/api/v1/user/menu', $this->authHeadersFor('vendedor.acotado.mvp'));

        $response->assertOk();

        $menu = (array) $response->json('resultado.items');

        $this->assertSame(
            ['grp_pedidos', 'pw_dashboard'],
            array_map(
                static fn (array $item): string => (string) ($item['procedimiento'] ?? ''),
                $menu
            )
        );

        $this->assertSame(
            [
                'pw_cargapedidos',
                'pw_presupuestosingresados',
                'pw_pedidosingresados',
            ],
            array_map(
                static fn (array $item): string => (string) ($item['procedimiento'] ?? ''),
                (array) ($menu[0]['children'] ?? [])
            )
        );

        $procedimientos = $this->flattenProcedimientos($menu);

        foreach (config('paqsuite_mvp.vendedorAcotadoProcedimientos', []) as $expectedProcedimiento) {
            $this->assertContains($expectedProcedimiento, $procedimientos);
        }

        $this->assertContains('grp_pedidos', $procedimientos);
    }

    public function testSupervisorReceivesConfiguredGroupedMenuStructure(): void
    {
        $response = $this->getJson('/api/v1/user/menu', $this->authHeadersFor('supervisor.mvp'));

        $response->assertOk();

        $menu = (array) $response->json('resultado.items');

        $expectedRoots = [
            'grp_pedidos',
            'grp_informes',
            'grp_gestion_presupuestos',
            'pw_dashboard',
            'pw_logsintegracion',
            'grp_general',
        ];
        if ((bool) config('paqsuite_mvp.securityAdminEnabled')) {
            $expectedRoots[] = 'grp_seguridad';
        }

        $this->assertSame(
            $expectedRoots,
            array_map(
                static fn (array $item): string => (string) ($item['procedimiento'] ?? ''),
                $menu
            )
        );

        $this->assertSame(
            [
                'pw_cargapedidos',
                'pw_importacionmasiva',
                'pw_presupuestosingresados',
                'pw_pedidosingresados',
                'pw_pedidospendientes',
                'pw_detallepedidos',
            ],
            array_map(
                static fn (array $item): string => (string) ($item['procedimiento'] ?? ''),
                (array) ($menu[0]['children'] ?? [])
            )
        );
    }

    public function testVendedorSinMenuReceivesVisibilityMenuFromRolAtributos(): void
    {
        $response = $this->getJson('/api/v1/user/menu', $this->authHeadersFor('vendedor.sinMenu.mvp'));

        $response->assertOk();

        $this->assertSame(
            [
                'grp_pedidos',
                'pw_importacionmasiva',
                'pw_dashboard',
            ],
            $this->flattenProcedimientos((array) $response->json('resultado.items'))
        );
    }

    public function testClienteReceivesDashboardOnlyFromVisibilityPermissions(): void
    {
        $user = User::query()->where('codigo', 'cliente.mvp')->firstOrFail();
        $union = app(UserRoleUnionService::class)->resolveForUser($user);

        if ($union->hasAccesoTotal()) {
            $this->markTestSkipped('cliente.mvp tiene acceso total en BD (permisos/roles residuales); limpiar PqPermiso/PqRolAtributo o usar BD MVP dedicada.');
        }

        $response = $this->getJson('/api/v1/user/menu', $this->authHeadersFor('cliente.mvp'));

        $response->assertOk();

        $this->assertSame(
            ['pw_dashboard'],
            $this->flattenProcedimientos((array) $response->json('resultado.items'))
        );
    }

    public function testMenuRequiresAuthentication(): void
    {
        $this->getJson('/api/v1/user/menu', $this->tenantHeaders())
            ->assertUnauthorized()
            ->assertJsonPath('respuesta', 'auth.unauthenticated');
    }

    public function testMenuRequiresValidTenant(): void
    {
        $token = $this->loginTokenFor('supervisor.mvp');

        $this->getJson('/api/v1/user/menu', [
            'X-Paq-Cliente' => 'tenant-invalido',
            'Authorization' => 'Bearer '.$token,
        ])->assertStatus(400)
            ->assertJsonPath('respuesta', 'tenant.invalid');
    }

    public function testMenuItemShapeMatchesContract(): void
    {
        $response = $this->getJson('/api/v1/user/menu', $this->authHeadersFor('vendedor.acotado.mvp'));

        $response->assertOk()
            ->assertJsonStructure([
                'resultado' => [
                    'items' => [
                        [
                            'id',
                            'menuKey',
                            'labelKey',
                            'text',
                            'routePath',
                            'routeName',
                            'procedimiento',
                            'tipoProceso',
                            'processType',
                            'iconName',
                            'descriptionKey',
                            'descriptionText',
                            'order',
                            'nodeType',
                            'children',
                        ],
                    ],
                ],
            ]);
    }

    public function testProcessMenuItemsExposeHeadMetadataForUiSection43(): void
    {
        $response = $this->getJson('/api/v1/user/menu', $this->authHeadersFor('supervisor.mvp'));

        $response->assertOk();

        $cheques = $this->findMenuNodeByRoute(
            (array) $response->json('resultado.items'),
            '/consultas/cheques',
        );
        $this->assertNotNull($cheques);
        $this->assertSame('menu.chequesCartera.description', $cheques['descriptionKey'] ?? null);
        $this->assertSame('process', $cheques['nodeType'] ?? null);

        $importacion = $this->findMenuNodeByRoute(
            (array) $response->json('resultado.items'),
            '/pedidos/importacion-masiva',
        );
        $this->assertNotNull($importacion);
        $this->assertSame('menu.pw_importacionmasiva.description', $importacion['descriptionKey'] ?? null);

        $carga = $this->findMenuNodeByRoute(
            (array) $response->json('resultado.items'),
            '/pedidos/carga',
        );
        $this->assertNotNull($carga);
        $this->assertSame('cart', $carga['iconName'] ?? null);

        $parametros = $this->findMenuNodeByRoute(
            (array) $response->json('resultado.items'),
            '/general/parametros',
        );
        $this->assertNotNull($parametros);
        $this->assertSame('menu.consultaParametros.description', $parametros['descriptionKey'] ?? null);
        $this->assertSame('preferences', $parametros['iconName'] ?? null);
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, string>
     */
    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<string, mixed>|null
     */
    private function findMenuNodeByRoute(array $items, string $routeName): ?array
    {
        $normalized = rtrim($routeName, '/') ?: '/';

        foreach ($items as $item) {
            $nodeRoute = rtrim((string) ($item['routeName'] ?? ''), '/') ?: '/';
            if (($item['nodeType'] ?? '') === 'process' && $nodeRoute === $normalized) {
                return $item;
            }

            $children = $item['children'] ?? [];
            if (is_array($children) && $children !== []) {
                $found = $this->findMenuNodeByRoute($children, $routeName);
                if ($found !== null) {
                    return $found;
                }
            }
        }

        return null;
    }

    private function flattenProcedimientos(array $items): array
    {
        $procedimientos = [];

        foreach ($items as $item) {
            $procedimiento = (string) ($item['procedimiento'] ?? '');
            if ($procedimiento !== '') {
                $procedimientos[] = $procedimiento;
            }

            $children = $item['children'] ?? [];
            if (is_array($children) && $children !== []) {
                $procedimientos = array_merge($procedimientos, $this->flattenProcedimientos($children));
            }
        }

        return $procedimientos;
    }

    /**
     * @return array<string, string>
     */
    private function authHeadersFor(string $codigo): array
    {
        return array_merge($this->tenantHeaders(), [
            'Authorization' => 'Bearer '.$this->loginTokenFor($codigo),
        ]);
    }

    private function loginTokenFor(string $codigo): string
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'codigo' => $codigo,
            'password' => $this->seedPassword,
        ], $this->tenantHeaders());

        $response->assertOk();

        return (string) $response->json('resultado.token');
    }

    /**
     * @return array<string, string>
     */
    private function tenantHeaders(): array
    {
        return [
            'X-Paq-Cliente' => 'desarrollo',
        ];
    }
}
