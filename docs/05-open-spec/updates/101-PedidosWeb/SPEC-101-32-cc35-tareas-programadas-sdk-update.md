# SPEC-101-32-update CC #35 — Tareas programadas GEN-13

Jira: [PIAPEDWEB-72](https://paqsystems.atlassian.net/browse/PIAPEDWEB-72)

| Campo | Valor |
|-------|-------|
| **CC origen** | [Control de Calidad #35](../../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-35) |
| **Estado** | **Especificado** (Parte G 02/12/2026) |
| **HU** | [HU-101-070-cc35-tareas-programadas-sdk-update](../../../03-historias-usuario/updates/101-PedidosWeb/HU-101-070-cc35-tareas-programadas-sdk-update.md) |
| **TR** | [TR-SPEC-101-32-cc35-tareas-programadas-sdk-update](../../../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-32-cc35-tareas-programadas-sdk-update.md) |

## Objetivo

Alinear el cableado GEN-13 de PedidosWeb con el patrón host Partes: páginas SDK,
traductor `createTareasProgramadasTranslator`, pestañas Procesos → Definiciones →
Ejecuciones → Historial, y mapa `supportsSimulationByProcessId` real.

## Nota TaskScheduledLayout

El export `TaskScheduledLayout` aún no está publicado en el pin instalado
(`2.4.30-beta.22`). El chrome de pestañas sigue el layout host mínimo (como
Partes), sin duplicar formularios ni handlers GEN-13.

## Criterios

- **CA-35-01:** cuatro pestañas con testids estables y orden GEN.
- **CA-35-02:** pantallas `Task*Page` del SDK con `t` GEN.
- **CA-35-03:** backup/formulario conservan `backupBackend` y empresas MONO.
- **CA-35-04:** smoke manual en batch CC #30–#34.

**Listo para D1.**