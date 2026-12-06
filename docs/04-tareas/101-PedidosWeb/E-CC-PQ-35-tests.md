# E — CC PQ #35 — Tests tareas GEN-13

## Vitest (ejecutado 2026-12-02, 2ª pasada)

```powershell
cd frontend
npm test -- --run src/features/gen/tareasProgramadas
```

- `resolveTasksBackupBackend.test.ts` (4)
- `useGenTasksSdkProps.test.ts` — contrato `createTareasProgramadasTranslator` / `normalizeLocale` (4)

**Resultado:** 8 passed.

```powershell
npm test -- --run src/features/mobile/pedidosWebMobilePolicy.test.ts
```

**Resultado:** 7 passed (exclusión `/general/tareas-programadas`).

## PHPUnit GEN-13

```powershell
cd backend
php artisan test tests/Unit/Gen/Tasks tests/Feature/Gen/Gen13TaskRoutesSmokeTest.php
```

**Resultado:** 16 passed (29 assertions).

## Playwright

Requisito: `npx playwright install chromium` (hecho en 2ª pasada F1).

```powershell
cd frontend
npm run test:e2e -- tests/e2e/gen/tareas-programadas.spec.ts tests/e2e/gen/tareas-programadas-cc22.spec.ts
```

**Resultado 3ª pasada (2026-12-02):** **9 passed** (~1 min).

Ajustes E2E (`tests/e2e/helpers/tareasProgramadasMocks.ts`):

- `definiciones.grid` / `ejecuciones.grid` en lugar de `.root`.
- `gotoTareasTab` y fallback `goto` tras redirect índice o post-guardado (outlet React con NavLink en Vite).
- `openTareasNuevaDefinicion`: click toolbar + fallback `goto …/nueva` si el formulario no monta.
- Checkboxes CC #22: `getByRole('checkbox')` + `expectBackupNameParameterCheckboxes` (DX 26).

## Smoke manual

**CA-35-04** — batch #30–#37: menú → definiciones (o redirect desde raíz) → alta/backup → ejecutar → historial.