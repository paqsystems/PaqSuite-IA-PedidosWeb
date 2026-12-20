# Evidencia D — CC #29 slice B-3 — Validación refs cabecera grabación SP

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice B](D1-CC-PQ-29-slice-B-carga.md) § B-3 |
| **SP** | `pq_sp_pedidosweb_grabacion_cabecera_refs_check` |
| **Repository** | `PedidosWebSpGrabacionValidacionRepository` |
| **Service** | `ComprobanteGrabacionValidator` (existencia FK; reglas de negocio PHP sin cambio) |

Script: `backend/database/sp/pq_sp_pedidosweb_grabacion_cabecera_refs_core.sql`  
Deploy: `2026_12_05_190000_deploy_pedidosweb_grabacion_cabecera_refs_sp.php`

Una llamada SP por `collectComprobanteGrabableErrors` cuando aplica validación de catálogo.

**Esquema legacy:** el script referencia `pq_pedidosweb_clientes.inhabilitado` cuando existe (`COL_LENGTH`). En SQL Server la compilación del procedimiento **falla** si la columna no está en el esquema aunque la rama sea condicional — bases ERP sin esa columna requieren `ALTER TABLE` previo o ajuste del SP antes del deploy (ver SPEC-101-16). Si el SP no está desplegado, la validación en PHP sigue aplicando reglas de negocio; solo falla el chequeo FK vía SP.

## Tests

```text
php artisan test --filter=ComprobanteGrabacionValidatorTest
php artisan test --filter=PedidosWebSpGrabacionValidacionRepositoryTest
php artisan test --filter=BusinessAccessAuditScannerTest
```

## Relacionado

Lectura comprobante: [B-4](D-CC-PQ-29-slice-B-4-pedido-read-sp.md).