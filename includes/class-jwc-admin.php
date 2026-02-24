<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class JWC_Admin {
    
    public function __construct() {
        add_action( 'admin_menu', [ $this, 'register_menu' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
    }

    public function register_menu() {
        add_menu_page( 
            'پرداخت جادوگر', 
            'پرداخت جادوگر', 
            'manage_options', 
            'jwc-settings', 
            [ $this, 'render_admin_page' ], 
            'dashicons-cart', 
            56 
        );
    }

    public function enqueue_admin_assets( $hook ) {
        if ( 'toplevel_page_jwc-settings' !== $hook ) return;

        wp_enqueue_media();

        // سیستم ضد کش هوشمند (تولید ورژن بر اساس زمان آخرین تغییر فایل)
        $css_path = JWC_PLUGIN_DIR . 'assets/css/admin-style.css';
        $css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : JWC_VERSION;
        
        $js_path  = JWC_PLUGIN_DIR . 'assets/js/admin-script.js';
        $js_ver   = file_exists( $js_path ) ? filemtime( $js_path ) : JWC_VERSION;

        wp_enqueue_style( 'jwc-admin-style', JWC_PLUGIN_URL . 'assets/css/admin-style.css', [], $css_ver );
        wp_enqueue_script( 'jwc-admin-script', JWC_PLUGIN_URL . 'assets/js/admin-script.js', ['jquery'], $js_ver, true );

        wp_localize_script( 'jwc-admin-script', 'jwc_admin_obj', [
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'jwc_admin_nonce' )
        ]);
    }

    public function render_admin_page() {
        include JWC_PLUGIN_DIR . 'templates/admin/settings-page.php';
    }
}