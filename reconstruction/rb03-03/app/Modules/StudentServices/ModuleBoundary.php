<?php
declare(strict_types=1);
namespace App\Modules\StudentServices;
/** Future operational domains; no transaction endpoints are registered in this scaffold. */
final class ModuleBoundary
{
    public const DOMAINS=['student_requests','scholarships','achievements','organizations','events'];
    public const RULE='Operational modules own transactions; CMS consumes approved public projections only.';
}
