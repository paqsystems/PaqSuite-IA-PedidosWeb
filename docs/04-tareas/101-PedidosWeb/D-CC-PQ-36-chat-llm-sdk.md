# D — CC PQ #36 — Chat y LLM GEN-16/21

## Cambios (referencia)

- `ChatAssistantHostPage.tsx` — wrapper `ChatAssistantPage` SDK + modal `LlmPreferencesModalHost`.
- `PreferencesPage.tsx` — `LlmPreferencesPanel` (página).
- `protectedRoutes.tsx` — `/chat-assistant`, `/preferences`.
- Backend: rutas `/llm-credentials`, `ChatAssistantTurnsController`, migración `pq_llm_credentials`, SP `pq_sp_llm_*`.
- `PedidosWebGenCapabilitiesServiceProvider` — `LlmCredentialService`, `ChatAssistantTurnService`, `EmptyChatCorpusProvider`.

## Tests añadidos/ajustados (2026-12-02)

- `backend/tests/Feature/Api/ChatAssistant/ApiV1ChatAssistantGenTest.php`
- `frontend/src/features/chatAssistant/ChatAssistantHostPage.test.tsx`
- `frontend/tests/e2e/chat-assistant.spec.ts` + `helpers/chatAssistantMocks.ts`

## Deploy

Ver [adopcion-gen-16-21-chat-llm-cc36.md](../../../06-operacion/adopcion-gen-16-21-chat-llm-cc36.md): `migrate` + SP; sin DROP legacy.

| Evidencia | Ruta |
|-----------|------|
| E | [E-CC-PQ-36-tests.md](./E-CC-PQ-36-tests.md) |
| F1 | [F1-CC-PQ-36-verificacion-agente.md](./F1-CC-PQ-36-verificacion-agente.md) |