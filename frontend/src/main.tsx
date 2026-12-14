import ReactDOM from 'react-dom/client';
import '@paqsuite/react-core/paq.css';
import '@paqsuite/react-core/auth.css';
import '@paqsuite/react-core/shell.css';
import './app/layout/pedidosWebShellMenuFix.css';
import './features/admin/security/adminSecurityUiFix.css';
import './shared/ui/tokens/paqAuthTokens.css';
import './features/i18n/i18n';
import './init-devextreme-license';
import { getStoredSessionContext } from './features/auth/authStorage';
import { resolveSessionThemeKey } from './features/theme/model/normalizeThemeKey';
import { defaultThemeKey } from './features/theme/model/supportedThemes';
import { applyPedidosWebAppearance } from './features/theme/applyPedidosWebAppearance';
import { bootstrapMobileRuntime } from './shared/mobile/mobileRuntime';
import { bootstrapPedidosWebCliente } from './shared/tenancy/pedidosWebClienteBootstrap';
import {
  bootstrapPedidosWebApiBase,
  installApiAuthFetch,
} from './features/auth/installApiAuthFetch';
import { App } from './app/App';
const bootstrapThemeKey = resolveSessionThemeKey(
  getStoredSessionContext()?.theme ?? defaultThemeKey,
);
void applyPedidosWebAppearance(bootstrapThemeKey);

async function bootstrapApp() {
  await bootstrapMobileRuntime();
  bootstrapPedidosWebCliente();
  await bootstrapPedidosWebApiBase();
  installApiAuthFetch();

  ReactDOM.createRoot(document.getElementById('root')!).render(<App />);
}

void bootstrapApp();
