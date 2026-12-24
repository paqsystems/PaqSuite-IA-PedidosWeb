import { useEffect, useState } from 'react';
import { Link, useNavigate, useSearchParams } from 'react-router-dom';
import { useTranslation } from 'react-i18next';
import { AuthLoginLayout } from '@paqsuite/react-core';
import Button from 'devextreme-react/button';
import CheckBox from 'devextreme-react/check-box';
import TextBox from 'devextreme-react/text-box';
import { appVersion } from '../../shared/config/appVersion';
import { resolveAuthClienteLogoUrl } from './authClienteLogo';
import { ApiClientError } from '../../shared/http/client';
import { isNativeApp } from '../../shared/platform/isNativeApp';
import {
  commitTenantAfterSuccessfulLogin,
  getLastTenantForLogin,
  setActiveTenant,
  setEphemeralTenantForApi,
} from '../../shared/mobile/mobileRuntime';
import { isValidTenantSlug, normalizeTenant } from '../../shared/mobile/normalizeTenant';
import { getAuthenticatedHomePath } from '../mobile/mobileNavigation';
import { MobileConfigButton } from '../mobile/MobileConfigButton';
import { LocaleSelector } from '../i18n/components/LocaleSelector';
import { useCurrentLocale } from '../i18n/hooks/useCurrentLocale';
import { loginRequest } from './authApi';
import { persistAuthSession } from './authStorage';
import { useAuth } from './AuthProvider';
import type { SessionContext } from './types';
import { clearClientesCache } from '../pedidos/api/comprobanteApi';
import './LoginPage.css';

const rememberUserKey = 'paq.login.rememberUser';

function readRememberedUser(): string {
  if (typeof localStorage === 'undefined') {
    return '';
  }
  return localStorage.getItem(rememberUserKey) ?? '';
}

function readLoginCliente(): string {
  if (typeof sessionStorage === 'undefined') {
    return '';
  }
  return (sessionStorage.getItem('paqCliente') ?? '').trim();
}

type LoginPageProps = {
  onLoginSuccess: (sessionContext: SessionContext) => void;
};

