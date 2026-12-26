<?php
declare(strict_types=1);

namespace Simkama\Cms011;

use PDO;
use Simkama\Security\AuditLogger;
use Simkama\Security\AuthorizationService;
use Simkama\Cms\CmsPageNotFound;
use InvalidArgumentException;

final class CmsSeoService
{
    public function __construct(
        private readonly PDO $pdo,
        private readonly AuthorizationService $authorization,
        private readonly AuditLogger $audit
    ) {}

    public static function fromPdo(PDO $pdo): self
    {
        return new self($pdo, new AuthorizationService($pdo), new AuditLogger($pdo));
    }

    /**
     * SEO metadata is subordinate to an existing CMS page. It cannot publish,
     * unpublish, change content, or alter the page's publication window.
     */
    public function save(int $actorId, int $pageId, array $input, ?string $ip = null): void
    {
        if ($actorId < 1 || $pageId < 1) {
            throw new InvalidArgumentException('Invalid actor or page identifier.');
        }
        $title = $this->optionalText($input['seo_title'] ?? '', 200, 'SEO title');
        $description = $this->optionalText($input['seo_description'] ?? '', 320, 'SEO description');
        $canonical = $this->canonicalPath($input['canonical_path'] ?? null);
        $index = $this->boolean($input['robots_index'] ?? true, 'robots_index');
        $follow = $this->boolean($input['robots_follow'] ?? true, 'robots_follow');

        $this->pdo->beginTransaction();
        try {
            $q = $this->pdo->prepare('SELECT id,page_type,status,author_user_id FROM cms_page WHERE id=:id FOR UPDATE');
            $q->execute(['id' => $pageId]);
            $page = $q->fetch(PDO::FETCH_ASSOC);
            if (!$page) {
                throw new CmsPageNotFound();
            }
            $permission = match ((string)$page['page_type']) {
                'NEWS' => 'CMS_NEWS_EDIT',
                'ANNOUNCEMENT' => 'CMS_ANNOUNCEMENT_EDIT',
                'GENERAL', 'SERVICE', 'PROFILE', 'FAQ' => 'CMS_PAGE_EDIT',
                default => throw new InvalidArgumentException('Unsupported CMS page type.'),
            };
            if ((string)$page['status'] === 'DRAFT' && (int)$page['author_user_id'] === $actorId) {
                $permission = match ((string)$page['page_type']) {
                    'NEWS' => 'CMS_NEWS_CREATE',
                    'ANNOUNCEMENT' => 'CMS_ANNOUNCEMENT_CREATE',
                    default => 'CMS_PAGE_CREATE',
                };
            }
            $this->authorization->require($actorId, $permission, 'SYSTEM', 'SYSTEM', 1);
            $write = $this->pdo->prepare(
                'INSERT INTO cms_page_seo(page_id,seo_title,seo_description,canonical_path,robots_index,robots_follow,updated_by_user_id,updated_at)
                 VALUES(:page_id,:seo_title,:seo_description,:canonical_path,:robots_index,:robots_follow,:actor,NOW())
                 ON DUPLICATE KEY UPDATE seo_title=VALUES(seo_title),seo_description=VALUES(seo_description),
                   canonical_path=VALUES(canonical_path),robots_index=VALUES(robots_index),
                   robots_follow=VALUES(robots_follow),updated_by_user_id=VALUES(updated_by_user_id),updated_at=NOW()'
            );
            $write->execute([
                'page_id' => $pageId,
                'seo_title' => $title === '' ? null : $title,
                'seo_description' => $description === '' ? null : $description,
                'canonical_path' => $canonical,
                'robots_index' => $index ? 1 : 0,
                'robots_follow' => $follow ? 1 : 0,
                'actor' => $actorId,
            ]);

            // SEO changes are first-class CMS revisions, not an unversioned side record.
            $versionQuery = $this->pdo->prepare('SELECT COALESCE(MAX(version_no),0)+1 FROM cms_content_revision WHERE page_id=:id');
            $versionQuery->execute(['id' => $pageId]);
            $version = (int)$versionQuery->fetchColumn();
            $snapshot = $this->pdo->prepare(
                'INSERT INTO cms_content_revision(
                    page_id,version_no,slug_snapshot,title_snapshot,category_snapshot,body_snapshot,status_snapshot,
                    changed_by_user_id,change_note,created_at,seo_title_snapshot,seo_description_snapshot,
                    canonical_path_snapshot,robots_index_snapshot,robots_follow_snapshot
                 )
                 SELECT p.id,:version,p.slug,p.title,p.category,p.body,p.status,:actor,
                    \'SEO metadata updated\',NOW(),s.seo_title,s.seo_description,s.canonical_path,
                    s.robots_index,s.robots_follow
                 FROM cms_page p JOIN cms_page_seo s ON s.page_id=p.id
                 WHERE p.id=:page_id'
            );
            $snapshot->execute(['version' => $version, 'actor' => $actorId, 'page_id' => $pageId]);
            if ($snapshot->rowCount() !== 1) {
                throw new \\RuntimeException('SEO revision snapshot was not persisted.');
            }
            $this->audit->record($actorId, 'CMS_PAGE_SEO_UPDATED', 'cms_page', $pageId, [], $ip);
            $this->pdo->commit();
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    private function optionalText(mixed $value, int $max, string $field): string
    {
        if (!is_string($value) || preg_match('//u', $value) !== 1) {
            throw new InvalidArgumentException($field . ' must be valid UTF-8 text.');
        }
        $value = trim(preg_replace('/[\\x00-\\x08\\x0B\\x0C\\x0E-\\x1F\\x7F]/u', '', $value) ?? '');
        if (preg_match_all('/./us', $value, $matches) === false || count($matches[0]) > $max) {
            throw new InvalidArgumentException($field . ' exceeds its maximum length.');
        }
        return $value;
    }

    private function canonicalPath(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (!is_string($value) || strlen($value) > 500
            || !str_starts_with($value, '/')
            || str_starts_with($value, '//')
            || preg_match('/[\\x00-\\x20\\\\]/', $value)
            || str_contains($value, '?') || str_contains($value, '#')) {
            throw new InvalidArgumentException('Canonical path must be a same-origin absolute path without query or fragment.');
        }
        return $value;
    }

    private function boolean(mixed $value, string $field): bool
    {
        if (!is_bool($value) && $value !== 0 && $value !== 1 && $value !== '0' && $value !== '1') {
            throw new InvalidArgumentException($field . ' must be boolean.');
        }
        return (bool)$value;
    }
}
