import { useCallback, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useTranslation } from 'react-i18next';
import {
  SmartCapturePanel,
  type PendingChoice,
  type SmartCaptureCredential,
  type SmartCaptureSendPayload,
  type SmartCaptureThreadMessage,
} from '@paqsuite/react-core';
import { ApiClientError } from '../../../../shared/http/client';
import { postCargaAsistenteTurn } from '../api/postCargaAsistenteTurn';
import { useCargaAsistenteLlmCredential } from '../hooks/useCargaAsistenteLlmCredential';
import type { CargaAsistentePendingChoice } from '../model/cargaAsistenteTypes';
import { applyCargaAsistenteActions } from '../utils/applyCargaAsistenteActions';
import { extractShowConsultaPayload, type ShowConsultaPayload } from '../utils/formatShowConsulta';
import { isPendingChoiceReply } from '../utils/isPendingChoiceReply';
import { CargaAsistenteConsultaTable } from './CargaAsistenteConsultaTable';
import type { CargaAsistenteIaPanelProps } from './CargaAsistenteIaPanel';

type ConsultaEntry = {
  id: string;
  payload: ShowConsultaPayload;
};

function createMessageId(): string {
  return `carga-asistente-sdk-${Date.now()}-${Math.random().toString(36).slice(2, 8)}`;
}

function resolveErrorMessage(
  error: unknown,
  translate: (key: string) => string,
): string {
  if (
    error instanceof ApiClientError
    && (
      error.respuestaKey.startsWith('pedidos.carga.asistente.')
      || error.respuestaKey.startsWith('chatAssistant.')
    )
  ) {
    return translate(error.respuestaKey);
  }

  return translate('pedidos.carga.asistente.errorGeneric');
}

function mapPendingChoice(
  pendingChoice: CargaAsistentePendingChoice,
): PendingChoice | null {
  if (!pendingChoice || !Array.isArray(pendingChoice.options)) {
    return null;
  }

  return {
    kind: pendingChoice.kind,
    options: pendingChoice.options.map((option) => ({
      id: option.n,
      label: option.label,
      code: option.code,
    })),
    deferred: [],
  };
}

export function CargaAsistenteIaSdkPanel(props: CargaAsistenteIaPanelProps) {
  const { t } = useTranslation();
  const navigate = useNavigate();
  const {
    operationalConfigurations,
    selectedCredentialId,
    selectCredential,
  } = useCargaAsistenteLlmCredential();
  const [threadMessages, setThreadMessages] = useState<SmartCaptureThreadMessage[]>([]);
  const [pendingChoice, setPendingChoice] = useState<CargaAsistentePendingChoice>(null);
  const [consultas, setConsultas] = useState<ConsultaEntry[]>([]);

  const credentials: SmartCaptureCredential[] = operationalConfigurations.map((configuration) => ({
    id: configuration.credentialId,
    nombre: configuration.displayName,
    enabled: configuration.isEnabled,
    supportsVision: configuration.supportsVision,
  }));

  const appendAssistantResponse = useCallback(
    (replyText: string, actions: Parameters<typeof applyCargaAsistenteActions>[0]) => {
      setThreadMessages((current) => [
        ...current,
        { role: 'assistant', text: replyText || t('pedidos.carga.asistente.emptyHint') },
      ]);

      const consulta = extractShowConsultaPayload(actions);
      if (consulta) {
        setConsultas((current) => [
          ...current,
          { id: createMessageId(), payload: consulta },
        ]);
      }
    },
    [t],
  );

  const applyActions = useCallback(
    async (actions: Parameters<typeof applyCargaAsistenteActions>[0]) => {
      await applyCargaAsistenteActions(actions, {
        selectCliente: props.onSelectCliente,
        clearDraft: props.onClearDraft,
        addRenglon: props.onAddRenglon,
        updateRenglon: props.onUpdateRenglon,
        removeRenglon: props.onRemoveRenglon,
        updateCabeceraField: props.onUpdateCabeceraField,
        patchCabeceraFields: props.onPatchCabeceraFields,
        grabarPedido: props.onGrabarPedido,
        grabarPresupuesto: props.onGrabarPresupuesto,
        applyImageExtract: props.onApplyImageExtract,
      });
    },
    [
      props.onAddRenglon,
      props.onApplyImageExtract,
      props.onClearDraft,
      props.onGrabarPedido,
      props.onGrabarPresupuesto,
      props.onPatchCabeceraFields,
      props.onRemoveRenglon,
      props.onSelectCliente,
      props.onUpdateCabeceraField,
      props.onUpdateRenglon,
    ],
  );

  const handleSend = useCallback(async (payload: SmartCaptureSendPayload) => {
    const message = payload.message.trim();
    const isChoiceReply = isPendingChoiceReply(message, pendingChoice);
    const pendingToSend = isChoiceReply ? pendingChoice : null;

    try {
      const resultado = await postCargaAsistenteTurn({
        message,
        modality: payload.modality,
        draftContext: props.buildDraftContext(),
        pendingChoice: pendingToSend ?? undefined,
        images: payload.images.length > 0 ? payload.images : undefined,
        credentialId: payload.credentialId,
      });

      if (resultado.configurationRequired) {
        setThreadMessages((current) => [
          ...current,
          { role: 'assistant', text: t('pedidos.carga.asistente.configurationRequired') },
        ]);
        setPendingChoice(null);
        return;
      }

      appendAssistantResponse(resultado.replyText, resultado.actions);
      setPendingChoice(resultado.pendingChoice ?? null);
      await applyActions(resultado.actions ?? []);
    } catch (error) {
      setThreadMessages((current) => [
        ...current,
        { role: 'assistant', text: resolveErrorMessage(error, t) },
      ]);
    }
  }, [
    appendAssistantResponse,
    applyActions,
    pendingChoice,
    props,
    t,
  ]);

  const handlePendingChoice = useCallback(
    async (oneBasedIndex: number) => {
      const choice = pendingChoice?.options?.[oneBasedIndex - 1];
      if (!choice) {
        return;
      }

      await handleSend({
        message: String(choice.n),
        modality: 'texto',
        images: [],
        credentialId: selectedCredentialId,
      });
    },
    [handleSend, pendingChoice, selectedCredentialId],
  );

  return (
    <div data-testid="cargaAsistenteIaPanel">
      <SmartCapturePanel
        enabled
        credentials={credentials}
        activeCredentialId={selectedCredentialId}
        onActiveCredentialChange={selectCredential}
        onOpenPreferences={() => navigate('/preferences')}
        onSend={handleSend}
        threadMessages={threadMessages}
        pendingChoice={mapPendingChoice(pendingChoice)}
        onSelectPendingOption={handlePendingChoice}
        onDiscardThread={() => {
          setThreadMessages([]);
          setPendingChoice(null);
          setConsultas([]);
        }}
        t={t}
      />
      {consultas.map((consulta) => (
        <CargaAsistenteConsultaTable key={consulta.id} payload={consulta.payload} />
      ))}
    </div>
  );
}

