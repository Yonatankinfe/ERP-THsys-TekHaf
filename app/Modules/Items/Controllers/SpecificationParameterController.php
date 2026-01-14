<?php

namespace App\Modules\Items\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use App\Modules\Items\Entities\SpecificationParameter;

class SpecificationParameterController extends AdminController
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

        $this->adminLink = site_url(ADMIN_AREA . '/items/spec-parameters/');
    }

    public function list()
    {
        if (! auth()->user()->can('items.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $parameterModel = model($this->modelPrefix . 'SpecificationParameterModel');

        $parameters = $parameterModel
            ->orderBy('specification_group_id', 'ASC')
            ->orderBy('item_category_id', 'ASC')
            ->orderBy('display_order', 'ASC')
            ->orderBy('parameter_name', 'ASC')
            ->paginate(setting('Site.perPage'));

        $view = $this->request->is('post')
            ? $this->viewPrefix . 'specification_parameters/_table'
            : $this->viewPrefix . 'specification_parameters/list';

        return $this->render($view, [
            'parameters' => $parameters,
            'pager'      => $parameterModel->pager,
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

        $parameter = new SpecificationParameter();

        helper('form');
        return $this->render($this->viewPrefix . 'specification_parameters/form', [
            'parameter' => $parameter,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function edit(int $parameterId)
    {
        if (! auth()->user()->can('items.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $parameterModel = model($this->modelPrefix . 'SpecificationParameterModel');

        $parameter = $parameterModel->withDeleted()->find($parameterId);
        if ($parameter === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', ['Specification Parameter']),
                );
        }

        helper('form');
        return $this->render($this->viewPrefix . 'specification_parameters/form', [
            'parameter' => $parameter,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function save()
    {
        $parameterId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($parameterId ?: 'new');

        if (! auth()->user()->can('items.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $parameterModel = model($this->modelPrefix . 'SpecificationParameterModel');

        $parameter = $parameterId !== null
            ? $parameterModel->find($parameterId)
            : new SpecificationParameter();

        if ($parameter === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', ['Specification Parameter']),
                );
        }

        $parameter->fill($this->request->getPost());

        $validation = \Config\Services::validation();
        $validation->setRules($parameterModel->validationRules);

        if (! $validation->run($parameter->toArray())) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        if (
            $parameter->hasChanged('parameter_name') ||
            $parameter->hasChanged('measurement_unit') ||
            $parameter->hasChanged('specification_group_id') ||
            $parameter->hasChanged('item_category_id') ||
            $parameter->hasChanged('display_order') ||
            $parameter->hasChanged('is_active')
        ) {
            $parameterModel->save($parameter);
        }

        if (! isset($parameter->id) || ! is_numeric($parameter->id)) {
            $parameter->id = $parameterModel->getInsertID();
        }

        return redirect()
            ->to($this->adminLink . $parameter->id)
            ->with(
                'message',
                lang('Bonfire.resourceSaved', ['Specification Parameter']),
            );
    }

    public function delete(int $parameterId)
    {
        if (! auth()->user()->can('items.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $parameterModel = model($this->modelPrefix . 'SpecificationParameterModel');
        $parameter = $parameterModel->find($parameterId);

        if ($parameter === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', ['Specification Parameter']),
                );
        }

        if (! $parameterModel->delete($parameter->id)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourceDeleted', ['Specification Parameter']),
            );
    }

    public function validateField(string $fieldName): string
    {
        $parameterModel = model($this->modelPrefix . 'SpecificationParameterModel');
        $validation = \Config\Services::validation();
        $validation->setRules(
            $parameterModel->getValidationRules(['only' => [$fieldName, 'id']]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }
}
