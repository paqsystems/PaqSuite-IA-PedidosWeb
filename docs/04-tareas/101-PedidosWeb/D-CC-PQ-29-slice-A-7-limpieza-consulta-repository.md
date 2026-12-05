# Evidencia D — CC #29 slice A-7 — Limpieza consultas

Jira: [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice A](D1-CC-PQ-29-slice-A-consultas.md) § A-7 |
| **Fecha** | 05/12/2026 |

## Cambios

| Área | Acción |
|------|--------|
| `ConsultaRepository` + `ConsultaRepositoryInterface` | Eliminados (sin consumidores; deuda/cheques ya vía SP A-1/A-2) |
| `PedidosWebRepositoryServiceProvider` | Binding retirado |
| `ConsultaListadoService` | Eliminados `mapComprobanteForConsulta`, `mapComprobanteItem` y queries Eloquent residuales; listados siguen en `PedidosWebSpComprobanteConsultaRepository` |
| Contrato JSON cabecera | SoT mapper: `PedidosWebSpComprobanteConsultaRepository::mapComprobanteRow` (`consulta-comprobantes-cabecera.md`) |

## Tests

```text
php artisan test --filter=PedidosWebRepositoryBindingTest
php artisan test --filter=ConsultaListadoServiceTest
php artisan test --filter=BusinessAccessAuditScannerTest
```

## Notas

- Épicas que citaban `mapComprobanteItem` (p. ej. SPEC-101-25 exportación ERP) deben tomar **equivalencia de shape** con `mapComprobanteRow`, sin invocar `ConsultaListadoService` en rutas integración.
- Slice A del plan CC #29 queda **cerrado en capa PHP**; gateway agente sigue gap Framework.