# HU-101-074 — Login mobile: último tenant (CC #42-01)

Jira: [PIAPEDWEB-97](https://paqsystems.atlassian.net/browse/PIAPEDWEB-97)

| Campo | Valor |
|-------|--------|
| **ID** | HU-101-074-mobile-login-last-tenant-cc42 |
| **SPEC origen** | [SPEC-101-17-update-cc-pq-42-01](../../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-42-01-2026-12-21-mobile-login-last-tenant.md) |
| **SPEC base** | [SPEC-101-17-mobile-capacitor-pedidosweb](../../05-open-spec/101-PedidosWeb/SPEC-101-17-mobile-capacitor-pedidosweb.md) |
| **Épica Jira** | [PIAPEDWEB-96](https://paqsystems.atlassian.net/browse/PIAPEDWEB-96) |
| **GEN** | GEN-04, GEN-22 |
| **Superficie** | **mobile** (Capacitor) |
| **Prioridad** | Must |
| **Estado** | **F cerrado oleada O1** (21/12/2026) — Finalizado vía Parte I si aplica |
| **F1** | [F1-VERIFICACION-CC-PQ-42-01](../../04-tareas/101-PedidosWeb/F1-VERIFICACION-CC-PQ-42-01-mobile-login-last-tenant.md) |
| **F** | [F-CC-PQ-42-01-cierre-formal](../../04-tareas/101-PedidosWeb/F-CC-PQ-42-01-cierre-formal.md) |
| **TR relacionada** | [TR-SPEC-101-17-cc42-mobile-login-last-tenant](../../04-tareas/101-PedidosWeb/TR-SPEC-101-17-cc42-mobile-login-last-tenant.md) · [PIAPEDWEB-98](https://paqsystems.atlassian.net/browse/PIAPEDWEB-98) |
| **CC** | [CC #42](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-42--capacitor-ux-tenant-login-menú-artículos-carga-mobile) — CC42-01 |

## Trazabilidad SPEC → HU

| SPEC (CA / decisión) | Esta HU |
|----------------------|---------|
| CA-42-01-01 default `demo` | CA-01 |
| CA-42-01-02 last tras éxito + reinicio | CA-02 |
| CA-42-01-03 no persistir last en fallo | CA-03 |
| CA-42-01-04 header `X-Paq-Cliente` | CA-04 |
| CA-42-01-05 tests automatizados | CA-05 |
| AMB-M-42-01 activo/last solo éxito | RN-01, RN-02, RN-06 |
| AMB-M-42-02 config health sin last | RN-03, CA-06 |
| AMB-M-42-03 literal `demo` | RN-04, CA-01 |
| AMB-M-42-04 fallo en pantalla vs re-apertura | CA-03, Gherkin esc. 3 |
| Hipótesis H-01…H-04 | Alcance; entregables TR |
| `data-testid="loginTenant"` | CA-01…03 |
| Bootstrap `main.tsx` antes de render | Supuesto; sin race TR |

## Narrativa

Como **usuario de la app mobile PedidosWeb (Capacitor)**,  
quiero **ver en el login el último tenant con el que ingresé correctamente** (y `demo` la primera vez),  
para **no reescribir la empresa en cada apertura y evitar errores de tenant**.

## Contexto funcional

SPEC-101-17 ya cerró login tenant-first. CC42-01 corrige la **persistencia y precarga** en dispositivo: hoy el campo puede quedar vacío o reflejar intentos fallidos. La solución es acotada a native, sin cambiar contrato de API ni layout auth GEN-04.

## Alcance incluido

- **UI:** `LoginPage` — precarga async en native; estado inicial coherente con default `demo` cuando no hay historial (no depender de string vacío truthy).
- **Runtime:** `mobileRuntime.ts` — `getLastTenantForLogin`, persistencia tras éxito, separación tenant efímero vs commit a Preferences; `clearActiveTenant` sin tocar `lastTenant`.
- **Config:** `MobileConfigPopup` — health check con tenant sin actualizar `lastTenant` (AMB-M-42-02).
- **Claves:** `pedidosweb.mobile.tenant`, `pedidosweb.mobile.lastTenant` (`mobilePreferences.ts`) — sin clave adicional.
- **Constante:** default visual native **`demo`** (export única recomendada en TR, p. ej. `MOBILE_LOGIN_DEFAULT_TENANT`).
- **Tests:** Vitest en `mobileRuntime` / login native (mocks Preferences); sin E2E Playwright obligatorio (superficie Capacitor).
- **i18n / testid:** labels existentes `login.tenant*`; `data-testid="loginTenant"` estable.

## Fuera de alcance

- Menú (CC42-02), solapa Artículos (CC42-03), URL API / licencia DX (CC #41).
- Web SPA y puente `?cliente=` (GEN-19).
- Cambio de orden visual tenant → usuario → contraseña.
- Backend `POST /auth/login`.

## Reglas de negocio

| ID | Regla |
|----|--------|
| **RN-01** | `pedidosweb.mobile.lastTenant` se actualiza **única y exclusivamente** tras login exitoso (`error === 0`, token persistido), incluido flujo `firstLogin` → change-password. |
| **RN-02** | `pedidosweb.mobile.tenant` (activo) se persiste junto con `lastTenant` en el mismo momento de éxito; en logout se limpia solo el activo, conservando `lastTenant`. |
| **RN-03** | Probar conexión en `MobileConfigPopup` y el intento de login **no** deben escribir `lastTenant` si el login no fue exitoso. |
| **RN-04** | Sin historial en Preferences, el valor mostrado en `loginTenant` es **`demo`** (no `desarrollo` del `.env` web). |
| **RN-05** | El usuario puede editar el tenant precargado antes de enviar login. |
| **RN-06** | Toda lectura desde Preferences y toda escritura tras éxito pasa por `normalizeTenant` (minúsculas, trim). |
| **RN-07** | Sesión expirada / logout: precarga en siguiente login usa `lastTenant`, no el tenant del intento fallido previo en la misma sesión de pantalla. |

## Criterios de aceptación

Etiqueta **mobile**.

- [ ] **CA-01 (mobile):** App nativa instalada sin claves tenant en Preferences: al abrir login, `data-testid="loginTenant"` muestra **`demo`**.
- [ ] **CA-02 (mobile):** Login exitoso con tenant `ankasdelsur` (ej.), cierre de sesión o kill de app: al volver al login se muestra **`ankasdelsur`** (minúsculas normalizadas).
- [ ] **CA-03 (mobile):** `lastTenant` guardado `demo`; intento fallido con tenant `otroslug` válido: tras logout o reinicio, login muestra **`demo`** (no `otroslug`).
- [ ] **CA-04 (mobile):** Tras login exitoso con `T`, una request autenticada incluye header `X-Paq-Cliente: T`.
- [ ] **CA-05 (mobile):** Vitest cubre: default `demo` sin Preferences; commit de `last`+activo tras éxito simulado; **no** cambio de `last` tras fallo simulado.
- [ ] **CA-06 (mobile):** Tras «Probar conexión» en configuración con un tenant distinto al `lastTenant` guardado, `lastTenant` en Preferences **no** cambia (lectura directa o mock).
- [ ] **CA-07 (mobile):** Login exitoso con `firstLogin` (redirect change-password): `lastTenant` queda persistido con el tenant del login antes del redirect.

## Escenarios Gherkin

```gherkin
Feature: Precarga tenant login mobile (CC 42-01)

  Scenario: Primera instalación muestra demo
    Given app native sin Preferences de tenant
    When abro la pantalla de login
    Then el campo empresa muestra "demo"

  Scenario: Último tenant exitoso tras reinicio
    Given lastTenant guardado es "quento"
    When abro la pantalla de login
    Then el campo empresa muestra "quento"
    When inicio sesión correctamente con tenant "quento"
    And cierro la app por completo
    And vuelvo a abrir la pantalla de login
    Then el campo empresa muestra "quento"

  Scenario: Fallo de login no actualiza lastTenant
    Given lastTenant guardado es "demo"
    When intento login con tenant "otroslug" y credenciales inválidas
    And cierro sesión o reinicio la app
    Then el campo empresa muestra "demo"

  Scenario: Probar conexión no pisa lastTenant
    Given lastTenant guardado es "demo"
    And en configuración API ingreso tenant "desarrollo" solo para probar health
    When ejecuto Probar conexión con éxito
    Then Preferences lastTenant sigue siendo "demo"

  Scenario: firstLogin persiste tenant
    Given login exitoso con tenant "quento" y firstLogin verdadero
    When soy redirigido a cambio de contraseña
    Then lastTenant en Preferences es "quento"
```

## Supuestos explícitos

- Logout usa `clearAuthSession` → `clearActiveTenant` (conserva last).
- Slugs de prueba existen en el entorno Forge/smoke usado (`demo`, `quento`, etc.).
- `bootstrapMobileRuntime()` completa antes del primer render de `LoginPage` (orden actual en `main.tsx`).
- Token y sesión siguen en `localStorage` del host; tenant en Capacitor Preferences (no mezclar con `paqCliente` web).

## Preguntas abiertas

- Ninguna bloqueante para TR (A1 + B1).

## Riesgos de ambigüedad

- Refactor de `setActiveTenant` debe no romper CC #41 (headers API en shell post-login).
- Tests sin Capacitor real: mocks de `Preferences` deben reflejar API async del plugin.
- Usuario borra datos de app: comportamiento = CA-01 (vuelve a `demo`).

## Adopción SDK (no reimplementar)

- Layout `AuthLoginLayout` GEN-04; formulario host en `LoginPage`.
- Preferences `@capacitor/preferences` (GEN-22 host); sin clave tercera fuera de `mobilePreferenceKeys`.

## Cierre B1 (21/12/2026)

| Campo | Valor |
|-------|--------|
| **Método** | Skill `enrich-user-story` |
| **Evidencia** | SPEC-101-17-update CC42-01 (A + A1); HU RN/CA-01…07; 5 escenarios Gherkin |
| **Veredicto** | **Lista para TR: Sí** |

## Veredicto B1

**Lista para TR:** **Sí**