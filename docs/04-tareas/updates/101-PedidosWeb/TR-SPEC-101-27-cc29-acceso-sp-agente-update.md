# TR-SPEC-101-27-update CC #29 — Acceso de negocio por SP/gateway

Jira: [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

| Campo | Valor |
|-------|--------|
| **TR origen** | Nueva TR derivada de [SPEC-101-27-cc29-acceso-sp-agente-update](../../../05-open-spec/updates/101-PedidosWeb/SPEC-101-27-cc29-acceso-sp-agente-update.md) |
| **HU relacionada** | [HU-101-064-cc29-acceso-sp-agente-update](../../../03-historias-usuario/updates/101-PedidosWeb/HU-101-064-cc29-acceso-sp-agente-update.md) |
| **SPEC update** | [SPEC-101-27-cc29-acceso-sp-agente-update](../../../05-open-spec/updates/101-PedidosWeb/SPEC-101-27-cc29-acceso-sp-agente-update.md) |
| **Estado** | **Pendiente de Revisión** — D 01/12/2026 |
| **Prioridad** | Must |

## 1) Objetivo técnico

Auditar y reemplazar, por slices verificables, el acceso directo a datos de
negocio en PedidosWeb por adapters que ejecuten stored procedures localmente o
por el contrato gateway cuando la instalación tenga `agent_id` y `client_id`.

El trabajo debe preservar los DTOs, envelopes, permisos, visibilidad,
paginación, orden y reglas de negocio actuales.

## 2) Matriz de familias

| Slice | Código objetivo | Evidencia inicial | Resultado requerido |
|-------|-----------------|-------------------|---------------------|
| A | Consultas | `StockConsultaService`, `DeudaConsultaService`, `ChequesConsultaService`, `HistorialVentasConsultaService`, `DetallePedidosConsultaService`, `ConsultaListadoService` | Repository/adapters SP y gateway por consulta |
| B | Carga | `PedidoService`, `PedidoDetalleRepository`, `CabeceraInicialService`, `ComprobanteGrabacionValidator` | Lecturas y persistencia por contratos SP |
| C | Catálogos/asistente | `ArticuloRepository`, `ArticuloCargaLookupService`, `CargaAsistente/*`, parámetros y clientes | Adapter compartido; sin SQL en tools |
| D | Dashboard/visibilidad | `DashboardOperativoService`, `VisibilityDataService` | SP con filtros de visibilidad equivalentes |
| E | Integración | `Integracion/*`, exportaciones y logs | Conservar SP existente; documentar gaps y completar adapters |
| F | GEN adoptado | seguridad, emisiones, tareas, pivots, layouts y Excel | Verificar bindings SDK/SP; no duplicar implementación GEN |

La implementación puede dividir cada slice en TR internas solo después de
documentar el contrato de cada SP.

## 3) Contrato de adapter

Cada familia debe definir:

- interfaz PHP con operaciones de negocio y DTOs;
- nombre estable del SP por operación;
- parámetros tipados, incluyendo tenant, usuario y filtros;
- resultsets y regla de paginación/orden;
- adapter SQL local;
- adapter gateway/fake para pruebas;
- binding en el service provider;
- script de despliegue idempotente del SP;
- prueba de equivalencia local/gateway.

No se permite que el controller o service arme SQL ni seleccione tablas
directamente. Las reglas de visibilidad se expresan en el contrato SP mediante
JOIN/EXISTS o filtros escalares, no con listas PHP de tamaño incierto.

## 4) Contratos SP a definir en D1

Antes de D, el plan técnico debe completar esta tabla con nombres y firmas
concretas:

| Familia | Operaciones mínimas |
|---------|---------------------|
| Consultas | `list`, `count`/metadatos cuando aplique, detalle y paginación |
| Carga | lectura inicial, validación, alta, actualización y eliminación permitida |
| Catálogos | búsqueda paginada por catálogo y resolución unitaria |
| Asistente | cada tool debe reutilizar el adapter de su dominio |
| Dashboard | agregados por período y visibilidad |
| Integración | aplicar/finalizar/consultar según contratos existentes |
| GEN | nombres provistos por `laravel-core`; no inventar reemplazos |

La firma lógica debe ser la misma para SQL local y gateway. Si un contrato no
existe en el SDK Framework, se debe registrar como gap de Framework antes de
copiar o crear un motor alternativo en PedidosWeb.

## 5) Criterios de aceptación técnicos

- **TR-CA-01:** Inventario de acceso con archivo, método, operación, contrato
  SP, modo local/gateway y excepción si aplica.
- **TR-CA-02:** No quedan accesos directos de negocio en los slices incluidos.
- **TR-CA-03:** No se agregan `whereIn()` con conjuntos runtime de tamaño
  incierto ni `IN (SELECT ...)` como atajo.
- **TR-CA-04:** El adapter valida nombres de SP y usa parámetros ligados.
- **TR-CA-05:** El gateway no acepta SQL arbitrario.
- **TR-CA-06:** Los endpoints conservan envelope GEN-20 y códigos de error
  existentes.
- **TR-CA-07:** Hay tests unitarios con fake, contrato SP y smoke local/gateway.
- **TR-CA-08:** No hay DROP, TRUNCATE, `migrate:fresh` ni bootstrap
  destructivo.

## 6) Contrato API y autorización

Esta TR no agrega rutas públicas nuevas. Se modifican internamente las rutas
existentes de las familias incluidas, conservando:

- Bearer/Sanctum y permiso vigente por endpoint;
- `X-Paq-Cliente` en tenancy MONO;
- HTTP 401/403/422/500 según el contrato actual;
- envelope `{ error, respuesta, resultado }`, con `error: 0` en éxito y
  `resultado` siempre objeto;
- OpenAPI actualizado si cambia una firma, paginación o respuesta observable.

El adapter no puede omitir ni reemplazar la autorización del controller,
middleware o policy existente.

## 7) Datos, SP y gateway

Para cada operación migrada se debe conservar una ficha con:

| Campo | Obligatorio |
|-------|-------------|
| Operación/proceso | Sí |
| SP local | Nombre `dbo.*` y versión de despliegue |
| Parámetros | Nombre, tipo, nulabilidad y orden |
| Resultsets | Columnas, tipos, orden y semántica |
| Gateway | Nombre lógico del contrato y payload tipado |
| Visibilidad | Regla comercial equivalente y fuente |
| Paginación | Página, tamaño, total y orden estable |
| Errores | Mapeo al envelope existente |

Los nombres concretos no se inventan en el host: se toman del SDK si el
contrato existe; para dominio PedidosWeb se definen en el artefacto SP y se
registran en el manifiesto de instalación antes de D.

## 8) Estrategia de pruebas

| Nivel | Cobertura |
|-------|-----------|
| Unitario | Adapter, mapeo DTO, validación de parámetros y errores |
| Fake gateway | Misma entrada que SQL local y respuesta equivalente |
| Integración SQL | SP desplegado, resultsets, paginación y visibilidad |
| API | 200/401/403/422, envelope, tenant y permisos |
| Regresión | Procesos de carga, consultas y asistente afectados |
| Estático | Sin `DB::select`/Query Builder de negocio en slices; sin `whereIn` runtime incierto |

No se requiere conexión a una base productiva para validar el wiring; los tests
que necesiten SP ausente deben marcarse como skip explícito o usar fixture
controlada, sin crear ni eliminar todo el esquema.

## 9) Plan de ejecución

1. Levantar inventario estático y separar excepciones permitidas.
2. Confirmar en A1 los contratos y límites de cada familia.
3. Generar DTOs/interfaces y contratos SP en C/C1.
4. En D1 cerrar nombres, firmas, SP, bindings y fixtures.
5. Implementar una familia por vez, empezando por consultas.
6. Ejecutar tests de cada familia antes de pasar a la siguiente.
7. Verificar trazabilidad y evidencia en F1/F.

## 10) Checklist normas transversales

- [ ] Endpoints modificados mantienen policy y matriz de permisos.
- [ ] OpenAPI refleja cualquier cambio observable.
- [ ] 401/403 están cubiertos donde aplica.
- [ ] Envelope GEN-20 respetado (`error` entero, `resultado` objeto).
- [ ] `X-Paq-Cliente` preservado donde aplica.
- [ ] SQL de negocio solo mediante SP/gateway.
- [ ] Sin ampliación de alcance fuera de SPEC/HU/TR.

## 11) Fuera de alcance técnico

- Operaciones destructivas de base.
- Reescritura del gateway Framework.
- Migración de tablas de negocio a otra base.
- Cambios de UI no necesarios para conservar el contrato API.

## 12) Revisión C1 — ambigüedad de la TR

| Eje | Veredicto |
|-----|-----------|
| Alcance | La TR está contenida en la HU y SPEC; se divide por familias sin agregar dominio nuevo. |
| API | Se preservan rutas, permisos, headers y envelope; los cambios observables exigen OpenAPI. |
| Datos | La ficha obligatoria fuerza nombre, firma, resultsets y contrato gateway antes de D. |
| Seguridad | El adapter no saltea middleware/policy y no envía SQL libre al agente. |
| Tests | Hay estrategia local, fake gateway, API, integración y análisis estático. |
| Dependencias | SDK/core y manifiesto SP se verifican en D1 antes de cada familia. |

**Veredicto C1: Apto con observaciones.** Puede pasar a D1 porque no hay
contrato funcional indefinido: cada contrato concreto es un entregable
obligatorio de D1 antes de implementar la familia correspondiente. No se puede
comenzar D de una familia cuya ficha SP/gateway no esté completa.

## 13) Estado

TR generada en Parte G y revisada en C1 — 01/12/2026. Queda **Especificado**
para D1, con la observación indicada.
