<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class JWC_Ajax {
    
    public function __construct() {
        add_action( 'wp_ajax_jwc_save_settings', [ $this, 'save_settings' ] );
    }

    public function save_settings() {
        // ۱. بررسی امنیت (Nonce)
        if ( ! isset( $_POST['security'] ) || ! wp_verify_nonce( $_POST['security'], 'jwc_admin_nonce' ) ) {
            wp_send_json_error( [ 'message' => 'خطای امنیتی! صفحه را رفرش کنید.' ] );
        }

        // ۲. بررسی دسترسی کاربر
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( [ 'message' => 'شما اجازه تغییر تنظیمات را ندارید.' ] );
        }

        // ۳. پاک‌سازی داده‌های دریافتی (Sanitization)
        $data = isset( $_POST['settings'] ) ? $_POST['settings'] : [];
        $sanitized_data = [];

        foreach ( $data as $key => $value ) {
            // اگر فیلد رنگ بود
            if ( strpos( $key, 'color' ) !== false ) {
                $sanitized_data[ sanitize_key( $key ) ] = sanitize_hex_color( $value );
            } 
            // اگر فیلد شماره تماس بود (جلوگیری از اضافه شدن http:// خودکار)
            elseif ( strpos( $key, 'phone_link' ) !== false ) {
                $sanitized_data[ sanitize_key( $key ) ] = sanitize_text_field( $value );
            }
            // اگر فیلد لینک (URL) شبکه‌های اجتماعی بود
            elseif ( strpos( $key, 'url' ) !== false || strpos( $key, 'link' ) !== false ) {
                $sanitized_data[ sanitize_key( $key ) ] = esc_url_raw( $value );
            } 
            // برای متون معمولی
            else {
                $sanitized_data[ sanitize_key( $key ) ] = sanitize_text_field( $value );
            }
        }

        // ۴. ذخیره در دیتابیس
        update_option( JWC_Options::OPTION_KEY, $sanitized_data );

        // ۵. ارسال پاسخ موفقیت‌آمیز
        wp_send_json_success( [ 'message' => 'تنظیمات با موفقیت ذخیره شد.' ] );
    }
}