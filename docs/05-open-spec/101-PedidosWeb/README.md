# SPEC 101 — PedidosWeb (MVP)

**SPEC madre:** [PedidosWeb_SPEC_MVP.md](PedidosWeb_SPEC_MVP.md)  
**Producto:** `docs/02-producto/PedidosWeb/`  
**HU (parte B):** `docs/03-historias-usuario/101-PedidosWeb/` (a generar)  
**TR (parte C):** [docs/04-tareas/101-PedidosWeb/](../../04-tareas/101-PedidosWeb/README.md) — **15 TR** (2026-06-01)

## Revisión A1

| Campo | Valor |
|-------|--------|
| **Fecha cierre decisiones** | 2026-06-01 |
| **Veredicto** | **Apto** — decisiones humanas cerradas (§14 del SPEC madre) |
| **Parte B** | **Lista para iniciar** (enriquecimiento HU) |

## Índice de slices (`SPEC-101-xx`)

| ID | Archivo | Prioridad épica |
|----|---------|-----------------|
| 01 | [SPEC-101-01-backend-base.md](SPEC-101-01-backend-base.md) | Etapa posterior (`EMPRESAS_CONEXION`) |
| 02 | [SPEC-101-02-modelos.md](SPEC-101-02-modelos.md) | Must |
| 03 | [SPEC-101-03-repositories.md](SPEC-101-03-repositories.md) | Must |
| 04 | [SPEC-101-04-services-pedidos.md](SPEC-101-04-services-pedidos.md) | Must |
| 05 | [SPEC-101-05-controllers-rest.md](SPEC-101-05-controllers-rest.md) | Must |
| 06 | [SPEC-101-06-seguridad-visibilidad.md](SPEC-101-06-seguridad-visibilidad.md) | Must (verificar herencia GEN-02) |
| 07 | [SPEC-101-07-consultas-api.md](SPEC-101-07-consultas-api.md) | Must |
| 08 | [SPEC-101-08-logs-integracion.md](SPEC-101-08-logs-integracion.md) | **Should** |
| 09 | [SPEC-101-09-frontend-base.md](SPEC-101-09-frontend-base.md) | Must (verificar herencia GEN-01) |
| 10 | [SPEC-101-10-pantalla-carga.md](SPEC-101-10-pantalla-carga.md) | Must |
| 11 | [SPEC-101-11-consultas-ui.md](SPEC-101-11-consultas-ui.md) | Must |
| 12 | [SPEC-101-12-tratativas-cierre.md](SPEC-101-12-tratativas-cierre.md) | **Should** (tratativas); cierre 98 vía §5.3 madre |
| 13 | [SPEC-101-13-mails.md](SPEC-101-13-mails.md) | Must |
| 14 | [SPEC-101-14-dashboard.md](SPEC-101-14-dashboard.md) | Must |
| 15 | [SPEC-101-15-tests-hardening.md](SPEC-101-15-tests-hardening.md) | Must |
| 16 | [SPEC-101-16-importacion-pedido-individual-excel.md](SPEC-101-16-importacion-pedido-individual-excel.md) | **Should** — A1+B1+C+C1 cerrados; listo D1 |
| 17 | [SPEC-101-17-mobile-capacitor-pedidosweb.md](SPEC-101-17-mobile-capacitor-pedidosweb.md) | **Must** — **A1 + B1 + C1 v1 cerrados** (2026-06-30); **autorizada Parte D** `v1.2.0-mobile` |
| 18 | [SPEC-101-18-asistente-carga-ia-shell.md](SPEC-101-18-asistente-carga-ia-shell.md) | **Should** — Asistente IA carga — **A1+B1+C1** 2026-07-13; listo D1 |
| 19 | [SPEC-101-19-asistente-carga-ia-mutaciones.md](SPEC-101-19-asistente-carga-ia-mutaciones.md) | **Should** — Asistente IA carga mutaciones — **A1+B1+C1** 2026-07-13; listo D1 |
| 20 | [SPEC-101-20-asistente-carga-ia-consultas.md](SPEC-101-20-asistente-carga-ia-consultas.md) | **Should** — Asistente IA carga consultas — **A1+B1+C1** 2026-07-13; listo D1 |
| 21 | [SPEC-101-21-importacion-masiva-pedidos.md](SPEC-101-21-importacion-masiva-pedidos.md) | **Should** — Importación masiva — **A1 + B1 + C + C1**; autoriza D1 |
| 22 | [SPEC-101-22-importacion-maestros-erp.md](SPEC-101-22-importacion-maestros-erp.md) | **Must** — APIs ERP → maestros — **C1 apto** (2026-10-21); autoriza D1 |
| 23 | [SPEC-101-23-importacion-transacciones-erp.md](SPEC-101-23-importacion-transacciones-erp.md) | **Must** — APIs ERP → transacciones — **C1 apto con observaciones**; autoriza D1 |
| 24 | [SPEC-101-24-importacion-medidas-erp.md](SPEC-101-24-importacion-medidas-erp.md) | **Must** — recurso `medidas` + consulta asíncrona; pendiente A1 |
| 25 | [SPEC-101-25-exportacion-comprobantes-erp.md](SPEC-101-25-exportacion-comprobantes-erp.md) | **Must** — **D1 listo** · Parte **D** |
| 26 | [SPEC-101-26-deploy-unico-pedidosweb2026.md](SPEC-101-26-deploy-unico-pedidosweb2026.md) | **Must** — CC #24 deploy único · **Implementado** host (2026-11-27) |
| 27 | [SPEC-101-27-adopcion-sdk-framework.md](SPEC-101-27-adopcion-sdk-framework.md) | **Must** — Adopción SDK oleadas A→D · **Borrador** (Parte A 2026-11-27) |

