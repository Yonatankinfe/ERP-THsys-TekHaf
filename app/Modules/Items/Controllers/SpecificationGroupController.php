<?php

namespace App\Modules\Items\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use App\Modules\Items\Entities\SpecificationGroup;
use Config\Services;

class SpecificationGroupController extends AdminController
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

        $this->adminLink = site_url(ADMIN_AREA . '/items/spec-groups/');
    }

    public function list()
    {
        if (! auth()->user()->can('items.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $groupModel = model($this->modelPrefix . 'SpecificationGroupModel');

        $groups = $groupModel
            ->orderBy('item_category_id', 'ASC')
            ->orderBy('display_order', 'ASC')
            ->orderBy('group_name', 'ASC')
            ->paginate(setting('Site.perPage'));

        $view = $this->request->is('post')
            ? $this->viewPrefix . 'specification_groups/_table'
            : $this->viewPrefix . 'specification_groups/list';

        return $this->render($view, [
            'groups'    => $groups,
            'pager'     => $groupModel->pager,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function create()
    {
        if (! auth()->user()->can('items.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $group = new SpecificationGroup();

        helper('form');
        return $this->render($this->viewPrefix . 'specification_groups/form', [
            'group'     => $group,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function edit(int $groupId)
    {
        if (! auth()->user()->can('items.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $groupModel = model($this->modelPrefix . 'SpecificationGroupModel');

        $group = $groupModel->withDeleted()->find($groupId);
        if ($group === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', ['Specification Group']),
                );
        }

        helper('form');
        return $this->render($this->viewPrefix . 'specification_groups/form', [
            'group'     => $group,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function save()
    {
        $groupId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($groupId ?: 'new');

        if (! auth()->user()->can('items.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $groupModel = model($this->modelPrefix . 'SpecificationGroupModel');

        $group = $groupId !== null
            ? $groupModel->find($groupId)
            : new SpecificationGroup();

       
        if ($group === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', ['Specification Group']),
                );
        }

        $group->fill($this->request->getPost());

        // Normalize group name to uppercase
        if (! empty($group->group_name)) {
            $group->group_name = strtoupper($group->group_name);
        }

        $validation = Services::validation();
        $validation->setRules($groupModel->validationRules);

        if (! $validation->run($group->toArray())) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        if (
            $group->hasChanged('group_name') ||
            $group->hasChanged('item_category_id') ||
            $group->hasChanged('display_order')
        ) {
            $groupModel->save($group);
        }

        if (! isset($group->id) || ! is_numeric($group->id)) {
            $group->id = $groupModel->getInsertID();
        }

        return redirect()
            ->to($this->adminLink . $group->id)
            ->with(
                'message',
                lang('Bonfire.resourceSaved', ['Specification Group']),
            );
    }

    public function delete(int $groupId)
    {
        if (! auth()->user()->can('items.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $groupModel = model($this->modelPrefix . 'SpecificationGroupModel');
        $group = $groupModel->find($groupId);

        if ($group === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', ['Specification Group']),
                );
        }

        if (! $groupModel->delete($group->id)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourceDeleted', ['Specification Group']),
            );
    }

    public function validateField(string $fieldName): string
    {
        $groupModel = model($this->modelPrefix . 'SpecificationGroupModel');
        $validation = Services::validation();
        $validation->setRules(
            $groupModel->getValidationRules(['only' => [$fieldName, 'id']]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }
}
