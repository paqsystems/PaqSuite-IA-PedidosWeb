# D — CC ST #9 — Preferencias / LLM BYOK

| Campo | Valor |
|-------|--------|
| **Origen** | `docs/00-ControlCalidad/00-ControlCalidad-ST.md` §#9 |
| **GEN** | GEN-16 `LlmPreferencesPanel` · GEN-21 `ChatAssistantPage` · GEN-03 `SmartCapturePanel` |
| **Jira** | PIAPEDWEB-86 |
| **Estado** | Pendiente de Revisión |

## Alcance

- Modal preferencias: botón **Cerrar** + `showCloseButton` (SDK react-core ≥ 2.4.30-beta.23).
- BYOK operativo en chat y carga: puente backend GEN-16 antes de legacy `pq_asistente_ia_*`.
- FE carga: `useCargaAsistenteLlmCredential` → `useLlmCredentialSelection` + sync `llmCredentialsSync`.
- Formulario credencial: reset al abrir; activa preferencia tras alta (SDK).

## Capas

| Capa | Cambio |
|------|--------|
| Framework | `LlmPreferencesPanel`, `LlmCredentialFormPopup`, pin beta.23 |
| Backend | `ChatAssistantCredentialResolver`, `ChatAssistantConfigurationReadiness`, mapper proveedor |
| Frontend host | Hook carga, i18n `llmPreferences.actions.close`, limpieza `CargaAsistenteIaSdkPanel` |

## Tests

- `PedidosWebLlmProviderIdMapperTest`
- `LlmPreferencesPanel.accessKey.test` (Framework)
- Smoke ST: `/preferences`, avatar → preferencias LLM, chat turno, carga pedidos asistente