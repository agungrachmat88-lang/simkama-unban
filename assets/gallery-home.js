(() => {
 'use strict';
 const host=document.getElementById('gallery-home-content');
 if(!host)return;
 const text=(tag,value,className)=>{const el=document.createElement(tag);if(className)el.className=className;el.textContent=String(value??'');return el;};
 const empty=()=>{const wrap=document.createElement('div');wrap.className='gallery-empty';wrap.setAttribute('role','status');wrap.append(text('span','▧','gallery-empty-icon'),text('strong','Dokumentasi akan hadir di sini'),text('span','Foto akan tampil setelah diunggah, diperiksa, dan dipublikasikan oleh pengelola berwenang.'));const link=document.createElement('a');link.className='button button-primary';link.href='/galeri';link.append(document.createTextNode('Jelajahi Galeri →'));wrap.append(link);return wrap;};
 const render=data=>{
  const items=Array.isArray(data.items)?data.items:[];
  if(!items.length){host.replaceChildren(empty());return;}
  const grid=document.createElement('div');grid.className='gallery-home-grid';
  items.slice(0,4).forEach(item=>{
   if(!item||! /^[a-f0-9]{32}$/.test(item.public_id||'')||! /^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(item.slug||''))return;
   const card=document.createElement('article');card.className='gallery-home-card';
   const link=document.createElement('a');link.href='/galeri/'+encodeURIComponent(item.slug);link.className='gallery-home-image';
   const img=document.createElement('img');img.src='/media/galeri/'+item.public_id;img.alt=String(item.alt_text||'Foto kegiatan mahasiswa');img.loading='lazy';img.decoding='async';link.append(img);
   const meta=document.createElement('div');meta.className='gallery-home-meta';
   meta.append(text('span',item.kategori_nama,'gallery-home-category'),text('time',item.tanggal_kegiatan,'gallery-home-date'));
   const title=document.createElement('h3');const titleLink=document.createElement('a');titleLink.href=link.href;titleLink.textContent=String(item.judul||'Kegiatan Mahasiswa');title.append(titleLink);
   card.append(link,meta,title);grid.append(card);
  });
  if(!grid.children.length){host.replaceChildren(empty());return;}
  const footer=document.createElement('div');footer.className='gallery-home-footer';const more=document.createElement('a');more.href='/galeri';more.className='button button-primary';more.textContent='Lihat seluruh galeri →';footer.append(more);
  host.replaceChildren(grid,footer);
 };
 fetch('/api/v1/public/gallery?page_size=4',{credentials:'same-origin',headers:{Accept:'application/json'}})
  .then(response=>{if(!response.ok)throw new Error('gallery_unavailable');return response.json();})
  .then(render)
  .catch(()=>{host.replaceChildren(empty());});
})();