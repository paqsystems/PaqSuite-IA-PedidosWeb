# Verificación del agente — CC #36 Chat / LLM GEN-16/21

| Paso | Fecha | Nota |
|------|-------|------|
| Pasada 1 | 2026-12-02 | Cableado optimista |
| Pasada 2 | 2026-12-02 | Revisión estricta |
| Remedio tests | 2026-12-02 | Feature BYOK + Vitest host + E2E SDK |

**Skill:** `agent-verification-guide`.

## Resultado

**Aprobado con observaciones** — automatización GEN-16/21 cerrada en host; **smoke CA-36-04 OK** 04/12/2026 ([planilla](../../06-operacion/planilla-smoke-manual-cc30-38.md) §8).

Referencias: [Pasada 1](./F1-CC-PQ-36-verificacion-agente-PASADA1.md) · [Pasada 2](./F1-CC-PQ-36-verificacion-agente-PASADA2.md) · [Comparativa](./F1-CC-PQ-36-comparativa-pasadas.md).

---

## Evidencia cableado

| CA | Estado | Nota |
|----|--------|------|
| CA-36-01 | Cumple cableado | `ChatAssistantHostPage` + `POST /chat-assistant/turns`; carga usa legacy hasta CC #32 |
| CA-36-02 | Cumple cableado | `LlmPreferencesPanel` en `/preferences` + modal; `genLlmChat.*`; catálogo SDK |
| CA-36-03 | Cumple cableado | `pq_llm_credentials`, 7 SP, `LlmCredentialsController`, cifrado core |
| CA-36-04 | **OK** 04/12/2026 | Smoke manual ([adopcion](../../../06-operacion/adopcion-gen-16-21-chat-llm-cc36.md)) |

### Residuales

- **Doble BYOK:** `pq_llm_credentials` (SDK) vs `pq_pedidosweb_asistente_ia_*` (legacy carga).
- **OpenAPI:** paths `/llm-credentials` no documentados en host (Partes sí).
- **Código huérfano:** `ChatAssistantSettingsSection`, chat legacy sin ruta (limpieza opcional).
- **E2E popup:** `window.open` desde avatar → smoke manual (DX + Playwright).

---

## Tests — [E-CC-PQ-36-tests.md](./E-CC-PQ-36-tests.md)

| Suite | Resultado |
|-------|-----------|
| `ApiV1ChatAssistantGenTest` | 4 passed |
| `ChatAssistantHostPage.test.tsx` | 1 passed |
| `chat-assistant.spec.ts` | 2 passed |
| Legacy ChatAssistant unit | 10 passed (carga/corpus) |

---

## Pendientes

- [x] Smoke **CA-36-04** (04/12/2026)
- [ ] OpenAPI `llm-credentials` (opcional TR)
- [ ] Unificación credenciales (CC #32)

## Recomendación

Smoke **CA-36-04** cerrado. Parte **I** / Finalizado según política del equipo.