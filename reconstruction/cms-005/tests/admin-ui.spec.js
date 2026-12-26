const http = require('http');
const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');

const ROOT = path.resolve(__dirname, '../../..');
const MIME = { '.html':'text/html; charset=utf-8', '.css':'text/css; charset=utf-8', '.js':'application/javascript; charset=utf-8' };
let assertions = 0;
function check(value, message) { if (!value) throw new Error(message); assertions++; }
function json(route, status, body) { return route.fulfill({ status, contentType:'application/json', body:JSON.stringify(body) }); }

async function main() {
  const server = http.createServer((req,res) => {
    const url = new URL(req.url, 'http://127.0.0.1:4173');
    const relative = url.pathname === '/' ? 'index.html' : url.pathname.replace(/^\/+/, '');
    const file = path.resolve(ROOT, relative);
    if (!file.startsWith(ROOT + path.sep)) { res.writeHead(403); res.end(); return; }
    fs.readFile(file, (err, data) => {
      if (err) { res.writeHead(404); res.end(); return; }
      res.writeHead(200, { 'Content-Type': MIME[path.extname(file)] || 'application/octet-stream' });
      res.end(data);
    });
  });
  await new Promise(resolve => server.listen(4173,'127.0.0.1',resolve));
  const browser = await chromium.launch({ headless:true });
  try {
    const context = await browser.newContext({ viewport:{width:1365,height:900} });
    const page = await context.newPage();
    let loggedIn = false;
    let csrf = 'csrf-test-memory-only';
    let createPayload = null;
    let updatePayload = null;
    const seoPayloads = [];
    let failNextUpdate = true;
    let publishCalled = false;
    let sessionCalls = 0;
    await page.route('**/api/v1/**', async route => {
      const req = route.request();
      const url = new URL(req.url());
      const method = req.method();
      const body = req.postDataJSON?.() || {};
      if (url.pathname === '/api/v1/auth/session' && method === 'POST') {
        sessionCalls++;
        if (!loggedIn) return json(route,401,{error:'authentication_required'});
        return json(route,200,{authenticated:true,username:'cms.editor',csrf_token:csrf,expires_in:7000,permissions:{
          CMS_DASHBOARD_VIEW:true,CMS_PAGE_READ:true,CMS_PAGE_CREATE:true,CMS_PAGE_EDIT:true,CMS_PAGE_PREVIEW:true,CMS_PAGE_PUBLISH:true
        }});
      }
      if (url.pathname === '/api/v1/auth/login' && method === 'POST') {
        check(body.username === 'cms.editor' && body.password === 'correct-password','Login payload mismatch');
        loggedIn = true;
        return json(route,200,{authenticated:true,csrf_token:csrf,expires_in:7000});
      }
      if (url.pathname === '/api/v1/auth/logout' && method === 'POST') {
        publishCalled = publishCalled;
        loggedIn = false;
        return json(route,200,{authenticated:false});
      }
      if (!loggedIn) return json(route,401,{error:'authentication_required'});
      if (url.pathname === '/api/v1/cms/dashboard' && method === 'GET') return json(route,200,{draft_count:2,published_count:3,expiring_soon_count:1});
      if (url.pathname === '/api/v1/cms/pages' && method === 'GET') return json(route,200,{items:[
        {id:1,title:'Panduan Editor',slug:'panduan-editor',status:'DRAFT',updated_at:'2026-12-25 08:00:00',page_type:'GENERAL'},
        {id:2,title:'Tentang Portal',slug:'tentang-portal',status:'PUBLISHED',updated_at:'2026-12-24 08:00:00',page_type:'GENERAL'}
      ],page:1,page_size:20,total:2,page_count:1});
      if (url.pathname === '/api/v1/cms/pages' && method === 'POST') {
        createPayload = body;
        check(req.headers()['x-csrf-token'] === csrf,'Create request omitted CSRF token');
        return json(route,201,{page_id:10,status:'DRAFT'});
      }
      if (url.pathname === '/api/v1/cms/pages/1' && method === 'GET') return json(route,200,{id:1,title:'Panduan Editor',slug:'panduan-editor',summary:'Ringkasan',body:'Teks awal',page_type:'GENERAL',status:'DRAFT',valid_until:null,seo:{seo_title:'Judul SEO',seo_description:'Deskripsi SEO',canonical_path:'/pages/panduan-editor',robots_index:1,robots_follow:1}});
      if (url.pathname === '/api/v1/cms/pages/2' && method === 'GET') return json(route,200,{id:2,title:'Tentang Portal',slug:'tentang-portal',summary:'Ringkasan',body:'Konten terbit',page_type:'GENERAL',status:'PUBLISHED',seo:{seo_title:'',seo_description:'',canonical_path:null,robots_index:1,robots_follow:1}});
      if (/^\/api\/v1\/cms\/pages\/[0-9]+\/seo$/.test(url.pathname) && method === 'PUT') { seoPayloads.push({id:Number(url.pathname.split('/')[5]),body}); check(req.headers()['x-csrf-token'] === csrf,'SEO update request omitted CSRF token'); return json(route,200,{ok:true}); }
      if (url.pathname === '/api/v1/cms/pages/1' && method === 'PUT') {
        updatePayload = body;
        check(req.headers()['x-csrf-token'] === csrf,'Update request omitted CSRF token');
        if (failNextUpdate) { failNextUpdate = false; return json(route,409,{error:'conflict'}); }
        return json(route,200,{ok:true});
      }
      if (url.pathname === '/api/v1/cms/pages/1/preview' && method === 'GET') return json(route,200,{id:1,title:'Panduan Editor',summary:'Ringkasan',body:'<script>alert(1)</script>\nTeks aman',status:'DRAFT'});
      if (url.pathname === '/api/v1/cms/pages/1/publish' && method === 'POST') {
        check(req.headers()['x-csrf-token'] === csrf,'Publish request omitted CSRF token');
        publishCalled = true;
        return json(route,200,{ok:true});
      }
      return json(route,404,{error:'not_found'});
    });

    await page.goto('http://127.0.0.1:4173/admin.html');
    await page.getByRole('heading',{name:'Masuk ke CMS'}).waitFor();
    await page.getByLabel('Nama pengguna').fill('cms.editor');
    await page.getByLabel('Kata sandi').fill('correct-password');
    await page.getByRole('button',{name:'Masuk'}).click();
    await page.getByRole('heading',{name:'Dashboard'}).waitFor();
    await page.waitForFunction(() => document.querySelector('#count-draft')?.textContent === '2');
    check(await page.locator('#count-draft').textContent() === '2','Dashboard draft count not rendered');
    check(await page.locator('#count-published').textContent() === '3','Dashboard published count not rendered');
    check(await page.locator('#count-expiring').textContent() === '1','Dashboard expiring count not rendered');
    check(sessionCalls >= 2,'Session bootstrap was not called on initial load and after login');
    const storage = await page.evaluate(() => ({ local:Object.keys(localStorage), session:Object.keys(sessionStorage) }));
    check(storage.local.length===0 && storage.session.length===0,'Tokens or state were written to web storage');

    await page.getByRole('button',{name:'Halaman'}).click();
    await page.getByText('Panduan Editor').waitFor();
    await page.getByRole('button',{name:'Edit'}).click();
    await page.getByLabel('Isi halaman (teks biasa)').fill('Teks yang harus dipertahankan');
    await page.getByLabel('SEO title (maks. 200 karakter)').fill('SEO Draft Title');
    await page.getByLabel('Meta description (maks. 320 karakter)').fill('SEO draft description');
    await page.getByRole('button',{name:'Simpan draft'}).click();
    await page.getByText('Halaman berubah atau tidak lagi dapat diedit.').waitFor();
    check(await page.getByLabel('Isi halaman (teks biasa)').inputValue()==='Teks yang harus dipertahankan','Recoverable save error cleared the draft form.');
    await page.getByLabel('Isi halaman (teks biasa)').fill('Isi diperbarui');
    await page.getByRole('button',{name:'Simpan draft'}).click();
    await page.getByText('Draft berhasil disimpan.').waitFor();
    check(updatePayload && updatePayload.body==='Isi diperbarui','Draft edit was not submitted after retry.');
    check(seoPayloads.some(x=>x.id===1 && x.body.seo_title==='SEO Draft Title'),'Draft SEO metadata was not submitted.');
    await page.getByRole('button',{name:'Pratinjau'}).click();
    await page.getByText('Pratinjau — belum dipublikasikan').waitFor();
    check(await page.locator('#preview-body').textContent().then(t=>t.includes('<script>alert(1)</script>')),'Preview text payload missing');
    check(await page.locator('#preview-body script').count()===0,'Preview executed or parsed script markup');
    await page.getByRole('button',{name:'Kembali ke daftar'}).click();
    await page.getByRole('button',{name:'Buat halaman'}).click();
    await page.getByLabel('Judul',{exact:true}).fill('Halaman Baru');
    await page.getByLabel('Slug',{exact:true}).fill('halaman-baru');
    await page.getByLabel('Isi halaman (teks biasa)').fill('Konten baru');
    await page.getByRole('button',{name:'Simpan draft'}).click();
    await page.getByText('Draft berhasil disimpan.').waitFor();
    check(createPayload && createPayload.slug==='halaman-baru','Draft creation was not submitted');
    check(seoPayloads.some(x=>x.id===10),'New page SEO metadata was not submitted.');
    await page.getByRole('button',{name:'Kembali ke daftar'}).click();
    await page.locator('#page-rows').getByRole('row').filter({hasText:'Tentang Portal'}).getByRole('button',{name:'SEO'}).click();
    await page.getByRole('heading',{name:'Kelola metadata SEO'}).waitFor();
    await page.getByLabel('SEO title (maks. 200 karakter)').fill('Published SEO Title');
    await page.getByRole('button',{name:'Simpan metadata SEO'}).click();
    await page.getByText('Tentang Portal').waitFor();
    check(seoPayloads.some(x=>x.id===2 && x.body.seo_title==='Published SEO Title'),'Published page SEO editor did not persist metadata.');
    page.on('dialog', dialog => dialog.accept());
    await page.locator('#page-rows').getByRole('button',{name:'Terbitkan'}).first().click();
    check(publishCalled,'Publish action was not submitted');
    await page.reload();
    await page.getByRole('heading',{name:'Dashboard'}).waitFor();
    check(sessionCalls >= 3,'Reload did not rehydrate cookie session');

    const restrictedContext = await browser.newContext({ viewport:{width:375,height:812} });
    const restricted = await restrictedContext.newPage();
    await restricted.route('**/api/v1/**', async route => {
      const url = new URL(route.request().url());
      if (url.pathname === '/api/v1/auth/session') return json(route,200,{authenticated:true,username:'cms.reader',csrf_token:'reader-csrf',expires_in:6000,permissions:{
        CMS_DASHBOARD_VIEW:false,CMS_PAGE_READ:true,CMS_PAGE_CREATE:false,CMS_PAGE_EDIT:false,CMS_PAGE_PREVIEW:false,CMS_PAGE_PUBLISH:false
      }});
      if (url.pathname === '/api/v1/cms/pages') return json(route,200,{items:[{id:3,title:'Hanya Baca',slug:'hanya-baca',status:'DRAFT',updated_at:'2026-12-25 08:00:00'}],page:1,page_size:20,total:1,page_count:1});
      return json(route,403,{error:'forbidden'});
    });
    await restricted.goto('http://127.0.0.1:4173/admin.html');
    await restricted.getByRole('heading',{name:'Halaman'}).waitFor();
    check(await restricted.locator('#new-page-button').isHidden(),'Create action visible without permission');
    check(await restricted.getByRole('button',{name:'Edit'}).count()===0,'Edit action visible without permission');
    check(await restricted.getByRole('button',{name:'Pratinjau'}).count()===0,'Preview action visible without permission');
    check(await restricted.getByRole('button',{name:'Terbitkan'}).count()===0,'Publish action visible without permission');
    const overflow = await restricted.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth);
    check(overflow,'Mobile admin layout overflows viewport');
    check(await restricted.locator('label[for="page-search"]').count()===1,'Accessible form label missing');
    await restricted.keyboard.press('Tab');
    check(await restricted.locator('.skip-link').evaluate(el => document.activeElement === el),'Skip link is not keyboard reachable');
    await restrictedContext.close();
    await context.close();
    console.log(`CMS-005 Playwright browser tests: ${assertions} assertions PASS`);
  } finally {
    await browser.close();
    await new Promise(resolve => server.close(resolve));
  }
}
main().catch(error => { console.error(error); process.exit(1); });
