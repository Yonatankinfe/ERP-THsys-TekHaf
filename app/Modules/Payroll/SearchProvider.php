<?php

namespace App\Modules\Payroll;

use App\Modules\Payroll\Entities\Bank;
use App\Modules\Payroll\Models\BanksModel;
use Bonfire\Core\Traits\SearchInMeta;
use Bonfire\Search\Interfaces\SearchProviderInterface;

class SearchProvider extends BanksModel implements SearchProviderInterface
{
    use SearchInMeta;

    /**
     * Performs a primary search for just this resource.
     */
    public function search(string $term, int $limit = 10, ?array $post = null): array
    {
        $query = $this->select('banks.*')->distinct();

        $searchInMeta = setting('Payroll.includeMetaFieldsInSearch');

        if (! empty($searchInMeta)) {
            $query->joinMetaInfo(Bank::class, 'banks');
        }

        $query->like('bank_name', $term, 'both', true, true);

        if (! empty($searchInMeta)) {
            foreach ($searchInMeta as $metaField) {
                // here syntax almost exactly like that of orLike()
                $query->orLikeInMetaInfo($metaField, $term, 'both', true, true);
            }
        }

        $query->orderBy('bank_name', 'asc');

        return $query->findAll($limit);
    }

    /**
     * Returns the name of the resource.
     */
    public function resourceName(): string
    {
        return 'Banks';
    }

    /**
     * Returns a URL to the admin area URL main list
     * for this resource.
     */
    public function resourceUrl(): string
    {
        return ADMIN_AREA . '/payroll/banks';
    }

    /**
     * Returns the name of the view to use when
     * displaying the list of results for this
     * resource type.
     */
    public function resultView(): string
    {
        return 'App\Modules\Payroll\Views\Banks\_search_list';
    }
}
