<?php
/*
namespace App\Modules\Departments;

use Bonfire\Search\Interfaces\SearchProviderInterface;
use App\Modules\Departments\Models\DepartmentsModel;

class SearchProvider extends DepartmentsModel implements SearchProviderInterface
{

    public function search(string $term, int $limit=10, array $post=null): array
    {
        
        return $this
        ->select('departments.*')
        ->like('title', $term, 'right', true, true)
        ->orlike('description', $term, 'right', true, true)
        //->orLike('category', $term, 'right', true, true)
        ->orderBy('title', 'asc')
        ->findAll($limit);
    }

    public function resourceName(): string
    {
        return lang('Departments.departments');
    }


    public function resourceUrl(): string
    {
        return ADMIN_AREA .'/settings/departments';
    }


    public function resultView(): string
    {
        return 'App\Modules\Departments\Views\_search_list';
    }
}
*/