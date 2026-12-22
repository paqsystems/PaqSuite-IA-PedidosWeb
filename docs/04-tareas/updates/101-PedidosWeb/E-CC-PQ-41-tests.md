# Parte E — CC PQ #41 — Evidencia tests automáticos

**Fecha:** 2026-12-20  
**TR:** [TR-SPEC-101-17-cc41-mobile-apk-produccion.md](../../101-PedidosWeb/TR-SPEC-101-17-cc41-mobile-apk-produccion.md)  
**Jira:** [PIAPEDWEB-95](https://paqsystems.atlassian.net/browse/PIAPEDWEB-95)

## EPERM en `frontend\node_modules` (Windows)

Si `npm ci` falla con `EPERM` / `@capacitor\.core-*`:

1. Cerrá **Android Studio**, emulador y terminales con `gradle`/`npm run dev` en `frontend/`.
2. Reintentá `npm ci` en `frontend/`, o usá los scripts (no tocan el `node_modules` roto del repo).

| Objetivo | Comando (desde raíz del repo) |
|----------|--------------------------------|
| Tests Vitest + E2E CC41 | `.\scripts\dev\frontend-test-via-temp.ps1` |
| Build mobile + sync APK assets | `.\scripts\dev\mobile-build-via-temp.ps1` |
| + instalar en emulador encendido | `.\scripts\dev\mobile-build-via-temp.ps1 -InstallOnEmulator` |

El mensaje *"Couldn't find project using Playwright"* suele ser el **Playwright de .NET** en el PATH, no `@playwright/test`. Usar siempre `npm run test:e2e:cc41` (o el script vía temp) con `node_modules` instalado.

## Entorno

En `frontend/` del workspace, `node_modules` puede fallar con EPERM en Windows. Evidencia obtenida en copia de trabajo:

```text
%TEMP%\pedidosweb-e2e-cc41
```

Sincronizar fuentes (sin `node_modules`):

```powershell
$src = "c:\Programacion\PaqSuite-IA-PedidosWeb\frontend"
$dst = "$env:TEMP\pedidosweb-e2e-cc41"
robocopy $src $dst /E /XD node_modules dist "android\app\build" "android\.gradle" /NFL /NDL /NJH /NJS
cd $dst
npm ci   # requiere CLOUDSMITH_READ_TOKEN
```

## Vitest (TR §8)

| Comando | Resultado |
|---------|-----------|
| `npm test -- mobileApiUrlMigration` | **OK** — 3 tests, ~11 s |

## E2E Playwright — grabar pedido (CC41)

| Comando | Resultado |
|---------|-----------|
| `npm run test:e2e:cc41` | **OK** — 1 test, ~20 s |

Spec: `frontend/tests/e2e/pedidosweb/cc41-apk-forge-pedido-grabar.spec.ts`  
Helpers compartidos: `frontend/tests/e2e/pedidosweb/helpers/pedidosCargaMvpMocks.ts` (extraídos de `mvp-section9.spec.ts`).

**Alcance:** flujo web con API mockeada (login → menú carga → cliente → artículo → POST `/comprobantes/grabar` → diálogo «Comprobante grabado»). No reemplaza smoke APK Capacitor contra Forge (CA-41 manual).

## Build web (TR §8)

| Comando | Resultado |
|---------|-----------|
| `npm run build` | **OK** — ~58 s |

## Regresión §9 (tras extracción mocks)

| Comando | Resultado (misma sesión E) |
|---------|----------------------------|
| `npx playwright test tests/e2e/pedidosweb/mvp-section9.spec.ts` | **4/5 OK** — falla export `gridExportExcel` en pedidos ingresados (fuera alcance CC41; no bloquea grabar pedido) |

## Pendiente E / F1

- `npm run build` / `npm run build:mobile` en PC sin EPERM (o misma copia `%TEMP%`).
- Smoke manual Android CA-41-01…05 y T8 APK en `frontend/dist-apk/`.