# HU-101-076 — Carga pedidos: catálogo precarga vs búsqueda remota (CC #43)

Jira: [PIAPEDWEB-104](https://paqsystems.atlassian.net/browse/PIAPEDWEB-104)

| Campo | Valor |
|-------|--------|
| **ID** | HU-101-076-carga-articulos-busqueda-remota-cc43 |
| **SPEC origen** | [SPEC-101-10-update-cc-pq-43](../../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-43-2026-12-22-carga-articulos-catalogo-remoto.md) |
| **SPEC base** | [SPEC-101-10-pantalla-carga](../../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md) |
| **Épica Jira** | [PIAPEDWEB-103](https://paqsystems.atlassian.net/browse/PIAPEDWEB-103) |
| **GEN** | GEN-10 (parámetro general), GEN-11 (SelectBox proceso) |
| **Superficie** | **web** (`PedidosCargaPage`; pedido y presupuesto si comparten componente) |
| **Prioridad** | Must (bloqueo operativo Lacapol) |
| **Estado** | **Finalizado** (22/12/2026) — F / I cerrados |
| **F1** | [F1-VERIFICACION-CC-PQ-43](../../04-tareas/101-PedidosWeb/F1-VERIFICACION-CC-PQ-43-carga-articulos-busqueda-remota.md) |
| **F** | [F-CC-PQ-43-cierre-formal](../../04-tareas/101-PedidosWeb/F-CC-PQ-43-cierre-formal.md) |
| **TR relacionada** | [TR-SPEC-101-10-cc43-carga-articulos-busqueda-remota](../../04-tareas/101-PedidosWeb/TR-SPEC-101-10-cc43-carga-articulos-busqueda-remota.md) · [PIAPEDWEB-105](https://paqsystems.atlassian.net/browse/PIAPEDWEB-105) |
| **CC** | [CC #43](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-43--carga-pedidos-catálogo-artículos-congelamiento-web) — CC43-01 |

## Trazabilidad SPEC → HU

| SPEC (CA / decisión / A1) | Esta HU |
|---------------------------|---------|
| CA-43-01 default precarga | CA-01 |
| CA-43-02 sin precarga 10k al montar (remoto) | CA-02 |
| CA-43-03 combo vacío sin freeze | CA-03 |
| CA-43-04 umbral 4 + teclas disparo + `q` API | CA-04 |
| CA-43-05 sin ráfaga al tipear | CA-05 |
| CA-43-06 Lacapol / fixture grande | CA-06 |
| CA-43-07 precio/disponible coherentes | CA-07 |
| CA-43-08 parámetro GEN-10 + API/OpenAPI | CA-08 |
| CA-43-09 i18n hint + testid | CA-09 |
| Parámetro `ArticulosCargaBusquedaRemota` | RN-01, RN-02 |
| Cablear `useArticulosCargaDataSource` | Alcance; entregables TR |
| Modal precarga solo modo local | RN-03 |
| Refresh remoto última `q` confirmada | RN-04, AMB-M-43-02 |
| `solo_catalogo` false en búsqueda remota | RN-05, AMB-M-43-01 |
| Flag al montar pantalla | RN-06, AMB-M-43-03 |
| Cambio lista → invalidar combo | RN-07, AMB-M-43-07 |
| Excel / asistente fuera | Fuera de alcance |
| CC42-03 mobile | Fuera de alcance |
| Decisión «Agregar renglón» remoto (sin `articulosPreciosListos`) | RN-11, CA-02/06 |
| Decisión refresh remoto | RN-04, CA-10 |
| Auto-match único resultado | RN-09, CA-11 |
| Hipótesis H-01 freeze DOM | Contexto; CA-03/06 |
| Hipótesis H-03 hook sin cablear | Alcance FE; entregables TR |
| AMB-M-43-06 lista vacía + hint | CA-09 |
| Riesgo resultados &gt; 1000 | Riesgos B1; TR documenta tope |
| Riesgo default sin fila ERP | RN-01, CA-08 |

## Narrativa

Como **usuario que carga pedidos o presupuestos en PedidosWeb (web)**,  
quiero **elegir artículos sin que el navegador se congele cuando el catálogo es muy grande**,  
manteniendo **el comportamiento actual en instalaciones pequeñas**,  
para **poder operar en Lacapol y en Quento/Ankas con la misma versión del producto**.

## Contexto funcional

La pantalla de carga precarga hasta **10 000** artículos y filtra en el cliente. Con ~8 500 ítems el SelectBox degrada la UI. El acuerdo CC43 introduce un **parámetro general** que selecciona **precarga local** (default) o **búsqueda remota** con política ya implementada en hooks FE sin cablear. No se redefine el lookup de negocio en backend.

## Alcance incluido

- **Parámetro:** clave `ArticulosCargaBusquedaRemota` en `PQ_parametros_gral` (seed + lectura ERP); exposición **`articulosCargaBusquedaRemota`** en `GET /api/v1/config/parametros-carga` y OpenAPI.
- **Backend:** `PedidosWebParameterService` + `ParametrosCargaService`; default **`false`** si falta fila (patrón `CargaUnidadesVenta`).
- **Frontend:** `PedidosCargaPage` — rama por flag: precarga actual vs `useArticulosCargaDataSource` + política `articulosCargaLoadPolicy`.
- **UX remoto:** hint i18n (≥4 caracteres, Enter/Tab/flechas); sin modal `PedidosCargaArticulosStockLoadPanel` por precarga masiva; cliente no bloqueado por espera de catálogo completo.
- **i18n:** claves nuevas en **es, en, pt, fr, it**; `data-testid` existentes estables.
- **Tests:** Vitest política/remoto (existentes + cobertura flag); PHPUnit mínimo del parámetro en servicio API.
- **SoT producto:** [pantalla-carga-comprobante-ui.md](../../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md) §3.0 (ya documentado en SPEC A).
- **Artefactos técnicos (referencia TR):** `PedidosWebParameterService`, `ParametrosCargaService`, `ParametrosCargaController`; `PQ_PARAMETROS_GRAL.PedidosWeb.seed.json`; `OpenApiGetsSchemas.php` / `api-docs.json`; `PedidosCargaPage.tsx`; `useArticulosCargaDataSource.ts`, `articulosCargaLoadPolicy.ts`, `articulosCargaRemoteLoad.ts`; tipo `ParametrosCarga` en `comprobanteApi.ts`; `PedidosCargaArticulosStockLoadPanel.tsx` (solo rama precarga).

## Fuera de alcance

- CC42-03 freeze artículos **mobile** (parámetro en API para TR futura; sin rama `isNativeApp()` en esta HU).
- Importación Excel, asistente IA y otros flujos de carga masiva de ítems (AMB-M-43-05).
- Heurística automática por tamaño de catálogo (solo configuración explícita del parámetro).
- Cambios de fórmula stock/disponible (CC #5/#6) o nuevo motor SP.
- Bootstrap destructivo de BD.

## Reglas de negocio

| ID | Regla |
|----|--------|
| **RN-01** | **`ArticulosCargaBusquedaRemota = false`** (default): se mantiene precarga stock 10 000, precios por lista, búsqueda local DX y modal inicial según SoT §3.1 precarga. |
| **RN-02** | **`ArticulosCargaBusquedaRemota = true`**: al montar la pantalla **no** se ejecuta precarga masiva de catálogo (`q=` vacío con `page_size=10000`). |
| **RN-03** | Modo remoto: **no** mostrar ni exigir el popup de precarga de stock para habilitar cliente; reglas de lista de precios y cliente siguen las de cabecera actuales. |
| **RN-04** | Modo remoto: botón **refresh** (`articulosRefresh`) re-lanza la **última búsqueda confirmada** (misma `q` y lista); no-op si nunca hubo búsqueda válida. |
| **RN-05** | Modo remoto: cada búsqueda confirmada llama `searchArticulos(q, lista, page_size≤1000)` con **`solo_catalogo` desactivado** (stock/disponible + precios de lista en la misma respuesta). |
| **RN-06** | El flag se lee con **`fetchParametrosCarga` al montar** la pantalla; cambiar el parámetro en GEN-10 requiere **reentrar** al proceso (sin hot-reload obligatorio). |
| **RN-07** | Cambio de **lista de precios** en cabecera: invalidar resultados del combobox remoto y exigir nueva búsqueda; renglones ya cargados actualizan precios con el mecanismo existente de la pantalla. |
| **RN-08** | Umbral de búsqueda remota: **mínimo 4 caracteres**; disparo solo con **Tab, Enter, ArrowDown, ArrowUp**; tipeo sin esas teclas **no** dispara API. |
| **RN-09** | Tras búsqueda remota, si queda **un solo** ítem, aplica auto-selección existente (`tryAutoSelectSingleMatch`). |
| **RN-10** | Sin **lista de precios** válida en cabecera, el combobox `articulo-select` permanece **deshabilitado** (precarga y remoto). |
| **RN-11** | Modo remoto: **Agregar artículo** habilitado cuando la lista de precios está lista y **no** hay carga remota en curso; **no** se exige `articulosPreciosListos` por precarga masiva. |

## Criterios de aceptación

Etiqueta **web** salvo donde se indique regresión multi-tenant.

- [ ] **CA-01 (web):** Con parámetro **inactivo** (default): smoke catálogo pequeño (Quento/Ankas o mock) — precarga, modal stock, búsqueda local, agregar renglón **sin regresión** observable.
- [ ] **CA-02 (web):** Con parámetro **activo**: al abrir `/pedidos/carga` **no** se observa request `articulos` con `q` vacío y `page_size=10000` (ni par precarga stock+precios masiva equivalente).
- [ ] **CA-03 (web):** Parámetro activo: abrir combobox `articulo-select` sin búsqueda previa — UI **interactiva**; sin miles de opciones en DOM (inspección manual o E2E acotado).
- [ ] **CA-04 (web):** Parámetro activo: con &lt;4 caracteres, Enter/Tab **no** llaman API; con ≥4 y Enter/Tab/flechas, request lleva **`q`** y `page_size` ≤ 1000 con `lista_precios` de cabecera.
- [ ] **CA-05 (web):** Parámetro activo: Vitest confirma que tipeo sin tecla de disparo **no** multiplica llamadas a `searchArticulos` (política + remote load).
- [ ] **CA-06 (web):** En Lacapol (`ArticulosCargaBusquedaRemota=true`) o fixture grande: búsqueda acotada → selección → **Agregar artículo** completan flujo sin freeze al abrir listado vacío.
- [ ] **CA-07 (web):** Ítem seleccionado en modo remoto muestra disponible/precio coherente con respuesta API (mismo formato §3.2 SoT UI).
- [ ] **CA-08 (web):** Parámetro visible en **parámetros generales** (GEN-10); API devuelve el booleano; OpenAPI actualizado; instalación nueva con default **false** en seed.
- [ ] **CA-09 (web):** Hint modo remoto traducido en **5 locales**; `articulo-select`, `articulosRefresh`, `articulos-cargando` (solo precarga) sin rotura de tests E2E que los usen.
- [ ] **CA-10 (web):** Parámetro activo: tras una búsqueda confirmada, pulsar `articulosRefresh` **reconsulta** con la misma `q` y lista (sin obligar a reescribir); si nunca hubo búsqueda válida, refresh **no** dispara precarga masiva ni error visible obligatorio.
- [ ] **CA-11 (web):** Parámetro activo: búsqueda que devuelve **un único** artículo deja el ítem **seleccionado** en el combobox (auto-match).

## Escenarios Gherkin

```gherkin
Feature: Catálogo artículos en carga de pedidos (CC 43)

  Scenario: Instalación pequeña mantiene precarga local
    Given el parámetro ArticulosCargaBusquedaRemota está inactivo
    When abro la carga de pedidos
    Then se precarga el catálogo de stock como hoy
    And puedo buscar artículos con filtro local en el combobox

  Scenario: Lacapol evita precarga masiva
    Given el parámetro ArticulosCargaBusquedaRemota está activo
    When abro la carga de pedidos
    Then no se descarga el catálogo completo de artículos al montar
    And el combobox de artículos está vacío hasta que busco

  Scenario: Búsqueda remota con confirmación
    Given el parámetro ArticulosCargaBusquedaRemota está activo
    And tengo lista de precios válida en cabecera
    When escribo "TABL" en el combobox de artículos
    And pulso Enter
    Then el sistema consulta artículos con q "TABL" en el servidor
    And puedo seleccionar un resultado y agregarlo al comprobante

  Scenario: Umbral de cuatro caracteres
    Given búsqueda remota activa
    When escribo "TAB" y pulso Enter
    Then no se llama a la API de artículos
    When escribo "TABL" y pulso Tab
    Then se llama a la API de artículos con q "TABL"

  Scenario: Refresh repite última búsqueda confirmada
    Given búsqueda remota activa
    And confirmé búsqueda con q "TABL" y obtuve resultados
    When pulso el botón actualizar catálogo de artículos
    Then el sistema vuelve a consultar artículos con q "TABL"
    And no descargo el catálogo completo sin q

  Scenario: Cambio de lista invalida resultados del combobox
    Given búsqueda remota activa
    And confirmé una búsqueda con lista de precios L1
    When cambio la lista de precios en cabecera a L2
    Then los resultados previos del combobox no siguen vigentes para agregar
    And debo confirmar una nueva búsqueda para elegir artículo bajo L2

  Scenario: Un solo resultado se auto-selecciona
    Given búsqueda remota activa
    When confirmo búsqueda que devuelve un único artículo
    Then ese artículo queda seleccionado en el combobox
```

## Entregables esperados (TR)

| Área | Entregable |
|------|------------|
| ERP / seed | Fila `ArticulosCargaBusquedaRemota` en seed PedidosWeb + nota deploy GEN-34 |
| Backend | Getter en `PedidosWebParameterService`; campo en `ParametrosCargaService::forUser`; OpenAPI `ParametrosCargaResultado`; test Feature/Unit del JSON |
| Frontend | Rama flag en `PedidosCargaPage`; wiring `useArticulosCargaDataSource`; hint i18n `pedidos.carga.*` (5 locales); `ParametrosCarga` tipado |
| Tests | Vitest: política 4 chars + remote load + test de página/mount mock (sin `page_size=10000` si flag true) |
| Verificación | Smoke Lacapol o tenant con flag true; regresión Quento/Ankas con default false |
| Docs | TR referencia SPEC + HU; sin cambio de contrato `GET /articulos` salvo uso `q` |

## Supuestos explícitos

- Hooks `useArticulosCargaDataSource` y tests asociados son la referencia de comportamiento remoto.
- Lacapol activará el parámetro en **true** vía operación/parámetros, no por código automático.
- `PedidosCargaPage` sirve pedido y presupuesto; la misma rama aplica a ambos.
- Rendimiento del SP con `q` es aceptable para smoke; tuning queda fuera salvo hallazgo en F1.
- Tras deploy, Lacapol habilita el parámetro con update de instalación / ABM GEN-10; Quento no requiere cambio (default false).
- Tests E2E existentes de carga pueden **mockear** `parametros-carga` para fijar la rama; no asumen catálogo 8k en CI.

## Preguntas abiertas

- Ninguna bloqueante para TR (A1 + B1).

## Riesgos de ambigüedad

- Regresión al cambiar lista con renglones ya cargados (mitigar en TR con test de `actualizarPreciosRenglonesPorLista`; SPEC riesgo «Regresión precios»).
- Operadores deben aprender Enter/Tab (hint CA-09 + smoke Lacapol; SPEC riesgo UX).
- Más de **1000** resultados para un `q` amplio: usuario debe afinar búsqueda (aceptado en SPEC; TR documenta, sin paginación cliente).
- Cooldown ante error de red en remote load (comportamiento ya en `articulosCargaRemoteLoad`; TR alinea con tests existentes, sin cambiar contrato API).
- Confundir modal `articulos-cargando` (solo precarga) con estado loading del combobox en refresh remoto — TR define loading UX en `articulosRefresh`.

## Adopción SDK (no reimplementar)

- Parámetro nuevo vía **GEN-10** `ParametrosGeneralesPage` + catálogo seed host; sin ABM fork.
- Combobox **GEN-11** / `SelectBoxDx`; política remota en host, no segundo motor DX.
- Envelope **GEN-20** en `fetchParametrosCarga` / `searchArticulos` existentes.

## Cierre B1 (22/12/2026)

| Campo | Valor |
|-------|--------|
| **Método** | Skill `enrich-user-story` |
| **Evidencia** | SPEC-101-10-update CC43 (A + A1); HU RN-01…11 / CA-01…11; 7 escenarios Gherkin |
| **Veredicto** | **Lista para TR: Sí** |

## Veredicto B1

**Lista para TR:** **Sí**

## Historial

| Fecha | Evento |
|-------|--------|
| 22/12/2026 | **Parte B** — HU creada desde SPEC CC43 (A + A1) |
| 22/12/2026 | **Parte B1** — enriquecida; CA-10/11; entregables TR; veredicto lista para C |
| 22/12/2026 | **Parte C** — TR-SPEC-101-10-cc43 · PIAPEDWEB-105 |
| 22/12/2026 | **Parte D–E** — implementación + tests |
| 22/12/2026 | **Parte F1 / F** — smoke PQ demo aprobado |
| 22/12/2026 | **Parte I** — Finalizado |