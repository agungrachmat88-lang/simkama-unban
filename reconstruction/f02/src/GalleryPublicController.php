<?php
declare(strict_types=1);

namespace Simkama\F02;

use Closure;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use RuntimeException;
use Throwable;

/** Public gallery read model and gated media response. */
final class GalleryPublicController
{
    private Closure $list;
    private Closure $detail;
    private Closure $image;

    public function __construct(callable $list, callable $detail, callable $image)
    {
        $this->list = Closure::fromCallable($list);
        $this->detail = Closure::fromCallable($detail);
        $this->image = Closure::fromCallable($image);
    }

    public function handle(HttpRequest $request): HttpResponse
    {
        if ($request->method !== 'GET') return $this->error(404, 'Halaman tidak ditemukan', 'Halaman yang Anda cari tidak tersedia.');
        try {
            if ($request->path === '/api/v1/public/gallery') {
                $data=($this->list)($request->query);
                if(!is_array($data)||!isset($data['items'])||!is_array($data['items']))throw new RuntimeException('Invalid gallery projection.');
                $items=[];
                foreach($data['items'] as $item){
                    if(!is_array($item))continue;
                    $items[]=[
                        'public_id'=>(string)($item['public_id']??''),
                        'slug'=>(string)($item['slug']??''),
                        'judul'=>(string)($item['judul']??''),
                        'tanggal_kegiatan'=>(string)($item['tanggal_kegiatan']??''),
                        'alt_text'=>(string)($item['alt_text']??''),
                        'kategori_slug'=>(string)($item['kategori_slug']??''),
                        'kategori_nama'=>(string)($item['kategori_nama']??'')
                    ];
                }
                return new HttpResponse(200,['Content-Type'=>'application/json; charset=utf-8','Cache-Control'=>'no-store','X-Content-Type-Options'=>'nosniff'],json_encode(['items'=>$items,'categories'=>$data['categories']??[]],JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE));
            }
            if ($request->path === '/galeri') {
                $data = ($this->list)($request->query);
                if (!is_array($data) || !isset($data['items']) || !is_array($data['items'])) throw new RuntimeException('Invalid gallery projection.');
                $cards = '';
                foreach ($data['items'] as $item) {
                    foreach (['public_id','slug','judul','tanggal_kegiatan','alt_text','kategori_nama'] as $key) {
                        if (!isset($item[$key])) throw new RuntimeException('Incomplete gallery projection.');
                    }
                    $id = $this->e((string)$item['public_id']);
                    $cards .= '<article class="card"><a class="image" href="/galeri/'.$this->e((string)$item['slug']).'"><img src="/media/galeri/'.$id.'" alt="'.$this->e((string)$item['alt_text']).'" loading="lazy"></a><div class="meta"><span>'.$this->e((string)$item['kategori_nama']).'</span><time>'.$this->e((string)$item['tanggal_kegiatan']).'</time></div><h2><a href="/galeri/'.$this->e((string)$item['slug']).'">'.$this->e((string)$item['judul']).'</a></h2></article>';
                }
                if ($cards === '') $cards = '<p class="empty">Belum ada foto kegiatan yang disetujui untuk publikasi.</p>';
                $categoryLinks='<nav class="category-filter" aria-label="Kategori galeri"><a href="/galeri">Semua</a>';
                foreach(($data['categories']??[]) as $category){
                    if(!is_array($category)||!isset($category['slug'],$category['nama']))continue;
                    $slug=(string)$category['slug'];
                    if(!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug))continue;
                    $active=($data['selected_category']??'')===$slug?' aria-current="true"':'';
                    $categoryLinks.='<a'.$active.' href="/galeri?category='.$this->e($slug).'">'.$this->e((string)$category['nama']).' ('.(int)($category['photo_count']??0).')</a>';
                }
                $categoryLinks.='</nav>';
                $pagination='';
                $page=(int)($data['page']??1);$pageCount=(int)($data['page_count']??1);
                if($pageCount>1){
                    $pagination='<nav class="pagination" aria-label="Halaman galeri">';
                    if($page>1)$pagination.='<a href="/galeri?'.http_build_query(array_filter(['category'=>$data['selected_category']??'','page'=>$page-1])).'">← Sebelumnya</a>';
                    $pagination.='<span>Halaman '.$page.' dari '.$pageCount.'</span>';
                    if($page<$pageCount)$pagination.='<a href="/galeri?'.http_build_query(array_filter(['category'=>$data['selected_category']??'','page'=>$page+1])).'">Berikutnya →</a>';
                    $pagination.='</nav>';
                }
                $html = $this->shell('<div class="eyebrow">AKTIVITAS &amp; DOKUMENTASI</div><h1>Galeri Kegiatan Mahasiswa</h1><p class="intro">Dokumentasi kegiatan dan aktivitas mahasiswa Universitas Bandung.</p>'.$categoryLinks.'<section class="grid">'.$cards.'</section>'.$pagination, 'Galeri Kegiatan Mahasiswa');
                return new HttpResponse(200, $this->htmlHeaders(), $html);
            }
            if (str_starts_with($request->path, '/galeri/')) {
                $slug = substr($request->path, 8);
                $item = ($this->detail)($slug);
                if (!is_array($item)) return $this->error(404, 'Foto tidak tersedia', 'Foto tidak tersedia untuk publik.');
                foreach (['public_id','judul','tanggal_kegiatan','alt_text','kategori_nama'] as $key) if (!isset($item[$key])) throw new RuntimeException('Incomplete gallery detail.');
                $html = '<a href="/galeri">← Kembali ke Galeri</a><h1>'.$this->e((string)$item['judul']).'</h1><p class="meta">'.$this->e((string)$item['kategori_nama']).' · '.$this->e((string)$item['tanggal_kegiatan']).'</p><figure><img class="detail-image" src="/media/galeri/'.$this->e((string)$item['public_id']).'" alt="'.$this->e((string)$item['alt_text']).'"><figcaption>'.$this->e((string)($item['deskripsi'] ?? '')).'</figcaption></figure>';
                return new HttpResponse(200, $this->htmlHeaders(), $this->shell($html, (string)$item['judul']));
            }
            if (preg_match('#^/media/galeri/([a-f0-9]{32})$#D', $request->path, $m)) {
                $resolved = ($this->image)($m[1]);
                if (!is_array($resolved) || !isset($resolved['path'],$resolved['mime_type'],$resolved['size_bytes'])) return new HttpResponse(404, ['Content-Type'=>'text/plain; charset=utf-8','Cache-Control'=>'no-store','X-Content-Type-Options'=>'nosniff'], 'Not found');
                $path = (string)$resolved['path'];
                $size = filesize($path);
                if (!is_file($path) || !is_readable($path) || !is_int($size) || $size !== (int)$resolved['size_bytes'] || $resolved['mime_type'] !== 'image/webp') {
                    return new HttpResponse(404, ['Content-Type'=>'text/plain; charset=utf-8','Cache-Control'=>'no-store','X-Content-Type-Options'=>'nosniff'], 'Not found');
                }
                $bytes = file_get_contents($path);
                if (!is_string($bytes) || strlen($bytes) !== $size) return new HttpResponse(404, ['Content-Type'=>'text/plain; charset=utf-8','Cache-Control'=>'no-store','X-Content-Type-Options'=>'nosniff'], 'Not found');
                return new HttpResponse(200, ['Content-Type'=>'image/webp','Content-Length'=>(string)$size,'Cache-Control'=>'no-store','X-Content-Type-Options'=>'nosniff','Content-Security-Policy'=>"default-src 'none'; sandbox"], $bytes);
            }
            return $this->error(404, 'Halaman tidak ditemukan', 'Halaman yang Anda cari tidak tersedia.');
        } catch (\InvalidArgumentException $e) {
            return $this->error(400, 'Permintaan tidak valid', 'Parameter galeri tidak valid.');
        } catch (Throwable $e) {
            return $this->error(503, 'Layanan sementara tidak tersedia', 'Silakan coba kembali beberapa saat lagi.');
        }
    }

    private function shell(string $body, string $title): string
    {
        return '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="index,follow"><title>'.$this->e($title).' | SIMKAMA UNBAN</title><style>:root{--navy:#10243d;--blue:#1769d2;--ink:#172b40;--muted:#687583;--paper:#f5f7fa}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font-family:Arial,sans-serif;line-height:1.65}header,footer{background:var(--navy);color:white;padding:16px max(calc((100% - 1080px)/2),22px)}header a{color:white;text-decoration:none;font-weight:bold}main{width:min(1000px,calc(100% - 36px));margin:42px auto 64px}.eyebrow{color:var(--blue);font-size:11px;font-weight:bold;letter-spacing:1.4px}h1{font-size:clamp(30px,5vw,44px);line-height:1.2;color:var(--navy);margin:8px 0}.intro,.meta{color:var(--muted)}.category-filter{display:flex;flex-wrap:wrap;gap:8px;margin:20px 0}.category-filter a{border:1px solid #d7e0ea;border-radius:20px;padding:6px 12px;color:#174f98;text-decoration:none;font-size:12px}.category-filter a[aria-current=true]{background:#1769d2;color:#fff;border-color:#1769d2}.grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px;margin-top:26px}.card{background:#fff;border:1px solid #e3e8ef;border-radius:12px;overflow:hidden}.image{display:block;aspect-ratio:4/3;background:#e8edf3}.image img{width:100%;height:100%;object-fit:cover;display:block}.card h2{font-size:18px;margin:5px 16px 18px}.card h2 a{color:var(--navy);text-decoration:none}.meta{display:flex;justify-content:space-between;gap:8px;padding:12px 16px 0;font-size:11px}.empty{background:#fff;padding:24px;border-radius:10px;color:var(--muted)}.pagination{display:flex;justify-content:space-between;gap:12px;margin:24px 0}.pagination a{color:var(--blue);font-weight:bold;text-decoration:none}figure{margin:24px 0;background:#fff;padding:14px;border-radius:12px}.detail-image{display:block;max-width:100%;max-height:680px;width:auto;height:auto;margin:auto;object-fit:contain}figcaption{padding:14px;color:var(--muted)}@media(max-width:760px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:520px){main{margin:28px auto}.grid{grid-template-columns:1fr}.card h2{font-size:17px}}</style></head><body><header><a href="/">SIMKAMA UNBAN · UNIVERSITAS BANDUNG</a></header><main>'.$body.'</main><footer>Portal Kemahasiswaan · Universitas Bandung</footer></body></html>';
    }

    private function error(int $status, string $title, string $message): HttpResponse
    {
        return new HttpResponse($status, $this->htmlHeaders(), $this->shell('<h1>'.$this->e($title).'</h1><p>'.$this->e($message).'</p><a href="/galeri">Kembali ke galeri</a>', $title));
    }

    private function htmlHeaders(): array
    {
        return ['Content-Type'=>'text/html; charset=utf-8','Cache-Control'=>'no-store','X-Content-Type-Options'=>'nosniff','X-Frame-Options'=>'DENY','Referrer-Policy'=>'no-referrer',"Content-Security-Policy"=>"default-src 'self'; img-src 'self'; style-src 'unsafe-inline'; base-uri 'none'; frame-ancestors 'none'"];
    }

    private function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }
}
