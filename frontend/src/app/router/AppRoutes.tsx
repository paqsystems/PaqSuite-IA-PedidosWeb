import { Navigate, useLocation } from 'react-router-dom';
import { useTranslation } from 'react-i18next';
import { useAuth } from '../../features/auth/AuthProvider';
import { LoginPage } from '../../features/auth/LoginPage';
import { getAuthenticatedHomePath } from '../../features/mobile/mobileNavigation';

export function LoginRoute() {
  const { t } = useTranslation();
  const { isAuthenticated, isBootstrapping, sessionContext, setSessionContext } = useAuth();
  const homePath = getAuthenticatedHomePath();

  if (isBootstrapping) {
    return (
      <main>
        <p data-testid="auth-bootstrapping">{t('auth.bootstrapping')}</p>
      </main>
    );
  }

  if (isAuthenticated) {
    if (sessionContext?.firstLogin) {
      return <Navigate to="/change-password" replace />;
    }

    return <Navigate to={homePath} replace />;
  }

  return (
    <LoginPage
      onLoginSuccess={(nextSessionContext) => {
        setSessionContext(nextSessionContext);
      }}
    />
  );
}

export function RootRedirect() {
  const location = useLocation();
  const { t } = useTranslation();
  const { isAuthenticated, isBootstrapping, sessionContext } = useAuth();
  const homePath = getAuthenticatedHomePath();

  if (isBootstrapping) {
    return (
      <main>
        <p data-testid="auth-bootstrapping">{t('auth.bootstrapping')}</p>
      </main>
    );
  }

  if (!isAuthenticated) {
    return <Navigate to={{ pathname: '/login', search: location.search }} replace />;
  }

  if (sessionContext?.firstLogin) {
    return <Navigate to="/change-password" replace />;
  }

  return <Navigate to={homePath} replace />;
}