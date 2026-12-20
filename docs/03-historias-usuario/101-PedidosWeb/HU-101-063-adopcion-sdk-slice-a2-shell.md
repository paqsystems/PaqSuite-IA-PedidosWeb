# HU-101-063 — Adopción SDK oleada A · slice A2 shell (GEN-01/02/07/08/19)

Jira: [PIAPEDWEB-63](https://paqsystems.atlassian.net/browse/PIAPEDWEB-63)

| Campo | Valor |
|-------|--------|
| **ID** | HU-101-063-adopcion-sdk-slice-a2-shell |
| **SPEC origen** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **Épica** | [PIAPEDWEB-60](https://paqsystems.atlassian.net/browse/PIAPEDWEB-60) · Oleada A slice **A2** |
| **GEN** | 01, 02, 07, 08, 19 |
| **Superficie** | **web** (shell completo) + **mobile** (shell sin `openInNewTab`; exclusiones épica) |
| **Prioridad** | **Must** |
| **Estado** | **Pendiente** |
| **B1** | Enriquecida (2026-11-27) |
| **Dependencias** | [HU-101-062](HU-101-062-adopcion-sdk-slice-a1-auth.md) |
| **TR** | [TR-SPEC-101-27-slice-a2-shell](../../04-tareas/101-PedidosWeb/TR-SPEC-101-27-slice-a2-shell.md) |

## Trazabilidad SPEC

| Criterio / entregable SPEC-101-27 | Cobertura HU |
|-----------------------------------|--------------|
| `ShellLayout`, `MenuSidebar`, `UserAvatarMenu`, `LanguageSelector` | CA-01, CA-02, CA-04, CA-06 |
| Sustituye `ShellLayout.tsx`, `MenuSidebarTree`, `AvatarMenu`, selector local | CA-10 |
| `applyEmpresaAppearance` tema MONO | CA-08 |
| SP `MenuQueryRepository`; preferencias locale | CA-03, CA-04 |
| Hueco `openInNewTab` / LLM → documentar en TR | CA-11, Preguntas abiertas |
| MUST §11 `registerGridI18nResources` + `syncDevExtremeLocale` | CA-06, CA-07 |
| MUST §12 `MenuSidebar` + `t` + `locale` + `labelKey` en `pq_menus` | CA-02, CA-03 |
| MUST §9 mobile sin `openInNewTab` | CA-12, RN-02 |
| MUST §13 integración doc al cierre | CA-13 |
| **Done A2:** navegación MVP; idioma/tema; testids en TR | CA-01, CA-09, CA-14 |
| CA-épica **CA-27-01** smoke login+shell+tenant piloto | CA-15 |
| Update `SPEC-001-01`, `SPEC-101-09` | Preguntas abiertas |

## Narrativa

Como **usuario autenticado de PedidosWeb**,  
quiero **usar menú lateral, idioma y apariencia del shell SDK**,  
para **ver procesos con títulos traducidos y tema empresa consistente (A1)**.

Como **programador del host**,  
quiero **retirar el shell fork y cablear GEN-01/02/07/08/19**,  
para **cerrar oleada A sin convivencia prolongada de dos shells**.

## Contexto funcional

Slice **A2** reemplaza el **chrome** post-login: layout, menú, avatar, i18n de grilla registrada y apariencia empresa única MONO. Las consultas siguen con grillas host hasta oleada B. Debe cumplir **Done A2** y contribuir a **CA-27-01** (smoke `DEMO`/`DESARROLLO` con shell SDK).

## Alcance incluido

- **`ShellLayout`** SDK envolviendo rutas autenticadas MVP.
- **`MenuSidebar`** con `t`, `locale`, `labels` traducidos, `onItemsLoaded`; **`openInNewTab` solo web**.
- **`UserAvatarMenu`** SDK (idioma/tema; preferencias usuario).
- **`LanguageSelector`** + **`syncDevExtremeLocale`** en cada cambio de locale.
- Bootstrap: **`registerGridI18nResources(i18n)`** tras init (sin forks `grid.summary.*` / `menu.*` GEN en JSON host — MUST §11).
- **`applyEmpresaAppearance`** / tokens `--pq-shell-*` y preparación `--pq-process-*` (GEN-19).
- Menú desde SP **`MenuQueryRepository`**; **`labelKey`** en nodos visibles `pq_menus`.
- Títulos de proceso vía menú localizado (`resolveMenuCaption` o equivalente SDK) donde aplique.
- Documentar parche preferencias (`openInNewTab`/LLM) si el SDK no cubre el contrato PedidosWeb.

## Fuera de alcance (SPEC § fuera + slice)

- `ProcessDataGrid` / migración consultas (oleada **B4**).
- Pivot, excel-import, admin seguridad (alcance sin cambio; mobile excluye).
- ABM parámetros GEN-10 (solo consulta en PedidosWeb).
- Apagar Forge legacy; rollout SPEC-101-26.
- Mobile oleada **D6** (re-cable completo); este slice solo shell coherente con MUST §9 en web/native.

## Reglas de negocio

1. **RN-01 (MUST §12):** Menú traducido con `labelKey` + `t`; no depender solo del `text` ES de API.
2. **RN-02 (MUST §9):** En **native**, navegación in-app; **sin** `openInNewTab` ni procesos excluidos en menú.
3. **RN-03 (GEN-19):** No introducir CSS host que fuerce fondo de grilla/pivot fuera del contrato SDK.
4. **RN-04:** Idle session en shell según contrato GEN-04 (arranque post-login, no en login).
5. **RN-05 (MUST §1):** No copiar implementación GEN; usar exports SDK.

## Criterios de aceptación

- [ ] **CA-01 (web):** Tras login, rutas MVP autenticadas renderizan dentro de `ShellLayout` SDK sin rutas rotas.
- [ ] **CA-02 (web):** Cambio de idioma (p. ej. FR/EN) actualiza captions del **árbol de menú**, no solo widgets DX sueltos.
- [ ] **CA-03 (común):** Ítems de menú visibles en seed piloto tienen `labelKey` y claves en catálogo producto (**5 locales** — MUST §11/§12).
- [ ] **CA-04 (web):** Cambio de idioma en avatar persiste preferencias (`PATCH` acordado) y dispara `syncDevExtremeLocale`.
- [ ] **CA-05 (web):** Cambio de tema empresa MONO vía flujo SDK/apariencia; preview sin reload que aborte edición según contrato GEN.
- [ ] **CA-06 (común):** Cada `changeLanguage` / flujo equivalente invoca `syncDevExtremeLocale`.
- [ ] **CA-07 (común):** Tras init i18n del host, existe llamada a `registerGridI18nResources`.
- [ ] **CA-08 (web):** Tema canónico `paqsuite.*` aplicado en documento; coherente con empresa única MONO.
- [ ] **CA-09 (web):** Smoke: ≥3 procesos MVP desde menú abren con título coherente al locale activo.
- [ ] **CA-10 (común):** Forks shell locales eliminados o reducidos a wrapper documentado en TR.
- [ ] **CA-11 (web):** Comportamiento `openInNewTab` y preferencias LLM documentado (aceptar parche host o gap SDK).
- [ ] **CA-12 (mobile):** Menú/drawer native sin opciones excluidas ni `openInNewTab`.
- [ ] **CA-13 (común):** `integracion-framework-sdk.md` actualizado al cierre A2.
- [ ] **CA-14 (común):** `data-testid` canónicos del shell documentados en TR (Done A2).
- [ ] **CA-15 (común):** Smoke integrado login (A1) + shell + tenants `DESARROLLO` y `DEMO` (contribución CA-27-01).

## Escenarios Gherkin

```gherkin
Feature: Shell SDK slice A2 (HU-101-063)

  Scenario: Menu localizado en frances
    Given un usuario con locale fr en preferencias
    When accede al shell post-login con MenuSidebar SDK
    Then los nodos con labelKey muestran texto en frances
    And syncDevExtremeLocale fr esta activo en controles DX del shell

  Scenario: Navegacion a proceso MVP
    Given permisos para un proceso del menu PedidosWeb
    When abre el proceso desde MenuSidebar
    Then la cabecera muestra titulo coherente con el menu localizado
    And la ruta coincide con pq_menus

  Scenario: Web abrir en nueva pestaña
    Given un usuario en shell web con openInNewTab habilitado en preferencias
    When abre un proceso desde el menu segun politica web
    Then el comportamiento coincide con el documentado en TR
    And no aplica en native

  Scenario: Mobile sin nueva pestaña
    Given la app Capacitor autenticada
    When navega desde el menu mobile
    Then todos los procesos abren in-app
    And no aparece toggle openInNewTab en avatar

  Scenario: Registro i18n grilla GEN
    Given el bootstrap i18n del host
    When finaliza i18n.init
    Then registerGridI18nResources fue invocado
```

## Supuestos

- Login slice A1 ya entrega sesión y headers tenant válidos.
- Seed `pq_menus` puede requerir ajuste de `labelKey` acotado a ítems MVP del smoke.

## Preguntas abiertas

- ¿Dónde se documenta el parche `UserPreferencesRepository` / `openInNewTab` si el pin del SDK no incluye el contrato Partes?
- ¿SPEC-updates `SPEC-001-01` y `SPEC-101-09` al cierre A2 o al cierre oleada A?

## Riesgos de ambigüedad

- **Dual shell:** convivencia prolongada de `ShellLayout` local y SDK viola criterio de oleada A del plan (referido en SPEC modo de cambio).
- **i18n fork:** reintroducir `menu.*` o `grid.summary.*` en JSON host rompe MUST §11 y CA-02.