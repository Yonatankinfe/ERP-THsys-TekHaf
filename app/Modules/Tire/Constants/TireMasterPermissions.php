<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Permissions for serialized tire registration and management. */
final class TireMasterPermissions
{
    public const VIEW   = 'tiremaster.view';
    public const CREATE = 'tiremaster.create';
    public const EDIT   = 'tiremaster.edit';
    public const DELETE = 'tiremaster.delete';
}
