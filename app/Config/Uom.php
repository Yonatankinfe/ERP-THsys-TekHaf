<?php
namespace Config;

use CodeIgniter\Config\BaseConfig;

class Uom extends BaseConfig
{
    public $uoms = [
        // ===== Original Tekhaf UOMs =====
        "PCS"    => "PCS (Pieces)",
        "UNIT"   => "UNIT",
        "SET"    => "SET",
        "PAIR"   => "PAIR",
        "KIT"    => "KIT",
        "PKT"    => "PKT (Packet)",
        "BOX"    => "BOX",
        "BAG"    => "BAG",
        "LTR"    => "LTR (Liter)",
        "CBM"    => "CUBIC METER (m³)",
        "SQM"    => "SQUARE METER (m²)",
        "CAN"    => "CAN",
        "DRUM"   => "DRUM",
        "BOTTLE" => "BOTTLE",
        "KG"     => "KG (Kilogram)",
        "METER"  => "METER",
        "ROLL"   => "ROLL",
        "TON"    => "TON",
        "REEM"   => "REEM",
        "FEET"   => "FEET",
        "HOUR"   => "HOUR",

        // ===== Unique UOMs imported from Zelaki =====
        "BAR"      => "BAR",
        "REAM"     => "REAM",                 // see note on REEM/REAM
        "CARTON"   => "CARTON",
        "JOB"      => "JOB",
        "MT"       => "MT (Metric Ton)",
        "LB"       => "LB (Pound)",
        "GM"       => "GM (Gram)",
        "SHEET"    => "SHEET",
        "COIL"     => "COIL",
        "PLATE"    => "PLATE",
        "PROFILE"  => "PROFILE (Extruded Profile)",
        "INGOT"    => "INGOT",
        "BILLET"   => "BILLET",
        "SLAB"     => "SLAB",
        "FOIL"     => "FOIL",
        "STRIP"    => "STRIP",
        "WIRE"     => "WIRE (Aluminum Wire)",
        "ROD"      => "ROD",
        "TUBE"     => "TUBE (Aluminum Tube)",
        "PIPE"     => "PIPE",
        "EXTRUSION"=> "EXTRUSION",
        "CASTING"  => "CASTING",
        "SCRAP"    => "SCRAP (Aluminum Scrap)",
        "BUNDLE"   => "BUNDLE",
        "PALLET"   => "PALLET",
        "SQFT"     => "SQFT (Square Feet)",
        "MM"       => "MM (Millimeter)",
        "CM"       => "CM (Centimeter)",
        "INCH"     => "INCH (Inches)",
        "MICRON"   => "MICRON (For Foil Thickness)",
        "GAUGE"    => "GAUGE (Thickness Measurement)",
    ];

    public $defaultUom = "PCS";
}