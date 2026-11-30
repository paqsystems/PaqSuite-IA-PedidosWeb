# SPEC-101-27-update CC #28 — Menú y pie del shell SDK

Jira: [PIAPEDWEB-67](https://paqsystems.atlassian.net/browse/PIAPEDWEB-67)

| Campo | Valor |
|-------|--------|
| **SPEC origen** | [SPEC-101-27-adopcion-sdk-framework](../../101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **CC origen** | [Control de Calidad #28](../../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-28) |
| **Estado** | **Especificado** — Parte G 30/11/2026 |
| **Alcance** | GEN-07 menú y GEN-19 shell/pie |
| **Fuera de alcance** | GEN-08 avatar y GEN-02 selector de idiomas; se derivan al Framework |

## Hallazgo de menú

En Preview, el DOM contiene los procesos hijos con `aria-level="2"` y `data-item-id`, pero las ramas raíz quedan con `aria-expanded="false"` y los hijos se superponen visualmente con otras raíces. El backend host y el contrato `resultado.items` entregan la jerarquía; PedidosWeb no debe agregar un TreeView paralelo.

**Decisión:** derivar el defecto de render/expansión a `MenuSidebar` del Framework. El host solo debe conservar el cableado SDK y aportar catálogo, permisos y `labelKey`.

## Contrato del pie

El pie debe representar una única identificación de empresa/instalación, sesión y versión. No debe mostrar dos veces el mismo tenant. El wrapper host debe enviar al SDK valores semánticamente distintos o dejar que el SDK resuelva la presentación canónica según el modelo MONO.

## Criterios de aceptación

- **CA-28-SPEC-01:** la respuesta de menú con hijos se visualiza sin superposición y permite expandir/contraer cada rama.
- **CA-28-SPEC-02:** el host no implementa un reemplazo de `MenuSidebar`.
- **CA-28-SPEC-03:** el pie no concatena dos veces el mismo tenant.
- **CA-28-SPEC-04:** avatar e idiomas no generan cambios en PedidosWeb.
