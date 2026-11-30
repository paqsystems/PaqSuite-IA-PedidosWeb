# HU-101-063-update CC #28 — Presentación del shell

Jira: [PIAPEDWEB-67](https://paqsystems.atlassian.net/browse/PIAPEDWEB-67)

| Campo | Valor |
|-------|--------|
| **HU origen** | [HU-101-063-adopcion-sdk-slice-a2-shell](../../101-PedidosWeb/HU-101-063-adopcion-sdk-slice-a2-shell.md) |
| **SPEC update** | [SPEC-101-27-cc28-shell-menu-footer-update](../../../05-open-spec/updates/101-PedidosWeb/SPEC-101-27-cc28-shell-menu-footer-update.md) |
| **Estado** | **Especificado** — Parte G 30/11/2026 |
| **Fuera de alcance** | Avatar e idiomas |

## Necesidad actualizada

Como usuario autenticado, quiero que el menú lateral muestre sus procesos hijos sin superposición y que el pie muestre una única identificación de empresa/instalación, para poder navegar y reconocer correctamente la sesión activa.

## Criterios de aceptación

- **CA-28-HU-01:** los hijos entregados por el endpoint de menú se muestran dentro de su rama y no se superponen con otras raíces.
- **CA-28-HU-02:** expandir y contraer una rama no oculta permanentemente sus procesos autorizados.
- **CA-28-HU-03:** el pie no repite el mismo código tenant en dos posiciones.
- **CA-28-HU-04:** la solución conserva el `ShellLayout` y `MenuSidebar` del SDK; no se crea un fork host.
- **CA-28-HU-05:** no se modifica avatar ni selector de idiomas en este alcance.
