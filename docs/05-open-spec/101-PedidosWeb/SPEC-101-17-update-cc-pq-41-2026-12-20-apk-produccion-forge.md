# SPEC-101-17-update — CC PQ #41 — APK Capacitor producción Forge

| Campo | Valor |
|-------|--------|
| **Origen CC** | [CC #41](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-41--capacitor-apk-producción-forge-url-licencia-dx-menú) |
| **SPEC base** | [SPEC-101-17-mobile-capacitor-pedidosweb.md](SPEC-101-17-mobile-capacitor-pedidosweb.md) |
| **SPEC transversal** | [SPEC-001-11-mobile-capacitor.md](../001-Generaliddes/SPEC-001-11-mobile-capacitor.md) |
| **Épica adopción SDK** | [SPEC-101-27-adopcion-sdk-framework.md](SPEC-101-27-adopcion-sdk-framework.md) — slice **D6** (mobile) |
| **GEN** | **GEN-22** (platform config / API base), **GEN-07** (menú), **GEN-02** (licencia DX + i18n build) |
| **Estado** | **A · A1 · B · B1 · C · C1 cerradas** (20/12/2026) |
| **Revisión A1** | **Apto con observaciones** |
| **Jira** | PIAPEDWEB-93 |
| **HU** | [HU-101-073-mobile-apk-produccion-cc41.md](../../03-historias-usuario/101-PedidosWeb/HU-101-073-mobile-apk-produccion-cc41.md) |
| **TR** | [TR-SPEC-101-17-cc41-mobile-apk-produccion.md](../../04-tareas/101-PedidosWeb/TR-SPEC-101-17-cc41-mobile-apk-produccion.md) |

## Enunciado canónico (host)

```text
Hardening APK Capacitor PedidosWeb contra Forge: adoptar GEN-22 (única vía URL API en native),
GEN-07 (menú SDK con API coherente), GEN-02 (licencia DevExtreme en build mobile). No reimplementar
MenuSidebar ni cliente HTTP paralelo al SDK. SoT: CC #41 + SPEC-001-11 + SPEC-101-17 v1–v3 cerrados.
```

## Objetivo

Corregir de forma **verificable** la distribución manual del APK Android/iOS (Capacitor) apuntando al backend productivo **`https://pedidosweb-paqsystems.on-forge.com/api/v1`**, sin regresión del alcance mobile v1–v3 ya cerrado: login tenant, policy, kardex, carga.

## Problema (síntomas CC41)

| ID | Síntoma en dispositivo |
|----|------------------------|
| CC41-01 | La app sigue consumiendo **`https://backankas.on-forge.com/api/v1`** (lab) pese a builds orientados a Forge |
| CC41-02 | Banner naranja **evaluación** DevExtreme (W0021) con clave LCP configurada en `frontend/.env.mobile` |
| CC41-03 | Drawer menú **sin ítems** (panel lateral vacío); navegación bloqueada |

## Análisis de causa (SoT técnico — Parte A)

### CC41-01 — URL API divergente

| Capa | Artefacto | Comportamiento observado / riesgo |
|------|-----------|-----------------------------------|
| SDK **GEN-22** | `paqMobile.apiBaseUrlOverride`, `bootstrapApiBaseUrl`, `hydrateApiBaseUrlCache`, `apiRequest`, **MenuSidebar** | Override en Preferences **gana** sobre URL embebida en APK |
| Host (deuda) | `pedidosweb.mobile.apiBaseUrlOverride` en `mobileRuntime.ts` / `MobileConfigPopup` | Puede escribir/leer clave **distinta** a GEN-22 → health/config muestra una URL y el menú otra |
| Build | `VITE_MOBILE_API_BASE_URL` (modo `npm run build:mobile`) | Default embebido cuando no hay override |
| Bootstrap | `bootstrapPedidosWebApiBase` con `VITE_API_BASE_URL` | Valor `/api/v1` **relativo** no sirve como base absoluta native en SDK |

**Decisión SPEC:** una sola fuente de verdad **GEN-22** en runtime native; engranaje y migración documentados en TR.

### CC41-02 — Licencia DevExtreme

| Tema | Detalle |
|------|---------|
| Variable build | `VITE_DEVEXPRESS_LICENSE_KEY` (clave **LCP**, DX 26.1) en `frontend/.env.mobile` |
| Init | `frontend/src/init-devextreme-license.ts` antes de montar widgets |
| WebView | Origen habitual Capacitor: `https://localhost` → verificación distinta al dominio web/Vercel |
| Mitigación candidata | Orden de import en `main.tsx`; `server.hostname` en `capacitor.config.ts` alineado a dominio licenciado (validar en F1) |

### CC41-03 — Menú vacío

| Tema | Detalle |
|------|---------|
| Datos | Menú GEN-07 vía API SDK; URL incorrecta (CC41-01) → árbol vacío o fallo no visible |
| UX | Drawer native (`pqShellMenuOpen`) debe mostrar TreeView con scroll; no riel colapsado de escritorio |

## Decisiones humanas (20/12/2026)

| Tema | Decisión |
|------|----------|
| Backend productivo APK | **`https://pedidosweb-paqsystems.on-forge.com/api/v1`** |
| Overrides legacy | Purga automática solo para **hosts obsoletos** (lista cerrada § A1); copiar→SDK y borrar clave host si legacy no obsoleto |
| Override manual válido | Permitido solo vía engranaje GEN-22 (lab puntual); no obligatorio para usuarios finales |
| Alcance mobile | **Sin** v4; v1–v3 permanecen según SPEC-101-17 |
| Backend / menú | **Sin** cambio de contrato `pq_menus` ni APIs nuevas |
| Play Store | Fuera de alcance; solo criterios APK debug/release documentados |
| Framework | No abrir épica FW salvo gap GEN-22 documentado con TR; host unifica Preferences |

## Dependencias

| Artefacto | Relación |
|-----------|----------|
| SPEC-101-17 | Funcionalidad mobile ya entregada (v1–v3) |
| SPEC-001-11 | Login tenant, exclusiones, kardex |
| SPEC-001-02 | Auth / envelope login |
| `@paqsuite/react-core` | `bootstrapApiBaseUrl`, `writeApiBaseUrlOverride`, `MenuSidebar` |
| `docs/_base/01-mobile/03-comandos-generacion-aplicaciones.md` | Ritual build APK |
| `MANUAL-DEL-PROGRAMADOR.md` §1.12–§1.14 | Variables `.env.mobile` |

## Alcance (in scope)

### 1. URL API — GEN-22 (MUST)

1. Hidratar base API native con **`VITE_MOBILE_API_BASE_URL`** (absoluta `https://…/api/v1`).
2. `MobileConfigPopup` y cualquier persistencia de override usan **solo** APIs SDK (`paqMobile.apiBaseUrlOverride`).
3. Migración one-shot: si existe `pedidosweb.mobile.apiBaseUrlOverride` y no hay override SDK → **copiar** a GEN-22 y **eliminar** clave host; si el override efectivo coincide con un host obsoleto (lista § A1) → **clear** GEN-22.
4. Orden de bootstrap en `main.tsx`: API base resuelta **antes** del primer `apiRequest` / shell con menú.
5. `.env.mobile` / `.env.mobile.example`: `VITE_API_BASE_URL` y `VITE_MOBILE_API_BASE_URL` coherentes (absolutas Forge en modo `mobile`).

### 2. Licencia DevExtreme — GEN-02 (MUST)

1. Build mobile falla sin `VITE_DEVEXPRESS_LICENSE_KEY` válida (LCP, no JWT legacy).
2. `init-devextreme-license` importado **antes** de cargar módulos que inicializan DevExtreme.
3. Configuración Capacitor documentada para origen WebView compatible con licencia (hostname; validar en smoke).
4. Sin banner de evaluación en shell post-login (CA-41-03).

### 3. Menú y shell native — GEN-07 (MUST)

1. Con URL correcta y sesión válida, `MenuSidebar` carga árbol filtrado por `pedidosWebMobilePolicy` v3.
2. Drawer mobile: hamburger abre/cierra menú; ítems visibles y navegables in-app.
3. Sin pivot, excel-import, admin seguridad, `openInNewTab` (sin cambio respecto SPEC-101-17).

### 4. Entrega operativa

1. Ritual build reproducible: `npm run build:mobile` → `npx cap sync android` → `assembleDebug` (documentar en F1).
2. APK versionado en `frontend/dist-apk/` con nota de smoke en TR/F1.
3. Actualizar manual: distinguir URL embebida vs override; **una** clave Preferences.

## Fuera de alcance

- Nuevos procesos mobile o cambios de policy v3 salvo regresión detectada en F1.
- Modificar SPEC-101-17 v1–v3 ni reabrir tags `v1.2.x-mobile` sin decisión humana.
- Backend Forge / SQL / menú catálogo.
- iOS TestFlight / Play Store release.
- Bump SDK Framework salvo pin mínimo documentado en TR si export GEN-22 falta.

## Criterios de aceptación verificables (SPEC)

| ID | Criterio |
|----|----------|
| **CA-41-01** | Instalación **sin** override: health, login y menú usan `https://pedidosweb-paqsystems.on-forge.com/api/v1`. |
| **CA-41-02** | Actualización sobre app con override `backankas`: tras abrir versión corregida, **no** se usa `backankas` (migración/purga). |
| **CA-41-03** | Post-login native: **sin** banner naranja evaluación DevExtreme. |
| **CA-41-04** | Menú ☰: al menos **stock** + **un** segundo proceso mobile v3; tap navega in-app. |
| **CA-41-05** | Engranaje: muestra override real (GEN-22); «Restaurar URL de producción» deja URL embebida del APK. |

## Riesgos y mitigaciones

| Riesgo | Mitigación |
|--------|------------|
| Licencia DX no cubre origen WebView | Hostname Capacitor + consulta DevExpress; documentar en F1 si requiere acción comercial |
| Usuario con override lab legítimo | Lista cerrada de hosts «obsoletos»; no purgar URLs arbitrarias |
| Datos Preferences corruptos | Fallback: desinstalar / borrar datos documentado en TR |
| Build PC con `node_modules` bloqueado | Copia temp + lock documentado (operación, no SPEC funcional) |

## Trazabilidad SDD

| Paso | Artefacto | Estado |
|------|-----------|--------|
| CC | [CC #41](../../00-ControlCalidad/00-ControlCalidad-PQ.md) | Pendiente |
| **A** | Este SPEC-update | **Cerrado** 20/12/2026 |
| A1 | Revisión ambigüedad | **Cerrado** 20/12/2026 — apto con observaciones |
| B | HU-101-073 | **Cerrado** 20/12/2026 — B1 lista para TR ([PIAPEDWEB-94](https://paqsystems.atlassian.net/browse/PIAPEDWEB-94)) |
| C | TR-SPEC-101-17-cc41 | **Especificado** + **C1 apto** 20/12/2026 |
| D1 | [D1-PLAN-CC-PQ-41.md](../../04-tareas/updates/101-PedidosWeb/D1-PLAN-CC-PQ-41.md) | **Cerrado** 20/12/2026 |

## Historial

| Fecha | Evento |
|-------|--------|
| 20/12/2026 | Volcado CC #41 (G preliminar) |
| 20/12/2026 | **Parte A** — SPEC-update ampliado (alcance, decisiones, CA-41) |
| 20/12/2026 | **Parte A1** — revisión ambigüedad; apto con observaciones → Parte B |
| 20/12/2026 | **Parte B + B1** — HU-101-073 enriquecida; Jira PIAPEDWEB-94 |
| 20/12/2026 | **Parte C** — TR-SPEC-101-17-cc41 **Especificado**; Task PIAPEDWEB-95 |
| 20/12/2026 | **Parte C1** — TR apta para D1 (orden migrate antes de hydrate) |

---

## Revisión A1 — cierre (20/12/2026)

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
| 1 | Alcance | OK | Hardening APK; v1–v3 intacto; Forge URL fija por defecto |
| 2 | Actores | OK | Usuario mobile; smoke con tenant real y permisos stock + al menos un consulta |
| 3 | Flujo | OK | Bootstrap API → login tenant → shell + menú; config engranaje opcional |
| 4 | Reglas | OK | Una clave Preferences GEN-22; lista hosts obsoletos cerrada |
| 5 | Datos | OK | Solo Preferences; sin cambio BD |
| 6 | UI | Obs. | Drawer vacío por error API debe ser retry/mensaje (no silencio) — TR |
| 7 | APIs | OK | Sin contrato nuevo; misma base `/api/v1` |
| 8 | Especiales | OK | Migración instalación encima; override lab no obsoleto preservado |
| 9 | CA | OK | CA-41-01…05 testeables en dispositivo |
| 10 | Trazabilidad | OK | CC #41, PIAPEDWEB-93, HU/TR enlazadas |

### Hosts obsoletos (lista cerrada — purga override)

Si el override GEN-22 contiene **cualquiera** de estos fragmentos (case-insensitive), se elimina en migración:

1. `backankas.on-forge.com`
2. `backquentopedidosweb`
3. `backend.pedidosweb.paqsystems.com`

Cualquier otra URL guardada por el usuario **no** se purga automáticamente.

### Ambigüedades críticas

| ID | Tema | Resolución A1 |
|----|------|---------------|
| AMB-C-41-01 | Lista legacy «en TR» sin enumerar | **Cerrado:** lista § arriba es **canónica** en SPEC |
| AMB-C-41-02 | Licencia DX vs origen WebView | **Cerrado:** MUST orden `init-devextreme-license` + intentar `capacitor.config` `server.hostname` = `pedidosweb-paqsystems.on-forge.com` (host Forge, sin `/api`). Si CA-41-03 falla tras implementación, F1 documenta escalación comercial DevExpress; **no** relajar CA sin decisión humana |
| AMB-C-41-03 | ¿Dos claves Preferences coexisten? | **Cerrado:** prohibido persistir override fuera de GEN-22 tras migración; clave host solo transitoria hasta migración |

### Ambigüedades menores (TR / F1)

| ID | Tema | Resolución / propuesta A1 |
|----|------|----------------------------|
| AMB-M-41-01 | Evidencia CA-41-01 | Smoke: **Probar conexión** en engranaje + login + menú cargado; F1 puede añadir log red opcional |
| AMB-M-41-02 | CA-41-04 «segundo proceso» | Primer ítem distinto de stock **visible** en menú para usuario smoke (ej. `/consultas/deuda` si permiso); rutas permitidas = `pedidosWebMobilePolicy` v3 |
| AMB-M-41-03 | Android vs iOS | **Must** validar CA en **Android** (objeto CC); **Should** repetir en iOS antes de tag release |
| AMB-M-41-04 | Menú vacío por 401/403/red | **Must** UX GEN-07: empty/retry/loadError visible en drawer, no panel sin feedback |
| AMB-M-41-05 | `VITE_API_BASE_URL` vs `VITE_MOBILE_*` | En modo `mobile`, ambas **absolutas** y mismo host Forge; en runtime native, resolver base embebida desde **`VITE_MOBILE_API_BASE_URL`** (TR detalla orden si ambas existen) |
| AMB-M-41-06 | Nombre APK / dist-apk | TR define sufijo fecha + nota smoke; no bloquea HU |

### Decisiones A1 (20/12/2026)

| # | Tema | Decisión |
|---|------|----------|
| A1-1 | URL embebida APK | `https://pedidosweb-paqsystems.on-forge.com/api/v1` vía `VITE_MOBILE_API_BASE_URL` |
| A1-2 | Migración Preferences | Copiar legacy host → SDK; purgar solo hosts § lista obsoletos |
| A1-3 | Licencia | LCP en `.env.mobile`; build prod sin clave **falla** (ya enforced en `init-devextreme-license`) |
| A1-4 | Smoke menú | Stock + ≥1 ruta v3 en policy con permiso usuario de prueba |
| A1-5 | Código previo en repo | Fuera de A1; **D** ajusta según TR sin contradecir decisiones A/A1 |

### Supuestos detectados

- Forge productivo accesible desde red del dispositivo/emulador (10.0.2.2 no aplica salvo override dev).
- Usuario smoke en tenant con `pw_consultastock` y al menos un permiso de consulta adicional.
- Pin SDK actual exporta `readApiBaseUrlOverride` / `writeApiBaseUrlOverride` / `clearApiBaseUrlOverride`.

### Preguntas para decisión humana

Ninguna bloqueante para Parte B.

### Veredicto A1

**Apto con observaciones** — autoriza **Parte B** (enriquecer HU-101-073) y **Parte C** (TR).