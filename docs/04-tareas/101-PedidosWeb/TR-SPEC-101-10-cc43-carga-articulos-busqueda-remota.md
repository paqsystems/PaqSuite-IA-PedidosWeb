# TR-SPEC-101-10 — CC #43 Carga pedidos: catálogo precarga vs búsqueda remota

Jira: [PIAPEDWEB-105](https://paqsystems.atlassian.net/browse/PIAPEDWEB-105)

| Campo | Valor |
|-------|--------|
| **TR origen** | CC #43 CC43-01 / SPEC-update catálogo artículos |
| **HU relacionada** | [HU-101-076-carga-articulos-busqueda-remota-cc43](../../03-historias-usuario/101-PedidosWeb/HU-101-076-carga-articulos-busqueda-remota-cc43.md) |
| **SPEC relacionada** | [SPEC-101-10-update-cc-pq-43](../../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-43-2026-12-22-carga-articulos-catalogo-remota.md) |
| **Story Jira** | [PIAPEDWEB-104](https://paqsystems.atlassian.net/browse/PIAPEDWEB-104) |
| **Épica Jira** | [PIAPEDWEB-103](https://paqsystems.atlassian.net/browse/PIAPEDWEB-103) |
| **GEN** | GEN-10, GEN-11 |
| **Superficie** | **web** (`PedidosCargaPage`); mobile **excluido** (CC42-03) |
| **Prioridad** | Must |
| **Estado** | **Finalizado** (22/12/2026) — E / F1 / F / I cerrados |
| **F1** | [F1-VERIFICACION-CC-PQ-43](F1-VERIFICACION-CC-PQ-43-carga-articulos-busqueda-remota.md) |
| **F** | [F-CC-PQ-43-cierre-formal](F-CC-PQ-43-cierre-formal.md) |
| **Plan D1** | [D1-PLAN-CC-PQ-43.md](../updates/101-PedidosWeb/D1-PLAN-CC-PQ-43.md) — **cerrado** 22/12/2026 |
| **CC** | [CC #43](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-43--carga-pedidos-catálogo-artículos-congelamiento-web) |

Adoptar **GEN-10** (parámetro `ArticulosCargaBusquedaRemota`) y cablear **GEN-11** `SelectBoxDx` con `useArticulosCargaDataSource` existente. **Prohibido** nuevo motor de búsqueda, precarga 10 000 en modo remoto, cambio de contrato SP `ArticuloCargaLookupService`, bootstrap destructivo.

---

## 1) HU refinada (resumen)

| Ítem | Detalle |
|------|---------|
| Narrativa | Operador web carga pedidos sin freeze en catálogos grandes; instalaciones pequeñas sin regresión |
| CA huella | CA-01…CA-11 ↔ HU-101-076 / SPEC CA-43-01…09 + extensiones B1 |
| Superficie | Solo web; flag leído al montar vía `fetchParametrosCarga` |

---

## 2) Criterios de aceptación (verificación TR)

| HU CA | Cómo verificar (D / F1) |
|-------|-------------------------|
| CA-01 | Tenant con flag **false** (default): abrir carga → modal stock, precarga, combo local, agregar renglón (E2E existente o smoke manual Quento/Ankas) |
| CA-02 | Flag **true**: DevTools red al montar — **ausencia** de `GET /articulos?...page_size=10000` con `q` vacío (y sin par stock+precios masivo equivalente) |
| CA-03 | Flag true: abrir `articulo-select` sin buscar — DOM sin miles de `option`; página usable |
| CA-04 | Flag true: Enter con 3 chars → sin request; Enter/Tab/flechas con ≥4 → URL con `q=` y `page_size` ≤ 1000 y `lista_precios` |
| CA-05 | `npm test` — `articulosCargaLoadPolicy`, `articulosCargaRemoteLoad` (existentes) verdes; test nuevo que mockea página sin burst |
| CA-06 | Lacapol flag true (o staging): búsqueda → selección → Agregar |
| CA-07 | Comparar línea ítem §3.2 SoT con payload API del ítem elegido (disponible/precio) |
| CA-08 | ABM parámetros muestra clave; `GET /config/parametros-carga` incluye `articulosCargaBusquedaRemota`; OpenAPI test verde |
| CA-09 | Cambiar idioma FR/EN: hint visible; `data-testid` sin rotura |
| CA-10 | Tras búsqueda OK, `articulosRefresh` → nueva request misma `q` |
| CA-11 | Mock API 1 ítem para `q` → auto-selección en combobox |

**Smoke Must:** Lacapol (o tenant grande con flag true). **Must regresión:** instalación default false (dev Quento/Ankas).

---

## 3) Reglas de negocio (implementación)

| ID | Implementación |
|----|----------------|
| RN-01 | `articulosCargaBusquedaRemota === false` → rama actual `PedidosCargaPage` (precarga, merge, items array, búsqueda local) |
| RN-02 | `true` → **no** llamar `loadArticulosStock` ni precarga masiva en mount; **no** `fetchArticulosPreciosCatalogoCarga` con `page_size=10000` al montar **ni al cambiar lista** (C1: precios del combo vienen en cada `searchArticulos(q,…)`; renglones existentes siguen `actualizarPreciosRenglonesPorLista`) |
| RN-03 | `true` → **no** montar bloqueo modal `PedidosCargaArticulosStockLoadPanel` por catálogo vacío; cliente habilitado según reglas cabecera actuales (sin esperar stock masivo) |
| RN-04 | `true` → `articulosRefresh`: si `lastLoadedSearchRef` del hook tiene valor, re-disparar búsqueda (reutilizar handler del hook o `dataSource.reload()` con misma política); `false` → `loadArticulosStock({ force: true })` sin cambio |
| RN-05 | Remoto: `loadArticulosCargaRemote` / `searchArticulos(q, lista, 1000)` — **no** pasar `solo_catalogo: true` |
| RN-06 | Flag desde `parametrosCarga` cargado en mount (`fetchParametrosCarga`); sin suscripción live a GEN-10 |
| RN-07 | Cambio `listaPrecios` cabecera: hook ya resetea en `useEffect([listaPrecios])`; página debe pasar lista actualizada al hook |
| RN-08 | Política en `articulosCargaLoadPolicy` + `useArticulosCargaDataSource` — **no** duplicar umbral 4 ni teclas |
| RN-09 | `tryAutoSelectSingleMatch` en hook — mantener |
| RN-10 | Sin lista válida: `dataSource` null / combo disabled (hook actual) |
| RN-11 | `puedeAgregarArticulo` (o equivalente): remoto → `listaPrecios` + no `isLoading` remoto; **no** exigir `articulosPreciosListos` cuando flag true |

### Rama FE (decisión de cableado — C1)

**Obligatorio (C1):** dos componentes hermanos montados desde `PedidosCargaPage` — **prohibido** llamar `useArticulosCargaDataSource` dentro de un `if (busquedaRemota)` en el mismo cuerpo del page.

| Componente | Cuándo renderiza | Hook / datos |
|------------|------------------|--------------|
| `PedidosCargaArticuloSelectPrecarga` (nombre TR; puede ser inline extract) | `busquedaRemota === false` | Sin hook remoto; `items={articulosOrdenados}` actual |
| `PedidosCargaArticuloSelectRemoto` | `busquedaRemota === true` | `useArticulosCargaDataSource(listaPrecios)` + exports refresh |

```text
const busquedaRemota = parametrosCarga?.articulosCargaBusquedaRemota === true;

return busquedaRemota
  ? <PedidosCargaArticuloSelectRemoto listaPrecios={...} onAgregar={...} t={t} />
  : <PedidosCargaArticuloSelectPrecarga ...props actuales />;
```

- Placeholder remoto: **`pedidos.carga.articulosBusquedaRemotaHint`** (sustituye `articuloPlaceholder` solo en remoto).
- Default FE si API aún no expone el campo (deploy parcial): **`articulosCargaBusquedaRemota: false`** al mapear `fetchParametrosCarga`.

### C1 — refresh remoto (contrato hook)

Exponer desde el subcomponente remoto (o ampliar `useArticulosCargaDataSource`) un callback **`onRefreshRequest`** cableado al botón `articulosRefresh`: re-ejecuta búsqueda con **última `q` confirmada** (equivalente a `dataSource.reload()` con `pendingExplicitSearchRef` / `lastLoadedSearchRef` internos). **No** leer refs del hook desde el page padre.

---

## 4) Impacto en datos

| Artefacto | Cambio |
|-----------|--------|
| `PQ_parametros_gral` | Nueva fila seed `ArticulosCargaBusquedaRemota` `tipoValor=B`, `valorBool=false` |
| SP negocio | **Sin cambio** |
| Migraciones Laravel | **Sin nueva migration** si el catálogo se despliega vía GEN-34 seed/update |

Deploy: `paqsuite:installation:update` (o script host) para insertar parámetro en ambientes existentes; documentar en PR.

---

## 5) Contratos de API

| Método | Path | Delta |
|--------|------|-------|
| GET | `/api/v1/config/parametros-carga` | Campo **`articulosCargaBusquedaRemota`**: boolean |
| GET | `/api/v1/articulos` | Sin cambio OpenAPI; remoto usa `q`, `lista_precios`, `page_size` ≤ 1000 |

Envelope GEN-20 sin cambio. PHPUnit `OpenApiDocumentationTest` debe incluir propiedad en schema.

---

## 6) Cambios por capa

### 6.1 Backend

| Archivo | Cambio |
|---------|--------|
| `PedidosWebParameterService.php` | `getArticulosCargaBusquedaRemota(): bool` → `getBool('ArticulosCargaBusquedaRemota', false)` |
| `ParametrosCargaService.php` | `'articulosCargaBusquedaRemota' => $this->parameterService->getArticulosCargaBusquedaRemota()` |
| `OpenApiGetsSchemas.php` | Propiedad en `ParametrosCargaResultado` |
| `docs/backend/seed/.../PQ_PARAMETROS_GRAL.PedidosWeb.seed.json` | Fila booleana caption/tooltip ES |
| `PedidosWebParameterServiceTest.php` | Test default false + config true |
| `ParametrosCargaServiceTest.php` | Assert clave en array `forUser` |

### 6.2 Frontend

| Archivo | Cambio |
|---------|--------|
| `comprobanteApi.ts` | `ParametrosCarga.articulosCargaBusquedaRemota: boolean` |
| `PedidosCargaPage.tsx` | Rama flag; condicionar mount precarga, modal, disabled agregar, refresh, props SelectBox |
| `useArticulosCargaDataSource.ts` | Sin cambio funcional salvo export menor si hace falta `reloadLastSearch` para refresh (preferir API existente) |
| Tests Vitest existentes | Mantener verdes |
| `PedidosCargaPage` test nuevo o extendido | Mock `fetchParametrosCarga` true → spy `fetchArticulosStockCatalogoCarga` **no** llamado |

**No tocar:** `ArticuloCargaLookupService`, SP, rutas `articulos` controller salvo documentación.

### 6.3 i18n / testid

| Clave propuesta | Uso |
|-----------------|-----|
| `pedidos.carga.articulosBusquedaRemotaHint` | Placeholder o hint bajo combo en modo remoto (≥4 caracteres, Enter/Tab/flechas) |
| `pedidos.carga.articulosBusquedaRemotaSinResultados` | Opcional — lista vacía post-búsqueda (CA-09; si no se usa `noDataText` DX) |

5 locales: `es.json`, `en.json`, `pt.json`, `fr.json`, `it.json` (patrón plano host).

Mantener: `articulo-select`, `articulosRefresh`, `articulos-cargando` (solo precarga).

---

## 7) Plan de tareas (D1 / D)

| # | Tarea | DoD |
|---|--------|-----|
| T1 | Seed + getter backend | Fila en seed JSON; `getArticulosCargaBusquedaRemota` |
| T2 | API + OpenAPI | `ParametrosCargaService`; schema; `composer` openapi si el host lo exige en CI |
| T3 | Tests PHPUnit T1–T2 | `PedidosWebParameterServiceTest` + assert en `ParametrosCargaServiceTest` |
| T4 | Tipo FE + lectura flag | `ParametrosCarga` extendido; sin cambio envelope parser |
| T5 | Rama remota en página | Hook cableado; sin precarga mount; modal off |
| T6 | Agregar + refresh + lista | RN-04, RN-07, RN-11 |
| T7 | i18n 5 locales | CA-09 |
| T8 | Vitest política + test mount remoto | CA-02/05 |
| T9 | Smoke manual Lacapol + regresión small catalog | CA-01/06 F1 |
| T10 | `npm run build` frontend | Sin error |

**Rollback:** parámetro en `false` o quitar fila → comportamiento legacy (CA-01).

---

## 8) Pruebas (E)

| Tipo | Comando / alcance |
|------|-------------------|
| Vitest política | `cd frontend && npm test -- articulosCargaLoadPolicy articulosCargaRemoteLoad` |
| Vitest página (nuevo) | Mock parametros + spy APIs catálogo masivo |
| PHPUnit | `cd backend && php artisan test --filter ParametrosCargaServiceTest` y `PedidosWebParameterServiceTest` |
| OpenAPI | `ParametrosCarga` en `OpenApiDocumentationTest` |
| E2E | Reutilizar flujo carga con mock de parámetros si existe; no obligatorio catálogo 8k en CI |
| Manual | CA-06 Lacapol; CA-01 tenant default |

**Prohibido:** `paqsuite:bootstrap-pedidosweb-dev` / DROP en BD compartida.

---

## 9) Trazabilidad HU ↔ TR

| HU CA | TR sección |
|-------|------------|
| CA-01 | §3 RN-01, §7 T5 rama false |
| CA-02 | §3 RN-02, §8 Vitest mount |
| CA-03 | §3 rama remota, §2 |
| CA-04 | §3 RN-08, §6.2 hook |
| CA-05 | §8 Vitest |
| CA-06 | §2 smoke |
| CA-07 | §3 RN-05, §5 |
| CA-08 | §4, §6.1 T1–T3 |
| CA-09 | §6.3 T7 |
| CA-10 | §3 RN-04, T6 |
| CA-11 | §3 RN-09 |

---

## 10) Checklist Parte C

- [x] TR ⊆ HU ⊆ SPEC
- [x] APIs acotadas (delta parametros-carga)
- [x] Plan D T1…T10
- [x] Tests §8 definidos
- [x] **C1** revisión ambigüedad — 22/12/2026

---

## 11) Informe C1 (22/12/2026)

### Resultado general

| Campo | Valor |
|-------|--------|
| **Método** | Skill `tr-ambiguity-review` |
| **Veredicto** | **Apto con observaciones** |
| **Puede pasar a D1/D** | **Sí** |
| **Bloqueantes** | Ninguno |

### Checklist C1 (ejes)

| Eje | Estado | Notas |
|-----|--------|-------|
| Alcance TR ⊆ HU ⊆ SPEC | OK | Web only; mobile excluido |
| API / envelope | OK | Delta boolean en `parametros-carga`; `articulos` sin cambio schema |
| Seguridad / tenant | OK | Misma auth que carga actual; sin rutas nuevas |
| Datos / seed | OK | Seed + GEN-34; default false en código |
| UI / flujo | Obs. | Subcomponente remoto obligatorio; condiciones `disabled` distintas a precarga |
| Tests §8 | OK | Vitest existentes + mount test; smoke Lacapol manual |
| Coherencia TR | Obs. | Pseudo `if` + hook corregido en §3 C1 |

### Ambigüedades críticas

| ID | Tema | Resolución C1 |
|----|------|---------------|
| — | Ninguna | — |

### Ambigüedades menores (cerradas en TR / D)

| ID | Tema | Resolución C1 |
|----|------|---------------|
| **AMB-M-TR-43-01** | `useArticulosCargaDataSource` dentro de `if` en page | **Cerrado:** §3 — subcomponentes `Precarga` vs `Remoto`; hooks solo en remoto |
| **AMB-M-TR-43-02** | Refresh sin acceso a `lastLoadedSearchRef` | **Cerrado:** callback refresh en subcomponente/hook exportado |
| **AMB-M-TR-43-03** | `fetchArticulosPreciosCatalogoCarga` al cambiar lista en remoto | **Cerrado:** RN-02 — no precarga masiva precios; batch solo renglones |
| **AMB-M-TR-43-04** | API vieja sin campo nuevo | **Cerrado:** default `false` al parsear `ParametrosCarga` |
| **AMB-M-TR-43-05** | `disabled` usa `articulosStock.length === 0` | **Cerrado:** rama remoto **no** replica esa condición; solo lista + `isLoading` remoto |
| **AMB-M-TR-43-06** | Hint placeholder vs noDataText | **Cerrado:** placeholder `articulosBusquedaRemotaHint`; sinResultados opcional |

### Contradicciones TR ↔ código actual

- `PedidosCargaPage` hoy monta siempre precarga + `useEffect` → `loadArticulosStock` — **D** aplica guard `!busquedaRemota` (comportamiento esperado del slice).
- `SelectBoxDx` actual no usa `lazySelectBoxOptions` — **D** solo en subcomponente remoto.

### Supuestos

- `ParametrosCargaController` serializa nuevas claves del array sin whitelist estricta adicional (verificar en D si hay mapper).
- Editar/copiar comprobante con renglones existentes: `actualizarPreciosRenglonesPorLista` por `codigos` sigue válido en ambos modos.

### Preguntas humanas

Ninguna bloqueante para D1.

### Veredicto C1

**Apto con observaciones** — autoriza **D1** y **D**.

---

## Historial

| Fecha | Evento |
|-------|--------|
| 22/12/2026 | **Parte C** — TR publicada desde SPEC + HU B1 |
| 22/12/2026 | **Parte C1** — apto con observaciones → D1 |
| 22/12/2026 | **Parte D1** — plan `D1-PLAN-CC-PQ-43.md` |
| 22/12/2026 | **Parte D** — T1–T10 implementados |
| 22/12/2026 | **Parte E** — Vitest política + PHPUnit parámetros |
| 22/12/2026 | **Parte F1 / F** — verificación agente + smoke PQ demo |
| 22/12/2026 | **Parte I** — metadato Finalizado (solicitud PQ) |

## Comandos ejecutados (E / F1)

| Comando | Resultado |
|---------|-----------|
| `npm test -- articulosCargaLoadPolicy articulosCargaRemoteLoad pedidosCargaCatalogoMountPolicy` | 10/10 OK (22/12/2026) |
| `php artisan test --filter PedidosWebParameterServiceTest` | OK |
| `php artisan test --filter ParametrosCargaServiceTest` | OK |
| `php artisan test --filter PqParametrosGralPedidosWebSeedTest` | OK |
| Smoke manual PQ demo (búsqueda remota **Sí**) | Aprobado PQ |

## Comandos ejecutados (D)

| Comando | Resultado |
|---------|-----------|
| `php artisan test --filter PedidosWebParameterServiceTest` etc. | OK (CC43 tests); `OpenApiDocumentationTest::generated_spec_includes_pedidos_web_paths` falló orden tags LLM (preexistente al regenerar spec) |
| `preflight-frontend.ps1` | Falla — `vitest` ausente en `node_modules` |
| `npm test` frontend | No ejecutado (entorno) |