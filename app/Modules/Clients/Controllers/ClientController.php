<?php

namespace App\Modules\Clients\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\Clients\Entities\Client;
use Bonfire\Users\Models\UserModel;
use App\Modules\Regions\Models\RegionsModel;

//use CodeIgniter\Database\Exceptions\DataException;

class ClientController extends AdminController
{
    protected $clientFilter;
    protected $clientModel;
    protected $adminLink;
    protected $salesRepFirstName;
    protected $salesRepLastName;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Clients\Views\\';
    protected $modelPrefix = 'App\Modules\Clients\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->clientFilter = model($this->modelPrefix . 'ClientFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/customers/');
        $this->salesRepFirstName = 0;
        $this->salesRepLastName = 0;
    }

    public function list()
    {
        $itsMe = auth()->user()->can('clients.list') && auth()->id() > 0;
        $userId = auth()->id();

        $clientModel = model($this->modelPrefix . 'ClientModel');

        $users = new UserModel();

        $user = $users->find($userId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $user = $users->find($userId);

        $clients = $clientModel->where('user_id', $userId)->findAll();
        $salesRepFirstName = esc($user->first_name);
        $salesRepLastName = esc($user->last_name);

        if (!$user->inGroup('admin', 'superadmin') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        if ($user->inGroup('admin', 'superadmin')) {
            //$clientModel = model($this->modelPrefix . 'ClientModel');
            $client = $clientModel->findAll();
            $result = $users->where('id', 1)->first();
            $salesRepFirstName = 0;
            $salesRepLastName = 0;
        } else {
            $client = $clientModel->where('user_id', $userId)->findAll();
            $salesRepFirstName = esc($user->first_name);
            $salesRepLastName = esc($user->last_name);
        }

        // will need to replace next with
        $this->clientFilter->filter($this->request->getPost('filters'));

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';

        return $this->render($view, [
            'client' => $client,
            'salesRepFirstName' => $salesRepFirstName,
            'salesRepLastName ' => $salesRepLastName,
            'groups' => $groups,
            'itsMe' => $itsMe,
        ]);
    }

    /**
     * Display the "new client" form.
     */
    public function create()
    {
        if (!auth()->user()->can('clients.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $clientModel = model($this->modelPrefix . 'ClientModel');
        $client = new Client();

        $regionsModel = new RegionsModel();
        $regions = $regionsModel->orderBy('title', 'asc')->findAll();

        //dd($client->id);
        // TODO: transfer this to templates / views and make automatic
        // $viewMeta = service('viewMeta');
        // $viewMeta->setTitle('Sukurti puslapį' . ' | ' . setting('Site.siteName'));

        $this->getTinyMCE();

        return $this->render($this->viewPrefix . 'form', [
            'client' => $client,
            'regions' => $regions,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Display the Edit form for a single item.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(int $clientId)
    {
        $currentUserId = intval(auth()->id());        

        if (!auth()->user()->can('clients.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $clientModel = model($this->modelPrefix . 'ClientModel');      

        $users = new UserModel();
        $regionsModel = new RegionsModel();
        $regions = $regionsModel->orderBy('title', 'asc')->findAll();

        $client = $clientModel->withDeleted()->find($clientId);       
               

        


        if ($client === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Clients.client')]),
                );
        }

        $user = $users->find($currentUserId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe = (auth()->user()->can('clients.edit')) && intval($client->user_id) === $currentUserId;



        if (!$user->inGroup('admin', 'superadmin') && ! $itsMe) {
        return redirect()
        ->to(ADMIN_AREA)
        ->with('error', lang('Bonfire.notAuthorized'));
        }

        $this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'client' => $client,
            'regions' => $regions,
            
            
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Creates new or saves an edited a client.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $clientId = $this->request->getPost('id');
        $title = $this->request->getPost('title');
        $title = trim($title);
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($clientId ?: 'new');

        if (!auth()->user()->can('clients.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $clientModel = model($this->modelPrefix . 'ClientModel');

        $client =
            $clientId !== null ? $clientModel->find($clientId) : new Client();

        /**
         * if there is a salesrep id (so we run an update operation)
         * but such item is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($client === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Clients.client')]),
                );
        }

        $client->fill($this->request->getPost());

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(
            array_merge(
                $clientModel->validationRules,
                $client->validationRules('meta'),
            ),
        );

        //$clientModel->checkRules();

        /** attempt validate */
        if (!$validation->run($client->toArray())) {
            //dd($validation->getErrors());
            // return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
            //$getErrorsMessages = $validation->getErrors();

            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }

        /** do the saving */
        if (
            $client->hasChanged('user_id') ||
            $client->hasChanged('region_id') ||
            $client->hasChanged('title') ||
            $client->hasChanged('tin') ||
            $client->hasChanged('vat') ||
            $client->hasChanged('gender') ||
            $client->hasChanged('address') ||
            $client->hasChanged('city') ||
            $client->hasChanged('sub_city') ||
            $client->hasChanged('place') ||
            $client->hasChanged('wereda') ||
            $client->hasChanged('kebele') ||
            $client->hasChanged('house_number') ||
            $client->hasChanged('web') ||
            $client->hasChanged('contact_person') ||
            $client->hasChanged('position') ||
            $client->hasChanged('primary_email') ||
            $client->hasChanged('secondary_email') ||
            $client->hasChanged('notes')
        ) {

            if ($clientId > 0) {
                $countTitle = $clientModel->checkDuplicate('title', $title, $clientId);
            } else {
                $countTitle = $clientModel->checkDuplicate('title', $title);
            }

            if ($countTitle === 0) {
                $clientModel->save($client);
                
            } else {
                echo alert('danger', lang('Clients.titleAlreadyExists'));
                exit();
            }

            //$clientModel->save($client);
        }

        if (!isset($client->id) || !is_numeric($client->id)) {
            $client->id = $clientModel->getInsertID();
        }

        $client->syncMeta($this->request->getPost('meta') ?? []);

        /* return redirect()->to($this->adminLink . $client->id)->with('message', lang('Bonfire.resourceSaved', [lang('Clients.client')]) ); */

        $getMessages = lang('Bonfire.resourceSaved', [lang('Clients.client')]);
        echo alert('primary', $getMessages);

       
        exit();
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $clientId)
    {
        if (!auth()->user()->can('clients.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $clientModel = model($this->modelPrefix . 'ClientModel');
        /** @var User|null $user */
        $client = $clientModel->find($clientId);

        if ($client === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Clients.item')]),
                );
        }

        if (!$clientModel->delete($client->id)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourceDeleted', [lang('Clients.item')]),
            );
    }

    /**
     * Deletes multiple salesrep from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('clients.delete')) {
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
                        lang('Clients.salesrep'),
                    ]),
                );
        }
        $ids = array_keys($ids);

        $clientModel = model($this->modelPrefix . 'ClientModel');

        if (!$clientModel->delete($ids)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourcesDeleted', [lang('Clients.salesrep')]),
            );
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $clientModel = model($this->modelPrefix . 'ClientModel');
        $validation = \Config\Services::validation();
        $validation->setRules(
            $clientModel->getValidationRules(['only' => [$fieldName, 'id']]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    // deal with item slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $clientModel = model($this->modelPrefix . 'ClientModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $clientModel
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

    private function getTinyMCE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src' =>
                'https://cdn.tiny.cloud/1/' .
                config('Clients')->tinymceApiKey .
                '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Clients\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }

    /**
     * Creates new or saves an edited a client.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function saveAjax()
    {
        $clientId = $this->request->getPost('id');
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($clientId ?: 'new');

        if (!auth()->user()->can('clients.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $clientModel = model($this->modelPrefix . 'ClientModel');

        $client =
            $clientId !== null ? $clientModel->find($clientId) : new Client();

        /**
         * if there is a salesrep id (so we run an update operation)
         * but such item is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($client === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Clients.client')]),
                );
        }

        $client->fill($this->request->getPost());

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(
            array_merge(
                $clientModel->validationRules,
                $client->validationRules('meta'),
            ),
        );

        //$clientModel->checkRules();

        /** attempt validate */
        if (!$validation->run($client->toArray())) {
            //dd($validation->getErrors());
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if (
            $client->hasChanged('user_id') ||
            $client->hasChanged('region_id') ||
            $client->hasChanged('title') ||
            $client->hasChanged('tin') ||
            $client->hasChanged('vat') ||
            $client->hasChanged('gender') ||
            $client->hasChanged('address') ||
            $client->hasChanged('city') ||
            $client->hasChanged('sub_city') ||
            $client->hasChanged('place') ||
            $client->hasChanged('wereda') ||
            $client->hasChanged('kebele') ||
            $client->hasChanged('house_number') ||
            $client->hasChanged('web') ||
            $client->hasChanged('contact_person') ||
            $client->hasChanged('position') ||
            $client->hasChanged('primary_email') ||
            $client->hasChanged('secondary_email') ||
            $client->hasChanged('notes')
        ) {


            if ($itemId > 0) {
                $countCode = $itemModel->checkDuplicate('code', $code, $itemId);
            } else {
                $countCode = $itemModel->checkDuplicate('code', $code);
            }


            $clientModel->save($client);
        }

        if (!isset($client->id) || !is_numeric($client->id)) {
            $client->id = $clientModel->getInsertID();
        }

        $client->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()
            ->to($this->adminLink . $client->id)
            ->with(
                'message',
                lang('Bonfire.resourceSaved', [lang('Clients.client')]),
            );
    }
}
