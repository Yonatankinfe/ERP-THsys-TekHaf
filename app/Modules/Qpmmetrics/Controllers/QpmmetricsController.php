<?php

namespace App\Modules\Qpmmetrics\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\Qpmmetrics\Entities\Qpmmetric;
use App\Modules\Qpmmetrics\Models\QpmmetricsModel;
use App\Modules\Qpmmetrics\Models\QpmmeasurementsModel;

//use CodeIgniter\Database\Exceptions\DataException;

class QpmmetricsController extends AdminController
{
    protected $qpmmetricsFilter;
    protected $qpmmetricsModel;
    protected $adminLink;
    public $now;
    public $today;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Qpmmetrics\Views\\';
    protected $modelPrefix = 'App\Modules\Qpmmetrics\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->pagesFilter = model($this->modelPrefix . 'QpmmetricsFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/qpmmetrics/');
        $this->now = date('Y-m-d H:i:s');
        $this->today = date('Y-m-d');
    }

    public function list()
    {
        if (!auth()->user()->can('qpmmetrics.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // will need to replace next with
        $this->pagesFilter->filter($this->request->getPost('filters'));

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';

        return $this->render($view, [
            'headers' => [
                //'id'            => lang('Qpmmetrics.id'),
                'period' => lang('Qpmmetrics.period'),
                'month' => lang('Qpmmetrics.month'),
                'year' => lang('Qpmmetrics.year'),
                'updated_at' => lang('Qpmmetrics.updated'),
            ],
            'showSelectAll' => true,
            'qpmmetrics' => $this->pagesFilter->paginate(
                setting('Site.perPage'),
            ),
            'pager' => $this->pagesFilter->pager,
        ]);
    }

    /**
     * Display the "new qpmmetric" form.
     */
    public function create()
    {
        if (!auth()->user()->can('qpmmetrics.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $qpmmetricsModel = model($this->modelPrefix . 'QpmmetricsModel');
        $qpmmetric = new Qpmmetric();
        //dd($qpmmetric->id);
        // TODO: transfer this to templates / views and make automatic
        // $viewMeta = service('viewMeta');
        // $viewMeta->setTitle('Sukurti puslapį' . ' | ' . setting('Site.siteName'));

        $this->getTinyMCE();

        return $this->render($this->viewPrefix . 'form', [
            'qpmmetric' => $qpmmetric,
            'adminLink' => $this->adminLink,
            // 'qpmmetricCategories' => $qpmmetricsModel->qpmmetricCategories,
        ]);
    }

    /**
     * Display the Show form for a single qpmmetric.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show(int $qpmmetricId)
    {
        if (!auth()->user()->can('qpmmetrics.list')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $qpmmetricsModel = model($this->modelPrefix . 'QpmmetricsModel');
        // qpm_measurements
        $qpmmeasurementsModel = model(
            $this->modelPrefix . 'QpmmeasurementsModel',
        );

        $qpmmetric = $qpmmetricsModel->withDeleted()->find($qpmmetricId);
        $qpmmetricmeasurements = $qpmmeasurementsModel
            ->withDeleted()
            ->getMeasurementsByMetricId($qpmmetricId);
        $departmentAveragePerformanceByItems = $qpmmeasurementsModel->getDepartmentAveragePerformanceByItem(
            $qpmmetricId,
        );

        $totalAverageScoreByDepartment = $qpmmeasurementsModel->getTotalAverageScoreByDepartment(
            $qpmmetricId,
        );

        if ($qpmmetric === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Qpmmetrics.qpmmetric'),
                    ]),
                );
        }

        //$this->getTinyMCE();

        helper('form');
        
        return $this->render($this->viewPrefix . 'show', [
            'qpmmetric' => $qpmmetric,
            'adminLink' => $this->adminLink,
            'qpmmetricCategories' => $qpmmetricsModel->qpmmetricCategories,
            'qpmmetricmeasurements' => $qpmmetricmeasurements,
            'departmentAveragePerformanceByItems' => $departmentAveragePerformanceByItems,
            'totalAverageScoreByDepartment' => $totalAverageScoreByDepartment,
        ]);
    }

    /**
     * Display the Edit form for a single qpmmetric.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(int $qpmmetricId)
    {
        if (!auth()->user()->can('users.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $qpmmetricsModel = model($this->modelPrefix . 'QpmmetricsModel');

        $qpmmetric = $qpmmetricsModel->withDeleted()->find($qpmmetricId);
        if ($qpmmetric === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Qpmmetrics.qpmmetric'),
                    ]),
                );
        }

        $this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'qpmmetric' => $qpmmetric,
            'adminLink' => $this->adminLink,
            'qpmmetricCategories' => $qpmmetricsModel->qpmmetricCategories,
        ]);
    }

    /**
     * Creates new or saves an edited a qpmmetric.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $qpmmetricId = $this->request->getPost('id');
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($qpmmetricId ?: 'new');

        if (!auth()->user()->can('qpmmetrics.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $qpmmetricsModel = model($this->modelPrefix . 'QpmmetricsModel');

        $qpmmetric =
            $qpmmetricId !== null
                ? $qpmmetricsModel->find($qpmmetricId)
                : new Qpmmetric();

        /**
         * if there is a qpmmetric id (so we run an update operation)
         * but such qpmmetric is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($qpmmetric === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Qpmmetrics.qpmmetric'),
                    ]),
                );
        }

        /** set the post values to the object */
        // foreach ($this->request->getPost() as $key => $value) {
        //     $qpmmetric->$key = $value;
        // }
        $qpmmetric->fill($this->request->getPost());

        /** update slug if needed; should this go into entity? */
        // $qpmmetric->slug = $this->updateSlug($qpmmetric->slug, $qpmmetric->title, ($qpmmetric->id ?? null));
        // $qpmmetric->excerpt = mb_substr(strip_tags($qpmmetric->description), 0, 100) . '...';

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(
            array_merge(
                $qpmmetricsModel->validationRules,
                $qpmmetric->validationRules('meta'),
            ),
        );

        //$qpmmetricsModel->checkRules();

        /** attempt validate */
        if (!$validation->run($qpmmetric->toArray())) {
            //dd($validation->getErrors());
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if (
            $qpmmetric->hasChanged('period') ||
            $qpmmetric->hasChanged('slug') ||
            $qpmmetric->hasChanged('month') ||
            $qpmmetric->hasChanged('year')
        ) {
            $qpmmetricsModel->save($qpmmetric);
        }

        if (!isset($qpmmetric->id) || !is_numeric($qpmmetric->id)) {
            $qpmmetric->id = $qpmmetricsModel->getInsertID();
        }

        $qpmmetric->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()
            ->to($this->adminLink . $qpmmetric->id)
            ->with(
                'message',
                lang('Bonfire.resourceSaved', [lang('Qpmmetrics.qpmmetric')]),
            );
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $qpmmetricId)
    {
        if (!auth()->user()->can('qpmmetrics.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $qpmmetricsModel = model($this->modelPrefix . 'QpmmetricsModel');
        /** @var User|null $user */
        $qpmmetric = $qpmmetricsModel->find($qpmmetricId);

        if ($qpmmetric === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Qpmmetrics.qpmmetric'),
                    ]),
                );
        }

        if (!$qpmmetricsModel->delete($qpmmetric->id)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourceDeleted', [lang('Qpmmetrics.qpmmetric')]),
            );
    }

    /**
     * Deletes multiple qpmmetrics from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('qpmmetrics.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourcesNotSelected', [
                        lang('Qpmmetrics.qpmmetrics'),
                    ]),
                );
        }
        $ids = array_keys($ids);

        $qpmmetricsModel = model($this->modelPrefix . 'QpmmetricsModel');

        if (!$qpmmetricsModel->delete($ids)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourcesDeleted', [
                    lang('Qpmmetrics.qpmmetrics'),
                ]),
            );
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $qpmmetricsModel = model($this->modelPrefix . 'QpmmetricsModel');
        $validation = \Config\Services::validation();
        $validation->setRules(
            $qpmmetricsModel->getValidationRules([
                'only' => [$fieldName, 'id'],
            ]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    // deal with qpmmetric slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $qpmmetricsModel = model($this->modelPrefix . 'QpmmetricsModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $qpmmetricsModel
                ->asArray()
                ->select('slug')
                ->like('slug', $slug, 'after')
                ->where('id !=', $pgId)
                ->findAll();
            $flatList = $this->flattenArray($list, 'slug');
            // TODO: rewrite with text helper increment_string('file-4') function ?
            if (in_array($slug, $flatList)) {
                $i++;
                while (in_array($slug . $sep . $i, $flatList)) {
                    $i++;
                }
            }

            return $i > 0 ? $slug . $sep . $i : $slug;
        }
        return $inputSlug;
    }

    private function flattenArray($array, $key)
    {
        $result = [];
        foreach ($array as $subarray) {
            $result[] = $subarray[$key];
        }
        return $result;
    }

    /**
     
     *
     * @return RedirectResponse|string
     */
    public function measurements(int $metricId)
    {
        if (!auth()->user()->can('qpmmeasurements.create')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $metricsModel = model($this->modelPrefix . 'QpmmetricsModel');

        $metric = $metricsModel->withDeleted()->find($metricId);
        if ($metric === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Qpmmetrics.metricMeasurement'),
                    ]),
                );
        }

        $permissions = setting('AuthGroups.permissions');
        if (is_array($permissions)) {
            ksort($permissions);
        }

        $DepartmentsModel = model('DepartmentsModel');
        $departments = $DepartmentsModel->getDepartments();

        $itemsModel = model('QpmitemsModel');
        $items = $itemsModel->getQpmItems();

        return $this->render($this->viewPrefix . 'measurements', [
            'metric' => $metric,
            'adminLink' => $this->adminLink,
            'departments' => $departments,
            'items' => $items,
        ]);
    }

    /**
     * Updates the measurements for a single metric.
     *
     * @return RedirectResponse
     */
    public function saveMeasurements(int $metricId)
    {
        if (!auth()->user()->can('qpmmeasurements.create')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $metricId = $this->request->getPost('qpm_metric_id');
        $departmentId = $this->request->getPost('department_id');
        $userId = $this->request->getPost('userId');

        $metricModel = model($this->modelPrefix . 'QpmmetricsModel');
        $measurementModel = model($this->modelPrefix . 'QpmmeasurementsModel');

        $metric =
            $metricId !== null ? $metricModel->find($metricId) : new Metric();

        if ($metricId === null) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.resourceNotFound', ['metric']));
        }

        $i = 0;
        $j = 1;
        $countMeasurement = 0;

        $itemId = $this->request->getPost('item_id');
        $title = $this->request->getPost('title');
        $measurementUnit = $this->request->getPost('measurement_unit');
        $targetValue = $this->request->getPost('target_value');
        $actualValue = $this->request->getPost('actual_value');

        $max = count($itemId);

        for ($count = 0; $count < $max; $count++) {
            $data = [
                'qpm_metric_id' => $metricId,
                'user_id' => $userId,
                'department_id' => $departmentId,
                'measurement_date' => $this->today,
                'qpm_item_id' => $itemId[$count],
                'title' => $title[$count],
                'measurement_unit' => $measurementUnit[$count],
                'target_value' => $targetValue[$count],
                'actual_value' => $actualValue[$count],
                'created_at' => $this->now,
                'updated_at' => $this->now,
            ];

            $countMeasurement = $measurementModel->countMeasurement(
                $metricId,
                $itemId[$count],
                $departmentId,
                $userId,
            );

            if ($actualValue[$count] > $targetValue[$count]) {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'The actual value cannot exceed the target value.',
                    );
            }

            if ($countMeasurement == 0) {
                $measurementModel->saveMeasurements($data);
            }
        }

        return redirect()
            ->back()
            ->with('message', lang('Bonfire.resourceSaved', ['measurements']));
    }

    /**
     * Validation for any field
     */
    public function validateMeasurementField(string $fieldName): string
    {
        $measurementsModel = model($this->modelPrefix . 'QpmmeasurementsModel');
        $validation = \Config\Services::validation();
        $validation->setRules(
            $measurementsModel->getValidationRules([
                'only' => [$fieldName, 'id'],
            ]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    private function getTinyMCE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src' =>
                'https://cdn.tiny.cloud/1/' .
                config('Qpmmetrics')->tinymceApiKey .
                '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Qpmmetrics\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/description',
        ]);
        $viewMeta->addRawScript($script);
    }
}
