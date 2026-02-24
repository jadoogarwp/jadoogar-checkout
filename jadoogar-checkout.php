<?php
/**
 * Plugin Name: پرداخت اختصاصی جادوگر وردپرس
 * Description: سیستم حرفه‌ای، مینیمال و ماژولار پرداخت ووکامرس با هدر اختصاصی، پاپ‌آپ اپلیکیشنی و صفحه تشکر سفارشی.
 * Version: 2.0.0
 * Author: Jadoogar Wordpress
 * Text Domain: jwc-plugin
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'JWC_VERSION', '2.0.0' );
define( 'JWC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'JWC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once JWC_PLUGIN_DIR . 'includes/class-jwc-options.php';
require_once JWC_PLUGIN_DIR . 'includes/class-jwc-ajax.php';
require_once JWC_PLUGIN_DIR . 'includes/class-jwc-admin.php';
require_once JWC_PLUGIN_DIR . 'includes/class-jwc-frontend.php';

function jadoogar_checkout_init() {
    new JWC_Ajax();
    new JWC_Admin();
    new JWC_Frontend();
}
add_action( 'plugins_loaded', 'jadoogar_checkout_init' );