<?php

namespace App\Modules\Clients\Controllers;

use App\Modules\Clients\Config\Constants;
use App\Modules\Clients\Services\ClientService;
use App\Modules\Clients\Services\ClientPermissionService;
use App\Modules\Clients\Services\DTO\ServiceResult;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class ClientController extends AdminController
{
    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Clients\Views\\';

    private ClientService $service;
    private ClientPermissionService $permissions;
    private string $adminLink;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        
        $this->service = service('clientService');
        $this->permissions = service('clientPermissions');
        $this->adminLink = site_url(ADMIN_AREA . '/customers/');
    }

    protected function initialize()
    {
        if ($this->request->hasHeader('HX-Request')) {
            service('toolbar')->disable();
        }
    }

    public function list()
    {
        if (! $this->permissions->canList()) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        return $this->render($this->viewPrefix . 'list', [
            'adminLink' => $this->adminLink,
        ]);
    }

    public function create()
    {
        if (! $this->permissions->canCreate()) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        return $this->render(
            $this->viewPrefix . 'clients/form',
            $this->service->buildCreateFormData() + ['adminLink' => $this->adminLink]
        );
    }

    public function show($hashId)
    {
        $data = $this->service->buildDetailViewData($hashId);
        
        if ($data === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Clients.client')]));
        }

        helper('form');
        return $this->render($this->viewPrefix . 'clients/show', $data + ['adminLink' => $this->adminLink]);
    }

    public function edit($hashId)
    {
        if (! $this->permissions->canEdit()) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $data = $this->service->buildEditFormData($hashId);
        
        if ($data === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Clients.client')]));
        }

        helper('form');
        return $this->render($this->viewPrefix . 'clients/form', $data + ['adminLink' => $this->adminLink]);
    }

    public function save()
    {
        $clientHashId = $this->request->getPost('hash_id');
        $currentUrl = $this->adminLink . 'edit/' . ($clientHashId ?: 'new');

        if (! $this->permissions->canEdit()) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $result = $this->service->save($this->request->getPost());

        if (! $result->success) {
            if ($result->errors) {
                foreach ($result->errors as $message) {
                    echo alert('danger', $message);
                }
                exit();
            }
            
            return redirect()->to($currentUrl)->withInput()->with('error', $result->message);
        }

        session()->setFlashdata('primary', $result->message);

        return $this->response
            ->setHeader('HX-Redirect', $this->adminLink . 'show/' . $result->data['hash_id'])
            ->setStatusCode(200);
    }

    public function delete(int $clientId)
    {
        if (! $this->permissions->canDelete()) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $result = $this->service->delete($clientId);

        if (! $result->success) {
            return redirect()->back()->with('error', $result->message);
        }

        return redirect()->back()->with('message', $result->message);
    }

    public function deleteBatch()
    {
        if (! $this->permissions->canDelete()) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');
        $ids = $ids ? array_keys($ids) : [];

        $result = $this->service->deleteBatch($ids);

        if (! $result->success) {
            return redirect()->back()->with('error', $result->message);
        }

        return redirect()->back()->with('message', $result->message);
    }

    public function validateField(string $fieldName): string
    {
        $clientModel = model('App\Modules\Clients\Models\ClientModel');
        $validation = \Config\Services::validation();
        $validation->setRules(
            $clientModel->getValidationRules(['only' => [$fieldName, 'id']])
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    public function newInterest($hashId)
    {
        if (! $this->permissions->canEdit()) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $data = $this->service->buildInterestFormData($hashId);

        if ($data === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Clients.client')]));
        }

        return $this->render($this->viewPrefix . 'interest_follow_up/form', $data + ['adminLink' => $this->adminLink]);
    }

    public function saveInterest()
    {
        if (! $this->permissions->canEdit()) {
            echo alert('danger', lang('Bonfire.notAuthorized'));
            exit();
        }

        $validation = \Config\Services::validation();
        $rules = [
            'item_id' => ['label' => 'Item code', 'rules' => 'required'],
            'interest_level' => ['label' => 'Interest level', 'rules' => 'required'],
            'quantity' => ['label' => 'Interest quantity', 'rules' => 'required|numeric'],
            'notes' => ['label' => 'Remark', 'rules' => 'permit_empty|min_length[3]'],
        ];

        if (! $this->validate($rules)) {
            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }

        $result = $this->service->saveInterest($this->request->getPost());

        if (! $result->success) {
            echo alert('danger', $result->message);
            exit();
        }

        echo alert('primary', $result->message);

        // Reset Form OOB
        echo '<textarea hx-swap-oob="true" name="notes" id="notes" class="form-control" rows="3" placeholder="Remarks"></textarea>';
        echo '<select hx-swap-oob="true" class="form-select" id="quantity" name="quantity" required>
            <option value="">Select interest quantity</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            <option value="10">10</option>
            </select>';
        echo '<select hx-swap-oob="true" class="form-select" id="interest_level" name="interest_level" required>
            <option value="">Select interest</option>
            <option value="0">No interest</option>
            <option value="1">Low interest</option>
            <option value="2">Medium interest</option>
            <option value="3">High interest</option>
            </select>';
        echo '<input type="submit" hx-swap-oob="true" class="btn btn-primary px-4 rounded-pill" id="btnSave" name="btnSave" value="Save">';
        exit();
    }

    public function newStatusFollowUp($hashId)
    {
        if (! $this->permissions->canEdit()) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $data = $this->service->buildStatusFollowUpFormData($hashId);

        if ($data === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Clients.client')]));
        }

        helper('form');
        return $this->render($this->viewPrefix . 'status_follow_up/form', $data + ['adminLink' => $this->adminLink]);
    }

    public function saveStatusFollowUp()
    {
        if (! $this->permissions->canEdit()) {
            echo alert('danger', lang('Bonfire.notAuthorized'));
            exit();
        }

        $validation = \Config\Services::validation();
        $rules = [
            'feedback_id' => ['label' => 'Predefined feedback', 'rules' => 'required'],
            'status' => ['label' => 'Status', 'rules' => 'required'],
            'priority' => ['label' => 'Priority', 'rules' => 'required'],
            'next_follow_up_date' => ['label' => 'Next follow-up date', 'rules' => 'required'],
            'notes' => ['label' => 'Remarks', 'rules' => 'permit_empty|min_length[3]'],
        ];

        if (! $this->validate($rules)) {
            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }

        $result = $this->service->saveStatusFollowUp($this->request->getPost());

        echo alert('primary', $result->message);
        
        // Reset Form OOB
        echo '<select class="form-select" hx-swap-oob="true" id="priority" name="priority" required>
        <option value="">Select priority</option>
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
        </select>';
        echo '<input type="submit" hx-swap-oob="true" class="btn btn-primary px-4 rounded-pill" id="btnSave" name="btnSave" value="Save">';
        echo '<div hx-swap-oob="true" id="hx_response"></div>';
        exit();
    }

    public function allClients()
    {
        if (! $this->permissions->canList() && ! $this->permissions->isPrivilegedUser()) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $filters = $this->request->getGet('filters') ?? [];

        return $this->render(
            $this->viewPrefix . 'clients/_all_customers_list',
            $this->service->getListData($filters) + ['adminLink' => $this->adminLink]
        );
    }

    public function followedUpList()
    {
        $user = auth()->user();
        $itsMe = $this->permissions->canList() && auth()->id() > 0;

        if (! $itsMe && ! $user->inGroup(...Constants::FOLLOWED_VIEW_GROUPS)) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $filters = $this->request->getGet('filters');
        $filters = is_array($filters) ? $filters : [];

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'status_follow_up/_followed_up_list';

        return $this->render(
            $view,
            $this->service->getFollowedUpListData($filters) + ['adminLink' => $this->adminLink]
        );
    }

    public function unFollowedList()
    {
        $user = auth()->user();
        $itsMe = $this->permissions->canList() && auth()->id() > 0;

        if (! $itsMe && ! $user->inGroup(...Constants::UNFOLLOWED_ALL_ACCESS_GROUPS)) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $filters = $this->request->getGet('filters');
        $filters = is_array($filters) ? $filters : [];

        return $this->render(
            $this->viewPrefix . 'status_follow_up/_un_followed_list',
            $this->service->getUnFollowedListData($filters) + ['adminLink' => $this->adminLink]
        );
    }
}