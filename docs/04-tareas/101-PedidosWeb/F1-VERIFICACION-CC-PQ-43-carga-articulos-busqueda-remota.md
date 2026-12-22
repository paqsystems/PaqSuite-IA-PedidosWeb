# F1 — Verificación CC PQ #43 (carga pedidos: catálogo precarga vs búsqueda remota)

| Campo | Valor |
|-------|--------|
| **Ítem CC** | CC43-01 |
| **SPEC** | [SPEC-101-10-update-cc-pq-43](../../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-43-2026-12-22-carga-articulos-catalogo-remoto.md) |
| **HU** | [HU-101-076](../../03-historias-usuario/101-PedidosWeb/HU-101-076-carga-articulos-busqueda-remota-cc43.md) |
| **TR** | [TR-SPEC-101-10-cc43](TR-SPEC-101-10-cc43-carga-articulos-busqueda-remota.md) |
| **Jira** | [PIAPEDWEB-103](https://paqsystems.atlassian.net/browse/PIAPEDWEB-103) · [PIAPEDWEB-104](https://paqsystems.atlassian.net/browse/PIAPEDWEB-104) · [PIAPEDWEB-105](https://paqsystems.atlassian.net/browse/PIAPEDWEB-105) |
| **F formal** | [F-CC-PQ-43-cierre-formal](F-CC-PQ-43-cierre-formal.md) |
| **Fecha armado F1** | 22/12/2026 |
| **Fecha cierre F1** | 22/12/2026 |
| **Estado F1** | **Apto F** — OK PQ manual + automatizado |

## Objetivo F1

Reunir evidencia automatizada y smoke manual de los CA de HU-101-076 tras **D**, **E** y aprobación PQ en tenant **demo** (parámetro **Búsqueda remota de artículos en carga de pedidos** = **Sí**).

## Verificación automatizada (Parte E)

| Comando | Esperado | Ejecutado | Resultado | Evidencia |
|---------|----------|-----------|-----------|-----------|
| `npm test -- articulosCargaLoadPolicy articulosCargaRemoteLoad pedidosCargaCatalogoMountPolicy` | Vitest OK | 22/12/2026 | **10/10 OK** | `articulosCargaLoadPolicy.test.ts`, `articulosCargaRemoteLoad.test.ts`, `pedidosCargaCatalogoMountPolicy.test.ts` |
| `php artisan test --filter PedidosWebParameterServiceTest` | incl. getter búsqueda remota | 22/12/2026 | **OK** | `getArticulosCargaBusquedaRemota*` |
| `php artisan test --filter ParametrosCargaServiceTest` | flag en `forUser` | 22/12/2026 | **OK** (8 asserts) | `ParametrosCargaServiceTest` |
| `php artisan test --filter PqParametrosGralPedidosWebSeedTest` | fila seed booleana | 22/12/2026 | **OK** | seed `ArticulosCargaBusquedaRemota` |
| `npm run build` | Sin error TS/Vite | Sesión D | No re-ejecutado en F1 | Pendiente CI/pre-merge |
| E2E carga 8k catálogo | No obligatorio CI | — | No ejecutado | TR §8 |

## Smoke manual PQ (22/12/2026)

| ID | Caso | Resultado PQ |
|----|------|--------------|
| SM-01 | Tenant **demo** (`paqsystems_pedidosweb_quento`), parámetro **Sí** — carga sin modal precarga masiva | OK |
| SM-02 | Combo artículo usable; búsqueda remota (≥4 chars + confirmación) | OK |
| SM-03 | Pantalla **Parámetros** muestra **Búsqueda remota de artículos en carga de pedidos** con caption/tooltip | OK |
| SM-R | Autorización explícita cierre F/F1 en chat | OK |

**Nota:** smoke Lacapol producción (CA-06) queda como validación operativa en cliente grande; no bloquea cierre CC43-01 tras OK demo + regresión por default **No** en seed/deploy.

## Matriz CA ↔ evidencia

| CA HU | Evidencia mínima F1 | Estado |
|-------|---------------------|--------|
| CA-01 | Default **No** en seed + tests; regresión no re-smokeada hoy en Quento | OK (código + seed) |
| CA-02 | Vitest mount policy + manual SM-01 | OK |
| CA-03 | Manual SM-02 | OK |
| CA-04 | Vitest load policy / remote load | OK |
| CA-05 | Vitest política sin ráfaga | OK |
| CA-06 | Lacapol staging/prod | Pendiente cliente; no bloqueante F1 |
| CA-07 | SoT API ítem + hook existente | OK revisión estática TR §3 |
| CA-08 | PHPUnit + seed + pantalla parámetros SM-03 | OK |
| CA-09 | i18n 5 locales en repo | OK revisión estática |
| CA-10 | Hook refresh + TR RN-04 | OK revisión estática |
| CA-11 | `tryAutoSelectSingleMatch` en hook | OK revisión estática |

## Verificación agente (8 ejes)

| Eje | Estado | Notas |
|-----|--------|-------|
| Alcance | OK | Web `PedidosCargaPage`; mobile fuera |
| Código | OK | Ramos `PedidosCargaArticuloSelectPrecarga` / `Remoto`; sin hook en `if` del page |
| Datos | OK | Seed + `alter-pq-pedidosweb-articulos-carga-busqueda-remota.sql`; demo **Sí** en BD lab |
| Backend | OK | `ParametrosCargaService` + OpenAPI campo booleano |
| Frontend | OK | i18n hint remoto; `data-testid` estables |
| Tests | OK | Vitest + PHPUnit ejecutados en F1 |
| Documentación | OK | TR/HU/SPEC; script SQL deploy documentado |
| Trazabilidad | OK | CC43-01 ↔ PIAPEDWEB-103/104/105 |

## Observaciones (no bloqueantes)

| ID | Tema | Destino |
|----|------|---------|
| OBS-F1-01 | `npm run build` no re-ejecutado en F1 | CI o pre-merge |
| OBS-F1-02 | Smoke Lacapol en producción | Operación cliente al activar parámetro |
| OBS-F1-03 | `OpenApiDocumentationTest` tags LLM (preexistente en D) | CC aparte si CI falla |

## Veredicto F1

**Apto F** — código alineado TR; tests automatizados verdes; **PQ aprobó smoke manual** en demo con búsqueda remota activa.

**Siguiente:** Parte **F** en [F-CC-PQ-43-cierre-formal](F-CC-PQ-43-cierre-formal.md). Parte **I** — metadato **Finalizado** en artefactos y Jira (solicitado PQ 22/12/2026).