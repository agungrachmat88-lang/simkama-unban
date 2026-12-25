<?php
declare(strict_types=1);

namespace Simkama\Cms011;

use PDO;

final class CmsSeoService
{
    public function __construct(private readonly PDO $pdo) {}

    /** Return only records eligible for public indexing at the time of the query. */
    public function publicEntries(): array
    {
        $sql = "SELECT slug, page_type, title, summary, seo_title, seo_description, published_at
                FROM cms_page
                WHERE status='PUBLISHED' AND published_at IS NOT NULL AND published_at<=NOW()
                  AND (valid_until IS NULL OR valid_until>NOW())
                  AND (
                    page_type IN ('GENERAL','SERVICE','PROFILE','FAQ','NEWS','ANNOUNCEMENT')
                    OR (page_type='EVENT' AND EXISTS (SELECT 1 FROM cms_event_detail e WHERE e.page_id=cms_page.id))
                    OR (page_type='SCHOLARSHIP' AND EXISTS (SELECT 1 FROM cms_scholarship_detail s WHERE s.page_id=cms_page.id))
                  )
                ORDER BY published_at DESC, id DESC";
        $rows = $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        $entries = [];
        foreach ($rows as $row) {
            $type = (string)$row['page_type'];
            $slug = (string)$row['slug'];
            if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug)) continue;
            $path = match ($type) {
                'NEWS' => '/news/'.$slug,
                'ANNOUNCEMENT' => '/announcements/'.$slug,
                'EVENT' => '/agenda/'.$slug,
                'SCHOLARSHIP' => '/beasiswa/'.$slug,
                'GENERAL', 'SERVICE', 'PROFILE', 'FAQ' => '/pages/'.$slug,
                default => null,
            };
            if ($path === null) continue;
            $entries[] = [
                'path'=>$path,
                'lastmod'=>(string)$row['published_at'],
                'title'=>(string)($row['seo_title'] ?: $row['title']),
                'description'=>(string)($row['seo_description'] ?: $row['summary'] ?: $row['title']),
            ];
        }
        return $entries;
    }
}
