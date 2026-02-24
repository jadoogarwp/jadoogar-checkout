<?php 
if ( ! defined( 'ABSPATH' ) ) exit;

$status = $order->get_status();

// مقادیر پیش‌فرض (وضعیت موفق) 
$main_color = '#4caf50'; 
$bg_icon    = '#e8f5e9';
$title      = !empty($options['thankyou_success_title']) ? $options['thankyou_success_title'] : 'موفق';
$desc       = !empty($options['thankyou_success_desc']) ? $options['thankyou_success_desc'] : '';
$icon       = '<svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" fill="currentColor" viewBox="0 0 256 256"><path d="M232,128c0,12.51-17.82,21.95-22.68,33.69-4.68,11.32,1.42,30.65-7.78,39.85s-28.53,3.1-39.85,7.78C150,214.18,140.5,232,128,232s-22-17.82-33.69-22.68c-11.32-4.68-30.65,1.42-39.85-7.78s-3.1-28.53-7.78-39.85C41.82,150,24,140.5,24,128s17.82-22,22.68-33.69C51.36,83,45.26,63.66,54.46,54.46S83,51.36,94.31,46.68C106.05,41.82,115.5,24,128,24S150,41.82,161.69,46.68c11.32,4.68,30.65-1.42,39.85,7.78s3.1,28.53,7.78,39.85C214.18,106.05,232,115.5,232,128Z" opacity="0.2"></path><path d="M225.86,102.82c-3.77-3.94-7.67-8-9.14-11.57-1.36-3.27-1.44-8.69-1.52-13.94-.15-9.76-.31-20.82-8-28.51s-18.75-7.85-28.51-8c-5.25-.08-10.67-.16-13.94-1.52-3.56-1.47-7.63-5.37-11.57-9.14C146.28,23.51,138.44,16,128,16s-18.27,7.51-25.18,14.14c-3.94,3.77-8,7.67-11.57,9.14C88,40.64,82.56,40.72,77.31,40.8c-9.76.15-20.82.31-28.51,8S41,67.55,40.8,77.31c-.08,5.25-.16,10.67-1.52,13.94-1.47,3.56-5.37,7.63-9.14,11.57C23.51,109.72,16,117.56,16,128s7.51,18.27,14.14,25.18c3.77,3.94,7.67,8,9.14,11.57,1.36,3.27,1.44,8.69,1.52,13.94.15,9.76.31,20.82,8,28.51s18.75,7.85,28.51,8c5.25.08,10.67.16,13.94,1.52,3.56,1.47,7.63,5.37,11.57,9.14C109.72,232.49,117.56,240,128,240s18.27-7.51,25.18-14.14c3.94-3.77,8-7.67,11.57-9.14,3.27-1.36,8.69-1.44,13.94-1.52,9.76-.15,20.82-.31,28.51-8s7.85-18.75,8-28.51c.08-5.25.16-10.67,1.52-13.94,1.47-3.56,5.37-7.63,9.14-11.57C232.49,146.28,240,138.44,240,128S232.49,109.73,225.86,102.82Zm-11.55,39.29c-4.79,5-9.75,10.17-12.38,16.52-2.52,6.1-2.63,13.07-2.73,19.82-.1,7-.21,14.33-3.32,17.43s-10.39,3.22-17.43,3.32c-6.75.1-13.72.21-19.82,2.73-6.35,2.63-11.52,7.59-16.52,12.38S132,224,128,224s-9.15-4.92-14.11-9.69-10.17-9.75-16.52-12.38c-6.1-2.52-13.07-2.63-19.82-2.73-7-.1-14.33-.21-17.43-3.32s-3.22-10.39-3.32-17.43c-.1-6.75-.21-13.72-2.73-19.82-2.63-6.35-7.59-11.52-12.38-16.52S32,132,32,128s4.92-9.15,9.69-14.11,9.75-10.17,12.38-16.52c2.52-6.1,2.63-13.07,2.73-19.82.1-7,.21-14.33,3.32-17.43S70.51,56.9,77.55,56.8c6.75-.1,13.72-.21,19.82-2.73,6.35-2.63,11.52-7.59,16.52-12.38S124,32,128,32s9.15,4.92,14.11,9.69,10.17,9.75,16.52,12.38c6.1,2.52,13.07,2.63,19.82,2.73,7,.1,14.33.21,17.43,3.32s3.22,10.39,3.32,17.43c.1,6.75.21,13.72,2.73,19.82,2.63,6.35,7.59,11.52,12.38,16.52S224,124,224,128,219.08,137.15,214.31,142.11ZM173.66,98.34a8,8,0,0,1,0,11.32l-56,56a8,8,0,0,1-11.32,0l-24-24a8,8,0,0,1,11.32-11.32L112,148.69l50.34-50.35A8,8,0,0,1,173.66,98.34Z"></path></svg>';

