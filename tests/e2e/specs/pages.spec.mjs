// Every page answers 200 and renders without console errors, failed
// requests or broken images.
import { test, expect } from '@playwright/test';
import { watch, expectNoBrokenImages, login, PUBLIC_PAGES, ADMIN_PAGES } from './helpers.mjs';

test.describe('public pages render cleanly', () => {
  for (const [name, path] of PUBLIC_PAGES) {
    test(name, async ({ page }) => {
      const problems = watch(page);
      const res = await page.goto(path);
      expect(res.status()).toBe(200);
      await expect(page.locator('h1')).toBeVisible();
      await expectNoBrokenImages(page);
      expect(problems).toEqual([]);
    });
  }

  test('unknown URL shows the branded 404 page', async ({ page }) => {
    const problems = watch(page, { allow: [/this-page-does-not-exist/], allowConsole: [/status of 404/] });
    const res = await page.goto('this-page-does-not-exist');
    expect(res.status()).toBe(404);
    await expect(page.getByRole('heading', { level: 1 })).toContainText('404');
    await expect(page.getByRole('link', { name: 'Go to the home page' })).toBeVisible();
    await expectNoBrokenImages(page);
    expect(problems).toEqual([]);
  });

  test('unknown blog post is a 404', async ({ page }) => {
    const res = await page.goto('blog/detail/no-such-post');
    expect(res.status()).toBe(404);
  });
});

test.describe('CMS pages render cleanly', () => {
  test.beforeEach(async ({ page }) => { await login(page); });
  for (const [name, path] of ADMIN_PAGES) {
    test(name, async ({ page }) => {
      const problems = watch(page);
      const res = await page.goto(path);
      expect(res.status()).toBe(200);
      await expect(page.locator('h1')).toBeVisible();
      await expectNoBrokenImages(page);
      expect(problems).toEqual([]);
    });
  }

  test('editing a missing project is a 404', async ({ page }) => {
    const res = await page.goto('AdminProject/editProjectSingle/999999');
    expect(res.status()).toBe(404);
  });
});
