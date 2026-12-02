# E — CC PQ #33 — Tests parámetros SDK

**Ejecutado:** 2026-12-02 (rama `v1.4.0`, agente).

## Entorno

- `CLOUDSMITH_READ_TOKEN`: definido.
- `frontend`: `npm ci` + Vitest.
- `backend`: `composer install --ignore-platform-req=ext-gd` (falta `ext-gd` en CLI local).

## Frontend

```text
cd frontend
npm test -- --run src/features/config/pages/ParametrosConsultaPage.test.tsx
```

| Verificación | Resultado |
|---|---|
| Vitest `ParametrosConsultaPage` | **OK** — 1 test passed (~38 ms) |
| Caso cubierto | Montaje SDK `programa=PedidosWeb`, shell `pqParametrosConsultaReadOnly`, `data-testid="page-parametros-consulta"` |

Avisos en consola: `NO_I18NEXT_INSTANCE` y `act(...)` (preexistentes en setup de test).

## Backend

```text
cd backend
composer install   # requiere ext-gd o --ignore-platform-req=ext-gd
php artisan test --filter=ParametrosConsulta
```

| Verificación | Resultado |
|---|---|
| `ParametrosConsultaFeatureTest::parametrosConsultaRequiresAuthentication` | **OK** — 401 en `GET /api/v1/config/parametros` y `GET /api/v1/parametros` |
| `ParametrosConsultaServiceTest::listarPorProgramaReturnsEmptyWhenRepositoryEmpty` | **OK** tras ajuste (no mock de clase `final` `ParametroService`) |
| `ParametrosConsultaFeatureTest::parametrosConsultaReturnsForbiddenWithoutRepoPermission` | **Skip / fallo entorno** — login MVP devuelve 401 (SQL Server / seed no disponible en esta sesión) |

Filtro amplio `php artisan test --filter=Parametros`: 9 passed, 4 failed en corrida inicial con BD fría; los fallos de happy-path/403 comparten causa **login 401** en `AuthenticatesPaqTenant`.

## Pendiente

- Smoke manual unificado CC #30–#32 (ver `F-CC-PQ-33-verificacion.md`).
- Feature 403 y happy-path con tenant SQL + `paqsuite:seed-seguridad-mvp` en máquina de integración.