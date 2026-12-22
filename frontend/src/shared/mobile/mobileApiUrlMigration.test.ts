import { describe, expect, it } from 'vitest';
import { isStaleApiOverrideUrl } from './mobileApiUrlMigration';

describe('isStaleApiOverrideUrl', () => {
  it('detecta hosts legacy de lab', () => {
    expect(isStaleApiOverrideUrl('https://backankas.on-forge.com/api/v1')).toBe(true);
    expect(isStaleApiOverrideUrl('Https://BACKANKAS.on-forge.com/api/v1')).toBe(true);
    expect(isStaleApiOverrideUrl('https://example.backquentopedidosweb.test/api/v1')).toBe(true);
    expect(isStaleApiOverrideUrl('https://backend.pedidosweb.paqsystems.com/api/v1')).toBe(true);
  });

  it('no marca la URL Forge productiva', () => {
    expect(isStaleApiOverrideUrl('https://pedidosweb-paqsystems.on-forge.com/api/v1')).toBe(false);
  });

  it('ignora vacío', () => {
    expect(isStaleApiOverrideUrl('')).toBe(false);
  });
});