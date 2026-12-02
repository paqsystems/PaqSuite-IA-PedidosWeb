# E — CC PQ #33 — Tests parámetros SDK

## Frontend

```text
cd frontend
npm test -- --run src/features/config/pages/ParametrosConsultaPage.test.tsx
```

| Verificación | Resultado |
|---|---|
| Vitest `ParametrosConsultaPage` | **Pendiente en agente** — requiere `node_modules` con `@paqsuite/react-core` (Cloudsmith / `npm ci`) |
| Caso cubierto en repo | Montaje SDK `programa=PedidosWeb`, shell `pqParametrosConsultaReadOnly`, `data-testid="page-parametros-consulta"` |

El test mockea `@paqsuite/react-core`; en entorno sin paquete instalado Vite puede fallar al resolver el import del módulo bajo prueba. Ejecutar en PC con `CLOUDSMITH_READ_TOKEN` y dependencias al día.

## Backend

```text
cd backend
composer install
php artisan test --filter=Parametros
```

| Verificación | Resultado |
|---|---|
| `ParametrosConsultaServiceTest` | Unit — delegación a `ParametroRepository` |
| `ParametrosConsultaFeatureTest` | Feature — ruta legacy `GET /api/v1/config/parametros` |
| Ruta GEN `GET /api/v1/parametros` | Cubierta por contrato en TR; ampliar feature test si falta aserción 403/200 explícita |

## Pendiente

Smoke manual unificado con CC #30–#32 (ver `F-CC-PQ-33-verificacion.md`).