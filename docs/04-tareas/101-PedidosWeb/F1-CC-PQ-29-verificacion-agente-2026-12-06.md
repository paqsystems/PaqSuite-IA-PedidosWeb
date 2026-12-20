# Verificación agente — CC #29 (post-slices A–F)

**Fecha:** 06/12/2026  
**Rama:** `v1.4.0` / PR #91  
**Jira:** [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

## Resultado preliminar

**Aprobado con observaciones** para cierre funcional CC #29 en modo **SQL local**, sujeto a smoke Forge + decisión PQ sobre **gateway agente**.

## Evidencia ejecutada

| Ítem | Resultado |
|------|-----------|
| `BusinessAccessAuditScannerTest` | **24/24 OK** (familias migradas slices A–F) |
| `PedidosWebSp*` (unit) | **20 OK**, **8 skipped** (SP no desplegados en BD de test / sqlite), **2 fail** `PedidosWebSpVisibleClientsRepositoryTest` — perfil comercial / seed `pq_pedidosweb_vendedores` en BD local |
| E2E bundle CC #29 | **13/13 OK** (06/12/2026) |
| `npm run build` (FE) | **OK** tras fix CI (commit aparte) |

## Observaciones (no bloqueantes si PQ acepta)

1. **Gateway agente** — gap documentado en [D slice E](D-CC-PQ-29-slice-E-integracion.md); sin paridad runtime en instalaciones `agent_id`+`client_id`.
2. **Smokes integración ERP** — export/lotes maestros/transacciones: pendientes manuales o CI con BD + SP desplegados.
3. **PHPUnit visibilidad** — requiere alinear seed comercial (`VENACOT01` / `pq_pedidosweb_login`) en BD de test o fixture dedicado.
4. F1 original (01/12) con conteo 258 hallazgos — **superado** por migración slices; no usar ese veredicto sin esta nota.

## Pendiente humano (cierre PQ #29)

- [x] Smoke manual PQ — checklist §5 · entorno local 06/12/2026
- [x] Merge PR #91 → `develop` (06/12/2026)
- [x] Parte **F** + [F-CC-PQ-29-verificacion.md](F-CC-PQ-29-verificacion.md)
- [x] Parte **I** — [I-CC-PQ-29-cierre-formal.md](I-CC-PQ-29-cierre-formal.md)

## Recomendación

Gateway agente permanece deuda Framework/ops en SPEC-101-27 § CC #29 (observación aceptada en cierre PQ).