<?php

namespace App\Modules\Employees;

use App\Modules\Employees\Entities\Employee;
use App\Modules\Employees\Models\EmployeesModel;
use Bonfire\Core\Traits\SearchInMeta;
use Bonfire\Search\Interfaces\SearchProviderInterface;

class SearchProvider extends EmployeesModel implements SearchProviderInterface
{
    use SearchInMeta;

    /**
     * Performs a primary search for just this resource.
     */
    public function search(string $term, int $limit = 10, ?array $post = null): array
    {
        $query = $this->select('employees.*')->distinct();

        $searchInMeta = setting('Employees.includeMetaFieldsInSearech');

        if (! empty($searchInMeta)) {
            // first argument is the resource entity name, second – the DB table name
            $query->joinMetaInfo(Employee::class, 'employees');
        }

        $query->like('first_name', $term, 'right', true, true)
            ->orlike('middle_name', $term, 'right', true, true)
            ->orLike('last_name', $term, 'right', true, true)
            ->orlike('employee_code', $term, 'right', true, true)
            ->orlike('national_id_number', $term, 'right', true, true)
            ->orlike('telephone_number', $term, 'right', true, true);
            

        if (! empty($searchInMeta)) {
            foreach ($searchInMeta as $metaField) {
                // here syntax almost exactly like that of orLike()
                $query->orLikeInMetaInfo($metaField, $term, 'both', true, true);
            }
        }

        $query->orderBy('first_name', 'asc');

        return $query->findAll($limit);
    }

    /**
     * Returns the name of the resource.
     */
    public function resourceName(): string
    {
        return lang('Employees.employees');
    }

    /**
     * Returns a URL to the admin area URL main list
     * for this resource.
     */
    public function resourceUrl(): string
    {
        return ADMIN_AREA . '/employees';
    }

    /**
     * Returns the name of the view to use when
     * displaying the list of results for this
     * resource type.
     */
    public function resultView(): string
    {
        return 'App\Modules\Employees\Views\_search_list';
    }
}
