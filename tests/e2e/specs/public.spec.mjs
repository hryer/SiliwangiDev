// Visitor flows: navigation, portfolio dialog, journal, contact form.
import { test, expect } from '@playwright/test';
import { login, watch } from './helpers.mjs';

test('home page sections and in-page navigation', async ({ page }) => {
  await page.goto('');
  await expect(page.getByRole('heading', { level: 1 })).toContainText('Websites that work as hard as');
  for (const id of ['services', 'portfolio', 'about', 'team', 'contact']) {
    await expect(page.locator(`#${id}`)).toBeAttached();
  }
  await page.getByRole('navigation', { name: 'Main' }).getByRole('link', { name: 'Team' }).click();
  await expect(page).toHaveURL(/#team$/);
  await expect(page.getByRole('heading', { name: 'The people who do the work.' })).toBeInViewport();
  await expect(page.locator('.work')).toHaveCount(6);
  await expect(page.locator('.service')).toHaveCount(6);
});

test('project dialog opens with details and closes with Escape', async ({ page }) => {
  await page.goto('');
  const first = page.locator('[data-project-open]').first();
  const title = await first.getAttribute('data-title');
  await first.click();
  const dialog = page.locator('#project-dialog');
  await expect(dialog).toBeVisible();
  await expect(dialog.getByRole('heading', { name: title })).toBeVisible();
  await expect(dialog.locator('img')).toHaveJSProperty('complete', true);
  expect(await dialog.locator('img').evaluate((i) => i.naturalWidth)).toBeGreaterThan(0);
  await expect(dialog.getByRole('link', { name: /Visit project/ })).toHaveAttribute('href', /^https?:\/\//);
  await page.keyboard.press('Escape');
  await expect(dialog).toBeHidden();
  await expect(first).toBeFocused();
});

test('journal: list to post and back', async ({ page }) => {
  await page.goto('');
  await page.getByRole('navigation', { name: 'Main' }).getByRole('link', { name: 'Journal' }).click();
  await expect(page).toHaveURL(/blog$/);
  await expect(page.locator('.post-card')).toHaveCount(3);
  await page.getByRole('link', { name: 'Tips SEO untuk website bisnis' }).click();
  await expect(page).toHaveURL(/blog\/detail\/tips-seo-untuk-website-bisnis$/);
  await expect(page.getByRole('heading', { level: 1 })).toHaveText('Tips SEO untuk website bisnis');
  await page.getByRole('link', { name: 'All posts' }).click();
  await expect(page).toHaveURL(/blog$/);
});

test('contact form: server-side validation keeps input and marks fields', async ({ page }) => {
  await page.goto('');
  await page.getByLabel('Full name').fill('Visitor Test');
  await page.getByLabel('Email', { exact: true }).fill('not-an-email');
  await page.evaluate(() => { document.getElementById('ContactForm').noValidate = true; });
  await page.getByRole('button', { name: 'Send message' }).click();
  await expect(page).toHaveURL(/home\/submitForm/);
  await expect(page.getByRole('heading', { level: 1 })).toContainText('check your message');
  await expect(page.locator('#contact-errors')).toBeVisible();
  await expect(page.getByLabel('Full name')).toHaveValue('Visitor Test');
  await expect(page.getByLabel('Email', { exact: true })).toHaveAttribute('aria-invalid', 'true');
  await expect(page.locator('#femail-error')).toContainText('valid email');
  await expect(page.locator('#fphone-error')).toContainText('Please Fill Phone');
  await expect(page.locator('#fmessage-error')).toContainText('Please Fill Message');
});

test('contact form: a sent message reaches the CMS inbox', async ({ page }) => {
  const problems = watch(page);
  const stamp = `E2E ${Date.now()}`;
  await page.goto('');
  await page.getByLabel('Full name').fill(stamp);
  await page.getByLabel('Email', { exact: true }).fill('e2e@example.com');
  await page.getByLabel('Phone').fill('0812 3456 7890');
  await page.getByLabel('Message', { exact: true }).fill('Please send me a quote for a <b>company profile</b>.');
  await page.getByRole('button', { name: 'Send message' }).click();
  await expect(page.getByRole('heading', { name: /your message is on its way/ })).toBeVisible();
  expect(problems).toEqual([]);

  await login(page);
  await page.goto('AdminMain/message');
  const row = page.locator('tr', { hasText: stamp });
  await expect(row).toBeVisible();
  // stored text is escaped, never rendered as HTML
  await expect(row).toContainText('<b>company profile</b>');
});
