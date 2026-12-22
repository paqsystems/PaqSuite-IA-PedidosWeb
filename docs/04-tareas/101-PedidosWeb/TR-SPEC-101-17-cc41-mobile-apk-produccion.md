# TR-SPEC-101-17 — CC #41 APK Capacitor producción Forge

Jira: [PIAPEDWEB-95](https://paqsystems.atlassian.net/browse/PIAPEDWEB-95)

| Campo | Valor |
|-------|--------|
| **TR origen** | CC #41 / SPEC-update hardening APK |
| **HU relacionada** | [HU-101-073-mobile-apk-produccion-cc41](../../03-historias-usuario/101-PedidosWeb/HU-101-073-mobile-apk-produccion-cc41.md) |
| **SPEC relacionada** | [SPEC-101-17-update-cc-pq-41](../../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-41-2026-12-20-apk-produccion-forge.md) |
| **Épica Jira** | [PIAPEDWEB-93](https://paqsystems.atlassian.net/browse/PIAPEDWEB-93) |
| **GEN** | GEN-22, GEN-07, GEN-02 |
| **Superficie** | **mobile** (Capacitor); **web** sin regresión en `npm run build` |
| **Prioridad** | Must |
| **Estado** | **Pendiente de Revisión** — Parte **E** automática 20/12/2026 (F1 manual APK pendiente) |
| **CC** | [CC #41](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-41--capacitor-apk-producción-forge-url-licencia-dx-menú) |
| **Plan D1** | [D1-PLAN-CC-PQ-41.md](../updates/101-PedidosWeb/D1-PLAN-CC-PQ-41.md) — **cerrado** 20/12/2026 |

Adoptar **GEN-22** / **GEN-07** / **GEN-02**. **Prohibido** fork de `MenuSidebar`, cliente HTTP paralelo al SDK o segunda clave Preferences de override.

### Cierre D (20/12/2026)

| Ítem | Estado |
|------|--------|
| T1 bootstrap | `main.tsx`: migrate antes de `bootstrapPedidosWebApiBase`; migrate removido de `bootstrapMobileRuntime` |
| T2 URL absoluta | `installApiAuthFetch` + `mobileRuntime` (preexistente) |
| T3 migración | `mobileApiUrlMigration.ts` + tests (archivos nuevos) |
| T4 engranaje | `MobileConfigPopup` SDK (preexistente) |
| T5 licencia / Capacitor | `init-devextreme-license` + `capacitor.config.ts` hostname Forge |
| T6 menú drawer | CSS `pedidosWebNativeShell` + `ShellLayout` labels error/retry |
| T7 manual | `MANUAL-DEL-PROGRAMADOR.md` §1.14 GEN-22 + LCP |
| T8 APK | Pendiente smoke manual / build en PC (E/F1) |

### Cierre E — tests automáticos (20/12/2026)

Evidencia: [E-CC-PQ-41-tests.md](../updates/101-PedidosWeb/E-CC-PQ-41-tests.md) (copia `%TEMP%\pedidosweb-e2e-cc41` por EPERM local en `node_modules`).

| Suite | Comando | Resultado |
|-------|---------|-----------|
| Vitest migración URL | `npm test -- mobileApiUrlMigration` | **OK** (3) |
| E2E grabar pedido CC41 | `npm run test:e2e:cc41` | **OK** (1) — login → carga → `POST /comprobantes/grabar` → diálogo confirmación |
| Build web regresión | `npm run build` | Ver evidencia E |
| §9 E2E completo | `mvp-section9.spec.ts` | 4/5 OK; export grilla ingresados fuera alcance CC41 (falla `gridExportExcel` preexistente) |
| Manual CA-41 APK | Checklist HU | **Pendiente F1** |

Nuevo spec: `frontend/tests/e2e/pedidosweb/cc41-apk-forge-pedido-grabar.spec.ts`; mocks en `helpers/pedidosCargaMvpMocks.ts`.

---

## 1) HU refinada (resumen)

| Item | Detalle |
|------|---------|
| Narrativa | Usuario mobile con APK apuntando a Forge por defecto, sin banner DX y menú operativo |
| CA huella | CA-01…CA-07 ↔ CA-41 / RN HU-101-073 |
| Superficie | Solo cambios condicionados a `isNativeApp()` / modo build `mobile` salvo init licencia compartida |

---

## 2) Criterios de aceptación (verificación TR)

| HU CA | Cómo verificar (D / F1) |
|-------|-------------------------|
| CA-01 | Instalación limpia: engranaje «Probar conexión» OK contra Forge; login OK; menú con ítems |
| CA-02 | Instalar encima de APK previa con override `backankas`; tras abrir versión corregida, health no apunta a backankas |
| CA-03 | Captura shell post-login sin banner naranja W0021 |
| CA-04 | Menú: stock + 1 proceso v3 visible; tap → ruta in-app |
| CA-05 | Override en engranaje = lectura SDK; «Restaurar URL de producción» → sin override persistido |
| CA-06 | Diff en `MANUAL-DEL-PROGRAMADOR.md` §1.12–§1.14 |
| CA-07 | Simular fallo menú (URL errónea temporal o mock): drawer muestra error/retry GEN-07 |

**Plataforma smoke Must:** Android emulador o físico. **Should:** iOS simulador antes de tag.

---

## 3) Reglas de negocio (implementación)

| ID | Implementación |
|----|----------------|
| RN-01 | Todo override vía `readApiBaseUrlOverride` / `writeApiBaseUrlOverride` / `clearApiBaseUrlOverride` del SDK |
| RN-02 | Embebido: `https://pedidosweb-paqsystems.on-forge.com/api/v1` desde `VITE_MOBILE_API_BASE_URL` |
| RN-03 | `isStaleApiOverrideUrl()` + lista: `backankas.on-forge.com`, `backquentopedidosweb`, `backend.pedidosweb.paqsystems.com` |
| RN-04 | `migrateNativeApiUrlPreferences()` al inicio native |
| RN-05 | Ya enforced en `init-devextreme-license.ts` (`PROD` sin clave → throw) |
| RN-06 | `import './init-devextreme-license'` primera línea efectiva de `main.tsx` antes de imports DX |
| RN-07 | Sin cambios en `pedidosWebMobilePolicy.ts` salvo regresión F1 |
| RN-08 | Sin `openInNewTab` en shell mobile |

### Orden de bootstrap native (`main.tsx`)

Secuencia **obligatoria** (pseudocódigo — cierre **C1**):

```text
1. import './init-devextreme-license' primero en main.tsx (antes de App)
2. (native) await migrateNativeApiUrlPreferences()   // ANTES de hidratar base API
3. await bootstrapPedidosWebApiBase()                  // bootstrapApiBaseUrl SDK, URL absoluta mobile
4. await bootstrapMobileRuntime()                    // StatusBar, hydrate cache coherente; no repetir migrate
5. installApiAuthFetch(); render App
```

`bootstrapPedidosWebApiBase` debe resolver URL con prioridad **mobile absoluta** (`VITE_MOBILE_API_BASE_URL`), no `/api/v1` relativo.

**C1:** Prohibido llamar `bootstrapApiBaseUrl` / `hydrateApiBaseUrlCache` con override stale antes del paso 2. Si `bootstrapMobileRuntime` ya hidrata, evitar doble bootstrap contradictorio (consolidar en D1).

---

## 3.1) Informe C1 (20/12/2026)

| Campo | Valor |
|-------|--------|
| **Método** | Skill `tr-ambiguity-review` |
| **Veredicto** | **Apto con observaciones** |
| **Puede pasar a D1/D** | **Sí** |
| **Bloqueantes** | Ninguno (orden bootstrap corregido en §3) |

### Checklist C1 (ejes)

| Eje | Estado | Notas |
|-----|--------|-------|
| Alcance TR ⊆ HU ⊆ SPEC | OK | Sin APIs nuevas; solo mobile + regresión web build |
| AC testeables | OK | CA-01…07 mapeados §2 y §9 |
| API / envelope | OK | Health/login/menú existentes; GEN-20 sin cambio |
| Seguridad / tenant | OK | `X-Paq-Cliente` MONO; smoke con tenant Forge real del instalador |
| Datos | OK | Solo Preferences; sin seed BD |
| UI / flujo | Obs. | Migración antes de hydrate (§3) |
| Tests §8 | OK | Vitest migración + manual Android Must |
| Coherencia TR | Obs. | Código actual puede tener orden distinto a §3 — D alinea |

### Ambigüedades críticas

| ID | Tema | Resolución C1 |
|----|------|---------------|
| AMB-C-TR-41-01 | Migración **después** de `bootstrapPedidosWebApiBase` rompe CA-02 | **Cerrado:** paso 2 §3 — `migrateNativeApiUrlPreferences()` **antes** de cualquier bootstrap SDK de base URL |
| AMB-C-TR-41-02 | Doble hydrate (`bootstrapPedidosWebApiBase` + `bootstrapMobileRuntime`) | **Cerrado:** D1 define una sola cadena; `bootstrapMobileRuntime` no debe dejar override stale si ya corrió paso 3 |

### Ambigüedades menores (D1 / F1)

| ID | Tema | Resolución C1 |
|----|------|---------------|
| AMB-M-TR-41-01 | Imports CSS SDK tras `init-devextreme-license` | Aceptable si no montan widgets; si CA-03 falla, mover CSS después de `config({ licenseKey })` en D |
| AMB-M-TR-41-02 | CA-07 «mock» vs URL errónea | Preferir override lab no obsoleto temporal o desconectar red; no exige mock server |
| AMB-M-TR-41-03 | Tenant smoke | Mismo tenant/credenciales que instalación Forge documentada en F1 (no fijar `desarrollo` si prod usa otro) |
| AMB-M-TR-41-04 | `getCachedResolvedApiBaseUrl` | Usar solo si el pin SDK lo exporta; si no, verificar vía engranaje + health |
| AMB-M-TR-41-05 | Nombre APK en `dist-apk/` | Patrón `PedidosWeb-forge-cc41-YYYY-MM-DD.apk` en F1 |
| AMB-M-TR-41-06 | CSS menú «o equivalente» | Clase host documentada en D1 (`pedidosWebNativeShell` / `pqShellMenuOpen`) |

### Contradicciones TR ↔ código actual

- `main.tsx` hoy llama `bootstrapPedidosWebApiBase` **antes** de `migrateNativeApiUrlPreferences` (migrate dentro de `bootstrapMobileRuntime`). **D** debe alinear con §3 (no bloqueo documental — comportamiento esperado del slice).

### Supuestos

- Pin `@paqsuite/react-core` actual incluye familia `writeApiBaseUrlOverride` / `clearApiBaseUrlOverride`.
- Licencia LCP en `.env.mobile` local del builder; no commitear.

### Preguntas humanas

Ninguna bloqueante para D1.

### Veredicto C1

**Apto con observaciones** — autoriza **D1** y **D**.

---

## 4) Impacto en datos

**N/A** — solo `@capacitor/preferences` en dispositivo.

| Clave | Acción |
|-------|--------|
| `paqMobile.apiBaseUrlOverride` (GEN-22) | Leer/escribir/borrar vía SDK |
| `pedidosweb.mobile.apiBaseUrlOverride` | Migrar → SDK y **remove** |
| `pedidosweb.mobile.sdkApiUrlUnified.v1` | Marca migración one-shot (`'1'`) |

---

## 5) Contratos de API

Sin cambios backend. Endpoints usados en smoke:

| Método | Path | Uso |
|--------|------|-----|
| GET | `/api/v1/health` | Probar conexión engranaje |
| POST | `/api/v1/auth/login` | Login tenant |
| GET | menú vía SDK (`MenuSidebar`) | Árbol con `X-Paq-Cliente` |

Headers: `buildPlatformHeaders()` — tenant MONO.

---

## 6) Cambios por capa

### 6.1 Frontend — archivos tocados (D)

| Archivo | Cambio |
|---------|--------|
| `frontend/src/main.tsx` | Orden init licencia + `bootstrapPedidosWebApiBase` antes de `bootstrapMobileRuntime` |
| `frontend/src/features/auth/installApiAuthFetch.ts` | `bootstrapPedidosWebApiBase` / `resolveBootstrapEnvBaseUrl` usan `VITE_MOBILE_API_BASE_URL` en native |
| `frontend/src/shared/mobile/mobileRuntime.ts` | `getBuiltinNativeApiBaseUrl`, unificación SDK, boot |
| `frontend/src/shared/mobile/mobileApiUrlMigration.ts` | Migración + `isStaleApiOverrideUrl` |
| `frontend/src/shared/mobile/mobileApiUrlMigration.test.ts` | Tests hosts obsoletos |
| `frontend/src/features/mobile/MobileConfigPopup.tsx` | Override solo SDK; restaurar producción; i18n |
| `frontend/src/app/layout/ShellLayout.tsx` | Clase shell native / menú drawer |
| `frontend/src/app/layout/pedidosWebShellMenuFix.css` o equivalente | Drawer ancho / TreeView visible en `pqShellMenuOpen` |
| `frontend/capacitor.config.ts` | `server.hostname`: `pedidosweb-paqsystems.on-forge.com` (sin path `/api`) |
| `frontend/src/init-devextreme-license.ts` | Sin cambio funcional salvo comentario si aplica |
| `frontend/.env.mobile.example` | `VITE_MOBILE_API_BASE_URL`, `VITE_API_BASE_URL`, `VITE_DEVEXPRESS_LICENSE_KEY` documentados |
| `MANUAL-DEL-PROGRAMADOR.md` | §1.12–§1.14: una clave GEN-22 |
| `frontend/src/locales/*/common.json` | Claves `mobile.config.*` si faltan |

### 6.2 Env build mobile

| Variable | Valor producción (ejemplo) |
|----------|----------------------------|
| `VITE_MOBILE_API_BASE_URL` | `https://pedidosweb-paqsystems.on-forge.com/api/v1` |
| `VITE_API_BASE_URL` | Misma URL absoluta en modo `mobile` (no relativo) |
| `VITE_DEVEXTREME_LICENSE_KEY` | LCP DX 26.1 (local `.env.mobile`, gitignored) |

Comando: `npm run build:mobile` → `npx cap sync android` → `cd android && ./gradlew assembleDebug` (Windows: `gradlew.bat`).

### 6.3 Exports SDK (`@paqsuite/react-core`)

Usar sin reimplementar: `bootstrapApiBaseUrl`, `hydrateApiBaseUrlCache`, `readApiBaseUrlOverride`, `writeApiBaseUrlOverride`, `clearApiBaseUrlOverride`, `getCachedResolvedApiBaseUrl` (si exportado), `MenuSidebar`.

---

## 7) Plan de tareas (D)

| # | Tarea | DoD |
|---|--------|-----|
| T1 | Revisar/ajustar orden `main.tsx` | Secuencia §3 cumplida |
| T2 | URL embebida absoluta Forge | Vitest + smoke health |
| T3 | Migración Preferences | Test `mobileApiUrlMigration.test.ts` verde |
| T4 | MobileConfigPopup GEN-22 | CA-05 manual |
| T5 | Licencia + `capacitor.config` hostname | CA-03 manual |
| T6 | Shell drawer menú | CA-04, CA-07 manual |
| T7 | Manual programador | CA-06 |
| T8 | APK `frontend/dist-apk/` con sufijo fecha | TR/F1 nota smoke |

**Rollback:** desinstalar app o borrar datos si migración deja estado inconsistente (documentar en F1).

---

## 8) Pruebas (E)

| Tipo | Alcance |
|------|---------|
| Vitest | `mobileApiUrlMigration.test.ts` — hosts stale, copia legacy |
| Vitest (opcional) | `getBuiltinNativeApiBaseUrl` / hydrate con env mock |
| **E2E Playwright** | `npm run test:e2e:cc41` — circuito **grabar pedido** (mocks API, mismo patrón `mvp-section9`) |
| Manual **Must** | CA-01…CA-05 Android |
| Manual **Should** | Mismo checklist iOS |
| Web regresión | `npm run build` sin modo mobile — login web smoke mínimo |

No ejecutar bootstrap destructivo BD.

---

## 9) Trazabilidad HU ↔ TR

| HU CA | TR sección |
|-------|------------|
| CA-01 | §3 bootstrap, §6.1 installApiAuthFetch, §8 |
| CA-02 | §4, §6.1 migration |
| CA-03 | §6.1 init + capacitor.config |
| CA-04 | §6.1 ShellLayout + policy sin cambio |
| CA-05 | §6.1 MobileConfigPopup |
| CA-06 | §6.1 manual |
| CA-07 | §6.1 shell + MenuSidebar labels |

---

## 10) Checklist C1 / listo para D1

- [x] Una sola clave override GEN-22 documentada
- [x] Orden bootstrap sin ambigüedad (§3 post-C1)
- [x] Lista hosts obsoletos = SPEC A1
- [x] Sin fork MenuSidebar
- [x] HU/TR **Especificado** alineados a SPEC
- [x] **C1** apto con observaciones (20/12/2026)