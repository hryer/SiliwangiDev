import { expect } from '@playwright/test';

export const DEMO = { user: 'demo', pass: 'demo1234' };

/** Collect console errors, failed requests and HTTP errors for a page. */
export function watch(page, { allow = [], allowConsole = [] } = {}) {
  const problems = [];
  const allowed = (url) => allow.some((re) => re.test(url));
  page.on('console', (m) => {
    if (m.type() === 'error' && !allowConsole.some((re) => re.test(m.text()))) problems.push(`console: ${m.text()}`);
  });
  page.on('pageerror', (e) => problems.push(`pageerror: ${e.message}`));
  page.on('requestfailed', (r) => { if (!allowed(r.url())) problems.push(`failed: ${r.url()} ${r.failure()?.errorText}`); });
  page.on('response', (r) => { if (r.status() >= 400 && !allowed(r.url())) problems.push(`http ${r.status()}: ${r.url()}`); });
  return problems;
}

/** Scroll the whole page so lazy images load, then assert none are broken. */
export async function expectNoBrokenImages(page) {
  await page.evaluate(async () => {
    document.querySelectorAll('img[loading="lazy"]').forEach((i) => { i.loading = 'eager'; });
    for (let y = 0; y < document.documentElement.scrollHeight; y += 500) {
      window.scrollTo(0, y);
      await new Promise((r) => setTimeout(r, 30));
    }
    window.scrollTo(0, 0);
    await Promise.all([...document.images].filter((i) => i.getAttribute('src') && !i.complete)
      .map((i) => new Promise((r) => { i.onload = i.onerror = r; setTimeout(r, 5000); })));
  });
  const broken = await page.evaluate(() => [...document.images]
    .filter((i) => i.getAttribute('src') && (!i.complete || i.naturalWidth === 0))
    .map((i) => i.currentSrc || i.src));
  expect(broken, 'broken images').toEqual([]);
}

export async function login(page, user = DEMO.user, pass = DEMO.pass) {
  await page.goto('AdminLogin');
  await page.getByLabel('Username').fill(user);
  await page.getByLabel('Password').fill(pass);
  await page.getByRole('button', { name: 'Sign in' }).click();
  await expect(page).toHaveURL(/AdminMain$/);
}

/** A tiny valid PNG (solid colour) for upload tests. */
export function pngFile(name = 'test.png') {
  const b64 = 'iVBORw0KGgoAAAANSUhEUgAAAEAAAAAwCAIAAAAuKetIAAAAUUlEQVR4nO3PMQ0AIADAMMC/KoyBCI6GZFWwzbPH15YOeNWA1oDWgNaA1oDWgNaA1oDWgNaA1oDWgNaA1oDWgNaA1oDWgNaA1oDWgNaA1oB2AWb3AiFEv2FbAAAAAElFTkSuQmCC';
  return { name, mimeType: 'image/png', buffer: Buffer.from(b64, 'base64') };
}

export const PUBLIC_PAGES = [
  ['home', ''],
  ['blog', 'blog'],
  ['blog post', 'blog/detail/tutorial-membuat-website-responsive'],
  ['admin login', 'AdminLogin'],
];

export const ADMIN_PAGES = [
  ['dashboard', 'AdminMain'],
  ['messages', 'AdminMain/message'],
  ['projects', 'AdminProject'],
  ['add project', 'AdminProject/addProject'],
  ['edit project', 'AdminProject/editProjectSingle/1'],
  ['categories', 'AdminCategories'],
  ['users', 'AdminUsers'],
];
