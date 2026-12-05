# Plan de implementación — CC #29 slice D — Dashboard y visibilidad

Jira: [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

| Campo | Valor |
|-------|--------|
| **TR** | [TR-SPEC-101-27-cc29-acceso-sp-agente](TR-SPEC-101-27-cc29-acceso-sp-agente.md) § slice D |
| **D1 base** | [D1-PLAN-CC-PQ-29](D1-PLAN-CC-PQ-29.md) |
| **Estado** | **D-1 y D-2 cerrados** — 05/12/2026 |

## Alcance

Migrar agregados y lecturas de **dashboard operativo** y **API visibilidad** desde Eloquent/Query Builder a SP con `fn_pq_pedidosweb_visible_clientes(@user_id)` (sin `whereIn` desde listas PHP).

**Superficies**

| Servicio | Uso |
|----------|-----|
| `DashboardOperativoService` | KPI inicio + resumen mes en curso (GEN-09 widgets) |
| `VisibilityDataService` | `GET` clientes visibles, comprobante, resumen dashboard legacy |

**No incluye:** cambio de contrato JSON API ni flags de permisos en PHP.

## Sub-slices

| # | Entregable | SP / adapter | Estado |
|---|------------|--------------|--------|
| **D-1** | `DashboardOperativoService` | `pq_sp_pedidosweb_dashboard_*` · `PedidosWebSpDashboardRepository` | **Hecho** — [evidencia](D-CC-PQ-29-slice-D-1-dashboard-sp.md) |
| **D-2** | `VisibilityDataService` | `pq_sp_pedidosweb_visibility_*` · `PedidosWebSpVisibilityDataRepository` | **Hecho** — [evidencia](D-CC-PQ-29-slice-D-2-visibility-api-sp.md) |

## Decisiones D1 (slice D)

| ID | Decisión |
|----|----------|
| **D-01** | Visibilidad vía `INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id)` — misma semántica que consultas slice A. |
| **D-02** | KPI «pedidos ingresados»: estado `0` o `-1` con regla `minutosWeb` / `fechahora_ultima_actividad` (paridad `DashboardOperativoService::pedidoIngresadoCuentaEnKpi`). |
| **D-03** | Unidades: `SUM(det.cantidad)` con `JOIN` cabecera–detalle en SP; prohibido `pluck` + `whereIn` en PHP. |
| **D-04** | Top cliente: `TOP 1` por bucket con desempate por razón social y código (paridad sort PHP). |

## Contratos SP — D-1

| SP | Parámetros | Resultset |
|----|------------|-----------|
| `pq_sp_pedidosweb_dashboard_kpis_get` | `@user_id`, `@inactividad_umbral DATETIME2` | Una fila: cantidades/importes/unidades presupuesto (99), ingresados, pendientes (1) |
| `pq_sp_pedidosweb_dashboard_top_cliente_get` | `@user_id`, `@bucket` (`presupuesto` \| `ingresados`), `@inactividad_umbral` | `cod_cliente`, `razon_social`, `importe` |
| `pq_sp_pedidosweb_dashboard_mes_en_curso_list` | `@user_id` | `estado`, `cantidad`, `importe`, `unidades` (mes/año calendario servidor) |

Deploy: migración `2026_12_05_270000_deploy_pedidosweb_dashboard_sp.php`.

## Gateway

Gap agente sin cambios (slice A/C).

## Checklist D-1

- [x] SP desplegados sqlsrv (migración **270000**)
- [x] `DashboardOperativoService` sin `::query()` / `whereIn` runtime
- [x] `BusinessAccessAuditScannerTest` dashboard
- [x] Manifiesto + checklist deploy **270000**

## Checklist D-2

- [x] SP desplegados sqlsrv (migración **280000**)
- [x] `VisibilityDataService` sin acceso directo a modelos
- [x] `BusinessAccessAuditScannerTest` visibility API
- [x] Manifiesto + checklist deploy **280000**