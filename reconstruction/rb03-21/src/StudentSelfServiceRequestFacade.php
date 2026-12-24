<?php
declare(strict_types=1);

namespace Simkama\Identity;

use Simkama\BP001\StudentDataRequestService;

final class StudentSelfServiceRequestFacade
{
    public function __construct(
        private readonly StudentBindingResolver $bindings,
        private readonly StudentDataRequestService $requests
    ) {}

    /** No student ID is accepted from the browser; it is derived from the verified binding. */
    public function createDraft(int $authenticatedUserId,array $changes,string $reason,string $idempotencyKey):int
    {
        $studentId=$this->bindings->resolveForSelfService($authenticatedUserId);
        return $this->requests->createDraft($authenticatedUserId,$studentId,$changes,$reason,$idempotencyKey);
    }
}
