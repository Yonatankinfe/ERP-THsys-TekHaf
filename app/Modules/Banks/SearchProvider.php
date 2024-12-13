<?php

namespace App\Modules\Banks;

use Bonfire\Search\Interfaces\SearchProviderInterface;
use App\Modules\Banks\Models\BanksModel;

class SearchProvider extends BanksModel implements SearchProviderInterface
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
        ->select('banks.*')
        ->like('name', $term, 'right', true, true)
        ->orlike('branch_name', $term, 'right', true, true)
        ->orlike('website', $term, 'right', true, true)
        ->orLike('swift_code', $term, 'right', true, true)
        ->orLike('contact_number', $term, 'right', true, true)
        ->orLike('established_year', $term, 'right', true, true)
        ->orderBy('name', 'asc')
        ->findAll($limit);
    }

    /**
     * Returns the name of the resource.
     *
     * @return string
     */
    public function resourceName(): string
    {
        return lang('Banks.banks');
    }

    /**
     * Returns a URL to the admin area URL main list
     * for this resource.
     *
     * @return string
     */
    public function resourceUrl(): string
    {
        return ADMIN_AREA .'/settings/banks';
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
        return 'App\Modules\Banks\Views\_search_list';
    }
}