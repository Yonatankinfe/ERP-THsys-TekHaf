<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Inventory extends BaseConfig
{
    /**
     * Allow temporary stock override when opening balance is not set.
     *
     * @var bool
     */
    public $allowTemporaryStockOverride = true;
}
