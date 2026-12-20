<?php

namespace App\Support\Admin;

/**
 * Puente contrato GEN-06 (SDK `SecurityRolesPage` / `RolAtributosPage`) ↔ persistencia PedidosWeb (`Pq_Rol`).
 */
final class AdminRoleGen06Bridge
{
    /**
     * @param  array<string, mixed>  $payload
     * @return array{nombreRol: string, descripcionRol: string, accesoTotal: bool}
     */
    public static function normalizeUpsertPayload(array $payload): array
    {
        $nombre = trim((string) ($payload['nombre'] ?? $payload['nombreRol'] ?? ''));
        $codigo = trim((string) ($payload['codigo'] ?? $payload['descripcionRol'] ?? ''));

        if ($codigo === '' && $nombre !== '') {
            $codigo = self::slugCodigo($nombre);
        }

        return [
            'nombreRol' => $nombre,
            'descripcionRol' => $codigo,
            'accesoTotal' => (bool) ($payload['accesoTotal'] ?? $payload['acceso_total'] ?? false),
        ];
    }

    /**
     * @param  array<string, mixed>  $legacy  salida `mapRole` host
     * @return array<string, mixed>
     */
    public static function mapListItemForSdk(array $legacy): array
    {
        $id = (int) ($legacy['id'] ?? 0);
        $nombreRol = (string) ($legacy['nombreRol'] ?? $legacy['nombre_rol'] ?? '');
        $descripcionRol = (string) ($legacy['descripcionRol'] ?? $legacy['descripcion_rol'] ?? '');

        $codigo = $descripcionRol !== '' ? $descripcionRol : ($id > 0 ? 'R'.$id : self::slugCodigo($nombreRol));

        return [
            'id' => $id,
            'codigo' => $codigo,
            'nombre' => $nombreRol !== '' ? $nombreRol : $codigo,
            'accesoTotal' => (bool) ($legacy['accesoTotal'] ?? $legacy['acceso_total'] ?? false),
            'activo' => (bool) ($legacy['activo'] ?? $legacy['active'] ?? true),
            'nombreRol' => $nombreRol,
            'descripcionRol' => $descripcionRol,
            'enUso' => (bool) ($legacy['enUso'] ?? false),
        ];
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array{procedimiento: string, permisoAlta: bool, permisoBaja: bool, permisoModi: bool, permisoRepo: bool}|null
     */
    public static function normalizeAtributoSyncItem(array $item, int $menuId, string $procedimiento): ?array
    {
        if ($procedimiento === '') {
            return null;
        }

        return [
            'procedimiento' => $procedimiento,
            'permisoAlta' => (bool) ($item['permisoAlta'] ?? $item['permiso_alta'] ?? false),
            'permisoBaja' => (bool) ($item['permisoBaja'] ?? $item['permiso_baja'] ?? false),
            'permisoModi' => (bool) ($item['permisoModi'] ?? $item['permiso_modi'] ?? false),
            'permisoRepo' => (bool) ($item['permisoRepo'] ?? $item['permiso_repo'] ?? false),
        ];
    }

    private static function slugCodigo(string $nombre): string
    {
        $slug = preg_replace('/[^A-Za-z0-9]+/', '_', $nombre) ?? '';
        $slug = trim($slug, '_');

        return $slug !== '' ? strtoupper($slug) : 'ROL';
    }
}