<?php
declare(strict_types=1);

namespace Simkama\Cms006;

use DateTimeImmutable;
use Simkama\Cms\CmsPageNotFound;
use Simkama\Cms\CmsPageValidation;
use Simkama\Cms\CmsPageService;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use Throwable;

final class CmsEditorialPublicController
{
    public function __construct(private readonly CmsPageService $service, private readonly mixed $seoLookup = null) {}

    public function handle(HttpRequest $request):HttpResponse
    {
        if($request->method!=='GET')return $this->errorPage(404,'Konten tidak ditemukan','Konten yang Anda cari tidak tersedia.');
        if($request->path==='/news')return $this->listing($request,'NEWS');
        if($request->path==='/announcements')return $this->listing($request,'ANNOUNCEMENT');
        if(preg_match('#^/news/([a-z0-9]+(?:-[a-z0-9]+)*)$#D',$request->path,$m))return $this->detail('NEWS',$m[1]);
        if(preg_match('#^/announcements/([a-z0-9]+(?:-[a-z0-9]+)*)$#D',$request->path,$m))return $this->detail('ANNOUNCEMENT',$m[1]);
        return $this->errorPage(404,'Konten tidak ditemukan','Konten yang Anda cari tidak tersedia.');
    }

    private function listing(HttpRequest $request,string $type):HttpResponse
    {
        try{
            $data=$this->service->publicListByType($type,$request->query);
            $base=$type==='NEWS'?'/news':'/announcements';
            $title=$type==='NEWS'?'Berita':'Pengumuman';
            $items='';
            foreach($data['items'] as $item){
                $slug=(string)$item['slug'];
                $items.='<article class="item"><div class="category">'.$this->escape((string)($item['category']??$title)).'</div><h2><a href="'.$base.'/'.$this->escape($slug).'">'.$this->escape((string)$item['title']).'</a></h2>';
                if(($item['summary']??'')!=='')$items.='<p>'.$this->escape((string)$item['summary']).'</p>';
                $items.='<time>'.$this->escape($this->date((string)$item['published_at'])).'</time></article>';
            }
            if($items==='')$items='<div class="empty">Belum ada '.$this->escape(strtolower($title)).' yang dipublikasikan.</div>';
            $page=(int)$data['page'];$pageCount=(int)$data['page_count'];$search=(string)($request->query['search']??'');$category=(string)($request->query['category']??'');
            $pagination='';
            if($pageCount>1){
                $prev=max(1,$page-1);$next=min($pageCount,$page+1);
                $pagination='<nav class="pagination">';
                if($page>1)$pagination.='<a href="'.$base.'?'.http_build_query(['page'=>$prev,'search'=>$search,'category'=>$category]).'">← Sebelumnya</a>';
                $pagination.='<span>Halaman '.$page.' dari '.$pageCount.'</span>';
                if($page<$pageCount)$pagination.='<a href="'.$base.'?'.http_build_query(['page'=>$next,'search'=>$search,'category'=>$category]).'">Berikutnya →</a>';
                $pagination.='</nav>';
            }
            return new HttpResponse(200,$this->headers(),$this->shell($title,$title,'<form method="get" class="filters"><label>Cari<input name="search" maxlength="100" value="'.$this->escape($search).'"></label><label>Kategori<input name="category" maxlength="80" value="'.$this->escape($category).'"></label><button type="submit">Terapkan</button></form><section class="items">'.$items.'</section>'.$pagination,[], $base));
        }catch(CmsPageNotFound $e){return $this->errorPage(404,'Konten tidak ditemukan','Konten yang Anda cari tidak tersedia.');}
        catch(CmsPageValidation $e){return $this->errorPage(400,'Permintaan tidak valid','Parameter pencarian atau filter tidak valid.');}
        catch(Throwable $e){return $this->errorPage(503,'Layanan sementara tidak tersedia','Silakan coba kembali beberapa saat lagi.');}
    }

