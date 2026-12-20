# Plan de implementación D1 — TR-SPEC-101-27 slice A0 plataforma

| Campo | Valor |
|-------|--------|
| **Fecha** | 2026-11-27 |
| **Parte** | D1 — `ai-planning-mode` |
| **C1** | Apto con observaciones (§C1 en TR A0) |
| **TR** | [TR-SPEC-101-27-slice-a0-plataforma](TR-SPEC-101-27-slice-a0-plataforma.md) |
| **HU / SPEC** | [HU-101-061](../../03-historias-usuario/101-PedidosWeb/HU-101-061-adopcion-sdk-slice-a0-plataforma.md) · [SPEC-101-27](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **Jira** | [PIAPEDWEB-64](https://paqsystems.atlassian.net/browse/PIAPEDWEB-64) · épica [PIAPEDWEB-60](https://paqsystems.atlassian.net/browse/PIAPEDWEB-60) |
| **Estado del plan** | **En ejecución — Parte D** (2026-11-27) |
| **Tipo TR** | Plataforma — **común** (BE + toolchain FE mínimo); sin mobile |

---

## Alcance entendido

Cerrar **slice A0** de oleada A: validar pins Cloudsmith, config `paqsuite`, tenancy ya cableado (SPEC-101-26), **remap** de códigos auth en colisión con el catálogo SDK (`5101`/`5102`), **tanda 1** del puente envelope en health + tenant + mantener emisiones piloto, tests y doc `integracion-framework-sdk.md`. **No** login/shell UI (A1/A2). **No** migrar auth Sanctum a core en A0 (queda A1).

---

## Fuentes leídas

- SPEC-101-27 (MUST §1–3, §10, §13; slice A0; pins).
- HU-101-061 (B1).
- TR A0 + §C1.
- Código: `AuthErrorCodes.php`, `ValidatePaqTenant.php`, `HealthController.php`, `AuthLoginTest.php`, `GridLayoutTest.php` (2001/3001 **no** auth), `integracion-framework-sdk.md` § Oleada A.
- `backend/config/paqsuite.php` (`PAQSUITE_DEPLOY_MODE`), tests `ValidatePaqTenantTest`.

---

## Decisiones D1

| ID | Decisión |
|----|----------|
| **D1-27-A0-01** | Remap **solo** constantes `AuthErrorCodes::noCommercialProfile` (→ **5101**) e `invalidCredentials` (→ **5102**). **No** cambiar códigos `2001`/`3001` de dominio grid/pivot/emission tests (significado distinto al SDK AUTH). |
| **D1-27-A0-02** | Login FE sigue mapeando por **`respuesta`** (clave i18n), no por entero `error` — el remap es transparente al usuario; PHPUnit que asserten `error` en auth deben actualizarse si se añaden asserts numéricos. |
| **D1-27-A0-03** | `HealthController`: migrar a `PaqSuite\LaravelCore\Http\Responses\ApiResponse::success` manteniendo mismo `resultado` (`serviceName`, `status`). |
| **D1-27-A0-04** | `ValidatePaqTenant`: respuestas error vía **`PaqSuite\LaravelCore\Http\Responses\ApiResponse`** con `AuthErrorCodes::tenantInvalid` (1001 sin remap) o `errorFromCatalog` si el core expone código tenant equivalente — **una** factory en el middleware (sin `App\Http\Responses\ApiResponse`). |
| **D1-27-A0-05** | `PedidosWebEmissionsController`: **no tocar** en A0 salvo regresión; ya usa core `ApiResponse`. |
| **D1-27-A0-06** | E2E `change-password.spec.ts` que espera `error: 2001`: revisar si es credencial inválida auth → actualizar a **5102**; si es otro dominio, mantener. |
| **D1-27-A0-07** | FE `gridLayoutsApi.ts` / `pivotLayoutsApi.ts` comparan `errorCode === 2001` para duplicado layout — **fuera** del remap A0 (D1-27-A0-01). |
| **D1-27-A0-08** | Añadir tests unitarios mínimos que fijen valores 5101/5102 en `AuthErrorCodes`. Extender `AuthLoginTest` con `assertJsonPath('error', 5102)` en credenciales inválidas y `5101` en sin perfil comercial (opcional pero recomendado para CA-07). |

---

## Impacto esperado

### Base de datos

- Sin DDL salvo migraciones SDK **ADD** ya previstas por pin (sin `migrate:fresh` / DROP).
- Sin cambios en `pq_pedidosweb_*`.

### Backend

| Archivo / módulo | Acción |
|------------------|--------|
| `app/Support/AuthErrorCodes.php` | Constantes 5101/5102 |
| `app/Http/Controllers/HealthController.php` | `use` + `ApiResponse` core |
| `app/Http/Middleware/ValidatePaqTenant.php` | Envelope core en rechazo tenant |
| Resto dominio | Sin migración envelope en A0 |
| `composer.json` / lock | Verificar pin `1.3.18-beta.39` (sin bump salvo drift) |
| `.env.example` | Comentario `CLOUDSMITH_READ_TOKEN` si falta |

### Frontend

- **Cambio mínimo:** solo si algún módulo compara **literal** `3001`/`2001` para **auth** (grep en D); auth pages usan `respuestaKey` → probablemente **cero** cambios FE en A0.
- Sin nuevas pantallas.

### Mobile

- Sin cambios (A0 común).

### Tests

| Suite | Acción |
|-------|--------|
| `tests/Unit/AuthErrorCodesTest.php` | **Crear** (valores 5101/5102) |
| `tests/Feature/AuthLoginTest.php` | Assert `error` en casos 403/401 auth |
| `tests/Feature/ValidatePaqTenantTest.php` | Regresión legacy + multi |
| `tests/Feature/*Health*` | Regresión envelope `error: 0` |
| `GridLayoutTest` / `PivotConfigFeatureTest` | **No** modificar expects 2001/3001 |
| E2E | Solo si aplica D1-27-A0-06 |
| PHPUnit filtro | `HealthCheck`, `PaqTenant`, `AuthLogin` |

### Documentación

- `docs/01-arquitectura/integracion-framework-sdk.md`: fila A0 → **Implementado parcial** tras D; tabla remap; tanda envelope.
- TR A0: enlace a este D1 (metadatos).

### DevOps

- Sin cambio Forge/Vercel en A0 salvo verificar token Cloudsmith en CI local.
- Sin `installation:update` destructivo.

---

## Orden de trabajo (Parte D)

1. **Inventario** — `rg` `3001|2001|AuthErrorCodes` en backend/tests/frontend; clasificar auth vs grid/pivot/emission (matriz en PR).
2. **Remap** — `AuthErrorCodes.php` + tests unitarios.
3. **Auth feature tests** — asserts numéricos 5101/5102 donde corresponda.
4. **Health** — `HealthController` → core `ApiResponse`.
5. **Tenant** — `ValidatePaqTenant` → core `ApiResponse`; correr `ValidatePaqTenantTest`.
6. **E2E puntual** — solo archivos auth afectados por 2001 literal.
7. **Doc** — `integracion-framework-sdk.md` § A0.
8. **Smoke manual** — health DESARROLLO/DEMO; tenant inválido → 400 envelope sin 500.

---

## Riesgos

| Riesgo | Mitigación |
|--------|------------|
| Confundir remap auth con códigos grid `2001` duplicate | D1-27-A0-01; no tocar `GridLayoutTest` |
| Mezclar dos `ApiResponse` en un controller | Solo archivos listados en pasos 4–5 |
| Emission test espera Framework `3001` unauthenticated | No cambiar; distinto de `AuthErrorCodes::noCommercialProfile` |
| A1 empieza antes de merge A0 | Orden obligatorio: merge A0 antes de asserts 510x en integración |

---

## Tests a ejecutar (post D)

```bash
cd backend
php artisan test --filter=AuthLoginTest
php artisan test --filter=ValidatePaqTenant
php artisan test --filter=HealthCheck
php artisan test tests/Unit/AuthErrorCodesTest.php
```

Manual: `GET /api/v1/health` con `X-Paq-Cliente: DEMO` y `DESARROLLO`.

---

## Dudas / bloqueos

| ID | Tema | Resolución en plan |
|----|------|---------------------|
| — | ¿Migrar `App\Http\Responses\ApiResponse` host a alias del core? | **No** en A0; eliminación gradual post oleada A |
| — | SPEC-update en A0 solo | **Postergar** a cierre oleada A (CA-27-01) salvo cambio visible en health documentado |

Sin bloqueos para iniciar Parte D.

---

## Confirmación de alcance

- **Sin cambio funcional fuera de SPEC/HU/TR A0:** **Sí** — mismo contrato health; mismos mensajes i18n auth; solo entero `error` remapeado en dos códigos host; tenant inválido mismo comportamiento.
- **Sin shell/login/refactor lateral:** **Sí**.

---

## Siguiente SDD

- **D** — implementar según orden §Orden de trabajo.
- **E** — tests automatizados adicionales si el diff los requiere.
- Tras F de A0: **D1** de [TR A1](TR-SPEC-101-27-slice-a1-auth.md) (depende remap).