# D — CC PQ #33 — Parámetros GEN-10

## Cambios

- **BE:** `pq_sp_pedidosweb_parametros_core.sql`, `PedidosWebSpParametroRepository`,
  `GET /api/v1/parametros`, bind `ParametroRepository`.
- **BE:** `ParametrosConsultaService` vía `ParametroService` (sin QB directo).
- **FE:** `ParametrosGeneralesPage` web + kardex native; CSS read-only.

## Deploy

Ejecutar script SP en BD operativa (no destructivo).