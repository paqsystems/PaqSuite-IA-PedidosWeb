import fs from 'node:fs';
import path from 'node:path';
import react from '@vitejs/plugin-react';
import { defineConfig, loadEnv } from 'vite';

const capacitorRuntimePackages = ['core', 'preferences', 'status-bar'] as const;

function applyCapacitorVendorPatchAliases(aliasMap: Record<string, string>, projectRoot: string): void {
  for (const packageName of capacitorRuntimePackages) {
    const installedPackageJson = path.join(
      projectRoot,
      'node_modules',
      '@capacitor',
      packageName,
      'package.json',
    );
    if (fs.existsSync(installedPackageJson)) {
      continue;
    }
    const vendorPatchRoot = path.join(
      projectRoot,
      '.vendor-patch',
      `capacitor-${packageName}`,
    );
    const vendorPatchPackageJson = path.join(vendorPatchRoot, 'package.json');
    if (!fs.existsSync(vendorPatchPackageJson)) {
      continue;
    }
    aliasMap[`@capacitor/${packageName}`] = vendorPatchRoot;
  }
}

function resolveViteBase(): string {
  const modeFlagIndex = process.argv.indexOf('--mode');
  const modeFromArg = modeFlagIndex >= 0 ? process.argv[modeFlagIndex + 1] : undefined;
  const isMobileBuild =
    modeFromArg === 'mobile' ||
    process.env.VITE_MOBILE_BUILD === '1' ||
    process.env.npm_lifecycle_event === 'build:mobile';

  // Web/Vercel: '/' evita /pedidos/assets/* al deep-link.
  // Capacitor: './' para WebView (file://).
  return isMobileBuild ? './' : '/';
}

export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '');
  const repoLabFlag = (env.PAQ_REPO_LAB ?? process.env.PAQ_REPO_LAB ?? '').toLowerCase();
  const useRepoLabSdk = repoLabFlag === '1' || repoLabFlag === 'true';
  const frameworkReactCoreRoot = path.resolve(
    __dirname,
    '../../PaqSuite-IA-FRAMEWORK/packages/js/react-core',
  );
  const resolveAlias: Record<string, string> = {};
  applyCapacitorVendorPatchAliases(resolveAlias, __dirname);

  if (useRepoLabSdk) {
    resolveAlias['@paqsuite/react-core/paq.css'] = path.join(
      frameworkReactCoreRoot,
      'src/ui/professional/paq.css',
    );
    resolveAlias['@paqsuite/react-core/auth.css'] = path.join(
      frameworkReactCoreRoot,
      'src/ui/auth/authLayout.css',
    );
    resolveAlias['@paqsuite/react-core/shell.css'] = path.join(
      frameworkReactCoreRoot,
      'src/ui/shell/shellLayout.css',
    );
    resolveAlias['@paqsuite/react-core'] = path.join(frameworkReactCoreRoot, 'src/index.ts');
  }

  return {
    plugins: [react()],
    base: resolveViteBase(),
    cacheDir: path.resolve(process.cwd(), '.vite-cache'),
    resolve: {
      alias: resolveAlias,
      dedupe: [
        'react',
        'react-dom',
        'react-router',
        'react-router-dom',
        'devextreme',
        'devextreme-react',
        'devexpress-reporting',
        'devexpress-reporting-react',
        'knockout',
        'jquery',
      ],
    },
    optimizeDeps: {
      exclude: useRepoLabSdk ? ['@paqsuite/react-core'] : [],
      include: [
        'react-router',
        'react-router-dom',
        'jquery',
        'knockout',
        'ace-builds',
        'devexpress-reporting',
        'devexpress-reporting-react',
      ],
    },
    server: {
      host: '127.0.0.1',
      port: 3010,
      strictPort: true,
      fs: useRepoLabSdk
        ? { allow: [path.resolve(__dirname), frameworkReactCoreRoot] }
        : undefined,
      proxy: {
        '/api': {
          target: 'http://localhost:8088',
          changeOrigin: true,
        },
        // ASP.NET DevExpress Reporting (diseñador GEN-15) — requiere VITE_DX_REPORTING_HOST
        '/DXXRD': {
          target: (env.VITE_DX_REPORTING_HOST || 'http://127.0.0.1:5055').replace(/\/+$/, ''),
          changeOrigin: true,
        },
        '/DXXRDV': {
          target: (env.VITE_DX_REPORTING_HOST || 'http://127.0.0.1:5055').replace(/\/+$/, ''),
          changeOrigin: true,
        },
        '/DXXQB': {
          target: (env.VITE_DX_REPORTING_HOST || 'http://127.0.0.1:5055').replace(/\/+$/, ''),
          changeOrigin: true,
        },
      },
    },
  };
});
