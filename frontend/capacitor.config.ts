import type { CapacitorConfig } from '@capacitor/cli';

const config: CapacitorConfig = {
  appId: 'com.paqsystems.pedidosweb',
  appName: 'PedidosWeb',
  webDir: 'dist',
  server: {
    // Origen del WebView: MUST ser distinto del host del API Forge.
    // Si hostname === pedidosweb-paqsystems.on-forge.com, Capacitor intercepta
    // fetch/https hacia ese dominio como "local request" y el health/login fallan.
    // Licencia DX 26.1: LCP en VITE_DEVEXPRESS_LICENSE_KEY (init-devextreme-license), no spoof de host.
    hostname: 'app.pedidosweb.paqsystems',
    androidScheme: 'https',
  },
  android: {
    // Smoke/dev: WebView https://localhost → API http://10.0.2.2 (mixed content)
    allowMixedContent: true,
  },
  plugins: {
    StatusBar: {
      overlaysWebView: false,
    },
  },
};

export default config;
