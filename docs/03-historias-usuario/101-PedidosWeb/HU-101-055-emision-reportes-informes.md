# HU-101-055 — Emisión de reportes en informes

| Campo | Valor |
|-------|--------|
| **ID** | HU-101-055-emision-reportes-informes |
| **SPEC origen** | [SPEC-101-11-consultas-ui](../../05-open-spec/101-PedidosWeb/SPEC-101-11-consultas-ui.md) · [SPEC-101-07-consultas-api](../../05-open-spec/101-PedidosWeb/SPEC-101-07-consultas-api.md) |
| **Épica** | 101 — PedidosWeb / consultas |
| **Prioridad** | Must |
| **Estado** | **Finalizado** (Parte I CC #19 — 06/12/2026) |
| **Cierre I** | [I-CC-PQ-19](../../04-tareas/101-PedidosWeb/I-CC-PQ-19-cierre-formal.md) |
| **TR relacionadas** | [TR-SPEC-101-11-consultas-ui](../../04-tareas/101-PedidosWeb/TR-SPEC-101-11-consultas-ui.md) · [TR-SPEC-101-07-consultas-api](../../04-tareas/101-PedidosWeb/TR-SPEC-101-07-consultas-api.md) |
| **Dependencias** | [HU-GEN-15-diseniador-reportes](../001-Generaliddes/HU-GEN-15-diseniador-reportes.md) |
| **Origen** | 00-ControlCalidad-PQ #19 — 03/11/2026 |

## Origen

Control de calidad PQ 03/11/2026 — ítem **GEN-15 · Emisión de reportes en informes PedidosWeb**.

## Estado de alcance

| Campo | Valor |
|-------|-------|
| Estado | Finalizado |

## Narrativa

Como **usuario comercial**,  
quiero **emitir un reporte PDF** desde cada informe operativo,  
para **compartir o archivar** la misma información que veo en grilla, con formato profesional.

## Consultas en alcance

| Informe | HU base | `procedimiento` |
|---------|---------|-----------------|
| Presupuestos Ingresados | [HU-101-016](HU-101-016-consulta-presupuestos.md) | `pw_presupuestosingresados` |
| Pedidos Ingresados | [HU-101-015](HU-101-015-consulta-pedidos-ingresados.md) | `pw_pedidosingresados` |
| Pedidos Pendientes | [HU-101-017](HU-101-017-consulta-pedidos-pendientes.md) | `pw_pedidospendientes` |
| Detalle de Pedidos | [HU-101-028](HU-101-028-consulta-detalle-pedidos.md) | `pw_detallepedidos` |
| Deudas | [HU-101-021](HU-101-021-consulta-deuda.md) | `pw_deudaclientes` |
| Cheques | [HU-101-022](HU-101-022-consulta-cheques.md) | `pw_consultacheques` |
| Historial de Ventas | [HU-101-023](HU-101-023-historial-ventas.md) | `pw_historialventas` |
| Stock | [HU-101-018](HU-101-018-consulta-stock.md) | `pw_consultastock` |

## Criterios de aceptación

- [x] **CA-01:** Acción **Emitir reporte** con `data-testid="gridEmitReport"` (patrón host).
- [x] **CA-02:** Emisión respeta filtros activos equivalentes al GET consulta.
- [x] **CA-03:** Export Excel GEN-03 operativo en las ocho pantallas.
- [x] **CA-04:** Sin plantilla → mensaje i18n; no descarga vacía silenciosa.
- [x] **CA-05:** Piloto PDF validado (pedidos ingresados + deuda); resto mismo patrón toolbar.
- [x] **CA-06:** Web v1; native sin emitir (fase 2 explícita).

*Nuevas fallas:* abrir **nuevo CC**; no reabrir #19 ni esta HU.