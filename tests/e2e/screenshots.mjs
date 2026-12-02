// Walks every page of the app (logged out and logged in as the CMS admin) and
// saves full-page JPEG screenshots for desktop and mobile.
//
//   BASE_URL=http://127.0.0.1:19140/ OUT_DIR=/path/to/before \
//   RESET_CMD="docker exec <web-container> demo-reset" node screenshots.mjs
//
// RESET_CMD (optional) runs before each viewport so both sets start from the
// same seed data (the walk submits the contact form and deletes messages).
// The same script is used for the "before" and "after" sets, so it only relies
// on things both UIs share: URLs, form field names and the `frm` list forms.
// States that only exist in one UI (e.g. a modal) are skipped when absent.
import { chromium } from '@playwright/test';
import { execSync } from 'node:child_process';
import { mkdirSync } from 'node:fs';
import path from 'node:path';

const BASE = (process.env.BASE_URL || 'http://127.0.0.1:19140/').replace(/\/?$/, '/');
const OUT = process.env.OUT_DIR || path.resolve('screenshots');
const RESET = process.env.RESET_CMD || '';
const ONLY = process.env.ONLY ? process.env.ONLY.split(',') : null;

const VIEWPORTS = {
  desktop: { viewport: { width: 1440, height: 900 }, deviceScaleFactor: 2 },
  mobile: { viewport: { width: 390, height: 844 }, deviceScaleFactor: 3, isMobile: true, hasTouch: true },
};

const STILL_CSS = `*,*::before,*::after{animation-duration:0s!important;animation-delay:0s!important;
  transition-duration:0s!important;transition-delay:0s!important;caret-color:transparent!important;scroll-behavior:auto!important}
  .wow{visibility:visible!important}`;

async function settle(page) {
  await page.waitForLoadState('load');
  await page.addStyleTag({ content: STILL_CSS }).catch(() => {});
  // Scroll through the page so lazy/scroll-triggered content is rendered.
  await page.evaluate(async () => {
    const step = Math.max(200, Math.floor(window.innerHeight * 0.8));
    for (let y = 0; y < document.documentElement.scrollHeight; y += step) {
      window.scrollTo(0, y);
      await new Promise((r) => setTimeout(r, 60));
    }
    window.scrollTo(0, 0);
  });
  await page.evaluate(() => document.fonts && document.fonts.ready);
  await page.evaluate(async () => {
    await Promise.all([...document.images].filter((i) => !i.complete).map((i) =>
      new Promise((r) => { i.onload = i.onerror = r; setTimeout(r, 4000); })));
  });
  await page.waitForTimeout(300);
}

async function shot(page, dir, id) {
  await settle(page);
  const file = path.join(dir, `${id}.jpg`);
  await page.screenshot({ path: file, fullPage: true, type: 'jpeg', quality: 90, animations: 'disabled', timeout: 120000 });
  console.log('saved', file);
}

async function submitForm(page, fieldSelector, action) {
  await Promise.all([
    page.waitForNavigation(),
    page.evaluate(([sel, act]) => {
      const f = document.querySelector(sel).form;
      if (act) f.action = act;
      f.noValidate = true;
      HTMLFormElement.prototype.submit.call(f);
    }, [fieldSelector, action ? BASE + action : '']),
  ]);
}

// Set a field's value through the DOM: works even when the old UI keeps the
// form invisible until a scroll animation runs.
async function setField(page, sel, value) {
  await page.evaluate(([s, v]) => {
    const el = document.querySelector(s);
    el.value = v;
    el.dispatchEvent(new Event('input', { bubbles: true }));
  }, [sel, value]);
}

async function login(page) {
  await page.goto(BASE + 'AdminLogin');
  await page.fill('[name=username]', 'demo');
  await page.fill('[name=pass]', 'demo1234');
  await Promise.all([page.waitForURL(/AdminMain/i), page.press('[name=pass]', 'Enter')]);
}

