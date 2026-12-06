# HU-101-064 — CC #29 Acceso de negocio por SP/gateway

Jira: [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

| Campo | Valor |
|-------|--------|
| **SPEC** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **CC origen** | [Control de Calidad #29](../../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-29) |
| **Cierre I** | [I-CC-PQ-28-30-38](../../04-tareas/101-PedidosWeb/I-CC-PQ-28-30-38-cierre-formal.md) — PQ abierto |
| **Estado** | **Pendiente de Revisión** (F1 no aprobado) |
| **TR relacionada** | [TR-SPEC-101-27-cc29-acceso-sp-agente](../../04-tareas/101-PedidosWeb/TR-SPEC-101-27-cc29-acceso-sp-agente.md) |

## Estado de alcance

| Campo | Valor |
|-------|-------|
| Estado | Especificado |

## Historia

Como **instalación de PedidosWeb**,  
quiero que las operaciones de negocio usen contratos de stored procedures
ejecutables localmente o mediante gateway/agente,  
para mantener el mismo comportamiento y seguridad cuando la base ERP no está
expuesta directamente al backend del producto.

## Alcance

La historia cubre consultas, carga, catálogos, asistente, dashboard,
visibilidad, integración y capacidades GEN adoptadas que lean o escriban datos
de negocio. El resultado debe ser transparente para el frontend: mismos
envelopes, permisos, filtros, paginación, orden y DTOs.

No cubre health, autenticación, tenancy plumbing, migraciones ni scripts de
despliegue de SP.

## Trazabilidad SPEC

| Entregable/criterio SPEC | Cobertura HU |
|--------------------------|--------------|
| Inventario de endpoints/procesos | AC-01, AC-08 |
| Adapter local y adapter gateway con firma lógica común | AC-01, AC-02 |
| Preservación de permisos, visibilidad y contrato API | AC-03, AC-04 |
| Reutilización de adapters en carga, asistente y dashboard | AC-05, AC-06 |
| Prohibición de expansión incierta `IN`/`whereIn` | AC-07 |
| Excepciones permitidas y no destructividad | AC-08, AC-09 |

## Contexto funcional

El usuario no cambia su flujo de trabajo: continúa accediendo a consultas,
carga, catálogos, asistente, dashboard e integración mediante las mismas rutas y
permisos. La diferencia interna es que el dato se obtiene mediante un contrato
SP/gateway que permite ejecutar el mismo caso de uso en dos modos de instalación.

Las capacidades GEN que ya tienen repository SP en el SDK se consumen mediante
su binding vigente; esta HU no crea una pantalla ni un motor GEN alternativo.

## Reglas de negocio

1. Una instalación con `agent_id` y `client_id` usa gateway; una instalación
   sin ambos valores usa el adapter SQL local.
2. La selección del modo no modifica permisos, visibilidad, paginación, orden,
   envelope ni reglas de dominio.
3. El gateway solo recibe el contrato permitido y parámetros tipados.
4. Las excepciones de plumbing no habilitan SQL directo para operaciones de
   negocio.
5. La lista de clientes/artículos visible no se materializa en PHP para armar
   una expansión de parámetros incierta.

## Superficies

| Superficie | Aplicación |
|------------|------------|
| Común/backend | adapters, SP, gateway, DTOs, permisos, envelope y tests |
| Web | sin cambio visual previsto; solo se conserva el contrato API |
| Mobile/native | no portar DataGrid ni procesos excluidos; cualquier API reutiliza el mismo adapter |

## Criterios de aceptación

- **AC-01:** El usuario puede consultar procesos autorizados con instalación en
  modo SQL local sin regresión funcional.
- **AC-02:** El mismo proceso puede ejecutarse mediante gateway/agente sin enviar
  SQL libre desde el host.
- **AC-03:** Los filtros de visibilidad comercial se aplican igual en ambos
  modos.
- **AC-04:** La paginación, orden, totales y errores conservan el contrato API
  vigente.
- **AC-05:** La grabación de pedidos conserva sus validaciones, transacciones y
  envelope, pero delega persistencia y lecturas de negocio al adapter/SP.
- **AC-06:** El asistente y dashboard reutilizan los mismos adapters de dominio;
  no ejecutan consultas directas propias.
- **AC-07:** Una lista grande no genera más de 2100 parámetros por expansión
  PHP de `IN`/`whereIn`.
- **AC-08:** Cada excepción permitida queda identificada y justificada en la
  matriz de acceso.
- **AC-09:** No se eliminan ni vacían tablas para instalar o probar los SP.

## Escenarios Gherkin

```gherkin
Feature: Acceso de negocio compatible con agente

  Scenario: Consulta en SQL local
    Given una instalación sin modo gateway
    When el usuario consulta un proceso autorizado
    Then el service usa el adapter SP local
    And la respuesta mantiene el envelope y los filtros vigentes

  Scenario: Consulta mediante agente
    Given una instalación con agent_id y client_id
    When el usuario consulta el mismo proceso autorizado
    Then el host invoca el contrato gateway del SP
    And no envía SQL libre ni cambia el resultado funcional

  Scenario: Universo grande de clientes
    Given una lista de clientes visible de tamaño incierto
    When se ejecuta una consulta de negocio
    Then el filtro se resuelve dentro del SP o mediante JOIN/EXISTS
    And PHP no expande la lista en whereIn
```

## Supuestos explícitos

- El Framework mantiene disponible un contrato de gateway equivalente al SP
  local o documenta el gap antes de implementar la familia.
- Las tablas de dominio actuales permanecen; el cambio afecta la vía de acceso,
  no el modelo funcional.
- Los SP nuevos se desplegarán mediante artefactos idempotentes de instalación,
  nunca mediante bootstrap destructivo.

## Preguntas abiertas

- ¿Qué familia se implementa primero después de cerrar C1? La TR propone
  consultas, pero C1 debe confirmarlo con la capacidad del SDK y los contratos
  disponibles.
- ¿Qué contratos SP ya existen en `laravel-core` para cada proceso GEN? Debe
  verificarse contra el pin instalado antes de D1.

## Riesgos de ambigüedad

- La auditoría puede encontrar operaciones históricas sin contrato SP
  equivalente; deben quedar como gap explícito y no resolverse copiando SQL al
  host.
- Una migración transversal simultánea puede afectar compatibilidad; la TR debe
  separar slices y mantener tests de equivalencia por familia.

## Referencias

- [SPEC-101-27](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) § CC #29
- [TR-SPEC-101-27-cc29](../../04-tareas/101-PedidosWeb/TR-SPEC-101-27-cc29-acceso-sp-agente.md)
- [D slice logs integración](../../04-tareas/101-PedidosWeb/D-CC-PQ-29-slice-log-integracion-sp.md)
- [SPEC-101-03-repositories](../../../05-open-spec/101-PedidosWeb/SPEC-101-03-repositories.md)
- [SPEC-101-04-services-pedidos](../../../05-open-spec/101-PedidosWeb/SPEC-101-04-services-pedidos.md)
- Regla base de stored procedures y acceso por agente.
