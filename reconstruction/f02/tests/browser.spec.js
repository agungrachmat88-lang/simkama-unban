const { chromium } = require('playwright');
const { spawn } = require('node:child_process');
const assert = require('node:assert/strict');

(async () => {
  const server = spawn('php', ['-S', '127.0.0.1:8087', 'reconstruction/f02/tests/browser_router.php'], { stdio: 'ignore' });
  const browser = await chromium.launch({ headless: true });
  try {
    let ready = false;
    for (let i = 0; i < 40; i++) {
      try { const r = await fetch('http://127.0.0.1:8087/organisasi'); if (r.ok) { ready = true; break; } } catch {}
      await new Promise(resolve => setTimeout(resolve, 250));
    }
    assert.equal(ready, true, 'temporary PHP preview server must start');
    const page = await browser.newPage({ viewport: { width: 1440, height: 900 } });
    const response = await page.goto('http://127.0.0.1:8087/organisasi', { waitUntil: 'networkidle' });
    assert.equal(response.status(), 200);
    await page.getByRole('heading', { name: 'Organisasi & UKM' }).waitFor();
    assert.equal(await page.locator('.item').count(), 2);
    let keyboardReachedSearch = false;
    for (let i = 0; i < 8; i++) {
      await page.keyboard.press('Tab');
      keyboardReachedSearch = await page.evaluate(() => document.activeElement?.getAttribute('aria-label') === 'Cari organisasi atau UKM');
      if (keyboardReachedSearch) break;
    }
    assert.equal(keyboardReachedSearch, true, 'search field must be reachable by keyboard');
    assert.equal(await page.locator('html').evaluate(el => el.scrollWidth <= window.innerWidth), true, 'desktop must not overflow horizontally');
    await page.screenshot({ path: 'artifacts/f02-p03-desktop.png', fullPage: true });
    await page.getByRole('link', { name: 'Fixture Organisasi Mahasiswa' }).click();
    await page.getByText('Deskripsi publik yang telah disetujui untuk pengujian browser.').waitFor();
    assert.equal(page.url().includes('code=ORG-CI-A'), true);
    await page.setViewportSize({ width: 768, height: 1024 });
    await page.goto('http://127.0.0.1:8087/organisasi', { waitUntil: 'networkidle' });
    assert.equal(await page.locator('html').evaluate(el => el.scrollWidth <= window.innerWidth), true, 'tablet must not overflow horizontally');
    assert.equal(await page.locator('.items').evaluate(el => getComputedStyle(el).gridTemplateColumns.split(' ').length), 2, 'tablet cards must use two columns');
    await page.screenshot({ path: 'artifacts/f02-p03-tablet.png', fullPage: true });
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto('http://127.0.0.1:8087/organisasi', { waitUntil: 'networkidle' });
    assert.equal(await page.locator('html').evaluate(el => el.scrollWidth <= window.innerWidth), true, 'mobile must not overflow horizontally');
    assert.equal(await page.locator('.items').evaluate(el => getComputedStyle(el).gridTemplateColumns.split(' ').length), 1, 'mobile cards must use one column');
    await page.getByRole('searchbox', { name: 'Cari organisasi atau UKM' }).fill('Fixture Unit');
    await page.getByRole('button', { name: 'Cari' }).click();
    assert.equal(await page.locator('.item').count(), 1);
    assert.equal(await page.getByRole('heading', { name: 'Fixture Unit Kegiatan Mahasiswa' }).count(), 1);
    await page.screenshot({ path: 'artifacts/f02-p03-mobile.png', fullPage: true });
    const headers = await (await fetch('http://127.0.0.1:8087/organisasi')).headers;
    assert.equal(headers.get('x-content-type-options'), 'nosniff');
    assert.equal(headers.get('x-frame-options'), 'DENY');
    console.log('F02-P03 Playwright browser contract PASS: desktop, tablet, mobile, no horizontal overflow, directory, detail, search, keyboard focus and security headers.');
  } finally {
    await browser.close();
    server.kill('SIGTERM');
  }
})().catch(error => { console.error(error); process.exit(1); });
