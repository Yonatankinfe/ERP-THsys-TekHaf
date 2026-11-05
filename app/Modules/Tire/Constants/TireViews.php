<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** View locations used by the Tire controllers. */
final class TireViews
{
    /** Settings page view. */
    public const SETTINGS = 'App\\Modules\\Tire\\Views\\settings\\tire_settings';

    /** Tire brand create and edit modal. */
    public const BRAND_FORM_MODAL = 'App\\Modules\\Tire\\Views\\settings\\partials\\_brand_form_modal';

    /** Tire Master pages. */
    public const TIRE_MASTER_LIST  = 'App\\Modules\\Tire\\Views\\tire_master\\list';
    public const TIRE_MASTER_FORM  = 'App\\Modules\\Tire\\Views\\tire_master\\form';
    public const TIRE_MASTER_SHOW  = 'App\\Modules\\Tire\\Views\\tire_master\\show';

    /** Base path of the settings partial views. */
    public const PARTIALS = 'App\\Modules\\Tire\\Views\\settings\\partials\\';
}
