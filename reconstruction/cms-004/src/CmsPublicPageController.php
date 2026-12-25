<?php
declare(strict_types=1);

namespace Simkama\Cms004;

use DateTimeImmutable;
use PDO;
use Simkama\Cms\CmsPageNotFound;
use Simkama\Cms\CmsPageService;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use Throwable;

final class CmsPublicPageController
{
    public function __construct(private readonly mixed $lookup, private readonly mixed $list = null) {}

    public static function fromPdo(PDO $pdo): self
    {
        $service = CmsPageService::fromPdo($pdo);
        return new self(static function (string $slug, ?string $type = null) use ($pdo, $service): array {
            // The accepted CMS-003 service is authoritative for publication state/window.
            $page = $type === null ? $service->publicBySlug($slug) : $service->publicByTypeAndSlug($type, $slug);

            // Retrieve display metadata only if the page is still in the public window.
            $q = $pdo->prepare(
                "SELECT published_at FROM cms_page
                 WHERE id = :id AND status = 'PUBLISHED'
                   AND published_at <= NOW()
                   AND (valid_until IS NULL OR valid_until > NOW())
                 LIMIT 1"
            );
            $q->execute(['id' => $page['id']]);
            $publishedAt = $q->fetchColumn();
            if (!is_string($publishedAt) || $publishedAt === '') {
                throw new CmsPageNotFound();
            }
            $page['published_at'] = $publishedAt;
            return $page;
        }, static function (string $type, array $filters) use ($service): array {
            return $service->publicListByType($type, $filters);
        });
    }

    public function handle(HttpRequest $request): HttpResponse
    {
        if ($request->method !== 'GET') {
            return $this->errorPage(404, 'Halaman tidak ditemukan', 'Halaman yang Anda cari tidak tersedia.');
        }

        $type = null;
        $slug = null;
        $listing = false;
        if (preg_match('#^/pages/([a-z0-9]+(?:-[a-z0-9]+)*)$#D', $request->path, $m)) {
            $slug = $m[1];
        } elseif (preg_match('#^/(news|announcements)$#D', $request->path, $m)) {
            $type = $m[1] === 'news' ? 'NEWS' : 'ANNOUNCEMENT';
            $listing = true;
        } elseif (preg_match('#^/(news|announcements)/([a-z0-9]+(?:-[a-z0-9]+)*)$#D', $request->path, $m)) {
            $type = $m[1] === 'news' ? 'NEWS' : 'ANNOUNCEMENT';
            $slug = $m[2];
        } else {
            return $this->errorPage(404, 'Halaman tidak ditemukan', 'Halaman yang Anda cari tidak tersedia.');
        }

        try {
            if ($listing) {
                if (!is_callable($this->list)) {
                    throw new \RuntimeException('Public listing is unavailable.');
                }
                $result = ($this->list)($type, $request->query);
                if (!is_array($result) || !is_array($result['items'] ?? null)) {
                    throw new \RuntimeException('Invalid public listing result.');
                }
                return $this->renderListing($type, $result, $request->query);
            }
            $page = ($this->lookup)($slug, $type);
            if (!is_array($page)) {
                throw new \RuntimeException('Invalid public page result.');
            }
            foreach (['slug','title','body','page_type','published_at'] as $required) {
                if (!isset($page[$required]) || !is_string($page[$required])) {
                    throw new \RuntimeException('Incomplete public page result.');
                }
            }
            return $this->renderPage($page);
        } catch (CmsPageNotFound $e) {
            return $this->errorPage(404, 'Halaman tidak ditemukan', 'Halaman yang Anda cari tidak tersedia.');
        } catch (Throwable $e) {
            return $this->errorPage(503, 'Layanan sementara tidak tersedia', 'Silakan coba kembali beberapa saat lagi.');
        }
    }

