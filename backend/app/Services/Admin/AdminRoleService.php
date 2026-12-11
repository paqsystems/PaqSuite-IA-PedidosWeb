<?php

namespace App\Services\Admin;

use App\Exceptions\AuthFlowException;
use App\Models\PqPermiso;
use App\Models\PqRol;
use App\Support\AuthErrorCodes;
use Illuminate\Support\Collection;

final class AdminRoleService
{
    /**
     * @return array{items: array<int, array<string, mixed>>}
     */
    public function list(?string $search = null): array
    {
        $query = PqRol::query()->orderBy('nombre_rol');

        if ($search !== null && trim($search) !== '') {
            $term = '%'.trim($search).'%';
            $query->where(function ($builder) use ($term): void {
                $builder
                    ->where('nombre_rol', 'like', $term)
                    ->orWhere('descripcion_rol', 'like', $term);
            });
        }

        $rolesInUse = PqPermiso::query()
            ->select('id_rol')
            ->distinct()
            ->pluck('id_rol')
            ->map(static fn ($id): int => (int) $id)
            ->all();

        $rolesInUseLookup = array_fill_keys($rolesInUse, true);

        $items = $query->get()->map(static function (PqRol $rol) use ($rolesInUseLookup): array {
            return [
                'id' => (int) $rol->id,
                'nombreRol' => (string) $rol->nombre_rol,
                'descripcionRol' => (string) ($rol->descripcion_rol ?? ''),
                'accesoTotal' => (bool) $rol->acceso_total,
                'enUso' => isset($rolesInUseLookup[(int) $rol->id]),
            ];
        })->values()->all();

        return ['items' => $items];
    }

    /**
     * Listado con ítems en shape GEN-06 (`codigo`, `nombre`, …).
     *
     * @return array{items: array<int, array<string, mixed>>}
     */
    public function listForSdk(?string $search = null): array
    {
        $legacy = $this->list($search);
        $items = array_map(
            static fn (array $row): array => \App\Support\Admin\AdminRoleGen06Bridge::mapListItemForSdk($row),
            $legacy['items']
        );

        return ['items' => $items];
    }

    /**
     * @param  array{nombreRol?: string, descripcionRol?: string|null, accesoTotal?: bool}  $payload
     * @return array<string, mixed>
     */
    public function create(array $payload): array
    {
        $nombreRol = trim((string) ($payload['nombreRol'] ?? ''));

        if ($nombreRol === '') {
            throw new AuthFlowException(AuthErrorCodes::validationFailed, 'validation.required', 422);
        }

        $this->assertUniqueName($nombreRol);

        $rol = PqRol::query()->create([
            'nombre_rol' => $nombreRol,
            'descripcion_rol' => (string) ($payload['descripcionRol'] ?? ''),
            'acceso_total' => (bool) ($payload['accesoTotal'] ?? false),
        ]);

        return $this->mapRole($rol, false);
    }

    /**
     * @return array{item: array<string, mixed>}
     */
    public function createForSdk(array $payload): array
    {
        $mapped = \App\Support\Admin\AdminRoleGen06Bridge::normalizeUpsertPayload($payload);
        $legacy = $this->create($mapped);

        return ['item' => \App\Support\Admin\AdminRoleGen06Bridge::mapListItemForSdk($legacy)];
    }

    /**
     * @param  array{nombreRol?: string, descripcionRol?: string|null, accesoTotal?: bool}  $payload
     * @return array<string, mixed>
     */
    public function update(int $id, array $payload): array
    {
        $rol = $this->findRoleOrFail($id);

        if (array_key_exists('nombreRol', $payload)) {
            $nombreRol = trim((string) $payload['nombreRol']);

            if ($nombreRol === '') {
                throw new AuthFlowException(AuthErrorCodes::validationFailed, 'validation.required', 422);
            }

            if (strcasecmp($nombreRol, (string) $rol->nombre_rol) !== 0) {
                $this->assertUniqueName($nombreRol);
            }

            $rol->nombre_rol = $nombreRol;
        }

        if (array_key_exists('descripcionRol', $payload)) {
            $rol->descripcion_rol = (string) ($payload['descripcionRol'] ?? '');
        }

        if (array_key_exists('accesoTotal', $payload)) {
            $rol->acceso_total = (bool) $payload['accesoTotal'];
        }

        $rol->save();

        $enUso = PqPermiso::query()->where('id_rol', $rol->id)->exists();

        return $this->mapRole($rol, $enUso);
    }

    /**
     * @return array{item: array<string, mixed>}
     */
    public function updateForSdk(int $id, array $payload): array
    {
        $patch = [];
        if (array_key_exists('nombre', $payload) || array_key_exists('nombreRol', $payload)) {
            $patch['nombreRol'] = trim((string) ($payload['nombre'] ?? $payload['nombreRol'] ?? ''));
        }
        if (array_key_exists('codigo', $payload) || array_key_exists('descripcionRol', $payload)) {
            $patch['descripcionRol'] = trim((string) ($payload['codigo'] ?? $payload['descripcionRol'] ?? ''));
        }
        if (array_key_exists('accesoTotal', $payload) || array_key_exists('acceso_total', $payload)) {
            $patch['accesoTotal'] = (bool) ($payload['accesoTotal'] ?? $payload['acceso_total'] ?? false);
        }

        if ($patch === []) {
            $patch = \App\Support\Admin\AdminRoleGen06Bridge::normalizeUpsertPayload($payload);
        }

        $legacy = $this->update($id, $patch);

        return ['item' => \App\Support\Admin\AdminRoleGen06Bridge::mapListItemForSdk($legacy)];
    }

    public function delete(int $id): void
    {
        $rol = $this->findRoleOrFail($id);

        if (PqPermiso::query()->where('id_rol', $rol->id)->exists()) {
            throw new AuthFlowException(AuthErrorCodes::validationFailed, 'admin.roles.deleteInUse', 422);
        }

        $rol->delete();
    }

    public function findRoleOrFail(int $id): PqRol
    {
        $rol = PqRol::query()->find($id);

        if ($rol === null) {
            throw new AuthFlowException(AuthErrorCodes::notFound, 'admin.notFound', 404);
        }

        return $rol;
    }

    private function assertUniqueName(string $nombreRol): void
    {
        $exists = PqRol::query()
            ->whereRaw('LOWER(nombre_rol) = ?', [mb_strtolower($nombreRol)])
            ->exists();

        if ($exists) {
            throw new AuthFlowException(AuthErrorCodes::validationFailed, 'admin.roles.duplicateRoleName', 422);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function mapRole(PqRol $rol, bool $enUso): array
    {
        return [
            'id' => (int) $rol->id,
            'nombreRol' => (string) $rol->nombre_rol,
            'descripcionRol' => (string) ($rol->descripcion_rol ?? ''),
            'accesoTotal' => (bool) $rol->acceso_total,
            'enUso' => $enUso,
        ];
    }
}
