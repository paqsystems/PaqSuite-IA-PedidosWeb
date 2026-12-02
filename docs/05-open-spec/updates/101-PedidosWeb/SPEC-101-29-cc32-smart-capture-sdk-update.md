# SPEC-101-29-update CC #32 — Smart Capture con SDK

Jira: [PIAPEDWEB-73](https://paqsystems.atlassian.net/browse/PIAPEDWEB-73)

| Campo | Valor |
|-------|-------|
| **SPEC origen** | [SPEC-101-27-adopcion-sdk-framework](../../101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **CC origen** | [Control de Calidad #32](../../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-32) |
| **Estado** | **Especificado — C1 aprobado** |
| **Alcance** | Panel Smart Capture de carga de pedidos |
| **HU relacionada** | [HU-101-067-cc32-smart-capture-sdk-update](../../../03-historias-usuario/updates/101-PedidosWeb/HU-101-067-cc32-smart-capture-sdk-update.md) |
| **TR relacionada** | [TR-SPEC-101-29-cc32-smart-capture-sdk-update](../../../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-29-cc32-smart-capture-sdk-update.md) |

## Objetivo

Adoptar `SmartCapturePanel` GEN-03 en la carga de pedidos, manteniendo en el
host únicamente el contexto del borrador, el envío del turno y la aplicación
de acciones de dominio.

## Evidencia inicial

El host usa `CargaAsistenteIaPanel`, que contiene UI, selección de credencial,
adjuntos, dictado, hilo y parte del flujo de envío. El SDK instalado expone
`SmartCapturePanel` y tipos `SmartCaptureSendPayload`.

La migración debe conservar `buildDraftContext`, `pendingChoice`,
`applyCargaAsistenteActions`, consulta mostrada y navegación a preferencias sin
mantener una UI paralela.

## Revisión A1 — resolución de ambigüedades

| Eje | Resolución |
|-----|------------|
| Pantallas | `PedidosCargaPage` y `PedidosCargaMobilePage`, ambas usan el mismo adapter host. |
| UI | `SmartCapturePanel` SDK controla expandir/contraer, composer, credenciales, adjuntos, dictado, estados y preferencias. |
| Host | Conserva `postCargaAsistenteTurn`, `buildDraftContext`, `pendingChoice`, aplicación de acciones y consulta de dominio. |
| Credenciales | `operationalConfigurations` se mapea a `SmartCaptureCredential`; la selección sigue persistiendo mediante el hook existente. |
| Respuesta | El hilo textual se entrega al SDK; `ShowConsultaPayload` se renderiza mediante un slot/área de dominio fuera del panel, sin duplicar su composer. |
| Testids | Se conserva el prefijo público de carga cuando el SDK permite `elementAttr`; los IDs internos no se consideran contrato. |
| Mobile | Se mantiene el uso del panel SDK si la pantalla actual lo ofrece; no se crea una ruta nueva ni se porta una exclusión prohibida. |

### Veredicto A1

**Apto con observaciones.** La migración es de UI GEN-03; el host mantiene
exclusivamente el adapter del turno y las acciones de negocio. Debe verificarse
la equivalencia de consulta renderizada y de los testids públicos.

## Criterios de aceptación

- **CA-32-01:** la carga monta `SmartCapturePanel` SDK.
- **CA-32-02:** el host entrega credenciales, contexto, pending choice y
  callback de envío.
- **CA-32-03:** se conservan acciones sobre cabecera, renglones, cliente,
  grabación y consulta.
- **CA-32-04:** se conservan errores, i18n y testids públicos equivalentes.
- **CA-32-05:** no se monta en native si la policy lo excluye.

## Fuera de alcance

- Cambiar el contrato backend/SP GEN-16.
- Reimplementar el motor Smart Capture en el host.
- Crear un segundo panel o catálogo de proveedores.

## Resoluciones B/B1/C1

- La historia de usuario conserva el comportamiento observable y no agrega
  alcance fuera de la adopción del componente GEN-03.
- La TR define el contrato `SmartCaptureCredential`, la adaptación de
  `SmartCaptureSendPayload.images` y la conservación del renderer
  `ShowConsultaPayload` fuera del panel SDK.
- El host no mantiene composer, selector de credencial, adjuntos ni estados
  paralelos al panel SDK.

### Veredicto C1

**Apto para D1.**

## Derivación SDD

Partes G/A1/B/B1/C/C1 — 01/12/2026. Apto para D1 con observaciones no
bloqueantes.
