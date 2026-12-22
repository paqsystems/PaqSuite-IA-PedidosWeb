# TR-SPEC-101-17 — CC #42-01 Login mobile último tenant

Jira: [PIAPEDWEB-98](https://paqsystems.atlassian.net/browse/PIAPEDWEB-98)

| Campo | Valor |
|-------|--------|
| **TR origen** | CC #42 CC42-01 / SPEC-update tenant login |
| **HU relacionada** | [HU-101-074-mobile-login-last-tenant-cc42](../../03-historias-usuario/101-PedidosWeb/HU-101-074-mobile-login-last-tenant-cc42.md) |
| **SPEC relacionada** | [SPEC-101-17-update-cc-pq-42-01](../../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-42-01-2026-12-21-mobile-login-last-tenant.md) |
| **Story Jira** | [PIAPEDWEB-97](https://paqsystems.atlassian.net/browse/PIAPEDWEB-97) |
| **Épica Jira** | [PIAPEDWEB-96](https://paqsystems.atlassian.net/browse/PIAPEDWEB-96) |
| **GEN** | GEN-04, GEN-22 |
| **Superficie** | **mobile** (`isNativeApp()`); web sin cambio funcional |
| **Prioridad** | Must |
| **Estado** | **F cerrado oleada O1** (21/12/2026) — Pendiente revisión / Parte I |
| **F1** | [F1-VERIFICACION-CC-PQ-42-01](F1-VERIFICACION-CC-PQ-42-01-mobile-login-last-tenant.md) |
| **F** | [F-CC-PQ-42-01-cierre-formal](F-CC-PQ-42-01-cierre-formal.md) |
| **CC** | [CC #42](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-42--capacitor-ux-tenant-login-menú-artículos-carga-mobile) |
| **Plan D1** | [D1-PLAN-CC-PQ-42-01.md](../updates/101-PedidosWeb/D1-PLAN-CC-PQ-42-01.md) — **cerrado** 21/12/2026 |

Adoptar **GEN-04** (layout auth) + persistencia **GEN-22** host (`@capacitor/preferences`). **Prohibido** nuevo layout login, clave Preferences tercera o cambio de contrato `POST /auth/login`.

### Cierre D (21/12/2026)

| Ítem | Estado |
|------|--------|
| T1–T2 | `mobileRuntime.ts`: `MOBILE_LOGIN_DEFAULT_TENANT`, `getLastTenantForLogin` → `demo`, `setEphemeralTenantForApi`, `commitTenantAfterSuccessfulLogin`; `setActiveTenant` solo memoria |
| T3 | `LoginPage.tsx`: precarga sin guard truthy; ephemeral pre-login; commit post-`persistAuthSession` (antes de `navigate` firstLogin) |
| T4 | `MobileConfigPopup.tsx`: health con ephemeral |
| T5–T6 | Vitest `mobileRuntime.test.ts`; E2E `cc42-01-mobile-login-last-tenant.spec.ts` + `VITE_E2E_FORCE_NATIVE` |
| Archivos | `mobileRuntime.test.ts`, `helpers/mobileLoginTenantE2e.ts`, `isNativeApp` hook E2E |

### Cierre E (21/12/2026)

| Prueba | Comando |
|--------|---------|
| Vitest | `cd frontend && npm test -- mobileRuntime` |
| E2E mock | `VITE_E2E_FORCE_NATIVE=true npm run test:e2e:cc42-01` |
| E2E Forge | Mismo + `PLAYWRIGHT_LIVE_BACKEND=1` `PLAYWRIGHT_MOBILE_TENANT=quento` `PLAYWRIGHT_LOGIN_CODIGO=VPQ` `PLAYWRIGHT_LOGIN_PASSWORD=***` y URLs Forge en `VITE_*_API_BASE_URL` |

---

## 1) HU refinada (resumen)

| Ítem | Detalle |
|------|---------|
| Narrativa | Usuario mobile ve último tenant exitoso (o `demo` sin historial) en `loginTenant` |
| CA huella | CA-01…CA-07 ↔ RN HU-101-074 |
| Superficie | Cambios bajo `isNativeApp()` en runtime/login/config |

---

## 2) Criterios de aceptación (verificación TR)

| HU CA | Cómo verificar (D / F1) |
|-------|-------------------------|
| CA-01 | Preferences tenant vacías → abrir login → valor visible `demo` en `loginTenant` |
| CA-02 | Login OK con `T` → logout o kill app → login muestra `T` |
| CA-03 | `lastTenant=demo`, login fallido con `otroslug` → reinicio → sigue `demo` |
| CA-04 | Post-login: inspeccionar request autenticada (dev tools / test) header `X-Paq-Cliente: T` |
| CA-05 | `npm test -- mobileRuntime` (o ruta acordada) verde — 3 casos mínimos §8 |
| CA-06 | Con `lastTenant=demo`, health en config con tenant `desarrollo` → `lastTenant` sigue `demo` |
| CA-07 | Login OK + `firstLogin` → antes de change-password, Preferences `lastTenant` = tenant usado |

**Plataforma smoke Must:** Android emulador o físico. **Should:** repetir CA-01/02 en iOS.

---

## 3) Reglas de negocio (implementación)

| ID | Implementación |
|----|----------------|
| RN-01 | Nueva función p. ej. `commitTenantAfterSuccessfulLogin(tenant)` — escribe `pedidosweb.mobile.lastTenant` y `pedidosweb.mobile.tenant` solo tras `persistAuthSession` |
| RN-02 | `clearActiveTenant` mantiene comportamiento: `remove` activo; `cachedTenant` = `lastTenant` del snapshot |
| RN-03 | Health/config: `setEphemeralTenantForApi(tenant)` (solo `cachedTenant` en memoria) **sin** `Preferences.set` de `lastTenant`; reemplazar `setActiveTenant` en `MobileConfigPopup.handleTestConnection` |
| RN-04 | `getLastTenantForLogin()`: si native y sin `last` ni `active` en Preferences → devolver **`demo`** (`MOBILE_LOGIN_DEFAULT_TENANT`) |
| RN-05 | Sin cambio UX — precarga editable |
| RN-06 | `normalizeTenant` en commit, getLast y submit |
| RN-07 | No persistir `last` en fallo; precarga post-logout desde Preferences |

### Semántica API runtime (contrato interno host)

```text
commitTenantAfterSuccessfulLogin(tenant)
  → normalizeTenant
  → write pedidosweb.mobile.tenant + pedidosweb.mobile.lastTenant
  → cachedTenant = normalized

setEphemeralTenantForApi(tenant)   // login attempt + health
  → cachedTenant = normalizeTenant(tenant)
  → NO escribe lastTenant en Preferences

getLastTenantForLogin()
  → native: lastTenant ?? activeTenant ?? MOBILE_LOGIN_DEFAULT_TENANT
  → web: sin cambio (defaultWebTenant)
```

### Flujo login (`LoginPage.handleSubmit`)

```text
1. Validar tenant (native)
2. setEphemeralTenantForApi(tenant)   // header del POST login
3. loginRequest(...)
4. Si éxito: persistAuthSession → commitTenantAfterSuccessfulLogin(tenant usado)
5. Si error: NO commit; lastTenant en Preferences intacto
```

**Prohibido:** persistir Preferences (`last` o `activo`) antes del paso 4.

**C1 — `setActiveTenant`:** en native, **dejar de escribir Preferences**; reimplementar como wrapper de `setEphemeralTenantForApi` o sustituir imports en callers native. Única escritura Preferences: `commitTenantAfterSuccessfulLogin`. Web: `setActiveTenant` sigue solo actualizando `cachedTenant` en memoria (sin Preferences).

### Constante

- `MOBILE_LOGIN_DEFAULT_TENANT = 'demo'` en `mobileRuntime.ts` (export para tests).

---

## 4) Impacto en datos

**N/A** backend. Solo Preferences dispositivo:

| Clave | Semántica |
|-------|-----------|
| `pedidosweb.mobile.lastTenant` | Último login **exitoso**; precarga login |
| `pedidosweb.mobile.tenant` | Tenant **activo** de sesión; borrado en logout |

Sin migración de datos: comportamiento forward-only.

---

## 5) Contratos de API

Sin cambios. Smoke:

| Método | Path | Uso |
|--------|------|-----|
| POST | `/api/v1/auth/login` | Con `X-Paq-Cliente` del tenant del formulario |
| GET | `/api/v1/health` | Config — tenant efímero en header |

---

## 6) Cambios por capa

### 6.1 Frontend — archivos

| Archivo | Cambio |
|---------|--------|
| `frontend/src/shared/mobile/mobileRuntime.ts` | Default `demo`; `commitTenantAfterSuccessfulLogin`; `setEphemeralTenantForApi`; refactor `setActiveTenant` (deprecar persistencia dual en un solo método o documentar solo commit) |
| `frontend/src/shared/mobile/mobileRuntime.test.ts` | **Nuevo** — CA-05 |
| `frontend/src/features/auth/LoginPage.tsx` | Precarga; submit sin persistir last pre-login; commit post-éxito |
| `frontend/src/features/mobile/MobileConfigPopup.tsx` | Health → tenant efímero |
| `frontend/src/features/auth/authStorage.ts` | Sin cambio salvo llamar commit desde LoginPage (no desde clear) |

**No tocar:** `main.tsx` bootstrap order (salvo regresión CC41). **No tocar:** web `pedidosWebClienteBootstrap` salvo verificar que no afecta native.

### 6.2 i18n / testid

Sin claves nuevas. Mantener `data-testid="loginTenant"`.

---

## 7) Plan de tareas (D)

| # | Tarea | DoD |
|---|--------|-----|
| T1 | Constante + `getLastTenantForLogin` con default `demo` | Test CA-01 |
| T2 | `commitTenantAfterSuccessfulLogin` + `setEphemeralTenantForApi` | Tests + typing export |
| T3 | `LoginPage` submit / precarga | Tests o RTL ligero opcional; manual CA-02/03/07 |
| T4 | `MobileConfigPopup` health | Test o mock CA-06 |
| T5 | Regresión headers post-login (CC41) | CA-04 smoke |
| T6 | `npm run build` web | Sin regresión login web |

**Rollback:** borrar datos app → vuelve a `demo` (CA-01).

---

## 8) Pruebas (E)

| Tipo | Alcance |
|------|---------|
| Vitest **`mobileRuntime.test.ts`** | (1) getLast sin prefs → `demo`; (2) commit tras éxito simulado escribe ambas claves; (3) ephemeral no escribe `lastTenant` |
| Vitest opcional | LoginPage con mock `getLastTenantForLogin` |
| Manual **Must** | CA-01…04, CA-07 Android |
| Manual **Should** | CA-06 en engranaje |
| Web | `npm run build` + smoke login web mínimo |

No bootstrap destructivo BD. No E2E Playwright obligatorio (Capacitor).

---

## 9) Trazabilidad HU ↔ TR

| HU CA | TR sección |
|-------|------------|
| CA-01 | §3 RN-04, §6.1 T1 |
| CA-02 | §3 flujo login, T3 |
| CA-03 | §3 flujo login paso 5 |
| CA-04 | §5, T5 |
| CA-05 | §8 Vitest |
| CA-06 | §3 RN-03, T4 |
| CA-07 | §3 RN-01, commit antes de navigate change-password |

---

## 10) Checklist Parte C

- [x] TR ⊆ HU ⊆ SPEC
- [x] APIs sin cambio backend
- [x] Plan D T1…T6
- [x] Tests §8 definidos
- [x] **C1** revisión ambigüedad — 21/12/2026

---

## 11) Informe C1 (21/12/2026)

### Resultado general

| Campo | Valor |
|-------|--------|
| **Método** | Skill `tr-ambiguity-review` |
| **Veredicto** | **Apto con observaciones** |
| **Puede pasar a D1/D** | **Sí** |
| **Bloqueantes** | Ninguno |

### Checklist C1 (ejes)

| Eje | Estado | Notas |
|-----|--------|-------|
| Alcance TR ⊆ HU ⊆ SPEC | OK | Solo mobile tenant persistencia |
| AC testeables | OK | CA-01…07 ↔ §2, §8 |
| API / envelope | OK | Headers existentes; sin BE |
| Seguridad / tenant | OK | `resolveTenantForApiHeaders` usa `cachedTenant` efímero en intento |
| Datos | OK | Solo Preferences; helpers test borran claves |
| UI / flujo | Obs. | Precarga debe aplicar `demo` sin guard `if (truthy)` — §3 C1 |
| Tests §8 | OK | 3 casos Vitest mínimos |
| Coherencia TR | Obs. | `setActiveTenant` hoy persiste ambas claves — D alinea §3 C1 |

### Ambigüedades críticas

| ID | Tema | Resolución C1 |
|----|------|---------------|
| — | Ninguna | — |

### Ambigüedades menores (D / F1)

| ID | Tema | Resolución C1 |
|----|------|---------------|
| AMB-M-TR-42-01 | Dual API `setActiveTenant` vs commit/ephemeral | **Cerrado:** §3 — native sin persist en `setActiveTenant`; solo `commitTenantAfterSuccessfulLogin` |
| AMB-M-TR-42-02 | `LoginPage` `if (lastTenant)` omite `demo` | **Cerrado:** precarga siempre `setTenant(await getLastTenantForLogin())` en native |
| AMB-M-TR-42-03 | `bootstrapMobileRuntime` lee `activeTenant ?? lastTenant` | **Cerrado:** tras logout sin activo, bootstrap usa `last`; durante intento fallido sin reload, ephemeral en memoria — OK |
| AMB-M-TR-42-04 | `pedidosWebClienteBootstrap` llama `setActiveTenant` | **Cerrado:** rama web; no escribe Preferences |
| AMB-M-TR-42-05 | CA-07 orden vs `navigate(change-password)` | **Cerrado:** `commitTenantAfterSuccessfulLogin` **await** antes de `navigate` firstLogin |

### Contradicciones TR ↔ código actual

- `LoginPage` y `MobileConfigPopup` aún usan `setActiveTenant` con persistencia dual — **D** debe aplicar §3 (comportamiento esperado del slice, no bloqueo C1).

### Supuestos

- `buildTenantHeaders` / `resolveTenantForApiHeaders` leen `cachedTenant` actualizado por ephemeral.
- Vitest mockea `@capacitor/preferences` o módulo `mobilePreferences`.

### Preguntas humanas

Ninguna bloqueante para D1.

### Veredicto C1

**Apto con observaciones** — autoriza **D1** y **D**.

### Cierre F (21/12/2026)

| Ítem | Estado |
|------|--------|
| F1 agente + smoke PQ | **Apto F** — ver [F1](F1-VERIFICACION-CC-PQ-42-01-mobile-login-last-tenant.md) |
| F formal | [F-CC-PQ-42-01-cierre-formal](F-CC-PQ-42-01-cierre-formal.md) |
| Oleada O1 | **Cerrada** — OK PQ chat; **O2** menú desbloqueado para D |