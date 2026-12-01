# SPEC-101-27-update CC #30 — Informes cableados al SDK

Jira: [PIAPEDWEB-69](https://paqsystems.atlassian.net/browse/PIAPEDWEB-69)

| Campo | Valor |
|-------|--------|
| **SPEC origen** | [SPEC-101-27-adopcion-sdk-framework](../../101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **CC origen** | [Control de Calidad #30](../../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-30) |
| **Estado** | **Especificado** |
| **Alcance** | Grillas, pivots, plantillas/layouts y exportación Excel de informes |
| **HU relacionada** | [HU-101-065-cc30-informes-sdk-update](../../../03-historias-usuario/updates/101-PedidosWeb/HU-101-065-cc30-informes-sdk-update.md) |
| **TR relacionada** | [TR-SPEC-101-27-cc30-informes-sdk-update](../../../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-27-cc30-informes-sdk-update.md) |

## Objetivo

Adoptar los componentes GEN del SDK en los informes de PedidosWeb, preservando
los contratos de consulta, filtros, columnas de negocio, permisos y soporte
mobile.

El host aporta únicamente proceso, `consultaId`, catálogo de dominio, carga de
datos y mapeos de columnas. No debe mantener wrappers que dupliquen
`ProcessDataGrid`, `ConsultaGrillaPivotShell`, layouts o exportación GEN.

## Evidencia inicial

La revisión del pin instalado `@paqsuite/react-core` **2.4.30-beta.22**
confirma exports de:

- `ProcessDataGrid`, `DataGridDx`, `GridExportButton` y layouts GEN-11;
- `ConsultaGrillaPivotShell`, `PivotGridBlock`, catálogo y layouts GEN-12;
- `exportDataGridExcel` y controles de exportación;
- `registerGridI18nResources` y `syncDevExtremeLocale`.

El host todavía importa wrappers locales como `shared/ui/grids/DataGridDx`,
`shared/pivot/ConsultaGrillaPivotShell` y `useGridLayouts`. La TR debe
distinguir wrappers puramente adaptadores de forks funcionales y eliminarlos o
reducirlos a adapters finos del SDK.

## Revisión A1 — ambigüedad del SPEC

| Eje | Resolución |
|-----|------------|
| Informes incluidos | `ChequesPage`, `DetallePedidosPage`, `DeudaPage`, `StockPage` y `HistorialVentasPage`; pedidos ingresados/pendientes y parámetros quedan fuera de este CC salvo que compartan un fork afectado por la migración. |
| Grilla | El componente de proceso objetivo es `ProcessDataGrid`; `DataGridDx` SDK solo se admite como adapter explícito cuando el contrato de `ProcessDataGrid` no aplique. |
| Pivot | El host debe mapear su `PivotMetadataResult` a `PivotConsultaCatalogDto`; el SDK controla toggle, montaje, refresh, layouts y exportación. |
| Dataset | `loadPivotDataset` conserva los filtros y endpoint actuales del informe; no se recalcula ni trunca en el frontend salvo las reglas ya documentadas del proceso. |
| Layout | Se usa `useGridLayouts`/`usePivotLayouts` SDK con token, plataforma, proceso, gridId, consultaId y versión. |
| Excel | El export SDK conserva básico/formateado, nombre sugerido, formatos e i18n; no se modifica el contrato de datos. |
| Mobile | Los cinco informes mantienen kardex en native; pivot, Excel y DataGrid desktop quedan excluidos. |
| i18n | GEN se registra una vez en bootstrap; el host solo conserva captions y claves de dominio. |

### Veredicto A1

**Apto con observaciones.** El alcance y los procesos objetivo quedan cerrados.
La TR debe documentar el mapper de metadata pivot y demostrar paridad de
`consultaId`, campos, métricas, layouts y dataset antes de retirar wrappers
locales.

## Alcance por superficie

| Superficie | Contrato SDK | Responsabilidad host |
|------------|---------------|----------------------|
| Grilla | `ProcessDataGrid` | filas, columnas, `proceso`, `gridId`, permisos y callbacks |
| Pivot | `ConsultaGrillaPivotShell` / `PivotGridBlock` | `consultaId`, catálogo, dataset y filtros del informe |
| Plantillas | `useGridLayouts` / toolbar SDK | token, plataforma, `proceso`, `gridId` |
| Excel | `GridExportButton` / `exportDataGridExcel` | nombre, proceso y columnas de dominio |
| i18n | `registerGridI18nResources` + `syncDevExtremeLocale` | solo catálogo de producto y locale activo |

## Criterios de aceptación

- **CA-30-SPEC-01:** todos los informes web usan `ProcessDataGrid` o un
  export GEN equivalente, sin fork de comportamiento.
- **CA-30-SPEC-02:** cada pivot usa el shell SDK con `consultaId`, catálogo
  válido, dataset y persistencia GEN.
- **CA-30-SPEC-03:** plantillas/layouts usan el cliente y toolbar SDK, con
  totalizadores preservados.
- **CA-30-SPEC-04:** exportación básica/formateada usa la capacidad SDK y
  mantiene el contrato de nombre, locale y formatos.
- **CA-30-SPEC-05:** las consultas pivot no se montan en native; mobile conserva
  kardex.
- **CA-30-SPEC-06:** no se duplican claves GEN `grid.*`, `gridExport.*` ni
  `gridLayout.*` en catálogos del host.
- **CA-30-SPEC-07:** el cambio de idioma remonta/sincroniza los textos de
  DevExtreme una sola vez.

## Fuera de alcance

- Cambiar la API de datos de los informes.
- Rediseñar columnas o reglas de negocio.
- Portar PivotGrid o Excel a mobile.
- Crear un motor de grillas, pivots, layouts o exportación propio.
- Resolver defectos del Framework modificando CSS host prohibido.

## Dependencias

- Pin real del SDK y exports disponibles.
- Catálogo de pivots y `consultaId` existentes.
- `MenuAuthProvider`/permisos del proceso.
- Reglas mobile, i18n de grilla y superficie de proceso.

## Derivación SDD

Parte G/A1/B/B1/C/C1 — 01/12/2026. A1 **Apto con observaciones** y C1
**Apto para D1**. Este update queda **Especificado**.
