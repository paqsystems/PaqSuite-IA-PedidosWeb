# Evidencia D/E — CC #31 Grillas de carga de pedidos

## Implementación

- `ImportacionMasivaGrid` ahora usa `ProcessDataGrid` del SDK.
- `PedidosCargaRenglonesGrid` ahora usa `ProcessDataGrid` del SDK.
- Se conservaron columnas calculadas, switches, acciones consultar/eliminar,
  edición mediante Popup, borradores y callbacks host.
- Se mantuvieron las exclusiones de Excel/importación: pertenecen al CC #38.
- No hubo cambios de BD, API, SP, seeds ni contratos backend.

## Pruebas

- `npm test -- --run src/features/pedidos/utils/renglonesCarga.test.ts`
  — 1 archivo, 7 tests OK.
- `npm run build` — OK.
- `npm run build:mobile` — OK.
- Linter de archivos modificados — sin errores.

## Pendiente para F1/F

- Smoke manual de las dos grillas.
- Verificar edición/eliminación, permisos, loading, borradores y testids.
- Confirmar que native no monta DataGrid desktop.
