// Login, logout and protection of every CMS URL.
import { test, expect } from '@playwright/test';
import { login, ADMIN_PAGES } from './helpers.mjs';

test.describe('CMS is protected', () => {
  for (const [name, path] of [...ADMIN_PAGES, ['multi edit', 'AdminProject/editProject'], ['delete messages', 'AdminMain/delete_mul'], ['delete projects', 'AdminProject/delete_mul'], ['add submit', 'AdminProject/addProjectSubmit']]) {
    test(`${name} redirects to the login page when logged out`, async ({ page }) => {
      await page.goto(path);
      await expect(page).toHaveURL(/AdminLogin$/);
      await expect(page.getByRole('heading', { name: 'Sign in to the CMS' })).toBeVisible();
    });
  }

  test('POST without a CSRF token is rejected', async ({ request }) => {
    const res = await request.post('AdminLogin/loginSubmit', { form: { username: 'demo', pass: 'demo1234' }, maxRedirects: 0 });
    expect(res.status()).toBe(403);
  });
});

test.describe('login and logout', () => {
  test('wrong password shows an error and keeps the username', async ({ page }) => {
    await page.goto('AdminLogin');
    await page.getByLabel('Username').fill('demo');
    await page.getByLabel('Password').fill('nope-nope');
    await page.getByRole('button', { name: 'Sign in' }).click();
    await expect(page.getByRole('alert')).toContainText("don't match");
    await expect(page.getByLabel('Username')).toHaveValue('demo');
  });

  test('empty submit shows the validation messages', async ({ page }) => {
    await page.goto('AdminLogin');
    await page.evaluate(() => { document.querySelector('form.form-signin').noValidate = true; });
    await page.getByRole('button', { name: 'Sign in' }).click();
    await expect(page.getByRole('alert')).toContainText('Please Fill Username');
    await expect(page.getByRole('alert')).toContainText('Please Fill Password');
  });

  test('demo box fills the form, login works, logout ends the session', async ({ page }) => {
    await page.goto('AdminLogin');
    await expect(page.getByText('demo1234')).toBeVisible();
    await page.getByRole('button', { name: 'Fill demo login' }).click();
    await expect(page.getByLabel('Username')).toHaveValue('demo');
    await expect(page.getByLabel('Password')).toHaveValue('demo1234');
    await page.getByRole('button', { name: 'Sign in' }).click();
    await expect(page).toHaveURL(/AdminMain$/);
    await expect(page.getByRole('heading', { name: 'Dashboard' })).toBeVisible();
    await expect(page.locator('.cms-user__name')).toHaveText('Demo Admin');

    // visiting the login page while signed in goes to the dashboard
    await page.goto('AdminLogin');
    await expect(page).toHaveURL(/AdminMain$/);

    await page.getByRole('link', { name: 'Log out' }).click();
    await expect(page).toHaveURL(/AdminLogin$/);
    await page.goto('AdminProject');
    await expect(page).toHaveURL(/AdminLogin$/);
  });

  test('login helper reaches the dashboard', async ({ page }) => {
    await login(page);
    await expect(page.getByRole('link', { name: /Dashboard/ })).toHaveAttribute('aria-current', 'page');
  });
});
