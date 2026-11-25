<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Exact Shield keys for the inspector and Garage Head inspection workflow. */
final class InspectionRequestPermissions
{
    public const VIEW = 'inspection_requests_view';
    public const APPROVE = 'inspection_requests_approve';
    public const REJECT = 'inspection_requests_reject';
    public const CREATE = 'inspection_requests_create';
    public const SUBMIT = 'inspection_requests_submit';

    private function __construct()
    {
    }
}
