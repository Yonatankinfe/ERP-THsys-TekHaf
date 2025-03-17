<?php

namespace App\Modules\Parts\Config;

use CodeIgniter\Config\BaseConfig;

class Parts extends BaseConfig
{
    // get tinyMCE Api Key at: https://www.tiny.cloud/auth/signup/
    // it will look something like bk3sgosn5c698jq71s7svqpmompgkuzm2wr7knwb4ksxhv6t
    public string $tinymceApiKey = 'no-api-key';

    public $metaFields = [];
}
