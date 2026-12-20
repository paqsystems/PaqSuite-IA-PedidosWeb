# D — CC #29 slice A-0 — Visibilidad comercial por SP

Jira: PIAPEDWEB-68 · Plan: [D1-CC-PQ-29-slice-A-consultas](D1-CC-PQ-29-slice-A-consultas.md)

## Entregado

| Artefacto | Ruta |
|-----------|------|
| SQL | `backend/database/sp/pq_sp_pedidosweb_visible_clientes_core.sql` |
| Migración deploy | `2026_12_05_100000_deploy_pedidosweb_visible_clientes_sp.php` |
| Repository | `PedidosWebSpVisibleClientsRepository` |
| Runtime | `VisibleClientsResolver` usa `fn_pq_pedidosweb_visible_clientes` en **sqlsrv** |

### Contratos

- `pq_sp_pedidosweb_assert_commercial_profile @user_id`
- `fn_pq_pedidosweb_visible_clientes(@user_id)` → `cod_client`
- `pq_sp_pedidosweb_visible_clientes_for_user @user_id`

## Tests

- `PedidosWebSpVisibleClientsRepositoryTest`
- `VisibleClientsJoinConstraintTest` (regresión join sin `IN` masivo)

## Siguiente

Slice **A-1 deuda** — `pq_sp_pedidosweb_deuda_list` con `EXISTS`/JOIN a `fn_pq_pedidosweb_visible_clientes(@user_id)`.