<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Exact permission identifiers used by the final tire workflow. */
final class FinalApprovalPermissions
{
    public const FINAL_APPROVAL = 'tire.final.approve';
    public const FINAL_REJECTION = 'tire.final.reject';
    public const EXECUTE = 'tire.execution.execute';
    public const GARAGE_FORWARD = 'tire.inspection.submit_for_approval';

    private function __construct()
    {
    }
}
