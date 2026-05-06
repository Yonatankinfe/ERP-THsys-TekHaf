<?php
namespace Config;

use CodeIgniter\Config\BaseConfig;

class Uom extends BaseConfig
{
    public $uoms = [
        'PCS'   => 'PCS (Pieces)',
        'UNIT'  => 'UNIT',
        'SET'   => 'SET',
        'PKT'   => 'PKT (Packet)',
        'BOX'   => 'BOX',
        'BAG'   => 'BAG',
        'LTR'   => 'LTR (Liter)',
        'CAN'   => 'CAN',
        'DRUM'  => 'DRUM',
        'BOTTLE'=> 'BOTTLE',
        'KG'    => 'KG (Kilogram)',
        'METER' => 'METER',
        'ROLL'  => 'ROLL',
        'PAIR'  => 'PAIR',
        'TON'   => 'TON',
        'REEM'  => 'REEM',
        'HOUR'  => 'HOUR'
    ];
    
    public $defaultUom = 'PCS';
}