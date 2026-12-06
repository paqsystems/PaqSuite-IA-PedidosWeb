# TR-SPEC-101-32 — CC #35 Tareas programadas SDK

Jira: [PIAPEDWEB-72](https://paqsystems.atlassian.net/browse/PIAPEDWEB-72)

| Campo | Valor |
|-------|-------|
| **SPEC** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **HU** | [HU-101-070-adopcion-sdk-tareas-programadas-cc35](../../03-historias-usuario/101-PedidosWeb/HU-101-070-adopcion-sdk-tareas-programadas-cc35.md) |
| **Estado** | **Finalizado (Parte I 04/12/2026)** |
| **Cierre I** | [I-SPEC-101-28-35](I-SPEC-101-28-35-cierre-formal.md) |
| **Evidencia** | [D](D-CC-PQ-35-tareas-programadas-sdk.md) · [E](E-CC-PQ-35-tests.md) · [F1](F1-CC-PQ-35-verificacion-agente.md) · [F](F-CC-PQ-35-verificacion.md) |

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
- Smoke manual **CA-35-04** — OK 04/12/2026 ([planilla](../../06-operacion/planilla-smoke-manual-cc30-38.md)).