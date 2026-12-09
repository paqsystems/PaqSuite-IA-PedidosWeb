import { useRef, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useTranslation } from 'react-i18next';
import { AuthLoginLayout } from '@paqsuite/react-core';
import Button from 'devextreme-react/button';
import TextBox from 'devextreme-react/text-box';
import { ApiClientError } from '../../shared/http/client';
import { useAuth } from './AuthProvider';
import { changePasswordRequest } from './changePasswordApi';
import {
  validateChangePasswordForm,
  type ChangePasswordFormValues,
} from './changePasswordForm';
import { updateStoredSessionContext } from './authStorage';
import { getAuthenticatedHomePath } from '../mobile/mobileNavigation';
import './ChangePasswordPage.css';

type ChangePasswordPageProps = {
  forceFirstLogin?: boolean;
};

export function ChangePasswordPage({ forceFirstLogin = false }: ChangePasswordPageProps) {
  const navigate = useNavigate();
  const { t } = useTranslation();
  const { sessionContext, setSessionContext } = useAuth();
  const formRef = useRef<HTMLFormElement | null>(null);
  const [values, setValues] = useState<ChangePasswordFormValues>({
    currentPassword: '',
    newPassword: '',
    newPasswordConfirmation: '',
  });
  const [fieldErrors, setFieldErrors] = useState<ReturnType<typeof validateChangePasswordForm>>({});
  const [formError, setFormError] = useState<string | null>(null);
  const [isSubmitting, setIsSubmitting] = useState(false);

  const isFirstLoginGate = forceFirstLogin || sessionContext?.firstLogin === true;

  function resolveErrorMessage(errorKey: string): string {
    const translated = t(errorKey);

    if (translated !== errorKey) {
      return translated;
    }

    return t('changePassword.error.generic');
  }

  function updateField(fieldName: keyof ChangePasswordFormValues, fieldValue: string) {
    setValues((previousValues) => ({
      ...previousValues,
      [fieldName]: fieldValue,
    }));
    setFieldErrors({});
    setFormError(null);
  }

  async function handleSubmit(event: React.FormEvent<HTMLFormElement>) {
    event.preventDefault();

    const validationErrors = validateChangePasswordForm(values);
    setFieldErrors(validationErrors);

    if (Object.keys(validationErrors).length > 0) {
      return;
    }

    setIsSubmitting(true);
    setFormError(null);

    try {
      const envelope = await changePasswordRequest(values);
      setSessionContext(envelope.resultado);
      updateStoredSessionContext(envelope.resultado);
      navigate(getAuthenticatedHomePath(), { replace: true });
    } catch (error) {
      if (error instanceof ApiClientError) {
        if (error.status === 401) {
          navigate('/login', { replace: true });
          return;
        }

        setFormError(resolveErrorMessage(error.respuestaKey));
      } else {
        setFormError(t('changePassword.error.generic'));
      }
    } finally {
      setIsSubmitting(false);
    }
  }

  function handleClose() {
    if (isFirstLoginGate || isSubmitting) {
      return;
    }

    navigate(getAuthenticatedHomePath(), { replace: true });
  }

  return (
    <AuthLoginLayout
      pageTestId="changePasswordModal"
      showLogo={false}
      hero={{
        productTitle: t('login.title'),
        headline: t('login.heroHeadline'),
        productTagline: t('login.subtitle'),
        companyLogoUrl: null,
      }}
      badge="PaqSystems® · Primero el problema. Después la herramienta."
      cardTitle={t('changePassword.title')}
      cardHint={t('changePassword.hint')}
    >
        {isFirstLoginGate ? (
          <p className="changePasswordMessage changePasswordMessage--gate" data-testid="first-login-gate">
            {t('changePassword.firstLoginGate')}
          </p>
        ) : null}

        <form
          ref={formRef}
          className="changePasswordForm"
          data-testid="change-password-form"
          onSubmit={handleSubmit}
        >
          <label className="changePasswordField">
            <span className="changePasswordField__label">{t('changePassword.current')}</span>
            <TextBox
              className="changePasswordField__control"
              mode="password"
              value={values.currentPassword}
              stylingMode="outlined"
              inputAttr={{
                name: 'currentPassword',
                autoComplete: 'current-password',
                'aria-label': t('changePassword.current'),
                placeholder: t('changePassword.current'),
                'data-testid': 'changePasswordCurrent',
              }}
              onValueChanged={(event) => updateField('currentPassword', String(event.value ?? ''))}
            />
            {fieldErrors.currentPassword ? (
              <p className="changePasswordMessage changePasswordMessage--error" data-testid="changePasswordError">
                {resolveErrorMessage(fieldErrors.currentPassword)}
              </p>
            ) : null}
          </label>

          <label className="changePasswordField">
            <span className="changePasswordField__label">{t('changePassword.new')}</span>
            <TextBox
              className="changePasswordField__control"
              mode="password"
              value={values.newPassword}
              stylingMode="outlined"
              inputAttr={{
                name: 'newPassword',
                autoComplete: 'new-password',
                'aria-label': t('changePassword.new'),
                placeholder: t('changePassword.new'),
                'data-testid': 'changePasswordNew',
              }}
              onValueChanged={(event) => updateField('newPassword', String(event.value ?? ''))}
            />
            {fieldErrors.newPassword ? (
              <p className="changePasswordMessage changePasswordMessage--error" data-testid="changePasswordError">
                {resolveErrorMessage(fieldErrors.newPassword)}
              </p>
            ) : null}
          </label>

          <label className="changePasswordField">
            <span className="changePasswordField__label">{t('changePassword.confirm')}</span>
            <TextBox
              className="changePasswordField__control"
              mode="password"
              value={values.newPasswordConfirmation}
              stylingMode="outlined"
              inputAttr={{
                name: 'newPasswordConfirmation',
                autoComplete: 'new-password',
                'aria-label': t('changePassword.confirm'),
                placeholder: t('changePassword.confirm'),
                'data-testid': 'changePasswordConfirm',
              }}
              onValueChanged={(event) => updateField('newPasswordConfirmation', String(event.value ?? ''))}
            />
            {fieldErrors.newPasswordConfirmation ? (
              <p className="changePasswordMessage changePasswordMessage--error" data-testid="changePasswordError">
                {resolveErrorMessage(fieldErrors.newPasswordConfirmation)}
              </p>
            ) : null}
          </label>

          {formError ? (
            <p className="changePasswordMessage changePasswordMessage--error" data-testid="changePasswordError">
              {formError}
            </p>
          ) : null}

          <div className="changePasswordActions">
            {!isFirstLoginGate ? (
              <Button
                stylingMode="outlined"
                text={t('changePassword.cancel')}
                disabled={isSubmitting}
                elementAttr={{ 'data-testid': 'changePasswordCancel' }}
                onClick={handleClose}
              />
            ) : null}
            <Button
              type="default"
              stylingMode="contained"
              text={isSubmitting ? t('changePassword.saving') : t('changePassword.submit')}
              disabled={isSubmitting}
              elementAttr={{ 'data-testid': 'changePasswordSubmit' }}
              onClick={() => {
                formRef.current?.requestSubmit();
              }}
            />
          </div>
        </form>
    </AuthLoginLayout>
  );
}