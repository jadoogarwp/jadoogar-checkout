<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="jwc-sticky-bar">
    <div>
        <span class="h-sticky-label">مبلغ قابل پرداخت</span>
        <span class="h-sticky-val"><?php echo wp_kses_post( WC()->cart->get_total() ); ?></span>
    </div>
    <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="h-sticky-btn">ثبت سفارش</a>
</div>