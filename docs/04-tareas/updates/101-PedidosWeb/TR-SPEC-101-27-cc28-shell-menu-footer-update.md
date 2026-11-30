# TR-SPEC-101-27-update CC #28 — Menú y pie del shell

Jira: [PIAPEDWEB-67](https://paqsystems.atlassian.net/browse/PIAPEDWEB-67)

| Campo | Valor |
|-------|--------|
| **TR origen** | [TR-SPEC-101-27-slice-a2-shell](../../101-PedidosWeb/TR-SPEC-101-27-slice-a2-shell.md) |
| **HU update** | [HU-101-063-cc28-shell-menu-footer-update](../../../../03-historias-usuario/updates/101-PedidosWeb/HU-101-063-cc28-shell-menu-footer-update.md) |
| **SPEC update** | [SPEC-101-27-cc28-shell-menu-footer-update](../../../../05-open-spec/updates/101-PedidosWeb/SPEC-101-27-cc28-shell-menu-footer-update.md) |
| **Estado** | **Pendiente de Revisión** — Parte D 30/11/2026 |
| **Implementación** | Host: wrapper de footer. Framework: corrección `MenuSidebar` |

## Alcance D

### A. MenuSidebar

1. No modificar el árbol ni crear un componente local.
2. Entregar al Framework la evidencia de Preview: hijos presentes, raíces `aria-expanded=false` y posiciones superpuestas.
3. Verificar en el pin corregido que las ramas se expandan y que cada hijo conserve su contenedor visual.
4. Mantener `MenuAuthProvider`, `onItemsLoaded`, `transformItems` y `labelKey`.

### B. Footer host

1. Revisar el contrato real de `ShellLayout.footer`.
2. Eliminar el envío duplicado del tenant en `empresa`/`cliente` o mapear cada campo a su fuente semántica correcta.
3. Mantener usuario, versión e i18n del SDK.
4. No crear un `ShellFooter` alternativo.

## Pruebas

- Smoke autenticado en Preview con usuario supervisor.
- Verificar ramas Pedidos, Informes y General expandidas.
- Verificar que el pie no renderice `devdev`.
- Test unitario del wrapper si el contrato de footer queda estable.
- No ejecutar cambios de base de datos ni seeds destructivos.

## Fuera de alcance

- `UserAvatarMenu`.
- `LanguageSelector` y banderas.
- Fork local del `MenuSidebar`.
