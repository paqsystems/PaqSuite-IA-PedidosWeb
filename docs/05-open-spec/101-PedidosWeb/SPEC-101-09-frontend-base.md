# SPEC-101-09 — Frontend base

Jira: PIAPEDWEB-21


| Campo | Valor |
|-------|--------|
| **SPEC madre** | [PedidosWeb_SPEC_MVP.md](PedidosWeb_SPEC_MVP.md) |
| **Estado** | Finalizado |
| **Prioridad épica** | Must (extensión módulos negocio) |

## Objetivo

Estructura React + DevExtreme para módulos PedidosWeb: rutas, cliente API, integración menú.

## In scope

- Rutas lazy de procesos MVP (menú §8 producto)
- Cliente HTTP con `X-Paq-Cliente`
- Reutilizar shell, sidebar, i18n, temas, `DataGridDx` (GEN-03)

## Fuera de scope

- Pantalla de carga (101-10)
- Reimplementar login/shell ya entregados

## Dependencias

- `SPEC-001-01`, `SPEC-001-03` implementados

## Definición de listo

- [ ] Rutas registradas y protegidas
- [ ] Placeholders o páginas vacías enlazadas al menú seed

## Historial — CC PQ #28 (Parte I 04/12/2026)

Shell SDK: menú vía `MenuSidebar` sin TreeView host; pie sin tenant duplicado; navegación in-app (`findProcessRouteByMenuKey`). Defecto de expansión visual del menú → Framework. Ver [I-CC-PQ-28-30-38](../../04-tareas/101-PedidosWeb/I-CC-PQ-28-30-38-cierre-formal.md).

## Historial — navegación menú SPA (11/12/2026)

- Procesos del menú / dashboard: solo `navigate` in-app vía `openShellProcess` (y `goToProcess` del dashboard).
- **Prohibido** `window.location.assign` / hard reload como “reparación” si el Outlet no cambia: remontaba `AuthProvider` («Cargando sesión…») y borraba menú/header/footer.
- Rutas MVP en `pedidosWebRoutes`: **import estático** (no `React.lazy`) para montaje fiable del proceso sin colgar el `Outlet` en Suspense.