// Each step returns false when the state does not exist in this UI.
const PAGES = [
  ['home', async (p) => { await p.goto(BASE); }],
  ['home-project-modal', async (p) => {
    await p.goto(BASE);
    const btn = p.locator('[data-project-open]').first();
    if (!(await btn.count())) return false;
    await btn.scrollIntoViewIfNeeded();
    await btn.click();
    await p.locator('dialog[open]').waitFor();
  }],
  ['blog', async (p) => { await p.goto(BASE + 'blog'); }],
  ['blog-post', async (p) => { await p.goto(BASE + 'blog/detail/tutorial-membuat-website-responsive'); }],
  ['contact-error', async (p) => {
    await p.goto(BASE);
    await setField(p, '[name=fname]', 'Test Visitor');
    await setField(p, '[name=femail]', 'not-an-email');
    await submitForm(p, '[name=fname]');
  }],
  ['contact-thanks', async (p) => {
    await p.goto(BASE);
    await setField(p, '[name=fname]', 'Rina Kusuma');
    await setField(p, '[name=femail]', 'rina@example.com');
    await setField(p, '[name=fphone]', '081200001111');
    await setField(p, '[name=fmessage]', 'Hello, we would like a quote for a new company profile website.');
    await submitForm(p, '[name=fname]');
  }],
  ['not-found', async (p) => { await p.goto(BASE + 'this-page-does-not-exist'); }],
  ['admin-login', async (p) => { await p.goto(BASE + 'AdminLogin'); }],
  ['admin-login-error', async (p) => {
    await p.goto(BASE + 'AdminLogin');
    await p.fill('[name=username]', 'demo');
    await p.fill('[name=pass]', 'wrong-password');
    await Promise.all([p.waitForNavigation(), p.press('[name=pass]', 'Enter')]);
  }],
  ['admin-dashboard', async (p) => { await login(p); }, true],
  ['admin-messages', async (p) => { await p.goto(BASE + 'AdminMain/message'); }, true],
  ['admin-messages-search', async (p) => {
    await p.goto(BASE + 'AdminMain/message');
    // The old UI hides its search box in the collapsed mobile navbar: drive it through the DOM.
    await p.evaluate(() => {
      const el = document.querySelector('input[data-filter]') || document.querySelector('input.search-form');
      el.value = 'website';
      el.dispatchEvent(new Event('input', { bubbles: true }));
      el.dispatchEvent(new KeyboardEvent('keyup', { bubbles: true }));
    });
  }, true],
  ['admin-projects', async (p) => { await p.goto(BASE + 'AdminProject'); }, true],
  ['admin-projects-delete-confirm', async (p) => {
    await p.goto(BASE + 'AdminProject');
    const del = p.locator('[data-confirm-delete]').first();
    if (!(await del.count())) return false;
    await p.locator('input[name="chk[]"]').nth(1).check();
    await del.click();
    await p.locator('dialog[open]').waitFor();
  }, true],
  ['admin-project-add', async (p) => { await p.goto(BASE + 'AdminProject/addProject'); }, true],
  ['admin-project-add-error', async (p) => {
    await p.goto(BASE + 'AdminProject/addProject');
    await setField(p, '[name=title]', 'Project without an image');
    await submitForm(p, '[name=title]');
  }, true],
  ['admin-project-edit', async (p) => { await p.goto(BASE + 'AdminProject/editProjectSingle/2'); }, true],
  ['admin-project-edit-multi', async (p) => {
    await p.goto(BASE + 'AdminProject');
    const boxes = p.locator('input[name="chk[]"]');
    await boxes.nth(0).check();
    await boxes.nth(1).check();
    await submitForm(p, 'input[name="chk[]"]', 'AdminProject/editProject');
  }, true],
  ['admin-categories', async (p) => { await p.goto(BASE + 'AdminCategories'); }, true],
  ['admin-users', async (p) => { await p.goto(BASE + 'AdminUsers'); }, true],
  ['admin-messages-empty', async (p) => {
    await p.goto(BASE + 'AdminMain/message');
    await p.evaluate(() => document.querySelectorAll('input[name="chk[]"]').forEach((c) => { c.checked = true; }));
    await submitForm(p, 'input[name="chk[]"]', 'AdminMain/delete_mul');
    await p.waitForURL(/AdminMain\/message/i);
    await p.goto(BASE + 'AdminMain/message');
  }, true],
];

const browser = await chromium.launch({ headless: true });
try {
  for (const [name, opts] of Object.entries(VIEWPORTS)) {
    if (RESET) execSync(RESET, { stdio: 'inherit' });
    const dir = path.join(OUT, name);
    mkdirSync(dir, { recursive: true });
    const ctx = await browser.newContext({ ...opts, reducedMotion: 'reduce' });
    const page = await ctx.newPage();
    page.on('dialog', (d) => d.accept());
    for (const [id, step] of PAGES) {
      if (ONLY && !ONLY.includes(id)) {
        if (id === 'admin-dashboard') await login(page);
        continue;
      }
      const res = await step(page);
      if (res === false) { console.log('skip', name, id, '(state not present in this UI)'); continue; }
      await shot(page, dir, id);
    }
    await ctx.close();
  }
} finally {
  await browser.close();
}
