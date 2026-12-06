# D — CC #29 slice 0 — Logs integración por SP

Jira: PIAPEDWEB-68 · TR: [TR-SPEC-101-27-cc29](TR-SPEC-101-27-cc29-acceso-sp-agente.md)

## Alcance

Migrar `LogIntegracionService` de Eloquent directo a adapter SP (patrón `PedidosWebSpParametroRepository`).

| Operación | SP |
|-----------|-----|
| Alta log | `pq_sp_pedidosweb_log_integracion_insert` |
| Listado paginado | `pq_sp_pedidosweb_log_integracion_list` |

Script: `backend/database/sp/pq_sp_pedidosweb_log_integracion_core.sql`.

Deploy: migración `2026_12_04_100000_deploy_pedidosweb_log_integracion_sp.php` (sqlsrv + tabla presente) o ejecución manual idempotente.

## Código

- `PedidosWebSpLogIntegracionRepository`
- `PedidosWebSpCaller` — fallback sqlite tests
- `LogIntegracionService` — sin `Model::query()`

## Evidencia

- `BusinessAccessAuditScannerTest::testLogIntegracionServiceNoLongerUsesEloquentQuery`
- `LogIntegracionServiceTest`
- `php artisan test --filter=BusinessAccessAuditScannerTest`

Gateway agente: pendiente contrato operación dedicada (gap Framework); SQL local vía SP cumple regla 74 en instalación directa.

## Siguiente slice (TR familia A)

Consultas pesadas (`StockConsultaService`, …) — requieren fichas SP + resultsets antes de D.