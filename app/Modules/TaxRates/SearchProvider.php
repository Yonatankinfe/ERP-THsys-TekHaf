<?php

namespace App\Modules\TaxRates;

use Bonfire\Search\Interfaces\SearchProviderInterface;
use App\Modules\TaxRates\Models\TaxRatesModel;

class SearchProvider extends TaxRatesModel implements SearchProviderInterface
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
        ->select('tax_rates.*')
        ->like('title', $term, 'right', true, true)
        ->orlike('rate', $term, 'right', true, true)
        ->orLike('notes', $term, 'right', true, true)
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
        return lang('TaxRates.taxRates');
    }

    /**
     * Returns a URL to the admin area URL main list
     * for this resource.
     *
     * @return string
     */
    public function resourceUrl(): string
    {
        return ADMIN_AREA .'/settings/tax-rates';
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
        return 'App\Modules\TaxRates\Views\_search_list';
    }
}