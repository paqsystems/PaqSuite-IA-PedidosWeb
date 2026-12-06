# CC #33 — Consulta de parámetros con SDK

Jira: [PIAPEDWEB-76](https://paqsystems.atlassian.net/browse/PIAPEDWEB-76)

| Campo | Valor |
|-------|-------|
| **SPEC origen** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **CC origen** | [Control de Calidad #33](../../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-33) |
| **Estado** | **Finalizado (Parte I 04/12/2026)** |
| **TR relacionada** | [TR-SPEC-101-30-cc33-parametros-sdk](../../04-tareas/101-PedidosWeb/TR-SPEC-101-30-cc33-parametros-sdk.md) |
| **Cierre I** | [I-SPEC-101-28-35](../../04-tareas/101-PedidosWeb/I-SPEC-101-28-35-cierre-formal.md) |

## Historia

Como usuario con permiso de consulta, quiero ver los parámetros de PedidosWeb
con la misma experiencia GEN del Framework, sin edición web ni pantalla duplicada
en el host.

## Criterios de aceptación

- **AC-01:** en web se muestra `ParametrosGeneralesPage` del SDK.
- **AC-02:** no hay botón de edición ni persistencia web.
- **AC-03:** los textos respetan i18n (UI GEN + catálogo dominio).
- **AC-04:** native sigue mostrando tarjetas kardex.
- **AC-05:** sin permiso `repo` el acceso se deniega.

## Gherkin

```gherkin
Feature: Consulta de parámetros SDK

  Scenario: Listado web
    Given un usuario con permiso de consulta de parámetros
    When abre /general/parametros en web
    Then ve la grilla GEN sin acciones de edición

  Scenario: Native kardex
    Given la app native con permiso
    When abre consulta de parámetros
    Then ve el listado kardex existente
```

## Fuera de alcance

Edición de parámetros; cambios de seed ERP.