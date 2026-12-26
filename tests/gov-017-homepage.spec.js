const http = require('node:http');
const fs = require('node:fs');
const path = require('node:path');
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

const root = path.resolve(__dirname, '..');
const artifacts = path.join(root, 'artifacts');
fs.mkdirSync(artifacts, { recursive: true });
const mime = {
  '.html': 'text/html; charset=utf-8',
  '.css': 'text/css; charset=utf-8',
  '.js': 'text/javascript; charset=utf-8',
  '.webp': 'image/webp',
  '.png': 'image/png',
  '.jpg': 'image/jpeg',
  '.jpeg': 'image/jpeg',
  '.svg': 'image/svg+xml'
};

const server = http.createServer((req, res) => {
  const pathname = decodeURIComponent(new URL(req.url, 'http://127.0.0.1').pathname);
  const relative = pathname === '/' ? 'index.html' : pathname.replace(/^\/+/, '');
  const file = path.resolve(root, relative);
  if (!file.startsWith(root + path.sep) && file !== path.join(root, 'index.html')) {
    res.writeHead(403).end('Forbidden');
    return;
  }
  fs.readFile(file, (error, bytes) => {
    if (error) {
      res.writeHead(error.code === 'ENOENT' ? 404 : 500).end('Not found');
      return;
    }
    res.writeHead(200, { 'content-type': mime[path.extname(file).toLowerCase()] || 'application/octet-stream' });
    res.end(bytes);
  });
});

(async () => {
  await new Promise((resolve, reject) => {
    server.once('error', reject);
    server.listen(8080, '127.0.0.1', resolve);
  });
  const browser = await chromium.launch({ headless: true });
  try {
    const page = await browser.newPage({ viewport: { width: 1440, height: 960 } });
    const pageErrors = [];
    page.on('pageerror', error => pageErrors.push(error.message));

    const response = await page.goto('http://127.0.0.1:8080/', { waitUntil: 'domcontentloaded' });
    assert.equal(response.status(), 200, 'homepage must return HTTP 200');
    await page.locator('#hero-title').waitFor();
    assert.equal(await page.locator('h1').count(), 1, 'one primary page heading');
    assert.equal(await page.locator('html').evaluate(el => el.scrollWidth <= window.innerWidth), true, 'desktop must not overflow');
    assert.equal(await page.locator('#links').isVisible(), true, 'desktop navigation must be visible');
    assert.equal(await page.locator('#toggle').isVisible(), false, 'desktop menu toggle must be hidden');

    const requiredIds = [
      'profil', 'tentang-simkama', 'informasi', 'pengembangan', 'organisasi',
      'prestasi', 'beasiswa', 'galeri', 'layanan', 'alumni', 'sumber-daya',
      'unduhan', 'pencarian', 'aspirasi', 'kontak'
    ];
    for (const id of requiredIds) {
      assert.equal(await page.locator('#' + id).count(), 1, 'required homepage section #' + id);
    }

    const brokenAnchors = await page.locator('a[href^="#"]').evaluateAll(links =>
      links.map(link => link.getAttribute('href')).filter(href => href === '#' || !document.getElementById(href.slice(1)))
    );
    assert.deepEqual(brokenAnchors, [], 'all in-page navigation anchors must resolve');
    assert.equal(await page.locator('a[href="#portal"]').count(), 0, 'no dead portal anchor');
    assert.equal(await page.locator('#aspirasi form').count(), 0, 'aspiration section must not collect data before privacy governance');
    assert.match(await page.locator('#aspirasi').innerText(), /Kanal aspirasi belum diaktifkan/);
    assert.match(await page.locator('#pencarian').innerText(), /Pencarian belum diaktifkan/);
    assert.match(await page.locator('#unduhan').innerText(), /Belum ada dokumen publik/);
    await page.screenshot({ path: path.join(artifacts, 'f01-homepage-desktop.png'), fullPage: true });

    await page.setViewportSize({ width: 768, height: 1024 });
    assert.equal(await page.locator('html').evaluate(el => el.scrollWidth <= window.innerWidth), true, 'tablet must not overflow');
    assert.equal(await page.locator('#toggle').isVisible(), true, 'tablet must use the compact navigation toggle');
    assert.equal(await page.locator('#links').isVisible(), false, 'tablet navigation must be collapsed initially');
    await page.screenshot({ path: path.join(artifacts, 'f01-homepage-tablet.png'), fullPage: true });

    await page.setViewportSize({ width: 390, height: 844 });
    assert.equal(await page.locator('html').evaluate(el => el.scrollWidth <= window.innerWidth), true, 'mobile must not overflow');
    const toggle = page.locator('#toggle');
    await toggle.click();
    assert.equal(await toggle.getAttribute('aria-expanded'), 'true', 'mobile menu exposes expanded state');
    await page.getByRole('link', { name: 'Alumni', exact: true }).click();
    assert.equal(new URL(page.url()).hash, '#alumni', 'mobile navigation reaches the Alumni section');
    assert.equal(await toggle.getAttribute('aria-expanded'), 'false', 'mobile menu closes after navigation');
    await page.screenshot({ path: path.join(artifacts, 'f01-homepage-mobile.png'), fullPage: true });

    assert.deepEqual(pageErrors, [], 'homepage must not throw browser JavaScript errors');
    console.log('F-01 Playwright: desktop/tablet/mobile, full feature anchors, no overflow, safe empty states and mobile navigation PASS');
  } finally {
    await browser.close();
    await new Promise(resolve => server.close(resolve));
  }
})().catch(error => {
  console.error(error);
  process.exit(1);
});
