# F — Verificación funcional pendiente — CC #30

## Estado

**Pendiente de revisión humana.**

La verificación automática fue aprobada con observaciones en F1. El cierre
funcional queda detenido hasta que el usuario complete el smoke manual de los
cinco informes objetivo:

1. Cheques.
2. Detalle de Pedidos.
3. Deuda.
4. Stock.
5. Historial de Ventas.

## Checklist manual

- [ ] Grilla web renderizada por `ProcessDataGrid` SDK.
- [ ] Refresh vuelve a consultar el servidor.
- [ ] Pivot habilitado según catálogo y cargado bajo demanda.
- [ ] Layout/plantilla guardar, seleccionar y recuperar.
- [ ] Exportación básica y formateada.
- [ ] Cambio de idioma en grilla, pivot, layouts y exportación.
- [ ] Permisos y tenant correctos.
- [ ] Error de carga visible.
- [ ] Native muestra kardex y no monta pivot, Excel ni DataGrid desktop.
- [ ] Drill-down de Detalle de Pedidos e Historial de Ventas.

No se avanza al CC #31 ni se marca Finalizado hasta recibir el resultado del
smoke manual.
