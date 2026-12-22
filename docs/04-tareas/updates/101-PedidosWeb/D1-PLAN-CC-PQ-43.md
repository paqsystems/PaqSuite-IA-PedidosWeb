# Plan de implementación — TR-SPEC-101-10-cc43 (CC PQ #43)

| Campo | Valor |
|-------|--------|
| **TR** | [TR-SPEC-101-10-cc43-carga-articulos-busqueda-remota.md](../../101-PedidosWeb/TR-SPEC-101-10-cc43-carga-articulos-busqueda-remota.md) |
| **HU** | [HU-101-076-carga-articulos-busqueda-remota-cc43.md](../../../03-historias-usuario/101-PedidosWeb/HU-101-076-carga-articulos-busqueda-remota-cc43.md) |
| **SPEC** | [SPEC-101-10-update-cc-pq-43](../../../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-43-2026-12-22-carga-articulos-catalogo-remoto.md) |
| **Jira** | [PIAPEDWEB-105](https://paqsystems.atlassian.net/browse/PIAPEDWEB-105) · Epic [PIAPEDWEB-103](https://paqsystems.atlassian.net/browse/PIAPEDWEB-103) |
| **Tipo TR / superficie** | **web** (`PedidosCargaPage`); mobile **excluido** |
| **Precondición** | C1 apto (22/12/2026) |
| **Estado D1** | **Cerrado** 22/12/2026 |
| **Método** | Skill `ai-planning-mode` |

---

## Alcance entendido

Parámetro **`ArticulosCargaBusquedaRemota`** (default `false`) elige entre:

1. **Precarga local** — comportamiento actual (`loadArticulosStock`, merge precios, `SelectBox` con `items`, modal `PedidosCargaArticulosStockLoadPanel`, búsqueda DX local).
2. **Búsqueda remota** — sin precarga 10 000; subcomponente con `useArticulosCargaDataSource`; `q` ≥ 4 chars + Enter/Tab/flechas; refresh repite última `q`.

**Punto crítico C1:** dos subcomponentes hermanos (`Precarga` / `Remoto`); guards en `useEffect` de stock/precios masivos; refresh vía callback del remoto; default FE `articulosCargaBusquedaRemota: false` si falta en API.

**Fuera de D:** `PedidosCargaMobilePage`, CC42-03, Excel/asistente, cambios SP, bootstrap destructivo.

**Estado código (pre-D):** Hook remoto + tests existen; `PedidosCargaPage` siempre precarga (`useEffect` L613–615, L617–629) y combo fijo precarga (L1574–1607).

---

## Fuentes leídas

- SPEC / HU / TR CC43 (A → C1)
- `PedidosCargaPage.tsx` (precarga, disabled, panel, refresh)
- `useArticulosCargaDataSource.ts`, `articulosCargaLoadPolicy.ts`, `articulosCargaRemoteLoad.ts`
- `comprobanteApi.ts` (`ParametrosCarga`, `fetchParametrosCarga`, `searchArticulos`)
- `PedidosWebParameterService.php`, `ParametrosCargaService.php`
- Seed `PQ_PARAMETROS_GRAL.PedidosWeb.seed.json` (patrón `CargaUnidadesVenta`)
- Tests: `articulosCargaLoadPolicy.test.ts`, `articulosCargaRemoteLoad.test.ts`, `ParametrosCargaServiceTest.php`

---

## Impacto esperado

### Base de datos

| Artefacto | Acción |
|-----------|--------|
| `PQ_parametros_gral` | Nueva fila vía **seed** + `installation:update` (GEN-34) |
| Migraciones Laravel | **Ninguna** nueva |

### Backend

| Archivo | Acción D |
|---------|----------|
| `PedidosWebParameterService.php` | `getArticulosCargaBusquedaRemota()` |
| `ParametrosCargaService.php` | Clave `articulosCargaBusquedaRemota` en `forUser` |
| `OpenApiGetsSchemas.php` | Propiedad boolean en `ParametrosCargaResultado` |
| `docs/backend/seed/.../PQ_PARAMETROS_GRAL.PedidosWeb.seed.json` | Fila `ArticulosCargaBusquedaRemota` |
| `PedidosWebParameterServiceTest.php` | Casos default / true |
| `ParametrosCargaServiceTest.php` | Assert campo en resultado |

**No tocar:** `ArticuloCargaLookupService`, controllers salvo tipado OpenAPI indirecto.

### Frontend — web

| Archivo | Acción D |
|---------|----------|
| `comprobanteApi.ts` | Tipo + `articulosCargaBusquedaRemota ?? false` en `fetchParametrosCarga` |
| `PedidosCargaArticuloSelectPrecarga.tsx` | **Nuevo** — extract JSX/logic actual combo + refresh stock |
| `PedidosCargaArticuloSelectRemoto.tsx` | **Nuevo** — hook + `lazySelectBoxOptions` + refresh callback + agregar |
| `PedidosCargaPage.tsx` | `busquedaRemota`; guard effects L613–629; switch subcomponentes; panel/modal solo precarga; cliente `disabled` sin `articulosStockPrecargaPendiente` en remoto |
| `locales/*.json` (5) | `pedidos.carga.articulosBusquedaRemotaHint` (+ opcional `…SinResultados`) |

**No tocar:** `useArticulosCargaDataSource` salvo export opcional `reloadLastSearch` si simplifica refresh (preferir callback interno al subcomponente).

### Frontend — mobile

**Ninguno** (no leer flag en `PedidosCargaMobilePage` en esta oleada).

### Tests (E — planificado)

| Capa | Comando |
|------|---------|
| Vitest | `npm test -- articulosCargaLoadPolicy articulosCargaRemoteLoad` |
| Vitest nuevo | `PedidosCargaArticuloSelectRemoto.test.tsx` o test de guards en page con mocks |
| PHPUnit | `php artisan test --filter PedidosWebParameterServiceTest` + `ParametrosCargaServiceTest` |
| OpenAPI | `OpenApiDocumentationTest` (parametros-carga) |
| Build | `npm run build` |
| Manual | Lacapol flag true; Quento/Ankas default |

### Documentación

- PR: nota deploy seed / `installation:update` para Lacapol
- TR § cierre D (post-implementación)
- Sin cambio SoT producto (ya §3.0 en SPEC A)

### DevOps

- Lacapol: activar parámetro tras deploy; no incluir en commit automático de `.env` compartido

---

## Riesgos y mitigaciones

| Riesgo | Mitigación |
|--------|------------|
| Rules of Hooks | Subcomponentes Precarga/Remoto (C1) |
| `loadArticulosPrecios` sigue en remoto | Guard `if (!busquedaRemota)` en effect lista precios |
| Editar comprobante con renglones | `actualizarPreciosRenglonesPorLista` sin cambio |
| Backend desplegado antes que FE | Default `false` en mapper FE |
| `npm test` sin preflight | Ejecutar `scripts/dev/preflight-frontend.ps1` antes de E |
| BD Ankas_del_sur | Solo INSERT seed vía update; **no** bootstrap destructivo |

---

## Orden de implementación (D)

Alineado TR §7 **T1…T10**. Backend antes de FE flag; subcomponentes antes de borrar lógica inline.

| Paso | TR | Entregable | DoD |
|------|-----|------------|-----|
| **1** | T1 | Seed JSON + `getArticulosCargaBusquedaRemota` | Getter unit test |
| **2** | T2 | `ParametrosCargaService` + OpenAPI schema | PHPUnit + schema property |
| **3** | T3 | Tests BE completos | Filtros verdes |
| **4** | T4 | `ParametrosCarga` FE + default en fetch | TS compile |
| **5** | T5a | Guards `useEffect` stock/precios + panel solo precarga | Flag true → no mount load stock |
| **5b** | T5b | `PedidosCargaArticuloSelectRemoto` + Precarga extract | Combo remoto con hook |
| **5c** | T5c | Wire page + cliente disabled remoto | Smoke manual mínimo |
| **6** | T6 | Refresh remoto + `puedeAgregar` + lista change | CA-10/11 manual o test |
| **7** | T7 | i18n 5 locales | CA-09 |
| **8** | T8 | Vitest mount/guard test | CA-02/05 |
| **9** | T9 | Smoke PQ | CA-01/06 F1 prep |
| **10** | T10 | `npm run build` | CI local |

### Detalle guards (paso 5a)

```text
const busquedaRemota = parametrosCarga?.articulosCargaBusquedaRemota === true;

useEffect(() => {
  if (busquedaRemota) return;
  void loadArticulosStock();
}, [busquedaRemota, loadArticulosStock]);

useEffect(() => {
  if (busquedaRemota || readOnly) { ...clear precios; return; }
  void loadArticulosPrecios({ listaPrecios: codLista });
}, [busquedaRemota, cabecera?.listaPrecios, ...]);
```

`articulosStockPrecargaPendiente` → forzar `false` cuando `busquedaRemota` (panel `visible={!busquedaRemota && articulosStockPrecargaPendiente}`).

### Detalle remoto (paso 5b)

- Props: `listaPrecios`, `onAgregar`, `articuloSeleccionado` state lift o callback `onSelectedArticulo`.
- `SelectBoxDx`: `dataSource`, spread `lazySelectBoxOptions`, `placeholder={t('pedidos.carga.articulosBusquedaRemotaHint')}`.
- Refresh: `onClick` → función interna que llama reload última búsqueda.

---

## Estrategia de tests (E — no ejecutar en D1)

| CA | Prueba |
|----|--------|
| CA-01 | E2E/smoke default false |
| CA-02 | Vitest guard o DevTools checklist |
| CA-03–04 | Manual / hook tests |
| CA-05 | Vitest política + remote load |
| CA-06 | Lacapol manual |
| CA-07 | Inspección ítem vs API |
| CA-08 | PHPUnit + OpenAPI |
| CA-09 | i18n switch FR |
| CA-10–11 | Manual o test remoto component |

---

## Dudas / bloqueos

| ID | Tema | Resolución D1 |
|----|------|----------------|
| — | Ninguna bloqueante | C1 cerró subcomponentes y precios lista |
| OBS-D1-01 | Nombre archivos subcomponentes | `PedidosCargaArticuloSelectPrecarga` / `Remoto` en `features/pedidos/components/` |
| OBS-D1-02 | `composer openapi` | Ejecutar solo si CI falla por schema drift |

---

## Confirmación de alcance

- **Sin cambio funcional fuera de SPEC/HU/TR:** **Sí**
- **Sin mobile / SP / motor búsqueda nuevo:** **Sí**
- **Implementación autorizada post-C1:** **Sí**

---

## Checklist D1

- [x] SPEC + HU + TR + C1 leídos
- [x] `PedidosCargaPage` + hooks inspeccionados
- [x] Orden T1…T10 y riesgos documentados
- [x] Tests E planificados
- [x] Sin edición de código productivo en este paso

**Siguiente:** Parte **D** (implementar según tabla). Jira TR → **Implementando** tras iniciar D.