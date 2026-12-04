<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Permissions for serialized tire registration and management. */
final class TireMasterPermissions
{
    public const VIEW   = 'tire.master.view';
    public const CREATE = 'tire.master.create';
    public const EDIT   = 'tire.master.edit';
    public const DELETE = 'tire.master.delete';
}
