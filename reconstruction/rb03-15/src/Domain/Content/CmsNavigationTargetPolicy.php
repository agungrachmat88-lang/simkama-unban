<?php
declare(strict_types=1);

final class CmsNavigationTargetPolicy
{
    private const INTERNAL_ROUTES = [
        '/beranda',
        '/profil',
        '/informasi',
        '/pengumuman',
        '/berita',
        '/kegiatan',
        '/beasiswa',
        '/prestasi',
        '/organisasi',
        '/layanan',
        '/faq',
        '/kontak',
    ];

    public function __construct(
        private readonly PolymorphicReferenceGuard $references,
        private readonly array $externalHostAllowlist = []
    ) {
    }

    public function assertValid(string $type, ?int $pageId, ?string $target): void
    {
        if ($type === 'PAGE') {
            if ($pageId === null || $target !== null) {
                throw new DomainException('PAGE navigation requires page_id and forbids arbitrary target URL.');
            }
            $this->references->assertRecordExists('halaman_cms', $pageId);
            return;
        }

        if ($pageId !== null || $target === null || trim($target) === '') {
            throw new DomainException('Non-PAGE navigation must not carry page_id and requires a target.');
        }

        if ($type === 'ROUTE') {
            if (!in_array($target, self::INTERNAL_ROUTES, true)) {
                throw new DomainException('Internal route is not allowlisted.');
            }
            return;
        }

        if ($type === 'EXTERNAL') {
            $parts = parse_url($target);
            if (!is_array($parts)
                || strtolower((string)($parts['scheme'] ?? '')) !== 'https'
                || empty($parts['host'])
                || isset($parts['user'])
                || isset($parts['pass'])
                || !in_array(strtolower($parts['host']), array_map('strtolower', $this->externalHostAllowlist), true)
            ) {
                throw new DomainException('External destination must use HTTPS and an allowlisted host.');
            }
            return;
        }

        throw new DomainException('Navigation target type is not allowlisted.');
    }
}
