<?php
declare(strict_types=1);

namespace Simkama\Cms007;

use DateTimeImmutable;
use DateTimeZone;
use Simkama\Cms\CmsPageNotFound;
use Simkama\Cms\CmsPageValidation;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use Throwable;

final class CmsEventPublicController
{
    public function __construct(private readonly CmsEventService $service) {}

    public function handle(HttpRequest $request):HttpResponse
    {
        if($request->method!=='GET')return $this->errorPage(404,'Agenda tidak ditemukan','Informasi kegiatan yang Anda cari tidak tersedia.');
        if($request->path==='/agenda')return $this->listing($request);
        if(preg_match('#^/agenda/([a-z0-9]+(?:-[a-z0-9]+)*)$#D',$request->path,$m))return $this->detail($m[1]);
        return $this->errorPage(404,'Agenda tidak ditemukan','Informasi kegiatan yang Anda cari tidak tersedia.');
    }

    private function listing(HttpRequest $request):HttpResponse
    {
        try{
            $data=$this->service->publicList($request->query);
            $period=(string)$data['period'];$title=$period==='past'?'Arsip Kegiatan':'Agenda Kegiatan';
            $items='';
            foreach($data['items'] as $item){
                $items.='<article class="event-card"><div class="event-meta"><span class="pill">'.$this->escape($this->stateLabel((string)$item['event_state'])).'</span><span>'.$this->escape((string)($item['category']??'Kegiatan')).'</span></div>';
                $items.='<h2><a href="/agenda/'.$this->escape((string)$item['slug']).'">'.$this->escape((string)$item['title']).'</a></h2>';
                if(($item['summary']??'')!=='')$items.='<p class="summary">'.$this->escape((string)$item['summary']).'</p>';
                $items.='<dl><div><dt>Waktu</dt><dd>'.$this->escape($this->date((string)$item['event_start_at'])).' – '.$this->escape($this->date((string)$item['event_end_at'])).' WIB</dd></div><div><dt>Tempat</dt><dd>'.$this->escape((string)$item['venue']).'</dd></div><div><dt>Penyelenggara</dt><dd>'.$this->escape((string)$item['organizer']).'</dd></div></dl>';
                $items.='<a class="detail-link" href="/agenda/'.$this->escape((string)$item['slug']).'">Lihat detail →</a></article>';
            }
            if($items==='')$items='<div class="empty">Belum ada informasi kegiatan pada daftar ini.</div>';
            $search=(string)($request->query['search']??'');$category=(string)($request->query['category']??'');
            $switch=$period==='past'?'upcoming':'past';$switchLabel=$period==='past'?'Lihat agenda mendatang':'Lihat arsip kegiatan';
            $pagination='';
            if((int)$data['page_count']>1){
                $page=(int)$data['page'];$pages=(int)$data['page_count'];
                $pagination='<nav class="pagination" aria-label="Halaman agenda">';
                if($page>1)$pagination.='<a href="/agenda?'.http_build_query(['period'=>$period,'page'=>$page-1,'search'=>$search,'category'=>$category]).'">← Sebelumnya</a>';
                $pagination.='<span>Halaman '.$page.' dari '.$pages.'</span>';
                if($page<$pages)$pagination.='<a href="/agenda?'.http_build_query(['period'=>$period,'page'=>$page+1,'search'=>$search,'category'=>$category]).'">Berikutnya →</a>';
                $pagination.='</nav>';
            }
            $form='<form class="filters" method="get"><input type="hidden" name="period" value="'.$this->escape($period).'"><label for="agenda-search">Cari kegiatan</label><input id="agenda-search" name="search" maxlength="100" value="'.$this->escape($search).'"><label for="agenda-category">Kategori</label><input id="agenda-category" name="category" maxlength="80" value="'.$this->escape($category).'"><button type="submit">Terapkan</button></form>';
            $content='<div class="section-top"><p class="eyebrow">SIMKAMA UNBAN · KEGIATAN</p><h1>'.$this->escape($title).'</h1><p>Informasi waktu, tempat, dan penyelenggara kegiatan.</p><a class="switch" href="/agenda?period='.$switch.'">'.$switchLabel.'</a></div>'.$form.'<section class="events">'.$items.'</section>'.$pagination;
            return new HttpResponse(200,$this->headers(),$this->shell($title,$content,$title,'Agenda kegiatan dan informasi kemahasiswaan Universitas Bandung.','/agenda'));
        }catch(CmsPageValidation $e){return $this->errorPage(400,'Permintaan tidak valid','Parameter pencarian atau filter agenda tidak valid.');}
        catch(Throwable $e){return $this->errorPage(503,'Layanan sementara tidak tersedia','Silakan coba kembali beberapa saat lagi.');}
    }

