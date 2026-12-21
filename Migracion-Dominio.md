# Migración de dominio — PedidosWeb

Los **cuatro dominios / flujos productivos** del relevamiento siguen siendo invariantes hasta validar cada corte: si una acción puede cambiar versión o comportamiento sin rollback claro, **no se aplica**.

**Relevamiento (Google Drive):** [PEDIDOS WEB - MIGRACION](https://docs.google.com/document/d/1omfn0-GXI9pU9GXVaLHwQjziaOKaKCHyUtA9Y_B0O7k/edit?tab=t.0)

**Patrón FE unificado (GEN-19):** el tenant viaja en **`?cliente={slug}`** en la raíz del host canónico (no depender solo del subdominio en Vercel). Redirect de entrada → **`https://{host-canónico}/?cliente={slug}`** (idealmente **307**; en login conservar query al ir a `/login`).

---

## Estado de referencia (2026-12-20)

### Forge — `PaqSuite-IA-PedidosWeb`

| Sitio | ID | Host | Rama Git |
|------|-----|------|----------|
| Prod | **3525379** | `pedidosweb-paqsystems.on-forge.com` | **`main`** |
| Preview | **3525380** | `pedidosweb-paqsystems-dev.on-forge.com` | **`develop`** |

Health: `GET …/api/v1/health`.

### Vercel

| Proyecto | Rol | Hosts custom relevantes |
|----------|-----|------------------------|
| **`pedidosweb-paqsystems.com`** | Candidato **único** (Parte R) | `*.vercel.app`; **pendiente** corte `pedidosweb.paqsystems.com` / traspaso desde nw25 |
| **`paq-suite-ia-pedidos-web-nw25`** | Legado operativo hoy | `pedidosweb.paqsystems.com`, `pedidosweb-dev.paqsystems.com` (`develop`), `demo.pedidosweb2026…` |

**Verificado:** preview **develop** + dominios dev (p. ej. login Quento en `pedidosweb-dev.paqsystems.com?cliente=quento`) OK con Forge preview y `TENANT_ALLOWED_CLIENTS` acorde.

**Renombrar el proyecto Vercel nw25:** posible en dashboard/API (solo etiqueta); **fuera de alcance** de esta migración por ahora.

---

## Estrategia acordada (3 fases + cierre)

Convive **backup** con **entrada nueva** durante un período de observación; el cierre legacy va **después de unos días** de smoke estable.

```mermaid
flowchart LR
  subgraph hoy["Hoy (operativo)"]
    E1["{cliente}.pedidosweb…\n(redirect actual)"]
    FE0["FE legacy / dev según entorno"]
    E1 --> FE0
  end
  subgraph fase1["Fase 1 — backup"]
    B1["{cliente}.pedidosweb2026.paqsystems.com"]
    B1 --> FE0
  end
  subgraph fase2["Fase 2 — entrada nueva"]
    N1["{cliente}.pedidosweb.paqsystems.com"]
    CAN["pedidosweb.paqsystems.com\n?cliente={cliente}"]
    N1 --> CAN
  end
  E1 -.->|"renombrar reglas DNS/ISPConfig"| B1
  N1 --> CAN
```

### Convención de nombres

| Patrón | Ejemplo | Uso |
|--------|---------|-----|
| **Backup (Fase 1)** | `quento.pedidosweb2026.paqsystems.com` | Misma ruta que el redirect **actual** que hoy funciona; hostname con sufijo **`pedidosweb2026`** (Parte R) para rollback operativo. |
| **Entrada nueva (Fase 2)** | `quento.pedidosweb.paqsystems.com` | **Nuevo** redirect → host canónico con query. |
| **Host canónico prod** | `https://pedidosweb.paqsystems.com/?cliente=quento` | Tras Fase 2 + asignación Vercel al proyecto unificado (`main`). |
| **Host canónico preview** | `https://pedidosweb-dev.paqsystems.com/?cliente=quento` | Misma idea en **develop** (proyecto unificado, rama `develop`). |

`{cliente}` en URL = **slug** (`quento`, `dev`, `demo`, …). El backend usa **`X-Paq-Cliente`** en mayúsculas según `EMPRESAS_CONEXION` (`QUENTO`, `DEV`, …). Ver `docs/06-operacion/pedidosweb-cc29-actualizacion-bd-multi-instalacion.md`.

**Implementación de redirects:** ISPConfig / Route 53 / reglas en Forge o reverse proxy — **no** sustituyen el traspaso de dominios en Vercel cuando el FE unificado deba servir el HTML.

---

## Fase 1 — Renombrar redirects actuales a `*.pedidosweb2026.*` (backups)

**Objetivo:** dejar los caminos que **hoy** usan usuarios y clientes, pero bajo un nombre que libera `{cliente}.pedidosweb.paqsystems.com` para la Fase 2.

Por cada cliente/entorno con redirect operativo documentado en el relevamiento:

1. Inventariar regla actual: origen, destino, 301/302, cookies, si apunta a nw25 u otro FE.
2. Crear hostname backup: **`{cliente}.pedidosweb2026.paqsystems.com`** (DNS + certificado). Preview/dev: **`{cliente}.pedidosweb2026-dev.paqsystems.com`** o `pedidosweb2026-dev.paqsystems.com` según relevamiento.
3. **Copiar** la misma lógica de redirect del hostname viejo al backup **`pedidosweb2026`** y **validar** (login, tenant, API).
4. Mantener el backup **sin cambios de destino** durante el período de observación (solo el nombre de entrada cambió).

**Rollback Fase 1:** volver a usar el hostname de entrada anterior o apuntar usuarios al `*.pedidosweb2026.*` ya probado.

---

## Fase 2 — Nuevos redirects `{cliente}.pedidosweb…` → canónico `?cliente=`

**Objetivo:** una sola SPA prod (y otra preview) con puente de tenant en query.

Por cada `{cliente}` activo:

1. Redirect (**307** recomendado):  
   `https://{cliente}.pedidosweb.paqsystems.com` → `https://pedidosweb.paqsystems.com/?cliente={cliente}`  
   (preview análogo: `…` → `https://pedidosweb-dev.paqsystems.com/?cliente={cliente}` si aplica entorno dev).
2. No redirigir a `/login` sin query (rompe GEN-19). Si el usuario termina en login, la app debe preservar `?cliente=` (ver regla `34-cliente-bridge-spa` en `.cursor/rules/base`).
3. **Vercel (punto técnico 6):** asignar dominios al proyecto **`pedidosweb-paqsystems.com`**:
   - `pedidosweb.paqsystems.com` → producción, rama **`main`** (requiere deploy **READY** de `main` en ese proyecto).
   - `pedidosweb-dev.paqsystems.com` → preview, rama **`develop`** (deploy **READY** ya validado en candidato).
   - Quitar dominio del proyecto **nw25** solo **después** de smoke en destino (API `409` si sigue en nw25).
4. Smoke por cliente: entrada nueva → login → `POST /api/v1/auth/login` con `X-Paq-Cliente` correcto; comparar con registro Fase 1 (`*.pedidosweb2026.*`).

**Nota `main`:** hasta que `main` incorpore el mismo stack que `develop` (p. ej. merge `develop` → `main`), el corte de **`pedidosweb.paqsystems.com`** en Vercel puede fallar o regredir versión. Coordinar merge/release **antes** del paso 6 prod o usar ventana acordada.

**Rollback Fase 2:** revertir DNS/ISPConfig al destino de Fase 1 (`{cliente}.pedidosweb2026…`) o reasignar dominios en Vercel a **nw25** (anotar `gitBranch` y proyecto).

---

## Fase 3 — Tras unos días estables (ex puntos 7 y 8)

Solo cuando prod + preview nuevos y redirects Fase 2 lleven **varios días** sin incidentes (definir ventana en el relevamiento, p. ej. 7–14 días):

### 7 — Desvincular legacy (sin borrar backups)

- Confirmar de nuevo los cuatro sitios / flujos protegidos del relevamiento.
- **Pausar** auto-deploy en **nw25** (y otros proyectos Vercel legacy si aplica); **no** eliminar proyectos ni deploys ni hostnames **`pedidosweb2026`**.
- Documentar quién puede reactivar nw25 en emergencia.

### 8 — Backends Forge por cliente

- Retirar dominios backend legacy (`backankas…`, `backquentopedidosweb…`, etc.) **solo** si ningún FE (incluidos backups `pedidosweb2026`) los sigue llamando.
- Si duda → mantener en paralelo.

### 9 — Verificación final

- Comparar comportamiento y versión con el registro del inicio del plan.
- Cerrar migración o revertir la fase en curso.

---

## Checklist operativo (vivo)

### Hecho

- [x] `develop` alineado con stack v1.4.0 (#94) y preview buildable.
- [x] Smoke dev (`pedidosweb-dev` + tenant, p. ej. Quento).
- [x] Proyecto Vercel fantasma `.deploy-worktree-develop` eliminado; carpeta en `.gitignore`.
- [x] Sin alias manual `vercel deploy` sobre dominios Git.

### Fase 1

- [x] Inventario redirects actuales por `{cliente}` (origen → destino).
- [x] DNS/cert `{cliente}.pedidosweb2026.paqsystems.com` por cliente (y dev si aplica).
- [x] Smoke backup igual al flujo previo.

### Fase 2

- [x] Redirects `{cliente}.pedidosweb…` → `pedidosweb.paqsystems.com?cliente=…` (y dev si corresponde).
- [x] Traspaso dominios Vercel nw25 → **`pedidosweb-paqsystems.com`** (prod + dev).
- [x] Smoke login/API por cliente en entrada **nueva**.

### Fase 3 (post observación)

- [ ] Pausar nw25 / legacy Vercel.
- [ ] Revisar retiro backends Forge por cliente (solo sin dependencias).

---

## Referencias

- Matriz deploy 2026: `docs/06-operacion/parte-r-pedidosweb2026-matriz-despliegue.md`
- Multi-instalación / tenants: `docs/06-operacion/pedidosweb-cc29-actualizacion-bd-multi-instalacion.md`
- SPEC deploy único: `docs/05-open-spec/101-PedidosWeb/SPEC-101-26-deploy-unico-pedidosweb2026.md`