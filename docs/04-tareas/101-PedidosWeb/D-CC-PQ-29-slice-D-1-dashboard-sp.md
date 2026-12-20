# Evidencia D — CC #29 slice D-1 — Dashboard operativo vía SP

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice D](D1-CC-PQ-29-slice-D-dashboard-visibilidad.md) § D-1 |
| **Servicio** | `DashboardOperativoService` |
| **Adapter** | `PedidosWebSpDashboardRepository` |

**SP:** `pq_sp_pedidosweb_dashboard_kpis_get`, `pq_sp_pedidosweb_dashboard_top_cliente_get`, `pq_sp_pedidosweb_dashboard_mes_en_curso_list` — `database/sp/pq_sp_pedidosweb_dashboard_core.sql`, migración **270000**.

Visibilidad: `fn_pq_pedidosweb_visible_clientes(@user_id)`; vacío de universo vía `PedidosWebSpVisibleClientsRepository::listCodClientsForUser`.

## Tests

```text
php artisan test --filter=DashboardOperativoServiceTest
php artisan test --filter=BusinessAccessAuditScannerTest::testDashboardOperativoServiceNoLongerUsesEloquentQuery
```

## Siguiente

Slice **D-2:** `VisibilityDataService` → SP dedicados.