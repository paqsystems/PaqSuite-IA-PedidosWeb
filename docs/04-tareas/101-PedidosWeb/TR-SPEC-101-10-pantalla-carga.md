# TR-SPEC-101-10 — Pantalla única de carga pedido/presupuesto

| Campo | Valor |
|-------|--------|
| **HU relacionada** | [HU-101-004](../../03-historias-usuario/101-PedidosWeb/HU-101-004-seleccion-cliente.md) … [HU-101-011](../../03-historias-usuario/101-PedidosWeb/HU-101-011-editar-pedido.md), [HU-101-009](../../03-historias-usuario/101-PedidosWeb/HU-101-009-grabar-pedido.md), [HU-101-010](../../03-historias-usuario/101-PedidosWeb/HU-101-010-grabar-presupuesto.md), [HU-101-013](../../03-historias-usuario/101-PedidosWeb/HU-101-013-conversion-presupuesto-pedido.md), [HU-101-024](../../03-historias-usuario/101-PedidosWeb/HU-101-024-conversion-pedido-presupuesto.md), [HU-101-026](../../03-historias-usuario/101-PedidosWeb/HU-101-026-copiar-comprobante.md) |
| **SPEC relacionada** | [SPEC-101-10-pantalla-carga](../../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md) |
| **Épica** | 101 — PedidosWeb |
| **Prioridad** | Must |
| **Dependencias** | TR-SPEC-101-05 (controllers), TR-SPEC-101-04 (services), TR-SPEC-101-06, TR-SPEC-101-09; SPEC-001-04 (parámetros `Modifica*`); TR-SPEC-101-13 (mail post-grabación) |
| **Estado** | En Control Calidad |
| **Última actualización** | 2026-12-13 — alineación permisos MVP, CC #29 SP y contratos FE |

**Origen:** HU-101-004 … HU-101-011, HU-101-009, HU-101-010, HU-101-013, HU-101-024, HU-101-026  
**Referencia SPEC:** [SPEC-101-10-pantalla-carga](../../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md)  
**Fuente de verdad UI:** [pantalla-carga-comprobante-ui.md](../../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md)  
**Normas transversales:** [`../_NORMAS-TRANSVERSALES-TR.md`](../_NORMAS-TRANSVERSALES-TR.md) (**obligatorio**)

---

## 1) HU Refinada (resumen)

### Título
Pantalla única DevExtreme para alta/edición/conversión/copia de pedidos y presupuestos.

### Narrativa
Como **usuario comercial**,  
quiero **cargar o editar pedidos y presupuestos en una sola pantalla con botones “Grabar pedido”, “Grabar presupuesto” y “Cancelar”**,  
para **operar según la matriz de transiciones del producto §10.1 sin pantallas separadas**.

### In scope / Out of scope
- **In scope:** UI DevExtreme; cabecera/renglones/totales; 6 transiciones §10.1; entrada nuevo/edición/copia/consulta; selector cliente (formato y orden CC PQ); permisos precio/descuento vía parámetros ERP `Modifica*`; exclusión artículos BASE (`usa_esc = 'B'`); columna precio neto unitario; leyendas 1–5 limitadas a 60 caracteres en el componente compartido web/native; `data-testid` estables; integración API SPEC-101-05.
- **Out of scope:** DELETE presupuesto; tratativas (101-12 Should); ABM parámetros ERP; eliminación pedido fuera de estado 0 (HU-101-012 en flujo consulta).

---

## 2) Criterios de Aceptación (AC)

