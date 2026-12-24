# SPEC-101-17-update — CC PQ #45 — Capacitor carga: parámetro búsqueda remota artículos

| Campo | Valor |
|-------|--------|
| **Origen CC** | [CC #45](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-45--capacitor-carga-parámetro-búsqueda-remota-artículos) · ítem **CC45-01** |
| **SPEC base** | [SPEC-101-17-mobile-capacitor-pedidosweb.md](SPEC-101-17-mobile-capacitor-pedidosweb.md) · carga [SPEC-101-10-pantalla-carga](SPEC-101-10-pantalla-carga.md) |
| **SPEC relacionado** | [SPEC-101-10-update CC43](SPEC-101-10-update-cc-pq-43-2026-12-22-carga-articulos-catalogo-remoto.md) (web, parámetro y motor) |
| **SoT UI** | [pantalla-carga-comprobante-ui.md](../../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md) §3 (política catálogo; mobile wizard) |
| **GEN** | **GEN-22** (Capacitor / `isNativeApp()`), **GEN-10** (`articulosCargaBusquedaRemota` en `parametros-carga`), **GEN-11** (SelectBox / política búsqueda) |
| **Estado** | **Especificado** (Parte A 23/12/2026) — pendiente B/HU |
| **Revisión A1** | Pendiente |
| **Jira** | [PIAPEDWEB-110](https://paqsystems.atlassian.net/browse/PIAPEDWEB-110) |

## Enunciado canónico (host)

```text
Carga pedidos Capacitor (CC45): adoptar parámetro articulosCargaBusquedaRemota (GEN-10) con paridad
política web CC43 — reutilizar pedidosCargaCatalogoMountPolicy, useArticulosCargaDataSource y
articulosCargaLoadPolicy; no nuevo SP ni parámetro. Solo usePedidosCargaMobile + paso Artículos mobile.
SoT: CC #45 + SPEC-101-17 + SPEC-101-10-update CC43.
```

## Objetivo

Evitar **congelamiento** y desalineación con ERP en **Capacitor** cuando el tenant tiene **`ArticulosCargaBusquedaRemota = true`**, sin regresión en tenants con **precarga local** (`false`, ej. Quento/Ankas).

## Problema (síntoma CC45-01)

En native, aunque `GET /api/v1/config/parametros-carga` ya expone **`articulosCargaBusquedaRemota`**, el wizard mobile:

1. Ejecuta **`loadArticulosStock()`** incondicional al montar (`useEffect` → `fetchArticulosStockCatalogoCarga`, ~10 000 ítems).
2. Muestra **`PedidosCargaArticulosStockLoadPanel`** mientras `articulosStockPrecargaPendiente`.
3. Bloquea avance al paso **Artículos** hasta terminar la precarga.
4. Usa **`SelectBox`** con `dataSource={articulosOrdenados}` completo en `PedidosCargaMobilePage.tsx`.

Instalaciones grandes (Lacapol) repiten el escenario de freeze web (CC **#43** / **CC42-03**).

## Análisis de causa (SoT técnico — Parte A)

### Estado actual en código (diciembre 2026)

| Capa | Artefacto | Comportamiento |
|------|-----------|----------------|
| FE mobile | `usePedidosCargaMobile.ts` | `fetchParametrosCarga` ✓ en estado `parametrosCarga`; **no** lee `articulosCargaBusquedaRemota` para catálogo |
| FE mobile | `useEffect` `[loadArticulosStock]` | Precarga stock **siempre** al montar |
| FE mobile | `canAdvanceFromStep` / `articulosStockPrecargaPendiente` | Paso cliente/cabecera bloqueados por precarga |
| FE mobile | `PedidosCargaMobilePage.tsx` | Panel precarga + `SelectBox` con lista completa |
| FE web (referencia) | `PedidosCargaPage.tsx` + `pedidosCargaCatalogoMountPolicy.ts` | Ramas precarga vs remoto; `useArticulosCargaDataSource` |
| BE / API | CC43 cerrado | `articulosCargaBusquedaRemota`, `ArticuloCargaLookupService`, SP sin cambio esperado |

### Hipótesis validadas

| ID | Hipótesis | Evidencia |
|----|-----------|-----------|
| H-01 | Gap = mobile no cableó política CC43 | Web usa mount policy; mobile no |
| H-02 | Mismo parámetro alcanza; no hace falta flag mobile | CC43 + seed/SQL ya desplegables por tenant |
| H-03 | Motor FE ya existe; falta composición en wizard | Hooks/policies con tests Vitest |

### Fuera de causa (no ampliar sin acuerdo)

- Nuevo parámetro ERP, migraciones, cambios SP.
- Pivot, Excel import, admin seguridad en mobile (**80**).
- Reemplazar wizard por kardex de consultas.
- Login/tenant bootstrap (commits recientes ortogonales salvo smoke).

## Decisiones humanas (23/12/2026 — Parte A)

| Tema | Decisión |
|------|----------|
| **Fuente del flag** | `parametrosCarga.articulosCargaBusquedaRemota` (misma semántica CC43). Default FE **`false`** si `parametrosCarga === null` o campo ausente. |
| **Política mount** | **Reutilizar** `pedidosCargaCatalogoMountPolicy.ts` (no duplicar reglas en mobile). |
| **Precarga `false`** | Comportamiento actual mobile: `loadArticulosStock` al montar, precios por lista, panel bloqueante, `articulosOrdenados` en SelectBox. |
| **Remoto `true`** | **No** `loadArticulosStock` en mount; **no** `PedidosCargaArticulosStockLoadPanel`; **no** bloquear wizard por precarga stock; **no** `dataSource` con catálogo completo en combo vacío. |
| **Motor búsqueda** | **Reutilizar** `useArticulosCargaDataSource`, `articulosCargaLoadPolicy`, `articulosCargaRemoteLoad` y componentes/patrones web (`PedidosCargaArticuloSelectRemoto` o envoltorio mobile mínimo documentado en TR). |
| **Umbral / disparo** | Mismos que web: **≥4** caracteres; confirmación **Tab / Enter / flechas**; `q` servidor; `page_size` 1000. |
| **Lista de precios** | Sin lista válida: combo artículo deshabilitado (paridad web). Agregar renglón: reglas equivalentes a `shouldEnableAgregarRenglonArticulos` / CC43 modo remoto (TR detalla en mobile). |
| **Precios por lista** | Modo remoto: **no** precargar catálogo masivo de precios por lista si la política web lo deshabilita (`shouldPrecargarArticulosPreciosPorLista`); precio del ítem desde resultado búsqueda / lookup puntual. |
| **UI** | DevExtreme **SelectBox** (o variante TR) con CustomStore; i18n `pedidos.carga.*` existente; `data-testid` **`carga-mobile-step-articulos`** y familia mobile estable. |
| **CC42-03** | Esta oleada **apunta** a cerrar freeze por catálogo masivo si F1 lo confirma; si queda otra causa, TR documenta residual sin bloquear CC45-01. |
| **Backend / OpenAPI** | **Sin** cambios salvo gap documentado en A1. |

## Alcance

| Incluye | Excluye |
|---------|---------|
| `isNativeApp()` — `usePedidosCargaMobile.ts`, `PedidosCargaMobilePage.tsx` (paso Artículos + gates precarga) | Web `PedidosCargaPage` (ya CC43) |
| Reuso policies/hooks web compartidos en `frontend/src/features/pedidos/` | Nuevo endpoint o SP |
| Vitest: política mount mobile + regresión policies compartidas | `npm run build:mobile` obligatorio en A (sí en E/F1) |
| Smoke emulador/dispositivo (CA en HU/TR) | Excel, pivot, admin |

## Comportamiento objetivo (resumen)

### `articulosCargaBusquedaRemota === false` (default)

Sin cambio perceptible vs build actual: precarga stock, panel si aplica, SelectBox con catálogo local mergeado stock+precios.

### `articulosCargaBusquedaRemota === true`

```
Montaje carga mobile
  → parametros-carga (articulosCargaBusquedaRemota=true)
  → NO fetch stock 10k
  → wizard usable sin modal precarga masiva
Paso Artículos
  → SelectBox remoto (CustomStore)
  → operador escribe ≥4 chars + confirma
  → GET articulos con q + lista
  → agregar renglón con mismas reglas de negocio que web
```

## Criterios de aceptación

| ID | Criterio |
|----|----------|
| **CA-45-01** | Parámetro **false**: smoke mobile catálogo chico — precarga, selección y renglón sin regresión. |
| **CA-45-02** | Parámetro **true**: al abrir carga native **no** dispara descarga masiva stock al montar; paso Artículos usable (sin freeze prolongado). |
| **CA-45-03** | Modo remoto: umbral 4, confirmación Tab/Enter/flechas; requests con `q`; sin materializar catálogo completo al abrir combo vacío. |
| **CA-45-04** | Lista de precios en cabecera: habilitación agregar artículo alineada a web (documentado en TR). |
| **CA-45-05** | Vitest: política mount mobile + reutilización `pedidosCargaCatalogoMountPolicy` / data source (sin fork de reglas). |
| **CA-45-06** | `npm run build:mobile` + smoke en tenant **true** y **false** (o fixture documentado en F1). |

## Riesgos y mitigación

| Riesgo | Mitigación |
|--------|------------|
| Duplicar lógica web en mobile | TR obliga importar policies/hooks compartidos |
| Race parametros vs mount stock | Cargar parámetros antes de decidir precarga (orden efectos en TR) |
| SelectBox mobile distinto a web | Misma política de carga; solo presentación/wizard |
| CC42-03 solo parcialmente resuelto | F1 discrimina freeze residual |

## Dependencias

| Artefacto | Relación |
|-----------|----------|
| CC #43 / SPEC-101-10-update CC43 | Parámetro, API, motor lookup |
| CC #42 CC42-03 | Síntoma freeze Artículos (relacionado) |
| SPEC-101-17 | Mobile carga v3 wizard |
| Regla **80-mobile** | DevExtreme, exclusiones |

## Trazabilidad SDD

| Paso | Artefacto | Estado |
|------|-----------|--------|
| CC | CC #45 — CC45-01 | Registrado 23/12/2026 |
| A0 | [PIAPEDWEB-110](https://paqsystems.atlassian.net/browse/PIAPEDWEB-110) | **Cerrado** 23/12/2026 |
| **A** | Este SPEC-update | **Cerrado** 23/12/2026 |
| A1 | Revisión ambigüedad | Pendiente |
| B | HU | Pendiente |
| C | TR | Pendiente |
| D…I | Implementación / cierre | Pendiente |

## Historial

| Fecha | Parte | Nota |
|-------|-------|------|
| 23/12/2026 | **A0** | Epic PIAPEDWEB-110 |
| 23/12/2026 | **A** | SPEC-update CC45 mobile + parámetro CC43 |