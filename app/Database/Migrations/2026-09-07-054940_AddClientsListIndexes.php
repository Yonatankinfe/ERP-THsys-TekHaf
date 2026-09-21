<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddClientsListIndexes extends Migration
{
    public function up()
    {
        $this->db->query('ALTER TABLE `clients` ADD INDEX `idx_clients_user_id` (`user_id`)');
        $this->db->query('ALTER TABLE `clients` ADD INDEX `idx_clients_region_id` (`region_id`)');
        $this->db->query('ALTER TABLE `clients` ADD INDEX `idx_clients_created_at` (`created_at`)');
        $this->db->query('ALTER TABLE `clients` ADD INDEX `idx_clients_title` (`title`)');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE `clients` DROP INDEX `idx_clients_user_id`');
        $this->db->query('ALTER TABLE `clients` DROP INDEX `idx_clients_region_id`');
        $this->db->query('ALTER TABLE `clients` DROP INDEX `idx_clients_created_at`');
        $this->db->query('ALTER TABLE `clients` DROP INDEX `idx_clients_title`');
    }
}