## Épica Adopción SDK (101-27)

| Campo | Valor |
|-------|--------|
| **Jira** | [PIAPEDWEB-60](https://paqsystems.atlassian.net/browse/PIAPEDWEB-60) |
| **Producto** | [Adopcion-SDK-Framework.md](../../02-producto/PedidosWeb/Adopcion-SDK-Framework.md) |
| **Plan** | [plan-adopcion-sdk-framework.md](../../06-operacion/plan-adopcion-sdk-framework.md) |
| **A** | **Hecha** — SPEC-101-27 (2026-11-27) |
| **A1** | **Hecha** — Apto con observaciones (2026-11-27) |
| **B** | **Hecha** — HU-101-061…063 (PIAPEDWEB-61…63) |
| **C** | **Hecha** — TR A0/A1/A2 (Especificado) |
| **C1** | **Hecha** — TR oleada A aptas D1 |

## Épica Exportación comprobantes ERP (101-25)

| Campo | Valor |
|-------|--------|
| **Producto** | [APIs-Exportacion-comprobantes-erp.md](../../02-producto/PedidosWeb/APIs-Exportacion-comprobantes-erp.md) |
| **A / A1** | **Cerradas** — SPEC-101-25 + [F-101-25 A1](../../04-tareas/101-PedidosWeb/F-101-25-cierre-a1-exportacion-comprobantes-erp.md) (2026-11-26) |
| **B** | [HU-101-057](../../03-historias-usuario/101-PedidosWeb/HU-101-057-integracion-export-comprobantes-plataforma.md) · [PIAPEDWEB-56](https://paqsystems.atlassian.net/browse/PIAPEDWEB-56) · [HU-101-058](../../03-historias-usuario/101-PedidosWeb/HU-101-058-integracion-export-comprobantes-datos.md) · [PIAPEDWEB-57](https://paqsystems.atlassian.net/browse/PIAPEDWEB-57) |
| **Jira** | [PIAPEDWEB-54](https://paqsystems.atlassian.net/browse/PIAPEDWEB-54) (épica) |
| **Hermano** | [SPEC-101-22](SPEC-101-22-importacion-maestros-erp.md) · [SPEC-101-23](SPEC-101-23-importacion-transacciones-erp.md) (mismo auth integración) |
| **B1** | [F-101-25-cierre-b1](../../04-tareas/101-PedidosWeb/F-101-25-cierre-b1-exportacion-comprobantes-erp.md) (2026-11-26) |
| **C** | [F-101-25-cierre-c](../../04-tareas/101-PedidosWeb/F-101-25-cierre-c-exportacion-comprobantes-erp.md) — TR [25a](../../04-tareas/101-PedidosWeb/TR-SPEC-101-25-integracion-export-plataforma.md) / [25b](../../04-tareas/101-PedidosWeb/TR-SPEC-101-25-integracion-export-datos.md) |
| **C1** | [F-101-25-cierre-c1](../../04-tareas/101-PedidosWeb/F-101-25-cierre-c1-exportacion-comprobantes-erp.md) |
| **D1** | [D1-PLAN-101-25](../../04-tareas/101-PedidosWeb/D1-PLAN-101-25-exportacion-comprobantes-erp.md) |
| **Estado** | **Implementando** (Parte D) |

## Épica Importación maestros ERP (101-22)

| Campo | Valor |
|-------|--------|
| **Producto** | [APIs-Importacion-datos-maestros.md](../../02-producto/PedidosWeb/APIs-Importacion-datos-maestros.md) |
| **Jira** | [PIAPEDWEB-34](https://paqsystems.atlassian.net/browse/PIAPEDWEB-34) |
| **A** | **Hecha** — SPEC-101-22 (2026-10-20) |
| **A1** | **Apto con observaciones** — [F-101-22-cierre-a1](../../04-tareas/101-PedidosWeb/F-101-22-cierre-a1-importacion-maestros-erp.md) |
| **B1** | **Cerrado** — HU-101-046…048 — [F-101-22-cierre-b1](../../04-tareas/101-PedidosWeb/F-101-22-cierre-b1-importacion-maestros-erp.md) |
| **Hermano** | [SPEC-101-23](SPEC-101-23-importacion-transacciones-erp.md) (producto [APIs-Importacion-transacciones.md](../../02-producto/PedidosWeb/APIs-Importacion-transacciones.md)) |
| **C** | **Generada** — TR 22a/22b/22c — [F-101-22-cierre-c](../../04-tareas/101-PedidosWeb/F-101-22-cierre-c-importacion-maestros-erp.md) |
| **C1** | **Apto con observaciones** — [F-101-22-cierre-c1](../../04-tareas/101-PedidosWeb/F-101-22-cierre-c1-importacion-maestros-erp.md) |
| **D1 (22a)** | [D1-PLAN-101-22-integracion-maestros-plataforma](../../04-tareas/101-PedidosWeb/D1-PLAN-101-22-integracion-maestros-plataforma.md) — listo Parte D |
| **Estado** | **Implementando 22b** — 22a/22b en código; pendiente 22c |

## Épica Importación transacciones ERP (101-23)

| Campo | Valor |
|-------|--------|
| **Producto** | [APIs-Importacion-transacciones.md](../../02-producto/PedidosWeb/APIs-Importacion-transacciones.md) |
| **Jira** | [PIAPEDWEB-35](https://paqsystems.atlassian.net/browse/PIAPEDWEB-35) |
| **A** | **Hecha** — SPEC-101-23 (2026-10-21) |
| **A1** | **Apto con observaciones** — [F-101-23-cierre-a1](../../04-tareas/101-PedidosWeb/F-101-23-cierre-a1-importacion-transacciones-erp.md) |
| **Hermano** | [SPEC-101-22](SPEC-101-22-importacion-maestros-erp.md) — reutiliza contrato §4 / auth |
| **Estado** | **Autoriza Parte B**; **sin implementación** |

## Épica Importación masiva (101-21)

| Campo | Valor |
|-------|--------|
| **Producto** | [importacion-masiva-pedidos.md](../../02-producto/PedidosWeb/importacion-masiva-pedidos.md) |
| **A** | **Hecha** — SPEC-101-21 (2026-07-19) |
| **A1** | **Apto con observaciones** — [F-101-21-cierre-a1](../../04-tareas/101-PedidosWeb/F-101-21-cierre-a1-importacion-masiva.md) |
| **B / B1** | **Cerrado** — HU-101-043…045 — [F-101-21-cierre-b1](../../04-tareas/101-PedidosWeb/F-101-21-cierre-b1-importacion-masiva.md) |
| **C** | **Generada** — TR 21a/21b/21c — [F-101-21-cierre-c](../../04-tareas/101-PedidosWeb/F-101-21-cierre-c-importacion-masiva.md) |
| **C1** | **Apto** — [F-101-21-cierre-c1](../../04-tareas/101-PedidosWeb/F-101-21-cierre-c1-importacion-masiva.md) |
| **Estado** | **Autoriza D1** (21a → 21b → 21c) |

## Épica Asistente IA en carga (101-18 … 101-20)

| Campo | Valor |
|-------|--------|
| **Producto** | [asistente-ia-carga-pedidos-presupuestos.md](../../02-producto/PedidosWeb/asistente-ia-carga-pedidos-presupuestos.md) |
| **A1** | **Apto con observaciones** — [F-101-18-20-cierre-a1](../../04-tareas/101-PedidosWeb/F-101-18-20-cierre-a1-asistente-carga-ia.md) (2026-07-13) |
| **B1** | **Cerrado** — HU-101-037…042 — [F-101-18-20-cierre-b1](../../04-tareas/101-PedidosWeb/F-101-18-20-cierre-b1-asistente-carga-ia.md) (2026-07-13) |
| **C1** | **Apto** — [F-101-18-20-cierre-c1](../../04-tareas/101-PedidosWeb/F-101-18-20-cierre-c1-asistente-carga-ia.md) (2026-07-13) |
| **Estado** | **Autoriza Parte D** tras confirmación — plan [D1-PLAN-101-18-20](../../04-tareas/101-PedidosWeb/D1-PLAN-101-18-20-asistente-carga-ia.md) |
| **TRs** | [TR-18](../../04-tareas/101-PedidosWeb/TR-SPEC-101-18-asistente-carga-ia-shell.md) · [TR-19](../../04-tareas/101-PedidosWeb/TR-SPEC-101-19-asistente-carga-ia-mutaciones.md) · [TR-20](../../04-tareas/101-PedidosWeb/TR-SPEC-101-20-asistente-carga-ia-consultas.md) |
| **Orden sugerido** | TR-18 → TR-19 → TR-20 |

## Épica mobile (`v1.2.0-mobile`)

| Campo | Valor |
|-------|--------|
| **A1** | **Apto con observaciones** (2026-06-30) |
| **B1** | **Cerrado** — [F-101-17-cierre-b1](../../04-tareas/101-PedidosWeb/F-101-17-cierre-b1.md) |
| **C1 v1** | **Apto** — [F-101-17-cierre-c1](../../04-tareas/101-PedidosWeb/F-101-17-cierre-c1.md) |
| **TR v1** | TR-101-17-mobile-v1-scaffold, login-tenant, stock-kardex |
| **HU v2/v3** | HU-101-034 … HU-101-036 (TR pendiente) |

| Fase | Tag | Contenido |
|------|-----|-----------|
| v1 | `v1.2.0-mobile` | Capacitor Android+iOS, login tenant, consulta **stock** kardex |
| v2 | `v1.2.1-mobile` | Todos listados y consultas kardex |
| v3 | `v1.2.2-mobile` | Carga pedidos mobile |

Transversal: [SPEC-001-11](../001-Generaliddes/SPEC-001-11-mobile-capacitor.md) · Patrón login: [`04-patron-login-tenant-mobile-mono.md`](../../_base/01-mobile/04-patron-login-tenant-mobile-mono.md)

## Dependencias transversales pendientes

| Tema | Documento | Nota |
|------|-----------|------|
| Parámetros generales | SPEC/contexto **001-04** (dedicado, en preparación) | Bloquea consumo formal de `MinutosWeb`, `DiasVentasDetalladas`, etc. |
| Tenancy `EMPRESAS_CONEXION` | [SPEC-101-01](SPEC-101-01-backend-base.md) | **Etapa posterior**; MVP actual usa stub `paq.tenant` |
| Export PDF consultas | [SPEC-001-06-emision](../001-Generaliddes/SPEC-001-06-emision.md) | Fuera MVP portal; consultas = Excel (GEN-03) |

## Orden sugerido Fase 1

Ver §10 de [PedidosWeb_SPEC_MVP.md](PedidosWeb_SPEC_MVP.md). Omitir **101-01** hasta etapa tenancy; iniciar por **02 → 03 → 06 (verificación) → 04 → 05 → …**
