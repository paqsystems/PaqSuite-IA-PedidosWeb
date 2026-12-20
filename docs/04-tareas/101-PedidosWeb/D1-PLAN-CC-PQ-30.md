# Plan de implementación - TR-SPEC-101-27-update CC #30

## Alcance entendido

Adoptar los componentes GEN-11 y GEN-12 del SDK en `ChequesPage`,
`DetallePedidosPage`, `DeudaPage`, `StockPage` y `HistorialVentasPage`.
Se conservan endpoints, filtros, columnas, permisos, `proceso`, `gridId`,
`consultaId` y presentador kardex native. No se migran pedidos ni parámetros.

## Fuentes leídas

- SPEC: `SPEC-101-27-cc30-informes-sdk-update.md`.
- HU: `HU-101-065-cc30-informes-sdk-update.md`.
- TR: `TR-SPEC-101-27-cc30-informes-sdk-update.md`.
- SDK instalado `@paqsuite/react-core` `2.4.30-beta.22`.
- Código actual de `ConsultaInformePivotPage`, `ConsultaGrillaPivotShell`,
  `PivotGridBlock`, `ConsultaGridPage`, layouts y exportación.
- Reglas GEN-11/12, i18n de grillas y mobile.

## Impacto esperado

### Base de datos

Sin cambios de esquema, datos, seeds ni operaciones destructivas.

### Backend

Sin cambios de endpoints ni contratos de datos. Solo se verificará que los
endpoints actuales entreguen la metadata y dataset que el adapter frontend
necesita.

### Frontend web

1. Registrar una sola vez los recursos i18n GEN y sincronizar locale.
2. Reemplazar el motor local de grilla por `ProcessDataGrid` SDK.
3. Reemplazar el motor local pivot por `ConsultaGrillaPivotShell` y
   `PivotGridBlock` SDK.
4. Crear un mapper puro de `PivotMetadataResult` a
   `PivotConsultaCatalogDto`, con validación de campos, tipos y flags.
5. Conectar layouts y exportación a los clientes/controles SDK.
6. Mantener adapters host solo para columnas, filas, filtros, drill-down,
   captions y callbacks de dominio.
7. Conservar `data-testid` públicos mediante props estables, sin seleccionar
   nodos internos de DevExtreme.

### Mobile

No se monta el shell pivot, Excel ni DataGrid desktop en native. Se mantiene
`ConsultaKardexMobileView` en los cinco informes.

### Tests

- Unit/Vitest para mapper, props, locale, export filename/format y policy
  native.
- Integración de grilla y pivot para los cinco informes.
- Playwright para grilla, pivot, layout, export y cambio de idioma.
- Build web y `build:mobile` si cambia una rama compartida.

### Documentación

Actualizar TR/evidencia con la matriz de `data-testid`, paridad de
`consultaId`/campos/dataset y lista de wrappers eliminados o justificados.

### DevOps

Sin cambios de CI, deploy ni variables.

## Orden de trabajo

1. Auditar props/export real del pin SDK y capturar la matriz de IDs públicos.
2. Implementar y testear el mapper de metadata pivot.
3. Cablear un informe piloto (`ChequesPage`) a grilla/pivot SDK.
4. Migrar los cuatro informes restantes preservando sus adapters de dominio.
5. Conectar layouts, plantillas, refresh y exportación SDK.
6. Eliminar/reducir wrappers funcionales locales y retirar imports duplicados.
7. Verificar i18n, mobile policy y superficie de proceso sin CSS host.
8. Ejecutar tests y actualizar la evidencia D/E.

## Riesgos

- El contrato del SDK instalado difiere del wrapper local; no se copiará el
  comportamiento local al host. Se adaptará mediante props y mapper.
- El catálogo SDK actual representa métricas mediante campos con
  `summaryType`; no se inventará un campo de versión que el tipo instalado no
  soporte.
- Los `data-testid` no deben depender del DOM interno DevExtreme.
- La carga pivot debe seguir siendo lazy y los errores deben permanecer en el
  contexto del informe.

## Tests a ejecutar

- `npm run test -- --run` o el script Vitest equivalente para mapper,
  informes, layouts y export.
- Playwright focalizado en los cinco procesos.
- `npm run build`.
- `npm run build:mobile` si se modifica código compartido por native.

## Dudas / bloqueos

Ninguno bloqueante para iniciar D. Si el SDK no permite una capacidad que la
HU exige, se detiene la implementación y se registra un gap de Framework en
vez de crear un fork host.

## Confirmación de alcance

- Sin cambio funcional fuera de SPEC/HU/TR: **Sí**.
- Sin SQL, migraciones, seeds, endpoints nuevos o cambios destructivos:
  **Sí**.