    private function detail(string $type,string $slug):HttpResponse
    {
        try{
            $page=$this->service->publicByTypeAndSlug($type,$slug);
            $title=(string)$page['title'];$summary=(string)($page['summary']??'');
            $body=nl2br($this->escape((string)$page['body']),false);
            $label=$type==='NEWS'?'Berita':'Pengumuman';
            $content='<article class="detail"><div class="category">'.$this->escape((string)($page['category']??$label)).'</div><h1>'.$this->escape($title).'</h1>';
            if($summary!=='')$content.='<p class="summary">'.$this->escape($summary).'</p>';
            $content.='<div class="meta">SIMKAMA UNBAN · Dipublikasikan '.$this->escape($this->date((string)($page['published_at']??''))).'</div><div class="body">'.$body.'</div></article>';
            $seo = is_callable($this->seoLookup) ? ($this->seoLookup)((int)$page['id']) : [];
            if (!is_array($seo)) $seo = [];
            $defaultPath = $type === 'NEWS' ? '/news/' . $slug : '/announcements/' . $slug;
            return new HttpResponse(200,$this->headers(),$this->shell($label,$title,$content,$seo,$defaultPath));
        }catch(CmsPageNotFound $e){return $this->errorPage(404,'Konten tidak ditemukan','Konten yang Anda cari tidak tersedia.');}
        catch(CmsPageValidation $e){return $this->errorPage(400,'Permintaan tidak valid','Parameter pencarian atau filter tidak valid.');}
        catch(Throwable $e){return $this->errorPage(503,'Layanan sementara tidak tersedia','Silakan coba kembali beberapa saat lagi.');}
    }

