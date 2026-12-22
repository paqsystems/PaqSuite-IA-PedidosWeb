# SPEC-101-10-update — CC PQ #43 — Carga pedidos: catálogo artículos (precarga vs búsqueda remota)

| Campo | Valor |
|-------|--------|
| **Origen CC** | [CC #43](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-43--carga-pedidos-catálogo-artículos-congelamiento-web) · ítem **CC43-01** |
| **SPEC base** | [SPEC-101-10-pantalla-carga](SPEC-101-10-pantalla-carga.md) · SoT UI [pantalla-carga-comprobante-ui.md](../../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md) |
| **GEN** | **GEN-10** (parámetro en `PQ_parametros_gral` / API `parametros-carga`), **GEN-11** (`SelectBoxDx` + política de búsqueda) |
| **Estado** | **Finalizado** (22/12/2026) — D / E / F1 / F / I |
| **F1** | [F1-VERIFICACION-CC-PQ-43](../../04-tareas/101-PedidosWeb/F1-VERIFICACION-CC-PQ-43-carga-articulos-busqueda-remota.md) |
| **F** | [F-CC-PQ-43-cierre-formal](../../04-tareas/101-PedidosWeb/F-CC-PQ-43-cierre-formal.md) |
| **Plan D1** | [D1-PLAN-CC-PQ-43](../../04-tareas/updates/101-PedidosWeb/D1-PLAN-CC-PQ-43.md) |
| **TR** | [TR-SPEC-101-10-cc43-carga-articulos-busqueda-remota](../../04-tareas/101-PedidosWeb/TR-SPEC-101-10-cc43-carga-articulos-busqueda-remota.md) · [PIAPEDWEB-105](https://paqsystems.atlassian.net/browse/PIAPEDWEB-105) |
| **HU** | [HU-101-076-carga-articulos-busqueda-remota-cc43](../../03-historias-usuario/101-PedidosWeb/HU-101-076-carga-articulos-busqueda-remota-cc43.md) · [PIAPEDWEB-104](https://paqsystems.atlassian.net/browse/PIAPEDWEB-104) |
| **Revisión A1** | **Apto con observaciones** |
| **Jira** | [PIAPEDWEB-103](https://paqsystems.atlassian.net/browse/PIAPEDWEB-103) |

## Enunciado canónico (host)

```text
Carga de pedidos (CC43): modo catálogo artículos configurable por parámetro general —
precarga local (actual, Quento/Ankas) vs búsqueda remota (Lacapol y catálogos grandes).
Búsqueda remota: mínimo 4 caracteres; API con q en servidor (no catálogo 10 000 en cliente);
disparo explícito Tab / Enter / flechas; cablear useArticulosCargaDataSource existente.
No reimplementar ArticuloCargaLookupService ni SP. SoT: CC #43 + SPEC-101-10 + pantalla-carga §3.
```

## Objetivo

Evitar el **congelamiento del hilo principal** del navegador al usar el combobox **Buscar artículo** en instalaciones con catálogos grandes, sin regresión en instalaciones que hoy dependen de **precarga local** (Quento, Ankas del sur).

## Problema (síntoma CC43)

En **Lacapol** (~8 479 artículos), la ruta `/pedidos/carga` precarga `GET /api/v1/articulos?page_size=10000` (~16–19 s, ~1,8 MB). Al **abrir el SelectBox sin filtrar**, DevExtreme materializa ~8 479 nodos `role=option` en DOM y la UI deja de responder. Con filtro acotado (ej. `TABL` → un ítem) la pantalla vuelve a ser usable.

## Análisis de causa (SoT técnico — Parte A)

### Estado actual en código (diciembre 2026)

| Capa | Artefacto | Comportamiento |
|------|-----------|----------------|
| FE | `PedidosCargaPage.tsx` | Al montar: `fetchArticulosStockCatalogoCarga` + merge precios por lista; array `articulosOrdenados` en memoria; `SelectBoxDx` con `items` + búsqueda **local** DX |
| FE (no cableado) | `useArticulosCargaDataSource.ts`, `articulosCargaLoadPolicy.ts`, `articulosCargaRemoteLoad.ts` | CustomStore; `q` vía `searchArticulos`; mín. 4 caracteres; `searchTimeout` alto; consulta solo con **Tab/Enter/flechas**; `page_size` 1000 |
| BE | `ArticuloCargaLookupService::buscar` | Filtra por `q` en servidor (SP) |
| API | `GET /api/v1/articulos` | Precarga actual usa `q=` vacío y `page_size=10000` |
| Producto | [pantalla-carga-comprobante-ui.md](../../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md) §3 | Documenta solo modo **precarga** + búsqueda local |

### Hipótesis validadas (prioridad)

| ID | Hipótesis | Evidencia |
|----|-----------|-----------|
| H-01 | Freeze = costo DOM + filtrado DX sobre miles de ítems, no crash React | Repro Lacapol 22/12/2026; snapshot ~8 479 opciones |
| H-02 | Mitigar sin cambiar reglas de negocio stock/precio | Mismo `ArticuloCargaLookupService`; distinto **patrón de carga** FE |
| H-03 | Código lazy ya cumple política acordada pero no está en la página | Hook + tests Vitest existentes; `PedidosCargaPage` no lo usa |

### Fuera de causa probable (no ampliar sin evidencia F1)

- Fórmulas disponible / stock base (CC #5/#6).
- Performance del SP en sí para `q` corto (optimización aparte si F1 lo muestra).

## Decisiones humanas (22/12/2026 — Parte A)

| Tema | Decisión |
|------|----------|
| **Parámetro** | Clave ERP/API **`ArticulosCargaBusquedaRemota`** (`tipoValor` **B**, booleano). |
| **Semántica** | `false` (**default**) = **precarga local** (comportamiento actual documentado §3). `true` = **búsqueda remota** (sin precarga masiva al montar). |
| **Exposición API** | Campo camelCase en `GET /api/v1/config/parametros-carga`: **`articulosCargaBusquedaRemota`**, leído vía `ParametrosCargaService` + `PedidosWebParameterService` (mismo patrón que `cargaUnidadesVenta`). |
| **GEN-10** | Alta en seed documentado `PQ_PARAMETROS_GRAL.PedidosWeb.seed.json` + instalación/update GEN-34; caption/tooltip en español; i18n de pantalla parámetros si el producto lo exige por convención del host. |
| **Búsqueda remota** | No descargar catálogo completo; **`searchArticulos(q, lista, page_size)`** con `q` no vacío; **`articulosCargaPageSize` = 1000** (ya en código). |
| **Umbral** | **`articulosCargaMinTypedLength` = 4** (incluye espacios; ya en `articulosCargaLoadPolicy.ts`). |
| **Disparo** | Solo **Tab, Enter, ArrowDown, ArrowUp** confirman búsqueda; `searchTimeout` efectivamente deshabilitado para tipeo (ya en hook). |
| **Lista de precios** | Sin lista válida en cabecera el combobox artículo permanece **deshabilitado** (igual que hoy). |
| **Modal precarga stock** | Solo en modo **precarga** (`PedidosCargaArticulosStockLoadPanel`). Modo remoto: **no** bloquear cliente ni mostrar modal por precarga de 10 000 ítems; cabecera operativa según reglas actuales de lista/cliente. |
| **Botón refresh** | Modo precarga: sin cambio (reconsulta stock masivo). Modo remoto: **re-ejecuta la última búsqueda confirmada** con el mismo `q` y lista (o no-op si no hubo búsqueda válida) — TR detalla estados y loading. |
| **Agregar renglón** | Modo remoto: habilitar cuando lista de precios lista y no hay carga remota en curso; **no** exigir `articulosPreciosListos` por precarga masiva. Precio/disponible del ítem elegido proviene del resultado de búsqueda / `fetchArticuloCargaByCodigo` según flujo actual del hook. |
| **Auto-match** | Se mantiene **un solo** resultado tras búsqueda remota (`tryAutoSelectSingleMatch`). |
| **CC42-03 mobile** | **Fuera de esta oleada**. El parámetro queda en API para una TR mobile futura; **no** implementar rama native en la HU/TR de CC43 salvo extensión explícita posterior. |
| **Backend lookup** | **Sin** cambios de contrato SP salvo que A1/F1 detecten gap; reutilizar `ArticuloCargaLookupService`. |

## Alcance

| Incluye | Excluye |
|---------|---------|
| Parámetro `ArticulosCargaBusquedaRemota` + pipeline lectura ERP → API → FE | CC42-03 freeze artículos **mobile** |
| Rama FE precarga vs remota en `PedidosCargaPage` (cablear hook existente) | Nuevo motor de búsqueda paralelo |
| Actualización SoT [pantalla-carga-comprobante-ui.md](../../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md) §3 (modo dual) | `DROP` / bootstrap destructivo |
| i18n hint usuario remoto (≥4 caracteres + Enter/Tab/flechas) en **5 locales** | Cambiar umbral 4 en Lacapol sin acuerdo (fijo en SPEC) |
| OpenAPI `ParametrosCargaResultado` + tests Vitest política/remoto existentes + smoke Lacapol | Paginar catálogo completo en cliente en modo remoto |
| Vitest/PHPUnit mínimos acotados a flag y rama | |

## Contrato API (delta CC43)

| Recurso | Cambio |
|---------|--------|
| `GET /api/v1/config/parametros-carga` | Nuevo booleano **`articulosCargaBusquedaRemota`** en `resultado`. |
| `GET /api/v1/articulos` | Sin cambio de firma; modo remoto usa `q` + `page_size` ≤ 1000 con `lista_precios` según `searchArticulos`. |

## Comportamiento UI resumido

### Modo precarga (`articulosCargaBusquedaRemota = false`) — default

Idéntico a [pantalla-carga-comprobante-ui.md](../../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md) §3 vigente hasta la implementación (precarga stock 10 000, precios por lista, búsqueda local DX, modal inicial, refresh stock).

### Modo búsqueda remota (`true`)

1. Al montar: **no** llamar precarga stock/precios masiva.
2. Combobox: `DataSource` remoto (`useArticulosCargaDataSource`); lista vacía hasta búsqueda confirmada.
3. Usuario escribe ≥4 caracteres → **Enter / Tab / flechas** → `searchArticulos(q, codLista, 1000)`.
4. Abrir dropdown sin búsqueda válida: **cero** miles de opciones (lista vacía o mensaje i18n).
5. Selección de ítem: mismo formato de ítem [§3.2](../../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md#32-texto-del-ítem-disponible-en-listbox); agregar renglón con datos del ítem cargado.
6. Cambio de **lista de precios**: limpiar resultados remotos y exigir nueva búsqueda (TR: invalidación de caché del hook).

## Criterios de aceptación

| ID | Criterio |
|----|----------|
| **CA-43-01** | Con **`ArticulosCargaBusquedaRemota = false`** (default): smoke Quento/Ankas (o E2E mock catálogo pequeño) sin regresión vs comportamiento actual (precarga, modal, búsqueda local, agregar renglón). |
| **CA-43-02** | Con **`true`**: al montar **no** se dispara `GET articulos?q=&page_size=10000` (ni equivalente precarga catálogo completo). |
| **CA-43-03** | Modo remoto: abrir combobox sin búsqueda previa **no** renderiza miles de `option`; UI permanece interactiva. |
| **CA-43-04** | Modo remoto: con **&lt;4** caracteres, Enter/Tab **no** llama API; con **≥4** y **Enter/Tab/flechas**, request incluye **`q`** y **`page_size` ≤ 1000** (no filtro solo sobre memoria precargada). |
| **CA-43-05** | Modo remoto: tipear sin tecla de confirmación **no** genera ráfaga de requests (Vitest política + smoke manual). |
| **CA-43-06** | Lacapol o fixture ~8k: tras búsqueda acotada, selección de artículo y **Agregar** funcionan; sin freeze al abrir listado vacío. |
| **CA-43-07** | Disponible/precio del ítem seleccionado coherente con respuesta de búsqueda / lookup por código existente. |
| **CA-43-08** | Parámetro visible y editable en **parámetros generales** (GEN-10); default **false** en seed nuevo; API y OpenAPI actualizados. |
| **CA-43-09** | i18n hint modo remoto en **es, en, pt, fr, it**; `data-testid` estables sin romper los actuales (`articulo-select`, `articulosRefresh`, etc.). |

## Riesgos y mitigaciones

| Riesgo | Mitigación |
|--------|------------|
| Operadores Lacapol no descubren Enter/Tab | Hint visible + tooltip; evaluar en F1 copy breve en TR |
| Resultados &gt; 1000 para un `q` amplio | Aceptado: usuario afina `q`; no volver a precarga completa |
| Regresión precios al cambiar lista en remoto | TR: tests de invalidación + `actualizarPreciosRenglonesPorLista` en renglones ya cargados |
| Instalación sin fila en `PQ_parametros_gral` | Default `false` en código (mismo patrón `CargaUnidadesVenta`) |

## Dependencias

| Dependencia | Notas |
|-------------|-------|
| `useArticulosCargaDataSource.ts` | Cableado en D |
| GEN-34 install/update | Desplegar seed parámetro en ambientes |
| CC #42-03 | Opcional reutilización futura del mismo flag en native |

## Evidencia

- Repro manual 22/12/2026 `pedidosweb.paqsystems.com/?cliente=lacapol`: `GET articulos page_size=10000` → 8 479 ítems; apertura combo → ~8 479 `role=option`.
- Código: `PedidosCargaPage.tsx` (precarga); hooks `articulosCarga*` (lazy, tests).

## Tablero SDD (artefacto)

| Columna | Entrada | Salida |
| Backlog | 22/12/2026 | 22/12/2026 |
| SPEC (A) | 22/12/2026 | 22/12/2026 |
| HU / TR (B) | 22/12/2026 | 22/12/2026 |
| Finalizado (I) | 22/12/2026 | 22/12/2026 |

## Trazabilidad SDD

| Paso | Artefacto | Estado |
|------|-----------|--------|
| A0 | Backlog Jira | **OK** 22/12/2026 — [PIAPEDWEB-103](https://paqsystems.atlassian.net/browse/PIAPEDWEB-103) |
| **A** | Este SPEC-update | **OK** 22/12/2026 |
| A1 | Revisión ambigüedad | **OK** 22/12/2026 — apto con observaciones |
| **B** | HU-101-076 | **OK** 22/12/2026 — [PIAPEDWEB-104](https://paqsystems.atlassian.net/browse/PIAPEDWEB-104) |
| **B1** | HU enriquecida | **OK** 22/12/2026 — lista para TR |
| **C** | TR-SPEC-101-10-cc43 | **OK** 22/12/2026 — [PIAPEDWEB-105](https://paqsystems.atlassian.net/browse/PIAPEDWEB-105) |
| **C1** | TR apta | **OK** 22/12/2026 — apto con observaciones |
| **D1** | Plan implementación | **OK** 22/12/2026 |
| **D** | Implementación | **OK** 22/12/2026 |
| **E** | Tests automatizados | **OK** 22/12/2026 |
| **F1** | Verificación agente | **OK** 22/12/2026 |
| **F** | Cierre formal + smoke PQ | **OK** 22/12/2026 |
| **I** | Finalizado | **OK** 22/12/2026 |

## Historial

| Fecha | Parte | Nota |
|-------|-------|------|
| 22/12/2026 | A0 | Backlog CC #43 + Epic Jira |
| 22/12/2026 | **A** | SPEC formal; parámetro `ArticulosCargaBusquedaRemota`; alcance web; CC42-03 excluido; SoT UI §3 dual |
| 22/12/2026 | **A1** | Revisión ambigüedad — apto con observaciones → Parte B |
| 22/12/2026 | **B** | HU-101-076 + Story PIAPEDWEB-104 |
| 22/12/2026 | **B1** | HU enriquecida — lista para TR |
| 22/12/2026 | **C** | TR + Task PIAPEDWEB-105 |
| 22/12/2026 | **C1** | TR apta → D1 |
| 22/12/2026 | **D1** | Plan CC-PQ-43 |
| 22/12/2026 | **D–E** | Implementación + tests |
| 22/12/2026 | **F1 / F** | [F1](../../04-tareas/101-PedidosWeb/F1-VERIFICACION-CC-PQ-43-carga-articulos-busqueda-remota.md) · [F](../../04-tareas/101-PedidosWeb/F-CC-PQ-43-cierre-formal.md) |
| 22/12/2026 | **I** | Finalizado — PQ aprueba smoke demo |

---

## Revisión A1 — cierre (22/12/2026)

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
| 1 | Alcance | OK | Web `/pedidos/carga` (y presupuesto si comparte página); mobile CC42-03 excluido; sin motor paralelo |
| 2 | Actores | OK | Usuario con acceso a carga; parámetro editable vía GEN-10 (admin/instalación); sin perfil comercial nuevo |
| 3 | Flujo | OK | Rama por flag; remoto: tipeo → confirmar tecla → API → selección → agregar; precarga: flujo actual |
| 4 | Reglas | OK | Default `false`; umbral 4 y teclas disparo acotados; remoto sin `page_size=10000` al montar |
| 5 | Datos | OK | Un booleano ERP/API/FE; lookup existente; seed + default código |
| 6 | UI | Obs. | Hint remoto obligatorio (CA-43-09); placeholder vs plantilla vacía → TR |
| 7 | APIs | OK | Delta `parametros-carga`; `GET /articulos` sin cambio de contrato |
| 8 | Especiales | OK | Lista precios, cambio lista, refresh remoto, error/red (cooldown hook), cero resultados |
| 9 | CA | OK | CA-43-01…09 testeables; CA-43-06 smoke cualitativo aceptado con CA-43-03 |
| 10 | Trazabilidad | OK | CC43-01, PIAPEDWEB-103, SPEC base 101-10, SoT UI §3.0 |

### Ambigüedades críticas

| ID | Tema | Resolución A1 |
|----|------|---------------|
| — | Ninguna | — |

### Ambigüedades menores (cerradas en SPEC / remiten a TR)

| ID | Tema | Resolución A1 |
|----|------|---------------|
| **AMB-M-43-01** | ¿`searchArticulos` remoto usa `solo_catalogo`? | **Cerrado:** en remoto, búsqueda con `q` + `lista_precios` y **`solo_catalogo` = false** (default de `searchArticulos`), igual que browse con stock/disponible + precios de lista en la misma respuesta. No dividir en dos precargas como modo local. |
| **AMB-M-43-02** | Refresh (`articulosRefresh`) en remoto si el usuario cambió el texto sin Enter/Tab | **Cerrado:** re-ejecutar la **última búsqueda confirmada** (`lastLoadedSearchRef` del hook), no el borrador en campo. |
| **AMB-M-43-03** | Cambio del parámetro con la pantalla abierta | **Cerrado:** flag leído con `fetchParametrosCarga` al **montar** la pantalla (mismo patrón que `cargaUnidadesVenta`); no exigir hot-reload al guardar parámetros — reentrar al proceso. |
| **AMB-M-43-04** | Alcance rutas | **Cerrado:** aplica a **toda** instancia de `PedidosCargaPage` (pedido y presupuesto si comparten componente). TR confirma rutas en checklist. |
| **AMB-M-43-05** | Import Excel / asistente IA en la misma pantalla | **Cerrado:** **fuera** de CC43; este flag solo gobierna el combobox principal de artículos. Bulk por Excel/asistente no se redefine en esta oleada. |
| **AMB-M-43-06** | Mensaje lista vacía antes de buscar | **Cerrado:** dropdown vacío + hint i18n (CA-43-09); sin catálogo fake. TR elige placeholder DX (`showDataBeforeSearch: false` ya en hook). |
| **AMB-M-43-07** | `actualizarPreciosRenglonesPorLista` al cambiar lista en remoto | **Cerrado:** renglones ya agregados siguen regla actual de la pantalla (batch `codigos`); resultados del combobox se **invalidan** (lista cambia → reset hook, nueva búsqueda obligatoria). TR: test de no regresión. |

### Supuestos detectados

- `useArticulosCargaDataSource` y tests Vitest existentes son la implementación de referencia para política remota (no renegociar umbral 4 ni teclas en TR salvo CC nuevo).
- Lacapol activará el parámetro en `true` vía instalación/ABM parámetros, no por heurística de tamaño de catálogo en runtime.
- El backend ya soporta `q` con rendimiento aceptable para smoke; tuning SP queda fuera salvo F1.

### Preguntas para decisión humana

- Ninguna pendiente para **B**.

### Veredicto

- **Puede pasar a HU:** **Sí**