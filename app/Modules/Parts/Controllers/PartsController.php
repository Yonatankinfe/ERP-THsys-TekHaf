<?php

namespace App\Modules\Parts\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\Parts\Entities\Part;


class PartsController extends AdminController
{
    protected $partsFilter;
    protected $partsModel;
    protected $adminLink;

    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Parts\Views\\';
    protected $modelPrefix = 'App\Modules\Parts\Models\\';


    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->partsFilter = model($this->modelPrefix . 'PartsFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/parts/');
    }


    //
    public function list()
    {

        if (!auth()->user()->can('parts.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        // will need to replace next with
        //$this->partsFilter->filter($this->request->getGet('filters'));
        $partsModel = model($this->modelPrefix . 'PartsModel');
        $parts = $partsModel->findAll();

       $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';


        return $this->render($view, [
            
            'parts'         => $parts,
            
        ]);
    }


    /**
     * Display the "new part" form.
     */
    public function create()
    {
        if (!auth()->user()->can('parts.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $partsModel = model($this->modelPrefix . 'PartsModel');
        $part       = new Part();
       
        $this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'part' => $part,
            'adminLink' => $this->adminLink,
            
        ]);
    }

    /**
     * Display the Edit form for a single part.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(int $partId)
    {
        if (!auth()->user()->can('parts.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $partsModel = model($this->modelPrefix . 'PartsModel');

        $part = $partsModel->withDeleted()->find($partId);
        if ($part === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Parts.part')]));
        }

        $this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'part'   => $part,
            'adminLink' => $this->adminLink,
            
        ]);
    }



    /**
     * Display the show form for a single part.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show(int $partId)
    {
        if (!auth()->user()->can('parts.view')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $partsModel = model($this->modelPrefix . 'PartsModel');

        $part = $partsModel->withDeleted()->find($partId);
        if ($part === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Parts.part')]));
        }

        helper('form');
        return $this->render($this->viewPrefix . 'show', [
            'part'   => $part,
            'adminLink' => $this->adminLink,
            
        ]);
    }


    /**
     * Creates new or saves an edited a part.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $partId = $this->request->getPost('id');
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($partId ?: 'new');

        if (!auth()->user()->can('parts.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $partsModel = model($this->modelPrefix . 'PartsModel');

        $part = $partId !== null
            ? $partsModel->find($partId)
            : new Part();

        /**
         * if there is a part id (so we run an update operation)
         * but such part is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($part === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('Parts.part')]));
        }

        /** set the post values to the object */
        // foreach ($this->request->getPost() as $key => $value) {
        //     $part->$key = $value;
        // }
        $part->fill($this->request->getPost());

        /** update slug if needed; should this go into entity? */
        $part->slug = $this->updateSlug($part->slug, $part->part_number, ($part->id ?? null));
        //$part->description = mb_substr(strip_tags($part->description), 0, 100) . '...';

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(array_merge($partsModel->validationRules, $part->validationRules('meta')));

        //$partsModel->checkRules();

        /** attempt validate */
        if (! $validation->run($part->toArray())) {
            //dd($validation->getErrors());
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if ($part->hasChanged('part_number') || $part->hasChanged('slug') || $part->hasChanged('part_name') || $part->hasChanged('description') || $part->hasChanged('unit_price')) {
            $partsModel->save($part);
        }

        if (!isset($part->id) || !is_numeric(($part->id))) {
            $part->id = $partsModel->getInsertID();
        }

        $part->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink . $part->id)->with('message', lang('Bonfire.resourceSaved', [lang('Parts.part')]));
    }


   /**
     * Display the part activities for a single part.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function history(int $partId)
    {
        
        $partModel = model($this->modelPrefix . 'PartsModel');

        $history = $partModel->getPartUsedHistory($partId);
                                
        return $this->render($this->viewPrefix . '_history', [
            'history' => $history,
            'adminLink' => $this->adminLink,            
        ]);

    }


    /**
     * Display the "import" form.
     */
    public function createImport(): string
    {
        if (!auth()->user()->can('parts.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $partsModel = model($this->modelPrefix . 'PartsModel');
              
        //helper('form');
        return $this->render($this->viewPrefix . 'import', [
            'adminLink' => $this->adminLink,
            
        ]);
    }


    /**
     * Import to DB
    */
    
   public function importBatch(): ResponseInterface
    {
        $file = $this->request->getFile('parts_file');

        if (!$file->isValid() || $file->getExtension() !== 'csv') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please upload a valid CSV file'
            ]);
        }

        $partModel = model($this->modelPrefix . 'PartsModel');
        $filePath = $file->getTempName();
        $handle = fopen($filePath, 'r');
        
        // Skip header row
        fgetcsv($handle);
        
        $batchSize = 100;
        $batch = [];
        $totalProcessed = 0;
        $errors = [];
        $duplicates = [];

        while (($row = fgetcsv($handle)) !== false) {
            // Assuming CSV format: part_number,name,description,quantity,price
            if (count($row) >= 5) {
                $partNumber = $row[0];
                $hashId = $this->generateUniqueHashId(); // Assuming this method exists

                $batch[] = [
                    'part_number' => $partNumber,
                    'part_name' => $row[1],
                    'description' => $row[2],
                    'stock_quantity' => (int)$row[3],
                    'unit_price' => (float)$row[4],
                    'hash_id' => $hashId,
                    'slug' => $hashId,
                    'reorder_level' => 5,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                if (count($batch) >= $batchSize) {
                    try {
                        // Use upsert without the unique key argument
                        $partModel->upsert($batch);
                        $totalProcessed += count($batch);
                        $batch = [];
                        
                        // Send progress update via HTMX
                        $this->response->setHeader('HX-Trigger', 'updateProgress');
                        $this->response->setJSON([
                            'success' => true,
                            'processed' => $totalProcessed,
                            'total' => 200
                        ]);
                    } catch (\Exception $e) {
                        $errors[] = "Error processing batch at row $totalProcessed: " . $e->getMessage();
                    }
                }
            }
        }
        
        // Process remaining batch
        if (!empty($batch)) {
            try {
                $partModel->upsert($batch);
                $totalProcessed += count($batch);
            } catch (\Exception $e) {
                $errors[] = "Error processing final batch: " . $e->getMessage();
            }
        }
        
        fclose($handle);
        
        $response = [
            'success' => empty($errors),
            'processed' => $totalProcessed,
            'total' => 200,
            'errors' => $errors,
            'duplicates' => $duplicates
        ];
        
        return $this->response->setJSON($response);
    }




    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $partId)
    {
        if (!auth()->user()->can('parts.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $partsModel = model($this->modelPrefix . 'PartsModel');
        /** @var User|null $user */
        $part = $partsModel->find($partId);

        if ($part === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Parts.part')]));
        }

        if (!$partsModel->delete($part->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Parts.part')]));
    }


    /**
     * Deletes multiple parts from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('parts.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Parts.parts')]));
        }
        $ids = array_keys($ids);

        $partsModel = model($this->modelPrefix . 'PartsModel');

        if (!$partsModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Parts.parts')]));
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $partsModel = model($this->modelPrefix . 'PartsModel');
        $validation = \Config\Services::validation();
        $validation->setRules($partsModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }


    private function generateUniqueHashId()
    {
        // Generate 16 random bytes of binary data
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }




    // deal with part slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $partsModel = model($this->modelPrefix . 'PartsModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $partsModel->asArray()->select('slug')->like('slug', $slug, 'after')->where('id !=', $pgId)->findAll();
            $flatList = $this->flattenArray($list, 'slug');
            // TODO: rewrite with text helper increment_string('file-4') function ?
            if (in_array($slug, $flatList)) {
                $i++;
                while (in_array($slug . $sep . $i, $flatList)) {
                    $i++;
                }
            }

            return $i > 0 ? ($slug . $sep . $i) : $slug;
        }
        return $inputSlug;
    }



    private function flattenArray($array, $key)
    {
        $result = array();
        foreach ($array as $subarray) {
            $result[] = $subarray[$key];
        }
        return $result;
    }

    private function getTinyMCE()
    {

        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src' => 'https://cdn.tiny.cloud/1/' . config('Parts')->tinymceApiKey . '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin'
        ]);
        $script = view('\App\Modules\Parts\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/description',
        ]);
        $viewMeta->addRawScript($script);
    }
}
