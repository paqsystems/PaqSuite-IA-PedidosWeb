# Evidencia D — CC #29 slice C-2 — ArticuloCargaLookupService SP

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice C](D1-CC-PQ-29-slice-C-catalogos.md) § C-2 |
| **SP** | `pq_sp_pedidosweb_articulo_carga_lookup_list` |
| **Repository** | `PedidosWebSpArticuloCargaLookupRepository` → `ArticuloCargaLookupService` (mapeo DTO) |

Script: `backend/database/sp/pq_sp_pedidosweb_articulo_carga_lookup_core.sql`  
Deploy: `2026_12_05_240000_deploy_pedidosweb_articulo_carga_lookup_sp.php`

Filtro por códigos: `OPENJSON(@codigos_json)` (sin `WHERE IN` dinámico en PHP).

## Tests

```text
php artisan test --filter=ArticuloCargaLookupServiceTest
php artisan test --filter=BusinessAccessAuditScannerTest
```

## Siguiente

C-3 cerrado en [D-CC-PQ-29-slice-C-3-cliente-repository-sp.md](D-CC-PQ-29-slice-C-3-cliente-repository-sp.md). Deploy: [checklist v1.4.0](D-CC-PQ-29-deploy-checklist-v1.4.0.md).