# Evidencia D — CC #29 slice C-1 — ArticuloRepository SP

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice C](D1-CC-PQ-29-slice-C-catalogos.md) § C-1 |
| **SP** | `pq_sp_pedidosweb_articulo_get`, `_precio_lista_get`, `_stock_get`, `_descuento_cantidad_get` |
| **Repository** | `PedidosWebSpArticuloRepository` → `ArticuloRepository` |

Script: `backend/database/sp/pq_sp_pedidosweb_articulo_lookup_core.sql`  
Deploy: `2026_12_05_230000_deploy_pedidosweb_articulo_lookup_sp.php`

Normalización de código con `REPLACE(..., ' ', '')` alineada al comportamiento ERP previo en PHP.

## Tests

```text
php artisan test --filter=PedidosWebSpArticuloRepositoryTest
php artisan test --filter=BusinessAccessAuditScannerTest
```

## Siguiente C-2

`ArticuloCargaLookupService` búsqueda paginada vía SP.