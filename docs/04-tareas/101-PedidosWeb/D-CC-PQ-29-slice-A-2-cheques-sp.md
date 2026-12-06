# D — CC #29 slice A-2 — Consulta cheques por SP

Plan: [D1-CC-PQ-29-slice-A-consultas](D1-CC-PQ-29-slice-A-consultas.md) · prereq [A-0](D-CC-PQ-29-slice-A-0-visible-clientes-sp.md)

## Entregado

| Artefacto | Ruta |
|-----------|------|
| SP | `pq_sp_pedidosweb_cheques_list` en `pq_sp_pedidosweb_cheques_consulta_core.sql` |
| Migración | `2026_12_05_120000_deploy_pedidosweb_cheques_consulta_sp.php` |
| Repository | `PedidosWebSpChequesConsultaRepository` |
| Service | `ChequesConsultaService` sin Query Builder |

Visibilidad: `INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id)`; `cod_cliente` opcional con guard PHP previo.

Filtro negocio (§17.5 / `consulta-cheques.md`): `Estado = 'En cartera'` OR `fecha >= hoy`.

Columnas ERP/legacy: detección `COL_LENGTH` en el SP (decisión A-04).

## Tests E (unitarios)

```text
php artisan test --filter=PedidosWebSpChequesConsultaRepositoryTest
php artisan test --filter=BusinessAccessAuditScannerTest
```

## Siguiente

Slice **A-3 historial ventas** — cerrado en [D A-3](D-CC-PQ-29-slice-A-3-historial-ventas-sp.md).