const { chromium } = require('playwright');
const { spawn } = require('node:child_process');
const assert = require('node:assert/strict');
(async () => {
 const server=spawn('php',['-S','127.0.0.1:8091'],{stdio:'ignore'});
 const browser=await chromium.launch({headless:true});
 try{
  let ready=false;for(let i=0;i<40;i++){try{const r=await fetch('http://127.0.0.1:8091/admin-gallery.html');if(r.ok){ready=true;break;}}catch{}await new Promise(x=>setTimeout(x,250));}
  assert.equal(ready,true,'gallery admin static preview must start');
  const page=await browser.newPage({viewport:{width:1440,height:1000}});
  page.on('dialog',dialog=>dialog.accept());
  let uploadSeen=false,publishSeen=false,reorderSeen=false;
  const permissions=Object.fromEntries(['CMS_GALLERY_READ','CMS_GALLERY_CREATE','CMS_GALLERY_EDIT','CMS_GALLERY_DELETE','CMS_GALLERY_PREVIEW','CMS_GALLERY_PUBLISH','CMS_GALLERY_MEDIA_UPLOAD','CMS_GALLERY_REORDER'].map(x=>[x,true]));
  const photos=[
   {id:7,public_id:'b'.repeat(32),slug:'workshop-2026',judul:'Workshop Mahasiswa',tanggal_kegiatan:'2026-12-20',alt_text:'Mahasiswa mengikuti workshop',kategori_id:1,kategori_nama:'Workshop',publication_status:'DRAFT',scan_status:'CLEAN',classification:'INTERNAL',deskripsi:'Kegiatan pengembangan kompetensi.'},
   {id:8,public_id:'c'.repeat(32),slug:'foto-arsip',judul:'Foto Arsip',tanggal_kegiatan:'2026-12-19',alt_text:'Foto arsip kegiatan',kategori_id:1,kategori_nama:'Workshop',publication_status:'DELETED',scan_status:'CLEAN',classification:'INTERNAL',deskripsi:'Foto yang dihapus secara logis.'}
  ];
  await page.route('**/api/v1/**',async route=>{
   const req=route.request(),url=new URL(req.url()),method=req.method(),path=url.pathname;
   if(path==='/api/v1/auth/session')return route.fulfill({json:{authenticated:true,username:'superadmin',csrf_token:'c'.repeat(64),permissions}});
   if(path==='/api/v1/cms/gallery/categories'&&method==='GET')return route.fulfill({json:{items:[{id:1,slug:'workshop',nama:'Workshop',status:'ACTIVE',sort_order:1}]}});
   if(path==='/api/v1/cms/gallery/photos'&&method==='GET'){
    const status=url.searchParams.get('status')||'';
    const items=status?photos.filter(p=>p.publication_status===status):photos.filter(p=>p.publication_status!=='DELETED');
    return route.fulfill({json:{items}});
   }
   if(path==='/api/v1/cms/gallery/upload'&&method==='POST'){uploadSeen=true;return route.fulfill({status:201,json:{photo_id:8,status:'DRAFT'}});}
   if(path==='/api/v1/cms/gallery/photos/7/preview')return route.fulfill({json:photos[0]});
   if(path==='/api/v1/cms/gallery/photos/7/image')return route.fulfill({status:200,contentType:'image/webp',body:Buffer.from('RIFF0000WEBP')});
   if(path==='/api/v1/cms/gallery/photos/7/publish'&&method==='POST'){publishSeen=true;photos[0].publication_status='PUBLISHED';return route.fulfill({json:{ok:true,status:'PUBLISHED'}});}
   if(path==='/api/v1/cms/gallery/reorder'&&method==='POST'){reorderSeen=true;return route.fulfill({json:{ok:true}});}
   if(path==='/api/v1/cms/gallery/photos/7/history')return route.fulfill({json:{items:[]}});
   if(path==='/api/v1/cms/gallery/photos/7'&&method==='PUT')return route.fulfill({json:{ok:true}});
   if(path==='/api/v1/cms/gallery/categories'&&method==='POST')return route.fulfill({status:201,json:{id:2}});
   return route.fulfill({status:404,json:{error:'not_found'}});
  });
  const response=await page.goto('http://127.0.0.1:8091/admin-gallery.html',{waitUntil:'networkidle'});
  assert.equal(response.status(),200);
  await page.getByRole('heading',{name:'Galeri Kegiatan Mahasiswa'}).waitFor();
  await page.getByText('Workshop Mahasiswa').waitFor();
  assert.equal(await page.locator('#save-order').isEnabled(),true,'default active-photo list should allow complete ordering');
  await page.locator('#status-filter').selectOption('DELETED');
  await page.getByText('Foto Arsip').waitFor();
  assert.equal(await page.getByRole('button',{name:'Naikkan urutan'}).count(),0,'filtered/deleted list must not expose reorder controls');
  assert.equal(await page.locator('#save-order').isDisabled(),true,'filtered/deleted list must disable Save Order');
  assert.equal(await page.locator('#photos button[data-edit="8"]').count(),0,'deleted photo must not expose edit action');
  assert.match(await page.locator('#order-hint').textContent(),/dinonaktifkan/i);
  await page.locator('#status-filter').selectOption('');
  await page.getByText('Workshop Mahasiswa').waitFor();
  assert.equal(await page.locator('#save-order').isEnabled(),true,'clearing status filter should restore full-list ordering');
  await page.screenshot({path:'artifacts/f02-p05-gallery-admin-desktop.png',fullPage:true});
  await page.getByRole('button',{name:'Preview'}).click();
  await page.locator('#preview-dialog[open]').waitFor();
  await page.getByText('Kegiatan pengembangan kompetensi.').waitFor();
  await page.locator('#preview-dialog button').click();
  await page.getByRole('button',{name:'Terbitkan'}).click();
  assert.equal(publishSeen,true,'publish action must reach API');
  await page.getByRole('button',{name:'Simpan urutan'}).click();
  assert.equal(reorderSeen,true,'reorder action must reach API');
  await page.locator('input[name="judul"]').fill('Kegiatan Baru');
  await page.locator('select[name="kategori_id"]').selectOption('1');
  await page.locator('input[name="tanggal_kegiatan"]').fill('2026-12-25');
  await page.locator('input[name="alt_text"]').fill('Foto kegiatan baru');
  await page.locator('input[name="photo"]').setInputFiles({name:'fixture.png',mimeType:'image/png',buffer:Buffer.from('png-fixture')});
  await page.getByRole('button',{name:'Unggah sebagai Draft'}).click();
  assert.equal(uploadSeen,true,'upload action must reach API');
  await page.setViewportSize({width:768,height:1024});
  assert.equal(await page.locator('html').evaluate(el=>el.scrollWidth<=window.innerWidth),true,'tablet must not overflow');
  await page.screenshot({path:'artifacts/f02-p05-gallery-admin-tablet.png',fullPage:true});
  await page.setViewportSize({width:390,height:844});
  assert.equal(await page.locator('html').evaluate(el=>el.scrollWidth<=window.innerWidth),true,'mobile must not overflow');
  await page.screenshot({path:'artifacts/f02-p05-gallery-admin-mobile.png',fullPage:true});
  console.log('F02-P05 admin browser preview, publish, reorder, upload, desktop/tablet/mobile no-overflow PASS');
 }finally{await browser.close();server.kill('SIGTERM');}
})().catch(e=>{console.error(e);process.exit(1);});
