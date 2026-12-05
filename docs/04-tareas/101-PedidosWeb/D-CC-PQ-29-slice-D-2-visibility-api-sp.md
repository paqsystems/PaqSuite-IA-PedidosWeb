# Evidencia D — CC #29 slice D-2 — API visibilidad vía SP

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice D](D1-CC-PQ-29-slice-D-dashboard-visibilidad.md) § D-2 |
| **Servicio** | `VisibilityDataService` (fachada) |
| **Adapter** | `PedidosWebSpVisibilityDataRepository` |

**SP:** `pq_sp_pedidosweb_visible_clientes_detail_list`, `_visible_cliente_get`, `_visible_contactos_list`, `_visible_comprobante_get`, `pq_sp_pedidosweb_visibility_dashboard_resumen_get` — `database/sp/pq_sp_pedidosweb_visibility_api_core.sql`, migración **280000**.

Estados del resumen legacy `dashboard/resumen` en SP alineados a `config/paqsuite_visibility.dashboardStates` (99 / -1,0 / 1).

Tests sqlite: fallback en adapter vía `VisibleClientsResolver` (solo driver ≠ sqlsrv).

## Tests

```text
php artisan test --filter=VisibilityDataTest
php artisan test --filter=BusinessAccessAuditScannerTest::testVisibilityDataServiceNoLongerUsesEloquentQuery
```

## Slice D

**Completo** (D-1 + D-2). Deploy: [checklist v1.4.0](D-CC-PQ-29-deploy-checklist-v1.4.0.md) (incluye **280000**).