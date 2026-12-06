# Evidencia D — CC #29 slice B-3 — Validación refs cabecera grabación SP

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice B](D1-CC-PQ-29-slice-B-carga.md) § B-3 |
| **SP** | `pq_sp_pedidosweb_grabacion_cabecera_refs_check` |
| **Repository** | `PedidosWebSpGrabacionValidacionRepository` |
| **Service** | `ComprobanteGrabacionValidator` (existencia FK; reglas de negocio PHP sin cambio) |

Script: `backend/database/sp/pq_sp_pedidosweb_grabacion_cabecera_refs_core.sql`  
Deploy: `2026_12_05_190000_deploy_pedidosweb_grabacion_cabecera_refs_sp.php`

Una llamada SP por `collectComprobanteGrabableErrors` cuando aplica validación de catálogo. Columna `inhabilitado` en cliente vía `COL_LENGTH` en SP.

## Tests

```text
php artisan test --filter=ComprobanteGrabacionValidatorTest
php artisan test --filter=PedidosWebSpGrabacionValidacionRepositoryTest
php artisan test --filter=BusinessAccessAuditScannerTest
```

## Relacionado

Lectura comprobante: [B-4](D-CC-PQ-29-slice-B-4-pedido-read-sp.md).