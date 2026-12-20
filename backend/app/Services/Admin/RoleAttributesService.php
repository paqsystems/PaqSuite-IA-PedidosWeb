<?php

namespace App\Services\Admin;

use App\Exceptions\AuthFlowException;
use App\Models\PqMenu;
use App\Models\PqRol;
use App\Models\PqRolAtributo;
use App\Support\Admin\AdminRoleGen06Bridge;
use App\Support\AuthErrorCodes;
use App\Support\SqlServerIsolation;
use Illuminate\Support\Collection;

final class RoleAttributesService
{
    public function __construct(
        private readonly AdminRoleService $adminRoleService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function getForRole(int $rolId): array
    {
        $rol = $this->adminRoleService->findRoleOrFail($rolId);
        $accesoTotal = (bool) $rol->acceso_total;
        $arbol = $this->buildArbolForSdk();
        $items = $accesoTotal ? [] : $this->buildItemsForSdk($rol, $arbol);

        return [
            'accesoTotal' => $accesoTotal,
            'readOnly' => $accesoTotal,
            'rol' => $this->mapRolHeader($rol),
            'items' => $items,
            'arbol' => $arbol,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<string, mixed>
     */
    public function syncForRole(int $rolId, array $items): array
    {
        $rol = $this->adminRoleService->findRoleOrFail($rolId);

        if ((bool) $rol->acceso_total) {
            throw new AuthFlowException(AuthErrorCodes::validationFailed, 'admin.roles.atributosAccesoTotalReadOnly', 422);
        }

        $menuIdToProcedimiento = $this->procesoMenusById()
            ->mapWithKeys(static fn (PqMenu $menu): array => [(int) $menu->id => (string) $menu->procedimiento])
            ->all();
        $allowedProcedimientos = array_fill_keys(array_values($menuIdToProcedimiento), true);

        $normalized = [];
        foreach ($items as $item) {
            $procedimiento = (string) ($item['procedimiento'] ?? '');
            if ($procedimiento === '') {
                $menuId = (int) ($item['menuId'] ?? $item['menu_id'] ?? 0);
                if ($menuId <= 0 || ! isset($menuIdToProcedimiento[$menuId])) {
                    throw new AuthFlowException(AuthErrorCodes::validationFailed, 'validation.invalid', 422);
                }
                $procedimiento = $menuIdToProcedimiento[$menuId];
            } elseif (! isset($allowedProcedimientos[$procedimiento])) {
                throw new AuthFlowException(AuthErrorCodes::validationFailed, 'validation.invalid', 422);
            }

            $row = AdminRoleGen06Bridge::normalizeAtributoSyncItem($item, 0, $procedimiento);
            if ($row !== null) {
                $normalized[] = $row;
            }
        }

        $this->applySync($rol, $normalized);

        return $this->getForRole($rolId);
    }

    /**
     * @param  list<array{procedimiento: string, permisoAlta: bool, permisoBaja: bool, permisoModi: bool, permisoRepo: bool}>  $items
     */
    private function applySync(PqRol $rol, array $items): void
    {
        $eligibleProcedimientos = $this->eligibleProcessMenus()
            ->pluck('procedimiento')
            ->map(static fn ($value): string => (string) $value)
            ->all();

        $eligibleLookup = array_fill_keys($eligibleProcedimientos, true);

        SqlServerIsolation::transaction(function () use ($items, $rol, $eligibleLookup): void {
            foreach ($items as $item) {
                $procedimiento = (string) ($item['procedimiento'] ?? '');

                if ($procedimiento === '' || ! isset($eligibleLookup[$procedimiento])) {
                    throw new AuthFlowException(AuthErrorCodes::validationFailed, 'validation.invalid', 422);
                }

                $flags = [
                    'permiso_alta' => (bool) ($item['permisoAlta'] ?? false),
                    'permiso_baja' => (bool) ($item['permisoBaja'] ?? false),
                    'permiso_modi' => (bool) ($item['permisoModi'] ?? false),
                    'permiso_repo' => (bool) ($item['permisoRepo'] ?? false),
                ];

                $hasAny = $flags['permiso_alta'] || $flags['permiso_baja'] || $flags['permiso_modi'] || $flags['permiso_repo'];

                if (! $hasAny) {
                    PqRolAtributo::query()
                        ->where('id_rol', $rol->id)
                        ->where('procedimiento', $procedimiento)
                        ->delete();

                    continue;
                }

                PqRolAtributo::query()->updateOrInsert(
                    [
                        'id_rol' => $rol->id,
                        'procedimiento' => $procedimiento,
                    ],
                    array_merge($flags, [
                        'id_rol' => $rol->id,
                        'procedimiento' => $procedimiento,
                    ])
                );
            }
        });
    }

    /**
     * @param  list<array<string, mixed>>  $arbol
     * @return list<array<string, mixed>>
     */
    private function buildItemsForSdk(PqRol $rol, array $arbol): array
    {
        $existingByProcedimiento = PqRolAtributo::query()
            ->where('id_rol', $rol->id)
            ->get()
            ->keyBy('procedimiento');

        $procedimientoByMenuId = $this->procesoMenusById()
            ->mapWithKeys(static fn (PqMenu $menu): array => [(int) $menu->id => (string) $menu->procedimiento]);

        $items = [];
        foreach ($arbol as $node) {
            if (! ($node['esProceso'] ?? false)) {
                continue;
            }
            $menuId = (int) ($node['menuId'] ?? 0);
            $procedimiento = (string) ($procedimientoByMenuId->get($menuId) ?? '');
            if ($procedimiento === '') {
                continue;
            }
            /** @var PqRolAtributo|null $existing */
            $existing = $existingByProcedimiento->get($procedimiento);

            $items[] = [
                'menuId' => $menuId,
                'permisoAlta' => (bool) ($existing?->permiso_alta ?? false),
                'permisoBaja' => (bool) ($existing?->permiso_baja ?? false),
                'permisoModi' => (bool) ($existing?->permiso_modi ?? false),
                'permisoRepo' => (bool) ($existing?->permiso_repo ?? false),
            ];
        }

        return $items;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function buildArbolForSdk(): array
    {
        return $this->enabledMenus()
            ->map(function (PqMenu $menu): array {
                $parent = (int) ($menu->idparent ?? 0);

                return [
                    'menuId' => (int) $menu->id,
                    'padreId' => $parent > 0 ? $parent : null,
                    'titulo' => (string) $menu->text,
                    'esProceso' => $this->isProcessMenu($menu),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return Collection<int, PqMenu>
     */
    private function enabledMenus(): Collection
    {
        return PqMenu::query()
            ->where('enabled', true)
            ->orderBy('orden')
            ->orderBy('id')
            ->get();
    }

    /**
     * @return Collection<int, PqMenu>
     */
    private function eligibleProcessMenus(): Collection
    {
        return $this->enabledMenus()->filter(fn (PqMenu $menu): bool => $this->isProcessMenu($menu))->values();
    }

    /**
     * @return Collection<int, PqMenu>
     */
    private function procesoMenusById(): Collection
    {
        return $this->eligibleProcessMenus()->keyBy(static fn (PqMenu $menu): int => (int) $menu->id);
    }

    private function isProcessMenu(PqMenu $menu): bool
    {
        $procedimiento = (string) ($menu->procedimiento ?? '');
        if ($procedimiento !== '' && str_starts_with($procedimiento, 'grp_')) {
            return false;
        }

        $route = (string) ($menu->routeName ?? $menu->getAttribute('routeName') ?? '');
        if (trim($route) !== '') {
            return true;
        }

        $tipoProceso = strtoupper((string) ($menu->tipo_proceso ?? ''));
        if ($tipoProceso === 'A') {
            return true;
        }

        return $procedimiento !== '' && ! str_starts_with($procedimiento, 'grp_');
    }

    /**
     * @return array<string, mixed>
     */
    private function mapRolHeader(PqRol $rol): array
    {
        return [
            'id' => (int) $rol->id,
            'nombreRol' => (string) $rol->nombre_rol,
            'accesoTotal' => (bool) $rol->acceso_total,
        ];
    }
}