- **AC-01:** Una sola ruta `/pedidos/carga` (query: `modo`, `codComprobante`, `tipoOrigen`) cubre pedido y presupuesto.
- **AC-02:** Botones visibles: **Grabar pedido**, **Grabar presupuesto**, **Cancelar** (DevExtreme `Button`).
- **AC-03:** Matriz §10.1 implementada en frontend + validación backend (6 filas).
- **AC-04:** Perfil cliente: sin selector; vendedor/supervisor: SelectBox cliente (HU-101-004).
- **AC-05:** Campos precio/lista/bonificación habilitados según `Modifica*` y `functionalProfile` (cliente **C** siempre lectura en precio/lista/descuento artículo).
- **AC-06:** Autocompletar artículos; totales/IVA en tiempo real (HU-101-006…008).
- **AC-07:** Post-grabación: confirmación GUID/número visible; disparo mail (HU-101-019 / TR-101-13).
- **AC-08:** Copia (HU-101-026): precarga desde `POST .../copiar` o GET detalle + modo copia.
- **AC-09:** Identificación visual pedido vs presupuesto (tonalidad/label i18n).
- **AC-10:** E2E camino feliz §9 SPEC madre: carga + grabar pedido 0.
- **AC-11:** `data-testid` en botones y controles críticos (tabla §6).
- **AC-12:** Si `resultado.mailEnviado === false` tras grabación OK, toast informativo i18n (TR-101-13 §6); `data-testid` `toast-mail-envio-fallido`.
- **AC-CC12-T-C1:** Widget saldo deuda cliente (colores + Popup grilla DX sin export); fetch deuda por cliente; rama `isNativeApp()`.
- **AC-CC12-T-C2:** Modal renglón: texto equivalencia unidades si `CargaUnidadesVenta`; campo precio unitario neto.
- **AC-CC12-T-C3:** Snapshot/dirty leyendas 1–5; enviar flags en grabar (TR-101-04 RN-19).
- **AC-CC12-T-C4:** Listbox artículos: ocultar stock si `stockeable=false` (API artículos expone flag).
- **AC-CC10-T-U1:** Modal renglón: un solo `NumberBox` «cantidad»; al confirmar materializa `cantidad` y `cantidadVenta` vía API/BE (helper TR-101-04).
- **AC-CC10-T-U2:** Modo `CargaUnidadesVenta` false/true: precarga al editar y payload coherente; rama mobile carga misma semántica.
- **AC-CC10-T-U3:** Al editar renglón (alta o pedido existente), el `NumberBox` de cantidad actualiza importes en vivo desde la cantidad modificada × equivalencia (`applyCantidadUsuarioToRenglon`); GET/catálogo hidratan `equivalenciaVentas`.
- **AC-CC10-T-U4:** Eliminar renglón en grilla/kardex actualiza el estado React (updater funcional); al grabar no se reenvía el renglón quitado.
- **AC-CC13-T-C1:** Los cinco `TextBox` DevExtreme de leyendas reciben `maxLength={60}` mediante `leyendaMaxCaracteres`.
- **AC-CC13-T-C2:** Vitest verifica el límite de los cinco controles.
- **AC-CC13-T-C3:** Se preservan `data-testid` `leyenda-1`…`leyenda-5` y `leyendas-pie`.
- **AC-CC13-T-C4:** El límite aplica tanto web como native al compartir `ComprobanteLeyendasPie`.
- **AC-CC17-T-C1:** API browse expone `especial` boolean en `ArticuloOption`.
- **AC-CC17-T-C2:** Sufijo literal ` (*)` solo si `especial=true` (`formatArticuloCargaDisplay`).
- **AC-CC17-T-C3:** Vitest `cargaCatalogos.test.ts` cubre sufijo con/sin base y no stockeable.

### Escenarios Gherkin

```gherkin
Feature: Pantalla única carga

  Scenario: Alta nuevo pedido
    Given pantalla en modo "nuevo" sin comprobante previo
    When el usuario completa cabecera y un renglón
    And pulsa "Grabar pedido"
    Then se crea comprobante estado 0
    And muestra confirmación con número visible y sufijo GUID

  Scenario: Conversión presupuesto 99 a pedido
    Given un presupuesto estado 99 abierto en edición
    When pulsa "Grabar pedido"
    Then se crea pedido estado 0
    And el presupuesto origen pasa a estado 98 con cierre registrado

  Scenario: Cliente no edita precio
    Given usuario functionalProfile "cliente"
    When abre renglón de artículo
    Then los campos precio y bonificación artículo están deshabilitados
```

---

## 3) Reglas de Negocio

### 3.1 Matriz de transiciones (producto §10.1 — 6 combinaciones)

| # | Situación de partida | Acción usuario | Resultado |
|---|----------------------|----------------|-----------|
| T1 | Alta nueva | Grabar pedido | Pedido **0** (nuevo código) |
| T2 | Alta nueva | Grabar presupuesto | Presupuesto **99** (nuevo código) |
| T3 | Pedido **0** (o **-1** editable) en edición | Grabar pedido | Pedido **0** actualizado (mismo código) |
| T4 | Presupuesto **99** en edición | Grabar presupuesto | Presupuesto **99** actualizado (mismo código) |
| T5 | Pedido **0** en edición | Grabar presupuesto | Presupuesto **99** nuevo; pedido origen deja de ser operable como ingresado (§15.2 / HU-101-024) |
| T6 | Presupuesto **99** en edición | Grabar pedido | Pedido **0** nuevo; presupuesto origen → **98** + `presupuestos_cierres` (HU-101-013) |

**Cancelar:** descarta cambios no confirmados y vuelve a ruta anterior (consulta o dashboard) sin persistir.

### 3.2 Casos de entrada (§10.2)

- Nuevo (sin `codComprobante`).
- Edición pedido **0** / **-1** (reglas bloqueo `-1` + `MinutosWeb` en TR-101-14/04).
- Edición presupuesto **99**.
- Copia desde comprobante visible (HU-101-026).
- Deep link desde consulta (TR-101-11) con query acordada.

### 3.3 Parámetros ERP — permisos precio/descuento (§10.6–10.7)

Leídos en runtime (SPEC-001-04) según `functionalProfile`:

| Ámbito | Vendedor (`V`) | Supervisor (`S`) | Cliente (`C`) |
|--------|----------------|------------------|---------------|
| Precio renglón | `ModificaPrecioV` | `ModificaPrecioS` | No |
| Bonif. artículo | `ModificaBonArtV` | `ModificaBonArtS` | No |
| Bonif. cabecera cliente | `ModificaBonCliV` | `ModificaBonCliS` | No |
| Lista precios cabecera | `ModificaListaPrecV` | `ModificaListaPrecS` | No |

