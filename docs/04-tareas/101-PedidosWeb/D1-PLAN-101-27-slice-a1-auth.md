# Plan de implementación D1 — TR-SPEC-101-27 slice A1 auth (GEN-04)

| Campo | Valor |
|-------|--------|
| **Fecha** | 2026-11-28 |
| **Parte** | D1 + **D en ejecución** |
| **TR** | [TR-SPEC-101-27-slice-a1-auth](TR-SPEC-101-27-slice-a1-auth.md) |
| **Jira** | [PIAPEDWEB-65](https://paqsystems.atlassian.net/browse/PIAPEDWEB-65) |
| **Dependencia** | A0 remap 5101/5102 |

## Decisiones D1

| ID | Decisión |
|----|----------|
| D1-27-A1-01 | Envelope auth Sanctum: **`PaqSuite\LaravelCore\Http\Responses\ApiResponse`** directo en `AuthController` (sin adaptador host duplicado). |
| D1-27-A1-02 | Cliente HTTP auth: **`apiRequest`** en `authApi.ts` + `changePasswordApi.ts` (ya cableado; sin fetch paralelo en auth). |
| D1-27-A1-03 | **Change-password:** `AuthCardLayout` + logo `resolveAuthClienteLogoUrl`; conservar `data-testid` (`changePassword*`, `first-login-gate`). |
| D1-27-A1-04 | `installApiAuthFetch`: permanece para SDK/emisiones; fuera de tanda auth §5.2. |

## Parte D — archivos tocados (2026-11-28)

- `frontend/src/features/auth/ChangePasswordPage.tsx` + `.css`
- `backend/app/Http/Controllers/AuthController.php`
- `backend/tests/Feature/ChangePasswordTest.php` (`error: 0`)
- `docs/01-arquitectura/integracion-framework-sdk.md`

## Pendiente F / smoke

- PHPUnit `AuthLoginTest` / `ChangePasswordTest` con seed seguridad (conflicto `locale` `supervisor.mvp`).
- E2E auth + change-password en CI local.