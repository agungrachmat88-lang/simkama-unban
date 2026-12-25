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
    const url = new URL(req.url, 'http://127.0.0.1:4174');
    const relative = url.pathname === '/' ? 'index.html' : url.pathname.replace(/^\/+/, '');
    const file = path.resolve(ROOT, relative);
    if (!file.startsWith(ROOT + path.sep)) { res.writeHead(403); res.end(); return; }
    fs.readFile(file, (err, data) => {
      if (err) { res.writeHead(404); res.end(); return; }
      res.writeHead(200, { 'Content-Type': MIME[path.extname(file)] || 'application/octet-stream' });
      res.end(data);
    });
  });
  await new Promise(resolve => server.listen(4174,'127.0.0.1',resolve));
  const browser = await chromium.launch({ headless:true });
  try {
    const context = await browser.newContext({ viewport:{width:1365,height:900} });
    const page = await context.newPage();
    let loggedIn=false, csrf='cms006-csrf', createPayloads=[];
    const allPermissions={
      CMS_NEWS_READ:true,CMS_NEWS_CREATE:true,CMS_NEWS_EDIT:true,CMS_NEWS_PREVIEW:true,CMS_NEWS_PUBLISH:true,
      CMS_ANNOUNCEMENT_READ:true,CMS_ANNOUNCEMENT_CREATE:true,CMS_ANNOUNCEMENT_EDIT:true,CMS_ANNOUNCEMENT_PREVIEW:true,CMS_ANNOUNCEMENT_PUBLISH:true
    };
    await page.route('**/api/v1/**',async route=>{
      const req=route.request(),url=new URL(req.url()),method=req.method(),body=req.postDataJSON?.()||{};
      if(url.pathname==='/api/v1/auth/session'&&method==='POST'){
        if(!loggedIn)return json(route,401,{error:'authentication_required'});
        return json(route,200,{authenticated:true,username:'editorial.editor',csrf_token:csrf,expires_in:6000,permissions:allPermissions});
      }
      if(url.pathname==='/api/v1/auth/login'&&method==='POST'){
        check(body.username==='editorial.editor'&&body.password==='correct-password','Editorial login payload mismatch');
        loggedIn=true;return json(route,200,{authenticated:true,csrf_token:csrf,expires_in:6000});
      }
      if(url.pathname==='/api/v1/cms/pages'&&method==='GET'){
        const type=url.searchParams.get('page_type');
        if(type==='NEWS')return json(route,200,{items:[{id:101,title:'Berita Digital UNBAN',slug:'berita-digital-unban',category:'Akademik',page_type:'NEWS',status:'DRAFT',updated_at:'2026-12-25 08:00:00'}],page:1,page_size:20,total:1,page_count:1});
        if(type==='ANNOUNCEMENT')return json(route,200,{items:[{id:201,title:'Pengumuman Beasiswa',slug:'pengumuman-beasiswa',category:'Beasiswa',page_type:'ANNOUNCEMENT',status:'DRAFT',updated_at:'2026-12-25 08:00:00'}],page:1,page_size:20,total:1,page_count:1});
        return json(route,200,{items:[],page:1,page_size:20,total:0,page_count:0});
      }
      if(url.pathname==='/api/v1/cms/pages'&&method==='POST'){
        check(req.headers()['x-csrf-token']===csrf,'Editorial create omitted CSRF token');
        createPayloads.push(body);return json(route,201,{page_id:300+createPayloads.length,status:'DRAFT'});
      }
      if(url.pathname==='/api/v1/cms/pages/101'&&method==='GET')return json(route,200,{id:101,title:'Berita Digital UNBAN',slug:'berita-digital-unban',summary:'Ringkasan berita',body:'Isi berita',page_type:'NEWS',category:'Akademik',status:'DRAFT',valid_until:null});
      if(url.pathname==='/api/v1/cms/pages/101/preview'&&method==='GET')return json(route,200,{id:101,title:'Berita Digital UNBAN',summary:'Ringkasan',body:'<script>alert(1)</script>',status:'DRAFT'});
      if(url.pathname==='/api/v1/cms/pages/101/publish'&&method==='POST'){check(req.headers()['x-csrf-token']===csrf,'Editorial publish omitted CSRF token');return json(route,200,{ok:true});}
      return json(route,404,{error:'not_found'});
    });
    await page.goto('http://127.0.0.1:4174/admin.html');
    await page.getByRole('heading',{name:'Masuk ke CMS'}).waitFor();
    await page.getByLabel('Nama pengguna').fill('editorial.editor');
    await page.getByLabel('Kata sandi').fill('correct-password');
    await page.getByRole('button',{name:'Masuk'}).click();
    await page.getByRole('heading',{name:'Berita',exact:true}).waitFor();
    check(await page.getByRole('button',{name:'Berita',exact:true}).isVisible(),'News navigation is not visible for NEWS_READ');
    check(await page.getByRole('button',{name:'Pengumuman',exact:true}).isVisible(),'Announcement navigation is not visible for ANNOUNCEMENT_READ');
    check(await page.getByText('Berita Digital UNBAN').count()===1,'News list did not load the NEWS type');
    await page.getByRole('button',{name:'Buat berita'}).click();
    check(await page.locator('#page-type').inputValue()==='NEWS','News editor did not lock NEWS type');
    check(await page.locator('#page-type').isDisabled(),'News page type is editable in the editor');
    await page.getByLabel('Judul',{exact:true}).fill('Berita Baru');
    await page.getByLabel('Slug',{exact:true}).fill('berita-baru');
    await page.getByLabel('Kategori (opsional)').fill('Akademik');
    await page.getByLabel('Isi halaman (teks biasa)').fill('Konten berita baru');
    await page.getByRole('button',{name:'Simpan draft'}).click();
    check(createPayloads.length===1&&createPayloads[0].page_type==='NEWS'&&createPayloads[0].category==='Akademik','News draft type/category payload mismatch');
    await page.getByRole('button',{name:'Kembali ke daftar'}).click();
    await page.getByRole('button',{name:'Pengumuman',exact:true}).click();
    await page.getByRole('heading',{name:'Pengumuman',exact:true}).waitFor();
    await page.getByText('Pengumuman Beasiswa').waitFor();
    check(await page.getByText('Pengumuman Beasiswa').count()===1,'Announcement list did not load the ANNOUNCEMENT type');
    await page.getByRole('button',{name:'Buat pengumuman'}).click();
    check(await page.locator('#page-type').inputValue()==='ANNOUNCEMENT','Announcement editor did not lock ANNOUNCEMENT type');
    await page.getByLabel('Judul',{exact:true}).fill('Pengumuman Baru');
    await page.getByLabel('Slug',{exact:true}).fill('pengumuman-baru');
    await page.getByLabel('Kategori (opsional)').fill('Akademik');
    await page.getByLabel('Isi halaman (teks biasa)').fill('Konten pengumuman baru');
    await page.getByRole('button',{name:'Simpan draft'}).click();
    check(createPayloads.length===2&&createPayloads[1].page_type==='ANNOUNCEMENT','Announcement draft type payload mismatch');
    check(createPayloads[1].category==='Akademik','Announcement category payload mismatch');
    const storage=await page.evaluate(()=>({local:Object.keys(localStorage),session:Object.keys(sessionStorage)}));
    check(storage.local.length===0&&storage.session.length===0,'Editorial auth state leaked into browser storage');
    await context.close();

    const restrictedContext=await browser.newContext({viewport:{width:375,height:812}});
    const restricted=await restrictedContext.newPage();
    await restricted.route('**/api/v1/**',async route=>{
      const url=new URL(route.request().url());
      if(url.pathname==='/api/v1/auth/session')return json(route,200,{authenticated:true,username:'news.reader',csrf_token:'reader-csrf',expires_in:6000,permissions:{CMS_NEWS_READ:true,CMS_NEWS_CREATE:false,CMS_NEWS_EDIT:false,CMS_NEWS_PREVIEW:false,CMS_NEWS_PUBLISH:false,CMS_ANNOUNCEMENT_READ:false}});
      if(url.pathname==='/api/v1/cms/pages')return json(route,200,{items:[{id:101,title:'Berita Saja',slug:'berita-saja',category:'Akademik',page_type:'NEWS',status:'DRAFT'}],page:1,page_size:20,total:1,page_count:1});
      return json(route,403,{error:'forbidden'});
    });
    await restricted.goto('http://127.0.0.1:4174/admin.html');
    await restricted.getByRole('heading',{name:'Berita',exact:true}).waitFor();
    check(await restricted.getByRole('button',{name:'Berita',exact:true}).isVisible(),'NEWS-only user cannot see News navigation');
    check(await restricted.getByRole('button',{name:'Pengumuman',exact:true}).isHidden(),'NEWS-only user can see Announcements navigation');
    check(await restricted.locator('#new-page-button').isHidden(),'Create action visible without NEWS_CREATE');
    check(await restricted.getByRole('button',{name:'Edit'}).count()===0,'Edit action visible without NEWS_EDIT');
    check(await restricted.getByRole('button',{name:'Pratinjau'}).count()===0,'Preview action visible without NEWS_PREVIEW');
    check(await restricted.getByRole('button',{name:'Terbitkan'}).count()===0,'Publish action visible without NEWS_PUBLISH');
    check(await restricted.evaluate(()=>document.documentElement.scrollWidth<=window.innerWidth),'Mobile editorial workspace overflows viewport');
    await restricted.keyboard.press('Tab');
    check(await restricted.locator('.skip-link').evaluate(el=>document.activeElement===el),'Skip link is not keyboard reachable');
    await restrictedContext.close();
    console.log('CMS-006 Playwright browser tests: '+assertions+' assertions PASS');
  } finally {
    await browser.close();
    await new Promise(resolve=>server.close(resolve));
  }
}
main().catch(error=>{console.error(error);process.exit(1);});
