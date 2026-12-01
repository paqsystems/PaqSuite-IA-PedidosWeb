# Plan de implementación — TR-SPEC-101-28-update CC #31

## Alcance entendido

Migrar exclusivamente las grillas de carga de pedidos a GEN-11:
`ImportacionMasivaGrid` y `PedidosCargaRenglonesGrid`. La importación Excel
queda fuera y pertenece al CC #38.

## Fuentes leídas

- SPEC-101-28, HU-101-066 y TR-SPEC-101-28.
- `ImportacionMasivaGrid`.
- `PedidosCargaRenglonesGrid`.
- `ProcessDataGrid` del SDK `@paqsuite/react-core` 2.4.30-beta.22.
- Reglas de pantalla de carga, GEN-11, i18n y mobile.

## Impacto esperado

### Base de datos / Backend

Sin cambios de esquema, SP, API, seeds ni endpoints.

### Frontend web

1. Reemplazar `DataGridDx` de `ImportacionMasivaGrid` por
   `ProcessDataGrid`.
2. Reemplazar el `DataGrid` directo de `PedidosCargaRenglonesGrid` por
   `ProcessDataGrid`.
3. Conservar columnas calculadas, acciones editar/eliminar, edición en Popup,
   filas locales, loading y `data-testid`.
4. Desactivar export/layout cuando no corresponda al flujo local, sin perder
   el componente GEN-11.
5. Mantener i18n de dominio y registro GEN de grillas.

### Mobile

No portar DataGrid desktop; conservar el presentador mobile vigente y la
policy de exclusión.

### Tests

- Unit/component para columnas calculadas y acciones.
- Policy mobile.
- Playwright para carga, edición, eliminación, permisos y errores.
- Build web y mobile.

## Riesgos

- `ProcessDataGrid` no tiene el tipo local `DataGridRowAction`; las acciones
  deben cablearse como `Column type="buttons"` DevExtreme dentro del SDK.
- La grilla de renglones es local y editable solo mediante Popup; no se debe
  activar edición inline accidentalmente.
- `ImportacionMasivaGrid` usa acciones con datos anidados y switches; se debe
  conservar el callback host.

## Orden de trabajo

1. Migrar `ImportacionMasivaGrid`.
2. Migrar `PedidosCargaRenglonesGrid`.
3. Ejecutar tests de componentes y policy.
4. Ejecutar builds y revisar ausencia de imports locales en esas dos grillas.
5. Documentar evidencia D/E.

## Confirmación de alcance

- Sin cambios de API/BD: **Sí**.
- Sin implementación de importación Excel: **Sí**, queda en CC #38.
- Sin forks GEN: **Sí**.
