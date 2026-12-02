# TR-SPEC-101-32-update CC #35 — Tareas programadas

| Campo | Valor |
|-------|-------|
| **Estado** | **Pendiente de Revisión** (D 02/12/2026) |

## Cambios FE

1. `useGenTasksSdkProps`: `createTareasProgramadasTranslator` + `normalizeLocale`.
2. `TareasProgramadasSdkRoutes`: layout host mínimo (sin `ProcessPageLayout`).
3. `useTaskProcessSimulationMap`: `listTaskProcesses` → `supportsSimulationByProcessId`.
4. i18n tabs en 5 locales.

## Tests

- E2E existentes `frontend/tests/e2e/gen/tareas-programadas*.spec.ts`.
- Smoke manual CA-35-04.