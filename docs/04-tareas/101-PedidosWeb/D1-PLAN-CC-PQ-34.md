# D1 — Plan CC #34 — Diseñador GEN-15

## Alcance D

1. Confirmar wrapper `DiseniadorReportesPage` (sin segunda UI diseñador).
2. Añadir Vitest de montaje SDK + `DxReportDesignerPanel`.
3. Documentar D/E/F; no cambiar contrato emissions salvo regresión.

## Riesgos

- GEN-15 en SDK en evolución — no copiar componentes al host.
- Smoke depende de servicio DXXRD/ASP.NET en entorno local.

## Orden

1. Test FE.
2. Evidencia D + E + F1.
3. Smoke manual (batch).