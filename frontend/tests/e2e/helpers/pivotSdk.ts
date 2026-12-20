import { expect, type Page } from '@playwright/test';

export async function expectPivotShellGrid(page: Page) {
  await expect(page.getByTestId('pivot.shell')).toBeVisible();
  await expect(page.getByTestId('pivot.shell.grid')).toBeVisible();
  await expect(page.getByTestId('processDataGrid').first()).toBeVisible();
}

/** Alterna grilla → pivot vía `pivot.toggle` (GEN-12). */
export async function switchToPivotView(page: Page) {
  await expectPivotShellGrid(page);
  const toggle = page.getByTestId('pivot.toggle');
  await expect(toggle).toHaveAttribute('data-active-view', 'grid');
  await toggle.click();
  await expect(page.getByTestId('pivot.shell.pivot')).toBeVisible();
  await expect(page.getByTestId('pivot.gridBlock')).toBeVisible();
}