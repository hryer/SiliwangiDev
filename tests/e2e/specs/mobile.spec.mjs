// Mobile viewport (390x844): no horizontal overflow on any page, menus work.
import { test, expect } from '@playwright/test';
import { login, PUBLIC_PAGES, ADMIN_PAGES } from './helpers.mjs';

async function expectNoOverflow(page) {
  const { sw, cw } = await page.evaluate(() => ({ sw: document.documentElement.scrollWidth, cw: document.documentElement.clientWidth }));
  expect(sw, 'page is wider than the viewport').toBeLessThanOrEqual(cw);
}

for (const [name, path] of [...PUBLIC_PAGES, ['404', 'nope-404']]) {
  test(`no horizontal overflow: ${name}`, async ({ page }) => {
    await page.goto(path);
    await expectNoOverflow(page);
  });
}

test('no horizontal overflow: contact error and thanks pages', async ({ page }) => {
  await page.goto('');
  await page.evaluate(() => { document.getElementById('ContactForm').noValidate = true; });
  await page.locator('#ContactForm button[type=submit]').click();
  await expect(page.locator('#contact-errors')).toBeVisible();
  await expectNoOverflow(page);
  await page.getByLabel('Full name').fill('Mobile Visitor');
  await page.getByLabel('Email', { exact: true }).fill('m@example.com');
  await page.getByLabel('Phone').fill('0812');
  await page.getByLabel('Message', { exact: true }).fill('Hello from a phone');
  await page.locator('#ContactForm button[type=submit]').click();
  await expect(page.getByRole('heading', { name: /on its way/ })).toBeVisible();
  await expectNoOverflow(page);
});

test('mobile menu opens, links work, closes', async ({ page }) => {
  await page.goto('');
  const nav = page.getByRole('navigation', { name: 'Main' });
  await expect(nav).toBeHidden();
  await page.getByRole('button', { name: 'Open menu' }).click();
  await expect(nav).toBeVisible();
  await nav.getByRole('link', { name: 'Work' }).click();
  await expect(nav).toBeHidden();
  await expect(page).toHaveURL(/#portfolio$/);
});

test.describe('CMS on a phone', () => {
  test.beforeEach(async ({ page }) => { await login(page); });
  for (const [name, path] of ADMIN_PAGES) {
    test(`no horizontal overflow: ${name}`, async ({ page }) => {
      await page.goto(path);
      await expectNoOverflow(page);
    });
  }

  test('sidebar toggles and navigates', async ({ page }) => {
    const nav = page.getByRole('navigation', { name: 'CMS' });
    await expect(nav).toBeHidden();
    await page.getByRole('button', { name: 'Open menu' }).click();
    await expect(nav).toBeVisible();
    await nav.getByRole('link', { name: /Projects/ }).click();
    await expect(page).toHaveURL(/AdminProject$/);
    await expectNoOverflow(page);
  });
});
