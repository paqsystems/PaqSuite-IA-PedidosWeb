# CC #36 — Comparativa verificación pasada 1 vs pasada 2

**Fecha:** 2026-12-02

| Dimensión | Pasada 1 | Pasada 2 |
|-----------|----------|----------|
| **Veredicto global** | Aprobado con observaciones | Aprobado con observaciones **(estricto)** |
| **Confianza en cierre F** | Alta (asume E2E flaky) | Media-baja (E2E + tests BYOK rotos/ausentes) |
| **FE SDK chat/BYOK** | OK — alineado Partes | OK — mismo hallazgo + código legacy/huérfano |
| **BE GEN-16/21** | OK — rutas + SP + service provider | OK + **doble store** legacy vs `pq_llm_credentials` |
| **CA-36-01..03** | Marcados cumplidos | Cumple **cableado**; observaciones en pruebas y credenciales |
| **CA-36-04** | Pendiente | Pendiente (sin cambio) |
| **E2E chat** | “No verde; no profundizado” | **Fallo reproducido**; testids **legacy** vs SDK |
| **Vitest host** | No corrido | **Roto** (`@testing-library/react`) |
| **PHPUnit GEN-16** | No buscado | **No hay** Feature; solo legacy 10 OK |
| **OpenAPI llm-credentials** | No revisado | **Ausente** en PedidosWeb |
| **Docs D/E/F** | Ausentes | Siguen ausentes (salvo CC + adopción + estas F1) |

## Delta accionable (solo lo que cambia la decisión)

1. **Smoke** debe probar credencial en **panel SDK** (`/preferences` o modal chat), no solo legacy.
2. **No** declarar “tests automatizados OK” hasta arreglar E2E + agregar Feature `llm-credentials`.
3. **Unificación credenciales** (CC #32) sigue siendo riesgo de regresión para carga pedidos.

## Documentos

- [Pasada 1](./F1-CC-PQ-36-verificacion-agente-PASADA1.md)
- [Pasada 2](./F1-CC-PQ-36-verificacion-agente-PASADA2.md)
- Consolidado recomendado para F1 final: derivar de pasada 2 tras decisión usuario (smoke / fixes tests).