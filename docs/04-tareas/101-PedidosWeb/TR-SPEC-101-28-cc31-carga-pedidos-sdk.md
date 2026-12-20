# CC #31 — Grillas de carga de pedidos con SDK

Jira: [PIAPEDWEB-70](https://paqsystems.atlassian.net/browse/PIAPEDWEB-70)

| Campo | Valor |
|-------|-------|
| **SPEC** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **HU** | [HU-101-066-adopcion-sdk-carga-grillas-cc31](../../03-historias-usuario/101-PedidosWeb/HU-101-066-adopcion-sdk-carga-grillas-cc31.md) |
| **Cierre I** | [I-SPEC-101-28-35](I-SPEC-101-28-35-cierre-formal.md) |
| **Estado** | **Finalizado (Parte I 04/12/2026)** |
| **Superficie** | Web + mobile exclusion + GEN-11 |

## Objetivo técnico

Sustituir los motores locales de grilla en carga de pedidos por
`ProcessDataGrid` del SDK, conservando adapters host solo para filas,
columnas, acciones y callbacks de dominio.

## Inventario inicial

| Actual | Destino |
|--------|---------|
| `ImportacionMasivaGrid` + `DataGridDx` | `ProcessDataGrid` |
| `PedidosCargaRenglonesGrid` + `DataGrid` | `ProcessDataGrid` |

## Contratos

- `ProcessDataGrid`: `proceso`, `gridId`, filas, columnas, loading, refresh,
  layouts, exportación e i18n GEN.
- Los `data-testid` públicos se conservan mediante `elementAttr`/props del SDK.
- En native no se monta DataGrid desktop.

## Criterios técnicos

- **TR-CA-01:** grilla de importación masiva usa SDK real.
- **TR-CA-02:** grilla de renglones usa SDK real y conserva acciones.
- **TR-CA-03:** no se alteran validaciones, errores ni borradores.
- **TR-CA-04:** la importación queda fuera y se deriva al CC #38.
- **TR-CA-05:** mobile policy y build mobile permanecen correctos.

## Tests

- Unit/Vitest para adapters de grilla y policy mobile.
- Tests de componente para grillas y acciones.
- Playwright: carga de renglones, edición, eliminación y permisos.
- `npm run build` y `npm run build:mobile`.

## Revisión C1

La TR queda alineada con el alcance reducido del SPEC/HU: solo grillas,
acciones de renglones, borradores, i18n y policy mobile. La importación Excel
se excluye y queda trazada en CC #38.

**Veredicto C1: Apto para D1.**

## Derivación SDD

TR actualizada en A1/B1/C1 — 01/12/2026. Apta para D1.
