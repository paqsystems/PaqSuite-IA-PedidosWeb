<?php

namespace App\Support\Admin;

/**
 * Puente contrato GEN-06 (SDK `PermisosAdminPage`) ↔ persistencia PedidosWeb (`idUsuario` / MONO).
 */
final class AdminPermisoGen06Bridge
{
    /**
     * @param  array<string, mixed>  $payload
     * @return array{idUsuario: int, idRol: int}
     */
    public static function normalizeCreatePayload(array $payload): array
    {
        return [
            'idUsuario' => (int) ($payload['userId'] ?? $payload['idUsuario'] ?? 0),
            'idRol' => (int) ($payload['rolId'] ?? $payload['idRol'] ?? 0),
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{idRol: int}
     */
    public static function normalizeUpdatePayload(array $payload): array
    {
        return [
            'idRol' => (int) ($payload['rolId'] ?? $payload['idRol'] ?? 0),
        ];
    }

    /**
     * @return array{usuarioId: ?int, empresaId: ?int, rolId: ?int}
     */
    public static function normalizeListFilters(
        ?int $userId,
        ?int $usuarioId,
        ?int $empresaId,
        ?int $rolId,
    ): array {
        $resolvedUserId = $userId ?? $usuarioId;

        return [
            'usuarioId' => $resolvedUserId !== null && $resolvedUserId > 0 ? $resolvedUserId : null,
            'empresaId' => $empresaId !== null && $empresaId > 0 ? $empresaId : null,
            'rolId' => $rolId !== null && $rolId > 0 ? $rolId : null,
        ];
    }

    /**
     * @param  array<int, mixed>  $rawItems
     * @return list<array{userId: int, empresaId: int, rolId: int}>
     */
    public static function normalizeBatchItems(array $rawItems): array
    {
        $items = [];

        foreach ($rawItems as $row) {
            if (! is_array($row)) {
                continue;
            }
            $userId = (int) ($row['userId'] ?? $row['idUsuario'] ?? 0);
            $rolId = (int) ($row['rolId'] ?? $row['idRol'] ?? 0);
            if ($userId <= 0 || $rolId <= 0) {
                continue;
            }
            $items[] = [
                'userId' => $userId,
                'empresaId' => (int) ($row['empresaId'] ?? $row['idEmpresa'] ?? 0),
                'rolId' => $rolId,
            ];
        }

        return $items;
    }

    /**
     * @param  array<string, mixed>  $legacy  salida `mapPermiso` host
     * @return array<string, mixed>
     */
    public static function mapListItemForSdk(array $legacy): array
    {
        $usuarioCodigo = (string) ($legacy['usuarioCodigo'] ?? $legacy['usuario'] ?? '');
        $rolNombre = (string) ($legacy['rolNombre'] ?? '');
        $userId = (int) ($legacy['userId'] ?? $legacy['idUsuario'] ?? 0);
        $rolId = (int) ($legacy['rolId'] ?? $legacy['idRol'] ?? 0);
        $empresaId = (int) ($legacy['empresaId'] ?? config('paqsuite_seed.monoEmpresaId'));

        return [
            'id' => (int) ($legacy['id'] ?? 0),
            'userId' => $userId,
            'usuario' => $usuarioCodigo,
            'usuarioNombre' => (string) ($legacy['usuarioNombre'] ?? ''),
            'empresaId' => $empresaId,
            'empresaNombre' => (string) ($legacy['empresaNombre'] ?? ''),
            'rolId' => $rolId,
            'rolCodigo' => (string) ($legacy['rolCodigo'] ?? $rolNombre),
            'rolNombre' => $rolNombre,
            'idUsuario' => $userId,
            'usuarioCodigo' => $usuarioCodigo,
            'idRol' => $rolId,
        ];
    }
}