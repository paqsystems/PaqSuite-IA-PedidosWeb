# D — CC #29 slice A-6 — Consulta detalle pedidos por SP

Plan: [D1-CC-PQ-29-slice-A-consultas](D1-CC-PQ-29-slice-A-consultas.md) · prereq [A-0](D-CC-PQ-29-slice-A-0-visible-clientes-sp.md) · cabecera [A-5](D-CC-PQ-29-slice-A-5-comprobante-sp.md)

## Entregado

| Artefacto | Ruta |
|-----------|------|
| SP | `pq_sp_pedidosweb_detalle_pedidos_list` en `pq_sp_pedidosweb_detalle_pedidos_consulta_core.sql` |
| Migración | `2026_12_05_160000_deploy_pedidosweb_detalle_pedidos_consulta_sp.php` |
| Repository | `PedidosWebSpDetallePedidosConsultaRepository` (reusa mapeo cabecera A-5) |
| Service | `DetallePedidosConsultaService` sin Eloquent en listado |

Filtros: `@cod_cliente`, `@cod_pedido`, `@estado`, `@q` (artículo / descripciones), visibilidad TVF.

## Tests E (unitarios)

```text
php artisan test --filter=PedidosWebSpDetallePedidosConsultaRepositoryTest
php artisan test --filter=DetallePedidosConsultaServiceTest
php artisan test --filter=BusinessAccessAuditScannerTest
```

## Siguiente

Slice **A-7** — [limpieza](D-CC-PQ-29-slice-A-7-limpieza-consulta-repository.md).