- UI: `readOnly`/`disabled` en DevExtreme cuando parámetro ≠ habilitado.
- Backend: rechazar payload con campos alterados si no permitido (`error` 2000, clave `business.*`).

### 3.4 Otras reglas

1. **RN-01:** ≥ 1 renglón y cabecera obligatoria para grabar.
2. **RN-02:** Conversión T6: `CodMotivoCierreExitoso` en cierre (parámetro ERP).
3. **RN-03:** Trazabilidad T6: `cod_presupuesto_origen` en pedido; `cod_pedido_generado` en cierre.
4. **RN-04:** T5: `cod_pedido_origen` en presupuesto nuevo.
5. **RN-05:** Secuencia número visible única por tenant (pedido y presupuesto).
6. **RN-06:** Prohibido `DELETE` presupuesto.
7. **RN-07 (CC PQ #12):** Cabecera: widget saldo deuda por cliente (`GET /api/v1/consultas/deuda?cod_cliente={cod}` — `fetchDeudaPorCliente`; permiso `pw_deudaclientes` · `repo`); colores según monto; Popup con grilla DX solo lectura (sin export).
8. **RN-08 (CC PQ #12):** Modal renglón: equivalencia unidades visible si parámetro `CargaUnidadesVenta`; precio unitario neto en edición.
9. **RN-09 (CC PQ #12):** Leyendas 1–5: snapshot inicial + flags `leyendaNDirty` en payload grabar (sync maestro TR-101-04).
10. **RN-10 (CC PQ #12):** Listbox/browse artículos: no mostrar stock disponible si `stockeable=false` en ítem API.
11. **RN-11 (CC PQ #10):** Modal renglón: lectura `CargaUnidadesVenta` (cabecera inicial / parámetros runtime); un control cantidad visible; conversión en UI **y** backend; al editar, importes usan la cantidad modificada × `equivalencia_ventas`.
12. **RN-12:** Quitar renglón (web/mobile/asistente) saca la fila del estado; grabar envía solo renglones restantes (TR-101-04 RN-21).
13. **RN-13 (CC PQ #13):** `ComprobanteLeyendasPie.tsx` usa `leyendaMaxCaracteres = 60` en cada `TextBox`; no se reemplazan controles DevExtreme ni se alteran sus testids. El backend sigue aplicando el recorte definitivo.
14. **RN-14 (CC PQ #17):** Lookup/browse artículos: append ` (*)` al final del display cuando `especial=true`; API expone `especial: boolean`; mobile reutiliza el mismo formatter.

---

## 4) Impacto en Datos

### Tablas afectadas
- `pq_pedidosweb_pedidoscabecera`, `pq_pedidosweb_pedidosdetalle`
- `pq_pedidosweb_presupuestos_cierres`, `pq_pedidosweb_motivos_cierre`
- Parámetros generales ERP (`Modifica*`, `CodMotivoCierreExitoso`, `CargaRecurrente`)

### Seed mínimo para tests
- Cliente con condición venta, transporte, lista precios
- Artículos para autocompletar
- Parámetros `ModificaPrecioV=1`, `ModificaPrecioV=0` para dos escenarios
- Motivo cierre exitoso en catálogo

---

## 5) Contratos de API y OpenAPI

> Controllers delgados (SPEC-101-05); reglas en services (SPEC-101-04). Envelope MONO obligatorio.

**Headers:** `Authorization`, `X-Paq-Cliente`, `Content-Type: application/json`

### 5.0 Permisos MVP (`pq_permiso`)

Los atributos `repo` / `alta` / `modi` se validan con `VisibilityPermissionGuard` contra el **procedimiento** configurado en `config/paqsuite_visibility.php` (seed menú MVP: `pw_cargapedidos`, `pw_clientes_visibles`, etc.). No usar el texto genérico `Permiso_Repo` en implementaciones nuevas.

| Procedimiento | Uso en pantalla de carga |
|---------------|---------------------------|
| `pw_clientes_visibles` | Listado selector cliente (`GET /clientes`) |
| `pw_cargapedidos` | Cabecera inicial, artículos, copiar, grabar, edición pedido/presupuesto |
| `pw_deudaclientes` | Widget saldo deuda en cabecera (`GET /consultas/deuda`) |

Visibilidad de **datos** (universo de clientes/comprobantes): `PedidosWebVisibilityGuard` / `VisibilityDataService` + SP CC #29 antes o dentro del flujo (ver §5.4).

### 5.1 Endpoints del slice (carga / comprobantes)

| Método | Path | Permiso (`pq_permiso`) | Uso pantalla / implementación |
|--------|------|------------------------|-------------------------------|
| GET | `/api/v1/clientes` | `pw_clientes_visibles` · `repo` | Selector cliente — `VisibilityDataController::clients` |
| GET | `/api/v1/clientes/{cod}/cabecera-inicial` | `pw_cargapedidos` · `repo` | Init cabecera HU-101-005 — `CabeceraInicialService` |
| GET | `/api/v1/articulos` | `pw_cargapedidos` · `repo` | Catálogo / autocompletar — `ArticuloCargaLookupService` |
| GET | `/api/v1/consultas/deuda` | `pw_deudaclientes` · `repo` | Saldo deuda cabecera (`cod_cliente` query) |
| GET | `/api/v1/pedidos/{cod}` | `pw_cargapedidos` · `repo` | Edición pedido — **ruta usada por el FE** (`fetchComprobante`) |
| GET | `/api/v1/presupuestos/{cod}` | `pw_cargapedidos` · `repo` | Edición presupuesto — **ruta usada por el FE** |
| GET | `/api/v1/comprobantes/{id}` | `pw_comprobantes_visibles` · `repo` | Detalle visible (consultas / API maestros; no es la ruta principal de edición en carga) |
| GET | `/api/v1/config/parametros-carga` | Usuario autenticado (sin `ensurePermission` de procedimiento en controller) | `Modifica*`, leyendas cliente, flags UI — `ParametrosCargaService` |
| POST | `/api/v1/comprobantes/copiar` | `pw_cargapedidos` · `alta` | HU-101-026 — borrador sin persistir |
| POST | `/api/v1/comprobantes/grabar` | `pw_cargapedidos` · `alta` si no hay `cod_pedido`; `modi` si edición | T1–T6 — **canónico** en frontend (`grabarComprobante`) |
| POST/PUT | `/api/v1/pedidos`, `/presupuestos` | `pw_cargapedidos` · `alta`/`modi` | Rutas legacy REST; la pantalla **no** las invoca (solo `comprobantes/grabar`) |

*Nota:* Los botones «Grabar pedido» / «Grabar presupuesto» y las conversiones T5/T6 invocan **`POST /api/v1/comprobantes/grabar`** con `accionGrabacion` (`pedido`|`presupuesto`), `cod_pedido` (edición), `cod_pedido_origen` / `cod_presupuesto_origen` y payload cabecera/renglones. **No** usar rutas `.../convertir-a-*` en MVP.

### 5.2 Detalle por operación

#### GET `/api/v1/config/parametros-carga`

**Autorización:** usuario autenticado

**Response 200 `resultado`:**

```json
{
  "modificaPrecio": true,
  "modificaBonArt": false,
  "modificaBonCli": true,
  "modificaListaPrec": true,
  "modificaCondVta": true,
  "modificaDirEntr": true,
  "modificaExpreso": true,
  "clienteLeyenda1": true,
  "clienteLeyenda2": true,
  "clienteLeyenda3": true,
  "clienteLeyenda4": true,
  "clienteLeyenda5": true,
  "functionalProfile": "vendedor",
  "codMotivoCierreExitoso": "MOT-OK-01",
  "noEliminaPedido": false,
  "noModificaPedido": false,
  "cargaRecurrente": false,
  "cargaUnidadesVenta": false
}
```

Mapeo interno desde parámetros ERP (`Modifica*` por perfil vía `PedidosWebParameterService::resolveModificaFlags`; `functionalProfile` desde `CommercialProfileResolver` + flag supervisor). El contrato tipado en FE: `ParametrosCarga` en `comprobanteApi.ts`.

---

#### GET `/api/v1/clientes/{cod}/cabecera-inicial`

**Autorización:** `pw_cargapedidos` · `repo` + `PedidosWebVisibilityGuard::ensureCodClienteVisible`

**Response 200 `resultado` (resumen):**

```json
{
  "cabecera": {
    "cod_cliente": "CLI001",
    "cod_perfil": "MVP",
    "lista_precios": 1,
    "bonif_1": 0
  },
  "catalogos": {
    "condicionesVenta": [{ "codigo": 1, "descripcion": "Contado" }],
    "transportes": [],
    "listasPrecios": [{ "cod_lista": 1, "descripcion": "Lista 1", "moneda": 1, "incluye_iva": false }],
    "direccionesEntrega": [],
    "perfiles": [{ "cod_perfil": "MVP", "descripcion": "Perfil estándar" }]
  }
}
```

- **`cabecera.cod_perfil`:** valor inicial = parámetro ERP `CodPerfilPedidos` (`PedidosWebParameterService`).
- **`catalogos.perfiles`:** listado completo de `pq_pedidosweb_perfil` (orden `descripcion` ASC).
- UI: `SelectBox` `cabecera-perfil` — ver [pantalla-carga-comprobante-ui.md](../../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md) §5.
- **Lectura datos:** SP `pq_sp_pedidosweb_cabecera_inicial_cliente_get`; catálogos embebidos vía `PedidosWebSpCargaCatalogoRepository` (SP `pq_sp_pedidosweb_carga_*_list`). Ver [D-CC-PQ-29 slice B](D1-CC-PQ-29-slice-B-carga.md).

---

#### GET `/api/v1/pedidos/{cod}` y GET `/api/v1/presupuestos/{cod}` (edición en pantalla)

**Autorización:** `pw_cargapedidos` · `repo` + visibilidad comercial

**Response 200:** cabecera + `renglones[]` + metadatos de estado; el FE arma flags de botones con matriz §3.1.

**Response 404:** fuera de visibilidad o inexistente.

---

#### POST `/api/v1/pedidos`

**Autorización:** `Permiso_Alta` + cliente visible

**Request (resumen):**

```json
{
  "accion": "grabar_pedido",
  "codCliente": "CLI001",
  "cabecera": { "condicionVenta": "...", "listaPrecios": "...", "bonificaciones": {} },
  "renglones": [
    { "codArticulo": "ART1", "cantidad": 1, "precio": 100, "bonificacion": 0 }
  ],
  "codPresupuestoOrigen": null,
  "codPedidoOrigen": null
}
```

**Reglas:** validar `Modifica*`; T6 incluye `codPresupuestoOrigen`; ejecutar cierre 98 + `presupuestos_cierres`.

**Response 200:**

```json
{
  "error": 0,
  "respuesta": "ok",
  "resultado": {
    "codPedido": "PED-000123",
    "numeroVisible": 123,
    "guidSufijo": "A1B2",
    "estado": 0
  }
}
```

**Response 403:** sin permiso. **Response 422:** validación. **Response 2000:** regla negocio (estado no permitido, precio no modificable).

---

#### PUT `/api/v1/pedidos/{cod}`

**Autorización:** `Permiso_Modi` + visibilidad + estado editable (0 / -1 según reglas)

**Request:** mismo schema; `accion: grabar_pedido` para T3.

---

#### POST `/api/v1/presupuestos`

**Autorización:** `Permiso_Alta`

**Request:** `accion: grabar_presupuesto`; T2 alta; T5 incluye `codPedidoOrigen`.

**Response 200:** `codPresupuesto`, `estado: 99`, número visible, guid.

---

#### PUT `/api/v1/presupuestos/{cod}`

**Autorización:** `Permiso_Modi`; solo estado **99** (T4).

---

#### POST `/api/v1/comprobantes/copiar`

**Autorización:** `Permiso_Alta` + comprobante origen visible

**Request:**

```json
{
  "codComprobanteOrigen": "guid-origen",
  "tipoDestino": "pedido",
  "codCliente": "CLI001"
}
```

**Response 200:** `resultado.borrador` (cabecera, renglones, `tipoComprobante`, `codComprobanteOrigen`) **sin persistir** hasta `POST /api/v1/comprobantes/grabar` (cerrado D1 2026-06-02; HU-101-026).

---

#### POST `/api/v1/comprobantes/grabar` (grabación / conversión desde pantalla)

Ver contrato canónico en [TR-SPEC-101-05-controllers-rest](TR-SPEC-101-05-controllers-rest.md) §5.2. La pantalla envía cabecera + renglones + `accionGrabacion` + orígenes T5/T6.

#### GET `/api/v1/articulos` (carga)

**Query relevantes:** `q`, `page_size` (hasta 10 000 en precarga catálogo FE), `lista_precios`, `codigos` (CSV/array para batch), `solo_catalogo` (precios sin recalcular stock).

**Implementación:** `ArticuloCargaLookupService::buscar` → `PedidosWebSpArticuloCargaLookupRepository` / SP `pq_sp_pedidosweb_articulo_carga_lookup_list` (CC #29 C-2). Exclusión artículos BASE (`usa_esc = 'B'`) en el SP.

### 5.3 Capa de datos — CC #29 (slice B / C-2)

Lecturas y grabación de carga usan adapters SP en SQL Server (`PedidosWebSpCaller`); reglas de negocio (totales, transiciones T1–T6, `Modifica*`, mail) permanecen en PHP (`PedidoService`, `ComprobanteGrabacionValidator`).

| Flujo pantalla | Service PHP | SP principal (sqlsrv) |
|----------------|-------------|------------------------|
| Listado clientes selector | `VisibilityDataService::listVisibleClients` | `pq_sp_pedidosweb_visible_clientes_detail_list` |
| Cabecera + catálogos incrustados | `CabeceraInicialService` | `pq_sp_pedidosweb_cabecera_inicial_cliente_get`, `pq_sp_pedidosweb_carga_*_list` |
| Artículos carga | `ArticuloCargaLookupService` | `pq_sp_pedidosweb_articulo_carga_lookup_list` |
| Validación FK cabecera al grabar | `ComprobanteGrabacionValidator` | `pq_sp_pedidosweb_grabacion_cabecera_refs_check` |
| Persistencia pedido/presupuesto | `PedidoService` | `pq_sp_pedidosweb_pedido_*` (read/write/aux) |

Deploy: migraciones `2026_12_05_*` (checklist [D-CC-PQ-29-deploy-checklist-v1.4.0.md](D-CC-PQ-29-deploy-checklist-v1.4.0.md)). En SQLite/tests puede aplicar stub del caller sin SP reales.

### 5.4 OpenAPI y matriz

- [ ] Todas las operaciones §5.1 en Swagger con `security`, 401, 403, 422
- [x] `GET /config/parametros-carga` y `GET /articulos` en OpenAPI
- [ ] Filas en `matriz-permisos-mvp.md` con TR `TR-SPEC-101-10` / `TR-SPEC-101-05`

---

## 6) Cambios Frontend

### Pantallas / componentes
- `PedidosCargaPage.tsx` — layout único: toolbar botones, form cabecera DevExtreme, grid renglones (`DataGrid` o editor acordado), panel totales.
- API cliente: `frontend/src/features/pedidos/api/comprobanteApi.ts` (`fetchClientes`, `fetchCabeceraInicial`, `fetchArticulos*`, `grabarComprobante`, `fetchParametrosCarga`).
- Deuda cabecera: `CargaDeudaSaldoPanel.tsx` + `fetchDeudaPorCliente` (`consultaApi.ts`).
- Integración i18n: `pedidos.carga.*`, botones, validaciones.
- Post-grabación: si `mailEnviado === false`, toast informativo (ver TR-101-13 §6).

### data-testid sugeridos

| Control | data-testid |
|---------|-------------|
| Botón Grabar pedido | `btn-grabar-pedido` |
| Botón Grabar presupuesto | `btn-grabar-presupuesto` |
| Botón Cancelar | `btn-cancelar-carga` |
| Selector cliente | `cliente-select` |
| Orden clientes | `cliente-orden-select` |
| Columna precio neto unitario | `renglon-precio-neto-unitario` |
| Form cabecera | `form-cabecera-carga` |
| Grid renglones | `grid-renglones-carga` |
| Campo precio renglón | `renglon-precio` |
| Campo bonificación renglón | `renglon-bonificacion` |
| Lista precios cabecera | `cabecera-lista-precios` |
| Confirmación post-grabación | `dialog-confirmacion-grabar` |
| Toast fallo envío mail | `toast-mail-envio-fallido` |
| Panel saldo deuda | `carga-deuda-panel` |
| Popup detalle deuda | `carga-deuda-detalle-popup` |
| Equivalencia unidades renglón | `renglon-equivalencia-unidades` |
| Modal precarga stock | `articulos-cargando` |
| Contenedor página | `page-pedidos-carga` |

Usar `elementAttr` / `inputAttr` DevExtreme; no acoplar tests al DOM interno DX.

---

## 7) Plan de Tareas / Tickets

| ID | Tipo | Descripción | DoD |
|----|------|-------------|-----|
| T1 | Backend | Services transiciones T1–T6 + validación `Modifica*` | Unit tests matriz |
| T2 | Backend | Endpoints §5.1 + OpenAPI | Feature tests |
| T3 | Frontend | Pantalla DevExtreme + parametros | AC-02, AC-05 |
| T4 | Frontend | Flujos edición/copia/deep link | AC-08 |
| T5 | Tests | E2E §9 madre + conversión T6 | Playwright verde |
| T6 | Integración | Mail post-grabación (TR-101-13) | Log/mock |

### 7.1 Control de calidad PQ 04/06/2026 (cerrado)

| ID | Ámbito | Tarea | DoD |
|----|--------|-------|-----|
| T1 | API cliente | `displayExpr` `(codigo) {razonSocial} - {nombreFantasia}`; sort código/razón/fantasía | [x] FE `cargaCatalogos` + SelectBox |
| T2 | UI cabecera | Bonificación 3: rango **-99,99..99,99** | [x] `NumberBox` validación |
| T3 | API artículos | Excluir `usa_esc = 'B'` en browse carga | [x] scope `excluirArticulosBaseCarga` |
| T4 | Dominio | `calcularPrecioNetoUnitario` (lista, bonif renglón, bonif cabecera) | [x] FE + BE |
| T5 | UI grilla | Columna precio neto unitario; recálculo al cambiar cabecera/lista | [x] grilla + hooks |
| T6 | BD | Persistir en `precio_neto` existente (sin migración) | [x] `PedidoService` |
| T7 | Tests | Unit cálculo + scope BASE | [x] FE/BE tests |

**AC-CC:** CA-CC-01..03 de HU-101-004/005/006 cubiertos por implementación y tests donde aplica.

### 7.2 Control de calidad PQ 09/06/2026 (cerrado)

| ID | Ámbito | Tarea | DoD |
|----|--------|-------|-----|
| T1 | UI cliente | `SelectBoxDx` + cache sesión `fetchClientes` | [x] `PedidosCargaPage.tsx`, `comprobanteApi.ts` |
| T2 | UI artículos | Display `codigo - descripcion`; búsqueda lazy (mín. 4 chars; apertura 1 s) | [x] `useArticulosCargaDataSource.ts`, `cargaCatalogos.ts` |
| T3 | Precios | Recálculo batch al cambiar lista (`actualizarPreciosRenglonesPorLista`) | [x] FE + API `codigos` |
| T4 | Tests | Vitest + E2E carga grabar | [x] `mvp-section9.spec.ts` |
| T5 | Manual | `PedidosWeb.md` §6.2–6.7 | [x] Parte I |

**AC-CC3:** CA-CC3-01..06 de HU-101-005 cubiertos; QA manual PQ aprobado 09/06/2026.

### 7.3 Control de calidad PQ #5 (09/06/2026 — cerrado; fórmulas revisadas en CC PQ #6)

| ID | Ámbito | Tarea | DoD |
|----|--------|-------|-----|
| T1 | API artículos | Browse `GET /articulos` → `ArticuloCargaLookupService::buscar` con `disponibleNeto` y `disponibleNetoBase` | [x] |
| T2 | Producto | `pantalla-carga-comprobante-ui.md` §3.1 — fórmulas disponible artículo y base | [x] |
| T3 | Tests | PHPUnit lookup artículos + consulta stock | [x] |
| T4 | Manual | Display listbox con disponible y base entre paréntesis | [x] Parte I |

*Nota CC PQ #6 (17/06/2026):* disponible base corregido — agregado SUM por `base`; ver §7.4.

**AC-CC5:** CA-CC5-01..04 de HU-101-005 cubiertos; PHPUnit + QA manual PQ 11/06/2026.

### 7.4 Control de calidad PQ #6 (17/06/2026 — cerrado)

| ID | Ámbito | Tarea | DoD |
|----|--------|-------|-----|
| T1 | API artículos | `ArticuloCargaLookupService`: `disponibleNetoBase` con subconsulta `SUM(stock)` / `SUM(comprometido)` agrupada por `articulos.base` (no join `stock.cod_articulo = a.base`) | [x] alineado `StockConsultaService` §5 |
| T2 | Producto | `pantalla-carga-comprobante-ui.md` §3.1 + `consulta-stock.md` §5 — regla SUM explícita | [x] |
| T3 | Tests | `ArticuloCargaLookupServiceTest` — SQL con `[bs]` / `stock_base`; test funcional agregado base | [x] |
| T4 | Manual | Paréntesis listbox muestra disponible neto base (ej. AC01 → 177.100), no `comprometidoBaseWeb` | [x] QA PQ |

**AC-CC6:** CA-CC6-01..03 de HU-101-005.

### 7.5 Performance y concurrencia (23–24/06/2026 — cerrado)

| ID | Ámbito | Tarea | DoD |
|----|--------|-------|-----|
| T1 | Frontend | Precarga stock al montar; precios por lista (`solo_catalogo`); merge `mergeArticulosStockPrecios` | [x] `PedidosCargaPage.tsx`, `mergeArticulosStockPrecios.ts` |
| T2 | Frontend | Modal `PedidosCargaArticulosStockLoadPanel`; cliente y artículos bloqueados hasta stock inicial | [x] `data-testid` `articulos-cargando` |
| T3 | Frontend | Sin fetch puntual por artículo al agregar renglón; precios batch al cambiar lista | [x] `comprobanteApi.ts`, `actualizarPreciosRenglonesPorLista` |
| T4 | Backend | Lookup artículos vía SP CC #29 (`PedidosWebSpArticuloCargaLookupRepository`); hints de lectura en SQL del SP | [x] `ArticuloCargaLookupServiceTest`, `PedidosWebSpArticuloCargaLookupRepositoryTest` |
| T5 | Backend | Conexión `sqlsrv`: `READ UNCOMMITTED`; escrituras vía `SqlServerIsolation::transaction` | [x] `config/database.php`, `SqlServerIsolation.php` |
| T6 | Docs | Manual §6.7; `pantalla-carga-comprobante-ui.md` §3; [sqlserver-lecturas-sin-bloqueo.md](../../backend/sql/sqlserver-lecturas-sin-bloqueo.md) | [x] |

**AC-perf:** CA-CC3-03/04 de HU-101-005; sin regresión disponible base (CC #6).

---

## 8) Estrategia de Tests

- **Unit:** matriz transiciones; validación campos según `Modifica*`.
- **Unit UI:** render del pie de leyendas y verificación de `maxLength={60}` en los cinco `TextBox`.
- **Integration:** POST pedido/presupuesto 401/403/404/422; conversión T6 cierra 98.
- **E2E:** flujo prioritario SPEC madre; escenario precio deshabilitado cliente; copia comprobante.

---

## 9) Riesgos y Edge Cases

- **R1:** Convención API única: `comprobantes/grabar` + `comprobantes/copiar` (TR-101-05; cerrado D1 2026-06-02).
- **R2:** SPEC-001-04 pendiente — stub parametros con defaults documentados.
- **R3:** Estado `-1` bloqueado por ERP — UI debe mostrar mensaje y deshabilitar grabación.
- **R4:** T5 tratamiento pedido origen — alinear con HU-101-024 en service (no dejar pedido 0 editable).
- **R5:** Concurrencia dos pestañas editando mismo código — respuesta conflicto (`error` 4000).

---

## 10) Checklist final

### Checklist del slice
- [x] Matriz 6 transiciones OK (UI visibilidad botones + backend `grabarComprobante`)
- [x] Botones DevExtreme + testids
- [x] Parámetros `Modifica*` en UI y API
- [x] E2E camino feliz pedido (mock parametros-carga + articulos)

### Checklist normas transversales

- [ ] Endpoints con policy en código
- [ ] Matriz permisos actualizada
- [ ] OpenAPI coherente
- [ ] 401/403 documentados
- [ ] Envelope JSON respetado
- [ ] X-Paq-Cliente documentado
- [ ] Tests API 401/403
- [ ] Sin ampliación fuera de SPEC/HU/TR

---

## Archivos creados/modificados

(Post-implementación)

### Backend
- `ClienteCabeceraController`, `ArticuloController`, `ComprobanteController`, `ParametrosCargaController`
- `PedidoController`, `PresupuestoController` (GET edición)
- `VisibilityDataController` (listado clientes)
- `CabeceraInicialService`, `ArticuloCargaLookupService`, `PedidoService`, `ParametrosCargaService`
- Repositorios SP: `PedidosWebSpCabeceraInicialRepository`, `PedidosWebSpCargaCatalogoRepository`, `PedidosWebSpArticuloCargaLookupRepository`, `PedidosWebSpPedidoReadRepository`, `PedidosWebSpPedidoWriteRepository`

### Frontend
- `frontend/src/features/pedidos/pages/PedidosCargaPage.tsx`
- `frontend/src/features/pedidos/api/comprobanteApi.ts`
- `frontend/src/features/pedidos/components/CargaDeudaSaldoPanel.tsx`
- E2E: `frontend/tests/e2e/mvp-section9.spec.ts` (y specs de carga asociados)

### OpenAPI / Docs
- Matriz permisos
- Enlace TR-SPEC-101-13 (mail)

## CC PQ #12 — Parte I 30/08/2026

Saldo deuda en cabecera, equivalencia unidades, dirty leyendas y listbox sin stock para no-stockeables.

| ID | Tarea | Evidencia |
|----|-------|-----------|
| T1 | Widget saldo + Popup deuda | `PedidosCargaPage.tsx`, `isNativeApp()` branch |
| T2 | Modal renglón equivalencia + precio neto | modal renglón DX |
| T3 | Dirty leyendas en grabar | payload `leyenda*Dirty` → TR-101-04 |
| T4 | Listbox sin stock no-stockeable | API artículos `stockeable` |

Unificación delta CC PQ #12 update-01 (archivo `TR-SPEC-101-10-pantalla-carga-update-01.md` eliminado en Parte I).

## CC PQ #10 — Parte I 31/08/2026

UI cantidad única con conversión unidades venta en modal renglón.

| ID | Tarea | Evidencia |
|----|-------|-----------|
| T1 | Lectura param `CargaUnidadesVenta` | cabecera inicial / runtime |
| T2 | Modal un solo NumberBox + payload dual | modal renglón DX |
| T3 | Vitest conversión; mobile branch | tests FE |

Unificación delta CC PQ #10 incorporada previamente en esta TR base.

## Incidente cliente 2026-09-02 — importe al editar renglón y renglón eliminado

| ID | Tarea | Evidencia |
|----|-------|-----------|
| T1 | Modal: cantidad usuario local + importes desde par convertido | `PedidosCargaRenglonEditDialog.tsx` |
| T2 | Hidratar `equivalenciaVentas` (GET + catálogo artículos) | `comprobanteApi.mapRenglonFromApi`, `enrichRenglonesEquivalenciaVentas` |
| T3 | Eliminar renglón con updater funcional (`eliminarRenglonDeLista`) | `PedidosCargaRenglonesGrid.tsx`, mobile, asistente |

## CC PQ #13 — Parte I 13/09/2026

Los cinco campos de leyenda del componente compartido web/native limitan la entrada a 60 caracteres mediante `TextBox` DevExtreme, sin cambiar testids ni agregar HTML nativo.

| ID | Tarea | Evidencia |
|----|-------|-----------|
| T1 | Constante camelCase y `maxLength` en cinco controles | `ComprobanteLeyendasPie.tsx` |
| T2 | Preservar testids públicos | `leyenda-1`…`leyenda-5`, `leyendas-pie` |
| T3 | Regresión de propiedades DevExtreme | Vitest del componente |

Unificación delta CC PQ #13 (archivo `TR-SPEC-101-10-pantalla-carga-update.md` eliminado en Parte I 2026-09-13).

## CC PQ #17 — Parte I 21/09/2026

Sufijo ` (*)` en listbox browse de artículos especiales (web + native).

| ID | Tarea | Evidencia |
|----|-------|-----------|
| T1 | API browse `especial` | `ArticuloCargaLookupService.php` |
| T2 | Display FE | `cargaCatalogos.ts`, `comprobanteApi.ts` |
| T3 | Tests Vitest + E2E | `cargaCatalogos.test.ts`, `mvp-section9.spec.ts` |

Unificación delta CC PQ #17 (archivo `TR-SPEC-101-10-pantalla-carga-update.md` eliminado en Parte I 2026-09-21).