    private function renderListing(string $type, array $result, array $query): HttpResponse
    {
        $isNews = $type === 'NEWS';
        $title = $isNews ? 'Berita Kemahasiswaan' : 'Pengumuman Kemahasiswaan';
        $path = $isNews ? '/news' : '/announcements';
        $items = '';
        foreach ($result['items'] as $item) {
            if (!is_array($item) || !is_string($item['slug'] ?? null) || !is_string($item['title'] ?? null)) {
                throw new \RuntimeException('Invalid public listing item.');
            }
            $slug = $this->escape($item['slug']);
            $itemTitle = $this->escape($item['title']);
            $summary = $this->escape((string)($item['summary'] ?? ''));
            $category = trim((string)($item['category'] ?? ''));
            $categoryHtml = $category === '' ? '' : '<span class="category">'.$this->escape($category).'</span>';
            $published = $this->escape($this->formatPublicationDate((string)($item['published_at'] ?? '')));
            $items .= '<article class="item">'.$categoryHtml.'<h2><a href="'.$path.'/'.$slug.'">'.$itemTitle.'</a></h2>'
                .($summary === '' ? '' : '<p>'.$summary.'</p>').'<time>'.$published.'</time></article>';
        }
        if ($items === '') {
            $items = '<p class="empty">Belum ada informasi yang dapat ditampilkan.</p>';
        }
        $search = $this->escape((string)($query['search'] ?? ''));
        $categoryValue = $this->escape((string)($query['category'] ?? ''));
        $page = max(1, (int)($result['page'] ?? 1));
        $pageCount = max(1, (int)($result['page_count'] ?? 1));
        $prev = $page > 1 ? '<a rel="prev" href="'.$path.'?'.http_build_query(['page'=>$page-1,'search'=>(string)($query['search']??''),'category'=>(string)($query['category']??'')]).'">Sebelumnya</a>' : '';
        $next = $page < $pageCount ? '<a rel="next" href="'.$path.'?'.http_build_query(['page'=>$page+1,'search'=>(string)($query['search']??''),'category'=>(string)($query['category']??'')]).'">Berikutnya</a>' : '';
        $html = '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
            .'<meta name="robots" content="index,follow"><title>'.$title.' | SIMKAMA UNBAN</title>'
            .'<style>:root{color-scheme:light;--navy:#10243d;--gold:#b89357;--ink:#172b40;--muted:#687583;--paper:#f5f4f0}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font-family:Arial,Helvetica,sans-serif;line-height:1.65}.top{background:var(--navy);color:#d5b77f;padding:10px 22px;font-size:10px;letter-spacing:1.5px}header{background:#fff;border-bottom:1px solid #e6e7e6}.nav{width:min(1080px,calc(100% - 44px));margin:auto;min-height:76px;display:flex;align-items:center;justify-content:space-between}.brand{color:var(--navy);font-weight:bold;letter-spacing:2px;text-decoration:none}.back{color:var(--navy);text-decoration:none;border:1px solid #ddd;padding:9px 13px;font-size:12px}main{width:min(900px,calc(100% - 44px));margin:48px auto 70px}.kicker{color:#987542;font-size:10px;letter-spacing:2px;font-weight:bold}h1{color:var(--navy);font-size:clamp(30px,5vw,44px);margin:8px 0 24px}.filters{display:grid;grid-template-columns:1fr 200px auto;gap:10px;margin:20px 0 26px}.filters input{padding:11px;border:1px solid #d7d9dc;border-radius:6px;min-width:0}.filters button{background:var(--navy);color:white;border:0;padding:10px 16px;border-radius:6px;font-weight:bold}.item{background:#fff;border:1px solid #e7e5df;padding:22px 26px;margin:12px 0}.item h2{font-size:21px;margin:8px 0}.item a{color:var(--navy);text-decoration:none}.item p{color:#586778;margin:8px 0}.item time{color:#7a8793;font-size:11px}.category{color:#987542;font-size:10px;letter-spacing:1px;text-transform:uppercase}.empty{background:#fff;padding:28px}.pagination{display:flex;justify-content:space-between;margin:22px 0}.pagination a{color:var(--navy);font-weight:bold}@media(max-width:600px){main{width:calc(100% - 28px);margin:28px auto}.filters{grid-template-columns:1fr}.item{padding:18px}}</style></head><body>'
            .'<div class="top">UNIVERSITAS BANDUNG · PORTAL INFORMASI &amp; LAYANAN KEMAHASISWAAN</div><header><nav class="nav"><a class="brand" href="/">SIMKAMA UNBAN</a><a class="back" href="/">Kembali ke Portal</a></nav></header>'
            .'<main><div class="kicker">INFORMASI RESMI</div><h1>'.$title.'</h1><form class="filters" method="get" action="'.$path.'">'
            .'<input name="search" type="search" maxlength="100" value="'.$search.'" placeholder="Cari informasi" aria-label="Cari informasi">'
            .'<input name="category" maxlength="80" value="'.$categoryValue.'" placeholder="Kategori" aria-label="Kategori"><button type="submit">Cari</button></form>'
            .$items.'<nav class="pagination" aria-label="Navigasi halaman">'.$prev.'<span>Halaman '.$page.' dari '.$pageCount.'</span>'.$next.'</nav></main>'
            .'<footer style="background:var(--navy);color:#b9c4ce;padding:24px;text-align:center;font-size:11px">Portal Informasi &amp; Layanan Kemahasiswaan · Universitas Bandung</footer></body></html>';
        return new HttpResponse(200, $this->htmlHeaders(), $html);
    }

