# SPEC-101-27 — Adopción SDK Framework (oleadas A→D)

Jira: [PIAPEDWEB-60](https://paqsystems.atlassian.net/browse/PIAPEDWEB-60)

| Campo | Valor |
|-------|--------|
| **SPEC madre** | [PedidosWeb_SPEC_MVP.md](PedidosWeb_SPEC_MVP.md) |
| **Relacionado** | [SPEC-101-26](SPEC-101-26-deploy-unico-pedidosweb2026.md) · [integracion-framework-sdk.md](../../01-arquitectura/integracion-framework-sdk.md) · [plan-adopcion-sdk-framework.md](../../06-operacion/plan-adopcion-sdk-framework.md) |
| **Producto** | [Adopcion-SDK-Framework.md](../../02-producto/PedidosWeb/Adopcion-SDK-Framework.md) |
| **Estado** | **En revisión** (oleada C CC #31–#35 unificados I 04/12/2026; CC #28–#30 y #38 en `updates/`) |
| **Modo de cambio** | Oleadas A→D; **no** big-bang; **no** reescritura de SPEC-001/HU/TR cerrados en F |

## Objetivo

Sustituir, por fases, las implementaciones **GEN copiadas en el host** por el consumo del **SDK Framework** versionado (`paqsuite/laravel-core` + `@paqsuite/react-core` vía **GEN-35 Cloudsmith**), preservando **dominio PedidosWeb** (pedidos, visibilidad comercial, consultas, kardex mobile, asistente de carga con `actions`, handlers Excel de pedidos).

Complementa [SPEC-101-26](SPEC-101-26-deploy-unico-pedidosweb2026.md) (infra tenancy/deploy); esta épica cubre **montaje GEN** en código.

## Enunciado canónico (host)

```text
Adopción SDK en PedidosWeb: montar GEN-xx. UI/motor = [export SDK]. No reimplementar.
SoT motor: Framework SPEC-001-xx. Host: delta CommercialProfileResolver, pq_menus, consultaId,
handler Excel pedidos, ChatCorpusProvider, actions de carga, pedidosWebMobilePolicy, kardex.
```

## Pins de referencia

| Paquete | Pin host (2026-11-27) |
|---------|------------------------|
| `paqsuite/laravel-core` | `1.3.18-beta.39` |
| `@paqsuite/react-core` | `2.4.30-beta.21` |

Registry: Cloudsmith `paqsystems/paqsuite-sdk`; secreto `CLOUDSMITH_READ_TOKEN` (regla 45). Prohibido Satis/Verdaccio en deploy productivo.

## Oleadas y slices

| Slice | Oleada | GEN | Entrega resumida | Updates histórico (post F) |
|-------|--------|-----|------------------|----------------------------|
| **A0** | A | 19, 20, 34, 35 | Deps, tenancy, envelope bridge, health | SPEC-001-05, SPEC-101-01, SPEC-101-26 |
| **A1** | A | 04 | Login / forgot / reset / change-password + gate comercial host | SPEC-001-02 |
| **A2** | A | 01, 02, 07, 08, 19 | Shell SDK, menú, avatar, i18n grid, tema A1 | SPEC-001-01, SPEC-101-09 |
| **B3** | B | 06 | Admin seguridad (roles/permisos/usuarios) vía SP | SPEC-001-02-admin |
| **B4** | B | 11 | ProcessDataGrid + layouts; consulta piloto | SPEC-001-03, SPEC-101-11 |
| **C*** | C | 09–18, 21, 03 | Una capacidad / PR (BYOK, chat, pivot, excel, dashboard, params RO, tareas, auditoría, smart capture, install ops) | Por GEN |
| **C1** | C | 11 | Grillas carga — CC #31 | [I-SPEC-101-28-35](../../04-tareas/101-PedidosWeb/I-SPEC-101-28-35-cierre-formal.md) |
| **C2** | C | 03 | Smart Capture carga — CC #32 | mismo |
| **C3** | C | 10 | Parámetros consulta RO — CC #33 | mismo |
| **C4** | C | 15 | Diseñador reportes — CC #34 | mismo |
| **C5** | C | 13 | Tareas programadas — CC #35 | mismo |
| **D6** | D | 22 | Re-cable Capacitor; policy + kardex | SPEC-001-11, SPEC-101-17 |

**Orden obligatorio:** cerrar OpenSpec + implementación de la oleada **N** antes de abrir la **N+1** en código productivo.

## MUST — transversal (todas las oleadas)

1. **No copiar** carpetas GEN del Framework al host (regla 19).
2. Acceso de negocio por **SP** (regla 74); binds host `App\Repositories\Sp\*`, no smoke Eloquent en prod.
3. **Envelope:** adoptar `PaqSuite\LaravelCore\Http\Responses\ApiResponse` + `PaqSuiteEnvelopeCatalog` en rutas GEN; **remapear** códigos host que colisionan (`3001`/`2001` PedidosWeb → rango host acordado, p. ej. 5xxx).
4. **GEN-10:** solo **consulta** parámetros; prohibido ABM PATCH en PedidosWeb.
5. **GEN-05 / GEN-23:** no aplica (`tenancy=single`).
6. **GEN-15:** diseñador (`EmissionReportDesignerPage`) adoptado CC #34; emisión desde consultas y SPEC Framework global siguen CC #19 residual; no clonar diseñador DX en host.
7. **Login comercial:** `CommercialProfileResolver` + `pq_pedidosweb_login` permanece **host** (post-login gate).
8. **Chat:** contrato canónico GEN-21 `/turns`; **`actions`** de carga asistente = dominio SPEC-101-18…20 (no sustituir silenciosamente).
9. **Mobile:** exclusiones pivot, excel-import, admin seguridad, `openInNewTab`; consultas = kardex.
10. **Destructivo BD:** prohibido sin consentimiento explícito; migraciones GEN = **ADD** idempotentes, sin `migrate:fresh`.
11. **i18n:** `registerGridI18nResources` + `syncDevExtremeLocale`; sin forks `grid.summary.*` / `menu.*` GEN en JSON host (regla 43).
12. **Menú:** `MenuSidebar` con `t`, `locale`, `labelKey` en todo `pq_menus` (regla 42).
13. Documentar avance en `integracion-framework-sdk.md` al cierre de cada slice.

## Slice A — plataforma (detalle)

### A0 — Base

| Ítem | Contrato |
|------|----------|
| Paquetes SDK | `composer.json` / `package.json` + Cloudsmith |
| Config | `vendor:publish` → `config/paqsuite.php`; `PAQSUITE_PROYECTO=pedidosweb` |
| Tenancy | `PaqTenantStackMiddleware` · `multi_instalacion` + resolver `sql` (SPEC-101-26) |
| Health | `GET /api/v1/health` sin regresión |
| Envelope | Puente gradual host → core |

**Done A0:** health 200; tenant inválido → catálogo SDK; flags permiten `legacy_single_db`.

### A1 — Auth (GEN-04)

| Export SDK | Uso host |
|------------|----------|
| `AuthLoginLayout` | Login web + chrome mobile (tenant primero en native) |
| `AuthCardLayout` | Forgot / reset / change-password |
| `apiRequest` | Gradual vs `ApiClientError` local |

**Delta host (permanece):** `CommercialProfileResolver`, sesión `functionalProfile`, `loginTenant`, flujos forgot/reset API actuales.

**Piloto en código (rama v1.4.0):** layouts SDK login/forgot/reset; pendiente **change-password** y envelope/remap.

**Done A1:** paridad login cliente/vendedor; 403 sin perfil comercial; forgot/reset/change OK; E2E smoke auth verde.

### A2 — Shell (GEN-01/02/07/08/19)

| Export SDK | Sustituye local |
|------------|-----------------|
| `ShellLayout`, `MenuSidebar`, `UserAvatarMenu`, `LanguageSelector` | `ShellLayout.tsx`, `MenuSidebarTree`, `AvatarMenu`, selector local |
| `applyEmpresaAppearance` | Tema empresa única MONO |

**SP:** `MenuQueryRepository`, preferencias usuario (locale; hueco `openInNewTab` / LLM → parche Partes documentado).

**Done A2:** navegación MVP PedidosWeb; idioma/tema; testids canónicos documentados en TR.

## Fuera de alcance

- Reescribir `docs/05-open-spec/001-Generaliddes/*` cerrados en F (solo **updates**).
- Migrar dominio `pq_pedidosweb_*` a Eloquent SDK.
- GEN-24–30 inventados en host.
- Apagar Forge legacy (SPEC-101-26 rollout).
- Big-bang único PR con todas las oleadas.

## Huecos Framework (señalar, no inventar)

Documentados en [plan-adopcion-sdk-framework.md](../../06-operacion/plan-adopcion-sdk-framework.md) § Huecos: adapters SP en core, `UserPreferencesRepository`, grid-layouts SP, envelope collision, chat `actions`, esquemas DDL distintos.

## Criterios de aceptación (épica)

- [ ] **CA-27-01** Oleada A: SPEC-update publicados; TR A cerradas en F; smoke login + shell + tenant `DEMO`/`DESARROLLO`.
- [ ] **CA-27-02** Oleada B: admin + una consulta web con `ProcessDataGrid` SDK.
- [ ] **CA-27-03** Oleada C: solo GEN acordados por slice; sin motores paralelos.
- [ ] **CA-27-04** Oleada D: `build:mobile` + policy sin exclusiones violadas.
- [ ] **CA-27-05** Mapa vigencia README Generalidades actualizado (Parte G por oleada).
- [ ] **CA-27-06** Sin DROP masivo PedidosWeb en bases ERP compartidas durante adopción.

## HU / TR

| Slice | HU | Jira | TR |
|-------|-----|------|-----|
| A0 | [HU-101-061](../../03-historias-usuario/101-PedidosWeb/HU-101-061-adopcion-sdk-slice-a0-plataforma.md) | PIAPEDWEB-61 | [TR A0](../../04-tareas/101-PedidosWeb/TR-SPEC-101-27-slice-a0-plataforma.md) |
| A1 | [HU-101-062](../../03-historias-usuario/101-PedidosWeb/HU-101-062-adopcion-sdk-slice-a1-auth.md) | PIAPEDWEB-62 | [TR A1](../../04-tareas/101-PedidosWeb/TR-SPEC-101-27-slice-a1-auth.md) |
| A2 | [HU-101-063](../../03-historias-usuario/101-PedidosWeb/HU-101-063-adopcion-sdk-slice-a2-shell.md) | PIAPEDWEB-63 | [TR A2](../../04-tareas/101-PedidosWeb/TR-SPEC-101-27-slice-a2-shell.md) |

## Trazabilidad Framework

| GEN | SPEC Framework |
|-----|----------------|
| 01–04, 07–08, 11 | SPEC-001-01 … 004 (Framework) |
| 19–20, 34–35 | SPEC-001-19, 020, 034, 035 |
| 06, 09–14, 16–18, 21–22 | SPEC-001-xx correspondientes |

Cableado host: regla `44-host-framework-gen-cableado-componentes`.

## Revisiones SDD

| Parte | Estado |
|-------|--------|
| A0 Jira | Hecho — PIAPEDWEB-60 |
| A SPEC | **Este documento** (2026-11-27) |
| A1 | **Hecho** — Apto con observaciones (2026-11-27); ver abajo |
| B HU | **Hecho** — 061/062/063 (2026-11-27) |
| B1 | **Hecho** — HU enriquecidas (2026-11-27) |
| C TR | **Hecho** — A0/A1/A2 Especificado (2026-11-27) |
| C1 | **Hecho** — TR A0/A1/A2 aptas con observaciones (2026-11-27) |
| D1 A0 | **Hecho** — [D1-PLAN-101-27-slice-a0-plataforma](../../04-tareas/101-PedidosWeb/D1-PLAN-101-27-slice-a0-plataforma.md) |

### A1 — Revisión de ambigüedad (2026-11-27)

| Ítem | Resolución |
|------|------------|
| Tabla remap envelope `3001`/`2001` → rango host | **TR slice A0** (SoT detalle: plan § Huecos / envelope + `integracion-framework-sdk.md`) |
| Alcance «puente gradual» envelope en A0 | TR A0 lista rutas/fecha de corte; no big-bang en un solo PR fuera de oleada A |
| `apiRequest` vs `ApiClientError` | TR A1 define criterio de paridad por flujo auth |
| SPEC-updates oleada A al cerrar CA-27-01 | `SPEC-001-05`, `SPEC-101-01`, `SPEC-101-26` + updates auth/shell tocados en TR A1/A2 |
| Orden oleada C (GEN sueltos) | Definir en HU/TR por slice al abrir oleada C (no bloquea B) |

## Historial de unificación — oleada C (Parte I 04/12/2026)

Incorpora y elimina updates CC **#31–#35** (SPEC-101-28 … SPEC-101-32). Detalle: [I-SPEC-101-28-35](../../04-tareas/101-PedidosWeb/I-SPEC-101-28-35-cierre-formal.md).

| CC | GEN | HU | TR |
|----|-----|-----|-----|
| #31 | 11 grillas carga | HU-101-066 | TR-SPEC-101-28 |
| #32 | 03 Smart Capture | HU-101-067 | TR-SPEC-101-29 |
| #33 | 10 parámetros RO | HU-101-068 | TR-SPEC-101-30 |
| #34 | 15 diseñador | HU-101-069 | TR-SPEC-101-31 |
| #35 | 13 tareas | HU-101-070 | TR-SPEC-101-32 |

CC **#28**, **#30**, **#38**: [I-CC-PQ-28-30-38](../../04-tareas/101-PedidosWeb/I-CC-PQ-28-30-38-cierre-formal.md). CC **#29**: **Finalizado** [I-CC-PQ-29](../../04-tareas/101-PedidosWeb/I-CC-PQ-29-cierre-formal.md) 06/12/2026.

### CC #29 — auditoría acceso SP/gateway

Slices **A–F** cerrados en `v1.4.0` / `develop` (SP hasta migración **280000**); guard `pedidosweb:audit-business-access`; smoke manual PQ 06/12/2026. HU [101-064](../../03-historias-usuario/101-PedidosWeb/HU-101-064-adopcion-audit-sp-gateway-cc29.md) · TR [cc29](../../04-tareas/101-PedidosWeb/TR-SPEC-101-27-cc29-acceso-sp-agente.md). **Obs.:** paridad **gateway agente** para `pq_sp_pedidosweb_*` pendiente de contrato Framework/Agente (no bloquea cierre SQL local).