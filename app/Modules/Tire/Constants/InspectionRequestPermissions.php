<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Exact Shield keys for the inspector and Garage Head inspection workflow. */
final class InspectionRequestPermissions
{
    public const VIEW = 'inspection_requests.view';
    public const APPROVE = 'inspection_requests.approve';
    public const REJECT = 'inspection_requests.reject';
    public const CREATE = 'inspection_requests.create';
    public const SUBMIT = 'inspection_requests.submit';

    private function __construct()
    {
    }
}
