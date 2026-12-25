'use strict';
const http = require('http');
const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');

const root = path.resolve(__dirname, '../../../');
const mime = {'.html':'text/html; charset=utf-8','.js':'text/javascript; charset=utf-8','.css':'text/css; charset=utf-8'};
const server = http.createServer((req,res) => {
  const pathname = new URL(req.url,'http://127.0.0.1').pathname;
  const file = path.resolve(root,'.'+pathname);
  if (!file.startsWith(root + path.sep) && file !== root) { res.writeHead(403).end(); return; }
  fs.readFile(file,(error,data) => {
    if (error) { res.writeHead(404).end(); return; }
    res.writeHead(200,{'Content-Type':mime[path.extname(file)]||'application/octet-stream','X-Content-Type-Options':'nosniff'});
    res.end(data);
  });
});

(async () => {
  await new Promise(resolve => server.listen(0,'127.0.0.1',resolve));
  const browser = await chromium.launch({headless:true});
  let items = [{id:1,parent_item_id:null,page_id:null,label:'Beranda',target_type:'ROUTE',target_value:'/',sort_order:0,is_visible:true,target_valid:true},{id:3,parent_item_id:1,page_id:42,label:'Profil',target_type:'PAGE',target_value:null,sort_order:1,is_visible:true,target_valid:true}];
  let writes = 0;
  try {
    const context = await browser.newContext();
    const page = await context.newPage();
    await page.route('**/api/v1/auth/session',route => route.fulfill({status:200,contentType:'application/json',body:JSON.stringify({authenticated:true,username:'nav.manager',csrf_token:'x'.repeat(64),expires_in:7200,permissions:{CMS_NAVIGATION_READ:true,CMS_NAVIGATION_MANAGE:true}})}));
    await page.route('**/api/v1/cms/navigation',route => route.fulfill({status:200,contentType:'application/json',body:JSON.stringify({navigation:{code:'PRIMARY',name:'Navigasi Utama',status:'ACTIVE'},items})}));
    await page.route('**/api/v1/cms/navigation/items',async route => {
      writes++;
      const data = route.request().postDataJSON();
      items = [...items,{id:2,parent_item_id:data.parent_item_id,page_id:data.page_id,label:data.label,target_type:data.target_type,target_value:data.target_value,sort_order:data.sort_order,is_visible:data.is_visible,target_valid:true}];
      await route.fulfill({status:201,contentType:'application/json',body:JSON.stringify({item_id:2})});
    });
    await page.goto('http://127.0.0.1:'+server.address().port+'/admin.html');
    await page.getByRole('heading',{name:'Navigasi utama'}).waitFor();
    if (await page.getByRole('button',{name:'Item baru'}).isHidden()) throw new Error('Manager cannot see create control');
    if (await page.locator('#navigation-rows').getByText('Beranda',{exact:true}).count() !== 1) throw new Error('Existing root item not rendered');
    await page.getByRole('button',{name:'Ubah'}).nth(1).click();
    if (await page.locator('#navigation-page-id').isDisabled()) throw new Error('PAGE target field remained disabled while editing');
    if (await page.locator('#navigation-target-value').isEnabled()) throw new Error('PAGE target allowed arbitrary target_value');
    await page.getByRole('button',{name:'Batal'}).click();
    await page.getByRole('button',{name:'Item baru'}).click();
    await page.locator('#navigation-label').fill('Layanan');
    await page.locator('#navigation-target-value').fill('/faq');
    await page.locator('#navigation-sort').fill('2');
    await page.getByRole('button',{name:'Simpan item'}).click();
    await page.locator('#navigation-rows').getByText('Layanan',{exact:true}).waitFor();
    if (writes !== 1) throw new Error('Navigation save request was not sent exactly once');
    if (await page.locator('#navigation-form').isVisible()) throw new Error('Navigation editor did not close after save');
    await page.getByRole('button',{name:'Item baru'}).click();
    await page.locator('#navigation-label').fill('Halaman Profil');
    await page.locator('#navigation-target-type').selectOption('PAGE');
    if (await page.locator('#navigation-page-id').isDisabled()) throw new Error('PAGE target field is disabled for a new item');
    if (await page.locator('#navigation-target-value').isEnabled()) throw new Error('PAGE target value must be disabled');
    await page.locator('#navigation-page-id').fill('42');
    await page.locator('#navigation-parent').selectOption('1');
    const validity = await page.locator('#navigation-form').evaluate(form => ({valid:form.checkValidity(),invalid:[...form.elements].filter(field => !field.checkValidity()).map(field => ({id:field.id,value:field.value,message:field.validationMessage}))}));
    if (!validity.valid) throw new Error('PAGE navigation form invalid: '+JSON.stringify(validity.invalid));
    await page.getByRole('button',{name:'Simpan item'}).click();
    await page.waitForTimeout(250);
    if (writes !== 2) {
      const message = await page.locator('#navigation-message').textContent();
      throw new Error('PAGE navigation save request was not sent; UI message: '+message);
    }
    const navState = await page.evaluate(() => ({rows:document.querySelector('#navigation-rows').innerText,message:document.querySelector('#navigation-message').innerText,formHidden:document.querySelector('#navigation-form').hidden}));
    if (!navState.rows.includes('Halaman Profil')) throw new Error('PAGE item not rendered; state='+JSON.stringify(navState)+'; captured='+JSON.stringify(items[items.length-1]));
    await context.close();

    const readOnly = await browser.newContext();
    const readerPage = await readOnly.newPage();
    await readerPage.route('**/api/v1/auth/session',route => route.fulfill({status:200,contentType:'application/json',body:JSON.stringify({authenticated:true,username:'nav.reader',csrf_token:'y'.repeat(64),expires_in:7200,permissions:{CMS_NAVIGATION_READ:true,CMS_NAVIGATION_MANAGE:false}})}));
    await readerPage.route('**/api/v1/cms/navigation',route => route.fulfill({status:200,contentType:'application/json',body:JSON.stringify({navigation:{code:'PRIMARY',name:'Navigasi Utama',status:'ACTIVE'},items})}));
    await readerPage.goto('http://127.0.0.1:'+server.address().port+'/admin.html');
    await readerPage.getByRole('heading',{name:'Navigasi utama'}).waitFor();
    if (await readerPage.getByRole('button',{name:'Item baru'}).isVisible()) throw new Error('Read-only user can see create control');
    if (await readerPage.getByRole('button',{name:'Ubah'}).count() !== 0) throw new Error('Read-only user can see edit control');
    await readOnly.close();
    console.log('CMS-010 Playwright navigation admin: 11 assertions PASS; manager can create ROUTE/PAGE items, reader is read-only');
  } finally {
    await browser.close();
    await new Promise(resolve => server.close(resolve));
  }
})().catch(error => { console.error(error); process.exit(1); });
