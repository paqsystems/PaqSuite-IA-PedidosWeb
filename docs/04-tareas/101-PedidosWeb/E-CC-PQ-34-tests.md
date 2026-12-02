# E — CC PQ #34 — Tests diseñador SDK

## Frontend

```text
cd frontend
npm test -- --run src/features/gen/pages/DiseniadorReportesPage.test.tsx
```

| Verificación | Resultado |
|---|---|
| Vitest montaje SDK | Caso: `EmissionReportDesignerPage` + `DxReportDesignerPanel`, permiso Supervisor |

## Backend

```text
php artisan test --filter=PedidosWebEmissionPilot
```

## Pendiente

Smoke manual CA-34-04 (unificado con CC #30–#33).