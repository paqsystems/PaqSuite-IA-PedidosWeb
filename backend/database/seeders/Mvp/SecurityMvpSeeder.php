<?php

namespace Database\Seeders\Mvp;

use App\Models\PqPermiso;
use App\Models\PqRol;
use App\Models\PqRolAtributo;
use App\Models\User;
use App\Services\Seed\PedidoswebReferenceBootstrap;
use App\Services\Seed\SeedUpsertService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

final class SecurityMvpSeeder extends Seeder
{
    public function __construct(
        private readonly SeedUpsertService $seedUpsertService,
        private readonly PedidoswebReferenceBootstrap $pedidoswebReferenceBootstrap,
    ) {}

    public function run(): void
    {
        $passwordHash = Hash::make((string) config('paqsuite_seed.mvpPassword'));
        $monoEmpresaId = (int) config('paqsuite_seed.monoEmpresaId', 0);

        foreach (config('paqsuite_mvp.users', []) as $userSeed) {
            $existingUser = User::query()
                ->where('codigo', $userSeed['codigo'])
                ->first();
            $userAttributes = [
                'name_user' => $userSeed['name'],
                'email' => $userSeed['email'],
                'activo' => $userSeed['activo'],
                'inhabilitado' => $userSeed['inhabilitado'],
                'first_login' => $userSeed['firstLogin'],
                'locale' => $userSeed['locale'],
                'theme' => $userSeed['theme'],
                'menu_abrir_nueva_pestana' => $userSeed['openInNewTab'] ?? null,
            ];

            if (
                $existingUser === null
                || blank($existingUser->password_hash)
                || (bool) config('paqsuite_seed.refreshPasswords', false)
            ) {
                $userAttributes['password_hash'] = $passwordHash;
            }

            // BD ERP compartida: solo abortar si divergen flags operativos (no email/nombre/locale).
            $conflictKeys = array_values(array_intersect(
                array_keys($userAttributes),
                ['activo', 'inhabilitado', 'first_login', 'menu_abrir_nueva_pestana'],
            ));

            $user = $this->seedUpsertService->upsertByNaturalKey(
                new User(),
                ['codigo' => $userSeed['codigo']],
                $userAttributes,
                $conflictKeys,
            );

            if ($userSeed['hasPermiso'] && $userSeed['rol'] !== null) {
                $rol = PqRol::query()->where('nombre_rol', $userSeed['rol'])->firstOrFail();

                $this->seedUpsertService->upsertByNaturalKey(
                    new PqPermiso(),
                    ['id_usuario' => $user->id],
                    [
                        'id_rol' => $rol->id,
                        'id_empresa' => $monoEmpresaId,
                    ],
                    // id_rol varía entre instalaciones; sincronizar sin abortar por ID distinto.
                    ['id_empresa'],
                );

                $this->syncCommercialLink($user, $userSeed);
                $this->syncRolAtributos($rol, $userSeed);

                if (! empty($userSeed['integracionErp'])) {
                    $this->syncIntegracionErpAtributos($rol);
                }
            }
        }
    }

    private function syncIntegracionErpAtributos(PqRol $rol): void
    {
        $procedimiento = (string) config('paqsuite_visibility.procedimientos.integracionMaestros');

        if ($procedimiento === '') {
            return;
        }

        PqRolAtributo::query()->updateOrCreate(
            [
                'id_rol' => $rol->id,
                'procedimiento' => $procedimiento,
            ],
            [
                'permiso_alta' => true,
                'permiso_baja' => false,
                'permiso_modi' => false,
                'permiso_repo' => false,
            ],
        );
    }

    /**
     * @param  array<string, mixed>  $userSeed
     */
    private function syncCommercialLink(User $user, array $userSeed): void
    {
        if (! config('paqsuite_seed.syncCommercial')) {
            return;
        }

        if ($userSeed['codLogin'] === null) {
            return;
        }

        $this->pedidoswebReferenceBootstrap->ensureMvpReferences();

        $codLogin = (string) $userSeed['codLogin'];

        if (! empty($userSeed['commercialDualLink'])) {
            $this->syncDualCommercialLink($user, $userSeed, $codLogin);

            return;
        }

        if ($userSeed['commercialTable'] === null) {
            return;
        }

        $this->seedUpsertService->upsertByNaturalKey(
            new \App\Models\PqPedidoswebLogin(),
            ['usuario' => $user->codigo],
            [
                'cod_usuario_web' => $codLogin,
                'password_bcrypt' => $user->password_hash,
                'primer_login' => (bool) $userSeed['firstLogin'],
                'tipo_cuenta' => $userSeed['commercialTable'] === 'cliente' ? 'C' : 'V',
                'cod_asociado' => $codLogin,
                'e_mail' => $userSeed['email'],
            ],
            ['cod_usuario_web', 'tipo_cuenta', 'cod_asociado', 'e_mail', 'primer_login'],
        );

        if ($userSeed['commercialTable'] === 'cliente') {
            $this->upsertClienteMvp($userSeed, $codLogin);

            return;
        }

        $this->upsertVendedorMvp($userSeed, $codLogin);
    }

    /**
     * Cliente y vendedor con el mismo cod_login (caso negativo login).
     *
     * @param  array<string, mixed>  $userSeed
     */
    private function syncDualCommercialLink(User $user, array $userSeed, string $codLogin): void
    {
        $this->seedUpsertService->upsertByNaturalKey(
            new \App\Models\PqPedidoswebLogin(),
            ['usuario' => $user->codigo],
            [
                'cod_usuario_web' => $codLogin,
                'password_bcrypt' => $user->password_hash,
                'primer_login' => (bool) $userSeed['firstLogin'],
                'tipo_cuenta' => 'V',
                'cod_asociado' => $codLogin,
                'e_mail' => $userSeed['email'],
            ],
            ['cod_usuario_web', 'tipo_cuenta', 'cod_asociado', 'e_mail', 'primer_login'],
        );

        $this->upsertVendedorMvp($userSeed, $codLogin, false);

        $this->upsertClienteMvp($userSeed, $codLogin, $codLogin);
    }

