# Verificación del agente — CC #35 Tareas programadas GEN-13

| Paso | Fecha | Nota |
|------|-------|------|
| 2ª pasada | 2026-12-02 | Fix routing anidado; E2E parcial |
| **3ª pasada** | **2026-12-02** | E2E GEN-13 **9/9**; cierre automatizado → **Pendiente de revisión humana** (smoke CA-35-04) |

**Skill:** `agent-verification-guide`.

## Resultado

**Aprobado con observaciones** — listo para **revisión humana / smoke** (Parte F), no para **Finalizado** sin CA-35-04.

La evidencia **automatizada** del CC queda cerrada (Vitest + PHPUnit + Playwright). Persisten observaciones de producto/SDK (`TaskScheduledLayout`, residual outlet en clic NavLink/toolbar) y el **smoke manual** acordado en batch #30–#37.

---

## Hallazgo crítico (corregido — 2ª pasada)

| Problema | Causa | Fix |
|----------|--------|-----|
| `/general/tareas-programadas/*` no mostraba solapas SDK | Ruta plana + `<Routes>` interno con paths relativos | Rutas anidadas bajo `ShellLayout` en `protectedRoutes.tsx` (patrón Partes) |
| Alta/edición definición | Paths planos como hermanos | `TareasProgramadasDefinicionesSection` + `index` / `nueva` / `:id/editar` |

Archivos: `protectedRoutes.tsx`, `TareasProgramadasSdkRoutes.tsx`, retirada en `pedidosWebRoutes.tsx`.

---

## Evidencia revisada (contrastes)

| Ítem | Partes (referencia) | PedidosWeb | Veredicto |
|------|---------------------|------------|-----------|
| Enrutamiento | `AppRouter` anidado | `protectedRoutes` anidado | **Alineado** |
| Traductor SDK | Overrides locales | `createTareasProgramadasTranslator` + `registerTareasProgramadasI18nResources` | **Alineado TR** |
| Simulación | — | `useTaskProcessSimulationMap` | **AC-03** |
| Backup MONO | — | `resolveTasksBackupBackend` + `tenancyMode="single"` + empresas | **CA-35-03 cableado** |
| TaskScheduledLayout | N/A | Ausente en pin `2.4.30-beta.22`; layout host documentado en SPEC | **Observación** |
| BE GEN-13 | — | Registry + SP; `Gen13TaskRoutesSmokeTest` | **OK** |

### Criterios de aceptación

| ID | Evidencia automatizada | Manual | Veredicto |
|----|------------------------|--------|-----------|
| CA-35-01 | Tabs host + testids; sin export SDK de layout | Smoke batch | Cumple **con observación** (layout host) |
| CA-35-02 | `Task*Page` + rutas anidadas; E2E CC #20 | Smoke batch | **Cumple** (automatizado) |
| CA-35-03 | Vitest backup; PHPUnit; form `backupBackend` | Backup real / Forge | Cableado OK; ejecución real pendiente usuario |
| CA-35-04 | E2E simulan alta/listado/ejecución/historial (mocks) | Usuario (batch) | **Pendiente humano** |

### i18n (AC-02)

- Tabs: `tareasProgramadas.tabs.*` (5 locales) + `menu.tareasProgramadas`.
- Grillas/form: traductor SDK + registro en bootstrap.
- Combo proceso: `processName` API cuando falte clave SDK en catálogo del pin.
- `normalizeLocale(...) ?? 'es'` en `useGenTasksSdkProps`.

---

## Tests — 3ª pasada (cierre E)

Detalle en [E-CC-PQ-35-tests.md](./E-CC-PQ-35-tests.md).

```text
# Vitest — 8 passed
npm test -- --run src/features/gen/tareasProgramadas
# + pedidosWebMobilePolicy 7 passed

# PHPUnit GEN-13 — 16 passed
php artisan test tests/Unit/Gen/Tasks tests/Feature/Gen/Gen13TaskRoutesSmokeTest.php

# Playwright — 9 passed (~1 min)
npm run test:e2e -- tests/e2e/gen/tareas-programadas.spec.ts tests/e2e/gen/tareas-programadas-cc22.spec.ts
```

Specs: CC #20 (solapas, navegación, alta BACKUP, historial) + CC #22 (flags nombre backup, edición, eliminar, run manual activo/inactivo).

---

## Residuales (no bloquean F automatizado)

1. **Outlet / NavLink:** en dev E2E, clic en solapa o botón «Nueva» a veces actualiza URL sin remontar el `Outlet`; los specs usan `goto` de respaldo (`gotoTareasTab`, `openTareasNuevaDefinicion`, post-guardado). **Recomendación:** mini-fix FE o ticket aparte; smoke manual valida flujo real.
2. **`TaskScheduledLayout`:** no está en el pin actual; chrome host es el contrato acordado en SPEC-update hasta bump SDK.
3. **Login E2E con backend real:** helper `secret` vs seed RDS — irrelevante con mocks actuales.

---

## Pendientes explícitos

- [ ] **Smoke CA-35-04** — responsable usuario (batch #30–#37).
- [ ] **Parte F / cierre CC** — tras smoke OK, marcar `Finalizado` en CC y promover Jira si aplica.
- [ ] Opcional: fix outlet + quitar fallbacks `goto` en E2E.

---

## Recomendación final

El CC #35 cumple **alcance D/E/F1 automatizado**: cableado GEN-13 usable, tests verdes, documentación enlazada. **Siguiente paso SDD:** revisión humana ([F-CC-PQ-35-verificacion.md](./F-CC-PQ-35-verificacion.md)) centrada en **CA-35-04**; mantener **Aprobado con observaciones** hasta ese smoke.