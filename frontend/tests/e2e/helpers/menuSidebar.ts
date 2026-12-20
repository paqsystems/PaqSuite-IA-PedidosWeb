import { expect, type Page } from '@playwright/test';

/** Vista jerárquica (agrupadores visibles). */
export async function ensureAllBranchesMenuView(page: Page): Promise<void> {
  await expect(page.getByTestId('menuSidebar')).toBeVisible();
  const toggle = page.getByTestId('menuToggleDisplayMode');
  await expect(toggle).toBeVisible();
  if ((await toggle.getAttribute('aria-pressed')) === 'true') {
    await toggle.click();
  }
  await expect(toggle).toHaveAttribute('aria-pressed', 'false');
}

/** Vista operativa del menú (lista plana) — más estable para clic y smoke CC #28. */
export async function ensureOperationalMenuView(page: Page): Promise<void> {
  await expect(page.getByTestId('menuSidebar')).toBeVisible();
  const toggle = page.getByTestId('menuToggleDisplayMode');
  await expect(toggle).toBeVisible();
  if ((await toggle.getAttribute('aria-pressed')) !== 'true') {
    await toggle.click();
  }
  await expect(toggle).toHaveAttribute('aria-pressed', 'true');
}

/**
 * Clic en proceso del menú: apunta al ítem DevExtreme, no al span interno (evita detached).
 */
export async function clickMenuProcess(
  page: Page,
  menuKey: string,
  options?: { operational?: boolean },
): Promise<void> {
  const operational = options?.operational ?? true;
  if (operational) {
    await ensureOperationalMenuView(page);
  }

  const label = page.getByTestId(`menuNode-${menuKey}`);
  await expect(label).toBeVisible({ timeout: 20_000 });
  const caption = (await label.innerText()).trim();
  await label
    .locator('xpath=ancestor::div[contains(@class,"dx-item-content")]')
    .click({ force: true });
}