import { describe, expect, it, vi, beforeEach } from 'vitest';
import { pedidosWebEnsureActiveLlmCredential } from './pedidosWebEnsureActiveLlmCredential';

const listLlmCredentials = vi.fn();
const getActiveCredentialPreference = vi.fn();
const setActiveCredentialPreference = vi.fn();
const resolveActiveCredential = vi.fn();
const firstEnabledCredentialId = vi.fn();

vi.mock('@paqsuite/react-core', () => ({
  listLlmCredentials: (...args: unknown[]) => listLlmCredentials(...args),
  getActiveCredentialPreference: (...args: unknown[]) => getActiveCredentialPreference(...args),
  setActiveCredentialPreference: (...args: unknown[]) => setActiveCredentialPreference(...args),
  resolveActiveCredential: (...args: unknown[]) => resolveActiveCredential(...args),
  firstEnabledCredentialId: (...args: unknown[]) => firstEnabledCredentialId(...args),
}));

describe('pedidosWebEnsureActiveLlmCredential', () => {
  beforeEach(() => {
    vi.clearAllMocks();
    listLlmCredentials.mockResolvedValue({
      kind: 'ok',
      envelope: { resultado: { items: [{ id: 7, enabled: true }] } },
    });
    getActiveCredentialPreference.mockResolvedValue({
      kind: 'ok',
      envelope: { resultado: { activeLlmCredentialId: null } },
    });
  });

  it('no persiste si ya hay credencial activa válida', async () => {
    resolveActiveCredential.mockReturnValue({ configurationRequired: false });

    await pedidosWebEnsureActiveLlmCredential();

    expect(setActiveCredentialPreference).not.toHaveBeenCalled();
  });

  it('persiste primera habilitada cuando falta activa válida', async () => {
    resolveActiveCredential.mockReturnValue({ configurationRequired: true });
    firstEnabledCredentialId.mockReturnValue(7);

    await pedidosWebEnsureActiveLlmCredential();

    expect(setActiveCredentialPreference).toHaveBeenCalledWith(7);
  });
});