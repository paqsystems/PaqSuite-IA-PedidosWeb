import './init-devextreme-license';
import ReactDOM from 'react-dom/client';
import '@paqsuite/react-core/paq.css';
import '@paqsuite/react-core/auth.css';
import '@paqsuite/react-core/shell.css';
import './app/layout/pedidosWebShellMenuFix.css';
import './features/admin/security/adminSecurityUiFix.css';
import './features/llmCredentials/llmPreferencesUiFix.css';
import './shared/ui/tokens/paqAuthTokens.css';
import './features/i18n/i18n';
import { getStoredSessionContext } from './features/auth/authStorage';
import { resolveSessionThemeKey } from './features/theme/model/normalizeThemeKey';
import { defaultThemeKey } from './features/theme/model/supportedThemes';
import { applyPedidosWebAppearance } from './features/theme/applyPedidosWebAppearance';
import { migrateNativeApiUrlPreferences } from './shared/mobile/mobileApiUrlMigration';
import { bootstrapMobileRuntime } from './shared/mobile/mobileRuntime';
import { bootstrapPedidosWebCliente } from './shared/tenancy/pedidosWebClienteBootstrap';
import {
  bootstrapPedidosWebApiBase,
  installApiAuthFetch,
} from './features/auth/installApiAuthFetch';
import { SplashScreen } from '@capacitor/splash-screen';
import { App } from './app/App';
import { isNativeApp } from './shared/platform/isNativeApp';
void applyPedidosWebAppearance(
  resolveSessionThemeKey(getStoredSessionContext()?.theme ?? defaultThemeKey),
);

async function bootstrapApp() {
  bootstrapPedidosWebCliente();
  // GEN-22 (CC41): purgar/copiar Preferences antes de hidratar base API del SDK.
  if (isNativeApp()) {
    await migrateNativeApiUrlPreferences();
  }
  await bootstrapPedidosWebApiBase();
  await bootstrapMobileRuntime();
  installApiAuthFetch();

  ReactDOM.createRoot(document.getElementById('root')!).render(<App />);

  if (isNativeApp()) {
    await SplashScreen.hide().catch(() => {
      // Plugin no disponible fuera de dispositivo
    });
  }
}

void bootstrapApp();
