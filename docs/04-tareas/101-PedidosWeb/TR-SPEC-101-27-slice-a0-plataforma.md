# TR-SPEC-101-27 — Slice A0 plataforma (GEN-19/20/34/35)

Jira: [PIAPEDWEB-64](https://paqsystems.atlassian.net/browse/PIAPEDWEB-64)

| Campo | Valor |
|-------|--------|
| **HU relacionada** | [HU-101-061](../../03-historias-usuario/101-PedidosWeb/HU-101-061-adopcion-sdk-slice-a0-plataforma.md) |
| **SPEC relacionada** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **Épica** | [PIAPEDWEB-60](https://paqsystems.atlassian.net/browse/PIAPEDWEB-60) |
| **Prioridad** | **Must** |
| **Dependencias** | TR/SPEC-101-26 implementado · pins SPEC-101-27 |
| **Estado** | **Pendiente de revisión** (Parte D — 2026-11-28) |
| **Plan D1** | [D1-PLAN-101-27-slice-a0-plataforma](D1-PLAN-101-27-slice-a0-plataforma.md) (2026-11-27) |
| **Última actualización** | 2026-11-28 |

---

## 1) Resumen

Cerrar el **slice A0**: deps Cloudsmith, config PaqSuite, tenancy SDK operativo, health estable y **primer tramo** del puente envelope host → `PaqSuite\LaravelCore\Http\Responses\ApiResponse`, con **remapeo** de códigos auth en colisión. No toca UI auth/shell (A1/A2).

---

## 2) In scope / Out of scope

| In | Out |
|----|-----|
| `composer.json` / `package.json` pins; `.env.example` Cloudsmith | Login/shell FE |
| `config/paqsuite.php` publish + `PAQSUITE_PROYECTO` | Oleadas B–D |
| Middleware `PaqTenantStackMiddleware` + validación tenant SDK | DROP / bootstrap destructivo |
| Puente envelope (rutas tanda 1) + tabla remap | Migrar dominio `pq_pedidosweb_*` |
| `integracion-framework-sdk.md` | Reescribir SPEC históricos (solo updates al cierre A) |
| Tests PHPUnit tenant + health + remap auth (unit) | |

---

## 3) Criterios de aceptación (mapeo HU)

| CA HU | Verificación TR |
|-------|-----------------|
| CA-01…CA-02 | Lockfiles + CI doc; `composer show paqsuite/laravel-core` pin SPEC |
| CA-03…CA-05 | `HealthCheckTest`, `PaqTenant*Test`, smoke manual DESARROLLO/DEMO |
| CA-06 | Rutas tanda 1 usan `PaqSuite\LaravelCore\Http\Responses\ApiResponse` |
| CA-07 | Tabla §4.2 aplicada; FE auth preparado en A1 |
| CA-08 | §8 doc integración |
| CA-09…CA-10 | Feature flag `legacy_single_db` + sin migraciones destructive |

---

## 4) Contratos técnicos

### 4.1 Pins (SoT SPEC-101-27)

| Paquete | Pin |
|---------|-----|
| `paqsuite/laravel-core` | `1.3.18-beta.39` |
| `@paqsuite/react-core` | `2.4.30-beta.21` |

Registry Cloudsmith único; prohibido Satis/Verdaccio en prod/CI.

### 4.2 Remap envelope auth (obligatorio A0)

No modificar `PaqSuiteEnvelopeCatalog`. Constantes PHP host y claves i18n **sin cambio**; solo el **entero `error`** en JSON.

| Constante `AuthErrorCodes` | Antes | Después | Clave i18n (sin cambio) |
|----------------------------|-------|---------|-------------------------|
| `noCommercialProfile` | 3001 | **5101** | `auth.noCommercialProfile` |
| `invalidCredentials` | 2001 | **5102** | `auth.invalidCredentials` |

Otros códigos en `App\Support\AuthErrorCodes` permanecen hasta oleada posterior salvo nueva colisión documentada.

**Implementación:**

1. Actualizar constantes en `backend/app/Support/AuthErrorCodes.php`.
2. Alinear `frontend` `resolveAuthMessage` / mapeos envelope que comparan por número.
3. Actualizar tests PHPUnit y E2E que assertan `3001`/`2001`.
4. Login/refresh aún pueden usar `App\Http\Responses\ApiResponse` en tanda 1; formato `{ error, respuesta, resultado }` con **`error: 0`** éxito.

### 4.3 Puente envelope — tanda 1 (A0)

Usar **`PaqSuite\LaravelCore\Http\Responses\ApiResponse`** en:

| Área | Rutas / archivos orientativos |
|------|-------------------------------|
| Health | `routes/api.php` health (si no está ya en core) |
| Tenant inválido | `ValidatePaqTenant` → respuesta vía catálogo SDK |
| Emisiones GEN (ya piloto) | `PedidosWebEmissionsController` (mantener patrón existente) |

**Permanecen** en `App\Http\Responses\ApiResponse` hasta **TR A1** (tanda 2): grupo `auth/*`, controladores dominio PedidosWeb masivos.

Criterio de corte tanda 1: tests verdes + smoke health + tenant; sin mezclar dos factories de response en el **mismo** controller.

### 4.4 Tenancy

- Middleware: `PaqTenantStackMiddleware` alias `paq.tenant`.
- Modo: `PAQSUITE_DEPLOY_MODE=multi_instalacion` (SPEC-101-26).
- Tenant inválido: envelope SDK, sin query de negocio.
- `legacy_single_db`: si `config/paqsuite.php` / flag documentado está activo, health y rutas acordadas siguen operativas sin exigir fila `EMPRESAS_CONEXION` donde el runbook lo permite.

---

## 5) Impacto por capa

### Backend

- Verificar `PaqSuiteCoreServiceProvider` y middleware aliases publicados.
- `php artisan vendor:publish --tag=paqsuite-config` si falta diff.
- `.env.example`: `PAQSUITE_PROYECTO=pedidosweb`, `CLOUDSMITH_READ_TOKEN` (comentario ops, no valor).
- Sin nuevos accesos Eloquent a dominio; excepciones auth Sanctum sin cambio.

### Frontend

- Sin pantallas nuevas A0.
- Preparar constantes envelope auth (5101/5102) en cliente compartido si hay comparación numérica hardcoded.

### Ops

- Forge/Vercel: token Cloudsmith lectura.
- Sin `installation:update` destructivo; GEN-34 vía runbook existente SPEC-101-26.

### Datos

- Migraciones: solo **ADD** idempotentes del SDK si faltan; **prohibido** `migrate:fresh` / DROP `pq_pedidosweb_*`.

---

## 6) Pruebas

| Tipo | Alcance |
|------|---------|
| PHPUnit | `HealthCheck`, `PaqTenant*`, unit `AuthErrorCodes` valores 5101/5102 |
| Manual | `GET /api/v1/health` DESARROLLO + DEMO |
| Manual | `X-Paq-Cliente` inválido → sin 500 |

---

## 7) Entregables documentación

- Actualizar [`docs/01-arquitectura/integracion-framework-sdk.md`](../../01-arquitectura/integracion-framework-sdk.md): fila A0, pins, tanda envelope, tabla remap.
- Al cierre oleada A (no obligatorio solo A0): borrador SPEC-update `SPEC-101-26` / `SPEC-001-05` si cambió contrato visible.

---

## 8) Riesgos / bloqueos

- Mezcla de `ApiResponse` host y core en un mismo flujo auth antes de A1.
- CI sin `CLOUDSMITH_READ_TOKEN` → falla install (esperado).

---

## E — Ejecución de tests (2026-11-28)

| Superficie | Comando | Resultado |
|------------|---------|-----------|
| PHPUnit unit | `php artisan test tests/Unit/AuthErrorCodesTest.php` | **PASS** (5101/5102 sin colisión catálogo SDK) |
| PHPUnit feature | `php artisan test tests/Feature/HealthCheckTest.php` | **PASS** |
| PHPUnit feature | `php artisan test tests/Feature/ValidatePaqTenantTest.php` | **PASS** (2) |
| PHPUnit feature | `AuthLoginTest` / `SeedSeguridadMvpTest` (suite focal oleada A) | **Parcial** — ver notas |
| Vitest | `cd frontend && npm run test` | **PASS** 88 archivos / 284 tests |
| Playwright | Subset smoke + auth (oleada A) | **No representativo** en este entorno (puerto dev) |

### Ajuste soporte BD compartida (`Ankas_del_sur`)

`SecurityMvpSeeder`: conflictos de seed relajados en usuarios existentes (solo flags `activo` / `inhabilitado` / `first_login` / `menu_abrir_nueva_pestana`; `Pq_Permiso` sincroniza `id_rol` sin abortar por ID distinto). `paqsuite:seed-seguridad-mvp` → **exit 0**.

### Bloqueos / observaciones

1. **Feature auth en BD ERP:** `AuthLoginTest::testLoginSuccessForCliente` → **401** (~137 s) porque el hash de `cliente.mvp` en BD compartida no coincide con `paqsuite_seed.mvpPassword` (el seed no refresca password si ya hay hash). Para suite verde local: base dedicada `*_dev` o `PAQSUITE_SEED_REFRESH_PASSWORDS=true` con consentimiento operativo.
2. **E2E:** puertos **3010/3020** → `EACCES` en esta PC; workaround documentado en TR A2 (`PLAYWRIGHT_DEV_PORT`).

### Pendiente F1

- Re-ejecutar `AuthLoginTest`, `ChangePasswordTest`, `UserMenuTest`, `SeedSeguridadMvpTest` en base MVP o con refresh de password acordado.

---

## C1 — Revisión de ambigüedad (2026-11-27)

| Campo | Valor |
|-------|--------|
| **Veredicto** | **Apto con observaciones** |
| **Puede pasar a D1** | **Sí** |

### Observaciones menores (cerrar en D1)

1. **Flag legacy:** nombre canónico `PAQSUITE_DEPLOY_MODE` = `legacy_single_db` \| `multi_instalacion` (`config/paqsuite.php` § deploy.mode); hu test `ValidatePaqTenantTest`.
2. **`ValidatePaqTenant`:** hoy usa `App\Http\Responses\ApiResponse`; D1 debe alinearlo al catálogo SDK (§4.3) sin cambiar código HTTP del health.
3. **Auditoría remap:** antes de cambiar constantes, `rg` repo de comparaciones `3001`/`2001` (incl. `gridLayoutsApi.ts`, `change-password.spec.ts`, PHPUnit); solo remapear semántica **auth** `AuthErrorCodes`; si otro módulo reutiliza el mismo entero, documentar en D1 o ampliar tabla §4.2.
4. **Health controller:** D1 nombra archivo/ruta concreta al migrar a `PaqSuite\LaravelCore\Http\Responses\ApiResponse`.

### Sin contradicciones TR ↔ HU-061 ↔ SPEC-101-27 (slice A0).