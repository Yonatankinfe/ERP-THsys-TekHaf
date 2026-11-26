<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Exact permission identifiers for the final tire workflow. */
final class TireFinalApprovalPermissions
{
    public const FINAL_APPROVAL = 'final_tire_approval';
    public const FINAL_REJECTION = 'final_rejection';
    public const EXECUTE = 'tire_execution_execute';
    public const GARAGE_FORWARD = 'inspection_requests_approve';

    private function __construct()
    {
    }
}
