import { useEffect, useMemo, useState } from 'react';
import { useTranslation } from 'react-i18next';
import Button from 'devextreme-react/button';
import Popup from 'devextreme-react/popup';
import TextBox from 'devextreme-react/text-box';
import { ApiClientError } from '../../shared/http/client';
import {
  getApiBaseUrlOverride,
  getBuiltinNativeApiBaseUrl,
  normalizeApiBaseUrl,
  setApiBaseUrlOverride,
  setEphemeralTenantForApi,
} from '../../shared/mobile/mobileRuntime';
import { isValidTenantSlug, normalizeTenant } from '../../shared/mobile/normalizeTenant';
import { healthCheckRequest } from './mobileHealthApi';
import './mobileConfigPopup.css';

type MobileConfigPopupProps = {
  isOpen: boolean;
  onClose: () => void;
  tenantForHealthCheck?: string;
};

export function MobileConfigPopup({ isOpen, onClose, tenantForHealthCheck }: MobileConfigPopupProps) {
  const { t } = useTranslation();
  const builtinApiUrl = useMemo(() => getBuiltinNativeApiBaseUrl(), []);
  const [apiBaseUrl, setApiBaseUrl] = useState('');
  /** true = sin override en Preferences; el TextBox muestra la URL embebida del APK. */
  const [usesBuiltinUrl, setUsesBuiltinUrl] = useState(true);
  const [testMessageKey, setTestMessageKey] = useState<string | null>(null);
  const [isTesting, setIsTesting] = useState(false);
  const [isSaving, setIsSaving] = useState(false);

  useEffect(() => {
    if (!isOpen) {
      return;
    }

    let isCancelled = false;

    async function loadOverride() {
      const override = await getApiBaseUrlOverride();
      if (!isCancelled) {
        if (override.trim().length > 0) {
          setApiBaseUrl(override);
          setUsesBuiltinUrl(false);
        } else {
          setApiBaseUrl(builtinApiUrl);
          setUsesBuiltinUrl(true);
        }
        setTestMessageKey(null);
      }
    }

    void loadOverride();

    return () => {
      isCancelled = true;
    };
  }, [isOpen, builtinApiUrl]);

  async function persistApiUrlFromField(): Promise<void> {
    const normalized = normalizeApiBaseUrl(apiBaseUrl);
    if (usesBuiltinUrl || normalized === builtinApiUrl) {
      await setApiBaseUrlOverride('');
      setApiBaseUrl(builtinApiUrl);
      setUsesBuiltinUrl(true);
      return;
    }

    await setApiBaseUrlOverride(normalized);
    setUsesBuiltinUrl(false);
  }

  async function handleSave() {
    setIsSaving(true);
    setTestMessageKey(null);

    try {
      await persistApiUrlFromField();
      setTestMessageKey('mobile.config.saved');
      onClose();
    } finally {
      setIsSaving(false);
    }
  }

  async function handleRestoreBuiltin() {
    setIsSaving(true);
    setTestMessageKey(null);

    try {
      await setApiBaseUrlOverride('');
      setApiBaseUrl(builtinApiUrl);
      setUsesBuiltinUrl(true);
      setTestMessageKey('mobile.config.restoredBuiltin');
    } finally {
      setIsSaving(false);
    }
  }

  async function handleTestConnection() {
    setIsTesting(true);
    setTestMessageKey(null);

    try {
      if (tenantForHealthCheck) {
        const normalizedTenant = normalizeTenant(tenantForHealthCheck);

        if (!isValidTenantSlug(normalizedTenant)) {
          setTestMessageKey('tenant.invalid');
          return;
        }

        setEphemeralTenantForApi(normalizedTenant);
      }

      await persistApiUrlFromField();

      await healthCheckRequest();
      setTestMessageKey('mobile.config.testOk');
    } catch (error) {
      if (error instanceof ApiClientError) {
        setTestMessageKey(error.respuestaKey === 'tenant.invalid' ? 'tenant.invalid' : 'mobile.config.testFailed');
      } else {
        setTestMessageKey('mobile.config.testFailed');
      }
    } finally {
      setIsTesting(false);
    }
  }

  return (
    <Popup
      visible={isOpen}
      onHiding={onClose}
      showTitle
      title={t('mobile.config.title')}
      width={360}
      height="auto"
      dragEnabled={false}
      hideOnOutsideClick
    >
      <div className="mobileConfigPopup">
        <label className="mobileConfigPopup__field">
          <span className="mobileConfigPopup__label">{t('mobile.config.apiUrl')}</span>
          <TextBox
            value={apiBaseUrl}
            stylingMode="outlined"
            inputAttr={{
              'data-testid': 'mobileConfigApiUrl',
              placeholder: t('mobile.config.apiUrlPlaceholder', { url: builtinApiUrl }),
            }}
            onValueChanged={(event) => {
              const next = String(event.value ?? '');
              setApiBaseUrl(next);
              setUsesBuiltinUrl(normalizeApiBaseUrl(next) === builtinApiUrl);
            }}
          />
          {usesBuiltinUrl ? (
            <span className="mobileConfigPopup__hint" data-testid="mobileConfigBuiltinHint">
              {t('mobile.config.usingBuiltin', { url: builtinApiUrl })}
            </span>
          ) : null}
        </label>

        {testMessageKey !== null && (
          <p className="mobileConfigPopup__message" data-testid="mobileConfigTestResult">
            {t(testMessageKey)}
          </p>
        )}

        <div className="mobileConfigPopup__actions">
          <Button
            text={t('mobile.config.testConnection')}
            stylingMode="outlined"
            disabled={isTesting}
            elementAttr={{ 'data-testid': 'mobileConfigTestConnection' }}
            onClick={() => {
              void handleTestConnection();
            }}
          />
          <Button
            text={t('mobile.config.restoreBuiltin')}
            stylingMode="text"
            disabled={isSaving || usesBuiltinUrl}
            elementAttr={{ 'data-testid': 'mobileConfigRestoreBuiltin' }}
            onClick={() => {
              void handleRestoreBuiltin();
            }}
          />
          <Button
            text={t('mobile.config.save')}
            type="default"
            disabled={isSaving}
            elementAttr={{ 'data-testid': 'mobileConfigSave' }}
            onClick={() => {
              void handleSave();
            }}
          />
        </div>
      </div>
    </Popup>
  );
}