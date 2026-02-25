<?php

/**
 * Plugin Name: Iki Contact Form
 * Plugin URI: https://github.com/moriuz123
 * Description: Plugin contact form sederhana tanpa dependency
 * Version: 1.0.0
 * Author: moriuz123
 * Author URI: https://github.com/moriuz123
 * Text Domain: iki-contact-form
 */

// Keamanan — cegah akses langsung ke file
if (! defined('ABSPATH')) {
    exit;
}

// Definisikan konstanta
define('IKI_CF_VERSION', '1.0.0');
define('IKI_CF_PATH', plugin_dir_path(__FILE__));
define('IKI_CF_URL', plugin_dir_url(__FILE__));

// Load file-file plugin
require_once IKI_CF_PATH . 'includes/class-form-handler.php';
require_once IKI_CF_PATH . 'includes/class-shortcode.php';

// Inisialisasi plugin
function iki_cf_init()
{
    new IKI_CF_Shortcode();
    new IKI_CF_Handler();
}
add_action('plugins_loaded', 'iki_cf_init');

// Enqueue CSS plugin
add_action('wp_enqueue_scripts', 'iki_cf_assets');

function iki_cf_assets()
{
    wp_enqueue_style(
        'iki-cf-style',
        IKI_CF_URL . 'assets/css/form.css',
        array(),
        IKI_CF_VERSION
    );
}
