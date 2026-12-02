# TR-SPEC-101-29-update CC #32 — Smart Capture con SDK

Jira: [PIAPEDWEB-73](https://paqsystems.atlassian.net/browse/PIAPEDWEB-73)

| Campo | Valor |
|-------|-------|
| **SPEC** | [SPEC-101-29-cc32-smart-capture-sdk-update](../../../05-open-spec/updates/101-PedidosWeb/SPEC-101-29-cc32-smart-capture-sdk-update.md) |
| **HU** | [HU-101-067-cc32-smart-capture-sdk-update](../../../03-historias-usuario/updates/101-PedidosWeb/HU-101-067-cc32-smart-capture-sdk-update.md) |
| **Estado** | **Apta para D1** |
| **Superficie** | Web + GEN-03/GEN-16 + mobile policy |

## Objetivo técnico

Reemplazar el markup y controles de `CargaAsistenteIaPanel` por
`SmartCapturePanel` SDK. Mantener en el host el adapter del turno y las
acciones de negocio.

## Contrato host/SDK

- `enabled` según credencial operativa.
- `credentials` desde `operationalConfigurations`, mapeando
  `credentialId`, `displayName`, `isEnabled` y `supportsVision`.
- `activeCredentialId` y `onActiveCredentialChange` mediante el hook vigente.
- `onOpenPreferences` navega a preferencias.
- `onSend` adapta `SmartCaptureSendPayload` a `postCargaAsistenteTurn`.
- `threadMessages` conserva respuesta e idioma; las consultas siguen usando
  el renderer de dominio si el contrato lo requiere.
- `pendingChoice` y selección de opciones conservan la semántica actual.

## Riesgos

- El SDK no conoce `ShowConsultaPayload`; el host debe conservar esa
  presentación sin duplicar el panel.
- Los `data-testid` del panel local deben mapearse a IDs públicos estables.
- Native debe seguir excluido según policy.

## Resoluciones A1/B1/C1

- Se reemplaza el markup del panel, no el endpoint ni el adapter de acciones.
- `SmartCaptureCredential` se construye desde las configuraciones operativas.
- `SmartCaptureSendPayload.images` se adapta directamente al payload de
  imágenes actual.
- El renderer de `ShowConsultaPayload` queda fuera del panel SDK.
- Los testids se verifican por contrato público.

**Veredicto C1: Apto para D1.**

## Criterios técnicos

- **TR-CA-01:** no queda UI paralela del panel.
- **TR-CA-02:** el payload SDK llega al endpoint actual sin perder contexto.
- **TR-CA-03:** acciones y consultas conservan comportamiento.
- **TR-CA-04:** i18n, credenciales y preferencias usan contratos vigentes.
- **TR-CA-05:** tests web/mobile cubren el cableado.

## Tests

- Unit para mapper de credenciales/payload.
- Componente para estados enabled/configuración/error.
- E2E para enviar instrucción, pending choice, adjuntos y preferencias.
- Build web/mobile.

## Derivación SDD

TR actualizada en A1/B1/C1 — 01/12/2026. Apta para D1; no quedan
ambigüedades bloqueantes.
