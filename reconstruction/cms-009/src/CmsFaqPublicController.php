<?php
declare(strict_types=1);

namespace Simkama\Cms009;

use Closure;
use Simkama\Cms\CmsPageValidation;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use Throwable;

final class CmsFaqPublicController
{
    private readonly Closure $lookup;

    public function __construct(callable $lookup)
    {
        $this->lookup=Closure::fromCallable($lookup);
    }

    public function handle(HttpRequest $request):HttpResponse
    {
        if($request->method!=='GET')return $this->error($request,404,'Konten tidak ditemukan','Konten yang Anda cari tidak tersedia.');
        if($request->path==='/api/v1/public/faq')return $this->api($request);
        if($request->path==='/faq')return $this->listing($request);
        return $this->error($request,404,'Konten tidak ditemukan','Konten yang Anda cari tidak tersedia.');
    }

    private function api(HttpRequest $request):HttpResponse
    {
        try{
            $data=($this->lookup)($request->query);
            if(!is_array($data)||!isset($data['items'],$data['page'],$data['page_size'],$data['total'],$data['page_count'])||!is_array($data['items']))throw new RuntimeException('Invalid FAQ read model.');
            return HttpResponse::json(200,[
                'items'=>array_map(static fn(array $item):array=>[
                    'slug'=>(string)$item['slug'],
                    'title'=>(string)$item['title'],
                    'summary'=>$item['summary']===null?null:(string)$item['summary'],
                    'category'=>$item['category']===null?null:(string)$item['category'],
                    'published_at'=>(string)$item['published_at']
                ],$data['items']),
                'page'=>(int)$data['page'],
                'page_size'=>(int)$data['page_size'],
                'total'=>(int)$data['total'],
                'page_count'=>(int)$data['page_count']
            ]);
        }catch(CmsPageValidation $e){return HttpResponse::json(400,['error'=>'invalid_request']);}
        catch(Throwable $e){return HttpResponse::json(503,['error'=>'service_unavailable']);}
    }

    private function listing(HttpRequest $request):HttpResponse
    {
        try{
            $data=($this->lookup)($request->query);
            if(!is_array($data)||!isset($data['items'],$data['page'],$data['page_count'])||!is_array($data['items']))throw new RuntimeException('Invalid FAQ read model.');
            $items='';
            foreach($data['items'] as $item){
                if(!is_array($item)||!isset($item['slug'],$item['title'],$item['published_at']))throw new RuntimeException('Incomplete FAQ item.');
                $slug=(string)$item['slug'];
                $category=trim((string)($item['category']??''));
                $items.='<article class="faq-item">';
                if($category!=='')$items.='<span class="category">'.$this->escape($category).'</span>';
                $items.='<h2><a href="/pages/'.$this->escape($slug).'">'.$this->escape((string)$item['title']).'</a></h2>';
                if(($item['summary']??'')!=='')$items.='<p>'.$this->escape((string)$item['summary']).'</p>';
                $items.='<a class="detail" href="/pages/'.$this->escape($slug).'">Baca jawaban →</a></article>';
            }
            if($items==='')$items='<div class="empty">Belum ada pertanyaan yang dipublikasikan.</div>';
            $page=(int)$data['page'];$pageCount=(int)$data['page_count'];
            $search=(string)($request->query['search']??'');$category=(string)($request->query['category']??'');
            $pagination='';
            if($pageCount>1){
                $pagination='<nav class="pagination" aria-label="Halaman FAQ">';
                if($page>1)$pagination.='<a href="/faq?'.http_build_query(['page'=>$page-1,'search'=>$search,'category'=>$category]).'">← Sebelumnya</a>';
                $pagination.='<span>Halaman '.$page.' dari '.$pageCount.'</span>';
                if($page<$pageCount)$pagination.='<a href="/faq?'.http_build_query(['page'=>$page+1,'search'=>$search,'category'=>$category]).'">Berikutnya →</a>';
                $pagination.='</nav>';
            }
            $form='<form method="get" class="filters"><label for="faq-search">Cari pertanyaan</label><input id="faq-search" name="search" maxlength="100" value="'.$this->escape($search).'"><label for="faq-category">Kategori</label><input id="faq-category" name="category" maxlength="80" value="'.$this->escape($category).'"><button type="submit">Cari FAQ</button></form>';
            $html=$this->shell($form.'<section class="items" aria-label="Daftar pertanyaan">'.$items.'</section>'.$pagination);
            return new HttpResponse(200,$this->headers(),$html);
        }catch(CmsPageValidation $e){return $this->error($request,400,'Permintaan tidak valid','Parameter pencarian atau filter FAQ tidak valid.');}
        catch(Throwable $e){return $this->error($request,503,'Layanan sementara tidak tersedia','Silakan coba kembali beberapa saat lagi.');}
    }

    private function validCanonicalOrigin(string $origin):bool
    {
        if($origin===''||strlen($origin)>255||!preg_match('#^https://[A-Za-z0-9.-]+(?::[0-9]{1,5})?$#D',$origin))return false;
        $parts=parse_url($origin);
        if(!is_array($parts)||!isset($parts['scheme'],$parts['host'])||strtolower($parts['scheme'])!=='https'||isset($parts['user'],$parts['pass'],$parts['path'],$parts['query'],$parts['fragment']))return false;
        $host=strtolower((string)$parts['host']);
        if(strlen($host)>253||!preg_match('/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?)(?:\\.(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?))*$/D',$host))return false;
        return !isset($parts['port'])||((int)$parts['port']>=1&&(int)$parts['port']<=65535);
    }

