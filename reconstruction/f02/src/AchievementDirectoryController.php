<?php
declare(strict_types=1);
namespace Simkama\F02;
use Closure;
use InvalidArgumentException;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use Throwable;

/** Public achievement listing/detail; no student identity or evidence is rendered. */
final class AchievementDirectoryController
{
 private Closure $list; private Closure $detail;
 public function __construct(callable $list,callable $detail){$this->list=Closure::fromCallable($list);$this->detail=Closure::fromCallable($detail);}
 public function handle(HttpRequest $r):HttpResponse
 {
  if($r->method!=='GET')return $this->error(404,'Halaman tidak ditemukan','Halaman yang Anda cari tidak tersedia.');
  try{
   if($r->path==='/prestasi'){
    $d=($this->list)($r->query);if(!is_array($d)||!isset($d['items'],$d['page'],$d['page_count'])||!is_array($d['items']))throw new \RuntimeException('Invalid public result.');
    $cards='';
    foreach($d['items'] as $i){foreach(['public_slug','nama_prestasi','level_prestasi','penyelenggara','tanggal_prestasi'] as $k)if(!isset($i[$k]))throw new \RuntimeException('Incomplete public result.');
     $url='/prestasi/'.$this->e((string)$i['public_slug']);
     $cards.='<article class="item"><h2><a href="'.$url.'">'.$this->e((string)$i['nama_prestasi']).'</a></h2><p>'.$this->e((string)$i['level_prestasi']).' · '.$this->e((string)$i['penyelenggara']).'</p><time datetime="'.$this->e((string)$i['tanggal_prestasi']).'">'.$this->e((string)$i['tanggal_prestasi']).'</time></article>';
    }
    if($cards==='')$cards='<div class="empty">Belum ada prestasi yang diverifikasi dan disetujui untuk publikasi.</div>';
    $html=$this->shell('<div class="eyebrow">APRESIASI MAHASISWA</div><h1>Prestasi Mahasiswa</h1><p class="intro">Pencapaian mahasiswa yang telah diverifikasi dan disetujui untuk ditampilkan kepada publik.</p><form class="search" method="get"><input type="search" name="search" maxlength="100" aria-label="Cari prestasi" placeholder="Cari prestasi..." value="'.$this->e((string)($r->query['search']??'')).'"><button type="submit">Cari</button></form><section class="items">'.$cards.'</section>','Prestasi Mahasiswa');
    return new HttpResponse(200,$this->headers(),$html);
   }
   if(str_starts_with($r->path,'/prestasi/')){
    $slug=substr($r->path,10);if($slug===''||strlen($slug)>160||!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug))return $this->error(404,'Prestasi tidak tersedia','Informasi prestasi tidak tersedia untuk publik.');$i=($this->detail)($slug);if(!is_array($i))return $this->error(404,'Prestasi tidak tersedia','Informasi prestasi tidak tersedia untuk publik.');
    $html=$this->shell('<a href="/prestasi">← Daftar Prestasi</a><h1>'.$this->e((string)$i['nama_prestasi']).'</h1><p>'.$this->e((string)$i['level_prestasi']).' · '.$this->e((string)$i['penyelenggara']).'</p><time>'.$this->e((string)$i['tanggal_prestasi']).'</time>'.(trim((string)($i['public_summary']??''))!==''?'<p class="summary">'.$this->e((string)$i['public_summary']).'</p>':'') ,'Detail Prestasi');
    return new HttpResponse(200,$this->headers(),$html);
   }
   return $this->error(404,'Halaman tidak ditemukan','Halaman yang Anda cari tidak tersedia.');
  }catch(InvalidArgumentException $e){return $this->error(400,'Permintaan tidak valid','Parameter pencarian atau halaman tidak valid.');}
  catch(Throwable $e){return $this->error(503,'Layanan sementara tidak tersedia','Silakan coba kembali beberapa saat lagi.');}
 }
 private function shell(string $body,string $title):string{return '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="index,follow"><title>'.$this->e($title).' | SIMKAMA UNBAN</title><style>:root{--navy:#10243d;--blue:#1769d2;--ink:#172b40;--muted:#687583;--paper:#f5f7fa}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font-family:Arial,sans-serif;line-height:1.65}header,footer{background:var(--navy);color:white;padding:16px max(calc((100% - 980px)/2),22px)}header a{color:white;text-decoration:none;font-weight:bold}main{width:min(900px,calc(100% - 36px));margin:42px auto 64px}.eyebrow{color:var(--blue);font-size:11px;font-weight:bold;letter-spacing:1.4px}h1{font-size:clamp(30px,5vw,44px);line-height:1.2;color:var(--navy);margin:8px 0}.intro,.summary{color:var(--muted)}.search{display:flex;gap:10px;background:white;padding:14px;border:1px solid #e3e8ef;margin:22px 0}.search input{min-width:0;flex:1;padding:11px;border:1px solid #cbd5e1;border-radius:6px;font:inherit}.search button{padding:11px 18px;background:var(--blue);color:white;border:0;border-radius:6px;font-weight:bold}.items{display:grid;gap:14px}.item,.empty{background:white;border:1px solid #e3e8ef;border-radius:12px;padding:22px}.item h2{margin:0 0 6px;font-size:21px}.item a{color:var(--navy);text-decoration:none}.item p,.item time{color:var(--muted)}@media(max-width:600px){main{margin:28px auto}.search{display:grid}.item{padding:18px}}</style></head><body><header><a href="/">SIMKAMA UNBAN</a></header><main>'.$body.'</main><footer>Portal Kemahasiswaan · Universitas Bandung</footer></body></html>';}
 private function error(int $s,string $t,string $m):HttpResponse{return new HttpResponse($s,$this->headers(),'<html lang="id"><head><meta charset="utf-8"><meta name="robots" content="noindex,nofollow"><title>'.$this->e($t).'</title></head><body><main><h1>'.$this->e($t).'</h1><p>'.$this->e($m).'</p><a href="/">Kembali</a></main></body></html>');}
 private function headers():array{return ['Content-Type'=>'text/html; charset=utf-8','Cache-Control'=>'no-store','X-Content-Type-Options'=>'nosniff','X-Frame-Options'=>'DENY','Referrer-Policy'=>'no-referrer',"Content-Security-Policy"=>"default-src 'none'; style-src 'unsafe-inline'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'"];}
 private function e(string $v):string{return htmlspecialchars($v,ENT_QUOTES|ENT_SUBSTITUTE|ENT_HTML5,'UTF-8');}
}
