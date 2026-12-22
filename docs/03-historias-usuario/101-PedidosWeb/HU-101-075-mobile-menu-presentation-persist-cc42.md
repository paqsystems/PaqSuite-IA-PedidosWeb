# HU-101-075 — Menú mobile: persistir modo y expansión (CC #42-02)

Jira: [PIAPEDWEB-101](https://paqsystems.atlassian.net/browse/PIAPEDWEB-101)

| Campo | Valor |
|-------|--------|
| **ID** | HU-101-075-mobile-menu-presentation-persist-cc42 |
| **SPEC origen** | [SPEC-101-17-update-cc-pq-42-02](../../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-42-02-2026-12-21-mobile-menu-presentation-persist.md) |
| **SPEC base** | [SPEC-101-17-mobile-capacitor-pedidosweb](../../05-open-spec/101-PedidosWeb/SPEC-101-17-mobile-capacitor-pedidosweb.md) |
| **Épica Jira** | [PIAPEDWEB-99](https://paqsystems.atlassian.net/browse/PIAPEDWEB-99) |
| **GEN** | GEN-07, GEN-22 |
| **Superficie** | **mobile** (Capacitor); regresión **web** acotada (CA-06) |
| **Prioridad** | Should (CC UX; no bloquea carga pedidos) |
| **Estado** | **Especificado** — TR + C1 + D1 (21/12/2026); **D** desbloqueado (O1 cerrada) |
| **TR relacionada** | [TR-SPEC-101-17-cc42-mobile-menu-presentation-persist](../../04-tareas/101-PedidosWeb/TR-SPEC-101-17-cc42-mobile-menu-presentation-persist.md) |
| **CC** | [CC #42](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-42--capacitor-ux-tenant-login-menú-artículos-carga-mobile) — CC42-02 |

## Trazabilidad SPEC → HU

| SPEC (CA / decisión) | Esta HU |
|----------------------|---------|
| CA-42-02-01 modo ramas ↔ operativas | CA-01 |
| CA-42-02-02 expansión árbol | CA-02 |
| CA-42-02-03 drawer sin riel | CA-03 |
| CA-42-02-04 scope `userId` | CA-04 |
| CA-42-02-05 regresión web | CA-05 |
| CA-42-02-06 Vitest Preferences | CA-06 |
| AMB-M-42-02-01 drawer cold start cerrado | RN-03, CA-03 |
| AMB-M-42-02-04 treeExpanded en operativo | RN-05 |
| AMB-M-42-02-05 CC #28 + migración | RN-06 |
| AMB-M-42-02-06 sidebarVisible native | RN-02 |
| Preferences GEN-22 | RN-01 |
| Hipótesis H-01…H-05 | Alcance TR |
| Riesgo hydrate async (SPEC) | Riesgos B1; TR § loading |
| `useMenuPresentation` / `ShellLayout` | Alcance; entregables TR |
| `data-testid` toolbar | CA-01…02 (verificación) |
| `shellMenuToggle` / `shellLayout` | CA-03 drawer native |
| Entregables Vitest (SPEC alcance) | CA-06 |

## Narrativa

Como **usuario autenticado en la app mobile PedidosWeb (Capacitor)**,  
quiero **que el menú ☰ recuerde si lo dejé en vista operativa o con ramas completas y si el árbol estaba expandido o contraído**,  
para **no reconfigurarlo cada vez que abro la app**.

## Contexto funcional

En web, `menuPresentationStorage` persiste presentación del menú por `userId` en `localStorage`. En native, el mismo código escribe pero la restauración **no es fiable** tras cerrar la app (CC PQ #42-02). La corrección adopta **GEN-22** en dispositivo para `menuDisplayMode` y `menuTreeExpanded`, sin reimplementar **GEN-07** `MenuSidebar`.

## Alcance incluido

- **Storage native:** adapter Preferences por `userId` (claves host en TR); migración única desde `localStorage` si había valores.
- **Hook:** `useMenuPresentation` — hydrate async en native sin perder escrituras del usuario.
- **Presentación:** `menuPresentationStorage.ts` (o módulo hermano) — lectura/escritura ramificada web vs native.
- **Shell:** comportamiento drawer ☰ existente; cold start con menú cerrado y modo/expansión aplicados al abrir.
- **Toolbar menú:** toggles modo y expansión (`MenuToolbarControls` / wrapper `ShellLayout`) — sin cambio de ubicación UX.
- **Tests:** Vitest round-trip native mockeado + `menuPresentationStorage.test.ts` web sin regresión.
- **i18n:** claves `shell.menu.*` existentes; sin textos nuevos salvo mensaje de carga opcional en TR.
- **Verificación manual/E2E:** toggles `data-testid="menuToggleDisplayMode"` y `menuToggleExpandAll`; hamburger `shellMenuToggle` (SDK) / `menuToggleSidebar` (toolbar drawer).

## Fuera de alcance

- CC42-01 tenant login, CC42-03 freeze Artículos.
- Persistir drawer abierto entre sesiones.
- `openInNewTab`, avatar, preferencias servidor `PATCH users/me/preferences`.
- Cambios en `pq_menus`, permisos o API menú.
- Fork del SDK `MenuSidebar`.

## Reglas de negocio

| ID | Regla |
|----|-------|
| **RN-01** | En **native**, `menuDisplayMode` y `menuTreeExpanded` se persisten en **@capacitor/preferences** scoped por `userId`. |
| **RN-02** | En **native**, `sidebarVisible` **no** gobierna el drawer ni se usa como riel desktop; TR omite su persistencia o la ignora al leer. |
| **RN-03** | **Cold start:** app muestra proceso sin drawer abierto; al pulsar ☰, menú con modo y expansión **restaurados**. |
| **RN-04** | Sin historial para un `userId` en native: default `menuDisplayMode = operationalOnly`, `menuTreeExpanded = true` (igual `defaultMenuPresentationState`). |
| **RN-05** | En `operationalOnly`, `menuTreeExpanded` se **guarda** aunque la vista sea plana; al pasar a `allBranches` se aplica. |
| **RN-06** | Migración **localStorage → Preferences** en native es **best-effort** una vez; CC #28 no vuelve a pisar valores ya importados. |
| **RN-07** | Cambio de `userId` carga el blob de ese usuario; no mezclar con otro login. |
| **RN-08** | Cambio de **tenant** con el mismo `userId` **no** resetea presentación de menú. |
| **RN-09** | **Web:** comportamiento y `localStorage` actuales se mantienen (CA-05). |

## Criterios de aceptación

Etiqueta **mobile** salvo CA-05 (**web**).

- [ ] **CA-01 (mobile):** Con sesión `userId` U, activo **ramas completas** (`menuToggleDisplayMode` / `aria-pressed` coherente con modo operativo) → kill app → re-login U → al abrir menú (☰), vista **ramas completas** (árbol con agrupadores visibles según menú MVP mobile).
- [ ] **CA-02 (mobile):** En modo **ramas completas**, uso `menuToggleExpandAll` hasta **contraer** (`aria-pressed="false"` en expand) → kill app → re-login U → al abrir menú, árbol **contraído** (sin expansión de nodos que dependían del flag).
- [ ] **CA-03 (mobile):** Tras cold start, `data-testid="shellLayout"` **sin** clase persistente de riel abierto que tape contenido; contenido de proceso visible; drawer solo al pulsar ☰.
- [ ] **CA-04 (mobile):** Usuario A dejó **ramas completas**; logout y login usuario B (`userId` distinto) → al abrir menú, B ve **default** (`operationalOnly` + expand true) o preferencias previas de B, **no** las de A.
- [ ] **CA-05 (web):** `npm test -- menuPresentationStorage` (o suite equivalente) verde; sidebar desktop y toggles web sin cambio funcional observable.
- [ ] **CA-06 (automático):** Vitest native path: mock `@capacitor/preferences` — round-trip `menuDisplayMode` + `menuTreeExpanded` por `userId`; usuario 7 ≠ usuario 8.

## Escenarios Gherkin

```gherkin
Feature: Persistencia presentación menú mobile (CC 42-02)

  Scenario: Modo operativo se recuerda tras reinicio
    Given usuario mobile U autenticado
    And el menú está en solo opciones operativas
    When cierro la app por completo
    And vuelvo a iniciar sesión como U
    And abro el menú lateral
    Then veo la lista en modo solo opciones operativas

  Scenario: Modo ramas y árbol contraído
    Given usuario mobile U con menú en ramas completas
    And el árbol está contraído
    When reinicio la app
    And abro el menú lateral
    Then el menú está en ramas completas
    And el árbol permanece contraído

  Scenario: Otro usuario no hereda preferencias
    Given usuario A dejó menú en ramas completas
    When cierro sesión e ingreso como usuario B
    And abro el menú lateral
    Then las preferencias visibles corresponden a B y no a A

  Scenario: Cold start no reabre drawer
    Given usuario mobile autenticado
    And el menú lateral estaba abierto antes de cerrar la app
    When inicio la app tras un kill completo
    Then el drawer no está abierto sin acción del usuario
    And el área de proceso es usable

  Scenario: Migración desde localStorage legacy
    Given en native existían valores en localStorage para userId U
    When abro la app tras actualizar a la versión con Preferences
    Then los valores migrados definen modo y expansión al abrir el menú
    And no se repite la migración en el segundo arranque

  Scenario: Mismo usuario distinto tenant conserva menú
    Given usuario U dejó menú en ramas completas
    When cierro sesión e ingreso como U con otro tenant válido
    And abro el menú lateral
    Then sigo viendo ramas completas
```

## Entregables esperados (TR)

| Área | Entregable |
|------|------------|
| Storage | Adapter native Preferences + migración localStorage |
| Hook | `useMenuPresentation` hydrate async native |
| Shell | Sin regresión drawer / `pedidosWebShellMenuFix.css` |
| Tests | Vitest extendido; E2E native opcional Parte E |
| Docs | TR § OpenAPI N/A |

## Supuestos explícitos

- Toolbar del menú (`MenuToolbarControls`) permanece visible en el drawer native al abrir ☰.
- `sessionContext.user.id` es numérico y estable para la misma cuenta en re-login.
- Implementación de código **después** del OK PQ en oleada O1 (CC42-01).
- El menú mobile sigue filtrado por `filterMenuTreeForMobileV3`; persistencia no altera ítems visibles.
- En modo operativo, el segundo botón de toolbar puede cambiar a `allBranches` (wrapper `ShellLayout`); eso **debe** persistirse como `menuDisplayMode = allBranches`.
- `closeNativeShellMenuDrawerIfOpen` tras navegar no debe borrar Preferences de modo/expansión.

## Preguntas abiertas

- Ninguna bloqueante para TR (A1 + B1 cerradas).

## Riesgos de ambigüedad

- **Hydrate async:** primer paint del menú podría mostrar default un frame antes de Preferences; TR debe definir estrategia sin flash engañoso (observación A1).
- **Formato físico Preferences** (3 claves vs JSON): TR elige; HU exige round-trip semántico de dos campos + migración.
- **CC #28:** evitar que la migración operativa vuelva a ejecutarse sobre datos ya importados.
- **Tests sin dispositivo:** Vitest con mock Preferences; smoke APK sigue siendo evidencia CA-01/02 en F1 O2.
- **Regresión CC #41 / drawer CSS:** no tocar `pedidosWebShellMenuFix.css` salvo bug visual documentado.

## Adopción SDK (no reimplementar)

- **GEN-07:** `MenuSidebar` + toolbar labels vía `menuSidebarLabelsFromT`; cambios solo en persistencia host y cableado shell.
- **GEN-22:** `@capacitor/preferences` en native; web permanece en `localStorage` del host.
- Clase drawer SDK: `pqShellMenuOpen` — no persistir entre sesiones (RN-03).

## Cierre B1 (21/12/2026)

| Campo | Valor |
|-------|--------|
| **Método** | Skill `enrich-user-story` |
| **Evidencia** | SPEC-101-17-update CC42-02 (A + A1); HU RN/CA-01…06; 6 escenarios Gherkin |
| **Veredicto** | **Lista para TR: Sí** |

## Veredicto B1

**Lista para TR:** **Sí**