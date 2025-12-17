<?php

namespace App\Modules\Branches\Config;

use CodeIgniter\Config\BaseConfig;

class Branches extends BaseConfig
{
    /**
     * List of meta info fields with their labels and validation rules
     *
     * @var array
     */
    public $metaFields = [];

    /**
     * List of meta info fields that should be included in search within admin area
     *
     * @var array
     */
    public $includeMetaFieldsInSearech = [
        'author_name',
        'fb',
        'email',
    ];
}
