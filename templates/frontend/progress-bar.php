<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// ۱. تشخیص مستقل و ۱۰۰٪ دقیق مرحله فعلی (بدون وابستگی به فایل‌های دیگر)
$step = 'cart';
global $wp;
$current_url = home_url( add_query_arg( array(), $wp->request ) );

// بررسی اینکه آیا در صفحه تشکر (order-received) هستیم؟
if ( (function_exists('is_wc_endpoint_url') && is_wc_endpoint_url('order-received')) || strpos($current_url, 'order-received') !== false || isset($_GET['order_id']) || isset($_GET['key']) ) {
    $step = 'thankyou';
} 
// بررسی اینکه آیا در صفحه پرداخت (تسویه حساب) هستیم؟
elseif ( (function_exists('is_checkout') && is_checkout()) || strpos($current_url, 'checkout') !== false ) {
    $step = 'checkout';
}

// ۲. دریافت متون از تنظیمات ادمین
$text_cart     = !empty($options['text_step_cart']) ? $options['text_step_cart'] : 'سبد خرید';
$text_checkout = !empty($options['text_step_checkout']) ? $options['text_step_checkout'] : 'پرداخت';
$text_thankyou = !empty($options['text_step_thankyou']) ? $options['text_step_thankyou'] : 'تکمیل خرید';

// ۳. تخصیص کلاس‌های رنگی بر اساس مرحله کشف شده
$cart_class     = ($step === 'cart') ? 'active' : 'completed';
$checkout_class = ($step === 'checkout') ? 'active' : (($step === 'thankyou') ? 'completed' : '');
$thankyou_class = ($step === 'thankyou') ? 'active' : '';

// ۴. محاسبه درصد پر شدن خط بین آیکون‌ها
$line_width = '0%';
if ( $step === 'checkout' ) {
    $line_width = '50%';
} elseif ( $step === 'thankyou' ) {
    $line_width = '100%';
}
?>

