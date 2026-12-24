# D1 — Plan CC PQ #45 (mobile búsqueda remota artículos)

| Campo | Valor |
|-------|--------|
| **TR** | [TR-SPEC-101-17-cc45](../101-PedidosWeb/TR-SPEC-101-17-cc45-mobile-carga-articulos-busqueda-remota.md) |
| **Estado** | **Aprobado para D** (C1 23/12/2026) |

## Orden sugerido

1. T1–T2 hook (`parametrosReady`, policies, quitar mount incondicional).
2. T3 estado remoto + `handleAgregarArticulo`.
3. T4 página — rama `PedidosCargaArticuloSelectRemoto`.
4. T5 testids opcionales en componente remoto.
5. T6 Vitest.
6. T7–T8 build mobile + smoke.

## Riesgos D

- Race si usuario entra a paso Artículos antes de `parametrosReady` — bloquear advance o default false hasta ready.
- Regresión Quento: verificar flag false end-to-end en emulador.

## Fuera de D

- Backend, seed, SQL tenant (ops).
- Web `PedidosCargaPage`.