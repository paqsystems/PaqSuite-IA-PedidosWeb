# E — CC #29 slice A-0 — Tests (evidencia)

Jira: PIAPEDWEB-68 · D: [D-CC-PQ-29-slice-A-0-visible-clientes-sp](D-CC-PQ-29-slice-A-0-visible-clientes-sp.md)

**Criterio acordado:** evidencia **E** del A-0 = **unitarios** (sin E2E Playwright ni corrida completa Feature documentada aquí).

## Comandos ejecutados

```text
php artisan test --filter=PedidosWebSpVisibleClientsRepositoryTest
php artisan test --filter=VisibleClientsJoinConstraintTest
```

## Resultado (05/12/2026)

| Suite | Tests | Estado |
|-------|------:|--------|
| `PedidosWebSpVisibleClientsRepositoryTest` | 2 | PASS (sqlsrv + SP desplegados) |
| `VisibleClientsJoinConstraintTest` | 1 | PASS |

## Notas

- Requiere migración `2026_12_05_100000_deploy_pedidosweb_visible_clientes_sp` en sqlsrv.
- `VisibilityDataTest` / `PedidosWebVisibilityFeatureTest` son regresión API útil post A-0; no bloquean cierre E del slice.