<?php

namespace App\Modules\Items;

use Bonfire\Search\Interfaces\SearchProviderInterface;
use App\Modules\Items\Models\ItemModel;

class SearchProvider extends ItemModel implements SearchProviderInterface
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
        ->select('items.*')
        ->like('title', $term, 'right', true, true)
        ->orlike('code', $term, 'right', true, true)
        ->orLike('price', $term, 'right', true, true)
        ->orLike('category_type', $term, 'right', true, true)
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
        return lang('Items.items');
    }

    /**
     * Returns a URL to the admin area URL main list
     * for this resource.
     *
     * @return string
     */
    public function resourceUrl(): string
    {
        return ADMIN_AREA .'/items';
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
        return 'App\Modules\Items\Views\_search_list';
    }
}