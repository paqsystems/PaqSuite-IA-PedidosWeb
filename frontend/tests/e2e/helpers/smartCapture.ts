import { expect, type Page } from '@playwright/test';

export async function expandSmartCapture(page: Page) {
  const expand = page.getByTestId('smartCapture.expand');
  if (await expand.isVisible().catch(() => false)) {
    await expand.click();
  }
  await expect(page.getByTestId('smartCapture.prompt')).toBeVisible({ timeout: 15_000 });
}

export async function sendSmartCaptureMessage(page: Page, text: string) {
  await expandSmartCapture(page);
  const input = page.getByTestId('smartCapture.prompt');
  await input.click();
  await input.fill(text);
  await expect(page.getByTestId('smartCapture.send')).toBeEnabled({ timeout: 10_000 });
  await page.getByTestId('smartCapture.send').click();
}