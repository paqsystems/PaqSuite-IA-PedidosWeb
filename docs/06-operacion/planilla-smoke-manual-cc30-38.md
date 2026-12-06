# Planilla — smoke manual CC #30–#38 (PedidosWeb)

| Campo | Valor |
|-------|--------|
| **Rama / deploy** | `v1.4.0` (o preview acordado) |
| **SoT control** | [00-ControlCalidad-PQ.md](../00-ControlCalidad/00-ControlCalidad-PQ.md) |
| **Registro resultado** | Marcar CA en PQ + comentario en Jira Epic del CC |
| **Cierre batch smoke** | **04/12/2026** — ítems #30–#38 **OK** (local, tenant `demo`) |
| **Reconfirmación PQ** | **06/12/2026** — validación manual global (#29 + #30–#38); sin bloqueantes |

## Pre-requisitos (una vez por entorno)

| # | Paso | OK | Obs |
|---|------|----|-----|
| P1 | Login tenant acordado (`?cliente=` si aplica Preview) | [x] | demo |
| P2 | Usuario **Supervisor** (o rol con acceso total / permisos del proceso) | [x] | |
| P3 | `excelImportEnabled` visible en config pública (CC #38) | [x] | |
| P4 | **CC #38:** `php artisan migrate` — tablas `pq_excel_batches*` | [x] | |
| P5 | **CC #36:** migrate + SP `pq_sp_llm_*` si aún no están en BD ([adopcion-gen-16-21](adopcion-gen-16-21-chat-llm-cc36.md)) | [x] | |
| P6 | **CC #37:** `installation:update` / SP admin si el admin devuelve 500 | [x] | |

**Leyenda columna resultado:** `OK` · `FAIL` · `N/A` · **Fecha** · **Tester**

---

## 1 — CC #37 — Seguridad GEN-06 / GEN-08 (`PIAPEDWEB-75`)

**CA bloqueante:** **CA-37-06** — **OK 04/12/2026**

| ID | Prueba | OK | Fecha | Tester | Notas |
|----|--------|----|-------|--------|-------|
| 37-01 | Avatar: sin opción **Apariencias**; idioma/sesión OK | [x] | 04/12/2026 | PQ | |
| 37-02 | `/admin/roles` — grilla SDK, i18n ES/EN al cambiar idioma | [x] | 04/12/2026 | PQ | |
| 37-03 | `/admin/permisos` — `tenancyMode` single, sin alta empresa extra | [x] | 04/12/2026 | PQ | |
| 37-04 | `/admin/usuarios` — listado SDK (si ruta habilitada en catálogo) | [x] | 04/12/2026 | PQ | |
| 37-05 | `/admin/empresas` — edición MONO, **sin** alta/baja; preview tema sin cerrar modal | [x] | 04/12/2026 | PQ | |
| 37-06 | Menú Seguridad: ítems visibles según MVP; mobile **no** muestra `/admin/*` | [x] | 04/12/2026 | PQ | |
| 37-07 | Usuario sin permiso: 403 / envelope coherente en admin | [x] | 04/12/2026 | PQ | |

Ref: [F1-CC-PQ-37](../04-tareas/101-PedidosWeb/F1-CC-PQ-37-verificacion-agente.md) · [adopcion-gen-06-cc37](adopcion-gen-06-seguridad-cc37.md)

---

## 2 — CC #33 — Parámetros GEN-10 (`PIAPEDWEB-76`)

**CA bloqueante:** **CA-33-04** — **OK 04/12/2026**

| ID | Prueba | OK | Fecha | Tester | Notas |
|----|--------|----|-------|--------|-------|
| 33-01 | `/general/parametros` — grilla SDK, refresh servidor | [x] | 04/12/2026 | PQ | |
| 33-02 | Cambiar idioma FR/EN: captions `parametros.pedidosWeb.*` | [x] | 04/12/2026 | PQ | |
| 33-03 | Editar parámetro por tipo (modal/panel según producto) | [x] | 04/12/2026 | PQ | |
| 33-04 | Usuario sin `repo` en proceso: 403 | [x] | 04/12/2026 | PQ | |
| 33-05 | Native: consulta parámetros (kardex) sin regresión | [x] | 04/12/2026 | PQ | |

Ref: [F-CC-PQ-33](../04-tareas/101-PedidosWeb/F-CC-PQ-33-verificacion.md)

---

## 3 — CC #34 — Diseñador emisiones GEN-15 (`PIAPEDWEB-71`)

**CA bloqueante:** **CA-34-04** — **OK 04/12/2026**

| ID | Prueba | OK | Fecha | Tester | Notas |
|----|--------|----|-------|--------|-------|
| 34-01 | `/general/diseniador-reportes` — carga diseñador SDK | [x] | 04/12/2026 | PQ | |
| 34-02 | Proceso piloto + reporte **`<Original>`** (no nombre de proceso) | [x] | 04/12/2026 | PQ | |
| 34-03 | Abrir DXXRD, guardar, volver: **no** pierde proceso/reporte | [x] | 04/12/2026 | PQ | |
| 34-04 | Sin admin Notification Service en UI si producto lo excluye | [x] | 04/12/2026 | PQ | |
| 34-05 | Mobile: ruta no en menú MVP | [x] | 04/12/2026 | PQ | |

Ref: [F-CC-PQ-34](../04-tareas/101-PedidosWeb/F-CC-PQ-34-verificacion.md)

---

## 4 — CC #35 — Tareas programadas GEN-13 (`PIAPEDWEB-72`)

**CA bloqueante:** **CA-35-04** (+ opcional CA-35-03 backup real) — **OK 04/12/2026**

| ID | Prueba | OK | Fecha | Tester | Notas |
|----|--------|----|-------|--------|-------|
| 35-01 | Menú → Tareas → aterriza en **Definiciones** | [x] | 04/12/2026 | PQ | |
| 35-02 | Solapas: Procesos → Definiciones → Ejecuciones → Historial (**clic**, no solo URL) | [x] | 04/12/2026 | PQ | |
| 35-03 | Nueva definición BACKUP; guardar; visible en grilla | [x] | 04/12/2026 | PQ | |
| 35-04 | Ejecutar manual; fila en **Historial** con estado coherente | [x] | 04/12/2026 | PQ | |
| 35-05 | *(Opcional)* Backup real / cron según runbook GEN-13 | [x] | 04/12/2026 | PQ | lab local |

Ref: [F-CC-PQ-35](../04-tareas/101-PedidosWeb/F-CC-PQ-35-verificacion.md)

---

## 5 — CC #30 — Informes (grilla / pivot / layout / Excel) (`PIAPEDWEB-69`)

**Smoke batch OK 04/12/2026**

| ID | Prueba | OK | Fecha | Tester | Notas |
|----|--------|----|-------|--------|-------|
| 30-CH | **Cheques** — ProcessDataGrid, refresh, pivot si catálogo, layout, export | [x] | 04/12/2026 | PQ | |
| 30-DP | **Detalle pedidos** — idem + drill-down si aplica | [x] | 04/12/2026 | PQ | |
| 30-DE | **Deuda clientes** — idem | [x] | 04/12/2026 | PQ | |
| 30-ST | **Stock** — idem | [x] | 04/12/2026 | PQ | |
| 30-HV | **Historial ventas** — idem + drill-down | [x] | 04/12/2026 | PQ | |
| 30-i18n | Cambio idioma en grilla / pivot / export | [x] | 04/12/2026 | PQ | |
| 30-mob | Native: kardex; **sin** DataGrid desktop ni pivot ni excel-import | [x] | 04/12/2026 | PQ | |

Ref: [F-CC-PQ-30](../04-tareas/101-PedidosWeb/F-CC-PQ-30-verificacion.md)

---

## 6 — CC #31 — Grillas carga (`PIAPEDWEB-70`)

*(Excel import → CC #38, no bloquear #31 por Excel.)*

**Smoke batch OK 04/12/2026**

| ID | Prueba | OK | Fecha | Tester | Notas |
|----|--------|----|-------|--------|-------|
| 31-01 | Importación masiva: `ProcessDataGrid` | [x] | 04/12/2026 | PQ | |
| 31-02 | Carga renglones: `ProcessDataGrid` | [x] | 04/12/2026 | PQ | |
| 31-03 | Acciones consultar / eliminar; popup edición renglón | [x] | 04/12/2026 | PQ | |
| 31-04 | Switch pedido / presupuesto | [x] | 04/12/2026 | PQ | |
| 31-05 | Loading, errores, borradores, `data-testid` | [x] | 04/12/2026 | PQ | |
| 31-06 | Native sin DataGrid desktop | [x] | 04/12/2026 | PQ | |

Ref: [F-CC-PQ-31](../04-tareas/101-PedidosWeb/F-CC-PQ-31-verificacion.md)

---

## 7 — CC #32 — Smart Capture GEN-03 (`PIAPEDWEB-73`)

**Smoke batch OK 04/12/2026**

| ID | Prueba | OK | Fecha | Tester | Notas |
|----|--------|----|-------|--------|-------|
| 32-01 | Carga pedidos: panel SDK `SmartCapturePanel` montado | [x] | 04/12/2026 | PQ | |
| 32-02 | Credencial / preferencias BYOK coherente con proceso | [x] | 04/12/2026 | PQ | |
| 32-03 | Dictado, adjunto, envío, respuesta en contexto correcto | [x] | 04/12/2026 | PQ | |
| 32-04 | Permisos y mensajes i18n | [x] | 04/12/2026 | PQ | |
| 32-05 | Native: exclusiones si aplica al menú MVP | [x] | 04/12/2026 | PQ | |

Ref: [F-CC-PQ-32](../04-tareas/101-PedidosWeb/F-CC-PQ-32-verificacion.md)

---

## 8 — CC #36 — Chat / LLM GEN-16 / GEN-21 (`PIAPEDWEB-74`)

**CA bloqueante:** **CA-36-04** — **OK 04/12/2026**

| ID | Prueba | OK | Fecha | Tester | Notas |
|----|--------|----|-------|--------|-------|
| 36-01 | `/preferences` — `LlmPreferencesPanel` alta/edición credencial | [x] | 04/12/2026 | PQ | activa auto + sync chat |
| 36-02 | `/chat-assistant` — chat SDK + turno API | [x] | 04/12/2026 | PQ | |
| 36-03 | Avatar → acceso chat (in-app) | [x] | 04/12/2026 | PQ | |
| 36-04 | Carga pedidos: asistente legacy **convive**; smoke BYOK usa panel SDK | [x] | 04/12/2026 | PQ | |

Ref: [adopcion-gen-16-21](adopcion-gen-16-21-chat-llm-cc36.md) · [F-CC-PQ-36](../04-tareas/101-PedidosWeb/F-CC-PQ-36-verificacion.md)

---

## 9 — CC #38 — Excel GEN-14 carga individual (`PIAPEDWEB-77`)

**Smoke batch OK 04/12/2026**

| ID | Prueba | OK | Fecha | Tester | Notas |
|----|--------|----|-------|--------|-------|
| 38-01 | Carga pedidos: toolbar `excelImport.*` (no host toolbar) | [x] | 04/12/2026 | PQ | |
| 38-02 | Descargar plantilla — abre XLSX host (headers/comentarios) | [x] | 04/12/2026 | PQ | |
| 38-03 | Importar → elegir hoja → **Validar** (batch `/batches`) | [x] | 04/12/2026 | PQ | |
| 38-04 | **Procesar** con filas válidas; errores por fila si cabecera/cliente incoherente | [x] | 04/12/2026 | PQ | |
| 38-05 | Hidratación cabecera + renglones en pantalla carga | [x] | 04/12/2026 | PQ | |
| 38-06 | Usuario sin permiso **alta** en carga: toolbar deshabilitado / 4603 | [x] | 04/12/2026 | PQ | |
| 38-07 | Native: **sin** toolbar Excel | [x] | 04/12/2026 | PQ | |
| 38-08 | Importación **masiva** sigue host (oleada 2 — marcar N/A si no se prueba) | [x] | 04/12/2026 | PQ | N/A oleada 2 |

Ref: [SPEC-101-29](../05-open-spec/updates/101-PedidosWeb/SPEC-101-29-cc38-excel-import-sdk-update.md)

---

## Cierre del batch

| CC | Smoke completado | PQ actualizado | Jira comentado |
|----|------------------|----------------|----------------|
| 29 | [x] 06/12/2026 | [x] | [ ] PIAPEDWEB-68 (mover a Finalizado manual si MCP no disponible) |
| 37 | [x] 04/12/2026 | [x] | [x] PIAPEDWEB-75 |
| 33 | [x] 04/12/2026 | [x] | [x] PIAPEDWEB-76 |
| 34 | [x] 04/12/2026 | [x] | [x] PIAPEDWEB-71 |
| 35 | [x] 04/12/2026 | [x] | [x] PIAPEDWEB-72 |
| 30 | [x] 04/12/2026 | [x] | [x] PIAPEDWEB-69 |
| 31 | [x] 04/12/2026 | [x] | [x] PIAPEDWEB-70 |
| 32 | [x] 04/12/2026 | [x] | [x] PIAPEDWEB-73 |
| 36 | [x] 04/12/2026 | [x] | [x] PIAPEDWEB-74 |
| 38 | [x] 04/12/2026 | [x] | [x] PIAPEDWEB-77 |

**Incidencias transversales** (documentar aquí):

```text
Fecha: 04/12/2026
Entorno URL: http://localhost:3010 (tenant demo)
Bloqueante encontrado: ninguno — cierre smoke batch a pedido PQ
```

```text
Fecha: 06/12/2026
Entorno URL: http://localhost:3010 (tenant demo)
Alcance: CC #29 (checklist deploy §5) + reconfirmación #30–#38
Bloqueante: ninguno — Parte I PQ #29 y reconfirmación #30–#38 (ver I-CC-PQ-29-cierre-formal.md)
```