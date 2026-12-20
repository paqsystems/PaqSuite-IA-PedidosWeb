# D — CC PQ #34 — Diseñador GEN-15

## Contexto

Auditoría SDD sobre cableado **ya entregado** en CC #19 (GEN-15). Este CC añade trazabilidad SPEC/HU/TR 101-31 y pruebas de regresión del wrapper.

## Cambios en oleada `d5c4e9a`

- **FE:** `DiseniadorReportesPage.test.tsx` — regresión montaje SDK (ampliado en repaso 02/12: permisos, props, native).
- **BE:** sin cambios en CC #34 (catálogo `<Original>` en `PedidosWebEmissionPilotSeeder`; API `PedidosWebEmissionsController`).

## Archivos de referencia (preexistentes, verificados en F1)

- `DiseniadorReportesPage.tsx`, `DxReportDesignerPanel.tsx`, `routes/genCapabilities.php`, seeds/schemas emisión.

## Deploy

Sin SQL ni migraciones **nuevas** para este CC. Instalaciones sin tablas `pq_emission_*` o schemas JSON deben seguir runbook GEN-15 / GEN-34.