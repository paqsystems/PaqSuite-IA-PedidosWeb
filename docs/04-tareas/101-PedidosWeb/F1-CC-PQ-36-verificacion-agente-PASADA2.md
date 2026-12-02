# CC #36 — Verificación agente (PASADA 2 — revisión crítica)

**Fecha:** 2026-12-02  
**Método:** Releer contratos SDK, doble vía de credenciales, tests existentes vs Partes, OpenAPI, código muerto, E2E con evidencia de fallo.

## Resultado (pasada 2)

**Aprobado con observaciones (estricto)** — el cableado SDK **principal** es correcto, pero el CC **no** está listo para marcar automatización cerrada ni “todo verde” sin: (1) smoke CA-36-04, (2) tests Feature `llm-credentials` / E2E alineados al SDK, (3) plan explícito de unificación credenciales carga vs BYOK global.

**No “No aprobado”** en implementación core: FE host + BE GEN-16/turns están montados; los gaps son **trazabilidad, pruebas y deuda legacy**.

---

## Hallazgos críticos (pasada 2)

### 1) Dos almacenes de credenciales (esperado parcialmente, riesgo operativo)

| Vía | API | Persistencia | Consumidor |
|-----|-----|--------------|------------|
| **GEN-16 (SDK)** | `/api/v1/llm-credentials*` | `pq_llm_credentials` + SP `pq_sp_llm_*` | `ChatAssistantPage`, `LlmPreferencesPanel`, `POST /chat-assistant/turns` vía `LlmCredentialResolver` |
| **Legacy host** | `/api/v1/chat-assistant/me/configurations*` | `pq_pedidosweb_asistente_ia_credenciales` (Eloquent en `ChatAssistantConfigurationService`) | Carga pedidos (`messages`, `ChatAssistantCredentialResolver`) |

El CC #36 documenta la convivencia hasta CC #32, pero **smoke CA-36-04 debe usar panel SDK** (`pq_llm_credentials`). Configurar solo en legacy **no** alimenta el chat global SDK.

### 2) E2E chat — **remediado 2026-12-02 (parcial)**

- Spec alineado a SDK: `pedidoswebChatAssistantHost`, `chatAssistant.page`, `chatAssistant.emptyState`.
- Popup `window.open` desde avatar: **no automatizado** (DX + Playwright); cubierto en smoke CA-36-04.
- Ver [E-CC-PQ-36-tests.md](./E-CC-PQ-36-tests.md).

### 3) Vitest del wrapper — **remediado**

`ChatAssistantHostPage.test.tsx` patrón `createRoot` — **1 passed**.

### 4) Feature BYOK — **remediado**

`tests/Feature/Api/ChatAssistant/ApiV1ChatAssistantGenTest.php` — **4 passed** (turns + CRUD).

### 5) OpenAPI

`backend/storage/api-docs/api-docs.json` en PedidosWeb **no** incluye paths `/api/v1/llm-credentials` (Partes sí, vía `OpenApiPathsLlmChat.php`). Brecha doc/regla 7 para adopción GEN-16.

### 6) Código muerto / fork residual

| Artefacto | Estado |
|-----------|--------|
| `ChatAssistantSettingsSection.tsx` | **Huérfano** (no importado tras `PreferencesPage` SDK) |
| `features/chatAssistant/pages/ChatAssistantPage.tsx` | Legacy; **no** en router |
| Carpetas API legacy configuraciones | Siguen activas en `api.php` (by design) |

No viola CC si el alcance excluye borrado legacy; **sí** genera drift y confusión en verificación.

### 7) i18n SDK

`register*I18nResources` para LLM **no** aparece en el pin; host merge `genLlmChat.*` (como estrategia documentada en CC #36). Aceptable si catálogo está completo — **no** verificado clave por clave en pasada 2.

---

## Criterios CC (pasada 2 — reevaluación)

| CA | Pasada 2 |
|----|----------|
| CA-36-01 | **Cumple cableado** chat global SDK + `turns`; **observación** doble credencial y E2E legacy |
| CA-36-02 | **Cumple** montaje SDK; **observación** tests + código huérfano |
| CA-36-03 | **Cumple** artefactos SQL/PHP; **observación** sin tests Feature ni OpenAPI en host |
| CA-36-04 | **Pendiente** (único gate de cierre humano) |

---

## Tests — evidencia actualizada (post remedio)

| Suite | Resultado |
|-------|-----------|
| `ApiV1ChatAssistantGenTest` | **4 passed** |
| Vitest `ChatAssistantHostPage.test.tsx` | **1 passed** |
| Playwright `chat-assistant.spec.ts` | **2 passed** (directo + menú; popup manual) |
| PHPUnit ChatAssistant legacy unit | **10 passed** (carga/corpus; fuera GEN-16 nuevo) |

---

## Pendientes (priorizados)

1. Smoke **CA-36-04** en servidor con migrate + 7 SP.
2. E2E: `pedidoswebChatAssistantHost`, `chatAssistant.page`, mocks `llm-credentials` + estabilizar avatar/popup.
3. Feature tests BYOK + turn (copiar patrón Partes).
4. OpenAPI paths `llm-credentials`.
5. Opcional: retirar o aislar UI legacy / `ChatAssistantSettingsSection` en TR de limpieza.
6. Volcar D/E/F + F1 unificado (como CC #35) post-revisión usuario.

## Recomendación (pasada 2)

Mantener CC en **Verificando**: implementación **usable** para quien configure BYOK vía SDK, pero **automatización y documentación API no están al nivel Partes**. No marcar CA automatizados como cerrados en Jira hasta E2E + Feature mínimos.