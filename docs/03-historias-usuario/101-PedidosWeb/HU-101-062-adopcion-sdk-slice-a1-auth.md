# HU-101-062 — Adopción SDK oleada A · slice A1 auth (GEN-04)

Jira: [PIAPEDWEB-62](https://paqsystems.atlassian.net/browse/PIAPEDWEB-62)

| Campo | Valor |
|-------|--------|
| **ID** | HU-101-062-adopcion-sdk-slice-a1-auth |
| **SPEC origen** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **Épica** | [PIAPEDWEB-60](https://paqsystems.atlassian.net/browse/PIAPEDWEB-60) · Oleada A slice **A1** |
| **GEN** | 04 (layouts GEN-01 en pantallas auth) |
| **Superficie** | **web** + **mobile** (login auth; exclusiones mobile de épica no aplican a login tenant-first) |
| **Prioridad** | **Must** |
| **Estado** | **Pendiente** |
| **B1** | Enriquecida (2026-11-27) |
| **Dependencias** | [HU-101-061](HU-101-061-adopcion-sdk-slice-a0-plataforma.md) (envelope/tenancy) |
| **TR** | [TR-SPEC-101-27-slice-a1-auth](../../04-tareas/101-PedidosWeb/TR-SPEC-101-27-slice-a1-auth.md) |
| **Paridad dominio** | Login comercial host (MUST §7) — ver CA-07…CA-09; detalle operativo en TR sin redefinir SPEC |

## Trazabilidad SPEC

| Criterio / entregable SPEC-101-27 | Cobertura HU |
|-----------------------------------|--------------|
| Slice A1 GEN-04 | Metadatos |
| `AuthLoginLayout` web + chrome mobile (tenant primero) | CA-01, CA-02 |
| `AuthCardLayout` forgot / reset / change-password | CA-03, CA-04, CA-05 |
| `apiRequest` gradual vs cliente local | CA-06, CA-11 |
| Delta: `CommercialProfileResolver`, `functionalProfile`, `loginTenant`, APIs forgot/reset | RN-01, CA-07…CA-09 |
| Piloto v1.4.0: login/forgot/reset SDK; pendiente change + envelope | CA-05, CA-12 |
| **Done A1:** paridad cliente/vendedor; 403 sin perfil; forgot/reset/change OK; E2E auth verde | CA-07, CA-08, CA-09, CA-10, CA-03…CA-05 |
| MUST §3 envelope `error: 0` éxito | CA-06 |
| MUST §7 login comercial host | RN-01, CA-08, CA-09 |
| MUST §9 mobile: sin pivot/excel/admin/`openInNewTab` en procesos — login con tenant | CA-02 |
| MUST §1 no reimplementar login SDK | RN-05, CA-10 |
| Update histórico `SPEC-001-02` post oleada A | Preguntas abiertas |

## Narrativa

Como **usuario del portal PedidosWeb**,  
quiero **iniciar sesión y gestionar mi contraseña con la UI auth del SDK (DevExtreme)**,  
para **tener la misma experiencia que otros productos PaqSuite sin perder las reglas comerciales del portal**.

Como **usuario mobile (Capacitor)**,  
quiero **ingresar tenant, usuario y contraseña en ese orden con controles SDK**,  
para **conectarme al backend correcto sin configurar la URL en cada intento**.

## Contexto funcional

Slice **A1** monta **GEN-04**: layouts y cliente HTTP del SDK en flujos auth, conservando el **gate comercial** y APIs de dominio en el host. No sustituye shell ni menú (A2). Debe cumplir **Done A1** del SPEC con E2E existentes en verde. Convive con piloto parcial en rama de trabajo hasta cerrar change-password y cableado `apiRequest`.

## Alcance incluido

- Login con **`AuthLoginLayout`** (web y native).
- Forgot, reset y **change-password** con **`AuthCardLayout`** (completar change pendiente del piloto).
- Branding/logo cliente vía wrapper host documentado en TR (sin fork de layout SDK).
- **`CommercialProfileResolver`** + `pq_pedidosweb_login` + sesión `functionalProfile` sin mover al SDK.
- Flujos forgot/reset (y change) con APIs host actuales; envelope GEN-20 tras A0/remap.
- **`loginTenant`** + `data-testid` estables en auth (p. ej. `loginUsername`, `login-submit`, `loginTenant`).
- Migración gradual de llamadas auth a **`apiRequest`** según lista TR.

## Fuera de alcance (SPEC § fuera + slice)

- Shell post-login (`ShellLayout`, `MenuSidebar`, dashboard) → HU-101-063.
- GEN-05 selector empresas / GEN-23 grupos (MONO).
- Procesos con exclusiones mobile (pivot, excel-import, admin seguridad).
- Reescribir SPEC-001-02 cerrado (solo **update** al cierre oleada A).
- Idle session en pantalla login (arranque en shell — TR refiere GEN-04 runtime).

## Reglas de negocio

1. **RN-01 (MUST §7):** Post-login, vínculo comercial resuelve en host (`CommercialProfileResolver` + `pq_pedidosweb_login`); sin perfil válido → rechazo con envelope remapeado (no catálogo 3001 SDK).
2. **RN-02:** Respuestas API auth siguen GEN-20: éxito con **`error: 0`** (MUST §3).
3. **RN-03:** Montar UI auth del SDK; **no** reimplementar formulario login propio (enunciado canónico SPEC).
4. **RN-04 (MUST §9):** En native, tenant **antes** que usuario/contraseña; sin sustituir política mobile de procesos excluidos.
5. **RN-05:** Sin copiar carpetas GEN del Framework (MUST §1).

## Criterios de aceptación

- [ ] **CA-01 (web):** Login usa `AuthLoginLayout`; E2E smoke login web verde.
- [ ] **CA-02 (mobile):** Login native muestra tenant primero; `data-testid="loginTenant"` operativo.
- [ ] **CA-03 (web):** Forgot password con `AuthCardLayout`; flujo API sin regresión envelope.
- [ ] **CA-04 (web):** Reset con token válido e inválido; mensajes vía i18n/envelope.
- [ ] **CA-05 (web):** Change-password con `AuthCardLayout`; errores de guardado visibles en el mismo contexto que el formulario (sin cerrar modal antes del resultado).
- [ ] **CA-06 (común):** Llamadas auth del alcance TR usan `apiRequest` y parsean `error: 0` en éxito.
- [ ] **CA-07 (web):** Login **cliente** seed → acceso post-auth según flujo vigente (Done A1 paridad cliente).
- [ ] **CA-08 (web):** Login **vendedor** seed → acceso post-auth (Done A1 paridad vendedor).
- [ ] **CA-09 (web):** Sin perfil comercial o perfil ambiguo → permanece en login; mensaje coherente con código remapeado (no éxito silencioso).
- [ ] **CA-10 (común):** No queda segunda implementación completa de pantallas auth locales; solo wrappers finos en TR.
- [ ] **CA-11 (común):** Criterio de corte `apiRequest` vs cliente local documentado en TR por endpoint (resolución A1 SPEC).
- [ ] **CA-12 (común):** Pendientes del piloto v1.4.0 (change-password, envelope en auth) cerrados según Done A1.

## Escenarios Gherkin

```gherkin
Feature: Auth SDK slice A1 (HU-101-062)

  Scenario: Login exitoso cliente
    Given un usuario con perfil cliente unico en pq_pedidosweb_login
    When inicia sesion con AuthLoginLayout y credenciales validas
    Then el envelope de exito tiene error 0
    And puede continuar al shell o dashboard segun routing vigente

  Scenario: Login exitoso vendedor
    Given un usuario con perfil vendedor unico
    When inicia sesion desde AuthLoginLayout
    Then el envelope de exito tiene error 0
    And la sesion expone functionalProfile de vendedor

  Scenario: Sin perfil comercial
    Given un usuario autenticado en users sin fila comercial valida
    When completa login en AuthLoginLayout
    Then permanece en contexto de login
    And recibe error de dominio con codigo remapeado distinto de 3001 SDK

  Scenario: Forgot password
    Given un email registrado en el flujo forgot del host
    When envia solicitud desde AuthCardLayout
    Then la UI muestra confirmacion i18n
    And la API responde con envelope GEN-20

  Scenario: Mobile tenant primero
    Given la app Capacitor en pantalla de login
    When el usuario completa tenant usuario y contraseña
    Then el campo tenant tiene data-testid loginTenant
    And las llamadas API usan el tenant ingresado
```

## Supuestos

- Slice A0 entregó remap envelope y tenancy necesarios para auth.
- `data-testid` públicos existentes se preservan o se documentan equivalentes en TR.

## Preguntas abiertas

- ¿SPEC-update `SPEC-001-02` se publica al cerrar A1 o al cerrar oleada A (CA-27-01)?
- ¿Lista exacta de endpoints auth que migran a `apiRequest` en el primer merge A1?

## Riesgos de ambigüedad

- **apiRequest gradual:** login podría mezclar parseo de envelope antiguo y SDK en el mismo flujo si TR no acota archivos.
- **Change-password:** si queda fuera del merge, Done A1 no se cumple aunque login/forgot estén en SDK.