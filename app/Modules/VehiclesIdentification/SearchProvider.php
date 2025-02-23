<?php

namespace App\Modules\VehiclesIdentification;

use Bonfire\Search\Interfaces\SearchProviderInterface;
use App\Modules\VehiclesIdentification\Models\VehiclesIdentificationModel;

class SearchProvider extends VehiclesIdentificationModel implements SearchProviderInterface
{
    /**
     * Performs a primary search for just this resource.
     *
     * @param string     $term
     * @param int        $limit
     * @param array|null $post
     *
     * @return array
     */
    public function search(string $term, int $limit=10, array $post=null): array
    {
        // @phpstan-ignore-next-line
        return $this
        ->select('vehicle_identification.*')
        ->like('chassis_number', $term, 'right', true, true)
        ->orlike('engine_number', $term, 'right', true, true)
        ->orLike('model', $term, 'right', true, true)
        ->orLike('registration_number', $term, 'right', true, true)
        ->orLike('status', $term, 'right', true, true)
        ->orLike('notes', $term, 'right', true, true)
        ->orderBy('chassis_number', 'asc')
        ->findAll($limit);
    }

    /**
     * Returns the name of the resource.
     *
     * @return string
     */
    public function resourceName(): string
    {
        return lang('VehiclesIdentification.vehicleTitle');
    }

    /**
     * Returns a URL to the admin area URL main list
     * for this resource.
     *
     * @return string
     */
    public function resourceUrl(): string
    {
        return ADMIN_AREA .'/tractors';
    }

    /**
     * Returns the name of the view to use when
     * displaying the list of results for this
     * resource type.
     *
     * @return string
     */
    public function resultView(): string
    {
        return 'App\Modules\VehiclesIdentification\Views\_search_list';
    }
}