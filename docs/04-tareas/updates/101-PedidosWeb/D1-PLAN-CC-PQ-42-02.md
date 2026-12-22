# Plan de implementación — TR-SPEC-101-17-cc42 (CC PQ #42-02)

| Campo | Valor |
|-------|--------|
| **TR** | [TR-SPEC-101-17-cc42-mobile-menu-presentation-persist.md](../../101-PedidosWeb/TR-SPEC-101-17-cc42-mobile-menu-presentation-persist.md) |
| **HU** | [HU-101-075-mobile-menu-presentation-persist-cc42.md](../../../03-historias-usuario/101-PedidosWeb/HU-101-075-mobile-menu-presentation-persist-cc42.md) |
| **SPEC** | [SPEC-101-17-update-cc-pq-42-02](../../../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-42-02-2026-12-21-mobile-menu-presentation-persist.md) |
| **Jira** | [PIAPEDWEB-102](https://paqsystems.atlassian.net/browse/PIAPEDWEB-102) · Epic [PIAPEDWEB-99](https://paqsystems.atlassian.net/browse/PIAPEDWEB-99) |
| **Tipo TR / superficie** | **mobile** (Capacitor); regresión **web** (`menuPresentationStorage` Vitest) |
| **Precondición** | Oleada **O1** OK PQ (21/12/2026) — implementación O2 desbloqueada |
| **Estado D1** | **Cerrado** 21/12/2026 |
| **Método** | Skill `ai-planning-mode` |

---

## Alcance entendido

En Capacitor, persistir por `userId` en **@capacitor/preferences** el **modo de menú** (`allBranches` \| `operationalOnly`) y **expansión del árbol** (`menuTreeExpanded`). Tras kill app y re-login del mismo usuario, al abrir ☰ el menú refleja el último estado. **No** persistir drawer abierto. **Web** sigue en `localStorage` + migración CC #28 solo web. **Sin** fork `MenuSidebar`, **sin** backend.

**Punto crítico C1:** hydrate **async** antes de pintar `MenuSidebar` en native; CC #28 **no** debe pisar Preferences tras migración localStorage→Preferences.

**Fuera de alcance O2 (no tocar en D salvo regresión):** tenant login (O1), freeze Artículos (O3), ajustes topbar avatar ya hechos en smoke O1 (`ShellLayout` / `pedidosWebShellMenuFix.css` — deuda visual transversal, no CA menú persistencia).

**Estado código (pre-D):** Todo menú pasa por `localStorage` sync (`menuPresentationStorage.ts` + `useMenuPresentation.ts`). Native ignora `sidebarVisible` en lectura pero **sí escribe** localStorage (H-01). SDK `MenuSidebar` recibe `presentation` del hook host.

---

## Fuentes leídas

- SPEC: CC42-02 (H-01…H-05, CA-42-02-01…06, decisiones Preferences)
- HU: HU-101-075 (RN-01…09, CA-01…06, Gherkin)
- TR: §3 claves JSON, hydrate, CC #28, §6–§8, **C1 §11**
- Código: `menuPresentationStorage.ts`, `useMenuPresentation.ts`, `ShellLayout.tsx` (wrapper expandir operativo→ramas), `pedidosWebShellMenuFix.css`, `mobilePreferences.ts` (patrón claves), `closeNativeShellMenuDrawer.ts`
- Tests: `menuPresentationStorage.test.ts` (web); referencia mock `mobileRuntime.test.ts` / `mobileApiUrlMigration.test.ts`

---

## Impacto esperado

### Base de datos

**Ninguno.**

### Backend

**Ninguno.**

### Frontend — web

| Área | Archivo | Acción D |
|------|---------|----------|
| Storage | `menuPresentationStorage.ts` | CC #28 extraído a helper **solo web**; rama `!isNativeApp()` idéntica a hoy |
| Hook | `useMenuPresentation.ts` | Sin cambio de contrato exportado para web (sync) |
| Tests | `menuPresentationStorage.test.ts` | Mantener verde (CA-05) |

### Frontend — mobile

| Área | Archivo | Acción D |
|------|---------|----------|
| Storage native | `menuNativePresentationStorage.ts` | **Nuevo:** claves `pedidosweb.mobile.menu.{userId}`, `menuMigrated.{userId}`, read/write, migración LS |
| Storage façade | `menuPresentationStorage.ts` | Native: `read`/`write` sync **no** usados en runtime (defaults RAM o delegación documentada); **prohibido** escribir LS en native para modo/expansión |
| Hook | `useMenuPresentation.ts` | `useLayoutEffect` hydrate; `menuPresentationHydrated`; `persistState` → `writeMenuPresentationNative`; `sidebarVisible: false` fijo native |
| Shell | `ShellLayout.tsx` | `menuSlot`: no montar árbol menú hasta `menuPresentationHydrated` (native); pasar presentation ya hidratada |
| Drawer | Sin cambio lógica | `toggleNativeShellMenuDrawer`; no persistir apertura |

**No tocar:** `MenuSidebar` SDK, `pq_menus`, `pedidosWebMobilePolicy`, SP.

### Tests (E)

| Capa | Comando / artefacto |
|------|---------------------|
| Vitest | `npm test -- menuNativePresentation` (nuevo) + `npm test -- menuPresentationStorage` |
| Build | `npm run build` + `npm run build:mobile` |
| Manual Android | CA-01…03, CA-04 (dos usuarios), opcional migración LS |
| E2E | Opcional post-D; no bloqueante D1 |

### Documentación

- TR: enlace D1 + fila cierre D1
- SPEC O2: fila D1 en trazabilidad
- F1 O2: tras D/E (no en D1)

### DevOps

Ninguno.

---

## Riesgos y mitigaciones

| Riesgo | Mitigación |
|--------|------------|
| Flash defaults antes de Preferences | Gate `menuPresentationHydrated` en `ShellLayout` (TR §3) |
| CC #28 fuerza `operationalOnly` en native | Migración antes de defaults; CC #28 solo en `read` web |
| Toggle antes de terminar hydrate | `persistState` escribe Preferences; estado optimista coherente |
| Tests sin Capacitor en CI | `vi.mock('@capacitor/preferences')` como `mobileRuntime.test.ts` |
| `writeMenuPresentationState` aún llamado en native | Hook único escritor native; storage sync native = no-op o assert dev |
| Regresión web sidebar | Vitest existente + smoke desktop ligero |

---

## Orden de implementación (D)

Alineado a TR §7 **T1…T7**. **No** implementar T4–T5 antes de T1–T3.

| Paso | TR | Entregable | DoD |
|------|-----|------------|-----|
| **1** | T1 | `menuNativePresentationStorage.ts` — keys, parse, read/write round-trip | Export testable |
| **2** | T2 | Migración LS + flag `menuMigrated.{userId}`; best-effort `removeItem` legacy | Cubierto en Vitest |
| **3** | T3 | `menuPresentationStorage.ts`: CC #28 solo web; native no escribe LS | `menuPresentationStorage.test.ts` verde |
| **4** | T4 | `useMenuPresentation.ts`: hydrate + `menuPresentationHydrated` | Mock Vitest hook opcional |
| **5** | T5 | `ShellLayout.tsx`: gate `menuSlot` native | Sin flash al abrir ☰ (manual) |
| **6** | T6 | `menuNativePresentationStorage.test.ts` — CA-06 (7≠8, migración once) | `npm test` verde |
| **7** | T7 | `npm run build` + `build:mobile` | Sin error TS |

### Detalle técnico (paso 1–2)

```text
readMenuPresentationNative(userId):
  if !(await Preferences.get(menuMigratedKey)).value === '1':
    migrateLocalStorageToNativePreferences(userId)  // lee pedidosweb.{userId}.menu.*
    Preferences.set(menuMigratedKey, '1')
  parse Preferences.get(menuKey) o defaults RN-04

writeMenuPresentationNative(userId, state):
  Preferences.set(menuKey, JSON.stringify({ menuDisplayMode, menuTreeExpanded }))
```

Migración: si existe `displayMode` / `treeExpanded` en localStorage, copiar a JSON; **no** ejecutar bloque CC #28 sobre ese valor.

### Detalle hook (paso 4)

- Exportar `{ …existing, menuPresentationHydrated }`.
- `userId === null` → `hydrated = true`, defaults.
- Native `persistState`: no llamar `writeMenuPresentationState` (LS); llamar `writeMenuPresentationNative`.

### Detalle shell (paso 5)

- Mientras `nativeApp && !menuPresentationHydrated`: `menuSlot={null}` o placeholder sin `MenuSidebar` (main shell sigue visible).
- No bloquear login ni rutas sin menú.

---

## Estrategia de tests (E — planificado, no ejecutar en D1)

| CA | Prueba |
|----|--------|
| CA-01…02 | Smoke APK: toggles + kill app |
| CA-03 | Cold start drawer (existente CSS CC41/42) |
| CA-04 | Vitest scope userId |
| CA-05 | `menuPresentationStorage.test.ts` |
| CA-06 | `menuNativePresentationStorage.test.ts` |

---

## Dudas / bloqueos

| ID | Tema | Resolución D1 |
|----|------|----------------|
| — | Ninguna bloqueante | C1 cerró JSON único + gate hydrate |
| OBS-D1-01 | Topbar avatar (smoke O1) | Ya mitigado en host; no expandir alcance O2 |
| OBS-D1-02 | `npm ci` EPERM histórico | PQ/agente: `npm test` sin reinstall si `node_modules` OK |

---

## Confirmación de alcance

- **Sin cambio funcional fuera de SPEC/HU/TR:** **Sí**
- **Sin APIs / BD / menú API:** **Sí**
- **Solo dos campos persistidos en native:** `menuDisplayMode`, `menuTreeExpanded` — **Sí**
- **Implementación autorizada tras OK O1:** **Sí** (usuario 21/12/2026)

---

## Checklist D1

- [x] SPEC + HU + TR + C1 leídos
- [x] Código host menú inspeccionado
- [x] Orden T1…T7 y riesgos documentados
- [x] Tests E planificados
- [x] Sin edición de código en este paso

**Siguiente:** Parte **D** (implementar según tabla anterior).