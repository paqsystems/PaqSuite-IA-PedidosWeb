# Evidencia D — CC #29 slice B-5 — Grabación cabecera/detalle SP

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice B](D1-CC-PQ-29-slice-B-carga.md) § B-5 |
| **SP** | `pq_sp_pedidosweb_pedido_cabecera_*`, `pq_sp_pedidosweb_pedido_detalle_*` |
| **Repository** | `PedidosWebSpPedidoWriteRepository` (+ lectura lock en `PedidosWebSpPedidoReadRepository`) |
| **Consumers** | `PedidoRepository`, `PedidoDetalleRepository` |

Script: `backend/database/sp/pq_sp_pedidosweb_pedido_write_core.sql`  
Deploy: `2026_12_05_210000_deploy_pedidosweb_pedido_write_sp.php`

Cabecera insert/replace vía JSON; detalle `sync` replace-all con `OPENJSON`. `updateCabecera` fusiona fila actual (lectura SP) con parches parciales del service antes del replace.

`insertPresupuestoCierre` y `nextNumeroVisible` permanecen Eloquent (B-6).

## Tests

```text
php artisan test --filter=PedidosWebSpPedidoWriteRepositoryTest
php artisan test --filter=PedidoRepositoryIntegrationTest
php artisan test --filter=PedidoServiceTest
```

## Siguiente B-6

Orquestación residual en `PedidoService` (nro_visible, presupuesto cierre, `fresh` relaciones) + regresión E2E.