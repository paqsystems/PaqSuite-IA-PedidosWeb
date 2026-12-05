# Evidencia D — CC #29 slice B-4 — Lectura comprobante (cabecera + detalle) SP

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice B](D1-CC-PQ-29-slice-B-carga.md) § B-4 |
| **SP** | `pq_sp_pedidosweb_pedido_cabecera_get`, `pq_sp_pedidosweb_pedido_detalle_list` |
| **Repository** | `PedidosWebSpPedidoReadRepository` |
| **Consumer** | `PedidoRepository::findWithDetalle`, `findByCodPedido` sin `withLock` |

Script: `backend/database/sp/pq_sp_pedidosweb_pedido_read_core.sql`  
Deploy: `2026_12_05_200000_deploy_pedidosweb_pedido_read_sp.php`

`findByCodPedido(..., withLock: true)` permanece en Eloquent hasta slice B-5 (bloqueo transaccional de grabación).

## Tests

```text
php artisan test --filter=PedidosWebSpPedidoReadRepositoryTest
php artisan test --filter=PedidoRepositoryIntegrationTest
php artisan test --filter=BusinessAccessAuditScannerTest
```

## Relacionado

Grabación cabecera/detalle: [B-5](D-CC-PQ-29-slice-B-5-pedido-write-sp.md).