<?php
declare(strict_types=1);

namespace Simkama\Cms011;

use Simkama\Http\HttpRequest;
use Simkama\Http\HttpResponse;
use Throwable;

final class CmsSeoHttpController
{
    public function __construct(private readonly CmsSeoService $service, private readonly string $origin) {}

    public static function validOrigin(string $origin): bool
    {
        if ($origin === '' || strlen($origin)>255 || !preg_match('#^https://[A-Za-z0-9.-]+(?::[0-9]{1,5})?$#D', $origin)) return false;
        $parts=parse_url($origin);
        if (!is_array($parts) || !isset($parts['scheme'],$parts['host'])
            || strtolower($parts['scheme'])!=='https' || isset($parts['user'],$parts['pass'],$parts['path'],$parts['query'],$parts['fragment'])) return false;
        $host=strtolower((string)$parts['host']);
        if (strlen($host)>253 || !preg_match('/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?)(?:\\.(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?))*$/D',$host)) return false;
        return !isset($parts['port']) || ((int)$parts['port']>=1 && (int)$parts['port']<=65535);
    }

    public function handle(HttpRequest $request): HttpResponse
    {
        if ($request->method!=='GET') return $this->notFound();
        if (!self::validOrigin($this->origin)) return new HttpResponse(503, ['Content-Type'=>'text/plain; charset=utf-8','Cache-Control'=>'no-store'], 'SEO origin is not configured.');
        if ($request->path==='/robots.txt') {
            $body="User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /admin.html\nDisallow: /api/\nDisallow: /preview\nSitemap: ".$this->origin."/sitemap.xml\n";
            return new HttpResponse(200,['Content-Type'=>'text/plain; charset=utf-8','Cache-Control'=>'public, max-age=300','X-Content-Type-Options'=>'nosniff'],$body);
        }
        if ($request->path!=='/sitemap.xml') return $this->notFound();
        try {
            $urls=[$this->origin.'/', $this->origin.'/news', $this->origin.'/announcements', $this->origin.'/agenda', $this->origin.'/beasiswa', $this->origin.'/faq'];
            $xml='<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
            foreach (array_values(array_unique($urls)) as $url) $xml.='<url><loc>'.htmlspecialchars($url,ENT_XML1|ENT_QUOTES,'UTF-8').'</loc></url>';
            foreach ($this->service->publicEntries() as $entry) {
                $url=$this->origin.$entry['path'];
                $xml.='<url><loc>'.htmlspecialchars($url,ENT_XML1|ENT_QUOTES,'UTF-8').'</loc>';
                if (!empty($entry['lastmod'])) {
                    try { $lastmod=(new \\DateTimeImmutable((string)$entry['lastmod']))->format('Y-m-d\\TH:i:sP'); $xml.='<lastmod>'.htmlspecialchars($lastmod,ENT_XML1|ENT_QUOTES,'UTF-8').'</lastmod>'; } catch (\\Throwable $ignored) {}
                }
                $xml.='</url>';
            }
            $xml.='</urlset>';
            return new HttpResponse(200,['Content-Type'=>'application/xml; charset=utf-8','Cache-Control'=>'public, max-age=300','X-Content-Type-Options'=>'nosniff'],$xml);
        } catch (Throwable $e) {
            return new HttpResponse(503,['Content-Type'=>'text/plain; charset=utf-8','Cache-Control'=>'no-store'],'Sitemap temporarily unavailable.');
        }
    }

    private function notFound(): HttpResponse
    {
        return new HttpResponse(404,['Content-Type'=>'text/plain; charset=utf-8','X-Content-Type-Options'=>'nosniff'],'Not found.');
    }
}
