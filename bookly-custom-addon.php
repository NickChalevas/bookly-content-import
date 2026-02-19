<?php
/**
 * Plugin Name: Bookly Custom Enterprise Addon
 * Description: Production-ready custom extension layer for Bookly with validation, pricing logic, and performance optimizations.
 * Version: 1.0.0
 * Author: Nikolaos Chalevas
 */

if (!defined('ABSPATH')) exit;

define('BCEA_PATH', plugin_dir_path(__FILE__));
define('BCEA_URL', plugin_dir_url(__FILE__));

require_once BCEA_PATH . 'includes/Hooks.php';
require_once BCEA_PATH . 'includes/Filters.php';
require_once BCEA_PATH . 'includes/Validation.php';
require_once BCEA_PATH . 'includes/Performance.php';