$btn_text = "پیگیری سفارش";
$btn_link = esc_url( wc_get_page_permalink( 'myaccount' ) );

// منطق مجزا برای "در انتظار بررسی" (On Hold) با آیکون جدید
if ( $status === 'on-hold' ) {
    $main_color = '#3b82f6'; $bg_icon = '#eff6ff'; // تم رنگی آبی
    $title = !empty($options['thankyou_onhold_title']) ? $options['thankyou_onhold_title'] : 'در انتظار بررسی';
    $desc  = !empty($options['thankyou_onhold_desc']) ? $options['thankyou_onhold_desc'] : '';
    // آیکون دست (در انتظار)
    $icon = '<svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" fill="currentColor" viewBox="0 0 256 256"><path d="M208,116v36a80,80,0,0,1-160,0V76a20,20,0,0,1,40,0V44a20,20,0,0,1,40,0V60a20,20,0,0,1,40,0v56a20,20,0,0,1,40,0Z" opacity="0.2"></path><path d="M188,88a27.75,27.75,0,0,0-12,2.71V60a28,28,0,0,0-41.36-24.6A28,28,0,0,0,80,44v6.71A27.75,27.75,0,0,0,68,48,28,28,0,0,0,40,76v76a88,88,0,0,0,176,0V116A28,28,0,0,0,188,88Zm12,64a72,72,0,0,1-144,0V76a12,12,0,0,1,24,0v44a8,8,0,0,0,16,0V44a12,12,0,0,1,24,0v68a8,8,0,0,0,16,0V60a12,12,0,0,1,24,0v68.67A48.08,48.08,0,0,0,120,176a8,8,0,0,0,16,0,32,32,0,0,1,32-32,8,8,0,0,0,8-8V116a12,12,0,0,1,24,0Z"></path></svg>';

} elseif ( $status === 'pending' ) {
    $main_color = '#f39c12'; $bg_icon = '#fff9e6';
    $title = !empty($options['thankyou_pending_title']) ? $options['thankyou_pending_title'] : 'در انتظار پرداخت';
    $desc  = !empty($options['thankyou_pending_desc']) ? $options['thankyou_pending_desc'] : '';
    $btn_text = "پرداخت سفارش";
    $btn_link = esc_url( $order->get_checkout_payment_url() );
    
    // آیکون در انتظار پرداخت 
    $icon = '<svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" fill="currentColor" viewBox="0 0 256 256"><path d="M224,128a96,96,0,1,1-96-96A96,96,0,0,1,224,128Z" opacity="0.2"></path><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm64-88a8,8,0,0,1-8,8H128a8,8,0,0,1-8-8V72a8,8,0,0,1,16,0v48h48A8,8,0,0,1,192,128Z"></path></svg>';

} elseif ( $status === 'failed' ) {
    $main_color = '#e53935'; $bg_icon = '#ffebee';
    $title = !empty($options['thankyou_failed_title']) ? $options['thankyou_failed_title'] : 'پرداخت ناموفق';
    $desc  = !empty($options['thankyou_failed_desc']) ? $options['thankyou_failed_desc'] : '';
    $btn_text = "تلاش مجدد";
    $btn_link = esc_url( $order->get_checkout_payment_url() );
    
    // آیکون خطا در پرداخت 
    $icon = '<svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" fill="currentColor" viewBox="0 0 256 256"><path d="M224,128a96,96,0,1,1-96-96A96,96,0,0,1,224,128Z" opacity="0.2"></path><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216ZM80,108a12,12,0,1,1,12,12A12,12,0,0,1,80,108Zm96,0a12,12,0,1,1-12-12A12,12,0,0,1,176,108Zm-1.08,64a8,8,0,1,1-13.84,8c-7.47-12.91-19.21-20-33.08-20s-25.61,7.1-33.08,20a8,8,0,1,1-13.84-8c10.29-17.79,27.39-28,46.92-28S164.63,154.2,174.92,172Z"></path></svg>';

} elseif ( $status === 'cancelled' || $status === 'refunded' ) {
    $main_color = '#7f8c8d'; $bg_icon = '#f4f4f4';
    
    if ( $status === 'cancelled' ) {
        $title = !empty($options['thankyou_cancel_title']) ? $options['thankyou_cancel_title'] : 'لغو شد';
        $desc  = !empty($options['thankyou_cancel_desc']) ? $options['thankyou_cancel_desc'] : '';
    } else {
        $main_color = '#9b59b6'; $bg_icon = '#f5eef8';
        $title = "سفارش مسترد شده";
        $desc  = "این سفارش لغو و مبلغ برگشت داده شد.";
    }

    // آیکون لغو شده و مسترد شده 
    $icon = '<svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" fill="currentColor" viewBox="0 0 256 256"><path d="M224,56V208l-32-16-32,16-32-16L96,208,64,192,32,208V56a8,8,0,0,1,8-8H216A8,8,0,0,1,224,56Z" opacity="0.2"></path><path d="M216,40H40A16,16,0,0,0,24,56V208a8,8,0,0,0,11.58,7.15L64,200.94l28.42,14.21a8,8,0,0,0,7.16,0L128,200.94l28.42,14.21a8,8,0,0,0,7.16,0L192,200.94l28.42,14.21A8,8,0,0,0,232,208V56A16,16,0,0,0,216,40Zm0,155.06-20.42-10.22a8,8,0,0,0-7.16,0L160,199.06l-28.42-14.22a8,8,0,0,0-7.16,0L96,199.06,67.58,184.84a8,8,0,0,0-7.16,0L40,195.06V56H216ZM98.34,138.34,116.69,120,98.34,101.66a8,8,0,0,1,11.32-11.32L128,108.69l18.34-18.35a8,8,0,0,1,11.32,11.32L139.31,120l18.35,18.34a8,8,0,0,1-11.32,11.32L128,131.31l-18.34,18.35a8,8,0,0,1-11.32-11.32Z"></path></svg>';
}
?>

