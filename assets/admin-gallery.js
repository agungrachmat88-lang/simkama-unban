(() => {
'use strict';
const $=s=>document.querySelector(s);
let csrf='',permissions={},photos=[],categories=[];
const notice=(msg,type='success')=>{const n=$('#notice');n.textContent=msg;n.className=type;};
const request=async(url,options={})=>{
 const headers={...(options.headers||{})};
 if(csrf&&options.method&&options.method!=='GET')headers['X-CSRF-Token']=csrf;
 if(options.body&&!(options.body instanceof FormData))headers['Content-Type']='application/json';
 const response=await fetch(url,{credentials:'same-origin',...options,headers});
 const data=await response.json().catch(()=>({error:'invalid_response'}));
 if(!response.ok){if(response.status===401&&location.pathname!=='/admin.html')location.href='/admin.html';throw new Error(data.error||('HTTP '+response.status));}
 return data;
};
const requirePermission=code=>{if(permissions[code]!==true)throw new Error('Akses tidak diberikan: '+code);};
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const loadSession=async()=>{
 const s=await request('/api/v1/auth/session',{method:'POST'});
 csrf=s.csrf_token;permissions=s.permissions||{};
 if(!s.authenticated)throw new Error('Sesi tidak aktif.');
 requirePermission('CMS_GALLERY_READ');
};
const loadCategories=async()=>{
 const d=await request('/api/v1/cms/gallery/categories');categories=d.items||[];
 $('#categories').innerHTML=d.items.length?d.items.map(c=>'<span class="category">'+esc(c.nama)+' · '+esc(c.status)+' <button type="button" data-edit-category="'+c.id+'" class="secondary">Edit</button></span>').join(''):'<p class="empty">Belum ada kategori.</p>';
 $('#upload-category').innerHTML='<option value="">Pilih kategori</option>'+d.items.filter(c=>c.status==='ACTIVE').map(c=>'<option value="'+c.id+'">'+esc(c.nama)+'</option>').join('');
};
const renderPhotos=()=>{
  const filter=$('#status-filter').value;
  const reorderAllowed=filter===''&&photos.length>0&&photos.length<200;
  $('#save-order').disabled=!reorderAllowed;
  $('#order-hint').textContent=filter!==''?'Pengurutan dinonaktifkan saat filter status aktif. Pilih Semua status untuk mengurutkan seluruh foto aktif.':photos.length===0?'Belum ada foto aktif untuk diurutkan.':photos.length>=200?'Pengurutan dinonaktifkan pada 200 foto atau lebih; pengurutan galeri besar memerlukan pengelolaan halaman khusus.':'Urutan mencakup seluruh foto aktif. Gunakan tombol panah lalu simpan urutan.';
  $('#photos').innerHTML=photos.length?photos.map((p,i)=>{
   const orderButtons=reorderAllowed?'<button class="secondary" data-up="'+i+'" aria-label="Naikkan urutan">↑</button><button class="secondary" data-down="'+i+'" aria-label="Turunkan urutan">↓</button>':'';
   const mutable=p.publication_status!=='DELETED';
   const actions=(mutable?'<button class="secondary" data-edit="'+p.id+'">Edit</button>':'')+'<button class="secondary" data-preview="'+p.id+'">Preview</button><button class="secondary" data-history="'+p.id+'">Riwayat</button>'+(mutable?(p.publication_status==='PUBLISHED'?'<button data-unpublish="'+p.id+'">Tarik</button>':'<button data-publish="'+p.id+'">Terbitkan</button>')+'<button data-delete="'+p.id+'" class="secondary">Hapus</button>':'');
   return '<article class="photo" data-id="'+p.id+'"><img src="/api/v1/cms/gallery/photos/'+p.id+'/image" alt=""><div><h3>'+esc(p.judul)+'</h3><p>'+esc(p.kategori_nama)+' · '+esc(p.tanggal_kegiatan)+' · <span class="status">'+esc(p.publication_status)+'</span></p><p>Media: '+esc(p.scan_status)+' / '+esc(p.classification)+'</p></div><div class="actions">'+orderButtons+actions+'</div></article>';
  }).join(''):'<p class="empty">Belum ada foto pada status ini.</p>';
};
const loadPhotos=async()=>{
  const d=await request('/api/v1/cms/gallery/photos?status='+encodeURIComponent($('#status-filter').value));
  photos=d.items||[];
  renderPhotos();
};
const refresh=async()=>{await loadCategories();await loadPhotos();};
$('#upload-form').addEventListener('submit',async e=>{
 e.preventDefault();
 try{requirePermission('CMS_GALLERY_MEDIA_UPLOAD');const fd=new FormData(e.currentTarget);await request('/api/v1/cms/gallery/upload',{method:'POST',body:fd});e.currentTarget.reset();await refresh();notice('Foto berhasil diunggah sebagai draft.');}
 catch(err){notice(err.message,'error');}
});
$('#category-form').addEventListener('submit',async e=>{
 e.preventDefault();
 try{requirePermission('CMS_GALLERY_CREATE');const fd=new FormData(e.currentTarget);await request('/api/v1/cms/gallery/categories',{method:'POST',body:JSON.stringify({nama:fd.get('nama'),slug:fd.get('slug'),deskripsi:fd.get('deskripsi')})});e.currentTarget.reset();await loadCategories();notice('Kategori ditambahkan.');}
 catch(err){notice(err.message,'error');}
});
$('#categories').addEventListener('click',async e=>{
 const b=e.target.closest('[data-edit-category]');if(!b)return;
 try{requirePermission('CMS_GALLERY_EDIT');const id=Number(b.dataset.editCategory);const nama=prompt('Nama kategori baru:');if(!nama)return;const slug=prompt('Slug kategori (huruf kecil dan tanda hubung):');if(!slug)return;const deskripsi=prompt('Deskripsi kategori (boleh kosong):','');if(deskripsi===null)return;const status=prompt('Status kategori: ACTIVE atau INACTIVE','ACTIVE');if(!['ACTIVE','INACTIVE'].includes(status))throw new Error('Status kategori tidak valid.');const sort_order=Number(prompt('Urutan kategori (angka):','0'));if(!Number.isInteger(sort_order)||sort_order<0)throw new Error('Urutan kategori tidak valid.');await request('/api/v1/cms/gallery/categories/'+id,{method:'PUT',body:JSON.stringify({nama,slug,deskripsi,status,sort_order})});await loadCategories();notice('Kategori diperbarui.');}
 catch(err){notice(err.message,'error');}
});
$('#photos').addEventListener('click',async e=>{
 const b=e.target.closest('button');if(!b)return;
 try{
  if(b.dataset.up!==undefined||b.dataset.down!==undefined){const i=Number(b.dataset.up??b.dataset.down),j=b.dataset.up!==undefined?i-1:i+1;if(j<0||j>=photos.length)return;[photos[i],photos[j]]=[photos[j],photos[i]];renderOrder();return;}
  if(b.dataset.edit){requirePermission('CMS_GALLERY_EDIT');const p=photos.find(x=>Number(x.id)===Number(b.dataset.edit));if(!p)return;const judul=prompt('Judul foto:',p.judul);if(judul===null)return;const alt_text=prompt('Alt text:',p.alt_text);if(alt_text===null)return;const tanggal_kegiatan=prompt('Tanggal YYYY-MM-DD:',p.tanggal_kegiatan);if(tanggal_kegiatan===null)return;const deskripsi=prompt('Deskripsi:',p.deskripsi||'');if(deskripsi===null)return;const categoryOptions=categories.filter(x=>x.status==='ACTIVE').map(x=>x.id+': '+x.nama).join('\\n');const kategori_id=Number(prompt('ID kategori aktif:\\n'+categoryOptions,String(p.kategori_id)));if(!categories.some(x=>x.status==='ACTIVE'&&Number(x.id)===kategori_id))throw new Error('Kategori aktif tidak valid.');await request('/api/v1/cms/gallery/photos/'+p.id,{method:'PUT',body:JSON.stringify({judul,alt_text,tanggal_kegiatan,deskripsi,kategori_id})});await loadPhotos();notice('Data foto diperbarui.');}
  if(b.dataset.preview){requirePermission('CMS_GALLERY_PREVIEW');const p=await request('/api/v1/cms/gallery/photos/'+b.dataset.preview+'/preview');$('#preview-content').innerHTML='<h2>'+esc(p.judul)+'</h2><p>'+esc(p.kategori_nama)+' · '+esc(p.tanggal_kegiatan)+' · '+esc(p.publication_status)+'</p><img style="display:block;max-width:100%;max-height:65vh;object-fit:contain" src="/api/v1/cms/gallery/photos/'+p.id+'/image" alt="'+esc(p.alt_text)+'"><p>'+esc(p.deskripsi||'')+'</p><small>Alt text: '+esc(p.alt_text)+'</small>';$('#preview-dialog').showModal();}
  if(b.dataset.history){requirePermission('CMS_GALLERY_READ');const h=await request('/api/v1/cms/gallery/photos/'+b.dataset.history+'/history');alert('RIWAYAT PERUBAHAN\n'+(h.items||[]).map(x=>x.event_at+' · '+x.event_code+' · '+x.metadata).join('\n'));}
  if(b.dataset.publish||b.dataset.unpublish){requirePermission('CMS_GALLERY_PUBLISH');const id=b.dataset.publish||b.dataset.unpublish;const action=b.dataset.publish?'publish':'unpublish';if(!confirm(action==='publish'?'Terbitkan foto ini?':'Tarik foto ini dari publikasi?'))return;await request('/api/v1/cms/gallery/photos/'+id+'/'+action,{method:'POST',body:'{}'});await loadPhotos();notice(action==='publish'?'Foto diterbitkan.':'Publikasi foto ditarik.');}
  if(b.dataset.delete){requirePermission('CMS_GALLERY_DELETE');if(!confirm('Hapus foto ini dari galeri? Berkas kanonis dipertahankan sesuai kebijakan retensi.'))return;await request('/api/v1/cms/gallery/photos/'+b.dataset.delete,{method:'DELETE'});await loadPhotos();notice('Foto ditandai dihapus.');}
 }catch(err){notice(err.message,'error');}
});
function renderOrder(){renderPhotos();}
$('#save-order').addEventListener('click',async()=>{
 try{requirePermission('CMS_GALLERY_REORDER');await request('/api/v1/cms/gallery/reorder',{method:'POST',body:JSON.stringify({ordered_ids:photos.map(p=>Number(p.id))})});await loadPhotos();notice('Urutan galeri disimpan.');}
 catch(err){notice(err.message,'error');}
});
$('#status-filter').addEventListener('change',()=>loadPhotos().catch(e=>notice(e.message,'error')));
$('#reload').addEventListener('click',()=>refresh().then(()=>notice('Data dimuat ulang.')).catch(e=>notice(e.message,'error')));
(async()=>{try{await loadSession();await refresh();notice('Sesi terverifikasi. Pengelolaan galeri siap.');}catch(e){notice(e.message,'error');if(e.message.includes('Sesi tidak aktif'))location.href='/admin.html';}})();
})();