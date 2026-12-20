# D1 — Plan CC PQ #28 (30/11/2026) — Menú y pie del shell SDK

| Campo | Valor |
|-------|--------|
| **Origen** | [00-ControlCalidad-PQ #28](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-28) |
| **Parte G** | 30/11/2026 |
| **TR** | [TR-SPEC-101-27-cc28-shell-menu-footer-update](../updates/101-PedidosWeb/TR-SPEC-101-27-cc28-shell-menu-footer-update.md) |
| **SPEC** | [SPEC-101-27-cc28-shell-menu-footer-update](../../05-open-spec/updates/101-PedidosWeb/SPEC-101-27-cc28-shell-menu-footer-update.md) |
| **HU** | [HU-101-063-cc28-shell-menu-footer-update](../../03-historias-usuario/updates/101-PedidosWeb/HU-101-063-cc28-shell-menu-footer-update.md) |
| **Jira** | Épica [PIAPEDWEB-67](https://paqsystems.atlassian.net/browse/PIAPEDWEB-67) |
| **Estado del plan** | **D ejecutado** 30/11/2026 · verificación frontend OK; PHPUnit backend focalizado bloqueado por ejecución sin salida |

## Alcance entendido

Corregir únicamente el wrapper host del pie para no enviar dos veces el mismo tenant y verificar el contrato común de `ShellLayout.footer`. El menú ya fue diagnosticado como defecto de renderizado de `MenuSidebar` del Framework; no se implementará un TreeView alternativo en PedidosWeb.

Avatar e idiomas quedan fuera de alcance.

## Fuentes leídas

- SPEC, HU y TR update de CC #28.
- `frontend/src/app/layout/ShellLayout.tsx`.
- `backend/app/Services/Menu/AuthorizedMenuBuilder.php`.
- `backend/app/Repositories/PedidosWebMenuQueryRepository.php`.
- `backend/config/paqsuite_mvp.php`.
- `backend/tests/Feature/UserMenuTest.php`.
- Evidencia manual Preview 30/11/2026.
- Reglas GEN-01/02/07/08/19, i18n, mobile y adopción SDK.
- Regla BASE `46-host-shell-footer-contract.mdc`.

## Impacto esperado

### Base de datos

Sin cambios. No seeds, migraciones ni operaciones destructivas.

### Backend

Sin cambios de dominio. El backend ya entrega la jerarquía `children`; el defecto de presentación se deriva al Framework.

### Frontend web

Revisar únicamente `ShellLayout.tsx` y el contrato de props `footer` de `@paqsuite/react-core`. La solución debe eliminar el valor duplicado o mapear empresa/cliente a fuentes semánticas distintas, sin crear `ShellFooter` local.

### Mobile

Sin cambios. Mantener exclusiones y navegación native existentes.

### Tests

- Test/inspección del wrapper para evitar valores duplicados.
- Smoke Preview autenticado: pie sin `devdev`.
- Smoke menú solo como evidencia de regresión del pin Framework; no implementar workaround host.

### Documentación

Actualizar el TR/D1 con el contrato final del footer cuando se confirme contra el SDK.

### DevOps

Sin cambios.

## Orden de trabajo

1. Confirmar la firma y semántica de `ShellLayout.footer` en el pin `@paqsuite/react-core` **2.4.30-beta.21** o en la documentación/fuente del Framework.
2. Definir si el host debe omitir `cliente` o proporcionar un valor distinto de `empresa`.
3. Aplicar el cambio mínimo al wrapper host.
4. Ejecutar build y tests frontend acotados.
5. Repetir smoke Preview y verificar el pie.
6. Registrar la evidencia y derivar la corrección de `MenuSidebar` al Framework.

## Riesgos

| Riesgo | Mitigación |
|--------|------------|
| El SDK requiere ambos campos con semántica distinta | No eliminar props hasta confirmar el contrato; mapear fuentes correctas |
| Cambiar solo el texto oculta un contrato incorrecto | Verificar primero la implementación/documentación del SDK |
| El menú se “arregla” con un fork host | Prohibido; el DOM demuestra que el problema es de render SDK |
| Cambios accidentales en avatar/idiomas | No tocar esos slots ni sus props |

## Dudas / bloqueos

- Contrato confirmado: `footer.empresa` representa el código de tenant y `footer.cliente` el nombre visible de instalación/empresa. Ambos son obligatorios y deben recibir valores distintos.

## Confirmación de alcance

- Sin cambio funcional fuera de SPEC/HU/TR: **Sí**.
- Sin implementación de avatar o idiomas: **Sí**.
- Sin TreeView/menu paralelo en host: **Sí**.
- Sin cambios de base de datos ni DROP/TRUNCATE: **Sí**.

## Parte D — implementación y evidencia

### Cambios aplicados

- `installationName` se resuelve con el SDK desde `PAQSYSTEMS.dbo.EMPRESAS_CONEXION.nombre`, usando `X-Paq-Cliente` + `PAQSUITE_PROYECTO`; no existe una variable de entorno de nombre por host.
- El middleware de tenant resuelve siempre la instalación con el SDK y el contexto de sesión expone el `nombre` del `InstalacionRecord` para que el host solo lo entregue al SDK.
- `ShellLayout` mantiene `footer.empresa` con el tenant (`DEV`) y pasa `footer.cliente` desde `sessionContext.installationName`; ya no envía el mismo tenant dos veces.
- Se actualizó el esquema OpenAPI y el test de login para documentar/verificar `installationName`.
- No se modificaron `MenuSidebar`, `LanguageSelector` ni `UserAvatarMenu`; el menú queda derivado al Framework y avatar/idiomas siguen fuera del host.
- Se agregó la regla BASE `46-host-shell-footer-contract.mdc`, que formaliza este contrato para futuros hosts.

### Verificación

- `npm run build` en `frontend`: **OK**.
- Lint IDE de los archivos modificados: **sin errores**.
- `php artisan test --filter=AuthLoginTest`: proceso iniciado, pero quedó sin salida y fue detenido tras exceder el tiempo operativo; no se declara aprobado.
- SDK de laboratorio enlazado localmente sin cambiar manifests: `@paqsuite/react-core` desde `PaqSuite-IA-FRAMEWORK/packages/js/react-core` y `paqsuite/laravel-core` desde `PaqSuite-IA-FRAMEWORK/packages/php/laravel-core`.
- E2E Playwright `menu-sidebar.spec.ts` — `supervisor despliega todas las opciones del menú jerárquico`: **falló** porque, tras `menuToggleExpand`, no aparece `menuNode-cargaPedidosPresupuestos`. La evidencia reproduce el defecto de `MenuSidebar` del Framework; no se agregó workaround en PedidosWeb.

### Resultado

El cambio D queda implementado para el pie del shell. La prueba backend queda pendiente de una ejecución con infraestructura/timeout controlado; no bloquea la evidencia de compilación frontend, pero sí la aprobación de E/F.
