<?php
declare(strict_types=1);
namespace App\Modules\Identity;
/** Security boundary only. No login, session, role assignment or permission is enabled in this scaffold. */
final class ModuleBoundary
{
    public const RESPONSIBILITIES=['authentication','sessions','users','roles','permissions','assignments','separation_of_duties'];
    public const DEFAULT_POLICY='DENY';
}
