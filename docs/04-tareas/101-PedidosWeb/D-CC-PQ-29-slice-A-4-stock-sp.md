# D — CC #29 slice A-4 — Consulta stock por SP

Plan: [D1-CC-PQ-29-slice-A-consultas](D1-CC-PQ-29-slice-A-consultas.md)

## Entregado

| Artefacto | Ruta |
|-----------|------|
| SP list | `pq_sp_pedidosweb_stock_list` (+ `pq_sp_pedidosweb_stock_list_internal`) |
| SP lookup | `pq_sp_pedidosweb_stock_disponibilidad_lookup` — filtra por `OPENJSON(@codigos_json)` |
| SQL | `pq_sp_pedidosweb_stock_consulta_core.sql` |
| Migración | `2026_12_05_140000_deploy_pedidosweb_stock_consulta_sp.php` |
| Repository | `PedidosWebSpStockConsultaRepository` |
| Service | `StockConsultaService` sin Query Builder |

Sin `@user_id` (consulta global). Lookup: JSON acotado en PHP (64 KiB); sin `whereIn` masivo desde PHP.

Equivalente a `buildStockQuery`: artículos, comprometido web, métricas por base, filtro `stockeable`, búsqueda `q`.

## Tests E (unitarios)

```text
php artisan test --filter=PedidosWebSpStockConsultaRepositoryTest
php artisan test --filter=StockConsultaServiceTest
php artisan test --filter=BusinessAccessAuditScannerTest
```

## Siguiente

Slice **A-5 comprobantes** — cerrado en [D A-5](D-CC-PQ-29-slice-A-5-comprobante-sp.md).