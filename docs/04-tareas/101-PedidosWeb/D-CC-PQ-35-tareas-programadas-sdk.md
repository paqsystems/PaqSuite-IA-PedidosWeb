# D — CC PQ #35 — Tareas programadas GEN-13

## Cambios

- `useGenTasksSdkProps.ts` — traductor SDK.
- `TareasProgramadasSdkRoutes.tsx` — layout + páginas exportadas.
- `protectedRoutes.tsx` — **rutas anidadas** `/general/tareas-programadas` (patrón Partes; fix 2ª pasada F1).
- `useTaskProcessSimulationMap.ts` — mapa de simulación.
- `i18n.ts` — `registerTareasProgramadasI18nResources`.
- Locales — claves `tareasProgramadas.tabs.*`.

## Deploy

Sin SQL adicional (GEN-13 ya desplegado vía CC #20/#22).

## Tests

Ver [E-CC-PQ-35-tests.md](./E-CC-PQ-35-tests.md). Cierre automatizado 3ª pasada F1: **Vitest 8 + PHPUnit 16 + Playwright 9/9**.

| Campo | Valor |
|-------|-------|
| **Estado TR** | [Pendiente de Revisión](../updates/101-PedidosWeb/TR-SPEC-101-32-cc35-tareas-programadas-sdk-update.md) |
| **F1** | [F1-CC-PQ-35-verificacion-agente.md](./F1-CC-PQ-35-verificacion-agente.md) |