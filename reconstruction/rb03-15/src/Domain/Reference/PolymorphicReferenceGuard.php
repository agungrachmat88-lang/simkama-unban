<?php
declare(strict_types=1);

final class PolymorphicReferenceGuard
{
    private const RECORD_TYPES = [
        'mahasiswa' => 'mahasiswa_identitas',
        'organisasi' => 'ormawa_organisasi',
        'kegiatan' => 'kegiatan_mahasiswa',
        'pengajuan_beasiswa' => 'beasiswa_pengajuan',
        'kasus' => 'kemahasiswaan_kasus',
        'dokumen' => 'dokumen_lampiran',
        'halaman_cms' => 'cms_page',
        'konten' => 'konten_informasi',
    ];

    private const SCOPE_TYPES = [
        'fakultas' => 'ref_fakultas',
        'program_studi' => 'ref_program_studi',
        'organisasi' => 'ormawa_organisasi',
        'periode' => 'ref_periode_akademik',
    ];

    public function __construct(private readonly PDO $pdo)
    {
    }

    public function assertRecordExists(string $type, int|string $id): void
    {
        $this->assertExists(self::RECORD_TYPES, $type, $id);
    }

    public function assertScopeExists(string $type, int|string $id): void
    {
        $this->assertExists(self::SCOPE_TYPES, $type, $id);
    }

    private function assertExists(array $registry, string $type, int|string $id): void
    {
        if (!isset($registry[$type])) {
            throw new DomainException('Reference type is not allowlisted.');
        }
        $idString = (string) $id;
        if (!preg_match('/^[1-9][0-9]{0,19}$/D', $idString)) {
            throw new DomainException('Reference ID must be a positive integer.');
        }
        // Table identifiers are selected only from the constant allowlist above.
        $table = $registry[$type];
        $stmt = $this->pdo->prepare("SELECT 1 FROM `{$table}` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $idString]);
        if ($stmt->fetchColumn() === false) {
            throw new DomainException('Referenced record does not exist.');
        }
    }
}
