# Evidencia D — CC #29 slice B-6 — PedidoService sin Eloquent en cabecera pedido

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice B](D1-CC-PQ-29-slice-B-carga.md) § B-6 |
| **SP** | `pq_sp_pedidosweb_pedido_nro_visible_next`, `pq_sp_pedidosweb_presupuesto_cierre_insert` |
| **Service** | `PedidoService` (`nextNumeroVisible`, recarga post-grabación vía repository SP) |
| **Repository** | `PedidoRepository::allocateNextNumeroVisible`, `insertPresupuestoCierre` → write adapter |

Script: `backend/database/sp/pq_sp_pedidosweb_pedido_aux_core.sql`  
Deploy: `2026_12_05_220000_deploy_pedidosweb_pedido_aux_sp.php`

Tras grabación, `reloadCabeceraConRelacionesMail` usa `findWithDetalle` (B-4) y solo `load()` de catálogos para mail. Motivos de cierre y `PqPedidoswebMotivoCierre` permanecen Eloquent (fuera slice carga cabecera).

## Tests

```text
php artisan test --filter=PedidosWebSpPedidoWriteRepositoryTest
php artisan test --filter=BusinessAccessAuditScannerTest
php artisan test --filter=PedidoServiceTest
```

## Slice B

Con B-6, el slice B de carga queda cerrado en código PHP (gateway agente sigue gap Framework).