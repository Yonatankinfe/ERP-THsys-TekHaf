<?php

namespace App\Modules\StatusTracker\Config;

use CodeIgniter\Config\BaseConfig;

class StatusTracker extends BaseConfig
{
    // get tinyMCE Api Key at: https://www.tiny.cloud/auth/signup/
    // it will look something like bk3sgosn5c698jq71s7svqpmompgkuzm2wr7knwb4ksxhv6t
    //public string $tinymceApiKey = '3wwxj2asrdjby80k04id1l2ad5nnxd9dhr9hny8oeyocsw0b';

    public $metaFields = [
    /*
        'StatusTracker.entry_status' => [
            'published' => ['label' => 'StatusTracker.published', 'type' => 'checkbox', 'validation' => ['label' => 'Published', 'rules' => 'required|in_list[true,false]']],
        ],
        'StatusTracker.author_info' => [
            'author_name' => ['label' => 'StatusTracker.author_name', 'type' => 'text', 'validation' => ['label' => 'Author Name', 'rules' => 'required|string']],
            'show_author' => ['label' => 'StatusTracker.show_contacts', 'type' => 'checkbox', 'validation' => ['label' => 'StatusTracker.show_contacts', 'rules' => 'required|in_list[true,false]']],
            'fb' => ['label' => 'StatusTracker.fb_page','type' => 'text', 'validation' => ['label' => 'StatusTracker.fb_page', 'rules' => 'valid_url_strict[https]']],
            'email' => ['label' => 'StatusTracker.author_email', 'type' => 'text', 'validation' => ['label' => 'StatusTracker.author_email', 'rules' => 'required|valid_email']],
        ],
        */
    ];
}