<div class="jwc-thank-card">
    <div class="jwc-icon" style="background: <?php echo esc_attr($bg_icon); ?>; color: <?php echo esc_attr($main_color); ?>;">
        <?php echo $icon; ?>
    </div>
    <h2 class="jwc-thank-title"><?php echo esc_html($title); ?></h2>
    <p class="jwc-thank-desc"><?php echo esc_html($desc); ?></p>

    <table class="jwc-table">
        <thead>
            <tr>
                <th>محصول</th>
                <th>جمع</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ( $order->get_items() as $item ) : ?>
            <tr>
                <td><?php echo esc_html( $item->get_name() ); ?> <small style="color:var(--jwc-primary-color)">(<?php echo esc_html( $item->get_quantity() ); ?> عدد)</small></td>
                <td><?php echo wp_kses_post( wc_price($item->get_total()) ); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="jwc-thank-footer">
        <div class="jwc-footer-info">
            <span>شماره سفارش:</span>
            <strong style="direction:ltr;">#<?php echo esc_html( $order->get_order_number() ); ?></strong>
        </div>
        <div class="jwc-footer-info">
            <span>تاریخ ثبت:</span>
            <strong><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></strong>
        </div>
        <div class="jwc-footer-info jwc-total-row">
            <span>مبلغ نهایی:</span>
            <strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong>
        </div>
    </div>
    
    <div style="margin-top: 25px;">
        <a href="<?php echo esc_url( $btn_link ); ?>" class="btn-action"><?php echo esc_html( $btn_text ); ?></a>
    </div>
</div>