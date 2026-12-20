# HU-101-065 — CC #30 Informes cableados al SDK

Jira: [PIAPEDWEB-69](https://paqsystems.atlassian.net/browse/PIAPEDWEB-69)

| Campo | Valor |
|-------|--------|
| **SPEC** | [SPEC-101-11-consultas-ui](../../05-open-spec/101-PedidosWeb/SPEC-101-11-consultas-ui.md) · [SPEC-101-27](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **CC origen** | [Control de Calidad #30](../../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-30) |
| **Cierre I** | [I-CC-PQ-28-30-38](../../04-tareas/101-PedidosWeb/I-CC-PQ-28-30-38-cierre-formal.md) |
| **Estado** | **Finalizado (Parte I 04/12/2026)** |
| **TR relacionada** | [TR-SPEC-101-27-cc30-informes-sdk](../../04-tareas/101-PedidosWeb/TR-SPEC-101-27-cc30-informes-sdk.md) |

## Estado de alcance

| Campo | Valor |
|-------|-------|
| Estado | Especificado |

## Historia

Como **usuario de informes**,  
quiero que las grillas, pivots, plantillas y exportaciones utilicen el SDK
PaqSuite,  
para tener una experiencia consistente, traducida y compatible con las
capacidades transversales del Framework.

## Contexto funcional

Los cinco informes objetivo comparten superficies de consulta que deben
conservar sus datos y contratos de dominio mientras adoptan los componentes
GEN del SDK. La HU distingue presentador web y presentador native: el primero
usa las capacidades de informes del SDK y el segundo mantiene kardex.

## Alcance

Aplica exactamente a `ChequesPage`, `DetallePedidosPage`, `DeudaPage`,
`StockPage` y `HistorialVentasPage`. Los procesos de pedidos ingresados,
pedidos pendientes y parámetros no forman parte del alcance funcional de este
CC.

El resultado conserva las filas, columnas, filtros, permisos, `consultaId`,
acciones y endpoints actuales. En native, los informes pivot y Excel siguen
excluidos y las consultas mantienen vista kardex.

## Fuera de alcance

- Cambiar endpoints, filtros, columnas, permisos o reglas de negocio de los
  informes.
- Incorporar pivots, Excel o grillas desktop en native.
- Migrar en este CC las pantallas de pedidos o parámetros.
- Copiar componentes GEN desde Framework al host.

## Trazabilidad SPEC

| Entregable SPEC | Cobertura HU |
|-----------------|--------------|
| Grilla SDK | AC-01, AC-02 |
| Pivot SDK | AC-03, AC-04 |
| Layouts/plantillas | AC-05 |
| Excel | AC-06 |
| i18n | AC-07 |
| Mobile | AC-08 |

## Reglas de negocio y UX

1. El host no cambia el significado de columnas ni filtros al cambiar el
   presentador.
2. Un informe debe conservar su `proceso`, `gridId` y `consultaId`.
3. La grilla inicial es la vista web por defecto cuando el catálogo permite
   grilla y pivot.
4. El pivot se carga bajo demanda y no se monta en native.
5. Plantillas, totalizadores, refresh y exportación usan la capacidad SDK
   vigente.
6. Los textos GEN provienen del registro i18n del SDK; el host mantiene solo
   claves de dominio.

## Criterios de aceptación

- **AC-01:** un informe web muestra sus filas en `ProcessDataGrid` y conserva
  loading, error, refresh, filtros y acciones.
- **AC-02:** la grilla conserva `proceso`, `gridId`, layouts y permisos del
  proceso.
- **AC-03:** al seleccionar Pivot, se utiliza `ConsultaGrillaPivotShell` del
  SDK y se carga el dataset bajo demanda.
- **AC-04:** el pivot conserva catálogo, `consultaId`, layouts, refresh,
  exportación y drill-down existentes.
- **AC-05:** Guardar/seleccionar plantillas usa toolbar y cliente GEN sin
  persistencia local paralela.
- **AC-06:** exportar básico o formateado usa el export SDK con nombre,
  locale y formatos de columnas correctos.
- **AC-07:** cambiar idioma traduce menú contextual, layouts, filtros,
  agrupación, exportación y pivot.
- **AC-08:** native no monta pivot, Excel ni DataGrid desktop; usa kardex.
- **AC-09:** no se agrega CSS host para reemplazar la superficie de proceso SDK.

## Escenarios Gherkin

```gherkin
Feature: Informes con componentes SDK

  Scenario: Consulta en grilla web
    Given un informe autorizado con datos
    When el usuario abre el proceso
    Then se muestra ProcessDataGrid
    And puede actualizar, filtrar, agrupar, guardar layout y exportar

  Scenario: Alternar a pivot
    Given un informe con catalogo pivot habilitado
    When el usuario selecciona la vista pivot
    Then se monta ConsultaGrillaPivotShell del SDK
    And el dataset se carga bajo demanda

  Scenario: Consulta en native
    Given el usuario abre el mismo proceso en native
    When se resuelve la ruta
    Then no se monta pivot, Excel ni DataGrid desktop
    And se presenta kardex
```

## Supuestos explícitos

- El pin instalado del SDK contiene los exports necesarios y sus contratos no
  requieren un fork host.
- Los catálogos y endpoints actuales pueden adaptarse al modelo de catálogo
  SDK sin cambiar su semántica.

## Resoluciones A1

- Cada informe conserva su `proceso`, `gridId` y `pivotConsultaId`.
- La metadata local se transforma a `PivotConsultaCatalogDto`, incluyendo
  campos, tipos, captions, métricas, flags y versión.
- El dataset pivot se carga bajo demanda con los filtros actuales.
- Un wrapper solo puede sobrevivir como adapter fino, sin lógica GEN duplicada.
- Se conserva la matriz de `data-testid` públicos por informe.

## Preguntas abiertas

Ninguna funcional para iniciar la TR. Si durante la implementación un wrapper
contiene una regla no cubierta por el SDK, debe documentarse como adapter fino
y no resolverse ampliando el alcance.

## Veredicto B1

HU enriquecida desde el SPEC: **Sí con observaciones**. La TR debe aportar la
matriz de equivalencia de IDs públicos y la evidencia de paridad del mapper
pivot en los cinco informes.
