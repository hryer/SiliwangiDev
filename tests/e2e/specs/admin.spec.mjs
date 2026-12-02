// CMS flows: projects create/edit/multi-edit/delete with uploads, messages
// filter/sort/pagination/delete, categories and users.
import { test, expect } from '@playwright/test';
import { login, pngFile, watch, expectNoBrokenImages } from './helpers.mjs';

test.describe.configure({ mode: 'serial' });

const stamp = Date.now();
const TITLE = `E2E Project ${stamp}`;

async function sendContact(page, name) {
  await page.goto('');
  await page.getByLabel('Full name').fill(name);
  await page.getByLabel('Email', { exact: true }).fill('bulk@example.com');
  await page.getByLabel('Phone').fill('0811111111');
  await page.getByLabel('Message', { exact: true }).fill(`Pagination message from ${name}`);
  await page.getByRole('button', { name: 'Send message' }).click();
  await expect(page.getByRole('heading', { name: /on its way/ })).toBeVisible();
}

test.beforeEach(async ({ page }) => { await login(page); });

test('dashboard shows live counts and links', async ({ page }) => {
  const kpi = (name) => page.locator('.kpi').filter({ has: page.locator('.kpi__label', { hasText: new RegExp(`^${name}$`) }) }).locator('.kpi__value');
  expect(Number(await kpi('Projects').textContent())).toBeGreaterThanOrEqual(1);
  expect(Number(await kpi('Users').textContent())).toBe(3);
  await page.locator('a.kpi[href$="AdminMain/message"]').click();
  await expect(page).toHaveURL(/AdminMain\/message$/);
});

test('add project: validation keeps the input, bad files are rejected', async ({ page }) => {
  await page.goto('AdminProject/addProject');
  await page.getByLabel('Project title').fill(TITLE);
  await page.getByLabel('Author').fill('E2E Bot');
  await page.getByLabel('Description').fill('Kept after a failed upload');
  // a text file is not an allowed image
  await page.getByLabel('Project image').setInputFiles({ name: 'notes.txt', mimeType: 'text/plain', buffer: Buffer.from('hello') });
  await page.getByRole('button', { name: 'Add project' }).click();
  await expect(page).toHaveURL(/AdminProject\/addProject$/);
  await expect(page.getByRole('alert')).toContainText('not allowed');
  await expect(page.getByLabel('Project title')).toHaveValue(TITLE);
  await expect(page.getByLabel('Description')).toHaveValue('Kept after a failed upload');
});

test('add project with an image, it appears in the CMS and on the website', async ({ page }) => {
  const problems = watch(page);
  await page.goto('AdminProject/addProject');
  await page.getByLabel('Project title').fill(TITLE);
  await page.getByLabel('Category').selectOption('SEO');
  await page.getByLabel('Author').fill('E2E Bot');
  await page.getByLabel('Description').fill('Created by the end-to-end suite');
  await page.getByLabel('Link to project').fill('https://example.com/e2e');
  await page.getByLabel('Project image').setInputFiles(pngFile());
  await expect(page.locator('img#preview-new')).toBeVisible();
  await page.getByRole('button', { name: 'Add project' }).click();
  await expect(page).toHaveURL(/AdminProject$/);
  await expect(page.getByRole('status')).toContainText(`Project "${TITLE}" added.`);
  const row = page.locator('tr', { hasText: TITLE });
  await expect(row).toContainText('SEO');
  await expectNoBrokenImages(page);

  await page.goto('');
  const card = page.locator('.work', { hasText: TITLE });
  await expect(card).toBeVisible();
  await expect(card.getByRole('link', { name: /Visit/ })).toHaveAttribute('href', 'https://example.com/e2e');
  await expectNoBrokenImages(page);
  expect(problems).toEqual([]);
});

test('edit a single project, including a new image', async ({ page }) => {
  await page.goto('AdminProject');
  await page.getByRole('link', { name: TITLE }).click();
  await expect(page.getByRole('heading', { name: 'Edit project', level: 1 })).toBeVisible();
  const oldSrc = await page.locator('.file-drop__preview').getAttribute('src');
  await page.getByLabel('Project title').fill(`${TITLE} edited`);
  await page.getByLabel('Category').selectOption('Fullstack');
  await page.getByLabel('Project image').setInputFiles(pngFile('second.png'));
  await page.getByRole('button', { name: 'Save changes' }).click();
  await expect(page.getByRole('status')).toContainText('saved');
  const row = page.locator('tr', { hasText: `${TITLE} edited` });
  await expect(row).toContainText('Fullstack');
  const newSrc = await row.locator('img').getAttribute('src');
  expect(newSrc).not.toEqual(oldSrc);
  // the replaced image file was removed
  const gone = await page.request.get(oldSrc);
  expect(gone.status()).toBe(404);
});

test('a rejected image on edit is reported and nothing is saved', async ({ page }) => {
  await page.goto('AdminProject');
  await page.getByRole('link', { name: `${TITLE} edited` }).click();
  await page.getByLabel('Project title').fill('Should not be saved');
  await page.getByLabel('Project image').setInputFiles({ name: 'x.txt', mimeType: 'text/plain', buffer: Buffer.from('x') });
  await page.getByRole('button', { name: 'Save changes' }).click();
  await expect(page).toHaveURL(/editProjectSingle\/\d+$/);
  await expect(page.getByRole('alert')).toContainText('Nothing was saved');
  await page.goto('AdminProject');
  await expect(page.getByRole('link', { name: 'Should not be saved' })).toHaveCount(0);
});

