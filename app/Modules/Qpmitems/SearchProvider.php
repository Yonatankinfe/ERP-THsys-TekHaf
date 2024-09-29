<?php

namespace App\Modules\Qpmitems;

use Bonfire\Search\Interfaces\SearchProviderInterface;
use App\Modules\Qpmitems\Models\QpmitemsModel;

class SearchProvider extends QpmitemsModel implements SearchProviderInterface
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
        ->select('qpm_items.*')
        ->like('title', $term, 'right', true, true)
        ->orlike('description', $term, 'right', true, true)
        ->orLike('target_value', $term, 'right', true, true)
        ->orderBy('title', 'asc')
        ->findAll($limit);
    }

    /**
     * Returns the name of the resource.
     *
     * @return string
     */
    public function resourceName(): string
    {
        return lang('Qpmitems.qpmitems');
    }

    /**
     * Returns a URL to the admin area URL main list
     * for this resource.
     *
     * @return string
     */
    public function resourceUrl(): string
    {
        return ADMIN_AREA .'/settings/qpmitems';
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
        return 'App\Modules\Qpmitems\Views\_search_list';
    }
}