    private function detail(string $slug):HttpResponse
    {
        try{
            $event=$this->service->publicBySlug($slug);
            $content='<article class="detail"><p class="eyebrow">AGENDA KEGIATAN · '.$this->escape((string)($event['category']??'Kegiatan')).'</p><h1>'.$this->escape((string)$event['title']).'</h1>';
            if(($event['summary']??'')!=='')$content.='<p class="summary">'.$this->escape((string)$event['summary']).'</p>';
            $content.='<div class="event-meta"><span class="pill">'.$this->escape($this->stateLabel((string)$event['event_state'])).'</span><span>Dipublikasikan '.$this->escape($this->date((string)$event['published_at'])).'</span></div>';
            $content.='<dl class="details"><div><dt>Mulai</dt><dd>'.$this->escape($this->date((string)$event['event_start_at'])).' WIB</dd></div><div><dt>Selesai</dt><dd>'.$this->escape($this->date((string)$event['event_end_at'])).' WIB</dd></div><div><dt>Tempat / Lokasi</dt><dd>'.$this->escape((string)$event['venue']).'</dd></div><div><dt>Penyelenggara</dt><dd>'.$this->escape((string)$event['organizer']).'</dd></div>';
            if(($event['contact_display']??null)!==null)$content.='<div><dt>Kontak publik</dt><dd>'.$this->escape((string)$event['contact_display']).'</dd></div>';
            $content.='</dl><div class="body">'.$this->escape((string)$event['body']).'</div>';
            if(($event['registration_url']??null)!==null)$content.='<p class="registration"><a href="'.$this->escape((string)$event['registration_url']).'" target="_blank" rel="noopener noreferrer">Informasi / pendaftaran eksternal →</a></p>';
            $content.='<p><a class="back" href="/agenda">← Kembali ke agenda</a></p></article>';
            return new HttpResponse(200,$this->headers(),$this->shell((string)$event['title'],$content,(string)($event['seo_title']?:$event['title']),(string)($event['seo_description']?:($event['summary']?:$event['title'])),'/agenda/'.rawurlencode($slug)));
        }catch(CmsPageNotFound $e){return $this->errorPage(404,'Agenda tidak ditemukan','Informasi kegiatan yang Anda cari tidak tersedia.');}
        catch(Throwable $e){return $this->errorPage(503,'Layanan sementara tidak tersedia','Silakan coba kembali beberapa saat lagi.');}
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

    private function shell(string $title,string $content,?string $seoTitle=null,?string $seoDescription=null,?string $canonicalPath=null):string
    {
        return '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="index,follow"><meta name="description" content="'.$this->escape($seoDescription??($title.' | Agenda SIMKAMA UNBAN')).'"><title>'.$this->escape($seoTitle??$title).' | SIMKAMA UNBAN</title>'.(($canonicalPath!==null&&$this->validCanonicalOrigin((string)(getenv('PUBLIC_CANONICAL_ORIGIN')?:'')))?'<link rel="canonical" href="'.$this->escape((string)getenv('PUBLIC_CANONICAL_ORIGIN').$canonicalPath).'">':'').'<style>
:root{--navy:#10243d;--gold:#b89357;--ink:#172b40;--muted:#687583;--paper:#f5f4f0}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font-family:Arial,Helvetica,sans-serif;line-height:1.7}.top{background:var(--navy);color:#d5b77f;padding:10px max(calc((100% - 1080px)/2),22px);font-size:10px;letter-spacing:1.5px}header{background:#fff;border-bottom:1px solid #e6e7e6}.nav{width:min(1080px,calc(100% - 44px));margin:auto;min-height:78px;display:flex;align-items:center;justify-content:space-between;gap:20px}.brand{display:flex;align-items:center;gap:12px;color:var(--navy);text-decoration:none}.seal{border:1px solid var(--gold);color:var(--gold);padding:10px 13px;font-weight:bold}.brand strong,.brand small{display:block}.brand strong{letter-spacing:2px}.brand small{font-size:8px;letter-spacing:1.4px;color:#77838f}.back{color:var(--navy);text-decoration:none;border:1px solid #ddd;padding:10px 14px;font-size:12px;font-weight:bold}main{width:min(920px,calc(100% - 44px));margin:42px auto 64px}.section-top h1,.detail h1{font-size:clamp(30px,5vw,46px);line-height:1.2;letter-spacing:-1px;color:var(--navy);margin:5px 0 8px}.section-top p,.summary{color:var(--muted)}.eyebrow{font-size:10px;letter-spacing:2px;color:#987542;font-weight:bold;text-transform:uppercase}.switch,.detail-link,.registration a{display:inline-block;color:#876331;font-weight:bold;text-decoration:none;margin:8px 0}.filters{display:grid;grid-template-columns:1fr 1fr auto;gap:10px;align-items:end;background:#fff;border:1px solid #e7e5df;padding:18px;margin:22px 0}.filters label{font-size:11px;color:var(--muted);grid-column:auto}.filters input{display:block;width:100%;padding:10px;border:1px solid #ccd5df;border-radius:6px;margin-top:4px}.filters button{padding:11px 16px;background:var(--navy);color:#fff;border:0;border-radius:6px;font-weight:bold}.events{display:grid;gap:14px}.event-card,.detail,.empty{background:#fff;border:1px solid #e7e5df;padding:clamp(20px,4vw,34px)}.event-card h2{font-size:clamp(20px,3vw,28px);line-height:1.3;margin:8px 0}.event-card h2 a{color:var(--navy);text-decoration:none}.event-card dl,.details{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px 20px;margin:18px 0}.event-card dl div,.details div{min-width:0}.event-card dt,.details dt{font-size:10px;color:var(--muted);text-transform:uppercase;letter-spacing:1px}.event-card dd,.details dd{margin:2px 0;overflow-wrap:anywhere}.event-meta{display:flex;gap:12px;align-items:center;flex-wrap:wrap;color:var(--muted);font-size:11px}.pill{background:#f4efe6;color:#795a2e;border-radius:20px;padding:4px 10px;font-weight:bold}.detail{padding:clamp(22px,4vw,42px)}.detail h1{margin:12px 0 16px}.body{white-space:pre-wrap;overflow-wrap:anywhere;border-top:1px solid #ecebe7;padding-top:22px;margin-top:22px;font-size:16px;line-height:1.9}.registration{margin-top:26px}.pagination{display:flex;justify-content:space-between;margin-top:20px;font-size:12px}.pagination a{color:#876331;text-decoration:none}.empty{color:var(--muted)}footer{background:var(--navy);color:#b9c4ce;padding:26px 22px;text-align:center;font-size:11px}@media(max-width:640px){main{width:calc(100% - 28px);margin:26px auto 40px}.nav{width:calc(100% - 32px);min-height:68px}.filters{grid-template-columns:1fr}.event-card dl,.details{grid-template-columns:1fr}.detail{padding:22px 18px}}
</style></head><body><div class="top">UNIVERSITAS BANDUNG <span style="float:right">PORTAL INFORMASI &amp; LAYANAN KEMAHASISWAAN</span></div><header><nav class="nav"><a class="brand" href="/"><span class="seal">UB</span><span><strong>SIMKAMA</strong><small>UNIVERSITAS BANDUNG</small></span></a><a class="back" href="/">← Kembali ke Portal</a></nav></header><main>'.$content.'</main><footer>Portal Informasi &amp; Layanan Kemahasiswaan · Universitas Bandung</footer></body></html>';
    }

    private function errorPage(int $status,string $title,string $message):HttpResponse
    {
        $html='<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>'.$this->escape($title).' | SIMKAMA</title><style>body{margin:0;padding:12vh 22px;font-family:Arial,sans-serif;background:#f5f4f0;color:#172b40}.card{max-width:620px;margin:auto;background:#fff;padding:36px;border:1px solid #e6e7e6}a{color:#987542}</style></head><body><main class="card"><h1>'.$this->escape($title).'</h1><p>'.$this->escape($message).'</p><a href="/agenda">Kembali ke agenda</a></main></body></html>';
        return new HttpResponse($status,$this->headers(),$html);
    }

    private function headers():array
    {
        return ['Content-Type'=>'text/html; charset=utf-8','Cache-Control'=>'no-store','X-Content-Type-Options'=>'nosniff','X-Frame-Options'=>'DENY','Referrer-Policy'=>'no-referrer','Content-Security-Policy'=>"default-src 'none'; style-src 'unsafe-inline'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'"];
    }

    private function stateLabel(string $state):string
    {
        return match($state){'ONGOING'=>'Sedang berlangsung','PAST'=>'Selesai',default=>'Akan datang'};
    }

    private function date(string $value):string
    {
        try{return (new DateTimeImmutable($value,new DateTimeZone('Asia/Jakarta')))->format('d-m-Y H:i');}catch(Throwable $e){return 'Informasi publik';}
    }

    private function escape(string $value):string
    {
        return htmlspecialchars($value,ENT_QUOTES|ENT_SUBSTITUTE|ENT_HTML5,'UTF-8');
    }
}