test('multi-edit two projects at once', async ({ page }) => {
  await page.goto('AdminProject');
  const edit = page.getByRole('button', { name: 'Edit' });
  await expect(edit).toBeDisabled();
  await page.getByRole('checkbox', { name: `Select ${TITLE} edited` }).check();
  await page.getByRole('checkbox', { name: 'Select Clinic Landing Page' }).check();
  await expect(page.getByText('2 selected')).toBeVisible();
  await edit.click();
  await expect(page).toHaveURL(/editProject$/);
  await expect(page.locator('fieldset.edit-item')).toHaveCount(2);
  const authors = page.getByLabel('Author');
  await authors.nth(0).fill('Multi Editor');
  await authors.nth(1).fill('Shim Ermawan');
  await page.getByRole('button', { name: 'Save all' }).click();
  await expect(page.getByRole('status')).toContainText('2 projects saved.');
  await expect(page.locator('tr', { hasText: `${TITLE} edited` })).toContainText('Multi Editor');
});

test('filter and sort the projects table', async ({ page }) => {
  await page.goto('AdminProject');
  await page.getByLabel('Filter projects on this page').fill('clinic');
  await expect(page.locator('#projects-table tbody tr:visible')).toHaveCount(1);
  await page.getByLabel('Filter projects on this page').fill('zzz-nothing');
  await expect(page.getByText('No projects on this page match your filter.')).toBeVisible();
  await page.getByLabel('Filter projects on this page').fill('');
  await page.getByRole('button', { name: 'Project', exact: false }).first().click();
  const titles = await page.locator('#projects-table tbody tr:visible .table__primary').allTextContents();
  expect(titles).toEqual([...titles].sort((a, b) => a.localeCompare(b, undefined, { sensitivity: 'base' })));
});

test('delete a project through the confirm dialog (cancel, then confirm)', async ({ page }) => {
  await page.goto('AdminProject');
  await page.getByRole('checkbox', { name: `Select ${TITLE} edited` }).check();
  await page.getByRole('button', { name: 'Delete' }).click();
  const dialog = page.getByRole('dialog', { name: 'Are you sure?' });
  await expect(dialog).toContainText('1 project');
  await dialog.getByRole('button', { name: 'Cancel' }).click();
  await expect(dialog).toBeHidden();
  await expect(page.getByRole('link', { name: `${TITLE} edited` })).toBeVisible();

  await page.getByRole('button', { name: 'Delete' }).click();
  await dialog.getByRole('button', { name: 'Yes, delete' }).click();
  await expect(page.getByRole('status')).toContainText('1 project deleted.');
  await expect(page.getByRole('link', { name: `${TITLE} edited` })).toHaveCount(0);
  await page.goto('');
  await expect(page.locator('.work', { hasText: TITLE })).toHaveCount(0);
});

test('categories and users pages list the data', async ({ page }) => {
  await page.goto('AdminCategories');
  for (const c of ['Fullstack', 'SEO', 'Web Design', 'Web Programming']) {
    await expect(page.locator('#categories-table')).toContainText(c);
  }
  await page.goto('AdminUsers');
  await expect(page.locator('#users-table tbody tr:not(.table__nomatch)')).toHaveCount(3);
  await page.getByLabel('Filter users').fill('shim');
  await expect(page.locator('#users-table tbody tr:visible')).toHaveCount(1);
});

test('messages: pagination, filter, select-all and delete', async ({ page, context }) => {
  // make sure there are more than 10 messages so a second page exists
  const visitor = await context.newPage();
  const names = [];
  for (let i = 0; i < 6; i++) { names.push(`Bulk ${stamp}-${i}`); await sendContact(visitor, names[i]); }
  await visitor.close();

  await page.goto('AdminMain/message');
  await expect(page.getByRole('navigation', { name: 'Pagination' })).toBeVisible();
  await expect(page.locator('#messages-table tbody tr.has-check')).toHaveCount(10);
  await page.getByRole('link', { name: '2', exact: true }).click();
  await expect(page).toHaveURL(/message\?page=2$/);
  await expect(page.locator('.pagination [aria-current="page"]')).toHaveText('2');
  await page.goto('AdminMain/message?page=99');
  await expect(page.locator('.pagination [aria-current="page"]')).toHaveText(/\d+/);

  await page.goto('AdminMain/message');
  await page.getByLabel('Filter messages on this page').fill(`Bulk ${stamp}`);
  await expect(page.locator('#messages-table tbody tr.has-check:visible')).toHaveCount(6);
  await page.getByRole('checkbox', { name: 'Select all messages on this page' }).check();
  await expect(page.getByText('6 selected')).toBeVisible();
  await page.getByRole('button', { name: 'Delete' }).click();
  await page.getByRole('dialog').getByRole('button', { name: 'Yes, delete' }).click();
  await expect(page.getByRole('status')).toContainText('6 messages deleted.');
  await expect(page.locator('tr', { hasText: `Bulk ${stamp}` })).toHaveCount(0);
});

test('bulk actions without a selection are refused server-side', async ({ page }) => {
  await page.goto('AdminProject');
  await page.evaluate(() => {
    const f = document.forms.frm; f.action = f.action.replace(/editProject$/, 'delete_mul'); HTMLFormElement.prototype.submit.call(f);
  });
  await expect(page.getByRole('alert')).toContainText('Select at least one project');
});
