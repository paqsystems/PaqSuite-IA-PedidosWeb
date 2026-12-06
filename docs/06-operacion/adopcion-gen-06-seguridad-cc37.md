# Adopción GEN-06 / GEN-08 — Seguridad admin y avatar (CC PQ #37)

## Frontend

- `/admin/roles` → `SecurityRolesPage`
- `/admin/roles/:rolId/atributos` → `RolAtributosPage`
- `/admin/permisos` → `PermisosAdminPage` (`tenancyMode="single"`)
- `/admin/empresas` → `EmpresasAdminPage` (`tenancyMode="single"`, tema vía `applyDxTheme`)
- `/admin/usuarios` → `UsuariosAdminPage`
- Menú MVP (`paqsuite_mvp.menuItems`): `pw_adminempresas`, `pw_adminusuarios` bajo `grp_seguridad`; ocultos si `ADMIN_SECURITY_UI_ENABLED=false` (`AuthorizedMenuBuilder` + `adminSecurityMenu` FE).
- Avatar: `showPreferences={false}` (sin entrada **Apariencias**)

i18n: `registerEmpresasAdminI18nResources`, `registerSecurityRolesI18nResources`, `registerUsuariosAdminI18nResources`, `registerPermisosAdminI18nResources` en `frontend/src/features/i18n/i18n.ts` (namespace `translation`).

## Backend

- `GET/PUT /api/v1/admin/empresas` (+ `show`) — `EmpresasController` + `EmpresaThemeCatalog`
- ABM usuarios GEN: `AdminUsuariosGenController` + `PedidosWebSpUserAdminRepository`
- `GET /api/v1/admin/usuarios?search=` → lookup paginado (permisos SDK); listado ABM sin `search` → SP `listAll`
- Binding **`ParametroStore`** → `DictionaryAuthParametroStore` (requerido por `PasswordPolicy` del controlador usuarios GEN)
- Requiere SP `pq_sp_admin_usuarios_*` del framework en instalación (`installation:update` / manifest).

## Smoke

1. Menú avatar sin opción Apariencias (web).
2. Procesos admin cargan componentes SDK sin grillas host fork.
3. Edición empresa MONO: solo actualizar, sin alta/baja.