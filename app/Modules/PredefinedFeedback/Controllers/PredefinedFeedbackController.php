<?php

namespace App\Modules\PredefinedFeedback\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\PredefinedFeedback\Entities\PredefinedFeedback;

//use CodeIgniter\Database\Exceptions\DataException;

class PredefinedFeedbackController extends AdminController
{
    protected $predefinedFeedbackFilter;
    protected $predefinedFeedbackModel;
    protected $adminLink;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\PredefinedFeedback\Views\\';
    protected $modelPrefix = 'App\Modules\PredefinedFeedback\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->predefinedFeedbackFilter = model(
            $this->modelPrefix . 'PredefinedFeedbackFilter',
        );
        $this->adminLink = site_url(
            ADMIN_AREA . '/settings/predefined-feedback/',
        );
    }

    public function list()
    {
        if (!auth()->user()->can('predefinedfeedback.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $predefinedFeedbackModel = model(
            $this->modelPrefix . 'PredefinedFeedbackModel',
        );

        $predefinedfeedback = $predefinedFeedbackModel->findAll();

        // will need to replace next with
        $this->predefinedFeedbackFilter->filter(
            $this->request->getPost('filters'),
        );

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';

        return $this->render($view, [
            
            'predefinedfeedback' => $predefinedfeedback,
        ]);




    }

    /**
     * Display the "new item" form.
     */
    public function create()
    {
        if (!auth()->user()->can('predefinedfeedback.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $predefinedFeedbackModel = model(
            $this->modelPrefix . 'PredefinedFeedbackModel',
        );
        $feedback = new PredefinedFeedback();

        return $this->render($this->viewPrefix . 'form', [
            'feedback' => $feedback,
            'adminLink' => $this->adminLink,
            'predefinedFeedbackCategories' =>
                $predefinedFeedbackModel->predefinedFeedbackCategories,
            'feedbackActive' => $predefinedFeedbackModel->feedbackActive,
            'feedbackEvent' => $predefinedFeedbackModel->feedbackEvent,
        ]);
    }

    /**
     * Display the Edit form for a single item.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(int $predefinedFeedbackId)
    {
        if (!auth()->user()->can('predefinedfeedback.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $predefinedFeedbackModel = model(
            $this->modelPrefix . 'PredefinedFeedbackModel',
        );

        $feedback = $predefinedFeedbackModel
            ->withDeleted()
            ->find($predefinedFeedbackId);

        if ($feedback === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('PredefinedFeedback.predefinedFeedback'),
                    ]),
                );
        }

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'feedback' => $feedback,
            'adminLink' => $this->adminLink,
            'predefinedFeedbackCategories' =>
                $predefinedFeedbackModel->predefinedFeedbackCategories,
            'feedbackActive' => $predefinedFeedbackModel->feedbackActive,
            'feedbackEvent' => $predefinedFeedbackModel->feedbackEvent,
        ]);
    }

    /**
     * Creates new or saves an edited a predefinedFeedback.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $predefinedFeedbackId = $this->request->getPost('id');
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($predefinedFeedbackId ?: 'new');

        if (!auth()->user()->can('predefinedfeedback.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $predefinedFeedbackModel = model(
            $this->modelPrefix . 'PredefinedFeedbackModel',
        );

        $feedback =
            $predefinedFeedbackId !== null
                ? $predefinedFeedbackModel->find($predefinedFeedbackId)
                : new PredefinedFeedback();

        /**
         * if there is a salesrep id (so we run an update operation)
         * but such item is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($feedback === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('PredefinedFeedback.predefinedFeedback'),
                    ]),
                );
        }

        $feedback->fill($this->request->getPost());

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(
            array_merge(
                $predefinedFeedbackModel->validationRules,
                $feedback->validationRules('meta'),
            ),
        );

        //$predefinedFeedbackModel->checkRules();

        /** attempt validate */
        if (!$validation->run($feedback->toArray())) {
            //dd($validation->getErrors());
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if (
            $feedback->hasChanged('event') ||
            $feedback->hasChanged('category') ||
            $feedback->hasChanged('feedback_text') ||
            $feedback->hasChanged('active') ||
            $feedback->hasChanged('position')
        ) {
            $predefinedFeedbackModel->save($feedback);
        }

        if (!isset($feedback->id) || !is_numeric($feedback->id)) {
            $feedback->id = $predefinedFeedbackModel->getInsertID();
        }

        $feedback->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()
            ->to($this->adminLink . $feedback->id)
            ->with(
                'message',
                lang('Bonfire.resourceSaved', [
                    lang('PredefinedFeedback.predefinedFeedback'),
                ]),
            );
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $predefinedFeedbackId)
    {
        if (!auth()->user()->can('predefinedfeedback.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $predefinedFeedbackModel = model(
            $this->modelPrefix . 'PredefinedFeedbackModel',
        );
        /** @var User|null $user */
        $predefinedFeedback = $predefinedFeedbackModel->find(
            $predefinedFeedbackId,
        );

        if ($predefinedFeedback === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('PredefinedFeedback.item'),
                    ]),
                );
        }

        if (!$predefinedFeedbackModel->delete($predefinedFeedback->id)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourceDeleted', [
                    lang('PredefinedFeedback.item'),
                ]),
            );
    }

    /**
     * Deletes multiple salesrep from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('predefinedfeedback.delete')) {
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
                        lang('PredefinedFeedback.salesrep'),
                    ]),
                );
        }
        $ids = array_keys($ids);

        $predefinedFeedbackModel = model(
            $this->modelPrefix . 'PredefinedFeedbackModel',
        );

        if (!$predefinedFeedbackModel->delete($ids)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourcesDeleted', [
                    lang('PredefinedFeedback.salesrep'),
                ]),
            );
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $predefinedFeedbackModel = model(
            $this->modelPrefix . 'PredefinedFeedbackModel',
        );
        $validation = \Config\Services::validation();
        $validation->setRules(
            $predefinedFeedbackModel->getValidationRules([
                'only' => [$fieldName, 'id'],
            ]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    // deal with item slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $predefinedFeedbackModel = model(
                $this->modelPrefix . 'PredefinedFeedbackModel',
            );
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $predefinedFeedbackModel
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
}
