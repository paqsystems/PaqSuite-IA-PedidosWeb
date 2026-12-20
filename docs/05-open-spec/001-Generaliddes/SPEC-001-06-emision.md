# SPEC-001-06 - Emisión

Jira: PIAPEDWEB-7


| Campo | Valor |
|-------|--------|
| **HU relacionadas** | Ninguna en MVP portal (mail operativo en `SPEC-101`) |
| **Estado** | En revisión |
| **Revisión A1** | Documental — sin bloqueo MVP (2026-05-28) |

## Objetivo

Definir lineamientos iniciales del subsistema de emisión (mail e integración por archivo) y su arquitectura conceptual para futuras implementaciones.

## Estado de ejecución

Documental para este bloque inicial (preparación de especificaciones de implementación).

## Entradas requeridas

- Documentación de emisión en `docs/00-contexto/_mono/emision/`.
- Reglas de envío mail definidas en OpenSpec de producto.

## Fuentes

Subcarpeta: `docs/00-contexto/_mono/emision/`

- `00-index-arquitectura-emision.md`
- `01-arquitectura-general-motor-emision.md`
- `02-contenedores-motor-emision.md`
- `03-flujo-general-emision.md`
- `04-estrategias-salida.md`
- `05-desktop-vs-mobile.md`
- `06-secuencia-envio-mail.md`
- `07-secuencia-archivo-integracion.md`
- `08-modelo-conceptual-subsistema-emision.md`
- `09-modelo-datos-subsistema-emision.md`
- `10-matriz-decisiones-funcionales-subsistema-emision.md`
- `11-c4-nivel2-sistema-completo-emision.md`
- `12-c4-subsistema-emision.md`
- `13-integraciones-externas-emision.md`
- `14-mapa-maestro-subsistema-emision.md`
- `99-historias-usuario.md`

## Alcance

- Arquitectura y flujo del motor de emisión.
- Estrategias de salida (mail/archivo) para MVP.
- Integraciones externas asociadas.

## Fuera de alcance

- Implementación completa del motor multiprotocolo.
- Automatizaciones no priorizadas para MVP.

## Entregables verificables

- Mapa de flujo de emisión MVP (mail/archivo) con entradas y salidas.
- Lista de decisiones técnicas pendientes para SPEC funcional de emisión.

## Criterios de aceptación medibles

- Flujo de emisión MVP documentado con secuencia clara.
- Dependencias externas identificadas y trazables.

## Adopción host PedidosWeb — diseñador (CC #34, Parte I 04/12/2026)

Ruta `/general/diseniador-reportes` monta `EmissionReportDesignerPage`; diseño DX vía panel host; reporte estándar `<Original>`; mobile excluido. Evidencia: [I-SPEC-101-28-35](../../04-tareas/101-PedidosWeb/I-SPEC-101-28-35-cierre-formal.md).

## Adopción host PedidosWeb — emisión + GEN-37 (CC #19, Parte I 06/12/2026)

Unifica `SPEC-001-06-emision-update`: subsistema emisiones GEN-15 (catálogo, jobs/preview/download, menú diseñador), **emitir** en informes ([SPEC-101-11](../../101-PedidosWeb/SPEC-101-11-consultas-ui.md) / [SPEC-101-07](../../101-PedidosWeb/SPEC-101-07-consultas-api.md)), catálogo semántico **GEN-37** en `emission-designer-schemas` ([adopcion-gen-37](../../06-operacion/adopcion-gen-37-emission-designer-schemas-pedidosweb.md)). Evidencia: [I-CC-PQ-19](../../04-tareas/101-PedidosWeb/I-CC-PQ-19-cierre-formal.md). Sin updates abiertos `SPEC-001-06-emision-update`.
