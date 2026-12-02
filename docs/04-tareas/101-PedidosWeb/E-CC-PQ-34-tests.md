# E — CC PQ #34 — Tests diseñador SDK

**Repaso profundo:** 2026-12-02 (rama `v1.4.0`).

> **Nota de alcance:** el cableado GEN-15 (página, API, seeder, DXXRD host) proviene de **CC #19**; el CC #34 es **auditoría + regresión** (SPEC/HU/TR 101-31), no una reimplementación. La evidencia aquí contrasta contrato vs repo.

## Matriz de tests

### Frontend (Vitest)

```text
cd frontend
npm test -- --run src/features/gen/pages/DiseniadorReportesPage.test.tsx
npm test -- --run src/features/mobile/pedidosWebMobilePolicy.test.ts
```

| ID | Caso | Resultado 2026-12-02 |
|----|------|----------------------|
| FE-01 | Montaje SDK + `renderDesigner` → `DxReportDesignerPanel` | **OK** |
| FE-02 | `hasDesignPermission` con rol `Supervisor` | **OK** |
| FE-03 | `hasDesignPermission` con `accesoTotal` (sin Supervisor) | **OK** |
| FE-04 | Sin Supervisor ni accesoTotal → diseño denegado | **OK** |
| FE-05 | `hasNotificationServiceAdmin={false}` explícito | **OK** |
| FE-06 | `accessToken` + `platform.cliente` / `tenancy: single` | **OK** |
| FE-07 | `isNative` propagado desde `isNativeApp()` | **OK** (mock; SDK muestra `mobileExcluded` en native real) |
| FE-08 | Policy: diseñador fuera de prefijos mobile v3 | **OK** (7 tests policy) |
| FE-09 | Filtrado de menú mobile v3 no incluye deep-link diseñador | **OK** (en suite policy) |

**Salida resumida:** 11 tests passed (4 diseñador + 7 policy), ~7 s.

### Backend (PHPUnit)

```text
cd backend
php artisan test tests/Unit/Emission/EmissionDesignerSchemaGen37Test.php
php artisan test tests/Feature/Emission/PedidosWebEmissionPilotApiTest.php
```

| ID | Caso | Resultado 2026-12-02 |
|----|------|----------------------|
| BE-01 | Schemas diseñador 8 procesos (labels + port-names) | **OK** — 8/8, 546 assertions, ~9 s |
| BE-02 | Catálogo procesos: caption ≠ `<Original>` | **OK** |
| BE-03 | Reportes estándar `name === '<Original>'` | **OK** |
| BE-04 | Emisión PDF piloto (`pw_pedidosingresados`, `pw_deudaclientes`) | **OK** (`%PDF` en download) |
| BE-05 | Field-schema autenticado ≠ 3001 | **OK** |

**Certificación BE 02/12/2026 (post-sync):**

```text
php artisan test tests/Feature/Emission/PedidosWebEmissionPilotApiTest.php
→ 5 passed (88 assertions), Duration ~721 s
```

**Preparación entorno (obligatoria si login 401):**

1. `password_hash` de usuarios MVP debe coincidir con `SEED_MVP_PASSWORD` de `phpunit.xml` (`TestSeedPassword123`). Una vez:
   - `SEED_MVP_PASSWORD=TestSeedPassword123 SEED_MVP_REFRESH_PASSWORDS=true php artisan paqsuite:seed-seguridad-mvp`
2. Test `setUp`: `paqsuite.instalacion.resolver=config` + instalación `DESARROLLO|pedidosweb` (como `AuthLoginTest`).
3. BD RDS `paqsystems_pedidosweb_demo` con tablas `pq_emission_*`.

**Fix PHPUnit (repaso):** `@dataProvider` solo en `testPilotProcessEmitsPdf`; `testProcessesCatalogExposesDisplayNames` sin provider duplicado.

### Smoke manual (fuera de E automatizado)

| ID | Caso SPEC CA-34-04 | Estado |
|----|-------------------|--------|
| SM-01 | Abrir diseñador, elegir proceso/reporte, guardar, reabrir sin perder contexto | **Pendiente humano** — requiere DXXRD/ASP.NET o `PAQSUITE_EMISSION_DX_MODE=fake` + Vite |

## Comandos de referencia (TR)

- Vitest wrapper: obligatorio TR — **cubierto** (ampliado a permisos y props).
- PHPUnit pilot: obligatorio TR — **pendiente re-ejecución en PC integración**.
- Schemas JSON: soporte diseñador GEN-15 — **OK** en agente (sin BD de negocio).

## Deuda de test sugerida (no bloquea F1 documental)

1. Test de componente o integración de `DxReportDesignerPanel` con `readDxReportingConfig()` mockeado (`hostMissing` vs `dxHost`).
2. E2E Playwright opcional: deep-link `/general/diseniador-reportes` con sesión mock (fuera de alcance mínimo TR).

## Pendiente

Smoke manual unificado CC #30–#34 (`F-CC-PQ-34-verificacion.md`).