export function LoginPage({ onLoginSuccess }: LoginPageProps) {
  const navigate = useNavigate();
  const [searchParams, setSearchParams] = useSearchParams();
  const { t } = useTranslation();
  const { expiredReasonKey, clearExpiredReason } = useAuth();
  const { currentLocale, changeLocale } = useCurrentLocale();
  const nativeApp = isNativeApp();
  const [tenant, setTenant] = useState('');
  const [codigo, setCodigo] = useState(readRememberedUser);
  const [rememberMe, setRememberMe] = useState(() => readRememberedUser().length > 0);
  const [password, setPassword] = useState('');
  const loginCliente = readLoginCliente();
  const [showPassword, setShowPassword] = useState(false);
  const [errorKey, setErrorKey] = useState<string | null>(null);
  const [noticeKey, setNoticeKey] = useState<string | null>(null);
  const [isSubmitting, setIsSubmitting] = useState(false);

  useEffect(() => {
    if (!nativeApp) {
      return;
    }

    let isCancelled = false;

    async function preloadTenant() {
      const lastTenant = await getLastTenantForLogin();
      if (!isCancelled) {
        setTenant(lastTenant);
      }
    }

    void preloadTenant();

    return () => {
      isCancelled = true;
    };
  }, [nativeApp]);

  useEffect(() => {
    if (expiredReasonKey) {
      setErrorKey(expiredReasonKey);
      clearExpiredReason();
    }
  }, [clearExpiredReason, expiredReasonKey]);

  useEffect(() => {
    if (nativeApp || !loginCliente) {
      return;
    }
    void setActiveTenant(normalizeTenant(loginCliente));
  }, [loginCliente, nativeApp]);

  useEffect(() => {
    if (searchParams.get('notice') === 'passwordResetSuccess') {
      setNoticeKey('auth.passwordResetSuccess');
      setSearchParams({}, { replace: true });
    }
  }, [searchParams, setSearchParams]);

  async function handleSubmit(event: React.FormEvent<HTMLFormElement>) {
    event.preventDefault();
    setErrorKey(null);
    setNoticeKey(null);

    if (nativeApp) {
      const normalizedTenant = normalizeTenant(tenant);

      if (!isValidTenantSlug(normalizedTenant)) {
        setErrorKey('tenant.invalid');
        return;
      }

      setEphemeralTenantForApi(normalizedTenant);
    }

    setIsSubmitting(true);

    try {
      const envelope = await loginRequest({ codigo, password });
      const { token, ...sessionContext } = envelope.resultado;

      if (rememberMe) {
        localStorage.setItem(rememberUserKey, codigo);
      } else {
        localStorage.removeItem(rememberUserKey);
      }

      clearClientesCache();
      await persistAuthSession(token, envelope.resultado);

      if (nativeApp) {
        await commitTenantAfterSuccessfulLogin(normalizeTenant(tenant));
      }

      onLoginSuccess(envelope.resultado);

      if (sessionContext.firstLogin) {
        navigate('/change-password', { replace: true });
        return;
      }

      navigate(getAuthenticatedHomePath(), { replace: true });
    } catch (error) {
      if (error instanceof ApiClientError) {
        setErrorKey(error.respuestaKey);
      } else {
        setErrorKey('auth.invalidCredentials');
      }
    } finally {
      setIsSubmitting(false);
    }
  }

  return (
    <AuthLoginLayout
      hero={{
        productTitle: t('login.title'),
        headline: t('login.heroHeadline'),
        productTagline: t('login.subtitle'),
        companyLogoUrl: resolveAuthClienteLogoUrl(),
      }}
      badge="PaqSystems® · Primero el problema. Después la herramienta."
      cardTitle={t('login.welcome')}
      contextNote={
        loginCliente && !nativeApp ? (
          <span className="loginCompany" data-testid="loginCompany">
            <svg className="loginCompany__icon" viewBox="0 0 24 24" aria-hidden="true">
              <path
                fill="currentColor"
                d="M12 3.2 3 10.2V21h6.2v-6.2h5.6V21H21V10.2L12 3.2Zm0 2.3 6.2 4.8V19h-2.4v-6.2H8.2V19H5.8v-8.7L12 5.5Z"
              />
            </svg>
            <span>{t('login.company', { code: loginCliente.toUpperCase() })}</span>
          </span>
        ) : null
      }
      toolbar={
        <>
          <LocaleSelector
            compact
            testId="localeSelectorLogin"
            value={currentLocale}
            onChange={(locale) => {
              void changeLocale(locale);
            }}
          />
          {nativeApp ? <MobileConfigButton tenantForHealthCheck={tenant} /> : null}
        </>
      }
      footer={<span data-testid="loginVersion">{`v${appVersion.replace(/^v/i, '')}`}</span>}
    >
      <div className="loginCard">
        {noticeKey === 'auth.passwordResetSuccess' && (
          <p className="loginMessage loginMessage--success" data-testid="auth-notice-password-reset-success">
            {t('auth.passwordResetSuccess')}
          </p>
        )}
        {errorKey === 'auth.invalidCredentials' && (
          <p className="loginMessage loginMessage--error" data-testid="auth-error-generic">
            {t('auth.invalidCredentials')}
          </p>
        )}
        {errorKey === 'auth.unauthenticated' && (
          <p className="loginMessage loginMessage--error" data-testid="auth-error-session-expired">
            {t('auth.unauthenticated')}
          </p>
        )}
        {errorKey === 'auth.noCommercialProfile' && (
          <p className="loginMessage loginMessage--error" data-testid="auth-error-no-commercial-profile">
            {t('auth.noCommercialProfile')}
          </p>
        )}
        {errorKey === 'auth.noPermission' && (
          <p className="loginMessage loginMessage--error" data-testid="auth-error-no-permission">
            {t('auth.noPermission')}
          </p>
        )}
        {errorKey === 'tenant.invalid' && (
          <p className="loginMessage loginMessage--error" data-testid="auth-error-tenant">
            {t('tenant.invalid')}
          </p>
        )}

        <form className="loginForm" data-testid="login-form" onSubmit={handleSubmit}>
          {nativeApp && (
            <label className="loginField">
              <span className="loginField__label">{t('login.tenant')}</span>
              <TextBox
                className="loginField__input"
                value={tenant}
                stylingMode="outlined"
                inputAttr={{
                  name: 'tenant',
                  autoComplete: 'organization',
                  placeholder: t('login.tenantPlaceholder'),
                  'data-testid': 'loginTenant',
                }}
                onValueChanged={(event) => {
                  setTenant(String(event.value ?? ''));
                }}
              />
            </label>
          )}
          <label className="loginField">
            <span className="loginField__label">{t('login.username')}</span>
            <TextBox
              className="loginField__input"
              value={codigo}
              stylingMode="outlined"
              inputAttr={{
                name: 'codigo',
                autoComplete: 'username',
                placeholder: t('login.username'),
                'data-testid': 'loginUsername',
              }}
              onValueChanged={(event) => {
                setCodigo(String(event.value ?? ''));
              }}
            />
          </label>
          <label className="loginField">
            <span className="loginField__label">{t('login.password')}</span>
            <TextBox
              className="loginField__input"
              value={password}
              mode={showPassword ? 'text' : 'password'}
              stylingMode="outlined"
              buttons={[
                {
                  name: 'passwordVisibility',
                  location: 'after',
                  options: {
                    visible: true,
                    icon: showPassword ? 'eyeclose' : 'eyeopen',
                    stylingMode: 'text',
                    elementAttr: {
                      'aria-label': showPassword ? t('login.hidePassword') : t('login.showPassword'),
                      'data-testid': 'loginPasswordToggle',
                    },
                    hint: showPassword ? t('login.hidePassword') : t('login.showPassword'),
                    onClick: () => setShowPassword((visible) => !visible),
                  },
                },
              ]}
              inputAttr={{
                name: 'password',
                autoComplete: 'current-password',
                placeholder: t('login.password'),
                'data-testid': 'loginPassword',
              }}
              onValueChanged={(event) => {
                setPassword(String(event.value ?? ''));
              }}
            />
          </label>
          {!nativeApp ? (
            <div className="loginForm__aux">
              <CheckBox
                value={rememberMe}
                text={t('login.rememberMe')}
                elementAttr={{ 'data-testid': 'loginRemember' }}
                onValueChanged={(event) => {
                  const nextValue = Boolean(event.value);
                  setRememberMe(nextValue);
                  if (!nextValue) {
                    localStorage.removeItem(rememberUserKey);
                  }
                }}
              />
              <Link className="loginCard__link" to="/forgot-password" data-testid="login-forgot-password">
                {t('login.forgotPasswordLink')}
              </Link>
            </div>
          ) : null}
          <Button
            className="loginForm__submit"
            width="100%"
            type="default"
            stylingMode="contained"
            useSubmitBehavior
            disabled={isSubmitting}
            text={isSubmitting ? t('login.loading') : t('login.submit')}
            elementAttr={{ 'data-testid': 'login-submit' }}
          />
        </form>
      </div>
    </AuthLoginLayout>
  );
}
