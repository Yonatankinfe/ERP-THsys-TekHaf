<?php

namespace App\Modules\Parts;

use Bonfire\Search\Interfaces\SearchProviderInterface;
use App\Modules\Parts\Models\PartsModel;

class SearchProvider extends PartsModel implements SearchProviderInterface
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
        ->select('parts.*')
        ->like('part_number', $term, 'right', true, true)
        ->orlike('part_name', $term, 'right', true, true)
        ->orlike('description', $term, 'right', true, true)
        ->orLike('unit_price', $term, 'right', true, true)
        ->orderBy('part_name', 'asc')
        ->findAll($limit);
    }

    /**
     * Returns the name of the resource.
     *
     * @return string
     */
    public function resourceName(): string
    {
        return lang('Parts.parts');
    }

    /**
     * Returns a URL to the admin area URL main list
     * for this resource.
     *
     * @return string
     */
    public function resourceUrl(): string
    {
        return ADMIN_AREA .'/parts';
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
        return 'App\Modules\Parts\Views\_search_list';
    }
}