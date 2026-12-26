const { spawn } = require('node:child_process');
const assert = require('node:assert/strict');

(async () => {
 const port=8093;
 const base=`http://127.0.0.1:${port}`;
 const storage='/tmp/simkama-f02-p05-upload-private';
 const env={...process.env,APP_ORIGIN:'https://simkama.test',LOGIN_FINGERPRINT_KEY:'k'.repeat(64),GALLERY_PRIVATE_STORAGE:storage,GALLERY_CLAMD_SOCKET:process.env.GALLERY_CLAMD_SOCKET||'tcp://127.0.0.1:3310'};
 const server=spawn('php',['-S',`127.0.0.1:${port}`,'-t','.','reconstruction/f02/tests/gallery_upload_integration_router.php'],{env,stdio:'ignore'});
 try {
  let ready=false;
  for(let i=0;i<60;i++){
   try{const r=await fetch(base+'/test/ready');if(r.ok){ready=true;break;}}catch{}
   await new Promise(resolve=>setTimeout(resolve,250));
  }
  assert.equal(ready,true,'real gallery upload HTTP router must start');

  const session=async user_id=>{
   const r=await fetch(base+`/test/session?user_id=${user_id}`);
   assert.equal(r.status,200,'test session must be created');
   return r.json();
  };
  const admin=await session(2);
  const operator=await session(3);
  const pngResponse=await fetch(base+'/test/png');
  assert.equal(pngResponse.status,200);
  const png=Buffer.from(await pngResponse.arrayBuffer());
  assert.ok(png.length>30,'GD must generate a valid PNG fixture');

  const makeForm=(filename,category='1')=>{
   const form=new FormData();
   form.append('photo',new Blob([png],{type:'image/png'}),filename);
   form.append('kategori_id',category);
   form.append('judul','Uji Upload Galeri');
   form.append('tanggal_kegiatan','2026-12-26');
   form.append('deskripsi','Uji alur unggah galeri end-to-end.');
   form.append('alt_text','Foto uji unggah galeri');
   return form;
  };
  const upload=async({token,csrf,origin='https://simkama.test',filename='valid.png',category='1',includeCsrf=true})=>{
   const headers={Cookie:`__Host-simkama_session=${token}`};
   if(origin!==null)headers.Origin=origin;
   if(includeCsrf)headers['X-CSRF-Token']=csrf;
   return fetch(base+'/api/v1/cms/gallery/upload',{method:'POST',headers,body:makeForm(filename,category)});
  };

  let response=await upload({token:admin.session_token,csrf:admin.csrf_token,origin:'https://evil.example'});
  assert.equal(response.status,403,'cross-origin upload must be rejected');

  response=await upload({token:admin.session_token,csrf:admin.csrf_token,includeCsrf:false});
  assert.equal(response.status,403,'missing CSRF token must be rejected');

  response=await upload({token:operator.session_token,csrf:operator.csrf_token});
  assert.equal(response.status,403,'non-Super-Admin role must not upload gallery media');

  response=await upload({token:admin.session_token,csrf:admin.csrf_token,filename:'wrong-extension.jpg'});
  assert.equal(response.status,422,'MIME/extension mismatch must be rejected');

  const categories=await fetch(base+'/api/v1/cms/gallery/categories',{headers:{Cookie:`__Host-simkama_session=${admin.session_token}`}});
  assert.equal(categories.status,200,'Super Admin may read gallery categories');

  const beforeRollback=await (await fetch(base+'/test/stats')).json();
  response=await upload({token:admin.session_token,csrf:admin.csrf_token,category:'99999'});
  assert.equal(response.status,422,'invalid category must roll back a sanitized upload');
  const afterRollback=await (await fetch(base+'/test/stats')).json();
  assert.deepEqual(afterRollback,beforeRollback,'failed upload must not leave a database row or orphaned private file');

  response=await upload({token:admin.session_token,csrf:admin.csrf_token});
  assert.equal(response.status,201,'valid multipart upload must complete through the real controller and ClamAV scanner');
  const created=await response.json();
  assert.ok(Number.isInteger(created.photo_id)&&created.photo_id>0);
  assert.equal(created.status,'DRAFT');

  let publicResponse=await fetch(base+'/api/v1/public/gallery');
  assert.equal(publicResponse.status,200);
  let publicData=await publicResponse.json();
  assert.equal(publicData.items.length,0,'draft upload must not be visible publicly');

  const verifyResponse=await fetch(base+`/test/verify?photo_id=${created.photo_id}`);
  assert.equal(verifyResponse.status,200);
  const verified=await verifyResponse.json();
  assert.equal(verified.publication_status,'DRAFT');
  assert.equal(verified.classification,'INTERNAL');
  assert.equal(verified.scan_status,'CLEAN');
  assert.equal(verified.mime_type,'image/webp');
  assert.equal(verified.file_exists,true);
  assert.equal(verified.outside_webroot,true);
  assert.equal(verified.mode,384,'private media file must be mode 0600');
  assert.equal(verified.checksum_valid,true);
  assert.equal(verified.scan_clean_events,2,'source and sanitized WebP scan outcomes must both be audited');

  const headers={Cookie:`__Host-simkama_session=${admin.session_token}`,Origin:'https://simkama.test','X-CSRF-Token':admin.csrf_token,'Content-Type':'application/json'};
  response=await fetch(base+`/api/v1/cms/gallery/photos/${created.photo_id}/publish`,{method:'POST',headers,body:'{}'});
  assert.equal(response.status,200,'Super Admin may publish only after scan and metadata validation');

  publicResponse=await fetch(base+'/api/v1/public/gallery');
  publicData=await publicResponse.json();
  assert.equal(publicData.items.length,1,'published and CLEAN media must appear in public projection');
  const publicId=publicData.items[0].public_id;
  response=await fetch(base+`/media/galeri/${publicId}`);
  assert.equal(response.status,200,'published public image must resolve from private storage');
  assert.equal(response.headers.get('content-type'),'image/webp');
  assert.ok((await response.arrayBuffer()).byteLength>30);

  response=await fetch(base+`/api/v1/cms/gallery/photos/${created.photo_id}/unpublish`,{method:'POST',headers,body:'{}'});
  assert.equal(response.status,200,'Super Admin may withdraw gallery content');
  publicResponse=await fetch(base+'/api/v1/public/gallery');
  publicData=await publicResponse.json();
  assert.equal(publicData.items.length,0,'unpublished media must disappear from public projection');
  response=await fetch(base+`/media/galeri/${publicId}`);
  assert.equal(response.status,404,'unpublished media must no longer resolve publicly');

  const finalVerify=await (await fetch(base+`/test/verify?photo_id=${created.photo_id}`)).json();
  assert.equal(finalVerify.publication_status,'UNPUBLISHED');
  assert.equal(finalVerify.classification,'INTERNAL');

  response=await upload({token:admin.session_token,csrf:admin.csrf_token,filename:'fourth-attempt.jpg'});
  assert.equal(response.status,422,'fourth upload attempt is processed but invalid MIME/extension is rejected');
  response=await upload({token:admin.session_token,csrf:admin.csrf_token,filename:'fifth-attempt.jpg'});
  assert.equal(response.status,422,'fifth upload attempt is processed but invalid MIME/extension is rejected');
  response=await upload({token:admin.session_token,csrf:admin.csrf_token,filename:'sixth-attempt.jpg'});
  assert.equal(response.status,429,'sixth upload attempt within fifteen minutes is rate limited');

  console.log('F02-P05 real multipart HTTP upload, session, CSRF, HTTPS Origin, Super Admin scope, ClamAV, private storage, rollback, rate limit, publish/unpublish and public media integration PASS');
 } finally {
  if(server.exitCode===null&&server.signalCode===null){
   await new Promise(resolve=>{server.once('exit',resolve);server.kill('SIGTERM');});
  }
 }
})().catch(error=>{console.error(error);process.exit(1);});
