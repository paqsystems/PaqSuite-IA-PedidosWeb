# Controles operativos y notificaciones (PedidosWeb)

Jira: PIAPEDWEB-100

| Campo | Valor |
|-------|--------|
| **Jira** | [PIAPEDWEB-100](https://paqsystems.atlassian.net/browse/PIAPEDWEB-100) — A0 21/12/2026 |
| **Estado** | **Backlog** — recordatorio; **sin** SPEC ni implementación a corto plazo |
| **GEN (provisional)** | **GEN-38** — reglas de control + casos en el host; **no** catalogado aún en Framework |
| **Canales** | **GEN-30** (a quién y por qué medio se avisa); PedidosWeb define **qué** es sospechoso |
| **IA** | **No** es prerequisito para el MVP de estos controles (reglas auditable en app). Agente/resumen **opcional** en fase posterior |
| **No confundir con** | [SPEC-101-13](../../05-open-spec/101-PedidosWeb/SPEC-101-13-mails.md) (mails comerciales al grabar/modificar) |
| **Integración ERP** | [APIs-Exportacion-comprobantes-erp.md](./APIs-Exportacion-comprobantes-erp.md) · reconciliación estado |
| **OpenSpec** | *(pendiente Parte A, cuando se priorice)* |

---

## 1. Objetivo

Ofrecer en PedidosWeb una familia de **controles al guardar o en el ciclo de vida del comprobante**, con **avisos en pantalla** y, cuando la instalación lo habilite, **notificación dirigida** (correo u otros canales vía GEN-30).

Hoy parte de la detección se hace de forma informal (p. ej. revisión de mails tipo Gmail). La aplicación ya tiene el pedido original y puede saber si después se modificó o anuló: no hace falta un agente de chat ni costo de IA por pedido para **detectar y notificar antes del despacho**.

---

## 2. Principios de diseño

| Principio | Detalle |
|-----------|---------|
| **Regla en app** | Motor de reglas claro, auditable; la alerta **no cancela ni bloquea** pedidos salvo que un SPEC futuro lo exija explícitamente |
| **Un aviso por caso** | Un reintento del mismo envío no debe crear otro pedido ni otro aviso; si un comprobante se anula, **actualizar** el caso en lugar de seguir avisando |
| **Privacidad por tenant** | Cada empresa ve solo sus avisos; en mail **no** copiar detalle de artículos salvo decisión explícita por instalación |
| **Separación de roles** | PedidosWeb: detección, registro del caso, UI de resolución. GEN-30: entrega al destinatario configurado |
| **IA después** | Un agente podría resumir casos dudosos o informes semanales; **fuera** del alcance inicial |

---

## 3. Catálogo de controles (prioridad conceptual)

Orden sugerido de implementación (a validar en Parte A):

| # | Control | Resumen | Depende de |
|---|---------|---------|------------|
| **C1** | **Duplicado exacto** | Mismo comprador, pocos minutos, mismos renglones (artículo, cantidad, moneda, neto, condiciones) | Solo PedidosWeb |
| **C2** | **Casi duplicado** | Mismo cliente en ventana corta; casi todos los renglones iguales; cambia cantidad o se agrega ítem → «revisar si reemplaza al anterior» | Solo PedidosWeb |
| **C3** | **Importes / descuentos fuera de regla** | Neto cero sin bonificación, descuento sobre autorizado, total incoherente con renglones (por reglas de la instalación, impuestos y redondeos) | Parámetros / reglas tenant |
| **C4** | **Sin confirmación en Tango** | Pedido confirmado en web que no llegó o quedó rechazado en ERP tras plazo normal | Resultado integración o estado en app/ERP |

**Nota operativa (piloto observado):** no alertar solo porque varios pedidos son del mismo cliente en pocos minutos; hace falta comparar contenido (ej. tercer pedido con otra cantidad total e importe distinto).

**Prioridad de negocio (post C1):** priorizar **C4** — evita que el vendedor crea que el pedido ya está en el ERP cuando no lo está. **C2** y **C3** pueden evaluarse según calidad del detalle disponible por instalación.

---

## 4. Control C1 — Posibles pedidos duplicados (duplicado exacto)

### 4.1 Detección (al guardar)

1. Si entran **dos pedidos distintos**, misma **instalación**, mismo **comprador**, con **pocos minutos** de diferencia (regla piloto: **10 minutos** en Ankas del Sur), comparar:
   - artículos, cantidades, moneda, neto y condiciones.
2. Si coincide solo el encabezado → **coincidencia débil** (ver rollout Quento).
3. Idempotencia: reintento del mismo envío → **no** segundo pedido ni segundo aviso.

### 4.2 Registro y resolución en UI

1. **Un solo aviso por par** en PedidosWeb.
2. El responsable del cliente ve los dos `codPedido`, motivo y enlaces.
3. Acciones: marcar **«duplicado»** o **«son pedidos distintos»**.
4. Si uno se anula → actualizar el caso; no reenviar alertas redundantes.

### 4.3 Notificación externa

- Cuando el cliente lo habilite: correo al **responsable de despacho** configurado para esa instalación.
- **Sin** detalle de artículos en el mail.
- GEN-30 encarga destinatario y canal; el host envía el evento de negocio.

---

## 5. Controles C2–C4 (borrador)

### C2 — Casi duplicado

- Mismo cliente en ventana corta; mayoría de renglones iguales; cambio acotado (cantidad o ítem agregado).
- Mensaje: «revisar si reemplaza al anterior», indicando **qué cambió**.

### C3 — Importes o descuentos fuera de regla

- Comparar contra reglas de la instalación (no alertar por pedido grande aislado).
- En instalaciones donde el mail solo trae encabezado (p. ej. Quento): limitar controles a **encabezado**; no deducir artículos ni suponer neto cero = error sin datos.

### C4 — Llegada a Tango

- Si la integración informa resultado: avisar cuando supere plazo sin confirmación o quede rechazado.
- Si solo se conoce descarga: mostrar **«descargado, sin confirmación de ingreso»** (descargar ≠ registrar en ERP).
- Requiere datos de app o de Tango; el correo comercial solo **confirma** el aviso, no sustituye el estado de integración.

---

## 6. Rollout por instalación (piloto)

| Instalación | Fase | Comportamiento inicial |
|-------------|------|-------------------------|
| **Ankas del Sur** | 1 — interno | C1 con ventana **10 min**; sin mail a cliente hasta validar utilidad. Caso actual del par idéntico → **un solo aviso**. |
| **Lacapol** / **ExpoColor** | 2 | Habilitar notificación al cliente **por separado**, tras smoke de avisos en Ankas. |
| **Quento** | — | Solo coincidencia de **encabezado**: **sin** alertas automáticas de duplicado por esa regla. Comparar detalle dentro de la instalación **sin** enviarlo por correo = decisión aparte con el cliente. |

Modo inicial: **interno** (UI de casos en PedidosWeb); mail al cliente cuando lo habiliten.

---

## 7. Preguntas abiertas (Parte A)

- Evento exacto: ¿solo post-grabación o también transiciones de estado / resultado integración?
- Modelo de datos: tabla de casos, enlace a pares de `codPedido`, estados «abierto / resuelto / anulado».
- Destinatarios: responsable despacho vs. `MailDestinatariosAdicionales` vs. catálogo GEN-30.
- Mobile: bandeja in-app vs. solo web.
- Auditoría (GEN-17): historial de resolución «duplicado / distintos».
- Coincidencia débil vs. fuerte: reglas por tenant (Quento vs. resto).

---

## 8. Fuera de alcance (hoy)

- Código, APIs, SP, UI.
- Partes A / A1 / B del dispatcher OpenSpec.
- Agente IA para detección en tiempo real (costo por pedido).
- Sustituir SPEC-101-13.

---

## 9. Referencias

- [asistente-ia-carga-pedidos-presupuestos.md](./asistente-ia-carga-pedidos-presupuestos.md) — asistente carga (ortogonal al motor de reglas C1–C4).
- Parámetro `MailDestinatariosAdicionales` — [PedidosWeb_Definicion_Conceptual_Final_OpenSpec.md](./PedidosWeb_Definicion_Conceptual_Final_OpenSpec.md) (mails comerciales, distinto de alertas operativas).