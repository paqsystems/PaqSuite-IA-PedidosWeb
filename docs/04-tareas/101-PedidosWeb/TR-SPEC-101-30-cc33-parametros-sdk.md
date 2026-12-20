# CC #33 — Consulta de parámetros con SDK

Jira: [PIAPEDWEB-76](https://paqsystems.atlassian.net/browse/PIAPEDWEB-76)

| Campo | Valor |
|-------|-------|
| **SPEC** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **HU** | [HU-101-068-adopcion-sdk-parametros-cc33](../../03-historias-usuario/101-PedidosWeb/HU-101-068-adopcion-sdk-parametros-cc33.md) |
| **Cierre I** | [I-SPEC-101-28-35](I-SPEC-101-28-35-cierre-formal.md) |
| **Estado** | **Finalizado (Parte I 04/12/2026)** |

## Objetivo técnico

Reemplazar la grilla host por `ParametrosGeneralesPage`; cablear
`GET /api/v1/parametros` con `ParametroService` + `ParametroRepository` SP.

## Backend

1. Script `database/sp/pq_sp_pedidosweb_parametros_core.sql`:
   `pq_sp_pedidosweb_parametros_list` / `_get` sobre `PQ_parametros_gral`
   (columnas legacy → forma GEN).
2. `PedidosWebSpParametroRepository` + `PedidosWebSpCaller` (sqlsrv + sqlite
   fallback tests).
3. Bind `ParametroRepository` en `PedidosWebGenCapabilitiesServiceProvider`.
4. `GenParametrosController`: `GET /api/v1/parametros` con guard
   `pw_consultaparametros` / envelope `PaqSuiteEnvelopeCatalog`.
5. `ParametrosConsultaService` delega al repositorio (sin `DB::table` directo).

**Prohibido:** registrar `PATCH /parametros/{clave}`.

## Frontend

1. `ParametrosConsultaPage`: web → SDK + `testId="page-parametros-consulta"`;
   clase `pqParametrosConsultaReadOnly` oculta columna de acción.
2. `t` con remapeo `parametros.PedidosWeb.*` → `parametros.pedidosWeb.*`.
3. Native: sin cambios de presentador kardex.
4. Claves `parametros.title`, `parametros.list.*`, `parametros.value.*` en
   locales (5).

## Tests

- Unit repository / mapper legacy.
- Feature: auth + 403 en ambas rutas GET.
- Vitest: montaje SDK read-only.
- E2E: `page-parametros-consulta` visible (ajustar selectores si aplica).

## Criterios técnicos

- **TR-CA-01:** sin `ConsultaGridPage` en web para este proceso.
- **TR-CA-02:** SP desplegable documentado en commit/deploy.
- **TR-CA-03:** mobile policy intacta.

**Veredicto C1: Apto para D1.**