# TR-SPEC-101-27 — Slice A1 auth (GEN-04)

Jira: [PIAPEDWEB-65](https://paqsystems.atlassian.net/browse/PIAPEDWEB-65)

| Campo | Valor |
|-------|--------|
| **HU relacionada** | [HU-101-062](../../03-historias-usuario/101-PedidosWeb/HU-101-062-adopcion-sdk-slice-a1-auth.md) |
| **SPEC relacionada** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **Épica** | [PIAPEDWEB-60](https://paqsystems.atlassian.net/browse/PIAPEDWEB-60) |
| **Prioridad** | **Must** |
| **Dependencias** | [TR-SPEC-101-27-slice-a0-plataforma](TR-SPEC-101-27-slice-a0-plataforma.md) (remap 5101/5102) |
| **Estado** | **Pendiente de revisión** (Parte D — 2026-11-28) |
| **Última actualización** | 2026-11-28 |

---

## 1) Resumen

Completar **GEN-04** en PedidosWeb: layouts SDK en auth, cliente `apiRequest` en flujos listados, **change-password** en `AuthCardLayout`, sin mover `CommercialProfileResolver` al SDK.

---

## 2) In scope / Out of scope

| In | Out |
|----|-----|
| `AuthLoginLayout` — `LoginPage.tsx` | `ShellLayout`, menú (A2) |
| `AuthCardLayout` — forgot, reset, **change-password** | Selector empresas |
| `authClienteLogo` (o helper host) | Reescribir SPEC-001-02 |
| Delta host: resolver comercial, `functionalProfile`, APIs Sanctum | Idle en login page |
| `apiRequest` tanda auth | Copiar auth SDK al host |

---

## 3) Criterios de aceptación (mapeo HU)

| CA HU | Verificación |
|-------|----------------|
| CA-01…CA-05 | E2E auth existentes + revisión manual change-password |
| CA-06, CA-11 | Lista §5.2 migrada a `apiRequest` |
| CA-07…CA-09 | Seeds HU-101-001 + E2E perfiles |
| CA-10 | Sin `LoginCard`/`Forgot` HTML fork |
| CA-12 | Change-password + envelope remap en login |

---

## 4) Frontend

### 4.1 Archivos objetivo

| Pantalla | Export SDK | Archivo host | Estado piloto |
|----------|------------|--------------|---------------|
| Login | `AuthLoginLayout` | `frontend/src/features/auth/LoginPage.tsx` | Hecho |
| Forgot | `AuthCardLayout` | `ForgotPasswordPage.tsx` | Hecho |
| Reset | `AuthCardLayout` | `ResetPasswordPage.tsx` | Hecho |
| Change password | `AuthCardLayout` | `ChangePasswordPage.tsx` | Hecho (D 2026-11-28) |

### 4.2 `data-testid` estables (no eliminar)

`loginUsername`, `login-submit`, `loginTenant`, `loginPassword`, `auth-error-no-commercial-profile`, `localeSelectorForgotPassword`, tests en `frontend/tests/e2e/auth-*.spec.ts`.

### 4.3 Mobile

- Rama `isNativeApp()`: tenant primero; mismo `AuthLoginLayout` donde el SPEC lo permita.
- Sin cambiar `pedidosWebMobilePolicy` en este TR.

### 4.4 i18n / DX

- Textos vía `t()`; sin literales ES en JSX.
- `syncDevExtremeLocale` en selector de idioma de auth (patrón GEN-02).

---

## 5) Cliente HTTP — tanda auth (`apiRequest`)

Migrar **en este slice** las llamadas de:

| Flujo | Módulo orientativo |
|-------|-------------------|
| Login / refresh token | servicio auth host |
| Logout | idem |
| Forgot / reset / change password | `features/auth/*` services |
| `GET /user/me` post-login | si usado en gate comercial previo a shell |

**Permanece** cliente legacy temporal solo en módulos fuera de auth explícitamente listados en TR A2.

Paridad: `error: 0` éxito; códigos **5101** / **5102** post-A0; `resolveAuthMessage` del SDK o host unificado.

---

## 6) Backend (sin reimplementar negocio)

| Componente | Acción |
|------------|--------|
| `CommercialProfileResolver` | Sin mover; invocado post-credenciales |
| `SessionContextBuilder` | Mantener; errores con `AuthErrorCodes` remapeados |
| `PostLoginBusinessGate` / equivalente | Mantener contrato 403 comercial |
| Controllers auth Sanctum | Tanda 2 envelope: `PaqSuite\LaravelCore\Http\Responses\ApiResponse` **o** adaptador único que delegue al core manteniendo claves i18n |
| Rutas | Sin cambio de paths públicos |

**Prohibido** duplicar validación de contraseña en SDK; BE host sigue SoT.

---

## 7) Pruebas

| Suite | Casos |
|-------|-------|
| E2E | `auth-login-profiles.spec.ts`, forgot/reset smoke, change-password error en contexto |
| PHPUnit | login comercial, credenciales inválidas (assert 5102), sin perfil (5101) |
| Manual | Cliente + vendedor seed; mobile emulator tenant |

---

## 8) Documentación

- SPEC-update borrador `SPEC-001-02` (motor UI auth = GEN-04) al cierre **oleada A**.
- `integracion-framework-sdk.md`: fila A1, lista `apiRequest`.

---

## 9) Orden de implementación sugerido (D1)

1. Verificar remap 5101/5102 (A0).
2. Change-password → `AuthCardLayout`.
3. Migrar servicios auth a `apiRequest`.
4. Controllers auth → envelope core.
5. E2E verde.

---

## E — Ejecución de tests (2026-11-28)

| Superficie | Comando | Resultado |
|------------|---------|-----------|
| Vitest | `changePasswordForm.test.ts` (incl. suite completa `npm run test`) | **PASS** 284/284 |
| PHPUnit | `ChangePasswordTest` | **No ejecutado hasta verde** — bloqueado por mismo 401 seed en `AuthLoginTest` (véase TR A0 §E) |
| Playwright | `tests/e2e/change-password.spec.ts` | **FAIL** (18/19 del subset oleada A); mocks OK; navegación falló cuando Vite no estaba en puerto configurado + ajustes shell SDK pendientes en selectores |

### Evidencia unitaria FE

- Layout `AuthCardLayout` + formulario cambio clave: tests Vitest auth **verde**.
- Mock E2E `error: 5102` en change-password alineado a remap A0.

### Pendiente F1

- `ChangePasswordTest` feature + E2E change-password tras verde login (BD MVP o refresh password).
- Revisar selectores E2E post-`UserAvatarMenu` SDK (menú DX: elemento detached).

---

## C1 — Revisión de ambigüedad (2026-11-27)

| Campo | Valor |
|-------|--------|
| **Veredicto** | **Apto con observaciones** |
| **Puede pasar a D1** | **Sí** (tras o en paralelo con A0 si remap no mergeado) |

### Observaciones menores

1. **§6 controllers auth:** elegir **una** vía en D1 — (a) `PaqSuite\LaravelCore\Http\Responses\ApiResponse` directo en controllers Sanctum, o (b) adaptador host que delegue al core; prohibido mantener ambos en el mismo controller.
2. **`resolveAuthMessage`:** D1 fija un solo helper (SDK `apiRequest` + catálogo FE auth); actualizar E2E que assertan `error: 2001` literal.
3. **`GET /user/me`:** incluir en lista §5.2 solo si el flujo login actual lo invoca antes del shell; si no, marcar explícitamente fuera de tanda.
4. **Mobile:** D1 enumera archivo (p. ej. rama `LoginPage` / wrapper native) donde tenant-first queda verificado; no segundo layout fork.

### Dependencia crítica (no bloqueo si orden D1 respeta)

- A1 asume **5101/5102** aplicados (TR A0). Implementar A1 sin A0 rompe CA-08/CA-09 HU-062.

### Sin contradicciones TR ↔ HU-062 ↔ SPEC (slice A1).