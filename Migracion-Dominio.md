# Migración de dominio — PedidosWeb

Los **cuatro dominios productivos** que el relevamiento marca como protegidos siguen siendo invariantes durante todas las etapas: si una acción puede cambiar su versión o su funcionamiento, se detiene antes de aplicarla.

**Relevamiento (Google Drive):** [PEDIDOS WEB - MIGRACION](https://docs.google.com/document/d/1omfn0-GXI8pU9GXVaLHwQjziaOKaKCHyUtA9Y_B0O7k/edit?tab=t.0)

---

## Inventario actual (2026-12-20)

Verificado vía Forge / Vercel (sin copiar secretos).

### Forge — `PaqSuite-IA-PedidosWeb`

| Sitio | ID | Host | Rama Git | Push deploy |
|------|-----|------|----------|-------------|
| Prod | **3525379** | `pedidosweb-paqsystems.on-forge.com` | **`main`** | manual (`quick_deploy: false`) |
| Preview | **3525380** | `pedidosweb-paqsystems-dev.on-forge.com` | **`develop`** | activo (`quick_deploy: true`) |

Health: `GET …/api/v1/health` en ambos hosts.

### Vercel — proyectos relevantes

| Proyecto | Rol hoy | Dominios custom (principales) | Rama preview / prod |
|----------|---------|------------------------------|---------------------|
| **`paq-suite-ia-pedidos-web-nw25`** | FE legado (sigue teniendo los dominios `paqsystems.com`) | `pedidosweb.paqsystems.com`, **`pedidosweb-dev.paqsystems.com`** (`gitBranch`: **`develop`**) | prod según config proyecto |
| **`pedidosweb-paqsystems.com`** | FE candidato unificado (Parte R / 2026) | aún **sin** `pedidosweb*.paqsystems.com`; previews Git por rama | prod Git: **`main`**; preview = ramas ≠ `main` |

URLs útiles del candidato (sin dominio custom aún):

- Preview estable por rama: `pedidosweb-paqsystemscom-git-develop-paqsystems-projects.vercel.app`
- API preview (Forge): `https://pedidosweb-paqsystems-dev.on-forge.com/api/v1`

### Alineación `develop` (dic-2026)

- Preview **Forge** y **Git** deben publicar desde **`develop`** (no `v1.4.0`).
- **PR [#94](https://github.com/paqsystems/PaqSuite-IA-PedidosWeb/pull/94)** (`v1.4.0` → `develop`): corrige pins SDK / patch `react-core` y `tsc` en CI para que **Vercel + CI** puedan construir `develop`. Checks principales del PR: CI backend/frontend y deploy **`pedidosweb-paqsystems.com`** en verde.
- **2026-12-20:** se eliminó el **alias manual** de emergencia que apuntaba `pedidosweb-dev.paqsystems.com` a un deploy CLI local (`vercel deploy` / contenido `v1.4.0` fuera del flujo Git). El dominio vuelve a depender del proyecto **nw25** y del último preview **READY** de **`develop`**.
- Tras quitar ese alias, `https://pedidosweb-dev.paqsystems.com` puede responder **404** hasta que exista un preview **READY** de `develop` en nw25 (normal hasta merge #94 + deploy automático).

### Artefacto local (resuelto 2026-12-20)

| Artefacto | Qué pasó |
|-----------|----------|
| Proyecto Vercel **`.deploy-worktree-develop`** | Creado por error al hacer `vercel deploy` desde worktree local (`MISSING_SERVICES`). **Proyecto eliminado** en Vercel; carpeta en **`.gitignore`**; no forma parte del pipeline. |

### Backends ERP / clientes (Forge)

Los hosts `backankas`, `backquentopedidosweb`, `lacapolpedidosweb`, `expcolorpedidosweb`, etc. siguen en **`main`** del mismo repo. Los frontends actuales en producción podrían seguir llamándolos; **confirmar dependencias** antes de desafectar cualquier dominio backend.

---

## Hallazgos que afectan el orden (actualizados)

1. **`pedidosweb.paqsystems.com` y `pedidosweb-dev.paqsystems.com`** siguen en el proyecto Vercel **`paq-suite-ia-pedidos-web-nw25`**. El proyecto **`pedidosweb-paqsystems.com`** no puede recibirlos sin **transferir** la asignación en Vercel (y validar DNS/verificación).
2. **Preview Forge** (`pedidosweb-paqsystems-dev`) está en **`develop`** (no en `v1.4.0`). Prod Forge en **`main`**.
3. **`pedidosweb-dev`** en nw25 está configurado con **`gitBranch: develop`**; no debe volver a enlazarse a `v1.4.0` ni a deploys CLI salvo emergencia documentada y revertida.
4. Migración futura a dominios **pedidosweb2026** (Parte R) es un corte distinto; ver `docs/06-operacion/parte-r-pedidosweb2026-matriz-despliegue.md`.

---

## Plan propuesto

1. **Registrar el estado actual.** Mantener este inventario al día (proyectos, dominios, ramas, último deploy OK, scripts Forge). No cambiar configs ni copiar secretos en el doc.

2. **Mapear el tráfico de los cuatro sitios protegidos.** Comprobar a qué backend y API llama cada frontend, redirecciones (ISPConfig incluido), cookies y CORS. Guardar referencia funcional por URL.

3. **Definir “un solo deploy”.** Mismo patrón que Partes/Tango: Vercel construye FE; Forge despliega BE; ramas `develop` / `main`. Cerrar diseño antes de mover dominios `paqsystems.com`.

4. **Validar candidato sin dominios productivos.** Probar `main` y `develop` en **`pedidosweb-paqsystems.com`** + Forge 3525379/3525380 vía URLs `.vercel.app` y `on-forge.com`, sin tocar los cuatro sitios legacy.

5. **Preview con dominio dev.** Tras merge #94 y preview **READY** de `develop`: smoke en `pedidosweb-dev.paqsystems.com` (nw25) o, cuando corresponda, **transferir** el dominio al proyecto **`pedidosweb-paqsystems.com`** con `gitBranch: develop`. Registrar asignación anterior para rollback.

6. **Dominio principal.** Solo con candidato validado: mover `pedidosweb.paqsystems.com` de nw25 → **`pedidosweb-paqsystems.com`** (`main`). Procedimiento de reversión definido antes del corte.

7. **Desvincular proyectos antiguos al final.** Verificar las cuatro URLs protegidas; luego pausar/auto-deploy legacy en nw25 **sin** borrar dominios ni deploys vigentes.

8. **Backends Forge por cliente.** Retirar solo si ningún FE legacy los usa.

9. **Verificación final.** Comparar versión y comportamiento con el registro inicial; ante duda, revertir.

La etapa más delicada es **`pedidosweb.paqsystems.com`**; la más incierta, retirar backends por cliente. Ninguna debe adelantarse a pruebas de dependencias y reversión.

---

## Pendientes operativos (cerca del corte dev)

- [x] Merge **PR #94** (`v1.4.0` → `develop`, SDK + Vercel preview).
- [x] Eliminar proyecto Vercel **`.deploy-worktree-develop`** + ignorar carpeta local.
- [x] Quitar alias manual de emergencia en `pedidosweb-dev.paqsystems.com` (volver a flujo Git `develop`).
- [ ] Confirmar preview **READY** de `develop` en Vercel (nw25 y/o `pedidosweb-paqsystems.com`).
- [ ] Smoke: `pedidosweb-dev.paqsystems.com` + login + `pedidosweb-paqsystems-dev.on-forge.com/api/v1/health`.
- [ ] No repetir `vercel deploy` + alias manual sobre `pedidosweb-dev` como sustituto del pipeline Git.

---

## Documento de relevamiento del plan

https://docs.google.com/document/d/1omfn0-GXI8pU9GXVaLHwQjziaOKaKCHyUtA9Y_B0O7k/edit?tab=t.0