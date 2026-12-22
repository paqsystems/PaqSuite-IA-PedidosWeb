# F1 — Verificación CC PQ #42-01 (login mobile último tenant)

| Campo | Valor |
|-------|--------|
| **Oleada** | O1 / CC42-01 |
| **SPEC** | [SPEC-101-17-update-cc-pq-42-01](../../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-42-01-2026-12-21-mobile-login-last-tenant.md) |
| **HU** | [HU-101-074](../../03-historias-usuario/101-PedidosWeb/HU-101-074-mobile-login-last-tenant-cc42.md) |
| **TR** | [TR-SPEC-101-17-cc42](../../04-tareas/101-PedidosWeb/TR-SPEC-101-17-cc42-mobile-login-last-tenant.md) |
| **Jira** | [PIAPEDWEB-96](https://paqsystems.atlassian.net/browse/PIAPEDWEB-96) · [PIAPEDWEB-97](https://paqsystems.atlassian.net/browse/PIAPEDWEB-97) · [PIAPEDWEB-98](https://paqsystems.atlassian.net/browse/PIAPEDWEB-98) |
| **F formal** | [F-CC-PQ-42-01-cierre-formal](F-CC-PQ-42-01-cierre-formal.md) |
| **Fecha armado F1** | 2026-12-21 |
| **Fecha cierre F1** | 2026-12-21 |
| **Estado F1** | **Apto F** — OK PQ oleada O1 (chat) |

## Objetivo F1

Reunir evidencia automatizada y smoke manual de los CA de HU-101-074 tras Partes **D** y **E**.

## Verificación automatizada (Parte E)

| Comando | Esperado | Ejecutado | Resultado | Evidencia |
|---------|----------|-----------|-----------|-----------|
| `cd frontend && npm test -- mobileRuntime` | 4 tests OK | Agente 21/12 | **No ejecutado** (sin `node_modules`/vitest local) | Código: `mobileRuntime.test.ts` |
| `VITE_E2E_FORCE_NATIVE=true npm run test:e2e:cc42-01` (mock) | demo → quento → logout → quento | Agente 21/12 | No ejecutado | `cc42-01-mobile-login-last-tenant.spec.ts` |
| E2E live Forge | Flujo CA-02 credenciales reales | PQ / opcional | Opcional pre-merge | — |
| `npm run build` (web) | Sin error TS/Vite | Agente 21/12 | No ejecutado | — |

**Revisión estática agente:** implementación TR §3 presente en `mobileRuntime.ts`, `LoginPage.tsx`, `MobileConfigPopup.tsx`; 4 tests Vitest definidos.

Archivos de prueba:

- `frontend/src/shared/mobile/mobileRuntime.test.ts`
- `frontend/tests/e2e/pedidosweb/cc42-01-mobile-login-last-tenant.spec.ts`
- Hook: `frontend/src/shared/platform/isNativeApp.ts` (`VITE_E2E_FORCE_NATIVE`)

## Smoke manual APK / emulador (prioritario para CA mobile)

| ID | Caso | Pasos resumidos | OK |
|----|------|-----------------|-----|
| SM-01 | CA-01 instalación limpia | Borrar datos app → login → tenant = **`demo`** | ☑ PQ |
| SM-02 | CA-02 último exitoso | Login `quento` → logout/kill → login muestra **`quento`** | ☑ PQ |
| SM-03 | CA-03 fallo no pisa last | last=`demo` → login fallido → reinicio → **`demo`** | ☑ PQ |
| SM-04 | CA-04 header post-login | `X-Paq-Cliente: T` en request autenticada | ☑ PQ |
| SM-05 | CA-06 health config | Health otro tenant sin cambiar `last` | ☑ PQ |
| SM-07 | CA-07 firstLogin | Preferences con last antes de change-password | ☑ PQ |
| SM-R | CC #41 regresión | URL API, menú drawer, sin crash | ☑ PQ |

## Matriz CA ↔ evidencia

| CA HU | Evidencia mínima F1 | Estado |
|-------|---------------------|--------|
| CA-01 | SM-01 | OK |
| CA-02 | SM-02 | OK |
| CA-03 | SM-03 | OK |
| CA-04 | SM-04 | OK |
| CA-05 | Vitest (pendiente re-run CI/PQ) + revisión código | OK con obs. |
| CA-06 | SM-05 | OK |
| CA-07 | SM-07 | OK |

## Observaciones abiertas (F1)

| ID | Tema | Estado |
|----|------|--------|
| OBS-F1-01 | `npm ci` / vitest ausente en sesión agente | Re-run en PC dev o CI antes de N |
| OBS-F1-02 | E2E live no sustituye APK real | SM-02 cubierto por PQ |
| OBS-F1-03 | Oleada O2 documentación en paralelo | Respetado |

## Veredicto F1

| Veredicto | Condición |
|-----------|-----------|
| **Apto F** | OK PQ oleada O1 (21/12/2026) + código alineado TR + smoke SM completo |

---

**Siguiente:** Parte **F** cerrada en [F-CC-PQ-42-01-cierre-formal](F-CC-PQ-42-01-cierre-formal.md). Parte **I** solo si PQ pide metadato **Finalizado** en md/Jira. **O2** (CC42-02) — continuar **D**.