import { readFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { describe, expect, it } from 'vitest';

const dir = dirname(fileURLToPath(import.meta.url));

describe('GEN-06 host wiring CC #37', () => {
  it('RolesAdminPage monta SecurityRolesPage del SDK', () => {
    const source = readFileSync(join(dir, 'roles', 'RolesAdminPage.tsx'), 'utf8');
    expect(source).toContain('SecurityRolesPage');
    expect(source).not.toContain('DataGridDx');
  });

  it('i18n registra recursos GEN-06 del SDK', () => {
    const source = readFileSync(join(dir, '..', '..', 'i18n', 'i18n.ts'), 'utf8');
    expect(source).toContain('registerEmpresasAdminI18nResources');
    expect(source).toContain('registerSecurityRolesI18nResources');
    expect(source).toContain('registerUsuariosAdminI18nResources');
    expect(source).toContain('registerPermisosAdminI18nResources');
  });

  it('ShellLayout cablea menu con openInNewTab false y openShellProcess', () => {
    const source = readFileSync(join(dir, '..', '..', '..', 'app', 'layout', 'ShellLayout.tsx'), 'utf8');
    expect(source).toContain('openInNewTab={false}');
    expect(source).toContain('openShellProcess');
  });

  it('ShellLayout muestra preferencias del avatar y no cambia la apariencia de empresa', () => {
    const source = readFileSync(join(dir, '..', '..', '..', 'app', 'layout', 'ShellLayout.tsx'), 'utf8');
    expect(source).toContain('showPreferences');
    expect(source).not.toContain('showPreferences={false}');
    expect(source).not.toContain('ThemeSelectorModal');
    expect(source).not.toContain('onAppearance');
  });
});