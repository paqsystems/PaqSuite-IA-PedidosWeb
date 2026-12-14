<?php

namespace App\Services\Auth;

use App\Support\EmpresaThemeCatalog;
use PaqSuite\LaravelCore\Security\EmpresaAdminRepository;

/**
 * Tema de shell A1 (MONO): la apariencia vigente es la de la empresa activa en `pq_empresa`,
 * no la preferencia legacy en `users.theme`.
 */
final class EmpresaShellThemeResolver
{
    public function __construct(
        private readonly EmpresaAdminRepository $empresaAdminRepository,
    ) {
    }

    public function resolveUiThemeKey(): ?string
    {
        try {
            $items = $this->empresaAdminRepository->listAll();
        } catch (\Throwable) {
            return null;
        }

        if ($items === []) {
            return null;
        }

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $habilitada = $item['habilitada'] ?? $item['activo'] ?? true;
            if ($habilitada === false || $habilitada === 0 || $habilitada === '0') {
                continue;
            }
            $rawTheme = $item['theme'] ?? null;
            if ($rawTheme === null || $rawTheme === '') {
                continue;
            }

            return EmpresaThemeCatalog::toUiTheme((string) $rawTheme);
        }

        $first = $items[0];
        if (is_array($first) && isset($first['theme']) && $first['theme'] !== '') {
            return EmpresaThemeCatalog::toUiTheme((string) $first['theme']);
        }

        return null;
    }
}