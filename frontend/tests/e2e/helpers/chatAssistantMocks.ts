import type { BrowserContext } from '@playwright/test';

function envelope<T>(resultado: T) {
  return { error: 0, respuesta: 'ok', resultado };
}

/** Mocks mínimos GEN-21 / GEN-16 para chat global (SDK). */
export async function mockChatAssistantGenApi(context: BrowserContext) {
  await context.route('**/api/v1/**', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify(envelope({})),
    });
  });

  await context.route('**/api/v1/llm-credentials**', async (route) => {
    if (route.request().method() !== 'GET') {
      await route.continue();
      return;
    }
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify(
        envelope({
          items: [],
          activeLlmCredentialId: null,
          providers: [],
        }),
      ),
    });
  });
}