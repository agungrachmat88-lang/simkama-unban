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
    fs.readFile(file, (err,data) => {
      if (err) { res.writeHead(404); res.end(); return; }
      res.writeHead(200, { 'Content-Type':MIME[path.extname(file)] || 'application/octet-stream' });
      res.end(data);
    });
  });
  await new Promise(resolve => server.listen(4173,'127.0.0.1',resolve));
  const browser = await chromium.launch({headless:true});
  try {
    const context = await browser.newContext({viewport:{width:1365,height:900}});
    const page = await context.newPage();
    let loggedIn = false;
    let csrf = 'cms006-synthetic-csrf';
    let createPayloads = [];
    let publishCalls = [];
    let listQueries = [];
    let nextId = 100;
    const allPermissions = {
      CMS_DASHBOARD_VIEW:true,CMS_PAGE_READ:true,CMS_PAGE_CREATE:true,CMS_PAGE_EDIT:true,CMS_PAGE_PREVIEW:true,CMS_PAGE_PUBLISH:true,
      CMS_NEWS_READ:true,CMS_NEWS_CREATE:true,CMS_NEWS_EDIT:true,CMS_NEWS_PREVIEW:true,CMS_NEWS_PUBLISH:true,
      CMS_ANNOUNCEMENT_READ:true,CMS_ANNOUNCEMENT_CREATE:true,CMS_ANNOUNCEMENT_EDIT:true,CMS_ANNOUNCEMENT_PREVIEW:true,CMS_ANNOUNCEMENT_PUBLISH:true
    };
    await page.route('**/api/v1/**', async route => {
      const req=route.request();const url=new URL(req.url());const method=req.method();const body=req.postDataJSON?.()||{};
      if(url.pathname==='/api/v1/auth/session'&&method==='POST'){
        if(!loggedIn)return json(route,401,{error:'authentication_required'});
        return json(route,200,{authenticated:true,username:'cms006.editor',csrf_token:csrf,expires_in:7000,permissions:allPermissions});
      }
      if(url.pathname==='/api/v1/auth/login'&&method==='POST'){loggedIn=true;return json(route,200,{authenticated:true});}
      if(url.pathname==='/api/v1/auth/logout'&&method==='POST'){loggedIn=false;return json(route,200,{authenticated:false});}
      if(!loggedIn)return json(route,401,{error:'authentication_required'});
      if(url.pathname==='/api/v1/cms/dashboard')return json(route,200,{draft_count:0,published_count:0,expiring_soon_count:0});
      if(url.pathname==='/api/v1/cms/pages'&&method==='GET'){
        listQueries.push(Object.fromEntries(url.searchParams.entries()));
        const type=url.searchParams.get('page_type')||'GENERAL';
        const item=type==='NEWS'?{id:11,title:'Berita Uji',slug:'berita-uji',category:'Akademik',page_type:'NEWS',status:'DRAFT',updated_at:'2026-12-25 08:00:00'}:
          type==='ANNOUNCEMENT'?{id:12,title:'Pengumuman Uji',slug:'pengumuman-uji',category:'Beasiswa',page_type:'ANNOUNCEMENT',status:'DRAFT',updated_at:'2026-12-25 08:00:00'}:
          {id:1,title:'Halaman Umum',slug:'halaman-umum',category:null,page_type:'GENERAL',status:'DRAFT',updated_at:'2026-12-25 08:00:00'};
        return json(route,200,{items:[item],page:1,page_size:20,total:1,page_count:1});
      }
      if(url.pathname==='/api/v1/cms/pages'&&method==='POST'){
        createPayloads.push(body);
        check(req.headers()['x-csrf-token']===csrf,'Editorial create omitted CSRF token');
        return json(route,201,{page_id:nextId++,status:'DRAFT'});
      }
      const detailMatch=url.pathname.match(/^\/api\/v1\/cms\/pages\/(\d+)$/);
      if(detailMatch&&method==='GET'){
        const id=Number(detailMatch[1]);
        return json(route,200,{id,title:id===11?'Berita Uji':'Pengumuman Uji',slug:id===11?'berita-uji':'pengumuman-uji',summary:'Ringkasan',body:'Konten awal',page_type:id===11?'NEWS':'ANNOUNCEMENT',category:id===11?'Akademik':'Beasiswa',status:'DRAFT',valid_until:null});
      }
      if(detailMatch&&method==='PUT'){check(req.headers()['x-csrf-token']===csrf,'Editorial update omitted CSRF token');return json(route,200,{ok:true});}
      const preview=url.pathname.match(/^\/api\/v1\/cms\/pages\/(\d+)\/preview$/);
      if(preview&&method==='GET')return json(route,200,{id:Number(preview[1]),title:'Pratinjau Editorial',summary:'Ringkasan',body:'<img src=x onerror=alert(1)> Teks aman',page_type:Number(preview[1])===11?'NEWS':'ANNOUNCEMENT',category:'Akademik',status:'DRAFT'});
      const publish=url.pathname.match(/^\/api\/v1\/cms\/pages\/(\d+)\/publish$/);
      if(publish&&method==='POST'){check(req.headers()['x-csrf-token']===csrf,'Editorial publish omitted CSRF token');publishCalls.push(Number(publish[1]));return json(route,200,{ok:true});}
      return json(route,403,{error:'forbidden'});
    });
    await page.goto('http://127.0.0.1:4173/admin.html');
    await page.getByLabel('Nama pengguna').fill('cms006.editor');
    await page.getByLabel('Kata sandi').fill('synthetic-password');
    await page.getByRole('button',{name:'Masuk'}).click();
    await page.getByRole('heading',{name:'Dashboard'}).waitFor();

    await page.getByRole('button',{name:'Berita'}).click();
    await page.getByText('Berita Uji').waitFor();
    check(listQueries.at(-1).page_type==='NEWS','News navigation did not isolate NEWS records');
    await page.locator('#page-category-filter').fill('Akademik');
    await page.getByRole('button',{name:'Terapkan'}).click();
    check(listQueries.at(-1).category==='Akademik','News category filter was not sent');

    await page.getByRole('button',{name:'Buat berita'}).click();
    check(await page.locator('#page-type').inputValue()==='NEWS','News editor selected wrong content type');
    check(await page.locator('#page-type').isDisabled(),'Editorial type could be changed in the editor');
    check(await page.locator('#page-category').isVisible(),'News category field is hidden');
    await page.getByLabel('Judul').fill('Berita Baru');
    await page.getByLabel('Slug').fill('berita-baru');
    await page.getByLabel('Kategori (opsional)').fill('Akademik');
    await page.getByLabel('Isi halaman (teks biasa)').fill('<img src=x onerror=alert(1)> Isi berita aman.');
    await page.getByRole('button',{name:'Simpan draft'}).click();
    check(createPayloads.length===1&&createPayloads[0].page_type==='NEWS'&&createPayloads[0].category==='Akademik','News draft payload omitted type/category');
    await page.getByRole('button',{name:'Pratinjau'}).click();
    await page.getByText('Pratinjau — belum dipublikasikan').waitFor();
    check(await page.locator('#preview-body img').count()===0,'Editorial preview interpreted HTML');
    page.once('dialog',dialog=>dialog.accept());
    await page.getByRole('button',{name:'Terbitkan'}).click();
    check(publishCalls.length===1,'News publish action was not submitted');

    await page.getByRole('button',{name:'Kembali ke daftar'}).click();
    await page.getByRole('button',{name:'Pengumuman'}).click();
    await page.getByText('Pengumuman Uji').waitFor();
    check(listQueries.at(-1).page_type==='ANNOUNCEMENT','Announcement navigation did not isolate ANNOUNCEMENT records');
    await page.getByRole('button',{name:'Buat pengumuman'}).click();
    check(await page.locator('#page-type').inputValue()==='ANNOUNCEMENT','Announcement editor selected wrong type');
    await page.getByLabel('Judul').fill('Pengumuman Baru');
    await page.getByLabel('Slug').fill('pengumuman-baru');
    await page.getByLabel('Kategori (opsional)').fill('Beasiswa');
    await page.getByLabel('Isi halaman (teks biasa)').fill('Informasi pengumuman.');
    await page.getByRole('button',{name:'Simpan draft'}).click();
    check(createPayloads.length===2&&createPayloads[1].page_type==='ANNOUNCEMENT'&&createPayloads[1].category==='Beasiswa','Announcement draft payload omitted type/category');

    await page.setViewportSize({width:390,height:844});
    const overflow=await page.evaluate(()=>document.documentElement.scrollWidth<=window.innerWidth);
    check(overflow,'Mobile editorial admin layout overflows viewport');
    check(await page.locator('#page-category').count()===1,'Duplicate category controls exist');
    check(await page.locator('#nav-news').count()===1&&await page.locator('#nav-announcements').count()===1,'Duplicate editorial navigation controls exist');
    await context.close();

    const restrictedContext=await browser.newContext({viewport:{width:375,height:812}});
    const restricted=await restrictedContext.newPage();
    await restricted.route('**/api/v1/**',async route=>{
      const url=new URL(route.request().url());
      if(url.pathname==='/api/v1/auth/session')return json(route,200,{authenticated:true,username:'news-only',csrf_token:'news-csrf',expires_in:6000,permissions:{CMS_DASHBOARD_VIEW:false,CMS_PAGE_READ:false,CMS_PAGE_CREATE:false,CMS_PAGE_EDIT:false,CMS_PAGE_PREVIEW:false,CMS_PAGE_PUBLISH:false,CMS_NEWS_READ:true,CMS_NEWS_CREATE:true,CMS_NEWS_EDIT:true,CMS_NEWS_PREVIEW:true,CMS_NEWS_PUBLISH:true,CMS_ANNOUNCEMENT_READ:false,CMS_ANNOUNCEMENT_CREATE:false,CMS_ANNOUNCEMENT_EDIT:false,CMS_ANNOUNCEMENT_PREVIEW:false,CMS_ANNOUNCEMENT_PUBLISH:false}});
      if(url.pathname==='/api/v1/cms/pages')return json(route,200,{items:[],page:1,page_size:20,total:0,page_count:0});
      return json(route,403,{error:'forbidden'});
    });
    await restricted.goto('http://127.0.0.1:4173/admin.html');
    await restricted.getByRole('heading',{name:'Berita'}).waitFor();
    check(await restricted.locator('#nav-news').isVisible(),'News-only account cannot see its authorized menu');
    check(await restricted.locator('#nav-announcements').isHidden(),'News-only account sees unauthorized announcement menu');
    check(await restricted.locator('#new-page-button').isVisible(),'News-only account cannot create authorized news');
    check(await restricted.evaluate(()=>document.documentElement.scrollWidth<=window.innerWidth),'Restricted mobile view overflows');
    await restrictedContext.close();
    console.log(`CMS-006 Playwright editorial tests: ${assertions}/17 assertions PASS`);
  } finally {
    await browser.close();
    await new Promise(resolve=>server.close(resolve));
  }
}
main().catch(error=>{console.error(error);process.exit(1);});
