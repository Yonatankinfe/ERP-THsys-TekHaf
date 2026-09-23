<?php

namespace App\Modules\Crm\Config;

use CodeIgniter\Config\BaseConfig;

class Aftersales extends BaseConfig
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
