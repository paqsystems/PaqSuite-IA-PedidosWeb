# Evidencia D — CC #29 slice B-2 — Cabecera inicial cliente SP

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice B](D1-CC-PQ-29-slice-B-carga.md) § B-2 |
| **SP** | `pq_sp_pedidosweb_cabecera_inicial_cliente_get` |
| **Repository** | `PedidosWebSpCabeceraInicialRepository` |
| **Service** | `CabeceraInicialService::buildForCliente` |

Script: `backend/database/sp/pq_sp_pedidosweb_cabecera_inicial_core.sql`  
Deploy: `2026_12_05_180000_deploy_pedidosweb_cabecera_inicial_sp.php`

Visibilidad comercial: `PedidosWebVisibilityGuard` en PHP antes del SP (decisión B-01).

Resolución lista de precios y dirección habitual: dentro del SP (equivalente a `resolveListaPrecios` / `resolveDireccionHabitual`).

`mapCabeceraFromPedido` sigue usando modelo Eloquent del caller (PedidoService) — fuera de B-2.

## Tests

```text
php artisan test --filter=PedidosWebSpCabeceraInicialRepositoryTest
php artisan test --filter=CabeceraInicialServicePerfilTest
php artisan test --filter=BusinessAccessAuditScannerTest
```

## Relacionado

Validación refs grabación: [B-3](D-CC-PQ-29-slice-B-3-grabacion-validacion-refs-sp.md).