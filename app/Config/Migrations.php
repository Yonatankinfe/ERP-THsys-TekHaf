<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Migrations extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * Enable/Disable Migrations
     * --------------------------------------------------------------------------
     *
     * Migrations are enabled by default.
     *
     * You should enable migrations whenever you intend to do a schema migration
     * and disable it back when you're done.
     */
    public bool $enabled = true;

    /**
     * The path to the migration directory for App namespace.
     */
    public string $path = 'Database/Migrations';        

    /**
     * --------------------------------------------------------------------------
     * Migrations Table
     * --------------------------------------------------------------------------
     *
     * This is the name of the table that will store the current migrations state.
     * When migrations runs it will store in a database table which migration
     * files have already been run.
     */
    public string $table = 'migrations';

    /**
     * --------------------------------------------------------------------------
     * Timestamp Format
     * --------------------------------------------------------------------------
     *
     * This is the format that will be used when creating new migrations
     * using the CLI command:
     *   > php spark make:migration
     *
     * NOTE: if you set an unsupported format, migration runner will not find
     *       your migration files.
     *
     * Supported formats:
     * - YmdHis_
     * - Y-m-d-His_
     * - Y_m_d_His_
     */
    public string $timestampFormat = 'Y-m-d-His_';


    /**
     * Enable/disable foreign key checks during migration.
     */
    public bool $foreignKeys = true;

    /**
     * Namespaces that contain migrations.
     * Add each module as you build it.
     */
    public array $migrationNamespaces = [
        'App',
        'App\Modules\FinancialDocuments',
        'App\Modules\Hr',
        'App\Modules\Inventory',
        'App\Modules\Purchasing',
        'App\Modules\Clients',
        'App\Modules\Items',
        'App\Modules\Regions',
        'App\Modules\TaxRates',
        'App\Modules\InventoryTransactions',
        'App\Modules\Banks',
        'App\Modules\Tire',
    ];

    public array $migrationPaths = [
        ROOTPATH . 'app/Database/Migrations',
    ];    


}
