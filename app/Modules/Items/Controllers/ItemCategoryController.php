<?php

namespace App\Modules\Items\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use App\Modules\Items\Entities\ItemCategory;
use App\Modules\Items\Entities\SpecificationGroup;
use App\Modules\Items\Entities\SpecificationParameter;
use App\Modules\Items\Models\SpecificationGroupModel;
use App\Modules\Items\Models\SpecificationParameterModel;

class ItemCategoryController extends AdminController
{
    protected $adminLink;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\\Modules\\Items\\Views\\';
    protected $modelPrefix = 'App\\Modules\\Items\\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);

        $this->adminLink = site_url(ADMIN_AREA . '/items/categories/');
    }

    public function list()
    {
        if (! auth()->user()->can('items.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $categoryModel = model($this->modelPrefix . 'ItemCategoryModel');

     $categories = $categoryModel
            ->orderBy('name', 'ASC')
            ->paginate(setting('Site.perPage'));

        //$categories = $categoryModel->orderBy('name', 'ASC');         

        $view = $this->request->is('post')
            ? $this->viewPrefix . 'item_categories/_table'
            : $this->viewPrefix . 'item_categories/list';

        return $this->render($view, [
            'categories' => $categories,
            'pager'      => $categoryModel->pager,
            'adminLink'  => $this->adminLink,
        ]);
    }

    public function create()
    {
        if (! auth()->user()->can('items.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $category = new ItemCategory();

        helper('form');
        return $this->render($this->viewPrefix . 'item_categories/form', [
            'category'  => $category,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function show(int $categoryId)
    {
        if (! auth()->user()->can('items.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $data = $this->buildSpecsData($categoryId);

        if ($data === null) {
            return redirect()
                ->to($this->adminLink)
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', ['Item Category']),
                );
        }

        $data['adminLink'] = $this->adminLink;

        return $this->render($this->viewPrefix . 'item_categories/show', $data);
    }

    public function edit(int $categoryId)
    {
        if (! auth()->user()->can('items.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $categoryModel = model($this->modelPrefix . 'ItemCategoryModel');

        $category = $categoryModel->withDeleted()->find($categoryId);
        if ($category === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', ['Item Category']),
                );
        }

        helper('form');
        return $this->render($this->viewPrefix . 'item_categories/form', [
            'category'  => $category,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function save()
    {
        $categoryId = $this->request->getPost('id');
        $categoryId = $categoryId !== null && $categoryId !== '' ? (int) $categoryId : null;
        $currentUrl = $this->adminLink;

        if (! auth()->user()->can('items.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $categoryModel = model($this->modelPrefix . 'ItemCategoryModel');

        $category = $categoryId !== null
            ? $categoryModel->find($categoryId)
            : new ItemCategory();

        if ($category === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', ['Item Category']),
                );
        }

        $category->fill($this->request->getPost());

        $validation = \Config\Services::validation();
        $validation->setRules($categoryModel->validationRules);

        if (! $validation->run($category->toArray())) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        if (
            $category->hasChanged('name') ||
            $category->hasChanged('description')
        ) {
            $categoryModel->save($category);
        }

        if (! isset($category->id) || ! is_numeric($category->id)) {
            $category->id = $categoryModel->getInsertID();
        }

        return redirect()
            ->to($this->adminLink)
            ->with(
                'message',
                lang('Bonfire.resourceSaved', ['Item Category']),
            );
    }

    public function delete(int $categoryId)
    {
        if (! auth()->user()->can('items.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $categoryModel = model($this->modelPrefix . 'ItemCategoryModel');
        $category      = $categoryModel->find($categoryId);

        if ($category === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', ['Item Category']),
                );
        }

        if (! $categoryModel->delete($category->id)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }
         return redirect()
                ->to($this->adminLink)
                 ->with(
                'message',
                lang('Bonfire.resourceDeleted', ['Item Category']),
            );
           
    }

    public function deleteConfirm(int $categoryId)
    {
        if (! auth()->user()->can('items.delete')) {
            return $this->response->setStatusCode(403);
        }

        $categoryModel = model($this->modelPrefix . 'ItemCategoryModel');
        $category      = $categoryModel->find($categoryId);

        if ($category === null) {
            return $this->response->setStatusCode(404);
        }

        return view($this->viewPrefix . 'item_categories/_delete_confirmation', [
            'category'  => $category,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function validateField(string $fieldName): string
    {
        $categoryModel = model($this->modelPrefix . 'ItemCategoryModel');
        $validation = \Config\Services::validation();
        $validation->setRules(
            $categoryModel->getValidationRules(['only' => [$fieldName, 'id']]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    public function specs(int $categoryId)
    {
        if (! auth()->user()->can('items.edit')) {
            return $this->response->setStatusCode(403);
        }

        $data = $this->buildSpecsData($categoryId);

        if ($data === null) {
            return $this->response->setStatusCode(404);
        }

        return view($this->viewPrefix . 'item_categories/_specs_modal_body', $data);
    }

    public function saveGroup(int $categoryId)
    {
        if (! auth()->user()->can('items.edit')) {
            return $this->response->setStatusCode(403);
        }

        $groupModel = model(SpecificationGroupModel::class);
        $groupId    = $this->request->getPost('group_id');
        $groupId    = $groupId !== null && $groupId !== '' ? (int) $groupId : null;

        $data = [
            'group_name'       => mb_strtoupper(trim((string) $this->request->getPost('group_name')), 'UTF-8'),
            'display_order'    => $this->request->getPost('display_order') ?: null,
            'item_category_id' => $categoryId,
        ];

        if ($groupId !== null) {
            $group = $groupModel
                ->where('item_category_id', $categoryId)
                ->find($groupId);

            if ($group === null) {
                return $this->response->setStatusCode(404);
            }

            $group->fill($data);
        } else {
            $group = new SpecificationGroup($data);
        }

        if (! empty($group->group_name)) {
            $group->group_name = mb_strtoupper($group->group_name, 'UTF-8');
        }

        $validation = \Config\Services::validation();
        $validation->setRules($groupModel->validationRules);

        if (! $validation->run($group->toArray())) {
            return $this->renderSpecsContent($categoryId, $validation->getErrors());
        }

        $groupModel->save($group);

        return $this->renderSpecsContent($categoryId);
    }

    public function saveParameter(int $categoryId)
    {
        if (! auth()->user()->can('items.edit')) {
            return $this->response->setStatusCode(403);
        }

        $parameterModel = model(SpecificationParameterModel::class);

        $parameterId = $this->request->getPost('parameter_id');
        $parameterId = $parameterId !== null && $parameterId !== '' ? (int) $parameterId : null;

        $data = [
            'parameter_name'        => $this->capitalizeFirstLetter(trim((string) $this->request->getPost('parameter_name'))),
            'measurement_unit'      => trim((string) $this->request->getPost('measurement_unit')),
            'specification_group_id'=> $this->request->getPost('specification_group_id') ?: null,
            'item_category_id'      => $categoryId,
            'is_active'             => 1,
        ];

        if ($parameterId !== null) {
            $parameter = $parameterModel->find($parameterId);
            if ($parameter === null) {
                return $this->response->setStatusCode(404);
            }

            $parameter->fill($data);
        } else {
            $parameter = new SpecificationParameter($data);
        }

        $validation = \Config\Services::validation();
        $validation->setRules($parameterModel->validationRules);

        if (! $validation->run($parameter->toArray())) {
            return $this->renderSpecsContent($categoryId, $validation->getErrors());
        }

        $uniqueCheck = $parameterModel
            ->where('item_category_id', $categoryId)
            ->where('parameter_name', $data['parameter_name']);

        if ($parameterId !== null) {
            $uniqueCheck = $uniqueCheck->where('id !=', $parameterId);
        }

        $existing = $uniqueCheck->first();

        if ($existing !== null) {
            return $this->renderSpecsContent($categoryId, [
                'parameter_name' => 'A parameter with this name already exists for this category.',
            ]);
        }

        $parameterModel->save($parameter);

        return $this->renderSpecsContent($categoryId);
    }

    public function reorderParameters(int $categoryId)
    {
        if (! auth()->user()->can('items.edit')) {
            return $this->response->setStatusCode(403);
        }

        $parameterIds = $this->request->getPost('parameter_ids');

        if (! is_array($parameterIds) || empty($parameterIds)) {
            return $this->response->setStatusCode(400);
        }

        $parameterModel = model(SpecificationParameterModel::class);

        $db = \Config\Database::connect();
        $db->transStart();

        foreach ($parameterIds as $index => $id) {
            $id = (int) $id;
            if ($id <= 0) {
                continue;
            }

            $parameterModel
                ->where('item_category_id', $categoryId)
                ->where('id', $id)
                ->set('display_order', $index + 1)
                ->update();
        }

        $db->transComplete();

        return $this->renderSpecsContent($categoryId);
    }

	public function reorderGroups(int $categoryId)
	{
		if (! auth()->user()->can('items.edit')) {
			return $this->response->setStatusCode(403);
		}

		$groupIds = $this->request->getPost('group_ids');

		if (! is_array($groupIds) || empty($groupIds)) {
			return $this->response->setStatusCode(400);
		}

		$groupModel = model(SpecificationGroupModel::class);

		$db = \Config\Database::connect();
		$db->transStart();

		foreach ($groupIds as $index => $id) {
			$id = (int) $id;
			if ($id <= 0) {
				continue;
			}

			$groupModel
				->where('item_category_id', $categoryId)
				->where('id', $id)
				->set('display_order', $index + 1)
				->update();
		}

		$db->transComplete();

		return $this->renderSpecsContent($categoryId);
	}

    public function deleteParameter(int $categoryId, int $parameterId)
    {
        if (! auth()->user()->can('items.edit')) {
            return $this->response->setStatusCode(403);
        }

        $parameterModel = model(SpecificationParameterModel::class);

        $parameter = $parameterModel->where('item_category_id', $categoryId)->find($parameterId);

        if ($parameter === null) {
            return $this->response->setStatusCode(404);
        }

        $parameterModel->delete($parameterId);

        return $this->renderSpecsContent($categoryId);
    }

    public function deleteGroup(int $categoryId, int $groupId)
    {
        if (! auth()->user()->can('items.edit')) {
            return $this->response->setStatusCode(403);
        }

        $groupModel     = model(SpecificationGroupModel::class);
        $parameterModel = model(SpecificationParameterModel::class);

        $group = $groupModel
            ->where('item_category_id', $categoryId)
            ->find($groupId);

        if ($group === null) {
            return $this->response->setStatusCode(404);
        }

        $parameterModel
            ->where('item_category_id', $categoryId)
            ->where('specification_group_id', $groupId)
            ->delete();

        $groupModel->delete($groupId);

        return $this->renderSpecsContent($categoryId);
    }

    protected function specsWithErrors(int $categoryId, array $errors)
    {
        return $this->renderSpecsContent($categoryId, $errors);
    }

    /**
     * Build data array for specs views (modal body and content).
     */
    protected function buildSpecsData(int $categoryId): ?array
    {
        $categoryModel = model($this->modelPrefix . 'ItemCategoryModel');
        $category      = $categoryModel->find($categoryId);

        if ($category === null) {
            return null;
        }

        $groupModel     = model(SpecificationGroupModel::class);
        $parameterModel = model(SpecificationParameterModel::class);

        $groups = $groupModel
            ->where('item_category_id', $categoryId)
            ->orderBy('display_order', 'ASC')
            ->orderBy('group_name', 'ASC')
            ->findAll();

        $allParameters = $parameterModel
            ->where('item_category_id', $categoryId)
            ->orderBy('display_order', 'ASC')
            ->orderBy('parameter_name', 'ASC')
            ->findAll();

        $generalParameters = [];
        $parametersByGroup = [];

        foreach ($allParameters as $parameter) {
            $groupId = (int) ($parameter->specification_group_id ?? 0);

            if ($groupId === 0) {
                $generalParameters[] = $parameter;
                continue;
            }

            if (! isset($parametersByGroup[$groupId])) {
                $parametersByGroup[$groupId] = [];
            }

            $parametersByGroup[$groupId][] = $parameter;
        }

        return [
            'category'           => $category,
            'groups'             => $groups,
            'generalParameters'  => $generalParameters,
            'parametersByGroup'  => $parametersByGroup,
        ];
    }

    /**
     * Render only the inner specs content (used by AJAX actions).
     */
    protected function renderSpecsContent(int $categoryId, array $errors = [])
    {
        $data = $this->buildSpecsData($categoryId);

        if ($data === null) {
            return $this->response->setStatusCode(404);
        }

        $data['errors'] = $errors;

        return view($this->viewPrefix . 'item_categories/_specs_content', $data);
    }

    protected function capitalizeFirstLetter(string $value): string
    {
        $value = trim($value);
        if ($value === '') {
            return $value;
        }

        $first = mb_substr($value, 0, 1, 'UTF-8');
        $rest  = mb_substr($value, 1, null, 'UTF-8');

        return mb_strtoupper($first, 'UTF-8') . $rest;
    }
}
