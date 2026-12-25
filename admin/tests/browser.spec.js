const { test, expect } = require('@playwright/test');

const fullCaps = {
  dashboard_view: true,
  page_read: true,
  page_create: true,
  page_edit: true,
  page_preview: true,
  page_publish: true
};
const pageDetail = {
  id: 42,
  slug: 'tentang-simkama',
  title: 'Tentang SIMKAMA',
  summary: 'Ringkasan halaman',
  body: '<img src=x onerror=alert(1)> Isi teks aman.',
  page_type: 'GENERAL',
  status: 'DRAFT',
  valid_until: null,
  updated_at: '2026-12-25 08:00:00'
};
const json = data => ({ status: 200, contentType: 'application/json', body: JSON.stringify(data) });

async function mockWorkspace(page, caps = fullCaps) {
  await page.route('**/api/v1/auth/session', route => route.fulfill(json({
    authenticated: true,
    user: { id: 7, username: 'synthetic.operator' },
    csrf_token: 'c'.repeat(64),
    expires_in: 3600,
    capabilities: caps
  })));
  await page.route('**/api/v1/cms/dashboard', route => route.fulfill(json({
    draft_count: 2, published_count: 4, expiring_soon_count: 1
  })));
  await page.route('**/api/v1/cms/pages**', async route => {
    const req = route.request();
    const url = new URL(req.url());
    const path = url.pathname;
    if (path === '/api/v1/cms/pages' && req.method() === 'GET') {
      return route.fulfill(json({ items: [pageDetail], page: 1, per_page: 20, total: 1, pages: 1 }));
    }
    if (path === '/api/v1/cms/pages' && req.method() === 'POST') {
      return route.fulfill({ ...json({ page_id: 42, status: 'DRAFT' }) });
    }
    if (path === '/api/v1/cms/pages/42/preview' && req.method() === 'GET') {
      return route.fulfill(json(pageDetail));
    }
    if (path === '/api/v1/cms/pages/42' && req.method() === 'GET') {
      return route.fulfill(json(pageDetail));
    }
    if (path === '/api/v1/cms/pages/42' && req.method() === 'PUT') {
      return route.fulfill(json({ ok: true }));
    }
    if (path === '/api/v1/cms/pages/42/publish' && req.method() === 'POST') {
      return route.fulfill(json({ ok: true }));
    }
    return route.fulfill({ status: 404, contentType: 'application/json', body: '{"error":"not_found"}' });
  });
}

test('admin dashboard renders actual API values and keyboard navigation works', async ({ page }) => {
  await mockWorkspace(page);
  await page.setViewportSize({ width: 1280, height: 900 });
  await page.goto('/admin/');
  await expect(page.getByRole('heading', { name: 'Ringkasan' })).toBeVisible();
  await expect(page.locator('#draftCount')).toHaveText('2');
  await expect(page.locator('#publishedCount')).toHaveText('4');
  await expect(page.locator('#expiryCount')).toHaveText('1');
  await page.keyboard.press('Tab');
  await expect(page.locator(':focus')).toBeVisible();
});

test('permission-aware navigation hides unauthorized page creation', async ({ page }) => {
  await mockWorkspace(page, {
    dashboard_view: true, page_read: true, page_create: false,
    page_edit: false, page_preview: false, page_publish: false
  });
  await page.goto('/admin/');
  await expect(page.getByRole('heading', { name: 'Ringkasan' })).toBeVisible();
  await expect(page.locator('#newPage')).toBeHidden();
  await expect(page.locator('#createTop')).toBeHidden();
  await expect(page.locator('[data-view="pages"]')).toBeVisible();
});

test('draft editor previews inert text, calls protected preview and confirms publish', async ({ page }) => {
  let published = false;
  await mockWorkspace(page);
  await page.route('**/api/v1/cms/pages/42/publish', async route => {
    published = true;
    await route.fulfill(json({ ok: true }));
  });
  await page.goto('/admin/');
  await page.getByRole('button', { name: /Buat Halaman/ }).click();
  await page.getByLabel('Judul halaman').fill('Tentang SIMKAMA');
  await page.getByLabel('Slug URL').fill('tentang-simkama');
  await page.getByLabel('Isi halaman').fill('<img src=x onerror=alert(1)> Isi teks aman.');
  await page.getByRole('button', { name: 'Pratinjau' }).click();
  await expect(page.locator('#previewPanel')).toBeVisible();
  await expect(page.locator('.preview-banner')).toContainText('belum dipublikasikan');
  await expect(page.locator('#previewBody')).toHaveText('<img src=x onerror=alert(1)> Isi teks aman.');
  await expect(page.locator('#previewBody img')).toHaveCount(0);
  await page.getByRole('button', { name: 'Simpan draft' }).click();
  await expect(page.getByRole('heading', { name: 'Edit Halaman' })).toBeVisible();
  await expect(page.getByRole('button', { name: 'Publikasikan' })).toBeVisible();
  await page.getByRole('button', { name: 'Pratinjau' }).click();
  await expect(page.locator('#previewBody')).toHaveText(pageDetail.body);
  page.once('dialog', dialog => dialog.accept());
  await page.getByRole('button', { name: 'Publikasikan' }).click();
  await expect.poll(() => published).toBe(true);
});


test('login form establishes PHP session and restores capability-aware workspace', async ({ page }) => {
  let sessionCalls = 0;
  await page.route('**/api/v1/auth/session', route => {
    sessionCalls += 1;
    if (sessionCalls === 1) return route.fulfill({ status: 401, contentType: 'application/json', body: '{"error":"authentication_required"}' });
    return route.fulfill(json({
      authenticated: true,
      user: { id: 7, username: 'synthetic.operator' },
      csrf_token: 'd'.repeat(64),
      expires_in: 3600,
      capabilities: fullCaps
    }));
  });
  await page.route('**/api/v1/auth/login', route => route.fulfill(json({ authenticated: true })));
  await page.route('**/api/v1/cms/dashboard', route => route.fulfill(json({ draft_count: 0, published_count: 0, expiring_soon_count: 0 })));
  await page.route('**/api/v1/cms/pages**', route => route.fulfill(json({ items: [], page: 1, per_page: 20, total: 0, pages: 0 })));
  await page.goto('/admin/');
  await expect(page.getByRole('heading', { name: /Admin Workspace/ })).toBeVisible();
  await page.getByLabel('Username / email').fill('synthetic.operator');
  await page.getByLabel('Password').fill('synthetic-password');
  await page.getByRole('button', { name: /Masuk ke dashboard/ }).click();
  await expect(page.getByRole('heading', { name: 'Ringkasan' })).toBeVisible();
  expect(sessionCalls).toBe(2);
});

test('mobile layout has no horizontal overflow and preserves navigation', async ({ page }) => {
  await mockWorkspace(page);
  await page.setViewportSize({ width: 390, height: 844 });
  await page.goto('/admin/');
  await expect(page.getByRole('heading', { name: 'Ringkasan' })).toBeVisible();
  const width = await page.evaluate(() => document.documentElement.scrollWidth);
  expect(width).toBeLessThanOrEqual(390);
  await page.getByRole('button', { name: /Manajemen Halaman/ }).click();
  await expect(page.getByRole('heading', { name: 'Manajemen Halaman' })).toBeVisible();
});
