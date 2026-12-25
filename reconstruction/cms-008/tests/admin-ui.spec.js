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
  let loggedIn=false,csrf='cms008-csrf',created=null,published=false;
  const full={CMS_SCHOLARSHIP_READ:true,CMS_SCHOLARSHIP_CREATE:true,CMS_SCHOLARSHIP_EDIT:true,CMS_SCHOLARSHIP_PREVIEW:true,CMS_SCHOLARSHIP_PUBLISH:true};
  const scholarship={id:601,slug:'beasiswa-unggulan',title:'Beasiswa Unggulan',summary:'Peluang beasiswa nasional',body:'Informasi resmi. <script>alert(1)</script>',page_type:'SCHOLARSHIP',category:'Nasional',status:'DRAFT',valid_until:null,updated_at:'2026-12-25 08:00:00',provider_name:'Penyedia Resmi',eligibility_summary:'Mahasiswa aktif',required_documents_summary:'Mengikuti panduan resmi',opening_date:'2027-01-10',closing_date:'2027-02-10',official_source_url:'https://example.org/beasiswa',public_contact:'beasiswa@example.org',source_verified_at:'2026-12-25',scholarship_state:'UPCOMING'};
  await page.route('**/api/v1/**',async route=>{
   const req=route.request(),url=new URL(req.url()),method=req.method(),body=req.postDataJSON?.()||{};
   if(url.pathname==='/api/v1/auth/session'&&method==='POST'){
    if(!loggedIn)return json(route,401,{error:'authentication_required'});
    return json(route,200,{authenticated:true,username:'scholarship.editor',csrf_token:csrf,expires_in:6000,permissions:full});
   }
   if(url.pathname==='/api/v1/auth/login'&&method==='POST'){
    check(body.username==='scholarship.editor'&&body.password==='correct-password','Scholarship login payload mismatch');
    loggedIn=true;return json(route,200,{authenticated:true});
   }
   if(url.pathname==='/api/v1/cms/scholarships'&&method==='GET')return json(route,200,{items:created?[{...scholarship,...created}]:[scholarship],page:1,page_size:20,total:1,page_count:1});
   if(url.pathname==='/api/v1/cms/scholarships'&&method==='POST'){
    check(req.headers()['x-csrf-token']===csrf,'Scholarship create omitted CSRF');
    created=body;return json(route,201,{scholarship_id:601,status:'DRAFT'});
   }
   if(url.pathname==='/api/v1/cms/scholarships/601'&&method==='GET')return json(route,200,{...scholarship,...(created||{})});
   if(url.pathname==='/api/v1/cms/scholarships/601'&&method==='PUT'){
    check(req.headers()['x-csrf-token']===csrf,'Scholarship update omitted CSRF');
    created=body;return json(route,200,{ok:true});
   }
   if(url.pathname==='/api/v1/cms/scholarships/601/preview'&&method==='GET')return json(route,200,{...scholarship,...(created||{})});
   if(url.pathname==='/api/v1/cms/scholarships/601/publish'&&method==='POST'){
    check(req.headers()['x-csrf-token']===csrf,'Scholarship publish omitted CSRF');
    published=true;return json(route,200,{ok:true});
   }
   return json(route,404,{error:'not_found'});
  });
  await page.goto('http://127.0.0.1:4175/admin.html');
  await page.getByRole('heading',{name:'Masuk ke CMS'}).waitFor();
  await page.getByLabel('Nama pengguna').fill('scholarship.editor');
  await page.getByLabel('Kata sandi').fill('correct-password');
  await page.getByRole('button',{name:'Masuk'}).click();
  await page.getByRole('heading',{name:'Beasiswa',exact:true}).waitFor();
  check(await page.getByRole('button',{name:'Beasiswa',exact:true}).isVisible(),'Scholarship navigation missing for SCHOLARSHIP_READ');
  check(await page.getByRole('button',{name:'Agenda',exact:true}).isHidden(),'Scholarship-only user sees Agenda navigation');
  check(await page.getByRole('button',{name:'Berita',exact:true}).isHidden(),'Scholarship-only user sees News navigation');
  check(await page.getByText('Beasiswa Unggulan').count()===1,'Scholarship list did not load');
  check(await page.locator('#page-category-heading').textContent()==='Penyedia','Scholarship list provider column label is incorrect');
  await page.getByRole('button',{name:'Buat beasiswa'}).click();
  check(await page.locator('#page-type').inputValue()==='SCHOLARSHIP'&&await page.locator('#page-type').isDisabled(),'Scholarship type is not immutable in editor');
  await page.getByLabel('Judul',{exact:true}).fill('Beasiswa Baru');
  await page.getByLabel('Slug',{exact:true}).fill('beasiswa-baru');
  await page.getByLabel('Ringkasan',{exact:true}).fill('Informasi peluang pendidikan');
  await page.getByLabel('Kategori (opsional)').fill('Nasional');
  await page.getByLabel('Penyedia beasiswa').fill('Penyedia Resmi');
  await page.getByLabel('Ringkasan persyaratan / kelayakan (opsional)').fill('Mahasiswa aktif');
  await page.getByLabel('Ringkasan dokumen yang diperlukan (opsional)').fill('Dokumen mengikuti panduan resmi');
  await page.getByLabel('Tanggal mulai pendaftaran (opsional)').fill('2027-01-10');
  await page.getByLabel('Batas akhir pendaftaran (opsional)').fill('2027-02-10');
  await page.getByLabel('Tautan informasi resmi penyedia (HTTPS)').fill('https://example.org/beasiswa-baru');
  await page.getByLabel('Tanggal terakhir verifikasi sumber resmi').fill('2026-12-25');
  await page.getByLabel('Kontak publik (opsional)').fill('beasiswa@example.org');
  await page.getByLabel('Isi halaman (teks biasa)').fill('Informasi resmi penyedia');
  await page.getByRole('button',{name:'Simpan draft'}).click();
  check(created&&created.page_type==='SCHOLARSHIP'&&created.provider_name==='Penyedia Resmi','Scholarship type/provider payload mismatch');
  check(created.opening_date==='2027-01-10'&&created.closing_date==='2027-02-10','Scholarship dates payload mismatch');
  check(created.official_source_url==='https://example.org/beasiswa-baru'&&created.source_verified_at==='2026-12-25','Scholarship source verification payload mismatch');
  await page.getByRole('button',{name:'Pratinjau'}).click();
  await page.getByText('Sumber resmi: https://example.org/beasiswa-baru',{exact:false}).waitFor();
  check(await page.locator('#preview-scholarship-details').isVisible(),'Scholarship metadata missing from protected preview');
  check(await page.locator('#preview-body').textContent()==='Informasi resmi penyedia','Scholarship preview did not preserve inert plain text');
  page.once('dialog',dialog=>dialog.accept());
  await page.getByRole('button',{name:'Terbitkan'}).click();
  check(published,'Scholarship publish request did not complete after confirmation');
  const storage=await page.evaluate(()=>({local:Object.keys(localStorage),session:Object.keys(sessionStorage)}));
  check(storage.local.length===0&&storage.session.length===0,'CMS session data leaked into browser storage');
  await context.close();

  const restrictedContext=await browser.newContext({viewport:{width:375,height:812}});
  const restricted=await restrictedContext.newPage();
  await restricted.route('**/api/v1/**',async route=>{
   const url=new URL(route.request().url());
   if(url.pathname==='/api/v1/auth/session')return json(route,200,{authenticated:true,username:'scholarship.reader',csrf_token:'reader-csrf',expires_in:6000,permissions:{CMS_SCHOLARSHIP_READ:true,CMS_SCHOLARSHIP_CREATE:false,CMS_SCHOLARSHIP_EDIT:false,CMS_SCHOLARSHIP_PREVIEW:false,CMS_SCHOLARSHIP_PUBLISH:false}});
   if(url.pathname==='/api/v1/cms/scholarships')return json(route,200,{items:[scholarship],page:1,page_size:20,total:1,page_count:1});
   return json(route,403,{error:'forbidden'});
  });
  await restricted.goto('http://127.0.0.1:4175/admin.html');
  await restricted.getByRole('heading',{name:'Beasiswa',exact:true}).waitFor();
  check(await restricted.locator('#new-page-button').isHidden(),'Create scholarship action visible without SCHOLARSHIP_CREATE');
  check(await restricted.getByRole('button',{name:'Edit'}).count()===0,'Edit scholarship action visible without SCHOLARSHIP_EDIT');
  check(await restricted.getByRole('button',{name:'Pratinjau'}).count()===0,'Preview scholarship action visible without SCHOLARSHIP_PREVIEW');
  check(await restricted.getByRole('button',{name:'Terbitkan'}).count()===0,'Publish scholarship action visible without SCHOLARSHIP_PUBLISH');
  check(await restricted.evaluate(()=>document.documentElement.scrollWidth<=window.innerWidth),'Mobile scholarship workspace overflows viewport');
  await restricted.keyboard.press('Tab');
  check(await restricted.locator('.skip-link').evaluate(el=>document.activeElement===el),'Skip link is not keyboard reachable');
  await restrictedContext.close();
  console.log('CMS-008 Playwright browser tests: '+assertions+' assertions PASS');
 }finally{await browser.close();await new Promise(resolve=>server.close(resolve));}
}
main().catch(error=>{console.error(error);process.exit(1);});
