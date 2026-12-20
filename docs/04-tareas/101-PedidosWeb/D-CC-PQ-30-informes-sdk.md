# Evidencia D/E — CC #30 Informes SDK

## Implementación

- Se creó `mapPivotMetadataToCatalog` para transformar metadata de dominio a
  `PivotConsultaCatalogDto` del SDK, incluyendo tipos, áreas y agregaciones.
- Se agregó un test unitario del mapper.
- Los cinco informes objetivo usan `ProcessDataGrid` del SDK para la grilla
  web.
- Se agregó un adapter fino para `ConsultaGrillaPivotShell` del SDK, con
  carga lazy del dataset, catálogo mapeado, layouts y exportación GEN.
- Native continúa usando `ConsultaKardexMobileView`; no se monta pivot ni
  Excel.
- El i18n GEN de grillas ya estaba registrado en el bootstrap del host y se
  conserva la sincronización de locale.

## Archivos principales

- `frontend/src/features/consultas/utils/mapPivotMetadataToCatalog.ts`
- `frontend/src/features/consultas/utils/mapPivotMetadataToCatalog.test.ts`
- `frontend/src/shared/pivot/components/ConsultaGrillaPivotShellSdkAdapter.tsx`
- `frontend/src/features/consultas/components/ConsultaInformePivotPage.tsx`
- `frontend/src/features/consultas/pages/HistorialVentasPage.tsx`

## Pruebas ejecutadas

- `npm test -- --run src/features/consultas/utils/mapPivotMetadataToCatalog.test.ts`
  — OK.
- `npm test -- --run` — OK.
- `npm run build` — OK.
- `npm run build:mobile` — OK.

## Observación funcional para F1

El SDK instalado no expone callback de drill-down en
`ConsultaGrillaPivotShell`/`PivotGridBlock`, mientras que
`DetallePedidosPage` y `HistorialVentasPage` declaraban ese comportamiento
en el wrapper local. Debe verificarse manualmente y, si se exige conservarlo,
registrarse como gap del Framework o resolverse con una capacidad SDK; no se
debe reintroducir un fork local.
