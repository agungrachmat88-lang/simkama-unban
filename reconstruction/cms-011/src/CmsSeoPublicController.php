<?php
declare(strict_types=1);

namespace Simkama\Cms011;

use PDO;
use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use DateTimeImmutable;
use Throwable;

final class CmsSeoPublicController
{
    public function __construct(private readonly PDO $pdo, private readonly string $origin) {}

    public static function fromPdo(PDO $pdo): self
    {
        return new self($pdo, (string)(getenv('PUBLIC_CANONICAL_ORIGIN') ?: ''));
    }

    public function handle(HttpRequest $request): HttpResponse
    {
        if ($request->method !== 'GET') {
            return new HttpResponse(405, ['Content-Type'=>'text/plain; charset=utf-8','Allow'=>'GET','Cache-Control'=>'no-store'], 'Method Not Allowed');
        }
        if ($request->path === '/robots.txt') {
            try {
                return new HttpResponse(200, ['Content-Type'=>'text/plain; charset=utf-8','Cache-Control'=>'public, max-age=300','X-Content-Type-Options'=>'nosniff'], $this->robots());
            } catch (Throwable $e) {
                return new HttpResponse(503, ['Content-Type'=>'text/plain; charset=utf-8','Cache-Control'=>'no-store','X-Content-Type-Options'=>'nosniff'], 'Robots policy temporarily unavailable.');
            }
        }
        if ($request->path === '/sitemap.xml') {
            try {
                return new HttpResponse(200, ['Content-Type'=>'application/xml; charset=utf-8','Cache-Control'=>'public, max-age=300','X-Content-Type-Options'=>'nosniff'], $this->sitemap());
            } catch (Throwable $e) {
                return new HttpResponse(503, ['Content-Type'=>'text/plain; charset=utf-8','Cache-Control'=>'no-store','X-Content-Type-Options'=>'nosniff'], 'Sitemap temporarily unavailable.');
            }
        }
        return new HttpResponse(404, ['Content-Type'=>'text/plain; charset=utf-8','Cache-Control'=>'no-store'], 'Not Found');
    }

    private function robots(): string
    {
        $origin = self::validatedOrigin($this->origin);
        return "User-agent: *\nDisallow: /admin\nDisallow: /api/\nDisallow: /_simkama_private/\nSitemap: {$origin}/sitemap.xml\n";
    }

    private function sitemap(): string
    {
        $origin = self::validatedOrigin($this->origin);
        $q = $this->pdo->query(
            "SELECT p.slug,p.page_type,p.updated_at,s.canonical_path,s.robots_index
             FROM cms_page p LEFT JOIN cms_page_seo s ON s.page_id=p.id
             WHERE p.status='PUBLISHED' AND p.published_at<=NOW()
               AND (p.valid_until IS NULL OR p.valid_until>NOW())
               AND p.page_type IN ('GENERAL','SERVICE','PROFILE','FAQ','NEWS','ANNOUNCEMENT')
               AND COALESCE(s.robots_index,1)=1
             ORDER BY p.updated_at ASC,p.id ASC"
        );
        $items = [];
        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $path = is_string($row['canonical_path'] ?? null) && $row['canonical_path'] !== ''
                ? $row['canonical_path']
                : $this->defaultPath((string)$row['page_type'], (string)$row['slug']);
            $items[$path] = (string)$row['updated_at'];
        }
        ksort($items, SORT_STRING);
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($items as $path => $updated) {
            $loc = htmlspecialchars($origin . $path, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $date = '';
            try { $date = (new DateTimeImmutable($updated))->format('Y-m-d'); } catch (Throwable $e) { $date = ''; }
            $xml .= '<url><loc>' . $loc . '</loc>' . ($date !== '' ? '<lastmod>'.$date.'</lastmod>' : '') . '</url>';
        }
        return $xml . '</urlset>';
    }

    private function defaultPath(string $type, string $slug): string
    {
        return match ($type) {
            'NEWS' => '/news/' . $slug,
            'ANNOUNCEMENT' => '/announcements/' . $slug,
            default => '/pages/' . $slug,
        };
    }

    private static function validatedOrigin(string $origin): string
    {
        $parts = parse_url(trim($origin));
        if (!is_array($parts) || strtolower((string)($parts['scheme'] ?? '')) !== 'https'
            || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])
            || isset($parts['query']) || isset($parts['fragment'])
            || (isset($parts['path']) && $parts['path'] !== '' && $parts['path'] !== '/')) {
            throw new \RuntimeException('PUBLIC_CANONICAL_ORIGIN must be an HTTPS origin without path, credentials, query or fragment.');
        }
        $host = strtolower((string)$parts['host']);
        $port = isset($parts['port']) && (int)$parts['port'] !== 443 ? ':' . (int)$parts['port'] : '';
        return 'https://' . $host . $port;
    }
}