    private function shell(string $content):string
    {
        return '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="index,follow"><meta name="description" content="Pertanyaan yang sering diajukan tentang layanan kemahasiswaan Universitas Bandung."><title>FAQ | SIMKAMA UNBAN</title>'.($this->validCanonicalOrigin((string)(getenv('PUBLIC_CANONICAL_ORIGIN')?:''))?'<link rel="canonical" href="'.htmlspecialchars((string)getenv('PUBLIC_CANONICAL_ORIGIN').'/faq',ENT_QUOTES,'UTF-8').'">':'').'<style>
:root{--navy:#10243d;--gold:#b89357;--ink:#172b40;--muted:#687583;--paper:#f5f4f0}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font-family:Arial,Helvetica,sans-serif;line-height:1.7}.top{background:var(--navy);color:#d5b77f;padding:10px max(calc((100% - 1080px)/2),22px);font-size:10px;letter-spacing:1.5px}header{background:#fff;border-bottom:1px solid #e6e7e6}.nav{width:min(1080px,calc(100% - 44px));margin:auto;min-height:78px;display:flex;align-items:center;justify-content:space-between;gap:20px}.brand{display:flex;align-items:center;gap:12px;color:var(--navy);text-decoration:none}.seal{border:1px solid var(--gold);color:var(--gold);padding:10px 13px;font-weight:bold}.brand strong,.brand small{display:block}.brand strong{letter-spacing:2px}.brand small{font-size:8px;letter-spacing:1.4px;color:#77838f}.back{color:var(--navy);text-decoration:none;border:1px solid #ddd;padding:10px 14px;font-size:12px;font-weight:bold}main{width:min(900px,calc(100% - 44px));margin:44px auto 70px}.eyebrow{font-size:10px;letter-spacing:2px;color:#987542;font-weight:bold;text-transform:uppercase}h1{font-size:clamp(30px,5vw,46px);line-height:1.2;color:var(--navy);margin:6px 0 8px}.intro{color:var(--muted);margin:0 0 24px}.filters{display:grid;grid-template-columns:1fr 1fr auto;gap:10px;align-items:end;background:#fff;border:1px solid #e7e5df;padding:18px;margin:22px 0}.filters label{font-size:11px;color:var(--muted)}.filters input{display:block;width:100%;padding:10px;border:1px solid #ccd5df;border-radius:6px;margin-top:4px}.filters button{padding:11px 16px;background:var(--navy);color:#fff;border:0;border-radius:6px;font-weight:bold}.items{display:grid;gap:14px}.faq-item,.empty{background:#fff;border:1px solid #e7e5df;padding:clamp(20px,4vw,34px)}.faq-item h2{font-size:clamp(20px,3vw,27px);line-height:1.35;margin:8px 0}.faq-item h2 a{color:var(--navy);text-decoration:none}.faq-item h2 a:hover{text-decoration:underline}.faq-item p{color:var(--muted);margin:8px 0}.category{display:inline-block;background:#f4efe6;color:#795a2e;padding:4px 9px;font-size:10px;letter-spacing:1px;text-transform:uppercase}.detail{display:inline-block;margin-top:6px;color:#876331;font-size:12px;font-weight:bold;text-decoration:none}.pagination{display:flex;justify-content:space-between;gap:12px;margin-top:20px;font-size:12px}.pagination a{color:#876331;text-decoration:none}.empty{color:var(--muted)}footer{background:var(--navy);color:#b9c4ce;padding:26px 22px;text-align:center;font-size:11px}@media(max-width:640px){main{width:calc(100% - 28px);margin:26px auto 40px}.nav{width:calc(100% - 32px);min-height:68px}.filters{grid-template-columns:1fr}.faq-item{padding:22px 18px}}
</style></head><body><div class="top">UNIVERSITAS BANDUNG <span style="float:right">PORTAL INFORMASI &amp; LAYANAN KEMAHASISWAAN</span></div><header><nav class="nav"><a class="brand" href="/"><span class="seal">UB</span><span><strong>SIMKAMA</strong><small>UNIVERSITAS BANDUNG</small></span></a><a class="back" href="/">← Kembali ke Portal</a></nav></header><main><div class="eyebrow">PUSAT BANTUAN · SIMKAMA UNBAN</div><h1>Pertanyaan yang Sering Diajukan</h1><p class="intro">Temukan jawaban atas pertanyaan seputar informasi dan layanan kemahasiswaan.</p>'.$content.'</main><footer>Portal Informasi &amp; Layanan Kemahasiswaan · Universitas Bandung</footer></body></html>';
    }

    private function error(HttpRequest $request,int $status,string $title,string $message):HttpResponse
    {
        if($request->path==='/api/v1/public/faq')return HttpResponse::json($status,['error'=>$status===400?'invalid_request':($status===503?'service_unavailable':'not_found')]);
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
