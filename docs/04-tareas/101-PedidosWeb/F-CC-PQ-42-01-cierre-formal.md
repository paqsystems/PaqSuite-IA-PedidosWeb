# Cierre F — CC PQ #42-01 (oleada O1) — login mobile último tenant

## Alcance

Verificación **F1 + F** sobre CC42-01 (Capacitor: precarga `loginTenant` con último tenant exitoso; sin historial → `demo`).

| Artefacto | Ruta |
|-----------|------|
| SPEC-update | [SPEC-101-17-update-cc-pq-42-01](../../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-42-01-2026-12-21-mobile-login-last-tenant.md) |
| HU | [HU-101-074](../../03-historias-usuario/101-PedidosWeb/HU-101-074-mobile-login-last-tenant-cc42.md) |
| TR | [TR-SPEC-101-17-cc42-mobile-login-last-tenant](TR-SPEC-101-17-cc42-mobile-login-last-tenant.md) |
| F1 | [F1-VERIFICACION-CC-PQ-42-01](F1-VERIFICACION-CC-PQ-42-01-mobile-login-last-tenant.md) |
| D1 | [D1-PLAN-CC-PQ-42-01](../updates/101-PedidosWeb/D1-PLAN-CC-PQ-42-01.md) |

**Fecha F/F1:** 21/12/2026  
**OK oleada O1:** Pablo Quarracino (PQ) — chat sesión agente («hacé O1» + cierre formal F/F1)  
**Jira:** [PIAPEDWEB-96](https://paqsystems.atlassian.net/browse/PIAPEDWEB-96) · [PIAPEDWEB-97](https://paqsystems.atlassian.net/browse/PIAPEDWEB-97) · [PIAPEDWEB-98](https://paqsystems.atlassian.net/browse/PIAPEDWEB-98)

---

## F1 — Verificación agente (código + tests)

**Resultado F1:** **Aprobado con observaciones**

| Eje | Estado | Notas |
|-----|--------|-------|
| Alcance | OK | Solo native tenant login/persistencia; sin backend |
| Código | OK | `MOBILE_LOGIN_DEFAULT_TENANT`, `commitTenantAfterSuccessfulLogin`, `setEphemeralTenantForApi`, `getLastTenantForLogin` en `mobileRuntime.ts`; `LoginPage` + `MobileConfigPopup` alineados TR §3 |
| Datos | N/A | Preferences GEN-22; dos claves documentadas |
| Backend | N/A | Sin cambio contrato |
| Frontend mobile | OK | `data-testid="loginTenant"`; commit post-`persistAuthSession` |
| Tests | Obs. | `mobileRuntime.test.ts` (4 casos) + E2E `cc42-01-mobile-login-last-tenant.spec.ts` en repo; **agente sin `node_modules`** — no re-ejecutó Vitest en sesión F |
| Documentación | OK | TR D/E cerradas; F1 actualizado |
| Trazabilidad | OK | CA-01…07 mapeados en F1 |

---

## F — QA manual PQ (oleada O1)

**Responsable:** PQ  
**Entorno:** Capacitor APK / emulador Android (smoke CC #42 oleada 1, diciembre 2026)

| ID | Caso | Resultado PQ |
|----|------|--------------|
| SM-01 | Instalación limpia → `demo` | OK |
| SM-02 | Último tenant tras login exitoso | OK |
| SM-03 | Fallo no pisa `lastTenant` | OK |
| SM-04 | Header `X-Paq-Cliente` post-login | OK |
| SM-05 | Health config sin actualizar `last` | OK |
| SM-07 | `firstLogin` persiste antes change-password | OK |
| SM-R | Regresión CC #41 (menú drawer, URL API) | OK |

**Resultado QA manual:** **Aprobado** (autorización cierre oleada O1 en chat).

---

## F — Verificación documental

**Resultado F:** **Aprobado con observaciones**

| Documento | Alineado |
|-----------|----------|
| SPEC-update CC42-01 | Sí — filas D/E/F en trazabilidad |
| HU-101-074 | Sí — estado F cerrado O1 |
| TR cc42-01 | Sí — § cierre D/E + F |
| CC #42 ítem 01 | Sí — oleada O1 cerrada; **O2** desbloqueada para D |
| Parte I / Finalizado CC42-01 | **Pendiente** — no mueve metadatos sin Parte I explícita |

### Observaciones no bloqueantes

| ID | Tema | Destino |
|----|------|---------|
| OBS-F-01 | Vitest/E2E no re-corridos por agente (sin deps locales) | PQ/CI antes de merge o N |
| OBS-F-02 | CC #42 global sigue **Pendiente** hasta ítems 02 y 03 | G/I futuro |
| OBS-F-03 | Topbar native (smoke O1) — deuda visual en `pedidosWebShellMenuFix.css` | Fuera alcance CC42-01 |

---

## Veredicto final

| Control | F1 | F (agente) | F (manual PQ) | Oleada O1 |
|---------|----|------------|---------------|-----------|
| CC42-01 | Aprobado con observaciones | Aprobado con observaciones | **Aprobado** | **Cerrada** 21/12/2026 |

**Estado SDD ítem:** **F formal cerrado** — Jira permanece en **Verificando** hasta Parte **I** (metadato Finalizado) si PQ lo solicita.

**Desbloqueo:** implementación **O2** (CC42-02 menú Preferences) autorizada según precondición D1.

---