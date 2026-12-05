# Plan de implementación — CC #29 slice F — GEN adoptado

Jira: [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

| Campo | Valor |
|-------|--------|
| **TR** | [TR-SPEC-101-27-cc29-acceso-sp-agente](TR-SPEC-101-27-cc29-acceso-sp-agente.md) § slice F |
| **Estado** | **Cerrado** — 05/12/2026 |

## Alcance

Verificar **bindings** GEN en `PedidosWebGenCapabilitiesServiceProvider` y eliminar **acceso duplicado** a datos en servicios host que ya tienen adapter SP/SDK. **No** reimplementar emisiones, tareas, pivots ni layouts del Framework.

## Bindings GEN verificados (sin cambio de contrato)

| GEN | Contrato SDK | Binding PedidosWeb |
|-----|----------------|-------------------|
| GEN-06 | `SecurityRolesPage`, `UsuariosAdminPage`, … | Repositorios `StoredProcedure*` / adapters SP admin |
| GEN-10 | `ParametroRepository` | `PedidosWebSpParametroRepository` → `pq_sp_pedidosweb_parametros_*` |
| GEN-11 / 12 | Grillas / pivots | `GridLayout*`, `ConsultaPivot*` vía laravel-core + SP host |
| GEN-13 | Tareas programadas | `TaskExecutionServiceFactory`, backup RDS/disco |
| GEN-14 | `ExcelImportRepository` | `PedidosWebSpExcelImportRepository` (catálogo + staging) |
| GEN-15 | `EmissionRepository` | `ConfigFallbackEmissionRepository` + `StoredProcedureEmissionRepository` |
| GEN-19 | Tenancy headers | Sin cambio en esta corrida |

## Cambios host (slice F)

| Superficie | Antes | Después |
|------------|-------|---------|
| `PedidosWebParameterService` | `PqParametrosGral::query()` | `ParametroRepository::listByPrograma` (SP) |
| `PedidoIndividualGenExcelImportHandler` | `PqExcelProceso::query()` duplicado | `PedidosWebSpExcelImportRepository::findActiveProcesoWithCampos` |
| `PedidosWebExcelImportValidationOrchestrator` | Eloquent + `DB::table` staging | Adapter SP para proceso/campos y conteo de filas |

## Excluido / residual documentado

- **Menú host** (`AuthorizedMenuBuilder` + `PqMenu`): contrato menú GEN-07; fuera del alcance de reemplazo en F.
- **Excel legacy** (`ExcelTemplateService`, `ExcelImportAccessService`, jobs legacy): catálogo fuera de ruta GEN-14 principal; no migrados en F.
- **Gateway agente** en capacidades GEN: mismo gap que slices D/E hasta contrato Framework.

## Checklist F

- [x] Matriz bindings documentada
- [x] `PedidosWebParameterService` vía SP parámetros
- [x] Handlers GEN-14 sin Eloquent duplicado en capa servicio
- [x] Tests auditoría `BusinessAccessAuditScannerTest` + unit parámetros
- [ ] Smokes Excel / emisiones / admin seguridad — **diferidos** (cierre CC #29)