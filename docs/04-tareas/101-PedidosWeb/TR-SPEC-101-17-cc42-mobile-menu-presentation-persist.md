# TR-SPEC-101-17 — CC #42-02 Menú mobile: persistir modo y expansión

Jira: [PIAPEDWEB-102](https://paqsystems.atlassian.net/browse/PIAPEDWEB-102)

| Campo | Valor |
|-------|--------|
| **TR origen** | CC #42 CC42-02 / SPEC-update menú presentación native |
| **HU relacionada** | [HU-101-075-mobile-menu-presentation-persist-cc42](../../03-historias-usuario/101-PedidosWeb/HU-101-075-mobile-menu-presentation-persist-cc42.md) |
| **SPEC relacionada** | [SPEC-101-17-update-cc-pq-42-02](../../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-42-02-2026-12-21-mobile-menu-presentation-persist.md) |
| **Story Jira** | [PIAPEDWEB-101](https://paqsystems.atlassian.net/browse/PIAPEDWEB-101) |
| **Épica Jira** | [PIAPEDWEB-99](https://paqsystems.atlassian.net/browse/PIAPEDWEB-99) |
| **GEN** | GEN-07 (`MenuSidebar`), GEN-22 (`@capacitor/preferences`) |
| **Superficie** | **mobile** (`isNativeApp()`); regresión **web** acotada |
| **Prioridad** | Should |
| **Estado** | **D cerrada** 21/12/2026 — **E / F1** pendiente |
| **CC** | [CC #42](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-42--capacitor-ux-tenant-login-menú-artículos-carga-mobile) |
| **Plan D1** | [D1-PLAN-CC-PQ-42-02.md](../updates/101-PedidosWeb/D1-PLAN-CC-PQ-42-02.md) |

Adoptar **GEN-07** (árbol y toolbar host) + persistencia **GEN-22** en native. **Prohibido** fork `MenuSidebar`, `PATCH` preferencias servidor o nuevos endpoints.

```text
[Menú presentación Capacitor]: adoptar GEN-07 + GEN-22. UI/motor = MenuSidebar + useMenuPresentation host.
SoT: SPEC CC42-02. Host: menuPresentationStorage, mobilePreferences, ShellLayout drawer.
```

---

## 1) HU refinada (resumen)

| Ítem | Detalle |
|------|---------|
| Narrativa | Usuario mobile recuerda modo ramas/operativo y árbol expandido/contraído tras kill app |
| CA huella | HU CA-01…CA-06 ↔ SPEC CA-42-02-01…06 |
| Superficie | Storage + hook bajo `isNativeApp()`; web sin cambio de contrato `localStorage` |

---

## 2) Criterios de aceptación (verificación TR)

| HU CA | Cómo verificar (D / F1) |
|-------|-------------------------|
| CA-01 | APK/emulador: toggle `menuToggleDisplayMode` → `allBranches` → kill → login mismo U → ☰ → `aria-pressed` / árbol jerárquico visible |
| CA-02 | Modo `allBranches` + `menuToggleExpandAll` contraído → kill → ☰ → `menuTreeExpanded` contraído en árbol |
| CA-03 | Cold start: `shellLayout` sin riel persistente; proceso usable; drawer solo tras `shellMenuToggle` |
| CA-04 | Login B tras A en `allBranches`; B ve default o prefs de B, no de A |
| CA-05 | `npm test -- menuPresentation` verde; smoke web sidebar sin cambio |
| CA-06 | Vitest: mock `@capacitor/preferences` — round-trip por `userId`, aislamiento 7 vs 8, migración LS una vez |

**Plataforma smoke Should:** Android Must para CA-01…03; iOS repetir CA-01.

---

## 3) Reglas de negocio (implementación)

| ID | Implementación |
|----|----------------|
| RN-01 | Native: persistir `menuDisplayMode` y `menuTreeExpanded` en Preferences por `userId` |
| RN-02 | Native: **no** leer ni escribir `sidebarVisible` en Preferences; `sidebarVisible` en memoria siempre `false` para shell |
| RN-03 | Cold start drawer cerrado; al abrir ☰ aplicar modo/expansión ya hidratados |
| RN-04 | Sin blob native para `userId`: `operationalOnly` + `menuTreeExpanded: true` |
| RN-05 | Persistir `menuTreeExpanded` aunque `menuDisplayMode === operationalOnly` |
| RN-06 | Migración única localStorage → Preferences por `userId`; flag por usuario |
| RN-07 | Otro `userId` → otra clave Preferences |
| RN-08 | Mismo `userId`, otro tenant: **no** reset |
| RN-09 | Web: `read`/`write` sync actual en `localStorage` + CC #28 sin cambio funcional |

### Modelo lógico (ambos entornos)

```ts
type MenuDisplayMode = 'allBranches' | 'operationalOnly';

type MenuPresentationPersistedNative = {
  menuDisplayMode: MenuDisplayMode;
  menuTreeExpanded: boolean;
};

// sidebarVisible solo web (riel desktop) o RAM en native
```

### Claves Preferences (native — físico)

Prefijo alineado a `mobilePreferences.ts` (`pedidosweb.mobile`):

| Clave | Valor |
|-------|--------|
| `pedidosweb.mobile.menu.{userId}` | JSON string: `{"menuDisplayMode":"allBranches","menuTreeExpanded":false}` |
| `pedidosweb.mobile.menuMigrated.{userId}` | `"1"` tras import localStorage → Preferences |

**Helpers** (nuevo módulo o `menuNativePresentationStorage.ts`):

```text
buildMenuNativePreferenceKey(userId) → pedidosweb.mobile.menu.{userId}
buildMenuNativeMigrationKey(userId) → pedidosweb.mobile.menuMigrated.{userId}

readMenuPresentationNative(userId): Promise<MenuPresentationPersistedNative>
writeMenuPresentationNative(userId, partial): Promise<void>
migrateLocalStorageToNativePreferences(userId): Promise<MenuPresentationPersistedNative | null>
```

`readMenuPresentationNative`:

1. Si `menuMigrated.{userId} !== '1'` → ejecutar `migrateLocalStorageToNativePreferences` (lee claves legacy `pedidosweb.{userId}.menu.*` de `localStorage` si existen; si no, defaults RN-04; persiste JSON; set migration flag).
2. `Preferences.get(menu.{userId})`; parse JSON; validar enum; fallback RN-04 si corrupto.

`writeMenuPresentationNative`: merge con último valor leído (o defaults), `Preferences.set` atómico del JSON completo.

### Claves web (sin cambio)

Mantener `buildMenuPresentationStorageKey(userId, suffix)` y `CC28_OPERATIONAL_MIGRATION_KEY` en rama **web only**.

### CC #28 en native

| Situación | Comportamiento |
|-----------|----------------|
| Migración importó `displayMode` desde localStorage | Respetar valor importado (**no** forzar `operationalOnly`) |
| Sin legacy ni Preferences | RN-04 defaults (equivalente operativo + expand true) |
| CC28 global `pedidosweb.cc28...` | **No ejecutar** el bloque que pisa `displayMode` en rama native post-migración |

Implementación D: extraer `applyCc28WebMigrationIfNeeded(userId)` llamada solo desde `readMenuPresentationState` cuando `!isNativeApp()`.

### Hydrate async (native) — anti-flash

| Paso | Acción |
|------|--------|
| 1 | `useMenuPresentation(userId)` en native: estado inicial = `{ ...defaultMenuPresentationState, sidebarVisible: false }` |
| 2 | `useLayoutEffect` cuando `userId !== null`: `await readMenuPresentationNative(userId)` → `setState` con sidebarVisible `false` |
| 3 | Exponer `menuPresentationHydrated: boolean` (true tras paso 2 o si `userId === null`) |
| 4 | `ShellLayout`: en native, **no** montar `MenuSidebar` / panel hasta `menuPresentationHydrated === true` (spinner opcional sin i18n nuevo o skeleton vacío < 200 ms) |
| 5 | `persistState` en native: `setState` optimista + `await writeMenuPresentationNative` (no esperar para UI del toggle) |

**Prohibido:** mostrar un frame con `allBranches` por default si Preferences dice `operationalOnly` cuando el usuario abre ☰ en el primer segundo post-login.

### Shell drawer (sin cambio de contrato UX)

- `handleToggleSidebarVisible` native sigue llamando `toggleNativeShellMenuDrawer()` **sin** persistir apertura.
- `closeNativeShellMenuDrawerIfOpen` tras navegar: **no** borra Preferences de modo/expansión.

### Wrapper expandir en `ShellLayout`

Comportamiento actual (operativo → segundo botón cambia a `allBranches`) **debe** llamar `toggleMenuDisplayMode` / persist — ya pasa por `useMenuPresentation`; sin cambio de lógica, solo storage async.

---

## 4) Impacto en datos

**N/A** backend / SP. Solo dispositivo:

| Almacén | Scope | Campos |
|---------|--------|--------|
| Preferences | `userId` | `menuDisplayMode`, `menuTreeExpanded` |
| localStorage web | `userId` | tres sufijos actuales + CC28 global |
| localStorage native legacy | `userId` | solo fuente migración; no escribir tras D |

---

## 5) Contratos de API

**N/A** — sin rutas nuevas. Smoke menú existente:

| Método | Path | Uso |
|--------|------|-----|
| GET | `/api/v1/menus` (o contrato host actual) | Árbol sin cambio; prefs son solo FE |

---

## 6) Cambios por capa

### 6.1 Frontend — archivos

| Archivo | Cambio |
|---------|--------|
| `frontend/src/features/menu/utils/menuNativePresentationStorage.ts` | **Nuevo** — claves, read/write, migración LS |
| `frontend/src/features/menu/utils/menuPresentationStorage.ts` | Ramificar: web = sync actual; native `read`/`write` delegan a módulo async o se deprecan en favor del hook |
| `frontend/src/features/menu/hooks/useMenuPresentation.ts` | Async hydrate native; `menuPresentationHydrated`; `persistState` async write native |
| `frontend/src/app/layout/ShellLayout.tsx` | Gate montaje menú hasta hydrate native |
| `frontend/tests/unit/menuPresentationStorage.test.ts` | Mantener tests web |
| `frontend/tests/unit/menuNativePresentationStorage.test.ts` | **Nuevo** — CA-06 |

**No tocar** salvo regresión visual: `pedidosWebShellMenuFix.css`, SDK `MenuSidebar`.

### 6.2 i18n / testid

Sin claves nuevas obligatorias. Conservar:

- `menuToggleDisplayMode`, `menuToggleExpandAll`, `shellLayout`, `shellMenuToggle` / `menuToggleSidebar`

---

## 7) Plan de tareas (D)

| # | Tarea | DoD |
|---|--------|-----|
| T1 | `menuNativePresentationStorage` + claves JSON | Vitest parse/round-trip |
| T2 | Migración LS + flags `menuMigrated` | Vitest import + no doble migración |
| T3 | CC #28 solo web; native respeta import | Vitest native con LS `allBranches` migrado |
| T4 | `useMenuPresentation` hydrate + hydrated flag | Vitest hook con mock storage opcional |
| T5 | `ShellLayout` gate menú native | Manual CA-03 sin flash CA-01 |
| T6 | Suite web `menuPresentationStorage.test.ts` verde | CA-05 |
| T7 | `npm run build` + `build:mobile` | Sin error compile |

**Rollback:** borrar claves `pedidosweb.mobile.menu.*` en app → defaults RN-04.

**Dependencia:** no iniciar D hasta **OK PQ** oleada O1 (CC42-01).

### Cierre D (21/12/2026)

| Ítem | Estado |
|------|--------|
| T1–T2 | `menuNativePresentationStorage.ts` — JSON `pedidosweb.mobile.menu.{userId}`, migración LS + `menuMigrated.{userId}` |
| T3 | `menuPresentationStorage.ts` — CC #28 solo web; native sync read defaults / write no-op |
| T4 | `useMenuPresentation.ts` — `useLayoutEffect` hydrate, `menuPresentationHydrated`, write native async |
| T5 | `ShellLayout.tsx` — `menuSlot` null hasta hydrate en native |
| T6 | `menuNativePresentationStorage.test.ts` (4 casos) |
| T7 | Build | ☐ PQ (`node_modules` sin vitest local en agente) |

---

## 8) Pruebas (E)

| Tipo | Alcance |
|------|---------|
| Vitest **`menuNativePresentationStorage.test.ts`** | (1) round-trip displayMode + treeExpanded; (2) user 7 ≠ 8; (3) migración LS una vez; (4) CC28 web no altera test native |
| Vitest **`menuPresentationStorage.test.ts`** | Regresión web existente |
| Manual **Should** | CA-01…04 Android |
| E2E | Opcional Parte E (`VITE_E2E_FORCE_NATIVE` + toggles); no bloqueante C1 |

No bootstrap destructivo BD.

---

## 9) Trazabilidad HU ↔ TR

| HU CA | TR sección |
|-------|------------|
| CA-01 | §3 claves, §7 T1–T5 |
| CA-02 | §3 RN-05, §7 T1 |
| CA-03 | §3 Shell, §6.1 T5 |
| CA-04 | §3 RN-07, §8 Vitest |
| CA-05 | §3 RN-09, §7 T6 |
| CA-06 | §8 Vitest native |

---

## 10) Checklist Parte C

- [x] TR ⊆ HU ⊆ SPEC
- [x] Sin API backend
- [x] Plan D T1…T7
- [x] Tests §8 definidos
- [x] **C1** — 21/12/2026

---

## 11) Informe C1 (21/12/2026)

### Resultado general

| Campo | Valor |
|-------|--------|
| **Método** | Skill `tr-ambiguity-review` |
| **Veredicto** | **Apto con observaciones** |
| **Puede pasar a D1/D** | **Sí** (implementación **solo** tras OK PQ O1) |
| **Bloqueantes** | Ninguno documental |

### Checklist C1 (ejes)

| Eje | Estado | Notas |
|-----|--------|-------|
| Alcance TR ⊆ HU ⊆ SPEC | OK | Solo prefs menú native + web regresión |
| AC testeables | OK | CA-01…06 ↔ §2, §8 |
| API | OK | N/A |
| Datos | OK | Preferences JSON por userId |
| UI / flujo | Obs. | Gate hydrate §3 — D valida flash |
| Seguridad | OK | Prefs locales; sin PII extra |
| Tests | OK | Vitest mock Preferences |
| Coherencia | OK | Drawer no persistido alineado SPEC AMB-M-42-02-01 |

### Ambigüedades críticas

Ninguna.

### Ambigüedades menores (D / F1)

| ID | Tema | Resolución C1 |
|----|------|---------------|
| AMB-M-TR-42-02-01 | JSON único vs 3 claves | **Cerrado:** §3 — un JSON por `userId` + flag migración |
| AMB-M-TR-42-02-02 | Spinner hydrate | **Cerrado:** gate montaje menú; spinner opcional sin i18n obligatorio |
| AMB-M-TR-42-02-03 | `readMenuPresentationState` sync en callers | **Cerrado:** solo hook consume native async; web sigue sync |
| AMB-M-TR-42-02-04 | Limpiar localStorage native post-migración | **Should** en D: best-effort `removeItem` legacy; no bloqueante CA |

### Contradicciones TR ↔ código actual

- Todo el flujo aún es `localStorage` sync — **comportamiento esperado del slice D**, no bloqueo C1.

### Veredicto C1

**Apto con observaciones** — autoriza **D1/D** cuando producto desbloquee oleada O1.