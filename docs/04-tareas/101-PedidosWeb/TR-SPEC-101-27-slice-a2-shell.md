# TR-SPEC-101-27 — Slice A2 shell (GEN-01/02/07/08/19)

Jira: [PIAPEDWEB-66](https://paqsystems.atlassian.net/browse/PIAPEDWEB-66)

| Campo | Valor |
|-------|--------|
| **HU relacionada** | [HU-101-063](../../03-historias-usuario/101-PedidosWeb/HU-101-063-adopcion-sdk-slice-a2-shell.md) |
| **SPEC relacionada** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **Épica** | [PIAPEDWEB-60](https://paqsystems.atlassian.net/browse/PIAPEDWEB-60) |
| **Prioridad** | **Must** |
| **Dependencias** | [TR-SPEC-101-27-slice-a1-auth](TR-SPEC-101-27-slice-a1-auth.md) |
| **Estado** | **Pendiente de revisión** (Parte D — 2026-11-28) |
| **Última actualización** | 2026-11-28 |

---

## 1) Resumen

Reemplazar shell fork por exports SDK: `ShellLayout`, `MenuSidebar`, `UserAvatarMenu`, `LanguageSelector`, bootstrap i18n grilla y tema **A1** MONO. Cierre contribución **CA-27-01** (smoke login + shell + `DESARROLLO`/`DEMO`).

---

## 2) In scope / Out of scope

| In | Out |
|----|-----|
| Wrapper shell en `protectedRoutes` / página host | `ProcessDataGrid` (B4) |
| Menú SP + `labelKey` + i18n producto | Pivot, excel-import, admin |
| Avatar + preferencias locale/tema | ABM parámetros GEN-10 |
| `registerGridI18nResources` (ya en bootstrap — verificar) | Mobile oleada D completa |
| `applyEmpresaAppearance` MONO | Dual shell prolongado |

---

## 3) Criterios de aceptación (mapeo HU)

| CA HU | Verificación |
|-------|----------------|
| CA-01…CA-03 | Smoke menú FR/EN; auditoría `pq_menus.labelKey` |
| CA-04…CA-06 | PATCH preferencias + `syncDevExtremeLocale` |
| CA-07 | `i18n.ts` con `registerGridI18nResources` |
| CA-08 | tokens `--pq-shell-*` / `--pq-process-*` en shell |
| CA-09…CA-10 | 3 procesos MVP; diff eliminación fork |
| CA-11 | §6 preferencias |
| CA-12 | `pedidosWebMobilePolicy` sin rutas excluidas |
| CA-13…CA-15 | doc + smoke integrado tenants |

---

## 4) Frontend — cableado SDK

### 4.1 Sustituciones

| Local (eliminar o wrapper mínimo) | SDK |
|-----------------------------------|-----|
| `frontend/src/app/layout/ShellLayout.tsx` | `ShellLayout` de `@paqsuite/react-core` |
| `MenuSidebarTree` / sidebar host | `MenuSidebar` |
| `features/avatar/components/AvatarMenu.tsx` | `UserAvatarMenu` |
| Selector idioma local en shell | `LanguageSelector` |

### 4.2 Props obligatorias `MenuSidebar` (regla 42 / SPEC)

```tsx
<MenuSidebar
  platform={platform}
  accessToken={token}
  locale={locale}
  t={(key) => appT(key)}
  labels={menuSidebarLabelsFromT(appT)}
  onItemsLoaded={setMenuItems}
  onNavigate={...}
  openInNewTab={openInNewTabPreference}
/>
```

- `MenuAuthProvider` envolviendo shell autenticado si el template `create-app` de la oleada lo exige.
- `labelKey` en **todo** nodo visible; JSON producto **5 locales** para claves menú PedidosWeb.

### 4.3 Títulos de proceso

- `ProcessPageLayout` + `resolveMenuCaption(findMenuProcessByRoute(...))` para procesos en menú.
- Prohibido `<h1>` fijo ES en procesos MVP.

### 4.4 i18n bootstrap (verificar / completar)

En `frontend/src/features/i18n/i18n.ts` (o equivalente):

- `registerGridI18nResources(i18n, namespace)` tras `init`.
- Al cambiar idioma: `syncDevExtremeLocale(next)`.
- **Prohibido** reintroducir `grid.summary.*` / `menu.*` GEN en JSON host.

### 4.5 Tema GEN-19

- `applyEmpresaAppearance` / `applyShellTokens` al cargar shell; tema canónico `paqsuite.*` en MONO.
- Sin CSS nuevo en `.dx-datagrid-rowsview` del host.

### 4.6 Idle GEN-04

- En shell autenticado: `startIdleSession` si `shouldStartIdleSession(firstLogin)`; `stopIdleSession` en logout/401.

---

## 5) Backend

| Ítem | Acción |
|------|--------|
| Menú API | `MenuQueryRepository` (SP); sin Eloquent menú en rutas nuevas |
| Preferencias usuario | Locale vía contrato SDK; ver §6 si falta campo |
| Headers | `buildPlatformHeaders`: `X-Paq-Cliente` (GEN-19) |

---

## 6) Preferencias — hueco `openInNewTab` / LLM

Si el pin del SDK no expone `openInNewTab` + `activeLlmCredentialId` en SP:

- Documentar en TR el **parche host** (patrón Partes: SP `pq_sp_user_preferences_*` local) **sin** inventar UI nueva.
- Web: respetar preferencia `openInNewTab` donde el producto ya la soporta.
- **Native:** `openInNewTab` siempre false; sin toggle en avatar (MUST §9).

---

## 7) `data-testid` shell (documentar en implementación)

Mínimo a preservar o mapear en wrapper:

- `menuSidebar`, búsqueda menú, `gridRefresh` (procesos existentes).
- Avatar: items idioma/tema/cerrar sesión estables para E2E smoke.

Listado definitivo en D (implementación) a partir de tests existentes.

---

## 8) Pruebas

| Tipo | Alcance |
|------|---------|
| E2E | Login → shell → abrir 1 consulta + 1 carga; cambio idioma |
| Manual | FR menú; tema preview avatar; DESARROLLO/DEMO |
| Unit | Smoke `menuSidebarLabelsFromT` si aplica |

---

## 9) Documentación y cierre oleada A

- `integracion-framework-sdk.md`: fila A2, wiring shell.
- Contribución **CA-27-01**: smoke documentado en evidencia F.
- SPEC-updates borrador: `SPEC-001-01`, `SPEC-101-09` al cierre oleada A.

---

## 10) Orden sugerido (D1)

1. ShellLayout SDK en router.
2. MenuSidebar + seed `labelKey` faltantes.
3. Avatar + LanguageSelector.
4. Idle + tema A1.
5. Eliminar fork shell; E2E + smoke tenants.

---

## E — Ejecución de tests (2026-11-28)

| Superficie | Comando | Resultado |
|------------|---------|-----------|
| Vitest | `menuApi.test.ts`, `npm run test` | **PASS** (incl. 284 total) |
| PHPUnit | `UserMenuTest` | **No completado** en ventana de ejecución (seed ~77 s + colgado en suite masiva); reintentar aislado tras fix password TR A0 |
| Playwright | `avatar-menu.spec.ts`, `smoke.spec.ts` (+ change-password en mismo run) | **1 PASS / 18 FAIL** |

### Evidencia E2E

- **PASS:** `abre y cierra el menu avatar` (`userMenu` SDK).
- **FAIL:** clicks en ítems del popup DX (`element was detached` en `userMenu.openInNewTab`, `userMenu.logout`, etc.) — estabilizar helpers E2E para `UserAvatarMenu` GEN-08.
- **FAIL masivo posterior:** `ERR_CONNECTION_REFUSED` en `127.0.0.1:5173` (proceso Vite manual detenido durante retries).

### Config entorno (Parte E)

`frontend/playwright.config.ts`: variables `PLAYWRIGHT_DEV_PORT` (default 3010) y `PLAYWRIGHT_SKIP_WEBSERVER=1` para reutilizar Vite; en esta máquina **3010 → EACCES**, **5173 → OK**.

### Pendiente F1

- Actualizar E2E smoke/avatar/menu-sidebar a contrato menú `resultado.items` + testids SDK.
- `UserMenuTest` feature verde con BD MVP.

---

## C1 — Revisión de ambigüedad (2026-11-27)

| Campo | Valor |
|-------|--------|
| **Veredicto** | **Apto con observaciones** |
| **Puede pasar a D1** | **Sí** (después de A1 merge o convivencia mínima documentada) |

### Observaciones menores

1. **Punto de montaje shell:** D1 nombra archivo único (p. ej. reemplazo de `frontend/src/app/layout/ShellLayout.tsx` + `protectedRoutes.tsx`) y si existe `ShellPage.tsx` host, diff contra template `create-app` de la oleada SDK.
2. **`MenuAuthProvider`:** D1 confirma obligatoriedad leyendo pin `@paqsuite/react-core` (export + ejemplo Partes); no dejar condicional «si exige» en código final.
3. **Preferencias §6:** en D1 decidir binario — SP parche host Partes **o** gap documentado sin toggle hasta bump SDK; no dejar avatar con preferencia huérfana.
4. **`data-testid` §7:** D1 adjunta tabla archivo → testid antes de borrar fork (requisito Done A2).

### Riesgo de coherencia

- Smoke **CA-27-01** (3 procesos MVP + idioma) debe listar rutas concretas en D1/F1; TR no las enumera (aceptable si D1 las fija).

### Sin contradicciones TR ↔ HU-063 ↔ SPEC (slice A2).