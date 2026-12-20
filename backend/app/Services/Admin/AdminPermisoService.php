<?php

namespace App\Services\Admin;

use App\Exceptions\AuthFlowException;
use App\Models\PqPermiso;
use App\Models\User;
use App\Support\Admin\AdminPermisoGen06Bridge;
use App\Support\AuthErrorCodes;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use PaqSuite\LaravelCore\Security\EmpresaAdminRepository;

final class AdminPermisoService
{
    public function __construct(
        private readonly AdminRoleService $adminRoleService,
        private readonly EmpresaAdminRepository $empresaAdminRepository,
    ) {}

    /**
     * @return array{items: array<int, array<string, mixed>>}
     */
    public function list(?int $usuarioId = null, ?int $rolId = null, ?int $empresaId = null): array
    {
        $monoEmpresaId = (int) config('paqsuite_seed.monoEmpresaId');

        $query = PqPermiso::query()
            ->with(['user', 'rol'])
            ->where('id_empresa', $monoEmpresaId)
            ->orderByDesc('id');

        if ($usuarioId !== null) {
            $query->where('id_usuario', $usuarioId);
        }

        if ($rolId !== null) {
            $query->where('id_rol', $rolId);
        }

        if ($empresaId !== null && $empresaId !== $monoEmpresaId) {
            return ['items' => []];
        }

        $items = $query->get()
            ->map(fn (PqPermiso $permiso): array => AdminPermisoGen06Bridge::mapListItemForSdk($this->mapPermiso($permiso)))
            ->values()
            ->all();

        return ['items' => $items];
    }

    /**
     * @param  array{idUsuario: int, idRol: int}  $payload
     * @return array<string, mixed>
     */
    public function create(array $payload): array
    {
        $idUsuario = (int) ($payload['idUsuario'] ?? 0);
        $idRol = (int) ($payload['idRol'] ?? 0);

        $this->assertValidReferences($idUsuario, $idRol);
        $this->assertUniqueAssignment($idUsuario, $idRol);

        $permiso = PqPermiso::query()->create([
            'id_usuario' => $idUsuario,
            'id_rol' => $idRol,
            'id_empresa' => (int) config('paqsuite_seed.monoEmpresaId'),
        ]);

        $permiso->load(['user', 'rol']);

        return AdminPermisoGen06Bridge::mapListItemForSdk($this->mapPermiso($permiso));
    }

    /**
     * @param  array{idRol?: int}  $payload
     * @return array<string, mixed>
     */
    public function update(int $id, array $payload): array
    {
        $permiso = $this->findPermisoOrFail($id);
        $idRol = (int) ($payload['idRol'] ?? 0);

        if ($idRol <= 0) {
            throw new AuthFlowException(AuthErrorCodes::validationFailed, 'admin.permisos.validation.rolRequired', 422);
        }

        $this->adminRoleService->findRoleOrFail($idRol);

        if ((int) $permiso->id_rol !== $idRol) {
            $this->assertUniqueAssignment((int) $permiso->id_usuario, $idRol, (int) $permiso->id);
        }

        $permiso->id_rol = $idRol;
        $permiso->save();
        $permiso->load(['user', 'rol']);

        return AdminPermisoGen06Bridge::mapListItemForSdk($this->mapPermiso($permiso));
    }

    public function delete(int $id): void
    {
        $permiso = $this->findPermisoOrFail($id);
        $permiso->delete();
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, page: int, page_size: int, total: int, total_pages: int}
     */
    public function lookupUsuarios(?string $search, int $page, int $pageSize): array
    {
        $pageSize = max(1, min($pageSize, 50));
        $page = max(1, $page);

        $query = User::query()
            ->where('activo', true)
            ->where('inhabilitado', false)
            ->orderBy('codigo');

        if ($search !== null && trim($search) !== '') {
            $term = '%'.trim($search).'%';
            $query->where(function ($builder) use ($term): void {
                $builder
                    ->where('codigo', 'like', $term)
                    ->orWhere('name_user', 'like', $term);
            });
        }

        /** @var LengthAwarePaginator $paginator */
        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        return [
            'items' => collect($paginator->items())->map(static fn (User $user): array => [
                'id' => (int) $user->id,
                'codigo' => (string) $user->codigo,
                'nameUser' => (string) ($user->name_user ?? $user->codigo),
            ])->values()->all(),
            'page' => $paginator->currentPage(),
            'page_size' => $paginator->perPage(),
            'total' => $paginator->total(),
            'total_pages' => $paginator->lastPage(),
        ];
    }

    public function findPermisoOrFail(int $id): PqPermiso
    {
        $permiso = PqPermiso::query()
            ->where('id_empresa', (int) config('paqsuite_seed.monoEmpresaId'))
            ->find($id);

        if ($permiso === null) {
            throw new AuthFlowException(AuthErrorCodes::notFound, 'admin.notFound', 404);
        }

        return $permiso;
    }

    private function assertValidReferences(int $idUsuario, int $idRol): void
    {
        if ($idUsuario <= 0) {
            throw new AuthFlowException(AuthErrorCodes::validationFailed, 'admin.permisos.validation.usuarioRequired', 422);
        }

        if ($idRol <= 0) {
            throw new AuthFlowException(AuthErrorCodes::validationFailed, 'admin.permisos.validation.rolRequired', 422);
        }

        $user = User::query()
            ->where('id', $idUsuario)
            ->where('activo', true)
            ->where('inhabilitado', false)
            ->first();

        if ($user === null) {
            throw new AuthFlowException(AuthErrorCodes::validationFailed, 'admin.permisos.validation.usuarioRequired', 422);
        }

        $this->adminRoleService->findRoleOrFail($idRol);
    }

    private function assertUniqueAssignment(int $idUsuario, int $idRol, ?int $ignorePermisoId = null): void
    {
        $query = PqPermiso::query()
            ->where('id_usuario', $idUsuario)
            ->where('id_rol', $idRol)
            ->where('id_empresa', (int) config('paqsuite_seed.monoEmpresaId'));

        if ($ignorePermisoId !== null) {
            $query->where('id', '!=', $ignorePermisoId);
        }

        if ($query->exists()) {
            throw new AuthFlowException(AuthErrorCodes::validationFailed, 'admin.permisos.duplicateAssignment', 422);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function mapPermiso(PqPermiso $permiso): array
    {
        $empresaId = (int) $permiso->id_empresa;
        $rolNombre = (string) ($permiso->rol?->nombre_rol ?? '');

        return [
            'id' => (int) $permiso->id,
            'idUsuario' => (int) $permiso->id_usuario,
            'usuarioCodigo' => (string) ($permiso->user?->codigo ?? ''),
            'usuarioNombre' => (string) ($permiso->user?->name_user ?? $permiso->user?->codigo ?? ''),
            'idRol' => (int) $permiso->id_rol,
            'rolNombre' => $rolNombre,
            'rolCodigo' => $rolNombre,
            'empresaId' => $empresaId,
            'empresaNombre' => $this->resolveEmpresaNombre($empresaId),
        ];
    }

    private function resolveEmpresaNombre(int $empresaId): string
    {
        static $cache = [];

        if (array_key_exists($empresaId, $cache)) {
            return $cache[$empresaId];
        }

        $item = $this->empresaAdminRepository->findById($empresaId);
        $nombre = is_array($item)
            ? (string) ($item['nombreEmpresa'] ?? $item['nombre'] ?? '')
            : '';

        $cache[$empresaId] = $nombre;

        return $nombre;
    }
}
