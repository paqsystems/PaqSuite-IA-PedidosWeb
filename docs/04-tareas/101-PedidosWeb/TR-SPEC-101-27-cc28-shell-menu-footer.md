# TR-SPEC-101-27 — CC #28 Menú y pie del shell

Jira: [PIAPEDWEB-67](https://paqsystems.atlassian.net/browse/PIAPEDWEB-67)

| Campo | Valor |
|-------|--------|
| **TR origen** | [TR-SPEC-101-27-slice-a2-shell](TR-SPEC-101-27-slice-a2-shell.md) |
| **HU** | [HU-101-071-shell-menu-footer-cc28](../../03-historias-usuario/101-PedidosWeb/HU-101-071-shell-menu-footer-cc28.md) |
| **SPEC** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **Cierre I** | [I-CC-PQ-28-30-38](I-CC-PQ-28-30-38-cierre-formal.md) |
| **Estado** | **Finalizado (Parte I 04/12/2026)** |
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