    private function renderPage(array $page): HttpResponse
    {
        $title = $this->escape((string)($page['title'] ?? ''));
        $summary = trim((string)($page['summary'] ?? ''));
        $body = $this->escape((string)($page['body'] ?? ''));
        $body = nl2br($body, false);
        $pageType = (string)($page['page_type'] ?? 'GENERAL');
        $type = $this->pageTypeLabel($pageType);
        $backPath = $pageType === 'NEWS' ? '/news' : ($pageType === 'ANNOUNCEMENT' ? '/announcements' : '/');
        $published = $this->formatPublicationDate((string)($page['published_at'] ?? ''));

        $summaryHtml = $summary === ''
            ? ''
            : '<p class="summary">'.$this->escape($summary).'</p>';

        $html = '<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#10243d">
<meta name="robots" content="index,follow">
<meta name="description" content="'.$this->escape($summary !== '' ? $summary : (string)($page['title'] ?? '')).'">
<title>'.$title.' | SIMKAMA UNBAN</title>
<style>
:root{color-scheme:light;--navy:#10243d;--gold:#b89357;--ink:#172b40;--muted:#687583;--paper:#f5f4f0}
*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font-family:Arial,Helvetica,sans-serif;line-height:1.7}
.top{background:var(--navy);color:#d5b77f;padding:10px max(calc((100% - 1080px)/2),22px);font-size:10px;letter-spacing:1.5px}
header{background:#fff;border-bottom:1px solid #e6e7e6}.nav{width:min(1080px,calc(100% - 44px));margin:auto;min-height:78px;display:flex;align-items:center;justify-content:space-between;gap:20px}
.brand{display:flex;align-items:center;gap:12px;color:var(--navy);text-decoration:none}.seal{border:1px solid var(--gold);color:var(--gold);padding:10px 13px;font-weight:bold}.brand strong,.brand small{display:block}.brand strong{letter-spacing:2px}.brand small{font-size:8px;letter-spacing:1.4px;color:#77838f}
.back{color:var(--navy);text-decoration:none;border:1px solid #ddd;padding:10px 14px;font-size:12px;font-weight:bold}
main{width:min(900px,calc(100% - 44px));margin:54px auto 76px}.crumb{font-size:11px;color:var(--muted);margin-bottom:20px}.crumb a{color:#987542;text-decoration:none}
article{background:#fff;border:1px solid #e7e5df;padding:clamp(24px,5vw,58px);box-shadow:0 12px 35px #10243d0b}
.kicker{color:#987542;font-size:10px;letter-spacing:2px;font-weight:bold;text-transform:uppercase}
h1{font-size:clamp(30px,5vw,48px);line-height:1.18;letter-spacing:-1.6px;margin:16px 0;color:var(--navy);overflow-wrap:anywhere}
.summary{font-size:17px;color:#657381;line-height:1.7;margin:0 0 24px}
.meta{display:flex;flex-wrap:wrap;gap:16px;border-top:1px solid #ecebe7;border-bottom:1px solid #ecebe7;padding:13px 0;margin:26px 0;color:#77838d;font-size:11px}
.body{font-size:16px;line-height:1.95;overflow-wrap:anywhere;white-space:normal}.body br{content:"";display:block;margin:0 0 .35em}
footer{background:var(--navy);color:#b9c4ce;padding:26px 22px;text-align:center;font-size:11px}
@media(max-width:760px){.top{padding-left:22px}.nav{min-height:68px}main{margin:34px auto 48px}.summary{font-size:15px}.body{font-size:15px}}
@media(max-width:500px){.nav{width:calc(100% - 32px)}main{width:calc(100% - 28px);margin:24px auto 36px}.back{padding:8px 10px;font-size:10px}.brand small{font-size:7px}article{padding:23px 19px}h1{font-size:31px}.meta{gap:9px;font-size:10px}}
</style>
</head>
<body>
<div class="top">UNIVERSITAS BANDUNG <span style="float:right">PORTAL INFORMASI &amp; LAYANAN KEMAHASISWAAN</span></div>
<header><nav class="nav">
<a class="brand" href="/"><span class="seal">UB</span><span><strong>SIMKAMA</strong><small>UNIVERSITAS BANDUNG</small></span></a>
<a class="back" href="$backPath">← Kembali</a>
</nav></header>
<main>
<div class="crumb"><a href="/">Beranda</a> / Informasi</div>
<article>
<div class="kicker">'.$this->escape($type).'</div>
<h1>'.$title.'</h1>
'.$summaryHtml.'
<div class="meta"><span>SIMKAMA UNBAN</span><span>Dipublikasikan <time datetime="'.$this->escape((string)($page['published_at'] ?? '')).'">'.$this->escape($published).'</time></span></div>
<div class="body">'.$body.'</div>
</article>
</main>
<footer>Portal Informasi &amp; Layanan Kemahasiswaan · Universitas Bandung</footer>
</body>
</html>';

        return new HttpResponse(200, $this->htmlHeaders(), $html);
    }

    private function errorPage(int $status, string $title, string $message): HttpResponse
    {
        $html = '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>'.$this->escape($title).' | SIMKAMA</title><style>body{margin:0;padding:12vh 22px;font-family:Arial,sans-serif;background:#f5f4f0;color:#172b40}.card{max-width:620px;margin:auto;background:#fff;padding:36px;border:1px solid #e6e7e6}a{color:#987542}</style></head><body><main class="card"><h1>'.$this->escape($title).'</h1><p>'.$this->escape($message).'</p><a href="/">Kembali ke portal</a></main></body></html>';
        return new HttpResponse($status, $this->htmlHeaders(), $html);
    }

    private function htmlHeaders(): array
    {
        return [
            'Content-Type' => 'text/html; charset=utf-8',
            'Cache-Control' => 'no-store',
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'no-referrer',
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'",
        ];
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }

    private function pageTypeLabel(string $type): string
    {
        return match($type) {
            'SERVICE' => 'Layanan Kemahasiswaan',
            'PROFILE' => 'Profil',
            'FAQ' => 'Informasi & Pertanyaan',
            'NEWS' => 'Berita Kemahasiswaan',
            'ANNOUNCEMENT' => 'Pengumuman Kemahasiswaan',
            default => 'Informasi Kemahasiswaan',
        };
    }

    private function formatPublicationDate(string $value): string
    {
        try {
            return (new DateTimeImmutable($value))->format('d-m-Y');
        } catch (Throwable $e) {
            return 'Informasi publik';
        }
    }
}
