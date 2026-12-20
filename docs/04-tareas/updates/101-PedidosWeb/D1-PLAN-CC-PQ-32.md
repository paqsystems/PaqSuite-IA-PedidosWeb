# Plan de implementación - TR-SPEC-101-29 CC #32

## Alcance entendido

Adoptar `SmartCapturePanel` de `@paqsuite/react-core` en las pantallas de
carga web y mobile existentes, eliminando la UI local paralela. El host
conservará el contexto del borrador, el adapter de envío, las acciones de
dominio y el renderer de `ShowConsultaPayload`.

## Fuentes leídas

- SPEC: `SPEC-101-29-cc32-smart-capture-sdk-update.md`
- HU: `HU-101-067-cc32-smart-capture-sdk-update.md`
- TR: `TR-SPEC-101-29-cc32-smart-capture-sdk-update.md`
- Componente actual: `frontend/src/features/pedidos/cargaAsistenteIa/components/CargaAsistenteIaPanel.tsx`
- Integraciones: `PedidosCargaPage`, `PedidosCargaMobilePage`, credenciales,
  acciones y renderer de consultas.

## Impacto esperado

### Base de datos

Sin cambios. Se conserva GEN-16 y sus contratos existentes.

### Backend

Sin cambios de endpoint, SP ni envelope. Se conserva
`postCargaAsistenteTurn`.

### Frontend

- Reemplazar el markup local por `SmartCapturePanel`.
- Mapear configuraciones operativas a `SmartCaptureCredential`.
- Adaptar `SmartCaptureSendPayload` al payload actual, incluyendo imágenes.
- Mantener acciones de dominio, pending choice, navegación a preferencias y
  renderer de consultas fuera del panel.
- Preservar la policy mobile vigente y los `data-testid` públicos soportados.

### Tests

- Tests unitarios de mapeo de credenciales y payload.
- Tests de componente para configuración, envío, error, adjuntos y pending
  choice.
- Verificación de policy mobile.
- Build web y mobile.

### Documentación

Actualizar evidencia D/E/F1/F y el estado del CC sin declararlo finalizado
antes del smoke manual del usuario.

### DevOps

Sin cambios.

## Orden de trabajo

1. Confirmar exports y props reales del SDK instalado.
2. Implementar adapters y reemplazar el panel local.
3. Integrar el renderer de consultas en el contexto host.
4. Ajustar tests y ejecutar lint/build web/mobile.
5. Registrar evidencia D/E y verificación F1/F.

## Riesgos

- Diferencias entre el contrato SDK y el payload histórico de imágenes.
- El SDK no renderiza `ShowConsultaPayload`; debe mantenerse fuera sin duplicar
  el composer.
- Los IDs internos del SDK no son estables; solo se verifican contratos
  públicos.

## Tests a ejecutar

- Suite Vitest de carga/asistente y mappers.
- Tests de policy mobile.
- `npm run build`.
- `npm run build:mobile`.

## Dudas / bloqueos

No quedan bloqueos documentales. Si el pin instalado no expone alguna prop
definida en la TR, detener la implementación y registrar el desvío antes de
inventar un wrapper paralelo.

## Confirmación de alcance

- Sin cambio funcional fuera de SPEC/HU/TR: **Sí**.
- No se modifican backend, base de datos, contratos GEN-16 ni rutas nuevas.
