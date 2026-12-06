import { expect, type Page } from '@playwright/test';

export async function openAvatarMenu(page: Page) {
  await page.getByTestId('userMenu.trigger').click();
  await expect(page.getByTestId('userAvatarMenu')).toBeVisible();
}

export async function clickAvatarMenuItem(page: Page, testId: string) {
  if (testId === 'userMenu.chatAssistant') {
    await clickAvatarMenuChatAssistant(page);
    return;
  }
  if (testId === 'userMenu.logout') {
    await clickAvatarMenuLogout(page);
    return;
  }
  await openAvatarMenu(page);
  const byTestId = page.locator(`[data-testid="${testId}"]`);
  await byTestId.first().click({ force: true });
}

/** DevExtreme DropDownButton: teclado evita ítem detached al hacer clic. */
export async function clickAvatarMenuLogout(page: Page) {
  await page.getByTestId('userMenu.trigger').click();
  await expect(page.getByTestId('userAvatarMenu')).toBeVisible();
  // Web PedidosWeb: chat → openInNewTab → changePassword → logout
  for (let i = 0; i < 4; i += 1) {
    await page.keyboard.press('ArrowDown');
  }
  await page.keyboard.press('Enter');
}

/**
 * DevExtreme DropDownButton re-renderiza el ítem al hover/click (detached en Playwright).
 * Atajo: teclado sobre el trigger (orden: pestañas separadas → chat → …).
 */
export async function clickAvatarMenuChatAssistant(page: Page) {
  await page.getByTestId('userMenu.trigger').click();
  await expect(page.getByTestId('userAvatarMenu')).toBeVisible();
  await page.keyboard.press('ArrowDown');
  await page.keyboard.press('ArrowDown');
  await page.keyboard.press('Enter');
}