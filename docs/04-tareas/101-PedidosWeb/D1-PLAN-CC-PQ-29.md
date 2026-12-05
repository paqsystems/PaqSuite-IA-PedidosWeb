# D1 — Plan de implementación CC #29 — SP/gateway

Jira: [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

| Campo | Valor |
|-------|--------|
| **SPEC** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) § CC #29 |
| **HU** | [HU-101-064-adopcion-audit-sp-gateway-cc29](../../03-historias-usuario/101-PedidosWeb/HU-101-064-adopcion-audit-sp-gateway-cc29.md) |
| **TR** | [TR-SPEC-101-27-cc29-acceso-sp-agente](TR-SPEC-101-27-cc29-acceso-sp-agente.md) |
| **Estado** | **D1 actualizado** — 05/12/2026 (iteración 2 slice A) |

## Alcance entendido

El objetivo de esta entrega es hacer verificable el acceso de negocio por SP o
gateway y migrar los slices cuya vía contractual ya pueda cerrarse. No se
consideran migraciones ni el despliegue de SP como consultas de negocio.

La revisión está condicionada por una limitación real del repositorio: el
Framework instalado expone adapters DualPath para capacidades GEN, pero no
expone un contrato genérico de gateway para las tablas de dominio
`pq_pedidosweb_*`. Por eso no se debe ocultar el gap creando una implementación
local que siga usando Query Builder bajo otro nombre.

## Inventario técnico inicial

| Familia | Archivos/superficies | Hallazgo D1 |
|---------|----------------------|-------------|
| Consultas | `StockConsultaService`, `DeudaConsultaService`, `ChequesConsultaService`, `HistorialVentasConsultaService`, `DetallePedidosConsultaService`, `ConsultaListadoService` | Acceso Query Builder/Eloquent directo; requiere contratos SP de dominio |
| Carga | `PedidoService`, `PedidoDetalleRepository`, `CabeceraInicialService`, `ComprobanteGrabacionValidator` | Acceso Eloquent/Query Builder; requiere SP transaccional y contrato de errores |
| Catálogos | `ArticuloRepository`, `ArticuloCargaLookupService`, `ParametrosConsultaService`, herramientas de asistente | Acceso directo; debe converger a adapters compartidos |
| Dashboard/visibilidad | `DashboardOperativoService`, `VisibilityDataService` y resolvers | Acceso directo y listas derivadas; requiere SP con JOIN/EXISTS |
| Integración | `MaestroSpRepository`, `TransaccionSpRepository`, `StoredProcedureExportComprobantesRepository` | Ya usa SP; verificar gateway/firma y conservar |
| GEN | `PedidosWebGenCapabilitiesServiceProvider` | Tareas, emisiones, empresas y otros bindings SDK ya usan adapters SP/DualPath; no duplicar |
| Bootstrap/DDL | `PedidosWebSchemaBootstrap`, migraciones, deployers | Excepción de instalación; fuera del runtime de negocio |

## Impacto por capa

### Base de datos

- Documentar una ficha SP por operación antes de implementar.
- Agregar únicamente scripts `CREATE OR ALTER PROCEDURE` idempotentes cuando
  exista contrato aprobado.
- No ejecutar scripts sobre la base configurada durante esta tarea.
- No usar DROP, TRUNCATE, `migrate:fresh` ni bootstrap destructivo.

### Backend

- Crear un puerto de ejecución de contrato para separar service de adapter.
- Reutilizar `AgentGatewayClient` y el patrón `DualPath*` del Framework cuando
  exista una operación GEN equivalente.
- Para dominio PedidosWeb, no inventar fallback SQL local dentro del adapter
  gateway; registrar el gap del contrato de agente si no existe.
- Migrar por familia solo cuando la ficha SP/gateway esté completa.

### Frontend web/mobile

- No se prevén cambios visuales.
- Mantener exactamente los DTOs, paginación, permisos y envelopes.
- No portar DataGrid desktop, pivot, Excel ni administración de seguridad a
  native.

### Tests

- Test estático del inventario y de prohibiciones de acceso directo en slices
  migrados.
- Unit tests de adapters y DTOs.
- Fake gateway con operación y payload tipados.
- Integración SP solo cuando el SP esté desplegado en una base de pruebas.
- API 401/403/envelope para rutas modificadas.

### Documentación/DevOps

- Mantener manifiesto de SP y runbook GEN-34 separados del runtime.
- Registrar cada gap de Framework/Agent en la matriz de contratos.
- No modificar pins ni regenerar locks en esta TR.

## Orden de implementación

1. Publicar la matriz de inventario y el guard estático de acceso.
2. Implementar contratos/adapters para una familia con SP disponible.
3. Añadir fake gateway y tests equivalentes.
4. Migrar el service de la familia sin alterar el contrato API.
5. Repetir por familia solo con contrato aprobado.
6. Dejar explícitos los procesos bloqueados por ausencia de SP/gateway,
   evitando declarar compatibilidad no demostrada.

## Riesgos y bloqueos

- La migración total de las consultas y grabaciones de dominio necesita SP y
  operaciones de agente que no están presentes en este repositorio ni en el
  SDK instalado.
- Crear nombres de operación sin implementar el receptor en el agente daría
  una falsa compatibilidad.
- Ejecutar pruebas contra `backend/.env` podría escribir datos de una base ERP;
  por eso solo se permiten fakes, tests aislados o una base dedicada autorizada.

## Decisión D1

Se implementa el guard/inventario y los adapters GEN ya disponibles. Las
familias de dominio sin contrato SP/gateway quedan como **gap explícito** y no
se marca el CC como Finalizado hasta contar con el contrato y evidencia local +
agente.

## Iteración 2 — slice 0 (hecho) y slice A (plan)

| Iteración | Entregable | Estado |
|-----------|------------|--------|
| Guard + inventario | `BusinessAccessAuditScanner`, comando audit | **D** hecho |
| Slice 0 logs integración | [D-CC-PQ-29-slice-log-integracion-sp](D-CC-PQ-29-slice-log-integracion-sp.md) | **D** hecho |
| **Slice A-0 visibilidad** | [D-CC-PQ-29-slice-A-0-visible-clientes-sp](D-CC-PQ-29-slice-A-0-visible-clientes-sp.md) | **D** hecho |
| **Slice A consultas** | [D1-CC-PQ-29-slice-A-consultas](D1-CC-PQ-29-slice-A-consultas.md) | **D** slice A completo |
| **Slice B carga** | [D1-CC-PQ-29-slice-B-carga](D1-CC-PQ-29-slice-B-carga.md) | **D** completo |
| **Slice C catálogos** | [D1-CC-PQ-29-slice-C-catalogos](D1-CC-PQ-29-slice-C-catalogos.md) — C-1…C-3 hechos | **D** C-4 pendiente |

La tabla de contratos SP de la TR §4 queda **completada para slice A** en el
documento slice A. Slices B–F siguen en gap hasta su propio D1.

## Estado

D1 global (01/12/2026) + **D1 slice A** (05/12/2026). Implementación slice A en
**Pendiente de Revisión** hasta cerrar sub-slices y F1/F del CC completo.
