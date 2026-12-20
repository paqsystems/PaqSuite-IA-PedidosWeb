import { test, expect, type BrowserContext, type Page } from '@playwright/test';
import { mockChatAssistantGenApi } from './helpers/chatAssistantMocks';

const seedPassword = 'TestSeedPassword123';

const sessionPayload = {
  user: {
    id: 50,
    displayName: 'Chat Assistant MVP',
    login: 'chat.assistant.mvp',
  },
  functionalProfile: 'cliente',
  codCliente: 'CHATAS01',
  codVendedor: null,
  locale: 'es',
  theme: 'light',
  firstLogin: false,
  inactivityTimeoutMinutes: 10,
  security: {
    roles: ['Cliente'],
    accesoTotal: false,
  },
};

async function mockChatAssistantApi(context: BrowserContext) {
  await mockChatAssistantGenApi(context);

  await context.route('**/api/v1/auth/login', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: {
          token: 'token-chat-assistant',
          ...sessionPayload,
        },
      }),
    });
  });

  await context.route('**/api/v1/auth/me', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: sessionPayload,
      }),
    });
  });

  await context.route('**/api/v1/auth/logout', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: {} }),
    });
  });

  await context.route('**/api/v1/user/menu', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: { items: [] },
      }),
    });
  });

  await context.route('**/api/v1/users/me/preferences', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: {
          locale: 'es',
          theme: 'generic.light',
          openInNewTab: false,
        },
      }),
    });
  });
}

async function loginAs(page: Page) {
  await page.goto('/login');
  await page.locator('input[name="codigo"]').fill('chat.assistant.mvp');
  await page.locator('input[name="password"]').fill(seedPassword);
  await page.getByTestId('login-submit').click();
  await expect(page).toHaveURL(/\/dashboard$/);
}

test('navegación directa monta ChatAssistantHostPage (SDK)', async ({ page, context }) => {
  await mockChatAssistantApi(context);
  await loginAs(page);
  await page.goto('/chat-assistant');
  await expect(page.getByTestId('pedidoswebChatAssistantHost')).toBeVisible({ timeout: 20_000 });
  await expect(page.getByTestId('chatAssistant.page')).toBeVisible();
  await expect(page.getByTestId('chatAssistant.emptyState')).toBeVisible();
});

test('menú avatar expone Chat Asistente IA (popup = smoke manual CA-36-04)', async ({ page, context }) => {
  await mockChatAssistantApi(context);
  await loginAs(page);
  await expect(page.getByTestId('shellHeader')).toBeVisible();
  await page.getByTestId('userMenu.trigger').click();
  await expect(page.getByTestId('userAvatarMenu')).toBeVisible();
  await expect(page.getByRole('option', { name: /Chat Asistente IA/i })).toBeVisible();
});