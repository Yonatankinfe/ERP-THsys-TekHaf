<?php

namespace App\Modules\SalesRepresentatives\Config;

use CodeIgniter\Config\BaseConfig;

class SalesRepresentatives extends BaseConfig
{
    // get tinyMCE Api Key at: https://www.tiny.cloud/auth/signup/
    // it will look something like bk3sgosn5c698jq71s7svqpmompgkuzm2wr7knwb4ksxhv6t
    public string $tinymceApiKey = 'i4jm7fptwh7vcc95xf26cva5x1wnjymb232xh7p98c9xmfgh';

    public $metaFields = [
        /*'Items.entry_status' => [
            'published' => ['label' => 'Items.published', 'type' => 'checkbox', 'validation' => ['label' => 'Published', 'rules' => 'required|in_list[true,false]']],
        ],
        'Items.author_info' => [
            'author_name' => ['label' => 'Items.author_name', 'type' => 'text', 'validation' => ['label' => 'Author Name', 'rules' => 'required|string']],
            'show_author' => ['label' => 'Items.show_contacts', 'type' => 'checkbox', 'validation' => ['label' => 'Items.show_contacts', 'rules' => 'required|in_list[true,false]']],
            'fb' => ['label' => 'Items.fb_page','type' => 'text', 'validation' => ['label' => 'Items.fb_page', 'rules' => 'valid_url_strict[https]']],
            'email' => ['label' => 'Items.author_email', 'type' => 'text', 'validation' => ['label' => 'Items.author_email', 'rules' => 'required|valid_email']],
        ],*/
    ];
}
