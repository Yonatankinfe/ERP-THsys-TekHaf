<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use CodeIgniter\Model;

class BscVersionAttachmentsModel extends Model
{
    protected $table         = 'bsc_version_attachments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['version_id', 'file_name', 'file_path', 'file_size', 'file_type'];
    protected $useTimestamps = true;
}