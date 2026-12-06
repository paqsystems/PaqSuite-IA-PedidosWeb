# SPEC-101-11 — Consultas UI

Jira: PIAPEDWEB-23


| Campo | Valor |
|-------|--------|
| **SPEC madre** | [PedidosWeb_SPEC_MVP.md](PedidosWeb_SPEC_MVP.md) |
| **Estado** | En revisión |
| **Prioridad épica** | Must |
| **Última actualización** | 2026-09-21 (Parte I) |

## Objetivo

Pantallas de consulta con `DataGridDx`, layouts, exportación **Excel**, acciones por ícono y **vista pivot** opcional en informes analíticos (SPEC-001-08).

## In scope

- Grillas: pedidos ingresados, pendientes, presupuestos 99, presupuestos 98 (solo lectura)
- Stock, deuda, cheques, historial (modal detalle ventas)
- **Deuda:** importe/saldo en **verde** si a favor del cliente (saldo &lt; 0); **rojo** si vencido (`fecha_vto < hoy`) con saldo a cargo; si ambos, vencido manda cuando saldo &gt; 0 (CC PQ #12).
- **Historial:** DateBox fecha desde / fecha hasta (default vacío); query params `fecha_desde`/`fecha_hasta` (`data-testid`: `historialFechaDesde`, `historialFechaHasta`).
- **Stock UI:** sin controles extra; la grilla no lista no-stockeables (exclusión API).
- **Detalle de pedidos** (grilla plana cabecera + renglón)
- **CC PQ #4:** pivot en Detalle pedidos, Deudas, Cheques y Stock (`ConsultaGrillaPivotShell`, catálogo `pq_pivots_*`)
- Carátula con `fecha_proceso` (**formato `dd/MM/yyyy HH:mm`**, i18n, sin segundos)
- Columna **nombre comercial** del cliente en consultas cabecera (015/016/017/028)
- Ícono **Actualizar** (tooltip i18n) en informes de consulta — recarga datos de grilla
- Acción **Copiar** en pedidos pendientes (mismo patrón HU-101-026)
- Columna **Precio neto unitario** en detalle pedidos (HU-101-028)
- Columna **cantidad venta** (`cantidadVenta`, decimal `#,##0.00`, i18n `consultas.detalle.column.cantidadVenta`) en **Detalle de Pedidos** — CC PQ #10; visible junto a `cantidad` (no la reemplaza). Kardex mobile si aplica.
- Columna **especial** (`especial`, string `""` o `"*"`, i18n `consultas.detalle.column.especial`) en **Detalle de Pedidos** — CC PQ #17; visible junto a columnas de artículo. Kardex mobile si aplica.
- Export Excel (GEN-03); acciones ver/editar/eliminar según permisos (**eliminar** solo pedido 0)
- Pivot: diseños `pq_pivots_config`, plantilla inicial, refresh, export Excel pivot (GEN-08) cuando flags activos
- **GEN-15 (CC #19):** acción **Emitir reporte** en toolbar (`data-testid="gridEmitReport"`, i18n `emission.*`); convive con Excel GEN-03 y pivot GEN-12; **solo web** v1 (sin emitir en kardex mobile hasta fase 2)

## Fuera de scope
- Lógica API (101-07)
- Pivot en consultas de **cabecera** (ingresados, pendientes, presupuestos)

## Dependencias

- SPEC-101-07, SPEC-101-09, GEN-03, **SPEC-001-08** (pivots)

## HU relacionadas

HU-101-015…018, HU-101-021…023, HU-101-028, [HU-101-055](../../03-historias-usuario/101-PedidosWeb/HU-101-055-emision-reportes-informes.md)

## Definición de listo

- [x] ≥ 2 E2E por consulta crítica o suite agrupada documentada
- [x] Layouts y export operativos
- [x] CC PQ #1: nombre comercial, carátula fecha, actualizar, copiar pendientes, precio neto detalle
- [x] CC PQ #4: cuatro informes con toggle grilla/pivot; catálogo pivot; E2E detalle + deuda
- [x] CC PQ #12: colores saldo deuda; rango fechas historial; stock sin no-stockeables
- [x] CC PQ #10: columna `cantidadVenta` en detalle pedidos
- [x] CC PQ #17: columna `especial` en detalle pedidos (web + kardex mobile)

## Historial de cambios

| Fecha | Origen | Resumen |
|-------|--------|---------|
| 04/06/2026 | CC PQ #1 | Consultas UI: columnas, refresh, copiar pendientes |
| 09/06/2026 | Parte I | Unificación oleada CC PQ #1 |
| 11/06/2026 | CC PQ #4 / Parte G | Pivot en 4 informes — volcado updates |
| 16/06/2026 | Parte I CC #4 | Unificación `SPEC-101-11-consultas-ui-update`; manual y producto pivot |
| 28/08/2026 | CC PQ #12 | Colores deuda + rango fechas historial |
| 30/08/2026 | Parte I | Unificación `SPEC-101-11-consultas-ui-update-01` (CC PQ #12) |
| 30/07/2026 | CC PQ #10 | Columna UI `cantidadVenta` (solo Detalle de Pedidos) |
| 31/08/2026 | Parte I | Unificación `SPEC-101-11-consultas-ui-update`. Sin updates abiertos |
| 21/09/2026 | Parte I · CC PQ #17 | Unificación `SPEC-101-11-consultas-ui-update`: columna `especial` en detalle pedidos |
| 04/12/2026 | Parte I · CC PQ #30 | Unificación `SPEC-101-27-cc30-informes-sdk-update`: informes con GEN-11/12, layouts y export SDK; kardex mobile |
| 06/12/2026 | Parte I · CC PQ #19 | Unificación `SPEC-101-11-consultas-ui-update` (emitir reporte GEN-15). Sin updates abiertos 101-11 |
