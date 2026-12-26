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
    public function __construct(private readonly mixed $lookup) {}

    public static function fromPdo(PDO $pdo): self
    {
        $service = CmsPageService::fromPdo($pdo);
        return new self(static function (string $slug) use ($pdo, $service): array {
            // The accepted CMS-003 service is authoritative for publication state/window.
            $page = $service->publicBySlug($slug);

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
            $seo = $pdo->prepare('SELECT seo_title,seo_description,canonical_path,robots_index,robots_follow FROM cms_page_seo WHERE page_id=:id LIMIT 1');
            $seo->execute(['id' => $page['id']]);
            $page['seo'] = $seo->fetch(PDO::FETCH_ASSOC) ?: [];
            return $page;
        });
    }

    public function handle(HttpRequest $request): HttpResponse
    {
        if ($request->method !== 'GET'
            || !preg_match('#^/pages/([a-z0-9]+(?:-[a-z0-9]+)*)$#D', $request->path, $m)) {
            return $this->errorPage(404, 'Halaman tidak ditemukan', 'Halaman yang Anda cari tidak tersedia.');
        }

        try {
            $page = ($this->lookup)($m[1]);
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

    private function renderPage(array $page): HttpResponse
    {
        $rawTitle = (string)($page['title'] ?? '');
        $summary = trim((string)($page['summary'] ?? ''));
        $seo = is_array($page['seo'] ?? null) ? $page['seo'] : [];
        $seoTitle = trim((string)($seo['seo_title'] ?? ''));
        $seoDescription = trim((string)($seo['seo_description'] ?? ''));
        $metaTitle = $seoTitle !== '' ? $seoTitle : $rawTitle . ' | SIMKAMA UNBAN';
        $metaDescription = $seoDescription !== '' ? $seoDescription : ($summary !== '' ? $summary : $rawTitle);
        $robots = ((int)($seo['robots_index'] ?? 1) === 1 ? 'index' : 'noindex') . ',' . ((int)($seo['robots_follow'] ?? 1) === 1 ? 'follow' : 'nofollow');
        $canonicalPath = trim((string)($seo['canonical_path'] ?? ''));
        $originInput = trim((string)(getenv('PUBLIC_CANONICAL_ORIGIN') ?: ''));
        $originParts = parse_url($originInput);
        $canonicalOrigin = is_array($originParts)
            && strtolower((string)($originParts['scheme'] ?? '')) === 'https'
            && !empty($originParts['host'])
            && !isset($originParts['user'], $originParts['pass'], $originParts['query'], $originParts['fragment'])
            && (!isset($originParts['path']) || $originParts['path'] === '' || $originParts['path'] === '/')
                ? 'https://' . strtolower((string)$originParts['host']) . (isset($originParts['port']) && (int)$originParts['port'] !== 443 ? ':' . (int)$originParts['port'] : '')
                : '';
        $canonicalUrl = $canonicalOrigin !== '' && $canonicalPath !== '' && str_starts_with($canonicalPath, '/') && !str_starts_with($canonicalPath, '//')
            ? $canonicalOrigin . $canonicalPath
            : ($canonicalOrigin !== '' ? $canonicalOrigin . '/pages/' . rawurlencode((string)$page['slug']) : '');
        $title = $this->escape($rawTitle);
        $body = $this->escape((string)($page['body'] ?? ''));
        $body = nl2br($body, false);
        $type = $this->pageTypeLabel((string)($page['page_type'] ?? 'GENERAL'));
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
<meta name="robots" content="'.$this->escape($robots).'">
<meta name="description" content="'.$this->escape($metaDescription).'">
<meta property="og:type" content="article">
<meta property="og:site_name" content="SIMKAMA UNBAN">
<meta property="og:title" content="'.$this->escape($metaTitle).'">
<meta property="og:description" content="'.$this->escape($metaDescription).'">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="'.$this->escape($metaTitle).'">
<meta name="twitter:description" content="'.$this->escape($metaDescription).'">
'.($canonicalUrl !== '' ? '<link rel="canonical" href="'.$this->escape($canonicalUrl).'">' : '').'
<title>'.$this->escape($metaTitle).'</title>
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
<a class="back" href="/">← Kembali ke Portal</a>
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
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; base-uri 'none'; form-action 'none'; frame-ancestors 'none'",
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
