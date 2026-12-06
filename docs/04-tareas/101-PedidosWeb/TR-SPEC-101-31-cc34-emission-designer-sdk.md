# CC #34 — Diseñador de reportes con SDK

Jira: [PIAPEDWEB-71](https://paqsystems.atlassian.net/browse/PIAPEDWEB-71)

| Campo | Valor |
|-------|-------|
| **SPEC** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **HU** | [HU-101-069-adopcion-sdk-emission-designer-cc34](../../03-historias-usuario/101-PedidosWeb/HU-101-069-adopcion-sdk-emission-designer-cc34.md) |
| **Cierre I** | [I-SPEC-101-28-35](I-SPEC-101-28-35-cierre-formal.md) |
| **Estado** | **Finalizado (Parte I 04/12/2026)** |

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