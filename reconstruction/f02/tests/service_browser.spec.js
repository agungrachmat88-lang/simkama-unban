const { chromium } = require('playwright');
const { spawn } = require('node:child_process');
const assert = require('node:assert/strict');

(async () => {
  const server = spawn('php', ['-S', '127.0.0.1:8089', 'reconstruction/f02/tests/service_browser_router.php'], { stdio: 'ignore' });
  const browser = await chromium.launch({ headless: true });
  try {
    let ready = false;
    for (let i = 0; i < 40; i++) {
      try { const r = await fetch('http://127.0.0.1:8089/layanan'); if (r.ok) { ready = true; break; } } catch {}
      await new Promise(resolve => setTimeout(resolve, 250));
    }
    assert.equal(ready, true, 'isolated service preview must start');
    const page = await browser.newPage({ viewport: { width: 1440, height: 900 } });
    const response = await page.goto('http://127.0.0.1:8089/layanan', { waitUntil: 'networkidle' });
    assert.equal(response.status(), 200);
    await page.locator('h1').filter({ hasText: 'Layanan Mahasiswa' }).waitFor();
    assert.equal(await page.locator('.item').count(), 2);
    assert.equal(await page.getByRole('link', { name: 'Panduan Surat Mahasiswa' }).getAttribute('href'), '/pages/panduan-surat-mahasiswa');
    assert.equal(await page.locator('html').evaluate(el => el.scrollWidth <= window.innerWidth), true);
    await page.screenshot({ path: 'artifacts/f02-p02-service-desktop.png', fullPage: true });
    await page.getByRole('searchbox', { name: 'Cari informasi' }).fill('Konsultasi');
    await page.getByRole('button', { name: 'Cari' }).click();
    assert.equal(await page.locator('.item').count(), 1);
    assert.equal(await page.getByRole('heading', { name: 'Konsultasi Kemahasiswaan' }).count(), 1);
    await page.setViewportSize({ width: 768, height: 1024 });
    await page.goto('http://127.0.0.1:8089/layanan', { waitUntil: 'networkidle' });
    assert.equal(await page.locator('html').evaluate(el => el.scrollWidth <= window.innerWidth), true, 'tablet must not overflow');
    await page.screenshot({ path: 'artifacts/f02-p02-service-tablet.png', fullPage: true });
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto('http://127.0.0.1:8089/layanan', { waitUntil: 'networkidle' });
    assert.equal(await page.locator('html').evaluate(el => el.scrollWidth <= window.innerWidth), true, 'mobile must not overflow');
    await page.screenshot({ path: 'artifacts/f02-p02-service-mobile.png', fullPage: true });
    const empty = await fetch('http://127.0.0.1:8089/layanan?search=not-found');
    assert.equal(empty.status, 200);
    assert.match(await empty.text(), /Belum ada informasi yang dipublikasikan/);
    console.log('F02-P02 Playwright: desktop/tablet/mobile, service links, search, empty state and overflow PASS');
  } finally {
    await browser.close();
    server.kill('SIGTERM');
  }
})().catch(error => { console.error(error); process.exit(1); });
