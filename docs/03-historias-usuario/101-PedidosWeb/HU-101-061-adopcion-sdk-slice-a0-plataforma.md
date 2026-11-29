# HU-101-061 — Adopción SDK oleada A · slice A0 plataforma

Jira: [PIAPEDWEB-61](https://paqsystems.atlassian.net/browse/PIAPEDWEB-61)

| Campo | Valor |
|-------|--------|
| **ID** | HU-101-061-adopcion-sdk-slice-a0-plataforma |
| **SPEC origen** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **Épica** | [PIAPEDWEB-60](https://paqsystems.atlassian.net/browse/PIAPEDWEB-60) · Oleada A slice **A0** |
| **GEN** | 19, 20, 34, 35 |
| **Superficie** | **común** (BE + toolchain FE); sin pantallas de usuario nuevas |
| **Prioridad** | **Must** |
| **Estado** | **Pendiente** |
| **B1** | Enriquecida (2026-11-27) |
| **Dependencias** | [HU-101-060](HU-101-060-deploy-unico-pedidosweb2026.md) · [SPEC-101-26](../../05-open-spec/101-PedidosWeb/SPEC-101-26-deploy-unico-pedidosweb2026.md) |
| **TR** | [TR-SPEC-101-27-slice-a0-plataforma](../../04-tareas/101-PedidosWeb/TR-SPEC-101-27-slice-a0-plataforma.md) |

## Trazabilidad SPEC

| Criterio / entregable SPEC-101-27 | Cobertura HU |
|-----------------------------------|--------------|
| Slice A0 GEN 19, 20, 34, 35 | Metadatos GEN |
| Pins `1.3.18-beta.39` / `2.4.30-beta.21` | CA-01 |
| Cloudsmith GEN-35; prohibido Satis/Verdaccio prod | CA-01, RN-05 |
| `vendor:publish` → `config/paqsuite.php`; `PAQSUITE_PROYECTO=pedidosweb` | CA-02 |
| `PaqTenantStackMiddleware` · `multi_instalacion` (SPEC-101-26) | CA-03, CA-04 |
| **Done A0:** health 200; tenant inválido → catálogo SDK; `legacy_single_db` | CA-05, CA-04, CA-09 |
| Envelope puente + `ApiResponse` + remap `3001`/`2001` → 5xxx | CA-06, CA-07 |
| MUST §1 no copiar GEN | RN-02 |
| MUST §2 acceso SP | RN-01 |
| MUST §3 envelope catálogo SDK | CA-06, CA-07 |
| MUST §10 migraciones ADD idempotentes; sin `migrate:fresh` | RN-06, CA-10 |
| MUST §13 `integracion-framework-sdk.md` al cierre slice | CA-08 |
| CA-épica **CA-27-06** sin DROP masivo | RN-06 |
| Updates histórico A0: SPEC-001-05, SPEC-101-01, SPEC-101-26 | Preguntas abiertas (timing) |

## Narrativa

Como **responsable técnico del host PedidosWeb**,  
quiero **consumir el SDK de plataforma (tenancy, health, envelope y registry) sin copiar código GEN**,  
para **desplegar con el mismo contrato que el Framework y preparar login/shell en slices siguientes**.

## Contexto funcional

Slice **A0** de la épica SPEC-101-27: instalar y cablear la **base GEN** (tenancy, envelope, health, instalación/registry) antes de sustituir UI auth/shell en A1/A2. Complementa SPEC-101-26; **no** incluye login ni menú. El objetivo de épica es strangler por oleadas — este slice debe ser desplegable sin dual-motor de envelope ni dual-tenancy incompatible.

## Alcance incluido

- Declarar y fijar pins del SPEC en `composer.json` / `package.json`; resolver paquetes vía **Cloudsmith** (`CLOUDSMITH_READ_TOKEN`).
- `vendor:publish` → `config/paqsuite.php`; `PAQSUITE_PROYECTO=pedidosweb`.
- Stack tenancy SDK alineado a SPEC-101-26 (`PaqTenantStackMiddleware`, `multi_instalacion`, resolver `sql`).
- `GET /api/v1/health` sin regresión de contrato.
- Inicio **puente gradual** envelope: rutas acordadas en TR adoptan `PaqSuite\LaravelCore\Http\Responses\ApiResponse` + `PaqSuiteEnvelopeCatalog`; códigos host en colisión se remapean a rango **5xxx** (tabla en TR; SoT plan § envelope citado en A1 del SPEC).
- Documentar avance en `integracion-framework-sdk.md` (pins, binds, estado envelope/tenancy).

## Fuera de alcance (SPEC § fuera + slice)

- Pantallas login / forgot / reset / change (slice **A1**).
- `ShellLayout`, `MenuSidebar`, avatar, i18n shell (slice **A2**).
- Oleadas B–D (admin, grillas, capacidades, mobile recable).
- Reescribir SPEC-001/HU/TR cerrados en F (solo updates posteriores).
- Migrar dominio `pq_pedidosweb_*` a Eloquent SDK.
- GEN-24–30 inventados en host.
- Apagar Forge legacy (SPEC-101-26 rollout).
- Big-bang único PR con todas las oleadas.
- DROP / bootstrap destructivo en bases ERP compartidas.

## Reglas de negocio

1. **RN-01:** Acceso de negocio en rutas tocadas sigue por **SP**; binds `App\Repositories\Sp\*` (MUST §2).
2. **RN-02:** Prohibido copiar carpetas GEN del Framework al host (MUST §1).
3. **RN-03:** Tenant inválido → error del **catálogo SDK**, no fallback silencioso a tenant demo (Done A0).
4. **RN-04:** Flags/config deben seguir permitiendo **`legacy_single_db`** hasta cutover documentado (Done A0).
5. **RN-05:** Registry productivo **solo** Cloudsmith `paqsystems/paqsuite-sdk`; sin Satis/Verdaccio en deploy productivo (pins SPEC).
6. **RN-06:** Sin `DROP` masivo ni `migrate:fresh` en adopción (MUST §10; CA-27-06).

## Criterios de aceptación

- [ ] **CA-01 (común):** `composer install` y `npm ci` resuelven paquetes con pins del SPEC desde Cloudsmith (sin Satis/Verdaccio en CI/prod).
- [ ] **CA-02 (común):** `PAQSUITE_PROYECTO=pedidosweb`; `config/paqsuite.php` publicado y versionado (sin secretos en git).
- [ ] **CA-03 (común):** Con `X-Paq-Cliente` válido (`DESARROLLO` / `DEMO`), el runtime usa la conexión del tenant esperado.
- [ ] **CA-04 (común):** Tenant inexistente → respuesta envelope del catálogo SDK; sin exposición de stack/SQL.
- [ ] **CA-05 (común):** `GET /api/v1/health` → HTTP 200; envelope con **`error: 0`** en éxito (GEN-20).
- [ ] **CA-06 (común):** Rutas del alcance A0 (lista en TR) usan `ApiResponse` del core.
- [ ] **CA-07 (común):** Códigos de dominio que colisionaban con `3001`/`2001` del Framework quedan en rango **5xxx** acordado en TR; el catálogo SDK no se redefine.
- [ ] **CA-08 (común):** `docs/01-arquitectura/integracion-framework-sdk.md` refleja pins, tenancy y estado del puente envelope.
- [ ] **CA-09 (común):** Instalación con `legacy_single_db` habilitado sigue operativa según criterio documentado en TR.
- [ ] **CA-10 (común):** Migraciones del slice son **ADD** idempotentes; ningún script del slice ejecuta `migrate:fresh` ni DROP masivo `pq_pedidosweb_*`.

## Escenarios Gherkin

```gherkin
Feature: Plataforma SDK slice A0 (HU-101-061)

  Scenario: Health piloto DESARROLLO
    Given el backend en multi_instalacion según SPEC-101-26
    When el cliente llama GET /api/v1/health con X-Paq-Cliente DESARROLLO
    Then la respuesta es HTTP 200
    And el envelope tiene error 0

  Scenario: Health piloto DEMO
    Given el mismo backend
    When el cliente llama GET /api/v1/health con X-Paq-Cliente DEMO
    Then la respuesta es HTTP 200
    And el envelope tiene error 0

  Scenario: Tenant desconocido
    Given un codigo de cliente no registrado en EMPRESAS_CONEXION
    When se invoca un endpoint que exige tenant valido
    Then la API responde con error del PaqSuiteEnvelopeCatalog
    And no se abre conexion a BD de negocio del tenant

  Scenario: Instalacion legacy single db
    Given legacy_single_db habilitado en configuracion
    When se ejecuta el flujo de health acordado en TR
    Then el servicio responde sin exigir multi_instalacion donde el flag lo permite

  Scenario: Envelope sin colision 3001 Framework
    Given un flujo de rechazo que antes usaba codigo 3001 de dominio PedidosWeb
    When la respuesta sale por ApiResponse del core
    Then el codigo error no es 3001 del significado unauthenticated del SDK
```

## Supuestos

- Deploy único y filas piloto `DESARROLLO`/`DEMO` (HU-101-060 / SPEC-101-26) están alineados con este slice en la misma release.
- La tabla exacta 5xxx se define en TR (remisión A1 SPEC: plan adopción § envelope).
- GEN-34 (`installation:update` / ops) se valida en deploy Forge sin bloquear el cierre de A0 si el host ya cumple SPEC-101-26.

## Preguntas abiertas

- ¿Qué rutas entran en la **primera** tanda del puente envelope vs. siguientes PRs dentro de oleada A?
- ¿Publicación de SPEC-updates `SPEC-001-05`, `SPEC-101-01`, `SPEC-101-26` ocurre al cerrar A0 solo o al cerrar **oleada A** completa (CA-27-01)?

## Riesgos de ambigüedad

- **Puente gradual:** dos equipos podrían mezclar `App\Http\Responses\ApiResponse` y core en el mismo flujo si TR no lista rutas y orden.
- **Remap 5xxx:** sin tabla en TR, FE y PHPUnit podrían asumir códigos distintos.