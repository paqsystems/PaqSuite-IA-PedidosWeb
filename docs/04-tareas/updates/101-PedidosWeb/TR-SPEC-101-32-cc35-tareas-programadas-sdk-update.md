# TR-SPEC-101-32-update CC #35 — Tareas programadas

| Campo | Valor |
|-------|-------|
| **Estado** | **Pendiente de Revisión** (D/E 02/12/2026; F1 3ª pasada E2E 9/9) |
| **Evidencia** | [D](../../04-tareas/101-PedidosWeb/D-CC-PQ-35-tareas-programadas-sdk.md) · [E](../../04-tareas/101-PedidosWeb/E-CC-PQ-35-tests.md) · [F1](../../04-tareas/101-PedidosWeb/F1-CC-PQ-35-verificacion-agente.md) |

## Cambios FE

1. `useGenTasksSdkProps`: `createTareasProgramadasTranslator` + `normalizeLocale`.
2. `TareasProgramadasSdkRoutes`: layout host mínimo (sin `ProcessPageLayout`); páginas exportadas para `protectedRoutes`.
3. `protectedRoutes.tsx`: rutas anidadas `/general/tareas-programadas` (fix outlet CC #35).
4. `useTaskProcessSimulationMap`: `listTaskProcesses` → `supportsSimulationByProcessId`.
5. i18n tabs en 5 locales + `registerTareasProgramadasI18nResources`.

## Tests

- Vitest `src/features/gen/tareasProgramadas` + policy mobile.
- PHPUnit `tests/Unit/Gen/Tasks` + `Gen13TaskRoutesSmokeTest`.
- Playwright `tareas-programadas.spec.ts` + `tareas-programadas-cc22.spec.ts` — **9 passed** (ver E).
- Smoke manual **CA-35-04** — bloquea cierre F humano.