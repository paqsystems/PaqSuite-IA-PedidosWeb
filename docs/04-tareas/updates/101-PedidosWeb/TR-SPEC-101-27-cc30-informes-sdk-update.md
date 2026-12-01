# TR-SPEC-101-27-update CC #30 — Informes cableados al SDK

Jira: [PIAPEDWEB-69](https://paqsystems.atlassian.net/browse/PIAPEDWEB-69)

| Campo | Valor |
|-------|--------|
| **TR origen** | Nueva TR derivada de [SPEC-101-27-cc30-informes-sdk-update](../../../05-open-spec/updates/101-PedidosWeb/SPEC-101-27-cc30-informes-sdk-update.md) |
| **HU relacionada** | [HU-101-065-cc30-informes-sdk-update](../../../03-historias-usuario/updates/101-PedidosWeb/HU-101-065-cc30-informes-sdk-update.md) |
| **SPEC update** | [SPEC-101-27-cc30-informes-sdk-update](../../../05-open-spec/updates/101-PedidosWeb/SPEC-101-27-cc30-informes-sdk-update.md) |
| **Estado** | **Especificado** |
| **Prioridad** | Must |
| **Superficie** | Web + i18n + mobile exclusion |

## 1) Objetivo técnico

Reemplazar forks funcionales de grillas, pivots, layouts y exportación de
informes por exports SDK, manteniendo adapters host únicamente para columnas,
datos, catálogo, proceso y permisos.

## 2) Inventario y destino

El inventario funcional de este CC se limita a `ChequesPage`,
`DetallePedidosPage`, `DeudaPage`, `StockPage` y `HistorialVentasPage`.
`PedidosIngresadosWebView`, `PedidosPendientesWebView` y
`ParametrosConsultaPage` se excluyen del alcance funcional de esta TR.

| Actual | Destino SDK |
|--------|-------------|
| `features/consultas/components/ConsultaGridPage.tsx` + `shared/ui/grids/DataGridDx` | `ProcessDataGrid` o `DataGridDx` SDK; wrapper host solo si conserva contrato de dominio |
| `shared/pivot/components/ConsultaGrillaPivotShell.tsx` | `ConsultaGrillaPivotShell` SDK |
| `shared/pivot/components/PivotGridBlock.tsx` | `PivotGridBlock` SDK |
| `features/gridLayouts/hooks/useGridLayouts.tsx` | `useGridLayouts` SDK |
| `features/pivotLayouts/hooks/usePivotLayouts.tsx` | `usePivotLayouts` SDK |
| `shared/ui/gridExport/*` | `GridExportButton`/`exportDataGridExcel` SDK |
| `features/consultas/pages/*` | Props y mappers de dominio; no motor GEN |

## 3) Contrato de grilla

Cada informe debe proporcionar:

- `proceso` y `gridId` estables;
- `locale` y `t` de producto, sin remapear claves GEN;
- `dataSource`, `keyExpr`, columnas y acciones de dominio;
- `accessToken` y `platform` para layouts SDK;
- `onRefresh` que vuelva a consultar el endpoint;
- `loading`, error y empty state del SDK;
- `defaultTotalItems`/formatters solo cuando sean reglas de negocio.

La integración debe conservar `data-testid` públicos existentes o documentar la
equivalencia. No se permiten componentes HTML alternativos cuando el export DX
del SDK cubre el caso.

## 4) Contrato de pivot

El host debe mapear su metadata actual a `PivotConsultaCatalogDto` del SDK:

- `consultaId`;
- campos, tipos y captions de dominio;
- métricas y summary types permitidos;
- flags `mostrarGrillaYPivot`/`soloPivot`;
- versión de definición;
- loader `loadPivotDataset` con los filtros vigentes.

El SDK controla el toggle, montaje exclusivo, layout, refresh, export y errores.
El host conserva únicamente la carga del dataset y el drill-down de negocio.

El mapper debe ser una función pura y testeable. Para cada informe debe
producir el `consultaId` existente, la versión de definición, los campos
visibles con su tipo y caption, las métricas con su `summaryType`, y los flags
de disponibilidad de grilla/pivot. Un cambio de metadata incompatible debe
rechazarse antes de montar el pivot; no se permite completar valores con
literales ni con defaults silenciosos.

## 5) Contrato de layouts y Excel

- `useGridLayouts` SDK recibe token, plataforma, `proceso`, `gridId`,
  captura/aplicación de estado y labels de producto solo cuando corresponda.
- `usePivotLayouts` SDK recibe `consultaId`, catálogo, ref y versión.
- `GridExportButton` o `exportDataGridExcel` SDK conserva modos básico/formateado,
  nombre sugerido, fechas, decimales, booleanos y totalizadores.
- No se mantienen dos clientes para persistir el mismo layout.

## 6) i18n y mobile

- Registrar `registerGridI18nResources(i18n, namespace)` después de `init`.
- Ejecutar `syncDevExtremeLocale(nextLocale)` después de cada cambio de idioma.
- Remontar por locale cuando el componente SDK lo requiera.
- No agregar `grid.summary.*`, `gridExport.*` o `gridLayout.*` al catálogo host.
- En native, filtrar pivots y Excel; las consultas usan `ConsultaKardexMobileView`.

## 7) Criterios de aceptación técnicos

- **TR-CA-01:** los informes objetivo importan el componente SDK real o un
  adapter fino justificado.
- **TR-CA-02:** no queda fork funcional de grilla/pivot/layout/export.
- **TR-CA-03:** catálogo y dataset pivot se mapean con tipos y versión.
- **TR-CA-04:** refresh vuelve a consultar servidor y no solo refresca instancia DX.
- **TR-CA-05:** layouts se guardan y recuperan por el cliente SDK.
- **TR-CA-06:** export básico/formateado mantiene formatos e i18n.
- **TR-CA-07:** web y native respetan sus presentadores.
- **TR-CA-08:** tests unitarios y E2E cubren grilla, pivot, layout, Excel,
  locale y mobile exclusions.

## 8) Tests

| Nivel | Casos |
|-------|-------|
| Unit | mapper metadata → catálogo SDK; props de grilla; export filename/format |
| Vitest | integración de `ConsultaGridPage`, pivot shell y locale |
| Playwright | grilla, pivot, layouts, export y cambio de idioma |
| Mobile policy | pivot/Excel excluidos; consulta kardex |
| Build | `npm run build` y `npm run build:mobile` si cambia rama native |

## 9) Checklist normas transversales

- [ ] `registerGridI18nResources` después de `i18n.init`.
- [ ] `syncDevExtremeLocale` al cambiar locale.
- [ ] `ProcessDataGrid`/exports SDK con `key` por locale si aplica.
- [ ] Sin duplicar catálogos GEN en host.
- [ ] Refresh servidor con `data-testid="gridRefresh"`.
- [ ] Sin PivotGrid/Excel en native.
- [ ] Sin CSS host para fondo de proceso.
- [ ] Sin ampliación fuera de SPEC/HU/TR.

## 10) Plan de ejecución

1. Confirmar exports y props del pin instalado.
2. Crear mapper de metadata pivot y tests unitarios.
3. Migrar `ConsultaGridPage` y un informe piloto.
4. Migrar shell pivot y layouts.
5. Migrar informes restantes y exportación.
6. Eliminar forks solo cuando los tests pasen.
7. Ejecutar Vitest, Playwright y build mobile.

## 11) Revisión C1 y estado

La TR queda alineada con el SPEC y la HU: el alcance se limita a cinco
informes, no modifica API ni reglas de negocio, y separa responsabilidades
SDK/host/native. Los criterios TR-CA-01 a TR-CA-08 tienen una prueba o
evidencia asociada en la sección 8.

Resoluciones C1:

- El mapper de metadata pivot será puro, con rechazo explícito ante metadata
  incompatible.
- La matriz de equivalencia de `data-testid` será un artefacto de test, sin
  acoplarse al DOM interno de DevExtreme.
- La regresión se ejecutará por `ChequesPage`, `DetallePedidosPage`,
  `DeudaPage`, `StockPage` y `HistorialVentasPage`.
- No hay migraciones, seeds, endpoints nuevos ni cambios destructivos de BD.

**Veredicto C1: Apto para D1.**

## 12) Evidencia D/E inicial

La implementación y los resultados se registran en
[D-CC-PQ-30-informes-sdk](../../../101-PedidosWeb/D-CC-PQ-30-informes-sdk.md).
El mapper unitario, la suite Vitest, `npm run build` y
`npm run build:mobile` resultaron exitosos.

Queda una observación para F1: el pin SDK no expone callback de drill-down en
`ConsultaGrillaPivotShell`/`PivotGridBlock`, aunque dos informes lo declaraban
en el wrapper local. La aceptación de esa paridad requiere prueba manual y,
si resulta obligatoria, un gap o evolución del Framework; no se reintroduce
un fork host.
