# Adopción GEN-16 / GEN-21 — Chat y credenciales LLM (CC PQ #36)

## Deploy SQL (obligatorio en SQL Server)

1. `php artisan migrate --force` (tabla `pq_llm_credentials` + `users.active_llm_credential_id`).
2. Ejecutar en BD operativa los 7 scripts de `backend/database/sp/pq_sp_llm_*.sql`.

## Migración desde `pq_pedidosweb_asistente_ia_credenciales`

Opcional: copiar filas a `pq_llm_credentials` con script puntual (no DROP de tablas legacy).  
Los endpoints legacy `/chat-assistant/me/configurations*` y `/chat-assistant/messages` se mantienen para **carga pedidos** hasta unificar credenciales (CC #32).

## Smoke mínimo

- `/preferences` → panel SDK `LlmPreferencesPanel` (alta/edición credencial).
- `/chat-assistant` → `ChatAssistantPage` SDK + turno `POST /api/v1/chat-assistant/turns`.
- Avatar → chat (ruta existente).

Tras guardar credenciales, el host llama `pedidosWebEnsureActiveLlmCredential` (semántica `ensureActiveLlmCredentialPreference` del SDK). **CC ST #9:** chat y carga resuelven BYOK vía `pq_llm_credentials` antes del legacy `pq_asistente_ia_*`. Pin SDK **≥ 2.4.30-beta.23** para modal Cerrar y fixes de formulario/revalidación (o `PAQ_REPO_LAB=true` en dev). UI legacy pre-GEN-16: `frontend/src/features/preferences/legacy/`. OpenAPI: `backend/app/OpenApi/OpenApiPathsLlmChat.php`.

## `.env`

- `PAQSUITE_CHAT_LLM_TIMEOUT_SECONDS` (default 60).