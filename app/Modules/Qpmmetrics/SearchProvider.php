<?php

namespace App\Modules\Qpmmetrics;

use Bonfire\Search\Interfaces\SearchProviderInterface;
use App\Modules\Qpmmetrics\Models\QpmmetricsModel;

class SearchProvider extends QpmmetricsModel implements SearchProviderInterface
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
        ->select('qpm_metrics.*')
        ->like('period', $term, 'right', true, true)
        ->orlike('month', $term, 'right', true, true)
        ->orLike('year', $term, 'right', true, true)
        ->orderBy('period', 'desc')
        ->findAll($limit);
    }

    /**
     * Returns the name of the resource.
     *
     * @return string
     */
    public function resourceName(): string
    {
        return lang('Qpmmetrics.qpmmetrics');
    }

    /**
     * Returns a URL to the admin area URL main list
     * for this resource.
     *
     * @return string
     */
    public function resourceUrl(): string
    {
        return ADMIN_AREA .'/qpmmetrics';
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
        return 'App\Modules\Qpmmetrics\Views\_search_list';
    }
}