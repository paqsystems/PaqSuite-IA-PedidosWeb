# D — CC #29 slice A-3 — Consulta historial ventas por SP

Plan: [D1-CC-PQ-29-slice-A-consultas](D1-CC-PQ-29-slice-A-consultas.md) · prereq [A-0](D-CC-PQ-29-slice-A-0-visible-clientes-sp.md)

## Entregado

| Artefacto | Ruta |
|-----------|------|
| SP | `pq_sp_pedidosweb_historial_ventas_list` en `pq_sp_pedidosweb_historial_ventas_consulta_core.sql` |
| Migración | `2026_12_05_130000_deploy_pedidosweb_historial_ventas_consulta_sp.php` |
| Repository | `PedidosWebSpHistorialVentasConsultaRepository` |
| Service | `HistorialVentasConsultaService` sin Query Builder |

Visibilidad: `INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id)` sobre `cod_cli`.

Rango fechas: `CAST(fecha_emi AS date)` — BETWEEN / desde / hasta / ventana `@dias` (parámetro `DiasVentasDetalladas` resuelto en PHP).

`metadata.dias_ventas_detalladas` sigue armándose en el service; `fecha_proceso` desde el SP.

## Tests E (unitarios)

```text
php artisan test --filter=PedidosWebSpHistorialVentasConsultaRepositoryTest
php artisan test --filter=BusinessAccessAuditScannerTest
```

## Siguiente

Slice **A-4 stock** — cerrado en [D A-4](D-CC-PQ-29-slice-A-4-stock-sp.md).