    private function shell(string $section,string $title,string $content,array $seo=[],string $path='/'):string
    {
        $seoTitle=trim((string)($seo['seo_title']??''));
        $seoDescription=trim((string)($seo['seo_description']??''));
        $metaTitle=$seoTitle!==''?$seoTitle:$title.' | SIMKAMA UNBAN';
        $metaDescription=$seoDescription!==''?$seoDescription:$title;
        $robots=((int)($seo['robots_index']??1)===1?'index':'noindex').','.((int)($seo['robots_follow']??1)===1?'follow':'nofollow');
        $canonicalPath=trim((string)($seo['canonical_path']??''));
        if($canonicalPath===''||!str_starts_with($canonicalPath,'/')||str_starts_with($canonicalPath,'//')||str_contains($canonicalPath,'?')||str_contains($canonicalPath,'#'))$canonicalPath=$path;
        $originInput=trim((string)(getenv('PUBLIC_CANONICAL_ORIGIN')?:''));$parts=parse_url($originInput);
        $origin=is_array($parts)&&strtolower((string)($parts['scheme']??''))==='https'&&!empty($parts['host'])&&!isset($parts['user'],$parts['pass'],$parts['query'],$parts['fragment'])&&(!isset($parts['path'])||$parts['path']===''||$parts['path']==='/')?'https://'.strtolower((string)$parts['host']).(isset($parts['port'])&&(int)$parts['port']!==443?':'.(int)$parts['port']:''):'';
        $canonical=$origin!==''?$origin.$canonicalPath:'';
        return '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="'.$this->escape($robots).'"><meta name="description" content="'.$this->escape($metaDescription).'"><meta property="og:type" content="article"><meta property="og:site_name" content="SIMKAMA UNBAN"><meta property="og:title" content="'.$this->escape($metaTitle).'"><meta property="og:description" content="'.$this->escape($metaDescription).'"><meta name="twitter:card" content="summary"><meta name="twitter:title" content="'.$this->escape($metaTitle).'"><meta name="twitter:description" content="'.$this->escape($metaDescription).'">'.($canonical!==''?'<link rel="canonical" href="'.$this->escape($canonical).'">':'').'<title>'.$this->escape($metaTitle).'</title><style>
:root{--navy:#10243d;--gold:#b89357;--ink:#172b40;--muted:#687583;--paper:#f5f4f0}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font-family:Arial,Helvetica,sans-serif;line-height:1.7}.top{background:var(--navy);color:#d5b77f;padding:10px max(calc((100% - 1080px)/2),22px);font-size:10px;letter-spacing:1.5px}header{background:#fff;border-bottom:1px solid #e6e7e6}.nav{width:min(1080px,calc(100% - 44px));margin:auto;min-height:78px;display:flex;align-items:center;justify-content:space-between;gap:20px}.brand{display:flex;align-items:center;gap:12px;color:var(--navy);text-decoration:none}.seal{border:1px solid var(--gold);color:var(--gold);padding:10px 13px;font-weight:bold}.brand strong,.brand small{display:block}.brand strong{letter-spacing:2px}.brand small{font-size:8px;letter-spacing:1.4px;color:#77838f}.back{color:var(--navy);text-decoration:none;border:1px solid #ddd;padding:10px 14px;font-size:12px;font-weight:bold}main{width:min(900px,calc(100% - 44px));margin:48px auto 72px}.eyebrow{font-size:10px;letter-spacing:2px;color:#987542;font-weight:bold;text-transform:uppercase}.items{display:grid;gap:14px;margin-top:20px}.item,.detail,.empty{background:#fff;border:1px solid #e7e5df;padding:clamp(22px,4vw,38px)}.item h2{margin:10px 0;font-size:clamp(20px,3vw,28px);line-height:1.3}.item h2 a{color:var(--navy);text-decoration:none}.item h2 a:hover{text-decoration:underline}.item p,.summary{color:#657381}.category{display:inline-block;color:#987542;background:#f4efe6;padding:5px 10px;font-size:10px;letter-spacing:1px;text-transform:uppercase}.item time,.meta{font-size:11px;color:#77838d}.filters{display:flex;gap:12px;align-items:end;flex-wrap:wrap;background:#fff;padding:18px;border:1px solid #e7e5df}.filters label{display:grid;gap:5px;font-size:11px;color:#687583}.filters input{padding:10px;border:1px solid #ccd5df;border-radius:6px;min-width:180px}.filters button{border:0;background:var(--navy);color:#fff;padding:11px 16px;border-radius:6px;font-weight:bold}.pagination{display:flex;justify-content:space-between;gap:12px;margin-top:20px;font-size:12px}.pagination a{color:#987542;text-decoration:none}.detail h1{font-size:clamp(30px,5vw,48px);line-height:1.18;letter-spacing:-1.4px;color:var(--navy);margin:16px 0}.detail .summary{font-size:17px}.detail .meta{border-block:1px solid #ecebe7;padding:14px 0;margin:22px 0}.body{font-size:16px;line-height:1.95;overflow-wrap:anywhere}.empty{color:var(--muted)}footer{background:var(--navy);color:#b9c4ce;padding:26px 22px;text-align:center;font-size:11px}@media(max-width:600px){main{width:calc(100% - 28px);margin:28px auto 40px}.nav{width:calc(100% - 32px);min-height:68px}.filters{display:grid}.filters input{width:100%}.detail{padding:22px 18px}.body{font-size:15px}}
</style></head><body><div class="top">UNIVERSITAS BANDUNG <span style="float:right">PORTAL INFORMASI &amp; LAYANAN KEMAHASISWAAN</span></div><header><nav class="nav"><a class="brand" href="/"><span class="seal">UB</span><span><strong>SIMKAMA</strong><small>UNIVERSITAS BANDUNG</small></span></a><a class="back" href="/">← Kembali ke Portal</a></nav></header><main><div class="eyebrow">'.$this->escape($section).' · SIMKAMA UNBAN</div>'.$content.'</main><footer>Portal Informasi &amp; Layanan Kemahasiswaan · Universitas Bandung</footer></body></html>';
    }

    private function errorPage(int $status,string $title,string $message):HttpResponse
    {
        $html='<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>'.$this->escape($title).' | SIMKAMA</title><style>body{margin:0;padding:12vh 22px;font-family:Arial,sans-serif;background:#f5f4f0;color:#172b40}.card{max-width:620px;margin:auto;background:#fff;padding:36px;border:1px solid #e6e7e6}a{color:#987542}</style></head><body><main class="card"><h1>'.$this->escape($title).'</h1><p>'.$this->escape($message).'</p><a href="/">Kembali ke portal</a></main></body></html>';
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

    private function date(string $value):string
    {
        try{return (new DateTimeImmutable($value))->format('d-m-Y');}catch(Throwable $e){return 'Informasi publik';}
    }
}
