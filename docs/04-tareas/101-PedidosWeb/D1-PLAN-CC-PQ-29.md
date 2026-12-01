# D1 — Plan de implementación CC #29 — SP/gateway

Jira: [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

| Campo | Valor |
|-------|--------|
| **SPEC** | [SPEC-101-27-cc29-acceso-sp-agente-update](../../05-open-spec/updates/101-PedidosWeb/SPEC-101-27-cc29-acceso-sp-agente-update.md) |
| **HU** | [HU-101-064-cc29-acceso-sp-agente-update](../../03-historias-usuario/updates/101-PedidosWeb/HU-101-064-cc29-acceso-sp-agente-update.md) |
| **TR** | [TR-SPEC-101-27-cc29-acceso-sp-agente-update](../../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-27-cc29-acceso-sp-agente-update.md) |
| **Estado** | **Pendiente de Revisión** — D1 01/12/2026 |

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

## Estado

D1 completado el 01/12/2026. La implementación queda en **Pendiente de
Revisión** hasta completar los tests y la verificación F1/F.
