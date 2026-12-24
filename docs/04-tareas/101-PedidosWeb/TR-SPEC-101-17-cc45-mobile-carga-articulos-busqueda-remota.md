# TR-SPEC-101-17 — CC #45 Capacitor carga: parámetro búsqueda remota artículos

Jira: [PIAPEDWEB-112](https://paqsystems.atlassian.net/browse/PIAPEDWEB-112)

| Campo | Valor |
|-------|--------|
| **TR origen** | CC #45 CC45-01 / SPEC-update mobile catálogo |
| **HU relacionada** | [HU-101-078-mobile-carga-articulos-busqueda-remota-cc45](../../03-historias-usuario/101-PedidosWeb/HU-101-078-mobile-carga-articulos-busqueda-remota-cc45.md) |
| **SPEC relacionada** | [SPEC-101-17-update-cc-pq-45](../../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-45-2026-12-23-mobile-carga-articulos-busqueda-remota.md) |
| **SPEC referencia web** | [SPEC-101-10-update CC43](../../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-43-2026-12-22-carga-articulos-catalogo-remoto.md) |
| **Story Jira** | [PIAPEDWEB-111](https://paqsystems.atlassian.net/browse/PIAPEDWEB-111) |
| **Épica Jira** | [PIAPEDWEB-110](https://paqsystems.atlassian.net/browse/PIAPEDWEB-110) |
| **GEN** | GEN-22, GEN-10, GEN-11 |
| **Superficie** | **mobile** (`isNativeApp()` — `usePedidosCargaMobile`, `PedidosCargaMobilePage`); web sin cambio |
| **Prioridad** | Must |
| **Estado** | **Pendiente de revisión** (23/12/2026) — D/E cerrados en rama |
| **CC** | [CC #45](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-45--capacitor-carga-parámetro-búsqueda-remota-artículos) |
| **Plan D1** | [D1-PLAN-CC-PQ-45.md](../updates/101-PedidosWeb/D1-PLAN-CC-PQ-45.md) |

Reutilizar motor web CC43 (`pedidosCargaCatalogoMountPolicy`, `useArticulosCargaDataSource`, `PedidosCargaArticuloSelectRemoto`). **Prohibido** nuevo parámetro, SP, precarga 10k en modo remoto, fork de `articulosCargaLoadPolicy`.

---

## 1) HU refinada (resumen)

| Ítem | Detalle |
|------|---------|
| Narrativa | Operador mobile carga pedidos sin freeze cuando `ArticulosCargaBusquedaRemota=true`; tenants chicos sin regresión |
| CA huella | CA-01…CA-07 ↔ HU-101-078 / SPEC CA-45-01…06 |
| Superficie | Solo wizard native; flag vía `fetchParametrosCarga` al montar hook |

---

## 2) Criterios de aceptación (verificación TR)

| HU CA | Cómo verificar (D / F1) |
|-------|-------------------------|
| CA-01 | Flag **false**: emulador/dispositivo o mock — precarga, panel si aplica, paso Artículos, agregar renglón |
| CA-02 | Flag **true**: inspección red al abrir wizard — **no** `fetchArticulosStockCatalogoCarga` / `GET …page_size=10000` en mount; sin panel bloqueante 10k |
| CA-03 | Flag true: paso Artículos, abrir combo vacío — UI responde; sin materializar catálogo completo |
| CA-04 | Flag true: lista inválida → combo disabled; ≥4 chars + Enter/Tab/flechas → `q` en API; agregar según RN-11 |
| CA-05 | Vitest `usePedidosCargaMobile` (nuevo) o policy: flag true → spy stock load **no** llamado en mount |
| CA-06 | `npm run build:mobile` + smoke tenant true/false |
| CA-07 | Hint `pedidos.carga.articulosBusquedaRemotaHint` visible en remoto (5 locales ya en host) |

**Smoke Must:** tenant con flag **true** (Lacapol o demo con SQL). **Must regresión:** flag **false** (Quento/demo default).

---

## 3) Reglas de negocio (implementación)

| ID | Implementación |
|----|----------------|
| RN-01 | Estado `parametrosCargaLoaded` (o equivalente): **no** `loadArticulosStock` hasta resolver `fetchParametrosCarga` (éxito → flag; catch → `parametrosCarga` null, flag efectivo **false**) |
| RN-02 | `busquedaRemota = parametrosCarga?.articulosCargaBusquedaRemota === true` |
| RN-03 | `false` → rama actual: `useEffect` precarga stock; precios por lista; `articulosOrdenados`; panel precarga |
| RN-04 | `true` → `shouldPrecargarArticulosStockEnMount(false)` → **no** efecto precarga stock; `shouldMostrarPanelPrecargaStock` → **no** panel; `shouldPrecargarArticulosPreciosPorLista` → **no** efecto precarga precios masiva |
| RN-05 | `canAdvanceFromStep('cliente')` y disables cliente/cabecera: usar `shouldBloquearClientePorPrecargaStock(flag, articulosStockPrecargaPendiente)` en lugar de `articulosStockPrecargaPendiente` pelado |
| RN-06 | Flag leído solo al montar del hook (sin live reload GEN-10) |
| RN-07 | `listaPrecios` válida = misma regla que web (`Number(lista) > 0`) |
| RN-08 | Política búsqueda: **solo** vía `useArticulosCargaDataSource` / `articulosCargaLoadPolicy` |
| RN-09 | Agregar: `agregarDisabled={!articuloSeleccionado \|\| !articuloSeleccionadoData}` con `articuloSeleccionadoData` remoto/precarga como web |
| RN-10 | `readOnly`: paso Artículos sin fila agregar (actual); precarga políticas respetan `readOnly` en precios lista |

### Rama FE mobile (C1 — obligatorio)

**Montar componentes hermanos en paso Artículos** (mismo patrón TR CC43):

| UI | Cuándo | Implementación |
|----|--------|----------------|
| Precarga | `!busquedaRemota` | `SelectBox` actual + `carga.articulosOrdenados` (o `PedidosCargaArticuloSelectPrecarga` si TR extrae) |
| Remoto | `busquedaRemota` | `PedidosCargaArticuloSelectRemoto` con props alineadas a web + `onAgregar={handleAgregarArticulo}` |

```text
// PedidosCargaMobilePage — paso articulos (pseudo)
const listaValida = … // desde hook, misma lógica web
const codLista = Number(carga.cabecera?.listaPrecios);

busquedaRemota
  ? <PedidosCargaArticuloSelectRemoto
      listaPrecios={carga.cabecera?.listaPrecios ?? null}
      listaPreciosValida={listaValida}
      articuloSeleccionado={…}
      onArticuloSeleccionadoChange={…}
      onArticuloDataChange={setArticuloSeleccionadoDataRemoto}  // nuevo estado hook
      onAgregar={carga.handleAgregarArticulo}
      agregarDisabled={!sel \|\| !data}
      articuloSelectTestId="carga-mobile-articulo"   // prop opcional §6.2
      agregarTestId="carga-mobile-agregar-articulo"
      t={t}
    />
  : <SelectBox precarga actual …>
```

**Hook mobile — secuencia mount (C1):**

```text
1. useEffect: fetchParametrosCarga → setParametrosCarga; setParametrosReady(true)
2. useEffect([parametrosReady, busquedaRemota]):
     if (!parametrosReady) return;
     if (shouldPrecargarArticulosStockEnMount(flag)) void loadArticulosStock();
3. useEffect lista precios:
     if (!parametrosReady) return;
     if (!shouldPrecargarArticulosPreciosPorLista(flag, readOnly)) return;
     … loadArticulosPrecios actual …
```

**Prohibido:** `useEffect(() => { void loadArticulosStock(); }, [])` incondicional.

### Estado artículo remoto en hook

- Añadir `articuloSeleccionadoDataRemoto: ArticuloOption | null` (mirror web).
- `handleAgregarArticulo` usa `articuloSeleccionadoData` unificado (`busquedaRemota ? remoto : precarga lookup en articulosOrdenados`).

---

## 4) Impacto en datos

**N/A** — backend CC43 ya desplegado. Opcional operación: SQL tenant `alter-pq-pedidosweb-articulos-carga-busqueda-remota.sql` (no parte de D salvo pedido ops).

---

## 5) Contratos de API

Sin delta. Consumir campo existente:

| GET | `/api/v1/config/parametros-carga` | `articulosCargaBusquedaRemota`: boolean |
| GET | `/api/v1/articulos` | Remoto: `q`, `lista_precios`, `page_size` ≤ 1000 |

---

## 6) Cambios por capa

### 6.1 Backend

**Sin cambios** en esta TR.

### 6.2 Frontend

| Archivo | Cambio |
|---------|--------|
| `usePedidosCargaMobile.ts` | `parametrosReady`; gating precarga; policies; `busquedaRemota`; `bloqueoCliente` / panel; estado data remoto; export `busquedaRemota`, `listaPreciosValida` si hace falta page |
| `PedidosCargaMobilePage.tsx` | Rama remoto/precarga paso Artículos; panel `shouldMostrarPanelPrecargaStock`; disables cliente con policy |
| `PedidosCargaArticuloSelectRemoto.tsx` | **Opcional mínimo:** props `articuloSelectTestId`, `agregarTestId`, `refreshTestId` (default testids web) para mobile sin duplicar layout |
| `pedidosCargaCatalogoMountPolicy.ts` | **Sin cambio** (reimport) |
| `usePedidosCargaMobile.test.ts` | **Nuevo** — mock API parametros + assert no stock load si true |
| `pedidosCargaCatalogoMountPolicy.test.ts` | Ya existe; mantener verde |

**No tocar:** `PedidosCargaPage.tsx` web salvo refactor compartido acordado en PR (evitar scope creep).

### 6.3 i18n / testid

| testid | Uso |
|--------|-----|
| `carga-mobile-step-articulos` | Wrapper paso (existente) |
| `carga-mobile-articulo` | Select artículo mobile (remoto + precarga) |
| `carga-mobile-agregar-articulo` | Botón agregar mobile |
| `articulo-select` | Permitido en remoto si no se pasa override (E2E web); mobile **prefiere** `carga-mobile-articulo` |

i18n: reutilizar `pedidos.carga.articulosBusquedaRemotaHint` (CC43, 5 locales).

---

## 7) Plan de tareas (D1 / D)

| # | Tarea | DoD |
|---|--------|-----|
| T1 | Hook: parametrosReady + gating stock/precios | §3 secuencia; sin mount incondicional |
| T2 | Policies en gates y panel | Cliente/cabecera/panel usan helpers mount |
| T3 | Estado `articuloSeleccionadoDataRemoto` + agregar | Paridad web |
| T4 | `PedidosCargaMobilePage` rama remoto | `PedidosCargaArticuloSelectRemoto` montado |
| T5 | Props testid opcionales en Remoto | Mobile testids estables |
| T6 | Vitest hook mobile | CA-05 |
| T7 | `npm run build:mobile` | Sin error |
| T8 | Smoke emulador true/false | CA-06 F1 |

**Rollback:** parámetro `false` en tenant → comportamiento legacy.

---

## 8) Pruebas (E)

| Tipo | Comando |
|------|---------|
| Vitest policy | `cd frontend && npm test -- pedidosCargaCatalogoMountPolicy` |
| Vitest hook | `npm test -- usePedidosCargaMobile` |
| Vitest remote (regresión) | `npm test -- articulosCargaLoadPolicy articulosCargaRemoteLoad` |
| Build mobile | `npm run build:mobile` |
| Manual | Lacapol o demo `Valor_Bool=1`; regresión demo false |

**Prohibido:** bootstrap destructivo BD.

---

## 9) Trazabilidad HU ↔ TR

| HU CA | TR sección |
|-------|------------|
| CA-01 | §3 RN-03, T4 rama false |
| CA-02 | §3 RN-01/04, T1 |
| CA-03 | §3 rama remoto, §2 |
| CA-04 | §3 RN-07/08/09, T4 |
| CA-05 | §8 Vitest |
| CA-06 | §7 T7–T8 |
| CA-07 | §6.3 hint |

---

## 10) Checklist Parte C

- [x] TR ⊆ HU ⊆ SPEC
- [x] Sin API/BD nueva
- [x] Plan D T1…T8
- [x] Tests §8 definidos
- [x] **C1** — 23/12/2026

---

## 11) Revisión C1 (ambigüedad)

| Campo | Valor |
|-------|--------|
| Skill | `tr-ambiguity-review` |
| Entradas | Esta TR + HU-101-078 + SPEC CC45 |
| Referencia código | `usePedidosCargaMobile.ts` L308–369, `PedidosCargaMobilePage.tsx` L295–362 |

### Resultado general

**Apto con observaciones.** Dos implementadores convergen en policies + `PedidosCargaArticuloSelectRemoto`; sin backend.

### Críticas

*Ninguna.*

### Menores

| ID | Tema | Nota |
|----|------|------|
| O-01 | Layout mobile remoto | `PedidosCargaArticuloSelectRemoto` incluye refresh web; TR acepta fila en wizard o CSS `pedidosCargaMobilePage__articuloRow` — no ocultar refresh sin decisión F1 |
| O-02 | `SelectBox` DX vs `SelectBoxDx` en precarga | Mantener control actual en rama false; remoto usa `SelectBoxDx` vía componente web |
| O-03 | CC42-03 | Si freeze persiste, F1 documenta causa no catálogo |
| O-04 | CA-02 smoke | Cualitativo «sin freeze prolongado» — dispositivo real en F1 |

### Veredicto C1

| Campo | Valor |
|-------|--------|
| **Apto para D1/D** | **Sí** |
| Epic → **Especificado** | Tras C1 (todas TR de epic activas) |

---

## Historial

| Fecha | Parte | Nota |
|-------|-------|------|
| 23/12/2026 | **C** | TR CC45 mobile |
| 23/12/2026 | **C1** | Apto con observaciones |
| 23/12/2026 | **D** | Hook mobile + página + Remoto testids |
| 23/12/2026 | **E** | Vitest catalogoMount + policy |

---

## 12) Cierre D (23/12/2026)

| Ítem | Entregable |
|------|------------|
| T1–T3 | `usePedidosCargaMobile.ts`: `parametrosCargaReady`, policies, `busquedaRemota`, data remoto |
| T4 | `PedidosCargaMobilePage.tsx`: rama `PedidosCargaArticuloSelectRemoto` |
| T5 | `PedidosCargaArticuloSelectRemoto.tsx`: props testid opcionales |
| T6 | `usePedidosCargaMobile.catalogoMount.test.ts` |

## 13) Cierre E (23/12/2026)

| Prueba | Comando | Resultado |
|--------|---------|-----------|
| Vitest CC45 | `npm test -- usePedidosCargaMobile.catalogoMount pedidosCargaCatalogoMountPolicy` | **6/6 OK** |
| E2E profundo CC45 | `npm run test:e2e:cc45` (Vite en `3010` o `PLAYWRIGHT_SKIP_WEBSERVER=1`) | **2/2 OK** (precarga + remoto) |
| build:mobile | Pendiente F1 / CI local | — |