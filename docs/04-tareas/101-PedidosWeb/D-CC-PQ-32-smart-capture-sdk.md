# D — CC PQ #32 — Smart Capture SDK

## Implementación

- Se incorporó `CargaAsistenteIaSdkPanel` con `SmartCapturePanel` de
  `@paqsuite/react-core`.
- `PedidosCargaPage` y `PedidosCargaMobilePage` utilizan el wrapper SDK.
- El host conserva `buildDraftContext`, `postCargaAsistenteTurn`,
  `pendingChoice`, `applyCargaAsistenteActions` y el renderer
  `CargaAsistenteConsultaTable`.
- Las configuraciones operativas se adaptan a `SmartCaptureCredential`.
- `SmartCaptureSendPayload.images` se entrega al endpoint existente sin
  modificar backend ni base de datos.
- Se conservan navegación a preferencias, acciones de dominio e i18n.

## Alcance y exclusiones

No se agregaron rutas, contratos API, SP, migraciones ni un motor Smart
Capture paralelo. No se modificaron los archivos ajenos preexistentes del
workspace.
