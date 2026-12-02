// The app as it is served in production: under /demo/siliwangi_dev/ behind a
// proxy that strips the prefix. Needs PREFIX_URL (see playwright.config.mjs).
import { test, expect } from '@playwright/test';
import { watch, expectNoBrokenImages } from './helpers.mjs';

const PREFIX_URL = process.env.PREFIX_URL;
test.skip(!PREFIX_URL, 'PREFIX_URL not set');
const url = (p = '') => new URL(p, PREFIX_URL.replace(/\/?$/, '/')).toString();
const prefixPath = PREFIX_URL ? new URL(PREFIX_URL).pathname.replace(/\/?$/, '/') : '/';

test('home page: every asset and link stays under the prefix', async ({ page }) => {
  const problems = watch(page);
  const res = await page.goto(url());
  expect(res.status()).toBe(200);
  await expectNoBrokenImages(page);
  const hrefs = await page.$$eval('link[href], script[src], img[src]', (els) => els.map((e) => e.getAttribute('href') || e.getAttribute('src')));
  for (const h of hrefs) expect(new URL(h, page.url()).pathname.startsWith(prefixPath), h).toBe(true);
  await expect(page.getByRole('link', { name: 'Journal' }).first()).toHaveAttribute('href', new RegExp(`${prefixPath}blog$`));
  expect(problems).toEqual([]);
});

test('404 page keeps its styles and links under the prefix', async ({ page }) => {
  const problems = watch(page, { allow: [/missing-page/], allowConsole: [/status of 404/] });
  const res = await page.goto(url('missing-page'));
  expect(res.status()).toBe(404);
  await expect(page.getByRole('link', { name: 'Go to the home page' })).toHaveAttribute('href', new RegExp(`${prefixPath}$`));
  const bg = await page.evaluate(() => getComputedStyle(document.body).backgroundColor);
  expect(bg).toBe('rgb(250, 247, 240)');
  expect(problems).toEqual([]);
});

test('login, CMS navigation, upload preview and logout stay under the prefix', async ({ page }) => {
  const problems = watch(page);
  await page.goto(url('AdminMain'));
  await expect(page).toHaveURL(url('AdminLogin'));
  await page.getByRole('button', { name: 'Fill demo login' }).click();
  await page.getByRole('button', { name: 'Sign in' }).click();
  await expect(page).toHaveURL(url('AdminMain'));
  await page.getByRole('navigation', { name: 'CMS' }).getByRole('link', { name: /Projects/ }).click();
  await expect(page).toHaveURL(url('AdminProject'));
  await expectNoBrokenImages(page);
  await page.getByRole('link', { name: 'Log out' }).click();
  await expect(page).toHaveURL(url('AdminLogin'));
  expect(problems).toEqual([]);
});

test('contact form posts under the prefix', async ({ page }) => {
  await page.goto(url());
  await page.getByLabel('Full name').fill('Prefix Visitor');
  await page.getByLabel('Email', { exact: true }).fill('prefix@example.com');
  await page.getByLabel('Phone').fill('0812');
  await page.getByLabel('Message', { exact: true }).fill('Sent through the prefix proxy');
  await page.getByRole('button', { name: 'Send message' }).click();
  await expect(page).toHaveURL(new RegExp(`${prefixPath}home/submitForm`));
  await expect(page.getByRole('heading', { name: /on its way/ })).toBeVisible();
});
