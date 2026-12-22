# SPEC-101-17-update — CC PQ #42-02 — Menú mobile: persistir modo, expansión y drawer

| Campo | Valor |
|-------|--------|
| **Origen CC** | [CC #42](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-42--capacitor-ux-tenant-login-menú-artículos-carga-mobile) · ítem **CC42-02** |
| **SPEC base** | [SPEC-101-17-mobile-capacitor-pedidosweb.md](SPEC-101-17-mobile-capacitor-pedidosweb.md) |
| **SPEC transversal** | [SPEC-001-11-mobile-capacitor.md](../001-Generaliddes/SPEC-001-11-mobile-capacitor.md) · [SPEC-001-07](../001-Generaliddes/SPEC-001-07-menu-opciones.md) |
| **GEN** | **GEN-07** (`MenuSidebar`, toolbar presentación), **GEN-22** (`@capacitor/preferences`) |
| **Estado** | **D cerrada** (21/12/2026) — **E / F1** pendiente |
| **TR** | [TR-SPEC-101-17-cc42-mobile-menu-presentation-persist](../../04-tareas/101-PedidosWeb/TR-SPEC-101-17-cc42-mobile-menu-presentation-persist.md) · [PIAPEDWEB-102](https://paqsystems.atlassian.net/browse/PIAPEDWEB-102) |
| **HU** | [HU-101-075](../../03-historias-usuario/101-PedidosWeb/HU-101-075-mobile-menu-presentation-persist-cc42.md) · [PIAPEDWEB-101](https://paqsystems.atlassian.net/browse/PIAPEDWEB-101) |
| **Revisión A1** | **Apto con observaciones** |
| **Dependencia oleada** | CC42-01 (O1) **F1 pendiente OK PQ** — documentación O2 no bloquea A/B; **implementación** O2 tras cierre acordado O1 |
| **Jira** | [PIAPEDWEB-99](https://paqsystems.atlassian.net/browse/PIAPEDWEB-99) |

## Enunciado canónico (host)

```text
Menú Capacitor PedidosWeb (CC42-02): adoptar GEN-07 + persistencia GEN-22 para restaurar en native
menuDisplayMode (allBranches | operationalOnly) y menuTreeExpanded por userId; drawer hamburger sin
riel desktop; cambios en toolbar del menú deben persistir tras cierre de app y re-login mismo usuario.
No reimplementar MenuSidebar. SoT: CC #42-02 + host menuPresentation + regla mobile 80.
```

## Objetivo

Corregir la **restauración** en Capacitor de las preferencias de presentación del menú lateral (modo ramas vs operativas, expansión del árbol) que hoy el usuario pierde al cerrar la app o volver a entrar, manteniendo el patrón drawer ☰ sin regresión CC #28 / layout native.

## Problema (síntoma CC42-02)

En native, tras configurar el menú (modo **todas las ramas** / **solo operativas**, expandir o contraer), al **reiniciar la app** o reabrir el menú la UI **no refleja** la última configuración guardada. El drawer no debe mostrar riel de escritorio ni dejar contenido tapado.

## Análisis de causa (SoT técnico — Parte A)

### Estado actual en código (diciembre 2026)

| Capa | Artefacto | Comportamiento |
|------|-----------|----------------|
| Hook | `useMenuPresentation(userId)` | Lee/escribe `MenuPresentationState` vía `read/writeMenuPresentationState` |
| Storage | `menuPresentationStorage.ts` | **`localStorage`** claves `pedidosweb.{userId}.menu.{suffix}` |
| Lectura native | `readMenuPresentationState` | Fuerza **`sidebarVisible: false`** siempre en `isNativeApp()` (ignora valor guardado en `sidebarVisible`) |
| Escritura | `writeMenuPresentationState` | Escribe los tres campos en localStorage (incl. `sidebarVisible`) aunque luego se descarte en native |
| Shell native | `ShellLayout.handleToggleSidebarVisible` | Llama **`toggleNativeShellMenuDrawer()`** (click hamburger SDK) — **no** actualiza `menuPresentation` / **no** persiste apertura drawer |
| Shell web | Mismo handler sin native | Usa `toggleSidebarVisible` → persiste `sidebarVisible` |
| Drawer SDK | Clase `pqShellMenuOpen` en `.pqShell` | Estado **solo DOM**; no hay persistencia Preferences |
| Toolbar | `MenuToolbarControls` / `ShellHeader` | Toggle modo y expansión pasan por `useMenuPresentation` → **sí** persisten en localStorage |
| CC #28 | `CC28_OPERATIONAL_MIGRATION_KEY` | Primera visita por perfil fuerza `operationalOnly` una vez |
| Defaults | `defaultMenuPresentationState` | `operationalOnly`, `menuTreeExpanded: true` |

### Hipótesis de fallo (prioridad)

| ID | Hipótesis | Evidencia |
|----|-----------|-----------|
| H-01 | **`localStorage` en WebView Capacitor** no es fiable o se pierde entre sesiones / actualización WebView en dispositivos PQ | Síntoma CC: no restaura tras kill app; tenant O1 ya migró a **Preferences** (patrón GEN-22) |
| H-02 | En native, **`sidebarVisible` nunca gobierna el drawer**; hamburger no persiste ni lee estado | `handleToggleSidebarVisible` bypass; `read` anula `sidebarVisible` |
| H-03 | Usuario confunde **drawer abierto** con **modo/expansión**; modo/expansión fallan por H-01 aunque el código escriba localStorage | Persistencia escrita pero no leída tras cold start |
| H-04 | Cambio de **`userId`** (otro login) muestra defaults | Por diseño scope por usuario; no es bug si mismo usuario falla |
| H-05 | Botón expansión en modo operativo **cambia a `allBranches`** vía wrapper `ShellLayout` | Debe persistir `allBranches`; si no se ve tras reinicio → apunta a H-01 |

### Fuera de causa probable (no ampliar sin evidencia F1 O2)

- API `pq_menus` / permisos (árbol distinto por rol).
- Filtro `filterMenuTreeForMobileV3` (oculta procesos excluidos, no borra preferencias).
- CC42-01 tenant (ortogonal).

## Decisiones humanas (21/12/2026 — Parte A)

| Tema | Decisión |
|------|----------|
| Campos a persistir en **native** | **`menuDisplayMode`** y **`menuTreeExpanded`** obligatorios por `userId`. |
| Drawer al **cold start** | Menú **cerrado** al abrir la app (no reabrir drawer automáticamente). Al **abrir** el drawer, aplicar modo y expansión persistidos. |
| `sidebarVisible` en native | **No** mapear al riel desktop. No forzar `false` en lectura de forma que **pise** modo/expansión almacenados. TR define si se elimina escritura de `sidebarVisible` en native o se ignora por completo. |
| Backend persistencia native | **`@capacitor/preferences`** (GEN-22), claves host documentadas en TR (prefijo acordado p. ej. `pedidosweb.mobile.menu.{userId}.*` o JSON único por usuario). **Web** mantiene **localStorage** actual sin cambio de contrato. |
| Migración | TR: import único **localStorage → Preferences** en native si existían valores (best-effort). |
| Scope | Por **`userId`** numérico de sesión; otro usuario = otro blob de preferencias. |
| Mismo dispositivo, distinto tenant | Preferencias de menú **no** se resetean por cambio de tenant (solo por `userId`). |
| UI / SDK | **GEN-07** — no fork `MenuSidebar`; cambios en host storage + cableado `ShellLayout` / hook si hace falta async hydrate. |
| Implementación | **Bloqueada** hasta OK PQ oleada O1 (código); SPEC/HU/TR sí avanzan. |
| CC42-01 / CC42-03 | Fuera de este SPEC-update. |

## Alcance

| Incluye | Excluye |
|---------|---------|
| Native: persistir y restaurar `menuDisplayMode`, `menuTreeExpanded` | Cambiar catálogo `pq_menus` |
| Native: drawer coherente (sin riel tapando contenido — ya CSS/host) | Persistir «pestañas separadas» / `openInNewTab` |
| Vitest / E2E mínimo restauración (Parte E) | Reescribir árbol menú SDK |
| `data-testid` existentes toolbar menú | Backend preferencias usuario (`PATCH preferences`) |

## Criterios de aceptación

| ID | Criterio |
|----|----------|
| **CA-42-02-01** | Native: usuario cambia modo **ramas completas** ↔ **solo operativas**; tras **kill app** y re-login mismo `userId`, al abrir menú el modo coincide con el último guardado. |
| **CA-42-02-02** | Native: usuario contrae/expande árbol (en modo ramas); tras reinicio, al abrir menú el árbol respeta **expandido/contraído** guardado. |
| **CA-42-02-03** | Native: cold start muestra contenido de proceso **sin** riel lateral permanente; drawer solo overlay ☰. |
| **CA-42-02-04** | Cambio de usuario (`userId` distinto) no hereda modo/expansión del usuario anterior. |
| **CA-42-02-05** | Web: regresión cero — `localStorage` y sidebar desktop sin cambio funcional observable. |
| **CA-42-02-06** | Vitest (storage adapter o `menuPresentationStorage` extendido) cubre round-trip native Preferences **mockeado** y scope por `userId`. |

## Riesgos y mitigaciones

| Riesgo | Mitigación |
|--------|------------|
| Hydrate async Preferences retrasa primer paint del menú | Leer en bootstrap post-login o `useMenuPresentation` con estado loading sin flash incorrecto (TR) |
| Duplicación localStorage + Preferences | Migración única; native deja de usar localStorage para estos campos |
| Regresión CC #28 default operativo | Mantener default `operationalOnly` solo sin historial por usuario |
| Toggle hamburger sin persistir drawer | Aceptado: cold start cerrado; no CA de drawer abierto persistente |

## Dependencias

| Artefacto | Relación |
|-----------|----------|
| SPEC-101-17 / GEN-07 | MenuSidebar cableado host |
| CC42-01 | Mismo patrón Preferences; implementación después de OK O1 |
| `pedidosWebShellMenuFix.css` | Drawer native ya acotado |

## Trazabilidad SDD

| Paso | Artefacto | Estado |
|------|-----------|--------|
| CC | CC #42 — CC42-02 | Pendiente |
| A0 | Este SPEC + PIAPEDWEB-99 | **Cerrado** 21/12/2026 |
| **A** | Este SPEC-update | **Cerrado** 21/12/2026 |
| A1 | Revisión ambigüedad | **Cerrado** 21/12/2026 — apto con observaciones |
| B | HU-101-075 · PIAPEDWEB-101 | **Cerrado** 21/12/2026 |
| B1 | Enriquecimiento HU | **Cerrado** 21/12/2026 — lista para TR |
| C | TR | **Cerrado** 21/12/2026 |
| C1 | Revisión ambigüedad TR | **Cerrado** 21/12/2026 — apto con observaciones → D1 (post O1) |
| D1 | Plan implementación | **Cerrado** 21/12/2026 → [D1-PLAN-CC-PQ-42-02](../../04-tareas/updates/101-PedidosWeb/D1-PLAN-CC-PQ-42-02.md) |
| D | Código | **Cerrado** 21/12/2026 |
| E | Tests automatizados | Pendiente |

## Historial

| Fecha | Evento |
|-------|--------|
| 21/12/2026 | **A0** — Epic PIAPEDWEB-99 Backlog |
| 21/12/2026 | **Parte A** — análisis H-01…H-05, decisiones, CA-42-02-01…06, alcance |
| 21/12/2026 | **Parte A1** — revisión ambigüedad; apto con observaciones → B |
| 21/12/2026 | **Parte B** — HU-101-075; Story PIAPEDWEB-101 |
| 21/12/2026 | **Parte B1** — HU enriquecida; lista para TR |
| 21/12/2026 | **Parte C** — TR + C1; Epic **Especificado** (implementación post O1) |
| 21/12/2026 | **O1 OK PQ** — desbloqueo O2 |
| 21/12/2026 | **Parte D1** — plan CC42-02 |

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
| 1 | Alcance | OK | Native persistencia modo/expansión; web sin cambio; sin backend menú |
| 2 | Actores | OK | Usuario autenticado mobile MONO; scope `userId` |
| 3 | Flujo | OK | Toggle toolbar → persist → kill app → login → abrir drawer → estado restaurado |
| 4 | Reglas | OK | Cold start drawer cerrado; defaults sin historial por usuario |
| 5 | Datos | OK | Preferences native + localStorage web; sin tablas |
| 6 | UI | Obs. | Flash hydrate async — TR define loading sin parpadeo incorrecto |
| 7 | APIs | OK | Sin endpoints nuevos; no `PATCH users/me/preferences` |
| 8 | Especiales | OK | Cambio `userId`, migración localStorage, CC #28 una vez |
| 9 | CA | OK | CA-42-02-01…06 testeables (Vitest mock Preferences + smoke APK) |
| 10 | Trazabilidad | OK | CC #42, PIAPEDWEB-99; HU/TR en B/C |

### Ambigüedades críticas

| ID | Tema | Resolución A1 |
|----|------|---------------|
| — | Ninguna | — |

### Ambigüedades menores (cerradas en SPEC / remiten a TR)

| ID | Tema | Resolución A1 |
|----|------|---------------|
| AMB-M-42-02-01 | ¿Persistir drawer abierto entre sesiones? | **Cerrado:** **No.** Solo `menuDisplayMode` y `menuTreeExpanded`. Cold start con drawer **cerrado**; CA-42-02-03. |
| AMB-M-42-02-02 | ¿Una clave JSON vs tres claves Preferences? | **Cerrado:** modelo lógico = **tres campos** (`displayMode`, `treeExpanded`, `sidebarVisible` ignorado en native). TR elige físico (3 claves o 1 JSON) siempre que migre los tres valores. |
| AMB-M-42-02-03 | ¿Dónde el usuario cambia modo en native? | **Cerrado:** toolbar del menú en drawer (comportamiento actual `MenuToolbarControls`); sin ítem nuevo en avatar. |
| AMB-M-42-02-04 | `menuTreeExpanded` en modo `operationalOnly` | **Cerrado:** el flag **se persiste** aunque la vista operativa no muestre jerarquía; al pasar a `allBranches` (botón expandir o toggle modo) se aplica el valor guardado. |
| AMB-M-42-02-05 | Migración CC #28 `operationalOnly` forzado | **Cerrado:** en native, la migración CC #28 **no** debe volver a pisar Preferences tras la importación localStorage→Preferences; sin historial por `userId` → default `operationalOnly` + `menuTreeExpanded: true` (igual `defaultMenuPresentationState`). |
| AMB-M-42-02-06 | `sidebarVisible` en escritura native | **Cerrado:** TR **no escribe** `sidebarVisible` en Preferences en native (o lo ignora al leer); drawer ≠ riel web. |

### Supuestos detectados

- «Re-login mismo usuario» = mismo `userId` en sesión, con cualquier tenant (no reset por tenant).
- «Al abrir menú» en CA = usuario acciona ☰ y el árbol/modo visibles reflejan lo persistido.
- Kill app = force-stop o swipe; equivalente a cold start para CA.

### Preguntas para decisión humana

- Ninguna pendiente para **B**.

### Veredicto

- **Puede pasar a HU:** **Sí**

## Ledger Jira (SPEC)

| Columna | Entrada | Salida |
|---------|---------|--------|
| Backlog | 2026-12-21 15:50 ART | 2026-12-21 16:35 ART |
| SPEC | 2026-12-21 16:35 ART | 2026-12-21 16:55 ART |
| HU / TR | 2026-12-21 16:55 ART | |