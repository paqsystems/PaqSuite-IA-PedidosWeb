import { expect, type Page } from '@playwright/test';

const capacitorStoragePrefix = 'CapacitorStorage.';
const activeTenantKey = 'pedidosweb.mobile.tenant';
const lastTenantKey = 'pedidosweb.mobile.lastTenant';

export async function clearMobileTenantPreferences(page: Page): Promise<void> {
  await page.addInitScript(
    ({ prefix, keys }) => {
      for (const key of keys) {
        localStorage.removeItem(`${prefix}${key}`);
      }
    },
    { prefix: capacitorStoragePrefix, keys: [activeTenantKey, lastTenantKey] },
  );
}

export async function gotoNativeLogin(page: Page): Promise<void> {
  await page.goto('/login');
  await expect(page.getByTestId('loginTenant')).toBeVisible({ timeout: 30_000 });
}

export async function readLoginTenantValue(page: Page): Promise<string> {
  const input = page.getByTestId('loginTenant');
  await expect(input).toBeVisible();
  return (await input.inputValue()).trim();
}

export async function fillNativeLogin(
  page: Page,
  options: { tenant: string; codigo: string; password: string },
): Promise<void> {
  await page.getByTestId('loginTenant').fill(options.tenant);
  await page.locator('input[name="codigo"]').fill(options.codigo);
  await page.locator('input[name="password"]').fill(options.password);
}

export async function submitLogin(page: Page): Promise<void> {
  await page.getByTestId('login-submit').click();
}

export async function logoutFromNativeShell(page: Page): Promise<void> {
  await page.getByTestId('userMenu.trigger').click();
  await expect(page.getByTestId('userAvatarMenu')).toBeVisible();
  await page.getByTestId('userMenu.logout').click({ force: true });
  await expect(page).toHaveURL(/\/login/, { timeout: 60_000 });
  await expect(page.getByTestId('loginTenant')).toBeVisible({ timeout: 30_000 });
}

export async function expectLastTenantPreference(page: Page, expected: string): Promise<void> {
  const lastStored = await page.evaluate(
    ({ prefix, key }) => localStorage.getItem(`${prefix}${key}`),
    { prefix: capacitorStoragePrefix, key: lastTenantKey },
  );
  expect(lastStored).toBe(expected);
}