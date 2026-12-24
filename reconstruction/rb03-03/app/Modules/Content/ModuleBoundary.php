<?php
declare(strict_types=1);
namespace App\Modules\Content;
/** Content lifecycle boundary; persistence and workflow services are intentionally not implemented yet. */
final class ModuleBoundary
{
    public const CONTENT_TYPES=['pages','announcements','news_articles','banners','events','scholarship_information','achievement_showcases','organization_profiles','faq_categories','faqs','navigation_items','site_settings'];
    public const PUBLICATION_STATES=['DRAFT','IN_REVIEW','REVISION_REQUIRED','APPROVED','SCHEDULED','PUBLISHED','UNPUBLISHED','EXPIRED','ARCHIVED','REJECTED'];
}
