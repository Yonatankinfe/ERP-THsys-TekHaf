<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class DocumentsSettings extends BaseConfig
{
    /**
     * Hash IDs of document types used on proforma.
     * Stored as an array of hash_id strings.
     */
    public $is_used_on_proforma = [];
}
