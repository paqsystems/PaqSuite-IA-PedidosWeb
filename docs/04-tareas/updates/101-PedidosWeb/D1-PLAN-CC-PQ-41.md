# Plan de implementación — TR-SPEC-101-17-cc41 (CC PQ #41)

| Campo | Valor |
|-------|--------|
| **TR** | [TR-SPEC-101-17-cc41-mobile-apk-produccion.md](../../101-PedidosWeb/TR-SPEC-101-17-cc41-mobile-apk-produccion.md) |
| **HU** | [HU-101-073-mobile-apk-produccion-cc41.md](../../../03-historias-usuario/101-PedidosWeb/HU-101-073-mobile-apk-produccion-cc41.md) |
| **SPEC** | [SPEC-101-17-update-cc-pq-41](../../../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-41-2026-12-20-apk-produccion-forge.md) |
| **Jira** | [PIAPEDWEB-95](https://paqsystems.atlassian.net/browse/PIAPEDWEB-95) |
| **Tipo TR / superficie** | Hardening **mobile** (Capacitor); regresión web build mínima |
| **Estado D1** | **Cerrado** 20/12/2026 |
| **Método** | Skill `ai-planning-mode` |

---

## Alcance entendido

Corregir APK Capacitor para que, por defecto, use **`https://pedidosweb-paqsystems.on-forge.com/api/v1`**, purgue overrides legacy (`backankas`…), muestre licencia DevExtreme válida (sin banner evaluación) y menú lateral operativo (GEN-07). **Sin** nuevas APIs, **sin** cambios BD, **sin** ampliar policy v3.

**Punto crítico C1:** `migrateNativeApiUrlPreferences()` debe ejecutarse **antes** de la primera hidratación de base API del SDK.

**Estado código (pre-D):** Ya existe diff local parcial en `main.tsx`, `mobileRuntime.ts`, `MobileConfigPopup.tsx`, `capacitor.config.ts` (+ otros no listados en `git diff --stat` reducido). **D** = auditar contra este plan, completar huecos y **reordenar bootstrap** si aún viola §3 TR.

---

## Fuentes leídas

- SPEC: SPEC-101-17-update (A, A1, CA-41, lista hosts obsoletos)
- HU: HU-101-073 (CA-01…07, RN, Gherkin)
- TR: TR-SPEC-101-17-cc41 (§3 bootstrap, §6 archivos, §8 tests) + informe **C1**
- Código: `main.tsx`, `installApiAuthFetch.ts`, `mobileRuntime.ts`, `mobileApiUrlMigration.ts`, `pedidosWebShellMenuFix.css`, `capacitor.config.ts`, `init-devextreme-license.ts`
- Tests: `mobileApiUrlMigration.test.ts` (parcial)

---

## Impacto esperado

### Base de datos

**Ninguno.** Prohibido bootstrap destructivo / migrate ERP.

### Backend

**Ninguno.** Smoke usa health/login/menú existentes.

### Frontend — web

- `init-devextreme-license` ya aplica a build prod web; **no** cambiar flujo web salvo regresión detectada en `npm run build`.
- `bootstrapPedidosWebApiBase` en web sigue con `VITE_API_BASE_URL` relativo `/api/v1`.

### Frontend — mobile (TR-MOB)

| Área | Archivos | Acción D |
|------|----------|----------|
| Boot | `main.tsx` | Migración **antes** de bootstrap API; orden TR §3 |
| API base | `installApiAuthFetch.ts` | `resolveBootstrapEnvBaseUrl` absoluta native (ya orientado) |
| Runtime | `mobileRuntime.ts` | Evitar migrate tardío; consolidar hydrate; `pedidosWebNativeShell` |
| Migración | `mobileApiUrlMigration.ts` | Lista hosts = SPEC; tests ampliados si hace falta copia legacy |
| Config UI | `MobileConfigPopup.tsx` | Solo SDK override + restaurar producción + i18n |
| Shell | `ShellLayout.tsx`, `pedidosWebShellMenuFix.css` | Drawer `pqShellMenuOpen`; CA-07 error visible vía labels SDK |
| Capacitor | `capacitor.config.ts` | `server.hostname` Forge (verificar commit) |
| Licencia | `init-devextreme-license.ts` | Sin lógica nueva salvo orden imports en `main.tsx` |
| Env ejemplo | `.env.mobile.example` | Documentar tres variables; **no** commitear `.env.mobile` |
| i18n | `locales/*/common.json` | `mobile.config.*` si faltan claves |

### Tests

| Capa | Comando / artefacto |
|------|---------------------|
| Vitest | `cd frontend && npm test -- mobileApiUrlMigration` (+ opcional `mobileRuntime` si se extrae helper) |
| Build web | `npm run build` |
| Build mobile | `npm run build:mobile` (requiere `.env.mobile` local + `VITE_DEVEXTREME_LICENSE_KEY`) |
| Manual Android | CA-01…CA-05, CA-07 |
| Manual iOS | Should, misma checklist |

### Documentación

- `MANUAL-DEL-PROGRAMADOR.md` §1.12–§1.14: una clave Preferences `paqMobile.apiBaseUrlOverride` (CA-06)
- TR/F1: nota build temp si `node_modules` EPERM

### DevOps

- APK salida: `frontend/dist-apk/PedidosWeb-forge-cc41-YYYY-MM-DD.apk` (nombre F1)
- `npx cap sync android` tras `build:mobile`

---

## Orden de trabajo (Parte D)

### Paso 0 — Inventario (sin ampliar alcance)

1. `git diff` completo mobile slice vs `develop` (o rama base).
2. Marcar qué ítems TR §7 (T1–T8) ya están hechos vs faltan.
3. Confirmar `.env.mobile` local (Forge URL + LCP); no versionar.

### Paso 1 — Bootstrap native (T1, T2, T3) — **prioridad**

**Diseño acordado D1:**

```text
async function bootstrapApp() {
  bootstrapPedidosWebCliente();
  if (isNativeApp()) {
    await migrateNativeApiUrlPreferences();
  }
  await bootstrapPedidosWebApiBase();
  await bootstrapMobileRuntime(); // StatusBar + clase shell; migrate idempotente o eliminar migrate interno duplicado
  installApiAuthFetch();
  render...
}
```

**Refactor opcional (preferido si hay doble hydrate):**

- `bootstrapMobileRuntime` en native: **no** volver a llamar `hydrateApiBaseUrlCache` si `bootstrapPedidosWebApiBase` ya inicializó SDK — **o** invertir: solo `bootstrapMobileRuntime` hace migrate + hydrate y `bootstrapPedidosWebApiBase` se omite en native. Elegir **una** cadena en D y documentar en comentario breve en `main.tsx`.

**DoD:** Vitest migración verde; sin lectura de override stale antes de migrate.

### Paso 2 — Engranaje GEN-22 (T4)

- Verificar `MobileConfigPopup` usa `read/write/clearApiBaseUrlOverride` SDK.
- «Restaurar URL de producción» → `clearApiBaseUrlOverride` + re-hydrate con `getBuiltinNativeApiBaseUrl()`.
- Pantalla muestra URL efectiva coherente con menú (CA-05).

### Paso 3 — Licencia DX + Capacitor (T5)

- Confirmar `import './init-devextreme-license'` primera línea en `main.tsx`.
- Validar `capacitor.config.ts` hostname + `androidScheme: https`.
- Rebuild mobile; smoke CA-03. Si falla: AMB-M-TR-41-01 (mover CSS DX).

### Paso 4 — Menú drawer (T6)

- Verificar `pedidosWebNativeShell` en `documentElement` post-boot.
- CSS drawer: ancho, scroll TreeView en `pqShellMenuOpen`.
- Menú con URL Forge + sesión válida (CA-04).
- Fallo API: comprobar que `MenuSidebar` muestra empty/retry (CA-07) — props `labels` ya cableados en `ShellLayout`; ajustar solo si F1 muestra vacío sin mensaje.

### Paso 5 — Docs + env ejemplo (T7)

- Parche §1.14 manual: override GEN-22 vs URL embebida.
- Sincronizar `.env.mobile.example` con TR §6.2.

### Paso 6 — Build APK + nota F1 (T8)

- Ritual build; copiar APK a `dist-apk/`.
- Smoke checklist § «Smoke mínimo» abajo.

### Paso 7 — Parte E

- Ejecutar tests TR §8; documentar resultados en TR o comentario Jira.

---

## Riesgos

| Riesgo | Mitigación D1 |
|--------|----------------|
| Migración tardía (CA-02 falla) | Paso 1 obligatorio primero |
| Doble hydrate estado inconsistente | Consolidar cadena en Paso 1 |
| Licencia DX / dominio WebView | Hostname Capacitor; escalación DevExpress en F1 |
| `node_modules` EPERM Windows | Build en `%TEMP%\pedidosweb-mobile-build\` (documentar) |
| Override lab legítimo purgado por error | Solo lista SPEC A1 en `isStaleApiOverrideUrl` |
| Código previo contradice TR | Inventario Paso 0; no mezclar fixes fuera de TR |

---

## Tests a ejecutar (E)

1. `frontend`: `npm test -- mobileApiUrlMigration`
2. `frontend`: `npm run build`
3. `frontend`: `npm run build:mobile` (env local)
4. Manual Android: CA-01…05, 07
5. Opcional iOS: mismo checklist

**Sin** PHPUnit / BD.

---

## Smoke mínimo (post-D, F1)

1. Instalar APK sobre dispositivo que tenía override `backankas` (o simular Preferences).
2. Abrir app → sin llamadas a backankas (config health / login).
3. Login tenant Forge + credenciales válidas.
4. Sin banner naranja DX.
5. Menú ☰ → stock + otro ítem v3 → navegación in-app.
6. Engranaje → restaurar URL producción → health OK.

---

## Dudas / bloqueos

| Tema | Estado |
|------|--------|
| Pin SDK exports GEN-22 | Asumido OK (C1); si falta export, parar y documentar bump mínimo |
| Tenant smoke | Usuario elige tenant/credenciales Forge reales en F1 |
| Consolidar bootstrap | Decisión técnica en Paso 1 (dos opciones arriba); no requiere SPEC-update |

**Bloqueos para D:** ninguno.

---

## Confirmación de alcance

- **Sin cambio funcional fuera de SPEC/HU/TR:** **Sí**
- No nuevos procesos mobile, no backend, no policy v3 salvo regresión.
- No fork `MenuSidebar` / cliente HTTP paralelo.

---

## Siguiente paso

**Parte D** — implementar según orden § «Orden de trabajo», empezando por **Paso 1 (bootstrap)**.