<?php
declare(strict_types=1);
namespace App\Modules\Media;
/** Media boundary; storage, upload and public/private authorization are deferred to schema/security work. */
final class ModuleBoundary
{
    public const RESPONSIBILITIES=['media_assets','gallery_albums','gallery_items','file_validation','storage_policy'];
}
