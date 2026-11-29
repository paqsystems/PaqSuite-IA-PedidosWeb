# Adopción SDK Framework — PedidosWeb

Jira: [PIAPEDWEB-60](https://paqsystems.atlassian.net/browse/PIAPEDWEB-60)

| Campo | Valor |
|-------|--------|
| **Estado producto** | SPEC — [SPEC-101-27](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) (Parte A 2026-11-27) |
| **Plan operativo** | [plan-adopcion-sdk-framework.md](../../06-operacion/plan-adopcion-sdk-framework.md) |
| **Integración host** | [integracion-framework-sdk.md](../../01-arquitectura/integracion-framework-sdk.md) |
| **Pins actuales** | `paqsuite/laravel-core` 1.3.18-beta.39 · `@paqsuite/react-core` 2.4.30-beta.21 · Cloudsmith GEN-35 |

## Objetivo

Migrar el host PedidosWeb del motor GEN **copiado en el repo** al consumo del **SDK Framework** (`@paqsuite/react-core` + `paqsuite/laravel-core`), por **oleadas A→D**, sin reescribir SPEC/HU/TR históricos cerrados (updates + épica nueva).

## Alcance resumido

| Oleada | GEN | Entrega |
|--------|-----|---------|
| **A** | 04, 01, 02, 07, 08, 19, 20 | Plataforma: login, shell, menú, tenancy, envelope |
| **B** | 06, 11 | Admin seguridad + grillas SDK |
| **C** | 09, 10, 12, 14, 16, 17, 21, 03, 13, 18 | Capacidades listas + épicas nuevas |
| **D** | 22 | Re-cable Capacitor al SDK |

**Dominio PedidosWeb** (pedidos, consultas, visibilidad comercial, asistente `actions`) permanece en el host.

## Avance anticipado (sin cerrar SDD)

Implementación piloto Oleada **A1** (login / forgot / reset con layouts SDK) ya iniciada en rama de trabajo; la épica SDD formaliza contrato, HU/TR y criterios de cierre.

## Próximo paso Open-Spec

**Parte C1 / D1** → revisión TR o plan de implementación slice A0 ([TR](../../04-tareas/101-PedidosWeb/TR-SPEC-101-27-slice-a0-plataforma.md)).