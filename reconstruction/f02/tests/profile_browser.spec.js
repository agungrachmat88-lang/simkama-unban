const { chromium } = require('playwright');
const { spawn } = require('node:child_process');
const assert = require('node:assert/strict');

(async () => {
  const server = spawn('php', ['-S', '127.0.0.1:8088', 'reconstruction/f02/tests/profile_browser_router.php'], { stdio: 'ignore' });
  const browser = await chromium.launch({ headless: true });
  try {
    let ready = false;
    for (let i = 0; i < 40; i++) {
      try { const r = await fetch('http://127.0.0.1:8088/profil'); if (r.ok) { ready = true; break; } } catch {}
      await new Promise(resolve => setTimeout(resolve, 250));
    }
    assert.equal(ready, true, 'isolated profile preview must start');
    const page = await browser.newPage({ viewport: { width: 1440, height: 900 } });
    const response = await page.goto('http://127.0.0.1:8088/profil', { waitUntil: 'networkidle' });
    assert.equal(response.status(), 200);
    await page.locator('h1').filter({ hasText: 'Profil Kemahasiswaan' }).waitFor();
    assert.equal(await page.locator('.item').count(), 2);
    assert.equal(await page.getByRole('link', { name: 'Profil Kemahasiswaan' }).getAttribute('href'), '/pages/profil-kemahasiswaan');
    assert.equal(await page.locator('html').evaluate(el => el.scrollWidth <= window.innerWidth), true);
    await page.screenshot({ path: 'artifacts/f02-p01-profile-desktop.png', fullPage: true });
    await page.getByRole('searchbox', { name: 'Cari informasi' }).fill('Tata Kelola');
    await page.getByRole('button', { name: 'Cari' }).click();
    assert.equal(await page.locator('.item').count(), 1);
    assert.equal(await page.getByRole('heading', { name: 'Tata Kelola Kemahasiswaan' }).count(), 1);
    await page.setViewportSize({ width: 768, height: 1024 });
    await page.goto('http://127.0.0.1:8088/profil', { waitUntil: 'networkidle' });
    assert.equal(await page.locator('html').evaluate(el => el.scrollWidth <= window.innerWidth), true, 'tablet must not overflow');
    await page.screenshot({ path: 'artifacts/f02-p01-profile-tablet.png', fullPage: true });
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto('http://127.0.0.1:8088/profil', { waitUntil: 'networkidle' });
    assert.equal(await page.locator('html').evaluate(el => el.scrollWidth <= window.innerWidth), true, 'mobile must not overflow');
    await page.screenshot({ path: 'artifacts/f02-p01-profile-mobile.png', fullPage: true });
    const emptyServer = await fetch('http://127.0.0.1:8088/profil?search=not-found');
    assert.equal(emptyServer.status, 200);
    assert.match(await emptyServer.text(), /Belum ada informasi yang dipublikasikan/);
    console.log('F02-P01 Playwright: desktop/tablet/mobile, profile links, search, empty state and overflow PASS');
  } finally {
    await browser.close();
    server.kill('SIGTERM');
  }
})().catch(error => { console.error(error); process.exit(1); });
