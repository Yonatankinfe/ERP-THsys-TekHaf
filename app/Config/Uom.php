<?php
namespace Config;

use CodeIgniter\Config\BaseConfig;

class Uom extends BaseConfig
{
    public $uoms = [
        "PCS" => "PCS (Pieces)",
        "UNIT" => "UNIT",
        "SET" => "SET",
        "PAIR" => "PAIR",
        "KIT" => "KIT",
        "PKT" => "PKT (Packet)",
        "BOX" => "BOX",
        "BAG" => "BAG",
        "LTR" => "LTR (Liter)",
        "CBM" => "CUBIC METER (m³)",
        "SQM" => "SQUARE METER (m²)",        
        "CAN" => "CAN",
        "DRUM" => "DRUM",
        "BOTTLE" => "BOTTLE",
        "KG" => "KG (Kilogram)",
        "METER" => "METER",
        "ROLL" => "ROLL",
        "TON" => "TON",
        "REEM" => "REEM",
        "FEET" => "FEET",
        "HOUR" => "HOUR"
    ];

    public $defaultUom = "PCS";
}
