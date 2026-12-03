# Verificación del agente — CC #37 Seguridad GEN-06/08

| Campo | Valor |
|-------|--------|
| **Fecha** | 2026-12-03 |
| **Rama** | `v1.4.0` @ `249088a` (+ docs/tests posteriores) |
| **Commit referencia** | `249088a` — `feat: adopta seguridad GEN-06/08 y quita Apariencias avatar (CC #37)` |
| **Skill** | `agent-verification-guide` |

## Resultado

**Aprobado con observaciones** — cableado GEN-06/08 alineado al CC; **smoke CA-37-06** pendiente; **Parte E** con tests unitarios desactualizados y sin suite backend ejecutada en esta pasada.

---

## Evidencia por CA (bloque PQ #37)

| CA | Veredicto | Evidencia |
|----|-----------|-----------|
| **CA-37-01** Empresas SDK | Cumple | `EmpresasAdminPage.tsx` → `EmpresasAdminPage` SDK, `tenancyMode="single"`, callbacks tema `applyDxTheme`, `registerEmpresasAdminI18nResources`. BE: `EmpresasController` index/show/update, sin alta/baja. Ruta `adminSecurityRoutes` `/admin/empresas`. |
| **CA-37-02** Roles/permisos/usuarios SDK | Cumple | `RolesAdminPage` → `SecurityRolesPage`; `RoleAttributesPage` → `RolAtributosPage`; `PermisosAdminPage` / `UsuariosAdminPage` SDK. `data-testid` por página. |
| **CA-37-03** `tenancyMode="single"` | Cumple | Empresas + Permisos con `tenancyMode="single"`; `defaultEmpresaId={1}` en permisos. `useGenAdminSdkProps` fija `tenancy: 'single'`. |
| **CA-37-04** Avatar sin Apariencias | Cumple | `ShellLayout.tsx` `showPreferences={false}`; sin `ThemeSelectorModal` en shell (Vitest `gen06HostWiring`). |
| **CA-37-05** Menú + mobile | Cumple con observación | Mobile: `pedidosWebMobilePolicy` + tests excluyen `/admin/*`. FE: `adminSecurityMenu.ts` cubre roles/permisos/empresas/usuarios. **BE:** `AuthorizedMenuBuilder` solo bloquea roles/permisos si `securityAdminEnabled=false`; no lista `pw_adminempresas` / `/admin/empresas` (coherente con MVP sin ítems de menú empresas/usuarios). |
| **CA-37-06** Smoke menú + admin | Pendiente | Catálogo MVP (`paqsuite_mvp.php`) incluye solo **roles** y **permisos** bajo `grp_seguridad`; **no** hay seed de empresas/usuarios en menú MVP — rutas existen pero acceso típico vía URL directa o catálogo futuro. |

---

## Ejes de verificación (8)

### 1) Alcance

Implementación cubre a/b/c del CC: ABM SDK en rutas activas, avatar sin apariencias, API empresas + usuarios GEN.

### 2) Código

- Patrón host: `useGenAdminSdkProps` + `AdminSecurityGate` (mismo estilo que otras oleadas GEN en PedidosWeb).
- **Residual:** modales/API host legacy (`RoleFormModal`, `PermisoFormModal`, `rolesAdminApi.ts`, `permisosAdminApi.ts`) **sin** import en rutas lazy actuales — deuda de limpieza, no bloquea cableado.
- **Consistencia i18n:** `PermisosAdminPage` y `EmpresasAdminPage` pasan `i18nNamespace`; `RolesAdminPage`, `RoleAttributesPage` y `UsuariosAdminPage` no — SDK puede usar default; alinear a `translation` en TR menor.

### 3) Datos

Sin migraciones nuevas en commit #37. Usuarios GEN dependen de SP `pq_sp_admin_usuarios_*` vía `installation:update` (documentado en adopción).

### 4) Backend

- Rutas `api.php` admin usuarios → `AdminUsuariosGenController` + `PedidosWebSpUserAdminRepository`.
- Empresas: `EmpresaAdminRepository` core + whitelist tema `EmpresaThemeCatalog`.

### 5) Frontend

Wrappers mínimos, exclusiones mobile OK. Sin E2E Playwright admin.

### 6) Tests (ejecutados 2026-12-03)

| Suite | Comando | Resultado |
|-------|---------|-----------|
| Vitest wiring | `npm test -- --run src/features/admin/security/gen06HostWiring.test.ts` | **3/3 OK** |
| Vitest mobile policy | `pedidosWebMobilePolicy.test.ts` | **7/7 OK** |
| Vitest menú admin | `adminSecurityMenu.test.ts` | **4/4 OK** (corregido Parte E 2026-12-03) — ver [E-CC-PQ-37-tests.md](./E-CC-PQ-37-tests.md) |
| PHPUnit | `php artisan test tests/Feature/AdminSecurityFeatureTest.php` | **Pendiente re-ejecución** con BD SQL Server (seeds en `setUp`; agente sin resultado en >5 min) |

### 7) Documentación

- `docs/06-operacion/adopcion-gen-06-seguridad-cc37.md` — coherente con rutas.
- OpenAPI: paths admin preexistentes; empresas no verificado en esta pasada.

### 8) Trazabilidad

- PQ #37: CAs 01–05 marcados; **G/D/E/F** sin actas dedicadas (solo adopción + commit).
- Jira: PIAPEDWEB-75 (A0).

---

## Hallazgos críticos

Ninguno que impida smoke en entorno con `ADMIN_SECURITY_UI_ENABLED` y SP desplegados.

## Advertencias

1. **Tests `adminSecurityMenu.test.ts`** desincronizados con `adminSecurityMenu.ts` post #37 — corregir en **Parte E**.
2. **Menú producto:** empresas/usuarios no en seed MVP — validar en CA-37-06 si el cliente espera ítems en árbol Seguridad.
3. **PHPUnit admin:** re-ejecutar en entorno con SQL Server / fixtures del host.

## Sugerencias

- Añadir `i18nNamespace="translation"` en roles/atributos/usuarios (paridad Partes / regla 44).
- Extender `AuthorizedMenuBuilder` con empresas/usuarios si se agregan al catálogo y se exige ocultar con el mismo flag que roles.
- Eliminar o mover a `legacy/` modales ABM host no usados.
- E2E smoke opcional: login supervisor → `/admin/roles` carga grilla SDK (sin automatizar modal DX completo).

## Pendientes

- [ ] **CA-37-06** smoke manual (avatar, 4 procesos admin, edición empresa MONO sin alta/baja).
- [ ] Parte **E**: arreglar `adminSecurityMenu.test.ts` + ejecutar `AdminSecurityFeatureTest`.
- [ ] Parte **F** humana + actualizar PQ a **Finalizado** solo tras smoke.

## Recomendación final

**Continuar con Parte E** (tests menú + PHPUnit) y **smoke CA-37-06**. No marcar CC **Finalizado** sin smoke. Veredicto F1: **Aprobado con observaciones**.