/*
import { useCallback, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useTranslation } from 'react-i18next';
import {
  SmartCapturePanel,
  type PendingChoice,
  type SmartCaptureCredential,
  type SmartCaptureSendPayload,
  type SmartCaptureThreadMessage,
} from '@paqsuite/react-core';
import { ApiClientError } from '../../../../shared/http/client';
import { postCargaAsistenteTurn } from '../api/postCargaAsistenteTurn';
import { useCargaAsistenteLlmCredential } from '../hooks/useCargaAsistenteLlmCredential';
import type {
  CargaAsistentePendingChoice,
} from '../model/cargaAsistenteTypes';
import {
  applyCargaAsistenteActions,
  type CargaAsistenteAddRenglonPayload,
  type CargaAsistenteUpdateRenglonPayload,
} from '../utils/applyCargaAsistenteActions';
import { extractShowConsultaPayload, type ShowConsultaPayload } from '../utils/formatShowConsulta';
import { isPendingChoiceReply } from '../utils/isPendingChoiceReply';
import { CargaAsistenteConsultaTable } from './CargaAsistenteConsultaTable';
import type { CargaAsistenteIaPanelProps } from './CargaAsistenteIaPanel';

type ConsultaEntry = {
  id: string;
  payload: ShowConsultaPayload;
};

function createMessageId(): string {
  return `carga-asistente-sdk-${Date.now()}-${Math.random().toString(36).slice(2, 8)}`;
}

function resolveErrorMessage(
  error: unknown,
  translate: (key: string) => string,
): string {
  if (
    error instanceof ApiClientError
    && (
      error.respuestaKey.startsWith('pedidos.carga.asistente.')
      || error.respuestaKey.startsWith('chatAssistant.')
    )
  ) {
    return translate(error.respuestaKey);
  }

  return translate('pedidos.carga.asistente.errorGeneric');
}

function mapPendingChoice(
  pendingChoice: CargaAsistentePendingChoice,
): PendingChoice | null {
  if (!pendingChoice || !Array.isArray(pendingChoice.options)) {
    return null;
  }

  return {
    kind: pendingChoice.kind,
    options: pendingChoice.options.map((option) => ({
      id: option.n,
      label: option.label,
      code: option.code,
    })),
    deferred: [],
  };
}

export function CargaAsistenteIaSdkPanel(props: CargaAsistenteIaPanelProps) {
  const { t } = useTranslation();
  const navigate = useNavigate();
  const {
    operationalConfigurations,
    selectedCredentialId,
    selectCredential,
  } = useCargaAsistenteLlmCredential();
  const [threadMessages, setThreadMessages] = useState<SmartCaptureThreadMessage[]>([]);
  const [pendingChoice, setPendingChoice] = useState<CargaAsistentePendingChoice>(null);
  const [consultas, setConsultas] = useState<ConsultaEntry[]>([]);

  const credentials: SmartCaptureCredential[] = operationalConfigurations.map((configuration) => ({
    id: configuration.credentialId,
    nombre: configuration.displayName,
    enabled: configuration.isEnabled,
    supportsVision: configuration.supportsVision,
  }));

  const appendAssistantResponse = useCallback(
    (replyText: string, actions: Parameters<typeof applyCargaAsistenteActions>[0]) => {
      setThreadMessages((current) => [
        ...current,
        { role: 'assistant', text: replyText || t('pedidos.carga.asistente.emptyHint') },
      ]);

      const consulta = extractShowConsultaPayload(actions);
      if (consulta) {
        setConsultas((current) => [
          ...current,
          { id: createMessageId(), payload: consulta },
        ]);
      }
    },
    [t],
  );

  const applyActions = useCallback(
    async (actions: Parameters<typeof applyCargaAsistenteActions>[0]) => {
      await applyCargaAsistenteActions(actions, {
        selectCliente: props.onSelectCliente,
        clearDraft: props.onClearDraft,
        addRenglon: props.onAddRenglon,
        updateRenglon: props.onUpdateRenglon,
        removeRenglon: props.onRemoveRenglon,
        updateCabeceraField: props.onUpdateCabeceraField,
        patchCabeceraFields: props.onPatchCabeceraFields,
        grabarPedido: props.onGrabarPedido,
        grabarPresupuesto: props.onGrabarPresupuesto,
        applyImageExtract: props.onApplyImageExtract,
      });
    },
    [
      props.onAddRenglon,
      props.onApplyImageExtract,
      props.onClearDraft,
      props.onGrabarPedido,
      props.onGrabarPresupuesto,
      props.onPatchCabeceraFields,
      props.onRemoveRenglon,
      props.onSelectCliente,
      props.onUpdateCabeceraField,
      props.onUpdateRenglon,
    ],
  );

  const handleSend = useCallback(async (payload: SmartCaptureSendPayload) => {
    const message = payload.message.trim();
    const isChoiceReply = isPendingChoiceReply(message, pendingChoice);
    const pendingToSend = isChoiceReply ? pendingChoice : null;

    try {
      const resultado = await postCargaAsistenteTurn({
        message,
        modality: payload.modality,
        draftContext: props.buildDraftContext(),
        pendingChoice: pendingToSend ?? undefined,
        images: payload.images.length > 0 ? payload.images : undefined,
        credentialId: payload.credentialId,
      });

      if (resultado.configurationRequired) {
        setThreadMessages((current) => [
          ...current,
          { role: 'assistant', text: t('pedidos.carga.asistente.configurationRequired') },
        ]);
        setPendingChoice(null);
        return;
      }

      appendAssistantResponse(resultado.replyText, resultado.actions);
      setPendingChoice(resultado.pendingChoice ?? null);
      await applyActions(resultado.actions ?? []);
    } catch (error) {
      setThreadMessages((current) => [
        ...current,
        { role: 'assistant', text: resolveErrorMessage(error, t) },
      ]);
    }
  }, [
    appendAssistantResponse,
    applyActions,
    pendingChoice,
    props,
    t,
  ]);

  const handlePendingChoice = useCallback(
    async (oneBasedIndex: number) => {
      const choice = pendingChoice?.options?.[oneBasedIndex - 1];
      if (!choice) {
        return;
      }

      await handleSend({
        message: String(choice.n),
        modality: 'texto',
        images: [],
        credentialId: selectedCredentialId,
      });
    },
    [handleSend, pendingChoice, selectedCredentialId],
  );

  return (
    <div data-testid="cargaAsistenteIaPanel">
      <SmartCapturePanel
        enabled
        credentials={credentials}
        activeCredentialId={selectedCredentialId}
        onActiveCredentialChange={selectCredential}
        onOpenPreferences={() => navigate('/preferences')}
        onSend={handleSend}
        threadMessages={threadMessages}
        pendingChoice={mapPendingChoice(pendingChoice)}
        onSelectPendingOption={handlePendingChoice}
        onDiscardThread={() => {
          setThreadMessages([]);
          setPendingChoice(null);
          setConsultas([]);
        }}
        t={t}
      />
      {consultas.map((consulta) => (
        <CargaAsistenteConsultaTable key={consulta.id} payload={consulta.payload} />
      ))}
    </div>
  );
}

export type {
  CargaAsistenteAddRenglonPayload,
  CargaAsistenteUpdateRenglonPayload,
};
*/
