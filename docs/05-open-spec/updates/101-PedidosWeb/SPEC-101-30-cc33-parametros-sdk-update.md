# SPEC-101-30-update CC #33 — Consulta de parámetros con SDK

Jira: [PIAPEDWEB-76](https://paqsystems.atlassian.net/browse/PIAPEDWEB-76)

| Campo | Valor |
|-------|-------|
| **SPEC origen** | [SPEC-101-27-adopcion-sdk-framework](../../101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **CC origen** | [Control de Calidad #33](../../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-33) |
| **Estado** | **Pendiente de Revisión** (implementación en repo; smoke manual pendiente) |
| **Alcance** | Consulta de parámetros Generales (solo lectura) |
| **HU relacionada** | [HU-101-068-cc33-parametros-sdk-update](../../../03-historias-usuario/updates/101-PedidosWeb/HU-101-068-cc33-parametros-sdk-update.md) |
| **TR relacionada** | [TR-SPEC-101-30-cc33-parametros-sdk-update](../../../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-30-cc33-parametros-sdk-update.md) |

## Objetivo

Adoptar **GEN-10** (`ParametrosGeneralesPage`) en web para el proceso
`pw_consultaparametros`, conservando **solo lectura** (valores desde ERP), el
contrato de permisos `pw_consultaparametros` y la vista **kardex** en native.

## Evidencia inicial

El host monta `ParametrosConsultaPage` con `ConsultaGridPage`/`DataGridDx` y
`ParametrosConsultaService` con Query Builder sobre `PQ_parametros_gral`. La API
expone `GET /api/v1/config/parametros`. El SDK espera `GET /api/v1/parametros`
con ítems GEN (`tipoValor`, `valor` tipado) y UI `ParametrosGeneralesPage`.

## Revisión A1 — alcance

| Eje | Resolución |
|-----|------------|
| UI web | `ParametrosGeneralesPage` con `programa=PedidosWeb`; columna de edición **oculta** (sin PATCH en host). |
| Native | Se mantiene `ConsultaKardexMobileView`; GEN-10 excluido en Capacitor. |
| Backend | Lectura vía SP sobre `PQ_parametros_gral` (`pq_sp_pedidosweb_parametros_list`); sin ruta PATCH. |
| API | `GET /api/v1/parametros` (envelope GEN). `GET /config/parametros` conserva forma legacy para kardex/E2E compatibles. |
| i18n | Claves UI GEN `parametros.*` en host; catálogo dominio `parametros.pedidosWeb.{clave}.*` vía remapeo `PedidosWeb` → `pedidosWeb`. |
| Permisos | `VisibilityPermissionGuard` + `pw_consultaparametros` / `repo` (no `PARAMETROS_PEDIDOSWEB`). |

### Veredicto A1

**Apto.** Solo lectura explícita; gap SDK (sin prop `readOnly`) resuelto en host
ocultando acciones de edición y omitiendo PATCH.

## Criterios de aceptación

- **CA-33-01:** web monta `ParametrosGeneralesPage` SDK.
- **CA-33-02:** listado por SP, sin Query Builder de negocio en la ruta GEN.
- **CA-33-03:** i18n de columnas/estados vía namespace acordado.
- **CA-33-04:** smoke manual pendiente (unificado con CC #30–#32).

## Fuera de alcance

- ABM / `PATCH` de parámetros en PedidosWeb.
- Migrar tabla `PQ_parametros_gral` a `pq_parametros_gral` GEN.
- Cambiar seed o valores ERP.

## Derivación SDD

Parte G/A1/B/B1/C/C1 — 02/12/2026. **Listo para D1.**