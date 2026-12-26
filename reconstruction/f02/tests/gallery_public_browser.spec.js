const { chromium } = require('playwright');
const { spawn } = require('node:child_process');
const assert = require('node:assert/strict');
(async()=>{
 const server=spawn('php',['-S','127.0.0.1:8092','reconstruction/f02/tests/gallery_public_browser_router.php'],{stdio:'ignore'});
 const browser=await chromium.launch({headless:true});
 try{
  let ready=false;for(let i=0;i<40;i++){try{const r=await fetch('http://127.0.0.1:8092/galeri');if(r.ok){ready=true;break;}}catch{}await new Promise(x=>setTimeout(x,250));}
  assert.equal(ready,true,'isolated public gallery preview must start');
  const page=await browser.newPage({viewport:{width:1440,height:950}});
  page.setDefaultTimeout(10000);
  page.setDefaultNavigationTimeout(15000);
  await page.route('**/*',route=>{
   const url=new URL(route.request().url());
   if(url.hostname!=='127.0.0.1'&&url.hostname!=='localhost')return route.abort();
   return route.continue();
  });
  let response=await page.goto('http://127.0.0.1:8092/',{waitUntil:'domcontentloaded'});
  assert.equal(response.status(),200);
  await page.locator('.gallery-home-card').first().waitFor();
  assert.equal(await page.locator('.gallery-home-card').count(),2);
  await page.locator('.gallery-home-card img').first().evaluate(img=>img.decode());
  assert.equal(await page.locator('.gallery-home-card img').first().getAttribute('alt'),'Mahasiswa mengikuti workshop di kampus');
  assert.equal(await page.getByRole('link',{name:'Lihat seluruh galeri →'}).getAttribute('href'),'/galeri');
  await page.screenshot({path:'artifacts/f02-p05-gallery-homepage-desktop.png',fullPage:true});
  response=await page.goto('http://127.0.0.1:8092/galeri',{waitUntil:'networkidle'});
  assert.equal(response.status(),200);
  await page.getByRole('heading',{name:'Galeri Kegiatan Mahasiswa'}).waitFor();
  assert.equal(await page.locator('.card').count(),2);
  assert.equal(await page.getByRole('link',{name:/Workshop \(1\)/}).getAttribute('href'),'/galeri?category=workshop');
  const image=page.locator('.card img').first();
  await image.evaluate(img=>img.decode());
  assert.equal(await image.getAttribute('alt'),'Mahasiswa mengikuti workshop di kampus');
  assert.equal(await page.locator('html').evaluate(el=>el.scrollWidth<=window.innerWidth),true);
  await page.screenshot({path:'artifacts/f02-p05-gallery-public-desktop.png',fullPage:true});
  await page.getByRole('link',{name:/Workshop \(1\)/}).click();
  await page.waitForURL('**/galeri?category=workshop');
  assert.equal(await page.locator('.card').count(),1);
  assert.equal(await page.locator('.card h2').first().innerText(),'Workshop Mahasiswa');
  await page.locator('.card h2 a').click();
  await page.getByRole('heading',{name:'Workshop Mahasiswa'}).waitFor();
  assert.equal(await page.locator('figure img').getAttribute('alt'),'Mahasiswa mengikuti workshop di kampus');
  await page.locator('figure img').evaluate(img=>img.decode());
  await page.setViewportSize({width:768,height:1024});
  await page.goto('http://127.0.0.1:8092/galeri',{waitUntil:'networkidle'});
  assert.equal(await page.locator('html').evaluate(el=>el.scrollWidth<=window.innerWidth),true,'tablet must not overflow');
  await page.screenshot({path:'artifacts/f02-p05-gallery-public-tablet.png',fullPage:true});
  await page.setViewportSize({width:390,height:844});
  await page.goto('http://127.0.0.1:8092/galeri',{waitUntil:'networkidle'});
  assert.equal(await page.locator('html').evaluate(el=>el.scrollWidth<=window.innerWidth),true,'mobile must not overflow');
  await page.screenshot({path:'artifacts/f02-p05-gallery-public-mobile.png',fullPage:true});
  const empty=await fetch('http://127.0.0.1:8092/galeri?category=empty');
  assert.equal(empty.status,200);
  assert.match(await empty.text(),/Belum ada foto kegiatan/);
  const missing=await fetch('http://127.0.0.1:8092/galeri/tidak-ada');
  assert.equal(missing.status,404);
  console.log('F02-P05 public gallery category, detail, image, alt text, empty state and desktop/tablet/mobile PASS');
 }finally{await browser.close();server.kill('SIGTERM');}
})().catch(e=>{console.error(e);process.exit(1);});
