import type { Page } from '@playwright/test';

const localeLabels: Record<string, string> = {
  es: 'Español',
  en: 'English',
  pt: 'Português',
  fr: 'Français',
  it: 'Italiano',
};

export async function selectLocale(page: Page, selectorTestId: string, localeCode: string) {
  const label = localeLabels[localeCode];
  if (!label) {
    throw new Error(`Locale E2E no soportado: ${localeCode}`);
  }
  await page.getByTestId(selectorTestId).locator('.dx-dropdowneditor-button').click();
  await page
    .locator('.dx-overlay-content .dx-list-item')
    .filter({ hasText: label })
    .first()
    .click({ force: true });
}