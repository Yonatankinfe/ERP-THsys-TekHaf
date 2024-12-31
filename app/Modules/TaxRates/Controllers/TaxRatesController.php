<?php

namespace App\Modules\TaxRates\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\TaxRates\Entities\TaxRate;


class TaxRatesController extends AdminController
{
    protected $taxRatesFilter;
    protected $taxRatesModel;
    protected $adminLink;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\TaxRates\Views\\';
    protected $modelPrefix = 'App\Modules\TaxRates\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->taxRatesFilter = model($this->modelPrefix . 'TaxRatesFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/settings/tax-rates/');
    }

    public function list()
    {
        if (!auth()->user()->can('taxrates.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // will need to replace next with
        $this->taxRatesFilter->filter($this->request->getGet('filters'));

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';

        return $this->render($view, [
            'headers' => [
                'id' => lang('TaxRates.id'),
                'title' => lang('TaxRates.title'),
                'rate' => lang('TaxRates.rate'),
                'updated_at' => lang('TaxRates.updated'),
            ],
            'showSelectAll' => true,
            'taxrates' => $this->taxRatesFilter->paginate(setting('Site.perPage')),
            'pager' => $this->taxRatesFilter->pager,
        ]);
    }

    /**
     * Display the "new tax rate" form.
     */
    public function create()
    {
        if (!auth()->user()->can('taxrates.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $taxRatesModel = model($this->modelPrefix . 'TaxRatesModel');
        $taxRate = new TaxRate();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'taxRate' => $taxRate,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Display the Edit form for a single tax rate.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(int $taxRateId)
    {
        if (!auth()->user()->can('taxrates.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $taxRatesModel = model($this->modelPrefix . 'TaxRatesModel');

        $taxRate = $taxRatesModel->withDeleted()->find($taxRateId);
        if ($taxRate === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('TaxRates.taxRate'),
                    ]),
                );
        }

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'taxRate' => $taxRate,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Creates new or saves an edited a tax rate.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $taxRateId = $this->request->getPost('id');
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($taxRateId ?: 'new');

        if (!auth()->user()->can('taxrates.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $taxRatesModel = model($this->modelPrefix . 'TaxRatesModel');

        $taxRate =
            $taxRateId !== null
                ? $taxRatesModel->find($taxRateId)
                : new TaxRate();

        /**
         * if there is a tax rate id (so we run an update operation)
         * but such tax rate is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($taxRate === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('TaxRates.taxRate'),
                    ]),
                );
        }

        /** set the post values to the object */
        // foreach ($this->request->getPost() as $key => $value) {
        //     $taxRate->$key = $value;
        // }
        $taxRate->fill($this->request->getPost());

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(
            array_merge(
                $taxRatesModel->validationRules,
                $taxRate->validationRules('meta'),
            ),
        );

        /** attempt validate */
        if (!$validation->run($taxRate->toArray())) {
            //dd($validation->getErrors());
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if (
            $taxRate->hasChanged('title') ||
            $taxRate->hasChanged('rate') ||
            $taxRate->hasChanged('notes')
        ) {
            $taxRatesModel->save($taxRate);
        }

        if (!isset($taxRate->id) || !is_numeric($taxRate->id)) {
            $taxRate->id = $taxRatesModel->getInsertID();
        }

        $taxRate->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()
            ->to($this->adminLink . $taxRate->id)
            ->with(
                'message',
                lang('Bonfire.resourceSaved', [lang('TaxRates.taxRate')]),
            );
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $taxRatesModel = model($this->modelPrefix . 'TaxRatesModel');
        $validation = \Config\Services::validation();
        $validation->setRules(
            $taxRatesModel->getValidationRules(['only' => [$fieldName, 'id']]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }
}
