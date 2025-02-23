<?php

namespace App\Modules\Vehicles;

use Bonfire\Search\Interfaces\SearchProviderInterface;
use App\Modules\Vehicles\Models\VehiclesModel;

class SearchProvider extends VehiclesModel implements SearchProviderInterface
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
        ->select('vehicles.*')
        ->like('plate_number', $term, 'right', true, true)
        ->orlike('brand', $term, 'right', true, true)
        ->orLike('model', $term, 'right', true, true)
        ->orLike('owner_type', $term, 'right', true, true)
        ->orLike('chassis_number', $term, 'right', true, true)
        ->orLike('engine_number', $term, 'right', true, true)
        ->orderBy('plate_number', 'asc')
        ->findAll($limit);
    }

    /**
     * Returns the name of the resource.
     *
     * @return string
     */
    public function resourceName(): string
    {
        return lang('Vehicles.vehicles');
    }

    /**
     * Returns a URL to the admin area URL main list
     * for this resource.
     *
     * @return string
     */
    public function resourceUrl(): string
    {
        return ADMIN_AREA .'/vehicles';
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
        return 'App\Modules\Vehicles\Views\_search_list';
    }
}