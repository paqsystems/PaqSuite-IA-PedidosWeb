# CC #32 — Smart Capture con SDK

Jira: [PIAPEDWEB-73](https://paqsystems.atlassian.net/browse/PIAPEDWEB-73)

| Campo | Valor |
|-------|-------|
| **SPEC origen** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **CC origen** | [Control de Calidad #32](../../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-32) |
| **Estado** | **Finalizado (Parte I 04/12/2026)** |
| **TR relacionada** | [TR-SPEC-101-29-cc32-smart-capture-sdk](../../04-tareas/101-PedidosWeb/TR-SPEC-101-29-cc32-smart-capture-sdk.md) |
| **Cierre I** | [I-SPEC-101-28-35](../../04-tareas/101-PedidosWeb/I-SPEC-101-28-35-cierre-formal.md) |

## Historia

Como usuario de carga de pedidos, quiero utilizar Smart Capture del SDK para
interactuar con el borrador sin una implementación visual paralela.

## Criterios de aceptación

- **AC-01:** se muestra `SmartCapturePanel` SDK.
- **AC-02:** el envío recibe contexto, credencial, modalidad, adjuntos y
  pending choice correctos.
- **AC-03:** las acciones devueltas actualizan el borrador y la cabecera.
- **AC-04:** se conservan respuestas, consultas, errores, preferencias e i18n.
- **AC-05:** native respeta la exclusión definida por la policy.

## Resoluciones A1/B1

- El SDK controla la UI del panel y el host conserva únicamente el adapter de
  turno y las acciones de dominio.
- Las credenciales se mapean desde el catálogo operativo vigente.
- Las consultas devueltas por el asistente mantienen su renderer de dominio
  fuera del composer SDK.
- La equivalencia de `data-testid` se verifica sobre IDs públicos, no sobre el
  DOM interno de DevExtreme.

## Gherkin

```gherkin
Feature: Smart Capture SDK en carga

  Scenario: Aplicar una instrucción al borrador
    Given una carga editable con una credencial LLM habilitada
    When el usuario envía una instrucción
    Then SmartCapturePanel entrega el turno al host
    And el host aplica las acciones de dominio

  Scenario: Sin configuración
    Given no existe una credencial operativa
    When se abre Smart Capture
    Then se muestra el estado de configuración requerido
```

## Fuera de alcance

- Cambios de API/SP o preferencias LLM.
- Motor de IA propio del host.

## Resoluciones C1

- La HU queda limitada a adoptar `SmartCapturePanel` GEN-03 en la carga de
  pedidos y conservar las acciones y consultas del dominio.
- La implementación se considera apta para D1 con el contrato de la TR.

## Derivación

HU actualizada en A1/B1/C1 — 01/12/2026. Apta para D1.
