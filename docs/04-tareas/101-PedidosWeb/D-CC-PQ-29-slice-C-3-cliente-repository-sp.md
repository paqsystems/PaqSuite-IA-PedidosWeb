# Evidencia D — CC #29 slice C-3 — ClienteRepository SP

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice C](D1-CC-PQ-29-slice-C-catalogos.md) § C-3 |
| **SP** | `pq_sp_pedidosweb_cliente_get`, `pq_sp_pedidosweb_cliente_direcciones_list` |
| **Repository** | `PedidosWebSpClienteRepository` → `ClienteRepository` |

Script: `backend/database/sp/pq_sp_pedidosweb_cliente_lookup_core.sql`  
Deploy: `2026_12_05_250000_deploy_pedidosweb_cliente_lookup_sp.php`

`findConDirecciones` arma la relación `direccionesEntrega` vía SP (orden `id_de`).

## Tests

```text
php artisan test --filter=PedidosWebSpClienteRepositoryTest
php artisan test --filter=BusinessAccessAuditScannerTest::testClienteRepositoryNoLongerUsesEloquentQuery
php artisan test --filter=PedidoRepositoryIntegrationTest::testClienteRepositoryFindConDirecciones
```

## Siguiente

C-4 en [D-CC-PQ-29-slice-C-4-carga-asistente-sp.md](D-CC-PQ-29-slice-C-4-carga-asistente-sp.md).