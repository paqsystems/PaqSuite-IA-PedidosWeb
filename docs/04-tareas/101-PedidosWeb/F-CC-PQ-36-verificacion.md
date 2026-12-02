# F — CC PQ #36 — Chat y LLM (GEN-16/21)

| Campo | Valor |
|-------|-------|
| **Estado** | **Pendiente de revisión humana** |
| **F1 agente** | [F1-CC-PQ-36-verificacion-agente.md](./F1-CC-PQ-36-verificacion-agente.md) — Aprobado con observaciones |
| **Bloqueo cierre** | Smoke **CA-36-04** |

## Automatizado — hecho

- Cableado FE/BE (rama `v1.4.0` base + esta revisión).
- [E-CC-PQ-36-tests.md](./E-CC-PQ-36-tests.md): Feature BYOK, Vitest host, E2E SDK.
- Runbook: [adopcion-gen-16-21-chat-llm-cc36.md](../../../06-operacion/adopcion-gen-16-21-chat-llm-cc36.md).

## Smoke manual — checklist (CA-36-04)

1. `migrate` + 7× `pq_sp_llm_*.sql` en BD operativa.
2. `/preferences` → alta credencial con **panel SDK** (`LlmPreferencesPanel`).
3. `/chat-assistant` → empty state → configurar → turno con mensaje.
4. Menú avatar → **Chat Asistente IA** → pestaña nueva con misma UI.
5. (Opcional) Probar que credencial SDK **no** alimenta carga pedidos legacy (hasta CC #32).

## Tras smoke OK

- Actualizar [CC #36](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-36).
- Parte **I** / batch #30–#37 según política del equipo.