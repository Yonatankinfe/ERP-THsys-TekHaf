<?php

namespace App\Modules\Maintenance;

use Bonfire\Search\Interfaces\SearchProviderInterface;
use App\Modules\Maintenance\Models\MaintenanceRequestModel;

class SearchProvider extends MaintenanceRequestModel implements SearchProviderInterface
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
        ->select('maintenance_requests.*')
        ->like('problem_description', $term, 'right', true, true)
        ->orlike('order_number', $term, 'right', true, true)
        ->orlike('status', $term, 'right', true, true)
        ->orderBy('requested_date', 'desc')
        ->findAll($limit);
    }

    /**
     * Returns the name of the resource.
     *
     * @return string
     */
    public function resourceName(): string
    {
        return lang('Maintenance.maintenanceRequest');
    }

    /**
     * Returns a URL to the admin area URL main list
     * for this resource.
     *
     * @return string
     */
    public function resourceUrl(): string
    {
        return ADMIN_AREA .'/maintenance/requests';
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
        return 'App\Modules\Maintenance\Views\_search_list';
    }
}