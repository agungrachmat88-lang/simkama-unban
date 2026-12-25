<?php
declare(strict_types=1);

namespace Simkama\F02;

use Closure;
use Simkama\Cms\CmsPageValidation;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use Throwable;

/** Public directories over the existing CMS PROFILE and SERVICE page types. */
final class CmsPublicDirectoryController
{
    private readonly Closure $lookup;

    public function __construct(callable $lookup)
    {
        $this->lookup=Closure::fromCallable($lookup);
    }

    public function handle(HttpRequest $request):HttpResponse
    {
        if($request->method!=='GET')return $this->error(404,'Halaman tidak ditemukan','Halaman yang Anda cari tidak tersedia.');
        $type=match($request->path){'/profil'=>'PROFILE','/layanan'=>'SERVICE',default=>null};
        if($type===null)return $this->error(404,'Halaman tidak ditemukan','Halaman yang Anda cari tidak tersedia.');
        try{
            $data=($this->lookup)($type,$request->query);
            if(!is_array($data)||!isset($data['items'],$data['page'],$data['page_count'])||!is_array($data['items']))throw new \RuntimeException('Invalid public directory read model.');
            $items='';
            foreach($data['items'] as $item){
                if(!is_array($item)||!isset($item['slug'],$item['title']))throw new \RuntimeException('Incomplete public directory item.');
                $slug=(string)$item['slug'];
                $items.='<article class="item">';
                if(trim((string)($item['category']??''))!=='')$items.='<span class="category">'.$this->escape((string)$item['category']).'</span>';
                $items.='<h2><a href="/pages/'.$this->escape($slug).'">'.$this->escape((string)$item['title']).'</a></h2>';
                if(trim((string)($item['summary']??''))!=='')$items.='<p>'.$this->escape((string)$item['summary']).'</p>';
                $items.='<a class="detail" href="/pages/'.$this->escape($slug).'">Selengkapnya →</a></article>';
            }
            if($items==='')$items='<div class="empty">Belum ada informasi yang dipublikasikan pada bagian ini.</div>';
            $page=(int)$data['page'];$pageCount=(int)$data['page_count'];
            $search=(string)($request->query['search']??'');
            $pagination='';
            if($pageCount>1){
                $pagination='<nav class="pagination" aria-label="Navigasi halaman">';
                if($page>1)$pagination.='<a href="'. $this->escape($request->path.'?'.http_build_query(['page'=>$page-1,'search'=>$search])) .'">← Sebelumnya</a>';
                $pagination.='<span>Halaman '.$page.' dari '.$pageCount.'</span>';
                if($page<$pageCount)$pagination.='<a href="'. $this->escape($request->path.'?'.http_build_query(['page'=>$page+1,'search'=>$search])) .'">Berikutnya →</a>';
                $pagination.='</nav>';
            }
            $label=$type==='PROFILE'?'PROFIL KEMAHASISWAAN':'LAYANAN MAHASISWA';
            $heading=$type==='PROFILE'?'Profil Kemahasiswaan':'Layanan Mahasiswa';
            $intro=$type==='PROFILE'?'Informasi profil dan pengenalan kemahasiswaan yang telah dipublikasikan.':'Informasi layanan, panduan, persyaratan, dan prosedur yang telah dipublikasikan.';
            $html='<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="index,follow"><title>'.$heading.' | SIMKAMA UNBAN</title><meta name="description" content="'.$this->escape($intro).'"><style>
:root{--navy:#10243d;--blue:#1769d2;--ink:#172b40;--muted:#687583;--paper:#f5f7fa}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font-family:Arial,Helvetica,sans-serif;line-height:1.65}.top{background:var(--navy);color:#fff;padding:10px max(calc((100% - 1080px)/2),22px);font-size:10px;letter-spacing:1px}header{background:#fff;border-bottom:1px solid #e6eaf0}.nav{width:min(1080px,calc(100% - 44px));margin:auto;min-height:72px;display:flex;align-items:center;justify-content:space-between;gap:18px}.brand{color:var(--navy);font-weight:800;text-decoration:none;letter-spacing:1.4px}.back{color:var(--navy);font-size:13px;font-weight:700;text-decoration:none}main{width:min(980px,calc(100% - 44px));margin:48px auto 70px}.eyebrow{color:var(--blue);font-size:11px;font-weight:800;letter-spacing:1.5px}h1{font-size:clamp(30px,5vw,46px);line-height:1.15;color:var(--navy);margin:8px 0}.intro{color:var(--muted);margin:0 0 26px}.search{display:flex;gap:10px;background:#fff;border:1px solid #e3e8ef;padding:14px;margin:22px 0}.search input{min-width:0;flex:1;padding:11px;border:1px solid #cbd5e1;border-radius:6px;font:inherit}.search button{padding:11px 18px;background:var(--blue);color:#fff;border:0;border-radius:6px;font-weight:700}.items{display:grid;gap:14px}.item,.empty{background:#fff;border:1px solid #e3e8ef;border-radius:12px;padding:24px}.item h2{font-size:22px;margin:8px 0;color:var(--navy)}.item h2 a{color:inherit;text-decoration:none}.item h2 a:hover{text-decoration:underline}.item p{color:var(--muted);margin:6px 0 12px}.category{display:inline-block;background:#edf4ff;color:#174f98;padding:4px 9px;border-radius:20px;font-size:11px}.detail{color:var(--blue);font-weight:700;font-size:13px;text-decoration:none}.empty{color:var(--muted)}.pagination{display:flex;justify-content:space-between;gap:12px;margin-top:20px;font-size:13px}.pagination a{color:var(--blue);font-weight:700;text-decoration:none}footer{background:var(--navy);color:#d4dce6;padding:24px;text-align:center;font-size:12px}@media(max-width:600px){main{width:calc(100% - 28px);margin:30px auto 42px}.nav{width:calc(100% - 30px);min-height:64px}.search{display:grid;grid-template-columns:1fr}.item{padding:20px 17px}.item h2{font-size:19px}}
</style></head><body><div class="top">UNIVERSITAS BANDUNG · PORTAL KEMAHASISWAAN</div><header><nav class="nav"><a class="brand" href="/">SIMKAMA UNBAN</a><a class="back" href="/">← Beranda</a></nav></header><main><div class="eyebrow">'.$label.'</div><h1>'.$heading.'</h1><p class="intro">'.$intro.'</p><form class="search" method="get"><input name="search" type="search" maxlength="100" aria-label="Cari informasi" placeholder="Cari informasi..." value="'.$this->escape($search).'"><button type="submit">Cari</button></form><section class="items" aria-label="'.$heading.'">'.$items.'</section>'.$pagination.'</main><footer>Portal Informasi &amp; Layanan Kemahasiswaan · Universitas Bandung</footer></body></html>';
            return new HttpResponse(200,$this->headers(),$html);
        }catch(CmsPageValidation $e){return $this->error(400,'Permintaan tidak valid','Parameter pencarian atau halaman tidak valid.');}
        catch(Throwable $e){return $this->error(503,'Layanan sementara tidak tersedia','Silakan coba kembali beberapa saat lagi.');}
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
