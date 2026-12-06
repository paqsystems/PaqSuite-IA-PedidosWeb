# CC #31 — Grillas de carga de pedidos con SDK

Jira: [PIAPEDWEB-70](https://paqsystems.atlassian.net/browse/PIAPEDWEB-70)

| Campo | Valor |
|-------|-------|
| **SPEC origen** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **CC origen** | [Control de Calidad #31](../../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-31) |
| **Estado** | **Finalizado (Parte I 04/12/2026)** |
| **TR relacionada** | [TR-SPEC-101-28-cc31-carga-pedidos-sdk](../../04-tareas/101-PedidosWeb/TR-SPEC-101-28-cc31-carga-pedidos-sdk.md) |
| **Cierre I** | [I-SPEC-101-28-35](../../04-tareas/101-PedidosWeb/I-SPEC-101-28-35-cierre-formal.md) |

## Historia

Como usuario de carga de pedidos, quiero que las grillas usen el componente
SDK para conservar una experiencia uniforme y compatible con web y mobile.

## Alcance

Aplica a `PedidosCargaRenglonesGrid` e `ImportacionMasivaGrid`.
La importación Excel se deriva al CC #38.

## Criterios de aceptación

- **AC-01:** las grillas se renderizan con `ProcessDataGrid`.
- **AC-02:** se conservan errores, validaciones, acciones y testids públicos.
- **AC-03:** native no monta DataGrid desktop.

## Gherkin

```gherkin
Feature: Carga de pedidos con componentes SDK

  Scenario: Grilla mobile
    Given la aplicación corre como native
    When se abre la carga de pedidos
    Then no se monta DataGrid desktop
```

## Fuera de alcance

- Cambios en API, SP, validación de negocio o formato del ERP.
- Importación Excel; pertenece al CC #38.

## Preguntas abiertas

- Qué pantallas de carga comparten exactamente el mismo catálogo de columnas y
  cuáles requieren adapters de dominio separados.

## Derivación

HU actualizada en A1/B1 — 01/12/2026. La importación fue retirada del
alcance y derivada al CC #38. **Lista para TR/C1.**