<div class="jwc-progress-wrapper">
    <div class="jwc-checkout-progress">
        
        <div class="progress-line-container">
            <div class="progress-fill-line" style="width: <?php echo esc_attr($line_width); ?>;"></div>
        </div>
        
        <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="jwc-step <?php echo esc_attr($cart_class); ?>">
            <div class="step-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="currentColor" width="26" height="26">
                    <path d="M224,64l-12.16,66.86A16,16,0,0,1,196.1,144H70.55L56,64Z" opacity="0.2"></path>
                    <path d="M230.14,58.87A8,8,0,0,0,224,56H62.68L56.6,22.57A8,8,0,0,0,48.73,16H24a8,8,0,0,0,0,16h18L67.56,172.29a24,24,0,0,0,5.33,11.27,28,28,0,1,0,44.4,8.44h45.42A27.75,27.75,0,0,0,160,204a28,28,0,1,0,28-28H91.17a8,8,0,0,1-7.87-6.57L80.13,152h116a24,24,0,0,0,23.61-19.71l12.16-66.86A8,8,0,0,0,230.14,58.87ZM104,204a12,12,0,1,1-12-12A12,12,0,0,1,104,204Zm96,0a12,12,0,1,1-12-12A12,12,0,0,1,200,204Zm4-74.57A8,8,0,0,1,196.1,136H77.22L65.59,72H214.41Z"></path>
                </svg>
            </div>
            <span class="step-text"><?php echo esc_html( $text_cart ); ?></span>
        </a>

        <a href="<?php echo ($step === 'checkout' || $step === 'thankyou') ? esc_url( wc_get_checkout_url() ) : 'javascript:void(0);'; ?>" class="jwc-step <?php echo esc_attr($checkout_class); ?>" <?php echo ($step === 'cart') ? 'style="cursor:default;"' : ''; ?>>
            <div class="step-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="currentColor" width="26" height="26">
                    <path d="M232,96v96a8,8,0,0,1-8,8H32a8,8,0,0,1-8-8V96Z" opacity="0.2"></path>
                    <path d="M224,48H32A16,16,0,0,0,16,64V192a16,16,0,0,0,16,16H224a16,16,0,0,0,16-16V64A16,16,0,0,0,224,48Zm0,16V88H32V64Zm0,128H32V104H224v88Zm-16-24a8,8,0,0,1-8,8H168a8,8,0,0,1,0-16h32A8,8,0,0,1,208,168Zm-64,0a8,8,0,0,1-8,8H120a8,8,0,0,1,0-16h16A8,8,0,0,1,144,168Z"></path>
                </svg>
            </div>
            <span class="step-text"><?php echo esc_html( $text_checkout ); ?></span>
        </a>

        <div class="jwc-step <?php echo esc_attr($thankyou_class); ?>">
            <div class="step-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="currentColor" width="26" height="26">
                    <path d="M75.23,62.81l51.69,12.92a332.07,332.07,0,0,1-8,52.54A32,32,0,1,1,57.1,111.71,307.67,307.67,0,0,1,75.23,62.81Zm123.67,72.9a310.76,310.76,0,0,0-19-50.69L128.49,97.88c1.13,16.36,3.57,35.67,8.59,54.39a32,32,0,1,0,61.82-16.56Z" opacity="0.2"></path>
                    <path d="M213.93,213.94l-17.65,4.73-10.42-38.89a40.06,40.06,0,0,0,20.77-46.14c-12.6-47-38.78-88.22-39.89-89.95a8,8,0,0,0-8.68-3.45L136.2,45.71c0-8.25-.18-13.43-.21-14.08a8,8,0,0,0-6.05-7.39l-32-8a8,8,0,0,0-8.68,3.45c-1.11,1.73-27.29,42.93-39.89,90a40.06,40.06,0,0,0,20.77,46.14L59.72,194.67l-17.65-4.73a8,8,0,0,0-4.14,15.46l48,12.86a8.23,8.23,0,0,0,2.07.27,8,8,0,0,0,2.07-15.73l-14.9-4,10.42-38.89c.81.05,1.61.08,2.41.08a40.12,40.12,0,0,0,37-24.88c1.18,6.37,2.6,12.82,4.31,19.22A40.08,40.08,0,0,0,168,184c.8,0,1.6,0,2.41-.08l10.42,38.89-14.9,4A8,8,0,0,0,168,242.53a8.23,8.23,0,0,0,2.07-.27l48-12.86a8,8,0,0,0-4.14-15.46ZM156.22,57.19c2.78,4.7,7.23,12.54,12.2,22.46L136,87.77c-.42-10-.38-18.25-.25-23.79,0-.56.05-1.12.08-1.68Zm-56.44-24,20.37,5.09c.06,4.28,0,10.67-.21,18.47-.06,1.21-.16,3.19-.23,5.84,0,1-.1,2-.16,3L86.69,57.43C92,46.67,96.84,38.16,99.78,33.19Zm11.39,93.09a24,24,0,0,1-46.34-12.5,291.26,291.26,0,0,1,15-41.59l38.58,9.64A314,314,0,0,1,111.17,126.28Zm33.64,23.92A274,274,0,0,1,137,104l38.41-9.6a293.06,293.06,0,0,1,15.75,43.39,24,24,0,1,1-46.36,12.42Zm40-106.62a8,8,0,0,1,3.58-10.74l16-8a8,8,0,1,1,7.16,14.32l-16,8a8,8,0,0,1-10.74-3.58ZM232,72a8,8,0,0,1-8,8H208a8,8,0,0,1,0-16h16A8,8,0,0,1,232,72ZM32.84,20.42a8,8,0,0,1,10.74-3.58l16,8a8,8,0,0,1-7.16,14.32l-16-8A8,8,0,0,1,32.84,20.42ZM40,72H24a8,8,0,0,1,0-16H40a8,8,0,0,1,0,16Z"></path>
                </svg>
            </div>
            <span class="step-text"><?php echo esc_html( $text_thankyou ); ?></span>
        </div>
        
    </div>
</div>