# SPEC-101-17-update — CC PQ #42-01 — Login mobile: último tenant

| Campo | Valor |
|-------|--------|
| **Origen CC** | [CC #42](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-42--capacitor-ux-tenant-login-menú-artículos-carga-mobile) · ítem **CC42-01** |
| **SPEC base** | [SPEC-101-17-mobile-capacitor-pedidosweb.md](SPEC-101-17-mobile-capacitor-pedidosweb.md) |
| **SPEC transversal** | [SPEC-001-11-mobile-capacitor.md](../001-Generaliddes/SPEC-001-11-mobile-capacitor.md) · [SPEC-001-04](../001-Generaliddes/SPEC-001-04-auth.md) (auth) |
| **Patrón** | [`04-patron-login-tenant-mobile-mono.md`](../../_base/01-mobile/04-patron-login-tenant-mobile-mono.md) §6 |
| **GEN** | **GEN-04** (auth / login), **GEN-22** (Preferences vía `@capacitor/preferences`) |
| **Estado** | **F cerrado oleada O1** (21/12/2026) — Parte I / Finalizado pendiente |
| **F1** | [F1-VERIFICACION-CC-PQ-42-01](../../04-tareas/101-PedidosWeb/F1-VERIFICACION-CC-PQ-42-01-mobile-login-last-tenant.md) |
| **F** | [F-CC-PQ-42-01-cierre-formal](../../04-tareas/101-PedidosWeb/F-CC-PQ-42-01-cierre-formal.md) |
| **TR** | [TR-SPEC-101-17-cc42-mobile-login-last-tenant.md](../../04-tareas/101-PedidosWeb/TR-SPEC-101-17-cc42-mobile-login-last-tenant.md) · [PIAPEDWEB-98](https://paqsystems.atlassian.net/browse/PIAPEDWEB-98) |
| **HU** | [HU-101-074-mobile-login-last-tenant-cc42.md](../../03-historias-usuario/101-PedidosWeb/HU-101-074-mobile-login-last-tenant-cc42.md) |
| **Revisión A1** | **Apto con observaciones** |
| **Jira** | [PIAPEDWEB-96](https://paqsystems.atlassian.net/browse/PIAPEDWEB-96) |

## Enunciado canónico (host)

```text
Login Capacitor PedidosWeb (CC42-01): adoptar GEN-04 + persistencia GEN-22 para precargar en
loginTenant el último tenant con login exitoso; primera instalación sin historial → demo.
No reimplementar pantalla auth fuera del layout SDK. SoT: CC #42-01 + SPEC-101-17 + patrón tenant MONO.
```

## Objetivo

Corregir la precarga del campo **empresa / tenant** en login native para que el usuario vea el **último tenant con login exitoso** al reabrir la app o volver al login, sin regresión del flujo tenant-first ya cerrado en SPEC-101-17.

## Problema (síntoma CC42-01)

En Capacitor, el campo `loginTenant` **no** muestra de forma fiable el último tenant con sesión exitosa (queda vacío, o no coincide con la última sesión válida). La primera instalación debe mostrar **`demo`** como valor inicial.

## Análisis de causa (SoT técnico — Parte A)

### Estado actual en código (diciembre 2026)

| Capa | Artefacto | Comportamiento |
|------|-----------|----------------|
| UI | `LoginPage` — `useEffect` + `getLastTenantForLogin()` | Precarga tenant solo si el string devuelto es **truthy**; estado inicial `''` |
| Runtime | `getLastTenantForLogin()` | `lastTenant ?? activeTenant ?? ''` en native — **sin default `demo`** |
| Persistencia | `mobilePreferenceKeys`: `pedidosweb.mobile.tenant` (activo), `pedidosweb.mobile.lastTenant` | `@capacitor/preferences` |
| Escritura | `setActiveTenant()` | Post-normalize; escribe **activo** y **last** |
| Submit login | `handleSubmit` llama `setActiveTenant` **antes** de `loginRequest` | Persiste tenant aunque el login **falle** |
| Post-login | No hay segunda escritura de `lastTenant` tras éxito | «Último exitoso» ≠ «último intentado» |
| Logout | `clearAuthSession` → `clearActiveTenant` | Quita activo; deja `lastTenant` en Preferences — **OK** para precarga |
| Bootstrap | `main.tsx` `await bootstrapMobileRuntime()` antes de `render` | Orden correcto vs race en login |
| Web | `VITE_TENANT_DEFAULT_CLIENT` (`desarrollo`) | **No** aplica a default visual native en CC |

### Hipótesis de fallo (prioridad)

| ID | Hipótesis | Evidencia |
|----|-----------|-----------|
| H-01 | Sin historial → cadena vacía → campo en blanco (no `demo`) | `getLastTenantForLogin` devuelve `''`; `if (lastTenant)` no setea |
| H-02 | `lastTenant` se actualiza en intentos fallidos | `setActiveTenant` antes de envelope éxito |
| H-03 | Usuario espera `demo` pero smoke interno usa `desarrollo` | CC PQ fija `demo` para instalación limpia productiva |
| H-04 | Escrituras paralelas (`MobileConfigPopup` / tenant en config) | Puede alinear `activeTenant` sin login exitoso — acotar en TR |

### Fuera de causa probable (no ampliar sin evidencia F1)

- Migración API URL GEN-22 (CC #41) — ortogonal.
- Backend no persiste tenant en token — esperado; tenant es estado dispositivo + header.

## Decisiones humanas (21/12/2026)

| Tema | Decisión |
|------|----------|
| Default sin historial | **`demo`** en campo `loginTenant` (native). No usar `desarrollo` como default visual en APK productivo. |
| Semántica `lastTenant` | Se actualiza **solo** tras **login exitoso** (`error === 0` y token persistido). |
| Intento fallido | **No** sobrescribir `lastTenant`; se permite actualizar `activeTenant` solo para el header del intento en curso (TR define si activo se escribe pre-login o solo post-éxito). |
| Claves Preferences | Mantener `pedidosweb.mobile.lastTenant` y `pedidosweb.mobile.tenant`; documentar en TR; no introducir clave tercera. |
| Normalización | Siempre `normalizeTenant` al leer/escribir y al precargar UI. |
| Web SPA | Sin cambios (GEN-19 `?cliente=`). |
| Backend | Sin cambio de contrato `POST /auth/login`. |
| Framework | No épica GEN salvo gap documentado; host implementa en `mobileRuntime` + `LoginPage`. |
| CC #42-02 / #42-03 | Fuera de este SPEC-update. |

## Alcance

| Incluye | Excluye |
|---------|---------|
| `isNativeApp()` — precarga, default, persistencia post-login exitoso | Menú, Artículos freeze, URL API |
| Vitest sobre `getLastTenantForLogin` / flujo login native (Parte E) | Cambiar orden tenant/usuario en UI |
| `data-testid="loginTenant"` estable | MULTI selector empresas |
| i18n existente (`login.tenant`, placeholder) | Nuevo layout auth |

## Criterios de aceptación

| ID | Criterio |
|----|----------|
| **CA-42-01-01** | Preferences vacías (instalación limpia): al montar login native, `loginTenant` muestra **`demo`**. |
| **CA-42-01-02** | Tras login exitoso con tenant `T`, logout o kill app: siguiente login muestra **`T`** (normalizado). |
| **CA-42-01-03** | Tras login **fallido** con tenant `X` distinto del `lastTenant` previo `P`, campo en siguiente visita sigue mostrando **`P`** (no `X`). |
| **CA-42-01-04** | Tras éxito con `T`, `X-Paq-Cliente` en requests autenticadas coincide con `T` (sin regresión CC41). |
| **CA-42-01-05** | Vitest (o test de integración ligero) cubre default `demo`, persistencia exitosa y no persistencia en fallo. |

## Riesgos y mitigaciones

| Riesgo | Mitigación |
|--------|------------|
| Usuario de lab usa siempre `desarrollo` | Puede editar campo; default `demo` solo sin historial |
| Preferences borradas manualmente | Mismo que CA-42-01-01 → `demo` |
| Confusión activo vs last | TR documenta semántica; logout limpia solo activo |
| Regresión headers pre-login | Mantener set de activo para intento si TR lo exige; last solo en éxito |

## Dependencias

| Artefacto | Relación |
|-----------|----------|
| SPEC-101-17 | Login tenant-first cerrado |
| CC #41 | Bootstrap/migrate API — no bloqueante |
| `normalizeTenant` / `isValidTenantSlug` | Validación existente |

## Trazabilidad SDD

| Paso | Artefacto | Estado |
|------|-----------|--------|
| CC | CC #42 — CC42-01 | Pendiente |
| A0 | Este SPEC + PIAPEDWEB-96 | **Cerrado** 21/12/2026 |
| **A** | Este SPEC-update | **Cerrado** 21/12/2026 |
| A1 | Revisión ambigüedad | **Cerrado** 21/12/2026 — apto con observaciones |
| B | HU-101-074 · PIAPEDWEB-97 | **Cerrado** 21/12/2026 |
| B1 | Enriquecimiento HU | **Cerrado** 21/12/2026 — lista para TR |
| C | TR-SPEC-101-17-cc42 · PIAPEDWEB-98 | **Especificado** 21/12/2026 |
| C1 | TR §11 | **Cerrado** 21/12/2026 — apto con observaciones |
| D1 | [D1-PLAN-CC-PQ-42-01.md](../../04-tareas/updates/101-PedidosWeb/D1-PLAN-CC-PQ-42-01.md) | **Cerrado** 21/12/2026 |
| D / E | TR § cierre | **Cerrado** 21/12/2026 |
| F1 / F | [F1](../../04-tareas/101-PedidosWeb/F1-VERIFICACION-CC-PQ-42-01-mobile-login-last-tenant.md) · [F](../../04-tareas/101-PedidosWeb/F-CC-PQ-42-01-cierre-formal.md) | **Cerrado** 21/12/2026 — **oleada O1 OK PQ** |

## Historial

| Fecha | Evento |
|-------|--------|
| 21/12/2026 | **A0** — Epic PIAPEDWEB-96 en Backlog |
| 21/12/2026 | **Parte A** — análisis causa, decisiones, CA-42-01-01…05, alcance |
| 21/12/2026 | **Parte A1** — revisión ambigüedad; apto con observaciones → Parte B |
| 21/12/2026 | **Parte B** — HU-101-074; Story PIAPEDWEB-97 |
| 21/12/2026 | **Parte B1** — HU enriquecida; lista para TR |
| 21/12/2026 | **Parte C** — TR publicada; Task PIAPEDWEB-98 |
| 21/12/2026 | **Parte C1** — TR apta; Epic → Especificado |
| 21/12/2026 | **Parte D1** — plan implementación cerrado |
| 21/12/2026 | **Parte F1/F** — oleada **O1 cerrada**; desbloqueo O2 implementación |

---

## Revisión A1 — cierre (21/12/2026)

### Resultado general

| Campo | Valor |
|-------|--------|
| **Veredicto** | **Apto con observaciones** |
| **Puede pasar a Parte B (HU)** | **Sí** |
| **Puede pasar a Parte D sin B/C** | **No** |
| **Bloqueantes documentales** | Ninguno |
| **Método** | Skill `spec-ambiguity-review` |

### Checklist A1 (10 ejes)

| # | Eje | Estado | Notas |
|---|-----|--------|-------|
| 1 | Alcance | OK | Solo native login/persistencia tenant; CC42-02/03 excluidos |
| 2 | Actores | OK | Usuario mobile MONO; sin perfiles nuevos |
| 3 | Flujo | OK | Bootstrap → login precarga → submit → éxito persiste last → logout precarga |
| 4 | Reglas | OK | Default `demo`; last solo éxito — verificable vía CA-42-01-03 |
| 5 | Datos | OK | Dos claves Preferences; sin BD |
| 6 | UI | Obs. | Campo editable tras precarga; no exige bloqueo |
| 7 | APIs | OK | Sin contrato nuevo; header `X-Paq-Cliente` en intento |
| 8 | Especiales | OK | firstLogin + change-password cuenta como login exitoso para last |
| 9 | CA | OK | CA-42-01-01…05 testeables (Vitest + smoke dispositivo) |
| 10 | Trazabilidad | OK | CC #42, PIAPEDWEB-96, HU/TR por crear en B/C |

### Ambigüedades críticas

| ID | Tema | Resolución A1 |
|----|------|---------------|
| — | Ninguna | — |

### Ambigüedades menores (cerradas en SPEC / remiten a TR)

| ID | Tema | Resolución A1 |
|----|------|---------------|
| AMB-M-42-01 | ¿Cuándo escribir `pedidosweb.mobile.tenant` (activo)? | **Cerrado:** persistir **activo** y **last** juntos **solo** tras login exitoso. Para `POST /auth/login` y health con tenant distinto al guardado, usar tenant **en memoria** / argumento de request **sin** escribir `lastTenant` (TR: separar `commitTenantAfterSuccessfulLogin` vs uso efímero). |
| AMB-M-42-02 | `MobileConfigPopup` — probar conexión llama `setActiveTenant` | **Cerrado:** test de health **no** debe actualizar `lastTenant`; si requiere header tenant, vía efímera (misma regla AMB-M-42-01). |
| AMB-M-42-03 | Constante `demo` hardcode vs env | **Cerrado:** literal **`demo`** en código native para default sin historial; **no** reutilizar `VITE_TENANT_DEFAULT_CLIENT` (`desarrollo`) para precarga visual APK. Opcional TR: constante única exportada `MOBILE_LOGIN_DEFAULT_TENANT = 'demo'`. |
| AMB-M-42-04 | CA-42-01-03 «siguiente visita» tras fallo en misma pantalla | **Cerrado:** el usuario puede seguir editando el campo tras error; al **reabrir** login (cold start / logout), debe verse `lastTenant` exitoso `P`, no el intento fallido `X`. |

### Supuestos detectados

- Logout siempre pasa por `clearAuthSession` (ya llama `clearActiveTenant`).
- «Instalación limpia» = sin valores en las dos claves tenant en Preferences (TR puede usar helper de test que borra claves).
- Tenant smoke Forge productivo incluye slug `demo` operativo.

### Preguntas para decisión humana

- Ninguna pendiente para B.

### Veredicto

- **Puede pasar a HU:** **Sí**

## Ledger Jira (SPEC)

| Columna | Entrada | Salida |
|---------|---------|--------|
| Backlog | 2026-12-21 14:50 ART | 2026-12-21 15:00 ART |
| SPEC | 2026-12-21 15:00 ART | 2026-12-21 15:10 ART |
| HU / TR | 2026-12-21 15:10 ART | |