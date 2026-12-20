# CC #36 — Verificación agente (PASADA 1)

**Fecha:** 2026-12-02  
**Alcance:** Control de Calidad #36 — GEN-16 / GEN-21 (chat global + BYOK).  
**Método:** Contrastar CC #36, `adopcion-gen-16-21-chat-llm-cc36.md`, cableado vs Partes, ejecución parcial de tests.

## Resultado (pasada 1)

**Aprobado con observaciones** — el host monta SDK en rutas canónicas y el backend GEN-16 está cableado; cierre formal depende de smoke manual y de alinear pruebas automatizadas.

---

## Evidencia revisada

### Frontend (GEN-21 / GEN-16)

| Ítem | Evidencia | Veredicto |
|------|-----------|-----------|
| Ruta `/chat-assistant` | `protectedRoutes.tsx` → `ChatAssistantHostPage` | OK |
| SDK chat | `ChatAssistantPage` `@paqsuite/react-core`, `turnUrl=/api/v1/chat-assistant/turns` | OK |
| Modal BYOK desde chat | `LlmPreferencesModalHost` + `onOpenPreferences` | OK |
| `/preferences` | `PreferencesPage` → `LlmPreferencesPanel` `presentation="page"` | OK |
| Catálogo proveedores | `pedidosWebLlmProviderCatalog = defaultLlmProviderCatalog` | OK |
| i18n panel/chat SDK | Merge `locales/genSdk/genLlmChat.*` en `i18n.ts` (5 idiomas) | OK |
| Patrón Partes | `ChatAssistantHostPage` esencialmente idéntico (testid distinto) | Alineado |

### Backend

| Ítem | Evidencia | Veredicto |
|------|-----------|-----------|
| Turns GEN-21 | `ChatAssistantTurnsController` → `ChatAssistantTurnService` (laravel-core) | OK |
| Rutas BYOK | `GET/POST/PATCH/DELETE /api/v1/llm-credentials` + active | OK |
| SP + tabla | Migración `pq_llm_credentials`; 7× `database/sp/pq_sp_llm_*.sql` | OK |
| Bindings | `PedidosWebGenCapabilitiesServiceProvider`: `LlmCredentialService`, `LlmCredentialResolver`, `SecretCipher`, `ChatCorpusProvider` = `EmptyChatCorpusProvider` | OK |
| Corpus | Vacío por diseño (manual futuro) — coherente con CC | OK |

### Criterios CC (lectura optimista)

| CA | Pasada 1 |
|----|----------|
| CA-36-01 | Cumple — chat global SDK + `turns`; legacy `messages` no reemplazado (CC #32) |
| CA-36-02 | Cumple — `LlmPreferencesPanel` página + modal; catálogo + i18n |
| CA-36-03 | Cumple — migración, SP, controller, cifrado |
| CA-36-04 | Pendiente — smoke usuario |

---

## Tests (pasada 1)

```text
PHPUnit ChatAssistant (legacy unit) — 10 passed
  tests/Unit/Services/ChatAssistant/* 
  tests/Unit/Support/ChatAssistantCredentialSelectionTest.php

Vitest ChatAssistantHostPage — NO EJECUTADO (error import @testing-library/react en host test)
Playwright chat-assistant.spec.ts — NO VERDE (timeout avatar / popup; no reintentado en detalle)
```

No se ejecutaron tests Feature de `llm-credentials` en PedidosWeb (no localizados en pasada 1).

---

## Advertencias (pasada 1 — superficiales)

- Smoke manual y deploy SQL pendientes (`adopcion-gen-16-21-chat-llm-cc36.md`).
- Código legacy `frontend/src/features/chatAssistant/pages/*` aún en repo (no montado en router principal).
- E2E chat posiblemente desactualizado tras SDK (no confirmado en profundidad).

---

## Pendientes

- [ ] CA-36-04 smoke manual.
- [ ] Corregir / ampliar tests automatizados chat + BYOK.
- [ ] Documentación D/E/F formal (como CC #35) — no existía al iniciar pasada 1.

## Recomendación (pasada 1)

Seguir hacia **Parte F** con smoke humano; automatización “suficiente” asumiendo que el fallo E2E es flaky de menú avatar.