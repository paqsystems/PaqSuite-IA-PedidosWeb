import { BrowserRouter, Route, Routes } from 'react-router-dom';
import { AuthProvider } from '../features/auth/AuthProvider';
import { SessionLifecycleManager } from '../features/auth/SessionLifecycleManager';
import { ForgotPasswordPage } from '../features/auth/ForgotPasswordPage';
import { ResetPasswordPage } from '../features/auth/ResetPasswordPage';
import { LocaleProvider } from '../features/i18n/LocaleProvider';
import { ThemeProvider } from '../features/theme/ThemeProvider';
import { LoginRoute, RootRedirect } from './router/AppRoutes';
import { protectedRouteElements } from './router/protectedRoutes';

export function App() {
  return (
    <AuthProvider>
      <SessionLifecycleManager />
      <ThemeProvider>
        <LocaleProvider>
          <BrowserRouter>
            <Routes>
              <Route path="/login" element={<LoginRoute />} />
              <Route path="/forgot-password" element={<ForgotPasswordPage />} />
              <Route path="/reset-password" element={<ResetPasswordPage />} />
              {protectedRouteElements}
              <Route path="/" element={<RootRedirect />} />
              <Route path="*" element={<RootRedirect />} />
            </Routes>
          </BrowserRouter>
        </LocaleProvider>
      </ThemeProvider>
    </AuthProvider>
  );
}