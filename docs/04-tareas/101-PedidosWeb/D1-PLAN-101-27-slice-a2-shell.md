# Plan D1 / Parte D — TR-SPEC-101-27 slice A2 shell

| Campo | Valor |
|-------|--------|
| **Fecha** | 2026-11-28 |
| **Jira** | [PIAPEDWEB-66](https://paqsystems.atlassian.net/browse/PIAPEDWEB-66) |
| **Estado** | **D en ejecución** |

## Decisiones

| ID | Decisión |
|----|----------|
| D1-27-A2-01 | Montaje único: `frontend/src/app/layout/ShellLayout.tsx` compone `ShellLayout` SDK + `MenuSidebar` + `UserAvatarMenu` + `LanguageSelector`. |
| D1-27-A2-02 | `MenuAuthProvider` obligatorio con `onItemsLoaded` → permisos proceso (`useMenuProcessPermissions`). |
| D1-27-A2-03 | API menú GEN: `GET /user/menu` → `resultado.items` + `routeName` (alias de `routePath`). |
| D1-27-A2-04 | Idle GEN-04: `startIdleSession` / `stopIdleSession` en `SessionLifecycleManager` (flag host `inactivityLogoutEnabled`). |
| D1-27-A2-05 | E2E: testids SDK (`userMenu.*`, `menuNode-*`, `menuEmpty`). |

## Archivos tocados (D)

- FE: `ShellLayout.tsx`, `SessionLifecycleManager.tsx`, `installApiAuthFetch.ts`, `authClienteLogo.ts`, `menuApi.ts`, políticas menú, E2E smoke/avatar/menú.
- BE: `AuthorizedMenuBuilder.php`, `UserMenuController.php`, tests menú.

## Pendiente F

- Eliminar fork muerto (`ShellHeader`, `ShellSidebar`, `AvatarMenu`, `MenuSidebarPanel`) tras smoke.
- Normalizar mocks E2E restantes `resultado: []` → `{ items: [] }` en rutas `/user/menu`.
- Smoke CA-27-01 manual DESARROLLO/DEMO.