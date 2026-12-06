# D — CC #29 slice A-5 — Consulta comprobantes (cabecera) por SP

Plan: [D1-CC-PQ-29-slice-A-consultas](D1-CC-PQ-29-slice-A-consultas.md) · prereq [A-0](D-CC-PQ-29-slice-A-0-visible-clientes-sp.md)

## Entregado

| Artefacto | Ruta |
|-----------|------|
| SP | `pq_sp_pedidosweb_comprobante_list` en `pq_sp_pedidosweb_comprobante_consulta_core.sql` |
| Migración | `2026_12_05_150000_deploy_pedidosweb_comprobante_consulta_sp.php` |
| Repository | `PedidosWebSpComprobanteConsultaRepository` |
| Service | `ConsultaListadoService::{pedidosIngresados,pedidosPendientes,presupuestos}` sin listado Eloquent |

Parámetros SP: `@user_id`, `@listado` (`ingresados` \| `pendientes` \| `presupuesto`), `@estado` (presupuesto), `@cod_cliente`, paginación.

Joins maestros + `clientesde` + cierre presupuesto (estado 98) en SQL. Flags `puede*` y `metadata.fecha_proceso` (now) permanecen en PHP.

Mapper canónico: `PedidosWebSpComprobanteConsultaRepository::mapComprobanteRow` (sin Eloquent en listado; limpieza A-7).

## Tests E (unitarios)

```text
php artisan test --filter=PedidosWebSpComprobanteConsultaRepositoryTest
```

## Siguiente

Slice **A-6 detalle pedidos** — cerrado en [D A-6](D-CC-PQ-29-slice-A-6-detalle-pedidos-sp.md).