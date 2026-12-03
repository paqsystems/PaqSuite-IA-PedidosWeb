# E — CC PQ #37 — Tests seguridad GEN-06/08

**Ejecutado:** 2026-12-03 (rama `v1.4.0`).

## Frontend (Vitest)

```powershell
cd frontend
npm test -- --run src/features/admin/security/gen06HostWiring.test.ts `
  src/features/admin/security/shared/adminSecurityMenu.test.ts `
  src/features/mobile/pedidosWebMobilePolicy.test.ts `
  src/shared/mobile/mobileMenuPolicy.test.ts
```

| ID | Archivo | Caso | Resultado |
|----|---------|------|-----------|
| FE-01 | `gen06HostWiring.test.ts` | `SecurityRolesPage` SDK, sin `DataGridDx` en roles | **OK** |
| FE-02 | `gen06HostWiring.test.ts` | Registro i18n GEN-06 (`register*AdminI18nResources`) | **OK** |
| FE-03 | `gen06HostWiring.test.ts` | Avatar `showPreferences={false}`, sin `ThemeSelectorModal` | **OK** |
| FE-04 | `adminSecurityMenu.test.ts` | Detección nodos roles/permisos/empresas/usuarios (CC #37) | **OK** (corregido 03/12) |
| FE-05 | `adminSecurityMenu.test.ts` | Flag off oculta todo el subárbol seguridad admin | **OK** |
| FE-06 | `pedidosWebMobilePolicy.test.ts` | Exclusión rutas `/admin/*` en native | **OK** (7 tests) |
| FE-07 | `mobileMenuPolicy.test.ts` | `/admin/roles` no permitido en mobile | **OK** |

**Total Vitest:** 4 archivos, **15 passed**.

### Cambio en Parte E

- `adminSecurityMenu.test.ts`: alineado a catálogo ampliado (`seguridad_usuarios`, `pw_adminempresas`); con `securityAdminEnabled=false` el árbol queda vacío si solo tenía procesos admin.

## Backend (PHPUnit)

```powershell
cd backend
php artisan test tests/Feature/AdminSecurityFeatureTest.php
```

| Estado 2026-12-03 | Nota |
|-------------------|------|
| **10 passed** (106 assertions, ~21,5 min, 2026-12-03 post-fix) | Fallo previo: `GET /api/v1/admin/usuarios?search=…` → **500** (`ParametroStore` sin bind). Fix: `PedidosWebGenCapabilitiesServiceProvider` + lookup con `search`. Suite completa OK. |

Cobertura de la suite (referencia): flag off → 404 admin; CRUD roles; atributos rol; permisos; lookup usuarios; vendedor sin acceso.

### Gaps (no bloquean F1 cableado)

- Sin Feature dedicado `GET/PUT /api/v1/admin/empresas` ni `AdminUsuariosGenController` en tests propios (API cubierta indirectamente si existe integración futura).
- Sin Playwright E2E admin SDK.

## Smoke manual (sigue en F)

- **CA-37-06:** menú + procesos admin en entorno Forge/preview con `ADMIN_SECURITY_UI_ENABLED` / parámetro MVP.

## Comandos rápidos post-fix

```powershell
cd c:\Programacion\PaqSuite-IA-PedidosWeb\frontend
npm test -- --run src/features/admin/security/
```

```powershell
cd c:\Programacion\PaqSuite-IA-PedidosWeb\backend
php artisan test tests/Feature/AdminSecurityFeatureTest.php
```