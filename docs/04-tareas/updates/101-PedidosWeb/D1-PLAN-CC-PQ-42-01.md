# Plan de implementación — TR-SPEC-101-17-cc42 (CC PQ #42-01)

| Campo | Valor |
|-------|--------|
| **TR** | [TR-SPEC-101-17-cc42-mobile-login-last-tenant.md](../../101-PedidosWeb/TR-SPEC-101-17-cc42-mobile-login-last-tenant.md) |
| **HU** | [HU-101-074-mobile-login-last-tenant-cc42.md](../../../03-historias-usuario/101-PedidosWeb/HU-101-074-mobile-login-last-tenant-cc42.md) |
| **SPEC** | [SPEC-101-17-update-cc-pq-42-01](../../../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-42-01-2026-12-21-mobile-login-last-tenant.md) |
| **Jira** | [PIAPEDWEB-98](https://paqsystems.atlassian.net/browse/PIAPEDWEB-98) |
| **Tipo TR / superficie** | **mobile** (Capacitor); regresión web build mínima |
| **Estado D1** | **Cerrado** 21/12/2026 |
| **Método** | Skill `ai-planning-mode` |

---

## Alcance entendido

Precarga fiable del tenant en login native: default **`demo`** sin historial; **`lastTenant`** solo tras login exitoso; intentos fallidos y health en config **no** persisten `last`. Sin cambios backend, BD ni layout GEN-04.

**Punto crítico C1:** separar **ephemeral** (`cachedTenant` en memoria) vs **commit** (Preferences). `setActiveTenant` hoy escribe ambas claves antes del éxito — es la raíz de H-02.

**Estado código (pre-D):** `LoginPage` usa `getLastTenantForLogin` con `if (lastTenant)`; `handleSubmit` llama `setActiveTenant` pre-login; `MobileConfigPopup` idem en health. **D** alinea a TR §3 + §11.

---

## Fuentes leídas

- SPEC: CC42-01 (decisiones, CA-42-01-01…05, AMB-M-42-xx)
- HU: HU-101-074 (CA-01…07, RN-01…07)
- TR: §3 semántica commit/ephemeral, §6 archivos, §8 Vitest, **C1 §11**
- Código: `mobileRuntime.ts`, `mobilePreferences.ts`, `LoginPage.tsx`, `MobileConfigPopup.tsx`, `authStorage.ts`, `installApiAuthFetch.ts` (headers vía `resolveTenantForApiHeaders`)
- Tests referencia: `mobileApiUrlMigration.test.ts` (patrón mock Capacitor)

---

## Impacto esperado

### Base de datos

**Ninguno.**

### Backend

**Ninguno.**

### Frontend — web

- `LoginPage` rama `!nativeApp` y `pedidosWebClienteBootstrap` → **sin** cambio de comportamiento ( `setActiveTenant` solo memoria en web).
- Regresión: `npm run build`.

### Frontend — mobile

| Área | Archivo | Acción D |
|------|---------|----------|
| Runtime | `mobileRuntime.ts` | Export `MOBILE_LOGIN_DEFAULT_TENANT`; `getLastTenantForLogin` → `demo`; `setEphemeralTenantForApi`; `commitTenantAfterSuccessfulLogin`; refactor `setActiveTenant` native → ephemeral-only o internal |
| Login | `LoginPage.tsx` | Precarga siempre `setTenant(await getLast…)`; submit: ephemeral → login → commit en éxito **antes** `navigate(firstLogin)` |
| Config | `MobileConfigPopup.tsx` | `setEphemeralTenantForApi` en health |
| Tests | `mobileRuntime.test.ts` | **Nuevo** — mock `mobilePreferences` |
| Boot | `main.tsx` | **No tocar** salvo regresión CC41 |

### Tests (E)

| Capa | Comando |
|------|---------|
| Vitest | `cd frontend && npm test -- mobileRuntime` |
| Build web | `npm run build` |
| Manual Android | CA-01…04, CA-06, CA-07 |

### Documentación

**Opcional:** una línea en `MANUAL-DEL-PROGRAMADOR.md` mobile §tenant default `demo` + claves Preferences (solo si TR/F pide; no bloqueante D).

### DevOps

Ninguno.

---

## Riesgos y mitigaciones

| Riesgo | Mitigación |
|--------|------------|
| Romper headers post-login (CC41) | CA-04 smoke; `commit` tras éxito deja activo persistido |
| Tests sin plugin Capacitor | Mock `readMobilePreferences` / `writeMobilePreference` |
| Olvidar firstLogin | `await commit` antes de `navigate('/change-password')` |
| Export público `setActiveTenant` usado en web | Mantener firma; web branch sin Preferences |

---

## Orden de implementación (D)

| Paso | Tarea TR | Entregable |
|------|----------|------------|
| 1 | **T2** | `mobileRuntime.ts`: constante, ephemeral, commit, getLast con `demo`; ajustar `setActiveTenant` |
| 2 | **T1** | Tests `mobileRuntime.test.ts` verdes (CA-05) |
| 3 | **T3** | `LoginPage.tsx` flujo §3 |
| 4 | **T4** | `MobileConfigPopup.tsx` health ephemeral |
| 5 | **T5–T6** | `npm run build` + revisión manual checklist §2 TR |

**No paralelizar** paso 3 antes de 1–2 (API runtime estable).

---

## Estrategia de tests (§8 TR)

1. `getLastTenantForLogin` con prefs vacías → `'demo'`.
2. `commitTenantAfterSuccessfulLogin` → mock escribe `tenant` + `lastTenant`.
3. `setEphemeralTenantForApi` → `writeMobilePreference` **no** llamado para `lastTenant`.
4. Opcional: fallo login no invoca commit (integración LoginPage mock).

---

## Decisiones pendientes

**Ninguna** — cerradas en SPEC A1 y TR C1.

---

## Confirmación de alcance

**No se amplía** respecto SPEC/HU/TR: sin menú CC42-02, sin Artículos CC42-03, sin API nueva, sin cambio web login tenant bridge.

---

## Checklist D1

- [x] TR C1 apta
- [x] Orden T1→T6 definido
- [x] Archivos listados
- [x] Tests identificados
- [x] Sin código en este paso

## Veredicto D1

**Listo para Parte D** — implementar según tabla «Orden de implementación».