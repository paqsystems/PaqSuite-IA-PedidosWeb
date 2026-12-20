# SPEC-101-07 — Consultas API

Jira: PIAPEDWEB-19


| Campo | Valor |
|-------|--------|
| **SPEC madre** | [PedidosWeb_SPEC_MVP.md](PedidosWeb_SPEC_MVP.md) |
| **Estado** | En revisión |
| **Prioridad épica** | Must |
| **Última actualización** | 2026-09-21 (Parte I) |

## Objetivo

Endpoints de consulta con visibilidad, paginación y preparación para exportación **Excel** (GEN-03).

## In scope

- Pedidos ingresados (0; -1 según reglas consulta producto §17.1)
- Pedidos pendientes (1)
- Presupuestos activos (99) y cerrados (98)
- Stock, deuda, cheques, historial (§5.2 madre)
- **Historial:** query opcionales `fecha_desde` / `fecha_hasta` (`YYYY-MM-DD`) sobre `fecha_emi`, **además** del techo `DiasVentasDetalladas`. Vacío = no aplicar ese predicado; solo desde / solo hasta / ambos (rango inclusivo).
- **Stock:** excluir artículos con `stockeable = false` (join a `pq_pedidosweb_articulos`; null/ausente = stockeable).
- **Deuda para modal de carga:** reutilizar `GET /consultas/deuda?cod_cliente=…` (visibilidad GEN-02); el consumidor de carga no usa export/pivot.
- `fecha_proceso` en metadata de respuesta para carátula UI
- Filtros básicos + paginación
- **Nombre comercial del cliente** (`nombreFantasia`) en listados de cabecera
- **`fecha_proceso`** en metadata: presentación UI `dd/MM/yyyy HH:mm` (i18n, sin segundos)
- **Precio neto unitario** (`precioNeto` desde `precio_neto`) en consulta detalle (HU-101-028)
- **Cantidad venta** (`cantidadVenta` desde `cantidad_venta`) en consulta **Detalle de Pedidos** (`GET .../consultas/detalle-pedidos`, HU-101-028) — CC PQ #10. **Fuera:** listados cabecera (ingresados / pendientes / presupuestos).
- **Especial artículo** (`especial` string: `""` o `"*"`) en consulta **Detalle de Pedidos** — CC PQ #17. Origen: `pq_pedidosweb_articulos.especial` vía join del renglón.

## GEN-15 — emisión desde consultas (CC PQ #19)

Contratos API para **field-schema** y **emisión** (PDF u formato GEN-15 pinneado) sobre los ocho `procedimiento` emisibles, reutilizando datos de lectura por **SP** (regla 74) y envelope GEN-20:

`pw_presupuestosingresados`, `pw_pedidosingresados`, `pw_pedidospendientes`, `pw_detallepedidos`, `pw_deudaclientes`, `pw_consultacheques`, `pw_historialventas`, `pw_consultastock`.

Rutas host bajo `/api/v1/emissions/*` + adapters consulta; persistencia de plantillas en GEN-15 transversal. Detalle: [HU-101-055](../../03-historias-usuario/101-PedidosWeb/HU-101-055-emision-reportes-informes.md) · [TR-SPEC-101-07](../../04-tareas/101-PedidosWeb/TR-SPEC-101-07-consultas-api.md) § CC #19.

## Fuera de scope

- Pantallas React (101-11)
- Persistencia motor plantillas fuera del contrato GEN-15 SDK

## Dependencias

- SPEC-101-03, policies 101-06
- Parámetro `DiasVentasDetalladas` (contexto SPEC-001-04 pendiente)

## HU relacionadas

HU-101-015…018, HU-101-021…023, [HU-101-055](../../03-historias-usuario/101-PedidosWeb/HU-101-055-emision-reportes-informes.md) (emisión)

## Definición de listo

- [ ] Feature tests por endpoint Must
- [ ] OpenAPI + matriz permisos
- [x] CC PQ #1: nombre comercial, `fecha_proceso` minutos, `precioNeto` detalle
- [x] CC PQ #12: rango fechas historial + exclusión no stockeables en stock
- [x] CC PQ #10: `cantidadVenta` en detalle pedidos
- [x] CC PQ #17: `especial` (`""` / `"*"`) en detalle pedidos

## Historial de cambios

| Fecha | Origen | Resumen |
|-------|--------|---------|
| 04/06/2026 | CC PQ #1 | Columnas consulta cabecera + metadata + detalle |
| 09/06/2026 | Parte I | Unificación `SPEC-101-07-consultas-api-update` |
| 28/08/2026 | CC PQ #12 | Rango fechas historial + exclusión stock no stockeable |
| 30/08/2026 | Parte I | Unificación `SPEC-101-07-consultas-api-update-01` (CC PQ #12) |
| 30/07/2026 | CC PQ #10 | `cantidadVenta` en detalle pedidos (no cabecera) |
| 31/08/2026 | Parte I | Unificación `SPEC-101-07-consultas-api-update`. Sin updates abiertos |
| 21/09/2026 | Parte I · CC PQ #17 | Unificación `SPEC-101-07-consultas-api-update`: campo `especial` en detalle pedidos |
| 06/12/2026 | Parte I · CC PQ #19 | Unificación `SPEC-101-07-consultas-api-update` (GEN-15 emisión API). Sin updates abiertos 101-07 |
