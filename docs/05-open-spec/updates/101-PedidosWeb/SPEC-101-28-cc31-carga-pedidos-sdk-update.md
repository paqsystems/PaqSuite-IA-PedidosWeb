# SPEC-101-28-update CC #31 — Grillas de carga de pedidos con SDK

Jira: [PIAPEDWEB-70](https://paqsystems.atlassian.net/browse/PIAPEDWEB-70)

| Campo | Valor |
|-------|-------|
| **SPEC origen** | [SPEC-101-27-adopcion-sdk-framework](../../101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **CC origen** | [Control de Calidad #31](../../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-31) |
| **Estado** | **Especificado** |
| **Alcance** | Grillas de carga de pedidos |
| **HU relacionada** | [HU-101-066-cc31-carga-pedidos-sdk-update](../../../03-historias-usuario/updates/101-PedidosWeb/HU-101-066-cc31-carga-pedidos-sdk-update.md) |
| **TR relacionada** | [TR-SPEC-101-28-cc31-carga-pedidos-sdk-update](../../../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-28-cc31-carga-pedidos-sdk-update.md) |

## Objetivo

Adoptar GEN-11 en las pantallas de carga de pedidos, manteniendo validaciones,
borradores, errores, acciones de dominio y exclusiones mobile. La importación
Excel se separa en el nuevo CC #38.

## Evidencia inicial

El host actualmente usa `DataGridDx` en `ImportacionMasivaGrid` y grillas
DevExtreme directas en `PedidosCargaRenglonesGrid`. El SDK instalado expone
`ProcessDataGrid`.

La TR debe distinguir adapters de dominio permitidos de forks funcionales del
SDK y conservar las acciones de edición/eliminación de renglones.

## Revisión A1 — alcance

| Eje | Resolución |
|-----|------------|
| Pantallas incluidas | `PedidosCargaPage`/`PedidosCargaRenglonesGrid` e `ImportacionMasivaPage`/`ImportacionMasivaGrid`. |
| Grilla | El objetivo es `ProcessDataGrid`; columnas, acciones de edición/eliminación y filas locales permanecen responsabilidad del host. |
| Importación | Fuera de alcance; se deriva al CC #38. |
| Mobile | Se conserva la política/presentador mobile de la grilla; Excel se trata en CC #38. |
| IDs/i18n | Se conservan `data-testid` públicos y las claves `pedidos.*`; los textos GEN vienen del SDK. |

### Veredicto A1

**Apto con observaciones.** La importación Excel queda explícitamente fuera y
se deriva al CC #38; este CC continúa solo con las grillas.

## Alcance por superficie

| Superficie | Contrato SDK | Responsabilidad host |
|------------|---------------|----------------------|
| Grilla de carga | `ProcessDataGrid` | filas de borrador, columnas, acciones y callbacks de dominio |
| i18n | registro GEN | claves `pedidos.*` de dominio |
| Mobile | policy de grilla desktop | navegación y vista kardex/wizard vigente |

## Criterios de aceptación

- **CA-31-01:** las grillas de carga usan `ProcessDataGrid` SDK.
- **CA-31-02:** se conservan validaciones, errores, borradores y acciones de
  las grillas.
- **CA-31-03:** la importación Excel queda fuera y está trazada en CC #38.
- **CA-31-04:** se preservan `data-testid`, i18n y permisos.

## Fuera de alcance

- Cambiar API, SP o reglas de negocio.
- Portar Excel o DataGrid desktop a mobile.
- Migrar la importación Excel; pertenece al CC #38.

## Derivación SDD

Parte G/A1/B/B1/C/C1 — 01/12/2026. Apto con observaciones: alcance reducido
a grillas; la importación se deriva al CC #38. **Listo para D1.**
