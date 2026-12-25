const { chromium } = require('playwright');
const { spawn } = require('node:child_process');
const assert = require('node:assert/strict');
(async () => {
 const server=spawn('php',['-S','127.0.0.1:8090','reconstruction/f02/tests/achievement_browser_router.php'],{stdio:'ignore'});
 const browser=await chromium.launch({headless:true});
 try {
  let ready=false;
  for(let i=0;i<40;i++){try{const r=await fetch('http://127.0.0.1:8090/prestasi');if(r.ok){ready=true;break;}}catch{} await new Promise(x=>setTimeout(x,250));}
  assert.equal(ready,true,'isolated achievement preview must start');
  const page=await browser.newPage({viewport:{width:1440,height:900}});
  const response=await page.goto('http://127.0.0.1:8090/prestasi',{waitUntil:'networkidle'});
  assert.equal(response.status(),200);
  await page.getByRole('heading',{name:'Prestasi Mahasiswa'}).waitFor();
  assert.equal(await page.locator('.item').count(),2);
  assert.equal(await page.getByRole('link',{name:'Juara Inovasi Nasional'}).getAttribute('href'),'/prestasi/juara-inovasi-nasional');
  assert.equal(await page.locator('html').evaluate(el=>el.scrollWidth<=window.innerWidth),true);
  await page.screenshot({path:'artifacts/f02-p04-achievement-desktop.png',fullPage:true});
  await page.getByRole('searchbox',{name:'Cari prestasi'}).fill('Regional');
  await page.getByRole('button',{name:'Cari'}).click();
  assert.equal(await page.locator('.item').count(),1);
  assert.equal(await page.getByRole('heading',{name:'Finalis Kompetisi Digital'}).count(),1);
  const detail=await page.goto('http://127.0.0.1:8090/prestasi/juara-inovasi-nasional',{waitUntil:'networkidle'});
  assert.equal(detail.status(),200);
  await page.getByText('Ringkasan publik yang tidak memuat identitas mahasiswa.').waitFor();
  await page.setViewportSize({width:768,height:1024});
  await page.goto('http://127.0.0.1:8090/prestasi',{waitUntil:'networkidle'});
  assert.equal(await page.locator('html').evaluate(el=>el.scrollWidth<=window.innerWidth),true,'tablet must not overflow');
  await page.screenshot({path:'artifacts/f02-p04-achievement-tablet.png',fullPage:true});
  await page.setViewportSize({width:390,height:844});
  await page.goto('http://127.0.0.1:8090/prestasi',{waitUntil:'networkidle'});
  assert.equal(await page.locator('html').evaluate(el=>el.scrollWidth<=window.innerWidth),true,'mobile must not overflow');
  await page.screenshot({path:'artifacts/f02-p04-achievement-mobile.png',fullPage:true});
  const empty=await fetch('http://127.0.0.1:8090/prestasi?search=not-found');
  assert.equal(empty.status,200);
  assert.match(await empty.text(),/Belum ada prestasi yang diverifikasi/);
  const missing=await fetch('http://127.0.0.1:8090/prestasi/no-such-award');
  assert.equal(missing.status,404);
  console.log('F02-P04 Playwright desktop/tablet/mobile, list/detail/search/empty/404/no-overflow PASS');
 } finally {await browser.close();server.kill('SIGTERM');}
})().catch(e=>{console.error(e);process.exit(1);});
