<?php 
if ( ! defined( 'ABSPATH' ) ) exit;

$back_url = is_wc_endpoint_url( 'order-received' ) ? home_url() : (wp_get_referer() ?: home_url('/cart/'));
$logo_url = !empty($options['logo_url']) ? $options['logo_url'] : '';
$support_btn_text = !empty($options['text_support_btn']) ? $options['text_support_btn'] : 'پشتیبانی';
?>
<div class="jwc-full-header">
    <div class="jwc-header-container">
        <div class="jwc-logo">
            <a href="<?php echo esc_url( home_url() ); ?>">
                <?php if($logo_url): ?>
                    <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo('name') ); ?>">
                <?php else: ?>
                    <strong style="color:var(--jwc-primary-color); font-size:18px;"><?php echo esc_html( get_bloginfo('name') ); ?></strong>
                <?php endif; ?>
            </a>
        </div>
        <div class="jwc-header-left">
            <button class="support-trigger-btn" id="openSupport">
                <div class="status-dot-wrapper"><div class="status-dot"></div><div class="status-dot-pulse"></div></div>
                <span><?php echo esc_html( $support_btn_text ); ?></span>
            </button>
            <a href="<?php echo esc_url( $back_url ); ?>" class="jwc-back-link">بازگشت</a>
        </div>
    </div>
</div>

<div class="support-modal-overlay" id="supportModal">
    <div class="support-modal-content">
        <div class="jwc-modal-drag-handle"></div>
        
        <h3 class="jwc-modal-title">مرکز پشتیبانی</h3>
        <ul class="jwc-sup-list">

            <?php if(!empty($options['sup_tel_link'])): ?>
            <li class="jwc-sup-item">
                <a class="jwc-sup-btn" href="<?php echo esc_url($options['sup_tel_link']); ?>" target="_blank">
                    <div class="jwc-sup-icon"><img src="<?php echo esc_url( JWC_PLUGIN_URL . 'assets/images/telegram.png' ); ?>" alt="Telegram"></div>
                    <div class="jwc-sup-text"><p><?php echo esc_html($options['sup_tel_title']); ?></p></div>
                    <svg class="jwc-sup-arrow" viewBox="0 0 24 24"><path d="M11.67 3.87 9.9 2.1 0 12l9.9 9.9 1.77-1.77L3.54 12z"></path></svg>
                </a>
            </li>
            <?php endif; ?>

            <?php if(!empty($options['sup_wa_link'])): ?>
            <li class="jwc-sup-item">
                <a class="jwc-sup-btn" href="<?php echo esc_url($options['sup_wa_link']); ?>" target="_blank">
                    <div class="jwc-sup-icon"><img src="<?php echo esc_url( JWC_PLUGIN_URL . 'assets/images/whatsapp.png' ); ?>" alt="WhatsApp"></div>
                    <div class="jwc-sup-text"><p><?php echo esc_html($options['sup_wa_title']); ?></p></div>
                    <svg class="jwc-sup-arrow" viewBox="0 0 24 24"><path d="M11.67 3.87 9.9 2.1 0 12l9.9 9.9 1.77-1.77L3.54 12z"></path></svg>
                </a>
            </li>
            <?php endif; ?>

            <?php if(!empty($options['sup_rub_link'])): ?>
            <li class="jwc-sup-item">
                <a class="jwc-sup-btn" href="<?php echo esc_url($options['sup_rub_link']); ?>" target="_blank">
                    <div class="jwc-sup-icon"><img src="<?php echo esc_url( JWC_PLUGIN_URL . 'assets/images/rubika.png' ); ?>" alt="Rubika"></div>
                    <div class="jwc-sup-text"><p><?php echo esc_html($options['sup_rub_title']); ?></p></div>
                    <svg class="jwc-sup-arrow" viewBox="0 0 24 24"><path d="M11.67 3.87 9.9 2.1 0 12l9.9 9.9 1.77-1.77L3.54 12z"></path></svg>
                </a>
            </li>
            <?php endif; ?>

            <?php if(!empty($options['sup_phone_link'])): ?>
            <li class="jwc-sup-item">
                <a class="jwc-sup-btn" href="tel:<?php echo esc_attr($options['sup_phone_link']); ?>">
                    <div class="jwc-sup-icon"><img src="<?php echo esc_url( JWC_PLUGIN_URL . 'assets/images/phone.png' ); ?>" alt="Phone"></div>
                    <div class="jwc-sup-text">
                        <p><?php echo esc_html($options['sup_phone_title']); ?></p>
                        <span><?php echo esc_html($options['sup_phone_desc']); ?></span>
                    </div>
                    <div class="jwc-phone-number"><?php echo esc_html($options['sup_phone_link']); ?></div>
                    <svg class="jwc-sup-arrow" viewBox="0 0 24 24"><path d="M11.67 3.87 9.9 2.1 0 12l9.9 9.9 1.77-1.77L3.54 12z"></path></svg>
                </a>
            </li>
            <?php endif; ?>

        </ul>
        <button class="modal-close-full-btn" id="closeSupportFull">متوجه شدم؛ بستن</button>
    </div>
</div>