<?php

namespace App\Modules\Documents\Controllers;

use Bonfire\Core\AdminController;
use App\Modules\Documents\Models\DocumentTypeModel;
use App\Services\DocumentsSettingsService;

class DocumentsSettingsController extends AdminController
{
    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\\Modules\\Documents\\Views\\';

    /** @var DocumentTypeModel */
    protected $documentTypeModel;

    /** @var DocumentsSettingsService */
    protected $settingsService;

    public function __construct()
    {

        $this->documentTypeModel = new DocumentTypeModel();
        $this->settingsService   = new DocumentsSettingsService();
    }

    public function index()
    {
        if (! auth()->user()->can('admin.settings')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $documentTypes     = $this->documentTypeModel->findAll();
        $documentsSettings = $this->settingsService->getSettings();

        return $this->render($this->viewPrefix . 'settings_documents', [
            'documentTypes'    => $documentTypes,
            'isUsedOnProforma' => $documentsSettings['is_used_on_proforma'] ?? [],
        ]);
    }

    public function save()
    {
        if (! auth()->user()->can('admin.settings')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $selected = $this->request->getPost('is_used_on_proforma');

        $this->settingsService->saveSettings([
            'is_used_on_proforma' => $selected,
        ]);

        return redirect()->back()->with('message', lang('Bonfire.resourcesSaved', ['settings']));
    }
}
