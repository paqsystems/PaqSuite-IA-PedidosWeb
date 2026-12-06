# F — CC PQ #36 — Chat y LLM (GEN-16/21)

| Campo | Valor |
|-------|-------|
| **Estado** | **Smoke manual OK** 04/12/2026 |
| **F1 agente** | [F1-CC-PQ-36-verificacion-agente.md](./F1-CC-PQ-36-verificacion-agente.md) — Aprobado con observaciones |
| **Evidencia** | **CA-36-04** · [planilla](../../06-operacion/planilla-smoke-manual-cc30-38.md) §8 |

## Automatizado — hecho

- Cableado FE/BE (rama `v1.4.0` base + revisión).
- [E-CC-PQ-36-tests.md](./E-CC-PQ-36-tests.md): Feature BYOK, Vitest host, E2E SDK.
- Runbook: [adopcion-gen-16-21-chat-llm-cc36.md](../../../06-operacion/adopcion-gen-16-21-chat-llm-cc36.md).

## Smoke manual — checklist (CA-36-04)

1. [x] `migrate` + SP `pq_sp_llm_*` en BD operativa.
2. [x] `/preferences` → alta credencial con **panel SDK**.
3. [x] `/chat-assistant` → configurar → turno con mensaje.
4. [x] Menú avatar → **Chat Asistente IA**.
5. [x] Convivencia con asistente legacy en carga (hasta CC #32).

## Próximo paso

- Parte **I** / batch según política del equipo.