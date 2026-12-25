<?php
declare(strict_types=1);

namespace Simkama\F02;

use Closure;
use InvalidArgumentException;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use Throwable;

/** Public ORMAWA/UKM directory. Only approved public-profile fields are rendered. */
final class OrmawaDirectoryController
{
    private readonly Closure $list;
    private readonly Closure $detail;

    public function __construct(callable $list,callable $detail)
    {
        $this->list=Closure::fromCallable($list);
        $this->detail=Closure::fromCallable($detail);
    }

    public function handle(HttpRequest $request):HttpResponse
    {
        if($request->method!=='GET'||$request->path!=='/organisasi')return $this->error(404,'Halaman tidak ditemukan','Halaman yang Anda cari tidak tersedia.');
        try{
            $code=$request->query['code']??null;
            if($code!==null){
                $type=$request->query['type']??'';
                if(!is_string($code)||!is_string($type))throw new InvalidArgumentException('Invalid organization identifier.');
                $item=($this->detail)($type,$code);
                if(!is_array($item))return $this->error(404,'Profil tidak tersedia','Profil organisasi belum tersedia untuk publik.');
                $html=$this->detailHtml($item);
                return new HttpResponse(200,$this->headers(),$html);
            }
            $type=$request->query['type']??'ALL';
            if(!is_string($type)||!in_array($type,['ALL','ORMAWA','UKM'],true))throw new InvalidArgumentException('Invalid organization type.');
            $filters=$request->query;$filters['type']=$type;
            $data=($this->list)($filters);
            if(!is_array($data)||!isset($data['items'],$data['page'],$data['page_count'])||!is_array($data['items']))throw new \RuntimeException('Invalid directory read model.');
            $cards='';
            foreach($data['items'] as $item){
                if(!is_array($item)||!isset($item['entity_type'],$item['entity_code'],$item['name']))throw new \RuntimeException('Incomplete public profile.');
                $itemType=(string)$item['entity_type'];$itemCode=(string)$item['entity_code'];
                $url='/organisasi?'.http_build_query(['type'=>$itemType,'code'=>$itemCode]);
                $cards.='<article class="item"><span class="type">'.$this->escape($itemType==='UKM'?'UNIT KEGIATAN MAHASISWA':'ORGANISASI MAHASISWA').'</span>';
                if(trim((string)($item['category']??''))!=='')$cards.='<span class="category">'.$this->escape((string)$item['category']).'</span>';
                $cards.='<h2><a href="'.$this->escape($url).'">'.$this->escape((string)$item['name']).'</a></h2>';
                if(trim((string)($item['summary']??''))!=='')$cards.='<p>'.$this->escape((string)$item['summary']).'</p>';
                $cards.='<a class="detail" href="'.$this->escape($url).'">Lihat profil →</a></article>';
            }
            if($cards==='')$cards='<div class="empty"><strong>Informasi organisasi belum tersedia.</strong><p>Profil akan ditampilkan setelah data organisasi diverifikasi dan disetujui untuk dipublikasikan.</p></div>';
            $page=(int)$data['page'];$pageCount=(int)$data['page_count'];$search=(string)($request->query['search']??'');
            $pagination='';
            if($pageCount>1){
                $pagination='<nav class="pagination" aria-label="Navigasi halaman">';
                if($page>1)$pagination.='<a href="'.$this->escape('/organisasi?'.http_build_query(['type'=>$type,'page'=>$page-1,'search'=>$search])).'">← Sebelumnya</a>';
                $pagination.='<span>Halaman '.$page.' dari '.$pageCount.'</span>';
                if($page<$pageCount)$pagination.='<a href="'.$this->escape('/organisasi?'.http_build_query(['type'=>$type,'page'=>$page+1,'search'=>$search])).'">Berikutnya →</a>';
                $pagination.='</nav>';
            }
            $selected=static fn(string $value):string=>$type===$value?' selected':'';
            $html='<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="index,follow"><title>Organisasi &amp; UKM | SIMKAMA UNBAN</title><meta name="description" content="Direktori organisasi mahasiswa dan unit kegiatan mahasiswa yang telah diverifikasi dan disetujui untuk publikasi."><style>
:root{--navy:#10243d;--blue:#1769d2;--ink:#172b40;--muted:#687583;--paper:#f5f7fa}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font-family:Arial,Helvetica,sans-serif;line-height:1.65}.top{background:var(--navy);color:#fff;padding:10px max(calc((100% - 1080px)/2),22px);font-size:10px;letter-spacing:1px}header{background:#fff;border-bottom:1px solid #e6eaf0}.nav{width:min(1080px,calc(100% - 44px));margin:auto;min-height:72px;display:flex;align-items:center;justify-content:space-between;gap:18px}.brand{color:var(--navy);font-weight:800;text-decoration:none;letter-spacing:1.4px}.back{color:var(--navy);font-size:13px;font-weight:700;text-decoration:none}main{width:min(980px,calc(100% - 44px));margin:48px auto 70px}.eyebrow{color:var(--blue);font-size:11px;font-weight:800;letter-spacing:1.5px}h1{font-size:clamp(30px,5vw,46px);line-height:1.15;color:var(--navy);margin:8px 0}.intro{color:var(--muted);margin:0 0 26px}.search{display:grid;grid-template-columns:minmax(0,1fr) 180px auto;gap:10px;background:#fff;border:1px solid #e3e8ef;padding:14px;margin:22px 0}.search input,.search select{min-width:0;padding:11px;border:1px solid #cbd5e1;border-radius:6px;font:inherit}.search button{padding:11px 18px;background:var(--blue);color:#fff;border:0;border-radius:6px;font-weight:700}.items{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.item,.empty{background:#fff;border:1px solid #e3e8ef;border-radius:12px;padding:24px}.item h2{font-size:21px;margin:10px 0;color:var(--navy)}.item h2 a{color:inherit;text-decoration:none}.item h2 a:hover{text-decoration:underline}.item p,.empty p{color:var(--muted);margin:6px 0 12px}.type,.category{display:inline-block;padding:4px 9px;border-radius:20px;font-size:10px;margin:0 5px 4px 0}.type{background:#edf4ff;color:#174f98}.category{background:#eef2f6;color:#485768}.detail{color:var(--blue);font-weight:700;font-size:13px;text-decoration:none}.pagination{display:flex;justify-content:space-between;gap:12px;margin-top:20px;font-size:13px}.pagination a{color:var(--blue);font-weight:700;text-decoration:none}footer{background:var(--navy);color:#d4dce6;padding:24px;text-align:center;font-size:12px}.description{white-space:pre-wrap;background:#fff;border:1px solid #e3e8ef;border-radius:12px;padding:24px}.summary{font-size:18px;color:var(--muted)}@media(max-width:650px){main{width:calc(100% - 28px);margin:30px auto 42px}.nav{width:calc(100% - 30px);min-height:64px}.search{grid-template-columns:1fr}.items{grid-template-columns:1fr}.item{padding:20px 17px}.description{padding:18px}}
</style></head><body><div class="top">UNIVERSITAS BANDUNG · PORTAL KEMAHASISWAAN</div><header><nav class="nav"><a class="brand" href="/">SIMKAMA UNBAN</a><a class="back" href="/">← Beranda</a></nav></header><main><div class="eyebrow">DIREKTORI KEMAHASISWAAN</div><h1>Organisasi &amp; UKM</h1><p class="intro">Kenali organisasi mahasiswa dan unit kegiatan mahasiswa yang profilnya telah diverifikasi dan disetujui untuk publikasi.</p><form class="search" method="get" action="/organisasi"><input name="search" type="search" maxlength="100" aria-label="Cari organisasi atau UKM" placeholder="Cari nama, bidang, atau kategori..." value="'.$this->escape($search).'"><select name="type" aria-label="Filter jenis organisasi"><option value="ALL"'.$selected('ALL').'>Semua</option><option value="ORMAWA"'.$selected('ORMAWA').'>Organisasi Mahasiswa</option><option value="UKM"'.$selected('UKM').'>Unit Kegiatan Mahasiswa</option></select><button type="submit">Cari</button></form><section class="items" aria-label="Daftar organisasi">'.$cards.'</section>'.$pagination.'</main><footer>Portal Informasi &amp; Layanan Kemahasiswaan · Universitas Bandung</footer></body></html>';
            return new HttpResponse(200,$this->headers(),$html);
        }catch(InvalidArgumentException $e){return $this->error(400,'Permintaan tidak valid','Parameter pencarian atau jenis organisasi tidak valid.');}
        catch(Throwable $e){return $this->error(503,'Layanan sementara tidak tersedia','Silakan coba kembali beberapa saat lagi.');}
    }

    private function detailHtml(array $item):string
    {
        foreach(['entity_type','name'] as $key)if(!isset($item[$key]))throw new \RuntimeException('Incomplete public detail.');
        $type=(string)$item['entity_type'];$label=$type==='UKM'?'UNIT KEGIATAN MAHASISWA':'ORGANISASI MAHASISWA';
        $category=trim((string)($item['category']??''));$summary=trim((string)($item['summary']??''));$description=trim((string)($item['description']??''));
        $content=$description!==''?'<section class="description">'.$this->escape($description).'</section>':'<div class="empty">Deskripsi publik belum tersedia.</div>';
        return '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="index,follow"><title>'.$this->escape((string)$item['name']).' | SIMKAMA UNBAN</title><style>body{margin:0;background:#f5f7fa;color:#172b40;font-family:Arial,sans-serif;line-height:1.7}.top,footer{background:#10243d;color:#fff;padding:14px max(calc((100% - 900px)/2),22px);font-size:12px}main{width:min(820px,calc(100% - 36px));margin:42px auto}.brand{font-weight:800;color:#10243d;text-decoration:none}.type{color:#1769d2;font-size:11px;font-weight:800;letter-spacing:1px}h1{font-size:clamp(28px,5vw,42px);line-height:1.2;margin:10px 0;color:#10243d}.summary{font-size:18px;color:#687583}.description,.empty{white-space:pre-wrap;background:#fff;border:1px solid #e3e8ef;border-radius:12px;padding:24px;color:#34495e}@media(max-width:600px){main{margin:28px auto}.description,.empty{padding:18px}}</style></head><body><div class="top">UNIVERSITAS BANDUNG · PORTAL KEMAHASISWAAN</div><main><a class="brand" href="/organisasi">← Direktori Organisasi &amp; UKM</a><p class="type">'.$label.'</p><h1>'.$this->escape((string)$item['name']).'</h1>'.($category!==''?'<p>'.$this->escape($category).'</p>':'').($summary!==''?'<p class="summary">'.$this->escape($summary).'</p>':'').$content.'</main><footer>Portal Informasi &amp; Layanan Kemahasiswaan · Universitas Bandung</footer></body></html>';
    }

    private function error(int $status,string $title,string $message):HttpResponse
    {
        $html='<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>'.$this->escape($title).' | SIMKAMA</title></head><body><main><h1>'.$this->escape($title).'</h1><p>'.$this->escape($message).'</p><a href="/">Kembali ke portal</a></main></body></html>';
        return new HttpResponse($status,$this->headers(),$html);
    }
    private function headers():array
    {
        return ['Content-Type'=>'text/html; charset=utf-8','Cache-Control'=>'no-store','X-Content-Type-Options'=>'nosniff','X-Frame-Options'=>'DENY','Referrer-Policy'=>'no-referrer',"Content-Security-Policy"=>"default-src 'none'; style-src 'unsafe-inline'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'"];
    }
    private function escape(string $value):string
    {
        return htmlspecialchars($value,ENT_QUOTES|ENT_SUBSTITUTE|ENT_HTML5,'UTF-8');
    }
}
