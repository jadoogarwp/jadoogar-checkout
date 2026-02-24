<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class JWC_Options {
    const OPTION_KEY = 'jwc_settings';

    public static function get_defaults() {
        return [
            'primary_color'    => '#00843D',
            'logo_url'         => '',
            
            // --- تنظیمات دارک مود ---
            'dark_mode'        => 'auto', // مقادیر: light, dark, auto
            'dark_bg_color'    => '#121212', // رنگ پس‌زمینه تاریک
            'dark_card_color'  => '#1e1e1e', // رنگ باکس‌های تاریک
            'dark_text_color'  => '#f5f5f5', // رنگ متن تاریک
            
            'text_step_cart'     => 'سبدخرید',
            'text_step_checkout' => 'پرداخت',
            'text_step_thankyou' => 'تکمیل خرید',
            'text_support_btn'   => 'پشتیبانی',
            
            'sticky_bottom_margin' => '0',
            
            'sup_tel_link'    => '',
            'sup_tel_title'   => 'پشتیبانی تلگرام',
            'sup_wa_link'     => '',
            'sup_wa_title'    => 'پشتیبانی واتس‌اپ',
            'sup_rub_link'    => '',
            'sup_rub_title'   => 'پشتیبانی روبیکا',
            'sup_phone_link'  => '',
            'sup_phone_title' => 'تماس تلفنی',
            'sup_phone_desc'  => 'مشاوره تخصصی',
            
            'thankyou_success_title' => 'از خرید شما سپاسگزاریم',
            'thankyou_success_desc'  => 'سفارش شما با موفقیت ثبت شد و در اسرع وقت پردازش خواهد شد.',
            'thankyou_failed_title'  => 'پرداخت ناموفق',
            'thankyou_failed_desc'   => 'متأسفانه فرآیند پرداخت با خطا مواجه شد. در صورت کسر وجه، مبلغ بازخواهد گشت.',
            'thankyou_pending_title' => 'در انتظار پرداخت',
            'thankyou_pending_desc'  => 'سفارش شما ثبت شده اما هنوز پرداختی صورت نگرفته است.',
            'thankyou_onhold_title'  => 'در انتظار بررسی',
            'thankyou_onhold_desc'   => 'سفارش شما ثبت شده و پس از تایید پرداخت، پردازش خواهد شد.',
            'thankyou_cancel_title'  => 'سفارش لغو شد',
            'thankyou_cancel_desc'   => 'این سفارش لغو شده است. در صورت تمایل می‌توانید مجدداً اقدام کنید.',
        ];
    }

    public static function get_all() {
        $options  = get_option( self::OPTION_KEY, [] );
        $defaults = self::get_defaults();
        return wp_parse_args( $options, $defaults );
    }
}