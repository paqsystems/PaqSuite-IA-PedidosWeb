# HU-101-069-update CC #34 — Diseñador de reportes con SDK

Jira: [PIAPEDWEB-71](https://paqsystems.atlassian.net/browse/PIAPEDWEB-71)

| Campo | Valor |
|-------|-------|
| **SPEC origen** | [SPEC-101-31-cc34-emission-designer-sdk-update](../../../05-open-spec/updates/101-PedidosWeb/SPEC-101-31-cc34-emission-designer-sdk-update.md) |
| **CC origen** | [Control de Calidad #34](../../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-34) |
| **Estado** | **Especificada — C1 aprobado** |
| **TR relacionada** | [TR-SPEC-101-31-cc34-emission-designer-sdk-update](../../../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-31-cc34-emission-designer-sdk-update.md) |

## Historia

Como usuario con permiso de diseño, quiero configurar reportes de emisión desde
el shell GEN del Framework, usando el diseñador DevExpress del host sin pantallas
duplicadas en PedidosWeb.

## Criterios de aceptación

- **AC-01:** la ruta del menú abre `EmissionReportDesignerPage` del SDK.
- **AC-02:** el diseñador real se inyecta vía `renderDesigner` (DXXRD).
- **AC-03:** los reportes base se llaman `<Original>` según catálogo.
- **AC-04:** la ruta no está disponible en mobile MVP.
- **AC-05:** smoke: seleccionar proceso, editar y guardar sin perder contexto.

## Gherkin

```gherkin
Feature: Diseñador de reportes SDK

  Scenario: Acceso web con permiso
    Given un supervisor autenticado en web
    When abre el diseñador de reportes
    Then ve el shell GEN con opciones de proceso y reporte

  Scenario: Exclusión mobile
    Given la app native
    When intenta abrir el diseñador
    Then la ruta no forma parte del menú MVP mobile
```

**Lista para TR/C1.**