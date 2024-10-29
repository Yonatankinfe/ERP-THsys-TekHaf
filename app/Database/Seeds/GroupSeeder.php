<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Bonfire\Users\Models\GroupModel;

class GroupSeeder extends Seeder
{
    public function run()
    {
        //
        $groupModel = new GroupModel();
    $data = [
        'name' => 'saleagent',
        'description' => 'Description of the new group',
    ];

    $groupModel->insert($data);
    }
}