    /**
     * @param  array<string, mixed>  $userSeed
     */
    private function upsertClienteMvp(array $userSeed, string $codLogin, ?string $codVendedOverride = null): void
    {
        $codVended = $codVendedOverride ?? $this->resolveClienteCodVended($userSeed);
        $this->ensureVendedorStub($codVended, 'Vendedor MVP seed');

        $email = (string) ($userSeed['email'] ?? '');
        $nombre = (string) $userSeed['name'];

        $this->seedUpsertService->upsertByNaturalKey(
            new \App\Models\PqPedidoswebCliente(),
            ['cod_client' => $codLogin],
            [
                'nombre' => $nombre,
                'fantasia' => $nombre,
                'cod_login' => $codLogin,
                'cod_vended' => $codVended,
                'lista_precios' => 1,
                'cod_condvta' => 1,
                'cod_transpor' => (string) config('paqsuite_seed.mvpClienteCodTranspor', 'MVP'),
                'bonificacion' => 0,
                'nivel' => 0,
                'expreso' => '',
                'expreso_dire' => '',
                'e_mail' => $email !== '' ? $email : null,
                'razon_soci' => $nombre,
                'inhabilitado' => false,
            ],
            [
                'nombre',
                'fantasia',
                'cod_login',
                'cod_vended',
                'cod_transpor',
                'expreso',
                'expreso_dire',
                'e_mail',
                'razon_soci',
                'inhabilitado',
            ],
        );
    }

    /**
     * @param  array<string, mixed>  $userSeed
     */
    private function resolveClienteCodVended(array $userSeed): string
    {
        $fromSeed = $userSeed['codVended'] ?? $userSeed['cod_vended'] ?? null;
        if (is_string($fromSeed) && trim($fromSeed) !== '') {
            return trim($fromSeed);
        }

        return (string) config('paqsuite_seed.mvpClienteCodVended', 'VENACOT01');
    }

    /**
     * @param  array<string, mixed>  $userSeed
     */
    private function upsertVendedorMvp(array $userSeed, string $codLogin, ?bool $supervisorOverride = null): void
    {
        $supervisor = $supervisorOverride ?? (bool) $userSeed['supervisor'];
        $email = (string) ($userSeed['email'] ?? '');

        $this->seedUpsertService->upsertByNaturalKey(
            new \App\Models\PqPedidoswebVendedor(),
            ['cod_vended' => $codLogin],
            [
                'nombre' => $userSeed['name'],
                'cod_login' => $codLogin,
                'supervisor' => $supervisor,
                'mail_supervisor' => $supervisor ? $email : '',
                'e_mail' => $email !== '' ? $email : null,
            ],
            ['cod_login', 'supervisor'],
        );
    }

    private function ensureVendedorStub(string $codVended, string $nombre): void
    {
        if (\App\Models\PqPedidoswebVendedor::query()->where('cod_vended', $codVended)->exists()) {
            return;
        }

        \App\Models\PqPedidoswebVendedor::query()->create([
            'cod_vended' => $codVended,
            'nombre' => $nombre,
            'cod_login' => $codVended,
            'supervisor' => false,
            'mail_supervisor' => '',
            'e_mail' => null,
        ]);
    }

    /**
     * @param  array<string, mixed>  $userSeed
     */
    private function syncRolAtributos(PqRol $rol, array $userSeed): void
    {
        $procedimientos = config('paqsuite_mvp.visibilityProcedimientosByRole.'.(string) $rol->nombre_rol, []);

        if (($userSeed['rolAtributos'] ?? null) === 'acotado') {
            $procedimientos = array_merge(
                $procedimientos,
                config('paqsuite_mvp.vendedorAcotadoProcedimientos', [])
            );
        }

        $procedimientos = array_values(array_unique(array_filter($procedimientos, 'is_string')));

        if ($procedimientos === []) {
            return;
        }

        foreach ($procedimientos as $procedimiento) {
            $exists = PqRolAtributo::query()
                ->where('id_rol', $rol->id)
                ->where('procedimiento', $procedimiento)
                ->exists();

            if ($exists) {
                continue;
            }

            $permisos = $this->resolveRolAtributoPermisos($procedimiento, $userSeed);

            PqRolAtributo::query()->create(array_merge($permisos, [
                'id_rol' => $rol->id,
                'procedimiento' => $procedimiento,
            ]));
        }
    }

    /**
     * @param  array<string, mixed>  $userSeed
     * @return array{permiso_alta: bool, permiso_baja: bool, permiso_modi: bool, permiso_repo: bool}
     */
    private function resolveRolAtributoPermisos(string $procedimiento, array $userSeed): array
    {
        $vendedorAcotadoMenu = config('paqsuite_mvp.vendedorAcotadoProcedimientos', []);

        if (($userSeed['rolAtributos'] ?? null) === 'acotado'
            && in_array($procedimiento, $vendedorAcotadoMenu, true)) {
            $isDashboard = $procedimiento === 'pw_dashboard';

            return [
                'permiso_alta' => ! $isDashboard,
                'permiso_baja' => false,
                'permiso_modi' => ! $isDashboard,
                'permiso_repo' => true,
            ];
        }

        return [
            'permiso_alta' => false,
            'permiso_baja' => false,
            'permiso_modi' => false,
            'permiso_repo' => true,
        ];
    }
}
