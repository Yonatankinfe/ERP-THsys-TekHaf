-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 27, 2024 at 08:09 AM
-- Server version: 5.7.31
-- PHP Version: 7.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tekhafsys`
--

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

DROP TABLE IF EXISTS `items`;
CREATE TABLE IF NOT EXISTS `items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `account_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `category_type` varchar(100) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  `alternate_vendor_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `code` varchar(100) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL,
  `item_condition` varchar(100) DEFAULT NULL,
  `color` varchar(100) DEFAULT NULL,
  `horse_power` varchar(100) DEFAULT NULL,
  `is_in_active` int(11) DEFAULT NULL,
  `default_tax_rate_id` int(11) DEFAULT NULL,
  `expiry_at` datetime DEFAULT NULL,
  `minimum_stock` int(11) DEFAULT NULL,
  `reorder_quantity` int(11) DEFAULT NULL,
  `part_number` varchar(100) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `stocking_unit_measurement` varchar(100) DEFAULT NULL,
  `substitution` varchar(100) DEFAULT NULL,
  `notes` varchar(100) DEFAULT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `manufacturer_id` int(11) DEFAULT NULL,
  `manufacturer_name` varchar(100) DEFAULT NULL,
  `model_year` int(11) DEFAULT NULL,
  `model_number` varchar(100) DEFAULT NULL,
  `engine_number` varchar(100) DEFAULT NULL,
  `chassis_number` varchar(100) DEFAULT NULL,
  `engine_type` varchar(100) DEFAULT NULL,
  `engine_size` varchar(100) DEFAULT NULL,
  `engine_hp_category` varchar(100) DEFAULT NULL,
  `engine_number_of_cylinder` varchar(100) DEFAULT NULL,
  `engine_aspiration` varchar(100) DEFAULT NULL,
  `engine_bore_stroke_mm` varchar(100) DEFAULT NULL,
  `engine_displacement_cc` varchar(100) DEFAULT NULL,
  `engine_torgue_mm` varchar(100) DEFAULT NULL,
  `engine_compresison_ratio` varchar(100) DEFAULT NULL,
  `engine_rate_prm_mm` varchar(100) DEFAULT NULL,
  `engine_air_cleaner` varchar(100) DEFAULT NULL,
  `fuel_efficiency` varchar(100) DEFAULT NULL,
  `fuel_type` varchar(100) DEFAULT NULL,
  `transmission_drive` varchar(100) DEFAULT NULL,
  `transmission_clutch` varchar(100) DEFAULT NULL,
  `transmission_gear_box` varchar(100) DEFAULT NULL,
  `transmission_details` varchar(100) DEFAULT NULL,
  `speed_maximum` varchar(100) DEFAULT NULL,
  `speed_minimum` varchar(100) DEFAULT NULL,
  `brake_description` varchar(100) DEFAULT NULL,
  `brake_type_of_actuation` varchar(100) DEFAULT NULL,
  `brake_parking_brake` varchar(100) DEFAULT NULL,
  `brake_type` varchar(100) DEFAULT NULL,
  `power_take_off_rpm` varchar(100) DEFAULT NULL,
  `power_take_off_actuation` varchar(100) DEFAULT NULL,
  `power_take_off` varchar(100) DEFAULT NULL,
  `electrical_battery` varchar(100) DEFAULT NULL,
  `electrical_alternator` varchar(100) DEFAULT NULL,
  `electrical_trailer_socket` varchar(100) DEFAULT NULL,
  `electrical_starter_motor` varchar(100) DEFAULT NULL,
  `steering_type` varchar(100) DEFAULT NULL,
  `hydraulic_lifting_capacity` varchar(100) DEFAULT NULL,
  `hydraulic_three_point_linkage` varchar(100) DEFAULT NULL,
  `hydraulic_draft_control` varchar(100) DEFAULT NULL,
  `hydraulic_auxiliary_circuit` varchar(100) DEFAULT NULL,
  `hydraulic_number_of_spool_valve` varchar(100) DEFAULT NULL,
  `neutral_safety_switch` varchar(100) DEFAULT NULL,
  `pto_safety_switch` varchar(100) DEFAULT NULL,
  `clutch_safety_switch` varchar(100) DEFAULT NULL,
  `capacity_fuel_tank_liter` varchar(100) DEFAULT NULL,
  `capacity_engine_oil` varchar(100) DEFAULT NULL,
  `capacity_hydraulic_transmission` varchar(100) DEFAULT NULL,
  `turning_circle_without_brake` varchar(100) DEFAULT NULL,
  `turning_circle_with_brake` varchar(100) DEFAULT NULL,
  `tyre_front` varchar(100) DEFAULT NULL,
  `tyre_rear` varchar(100) DEFAULT NULL,
  `gross_weight_kg` varchar(100) DEFAULT NULL,
  `dimension_wheel_base_mm` varchar(100) DEFAULT NULL,
  `dimension_total_length_mm` varchar(100) DEFAULT NULL,
  `dimension_total_width_mm` varchar(100) DEFAULT NULL,
  `dimension_ground_clear_mm` varchar(100) DEFAULT NULL,
  `number_of_disk` varchar(100) DEFAULT NULL,
  `disc_diameter` varchar(100) DEFAULT NULL,
  `working_width` varchar(100) DEFAULT NULL,
  `working_depth` varchar(100) DEFAULT NULL,
  `frame` varchar(100) DEFAULT NULL,
  `bearing_in_disc_and_furrow_roller` varchar(100) DEFAULT NULL,
  `disc_adjustment` varchar(100) DEFAULT NULL,
  `furrow_wheel` varchar(100) DEFAULT NULL,
  `blade_type` varchar(100) DEFAULT NULL,
  `scrapers` varchar(100) DEFAULT NULL,
  `hitching_type` varchar(100) DEFAULT NULL,
  `power_requirement` varchar(100) DEFAULT NULL,
  `disc_distance` varchar(100) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
