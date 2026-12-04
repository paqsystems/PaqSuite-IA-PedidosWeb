# Cierre I — CC PQ #36 y #37

**Fecha:** 04/12/2026  
**Rama:** `v1.4.0`

---

## CC #37 — GEN-06 / GEN-08 (seguridad admin)

| Campo | Valor |
|-------|--------|
| **SoT documental** | [adopcion-gen-06-seguridad-cc37.md](../../06-operacion/adopcion-gen-06-seguridad-cc37.md) · `SPEC-001-02` / `SPEC-001-06` · regla 44 GEN-06 |
| **Jira** | PIAPEDWEB-75 (sin transición columna SDD por acuerdo) |
| **Evidencia** | [E-CC-PQ-37-tests.md](E-CC-PQ-37-tests.md) (re-ejecución Parte E) · [F1-CC-PQ-37](F1-CC-PQ-37-verificacion-agente.md) · [planilla smoke §1](../../06-operacion/planilla-smoke-manual-cc30-38.md) |

### Cambios de cierre (04/12/2026)

- Catálogo menú MVP: `pw_adminempresas` / `pw_adminusuarios` en `paqsuite_mvp.menuItems` + i18n `menu.admin*` (5 locales).
- `AuthorizedMenuBuilder`: oculta empresas/usuarios con `ADMIN_SECURITY_UI_ENABLED=false`.
- Wrappers roles/atributos: `i18nNamespace="translation"`.
- Modales ABM host → `frontend/src/features/admin/security/legacy/`.
- Parte **E**: `AdminSecurityFeatureTest` + Vitest admin re-ejecutados.

### Veredicto

**CC #37 → Finalizado** (Parte I 04/12/2026).

---

## CC #36 — GEN-16 / GEN-21 (chat / BYOK)

| Campo | Valor |
|-------|--------|
| **SoT documental** | [adopcion-gen-16-21-chat-llm-cc36.md](../../06-operacion/adopcion-gen-16-21-chat-llm-cc36.md) · [D-CC-PQ-36](D-CC-PQ-36-chat-llm-sdk.md) · [F-CC-PQ-36](F-CC-PQ-36-verificacion.md) |
| **Jira** | PIAPEDWEB-74 |
| **Evidencia** | [E-CC-PQ-36-tests.md](E-CC-PQ-36-tests.md) · smoke §8 planilla |

### Cambios de cierre (04/12/2026)

- Shim host `pedidosWebEnsureActiveLlmCredential` (paridad `ensureActiveLlmCredentialPreference` Framework; bump SDK cuando exporte el helper).
- OpenAPI: `OpenApiPathsLlmChat` (`/llm-credentials*`, `/chat-assistant/turns`).
- UI preferencias legacy (`ChatAssistantSettingsSection`, …) → `frontend/src/features/preferences/legacy/`.
- Vitest: `pedidosWebEnsureActiveLlmCredential.test.ts` + suites chat/admin existentes.

**Residual (no bloquea CC):** corpus chat manual futuro; bump `@paqsuite/react-core` para usar export SDK del ensure; rutas legacy `chat-assistant/me/*` para carga/CC #32.

### Veredicto

**CC #36 → Finalizado** (Parte I 04/12/2026).