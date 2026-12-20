# D — CC #29 slice A-1 — Consulta deuda por SP

Plan: [D1-CC-PQ-29-slice-A-consultas](D1-CC-PQ-29-slice-A-consultas.md) · prereq [A-0](D-CC-PQ-29-slice-A-0-visible-clientes-sp.md)

## Entregado

| Artefacto | Ruta |
|-----------|------|
| SP | `pq_sp_pedidosweb_deuda_list` en `pq_sp_pedidosweb_deuda_consulta_core.sql` |
| Migración | `2026_12_05_110000_deploy_pedidosweb_deuda_consulta_sp.php` |
| Repository | `PedidosWebSpDeudaConsultaRepository` |
| Service | `DeudaConsultaService` sin Query Builder |

Visibilidad: `INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id)`; `cod_cliente` opcional con guard PHP previo.

Columnas ERP/legacy: detección `COL_LENGTH` en el SP (decisión A-04).

## Tests E (unitarios)

```text
php artisan test --filter=PedidosWebSpDeudaConsultaRepositoryTest
php artisan test --filter=BusinessAccessAuditScannerTest
```

## Siguiente

Slice **A-2 cheques** — cerrado en [D A-2](D-CC-PQ-29-slice-A-2-cheques-sp.md).