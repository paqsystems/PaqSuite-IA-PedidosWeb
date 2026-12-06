# Evidencia D — CC #29 slice C-4 — Tools asistente sin SQL directo

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice C](D1-CC-PQ-29-slice-C-catalogos.md) § C-4 |
| **Tools** | `CargaAsistenteClienteTool`, `CargaAsistenteCabeceraTool` |
| **Adapters** | `PedidosWebSpVisibleClientsRepository::searchForUser`, `PedidosWebSpCargaCatalogoRepository::search*` |

**SP nuevo:** `pq_sp_pedidosweb_visible_clientes_search` (redeploy `visible_clientes_core.sql` vía migración **260000**).

Catálogos de cabecera (transporte, condición, perfil, lista, dirección): listados slice B (`pq_sp_pedidosweb_carga_*_list`) + filtro en PHP en el adapter (catálogos chicos).

Consultas stock/deuda/cheques/historial del asistente ya usan servicios migrados en slice A.

## Tests

```text
php artisan test --filter=CargaAsistenteToolsTest
php artisan test --filter=BusinessAccessAuditScannerTest
php artisan test --filter=PedidosWebSpCargaCatalogoRepositoryTest
```

## Slice C

**Completo** (C-1…C-4). Deploy: [checklist v1.4.0](D-CC-PQ-29-deploy-checklist-v1.4.0.md) (incluye **260000**).