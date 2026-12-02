# TR-SPEC-101-31-update CC #34 — Diseñador de reportes con SDK

Jira: [PIAPEDWEB-71](https://paqsystems.atlassian.net/browse/PIAPEDWEB-71)

| Campo | Valor |
|-------|-------|
| **SPEC** | [SPEC-101-31-cc34-emission-designer-sdk-update](../../../05-open-spec/updates/101-PedidosWeb/SPEC-101-31-cc34-emission-designer-sdk-update.md) |
| **HU** | [HU-101-069-cc34-emission-designer-sdk-update](../../../03-historias-usuario/updates/101-PedidosWeb/HU-101-069-cc34-emission-designer-sdk-update.md) |
| **Estado** | **Pendiente de Revisión** (D/E/F 02/12/2026) |

## Objetivo técnico

Validar y cerrar el cableado GEN-15 existente; añadir prueba de montaje FE y
evidencia D/E/F sin reimplementar el diseñador.

## Frontend

1. `DiseniadorReportesPage`: props SDK (`accessToken`, `platform`, `t`, `hasDesignPermission`, `renderDesigner`, `isNative`).
2. Vitest: montaje con mock de `EmissionReportDesignerPage` y `DxReportDesignerPanel`.
3. Policy mobile: `pedidosWebMobilePolicy` excluye `/general/diseniador-reportes`.

## Backend

1. Sin cambio obligatorio si tests `PedidosWebEmissionPilotApiTest` siguen verdes.
2. Seeder mantiene `name => '<Original>'` en reportes estándar.

## Tests

- Vitest `DiseniadorReportesPage.test.tsx`.
- PHPUnit emissions pilot (existente).
- Smoke manual CA-34-04 (batch CC #30–#34).

## Criterios técnicos

- **TR-CA-01:** no existe segunda página diseñador fuera del wrapper SDK.
- **TR-CA-02:** `hasNotificationServiceAdmin` permanece acorde al producto (hoy `false`).
- **TR-CA-03:** exclusion mobile intacta.

**Veredicto C1: Apto para D1.**