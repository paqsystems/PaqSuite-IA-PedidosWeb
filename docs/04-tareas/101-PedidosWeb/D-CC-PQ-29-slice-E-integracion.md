# Evidencia D — CC #29 slice E — Integración ERP

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice E](D1-CC-PQ-29-slice-E-integracion.md) |

## Cambios de código

- `PedidosWebSpCaller::callProcedurePositional` — EXEC con parámetros posicionales y validación de nombre.
- `PedidosWebSpIntegracionMaestroRepository` / `PedidosWebSpIntegracionTransaccionRepository` / `PedidosWebSpIntegracionExportComprobantesRepository`.
- Fachadas `MaestroSpRepository`, `TransaccionSpRepository`, `StoredProcedureExportComprobantesRepository` delegan al adapter SP.

## Matriz gateway (gap explícito)

| Contrato | SP ejemplo | SQL local | Gateway agente |
|----------|------------|-----------|----------------|
| Maestros apply/finalize | `pq_sp_integracion_maestros_*` | Sí | **No** (pendiente contrato AgentesClientes) |
| Transacciones apply/finalize | `pq_sp_integracion_transacciones_*` | Sí | **No** |
| Export comprobantes paginado | `pq_sp_integracion_export_comprobantes_list` | Sí | **No** |
| Log integración | `pq_sp_pedidosweb_log_integracion_*` | Sí | **No** |

Instalaciones con agente activo: operaciones de dominio PedidosWeb migradas en slices A–D siguen el mismo gap hasta release Framework acordado.

## Tests (sin smoke E2E en esta corrida)

```text
php artisan test --filter=PedidosWebSpIntegracionMaestroRepositoryTest
php artisan test --filter=BusinessAccessAuditScannerTest
php artisan test --filter=CatalogoMaestroHandlerTest
```

Smokes `IntegracionExportComprobantes*` y lotes maestros/transacciones: **pendientes** al cierre CC #29.

## Deploy

Sin migración nueva en slice E (SP de integración ya en pipeline TR-22/23/25). Deploy checklist **280000** sigue vigente para slices A–D.