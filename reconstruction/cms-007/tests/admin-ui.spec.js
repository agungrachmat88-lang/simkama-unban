const http = require('http');
const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');

const ROOT = path.resolve(__dirname, '../../..');
const MIME = { '.html':'text/html; charset=utf-8', '.css':'text/css; charset=utf-8', '.js':'application/javascript; charset=utf-8' };
let assertions = 0;
function check(value,message){if(!value)throw new Error(message);assertions++;}
function json(route,status,body){return route.fulfill({status,contentType:'application/json',body:JSON.stringify(body)});}

async function main(){
 const server=http.createServer((req,res)=>{
  const url=new URL(req.url,'http://127.0.0.1:4175');
  const relative=url.pathname==='/'?'index.html':url.pathname.replace(/^\/+/, '');
  const file=path.resolve(ROOT,relative);
  if(!file.startsWith(ROOT+path.sep)){res.writeHead(403);res.end();return;}
  fs.readFile(file,(err,data)=>{if(err){res.writeHead(404);res.end();return;}res.writeHead(200,{'Content-Type':MIME[path.extname(file)]||'application/octet-stream'});res.end(data);});
 });
 await new Promise(resolve=>server.listen(4175,'127.0.0.1',resolve));
 const browser=await chromium.launch({headless:true});
 try{
  const context=await browser.newContext({viewport:{width:1365,height:900}});
  const page=await context.newPage();
  let loggedIn=false,csrf='cms007-csrf',created=null,published=false;
  const full={CMS_EVENT_READ:true,CMS_EVENT_CREATE:true,CMS_EVENT_EDIT:true,CMS_EVENT_PREVIEW:true,CMS_EVENT_PUBLISH:true};
  const event={id:501,slug:'seminar-informatika',title:'Seminar Informatika',summary:'Agenda program studi',body:'<script>alert(1)</script>Isi kegiatan aman',page_type:'EVENT',category:'Seminar',status:'DRAFT',valid_until:null,updated_at:'2026-12-25 08:00:00',event_start_at:'2027-01-20 10:00:00',event_end_at:'2027-01-20 12:00:00',timezone:'Asia/Jakarta',venue:'Auditorium UNBAN',organizer:'Program Studi Informatika',registration_url:'https://example.org/register',contact_display:'kemahasiswaan@example.org',event_state:'UPCOMING'};
  await page.route('**/api/v1/**',async route=>{
   const req=route.request(),url=new URL(req.url()),method=req.method(),body=req.postDataJSON?.()||{};
   if(url.pathname==='/api/v1/auth/session'&&method==='POST'){
    if(!loggedIn)return json(route,401,{error:'authentication_required'});
    return json(route,200,{authenticated:true,username:'event.editor',csrf_token:csrf,expires_in:6000,permissions:full});
   }
   if(url.pathname==='/api/v1/auth/login'&&method==='POST'){
    check(body.username==='event.editor'&&body.password==='correct-password','Event login payload mismatch');
    loggedIn=true;return json(route,200,{authenticated:true});
   }
   if(url.pathname==='/api/v1/cms/events'&&method==='GET')return json(route,200,{items:created?[{...event,...created}]:[event],page:1,page_size:20,total:1,page_count:1});
   if(url.pathname==='/api/v1/cms/events'&&method==='POST'){
    check(req.headers()['x-csrf-token']===csrf,'Event create omitted CSRF');
    created=body;return json(route,201,{event_id:501,status:'DRAFT'});
   }
   if(url.pathname==='/api/v1/cms/events/501'&&method==='GET')return json(route,200,{...event,...(created||{})});
   if(url.pathname==='/api/v1/cms/events/501'&&method==='PUT'){
    check(req.headers()['x-csrf-token']===csrf,'Event update omitted CSRF');
    created=body;return json(route,200,{ok:true});
   }
   if(url.pathname==='/api/v1/cms/events/501/preview'&&method==='GET')return json(route,200,{...event,...(created||{})});
   if(url.pathname==='/api/v1/cms/events/501/publish'&&method==='POST'){
    check(req.headers()['x-csrf-token']===csrf,'Event publish omitted CSRF');
    published=true;return json(route,200,{ok:true});
   }
   return json(route,404,{error:'not_found'});
  });
  await page.goto('http://127.0.0.1:4175/admin.html');
  await page.getByRole('heading',{name:'Masuk ke CMS'}).waitFor();
  await page.getByLabel('Nama pengguna').fill('event.editor');
  await page.getByLabel('Kata sandi').fill('correct-password');
  await page.getByRole('button',{name:'Masuk'}).click();
  await page.getByRole('heading',{name:'Agenda',exact:true}).waitFor();
  check(await page.getByRole('button',{name:'Agenda',exact:true}).isVisible(),'Agenda navigation missing for EVENT_READ');
  check(await page.getByRole('button',{name:'Berita',exact:true}).isHidden(),'Event-only user sees News navigation');
  check(await page.getByRole('button',{name:'Pengumuman',exact:true}).isHidden(),'Event-only user sees Announcement navigation');
  check(await page.getByText('Seminar Informatika').count()===1,'Event list did not load');
  check(await page.locator('#page-category-heading').textContent()==='Waktu kegiatan','Event list date column label is incorrect');
  await page.getByRole('button',{name:'Buat kegiatan'}).click();
  check(await page.locator('#page-type').inputValue()==='EVENT'&&await page.locator('#page-type').isDisabled(),'Event type is not immutable in editor');
  await page.getByLabel('Judul',{exact:true}).fill('Seminar Baru');
  await page.getByLabel('Slug',{exact:true}).fill('seminar-baru');
  await page.getByLabel('Kategori (opsional)').fill('Akademik');
  await page.getByLabel('Tanggal dan waktu mulai').fill('2027-02-10T10:00');
  await page.getByLabel('Tanggal dan waktu selesai').fill('2027-02-10T12:00');
  await page.getByLabel('Tempat / lokasi kegiatan').fill('Aula Utama');
  await page.getByLabel('Penyelenggara').fill('Prodi Informatika');
  await page.getByLabel('Tautan informasi / pendaftaran eksternal (opsional)').fill('https://example.org/daftar');
  await page.getByLabel('Kontak publik (opsional)').fill('kemahasiswaan@example.org');
  await page.getByLabel('Isi halaman (teks biasa)').fill('Isi agenda <script>alert(1)</script>');
  await page.getByRole('button',{name:'Simpan draft'}).click();
  check(created&&created.page_type==='EVENT'&&created.event_start_at==='2027-02-10T10:00'&&created.event_end_at==='2027-02-10T12:00','Event metadata payload mismatch');
  check(created.venue==='Aula Utama'&&created.organizer==='Prodi Informatika'&&created.registration_url==='https://example.org/daftar','Event location and external link payload mismatch');
  await page.getByRole('button',{name:'Pratinjau'}).click();
  await page.getByText('Waktu:',{exact:false}).waitFor();
  check(await page.locator('#preview-event-details').isVisible(),'Event metadata missing from protected preview');
  check(await page.locator('#preview-body').textContent()==='Isi agenda <script>alert(1)</script>','Preview did not preserve inert plain text');
  page.once('dialog',dialog=>dialog.accept());
  await page.getByRole('button',{name:'Terbitkan'}).click();
  await page.waitForFunction(()=>window.__cms007Published===true,{timeout:100}).catch(()=>{});
  check(published,'Event publish request did not complete after confirmation');
  const storage=await page.evaluate(()=>({local:Object.keys(localStorage),session:Object.keys(sessionStorage)}));
  check(storage.local.length===0&&storage.session.length===0,'CMS session data leaked into browser storage');
  await context.close();

  const restrictedContext=await browser.newContext({viewport:{width:375,height:812}});
  const restricted=await restrictedContext.newPage();
  await restricted.route('**/api/v1/**',async route=>{
   const url=new URL(route.request().url());
   if(url.pathname==='/api/v1/auth/session')return json(route,200,{authenticated:true,username:'event.reader',csrf_token:'reader-csrf',expires_in:6000,permissions:{CMS_EVENT_READ:true,CMS_EVENT_CREATE:false,CMS_EVENT_EDIT:false,CMS_EVENT_PREVIEW:false,CMS_EVENT_PUBLISH:false}});
   if(url.pathname==='/api/v1/cms/events')return json(route,200,{items:[event],page:1,page_size:20,total:1,page_count:1});
   return json(route,403,{error:'forbidden'});
  });
  await restricted.goto('http://127.0.0.1:4175/admin.html');
  await restricted.getByRole('heading',{name:'Agenda',exact:true}).waitFor();
  check(await restricted.locator('#new-page-button').isHidden(),'Create event action visible without EVENT_CREATE');
  check(await restricted.getByRole('button',{name:'Edit'}).count()===0,'Edit event action visible without EVENT_EDIT');
  check(await restricted.getByRole('button',{name:'Pratinjau'}).count()===0,'Preview event action visible without EVENT_PREVIEW');
  check(await restricted.getByRole('button',{name:'Terbitkan'}).count()===0,'Publish event action visible without EVENT_PUBLISH');
  check(await restricted.evaluate(()=>document.documentElement.scrollWidth<=window.innerWidth),'Mobile event workspace overflows viewport');
  await restricted.keyboard.press('Tab');
  check(await restricted.locator('.skip-link').evaluate(el=>document.activeElement===el),'Skip link is not keyboard reachable');
  await restrictedContext.close();
  console.log('CMS-007 Playwright browser tests: '+assertions+' assertions PASS');
 }finally{await browser.close();await new Promise(resolve=>server.close(resolve));}
}
main().catch(error=>{console.error(error);process.exit(1);});
