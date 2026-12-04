# E — CC PQ #36 — Tests chat / LLM GEN-16/21

**Fecha:** 2026-12-02 (post F1 pasada 2).

## Vitest

```powershell
cd frontend
npm test -- --run src/features/chatAssistant/ChatAssistantHostPage.test.tsx
```

**Resultado:** 1 passed (`pedidoswebChatAssistantHost` + mock SDK). Re-ejecución 04/12/2026 OK junto con `pedidosWebEnsureActiveLlmCredential.test.ts` (2/2).

## PHPUnit GEN-16/21

```powershell
cd backend
php artisan test tests/Feature/Api/ChatAssistant/ApiV1ChatAssistantGenTest.php
```

**Resultado:** 4 passed (auth turns, 4301 sin credencial, CRUD BYOK sin secreto en JSON, turno con cliente fake).

Suite legacy `ChatAssistantConfigurationTest` (tabla `pq_pedidosweb_asistente_ia_*`) se mantiene para carga/CC #32.

## Playwright

```powershell
cd frontend
npm run test:e2e -- tests/e2e/chat-assistant.spec.ts
```

| Caso | Resultado |
|------|-----------|
| Navegación directa `/chat-assistant` (SDK `chatAssistant.page` / `emptyState`) | OK |
| Menú avatar muestra opción Chat Asistente IA | OK |
| `window.open` pestaña nueva desde avatar | **Smoke manual** (DevExtreme DropDownButton + Playwright: ítem detached / sin evento popup fiable) |

Helpers: `tests/e2e/helpers/chatAssistantMocks.ts`, `avatarMenu.ts` (`clickAvatarMenuChatAssistant` vía teclado para usos futuros).

## Cierre 04/12/2026 (Parte I CC #36)

| Ítem | Estado |
|------|--------|
| OpenAPI `/llm-credentials*` + `/chat-assistant/turns` | `OpenApiPathsLlmChat.php` + assert en `OpenApiDocumentationTest` |
| Vitest ensure activa | `pedidosWebEnsureActiveLlmCredential.test.ts` |
| Limpieza UI legacy preferencias | `frontend/src/features/preferences/legacy/` |

## Pendiente (no bloquea CC)

- E2E `LlmPreferencesPanel` en `/preferences` (opcional).
- Bump SDK cuando exporte `ensureActiveLlmCredentialPreference` (sustituir shim host).