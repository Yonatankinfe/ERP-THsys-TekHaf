<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Exact permission identifiers for the final tire workflow. */
/** @deprecated Use FinalApprovalPermissions. */
final class TireFinalApprovalPermissions
{
    public const FINAL_APPROVAL = FinalApprovalPermissions::FINAL_APPROVAL;
    public const FINAL_REJECTION = FinalApprovalPermissions::FINAL_REJECTION;
    public const EXECUTE = FinalApprovalPermissions::EXECUTE;
    public const GARAGE_FORWARD = FinalApprovalPermissions::GARAGE_FORWARD;

    private function __construct()
    {
    }
}
