<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$options = JWC_Options::get_all();

$hex = $options['primary_color'];
list($r, $g, $b) = sscanf($hex, "#%02x%02x%02x");
?>
<style>
    :root {
        --jwc-brand-color: <?php echo esc_attr($hex); ?>;
        --jwc-brand-rgb: <?php echo "$r, $g, $b"; ?>;
    }
</style>

<div class="jwc-premium-admin-wrap">
    <div class="jwc-app-container">
        <aside class="jwc-app-sidebar">
            <div class="jwc-sidebar-header">
                <div class="jwc-brand-logo"><img src="<?php echo esc_url( JWC_PLUGIN_URL . 'assets/images/jadoogar.svg' ); ?>" alt="Jadoogar WP"></div>
                <div class="jwc-brand-info">
                    <h2>جادوگر وردپرس</h2>
                    <span>نسخه ۲.۰.۰</span>
                </div>
            </div>
            <ul class="jwc-tabs-nav">
                <li class="active" data-tab="tab-general"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg> تنظیمات عمومی</li>
                <li data-tab="tab-support"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg> پشتیبانی (پاپ‌آپ)</li>
                <li data-tab="tab-thankyou"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> صفحه تشکر</li>
            </ul>
            <div class="jwc-sidebar-footer"><p>نیاز به راهنمایی دارید؟</p><a href="https://jadoogarwp.com" target="_blank">مستندات افزونه</a></div>
        </aside>

        <main class="jwc-app-main">
            <form id="jwc-settings-form">
                <div class="jwc-scrollable-area">
                    
                    <div class="jwc-tab-content active" id="tab-general">
                        <div class="jwc-page-header"><h1>تنظیمات عمومی و شخصی‌سازی</h1><p>رنگ‌بندی، لوگو و متون مراحل پرداخت را متناسب با برند خود تنظیم کنید.</p></div>
                        
                        <div class="jwc-card">
                            <h3>هویت بصری</h3>
                            <div class="jwc-equal-grid">
                                <div class="jwc-input-group"><label>رنگ سازمانی (تِم افزونه)</label><div class="jwc-color-control"><input type="color" name="settings[primary_color]" value="<?php echo esc_attr( $options['primary_color'] ); ?>"><span dir="ltr"><?php echo esc_attr( $options['primary_color'] ); ?></span></div></div>
                                <div class="jwc-input-group"><label>لوگو اختصاصی صفحه پرداخت</label><div class="jwc-upload-control"><input type="url" name="settings[logo_url]" value="<?php echo esc_url( $options['logo_url'] ); ?>" dir="ltr" placeholder="https://..."><button type="button" class="jwc-upload-btn">انتخاب</button></div></div>
                            </div>
                        </div>

                        <div class="jwc-card">
                            <h3>تنظیمات حالت تاریک (Dark Mode)</h3>
                            <div class="jwc-input-group" style="margin-bottom: 25px;">
                                <label>وضعیت نمایش</label>
                                <select name="settings[dark_mode]">
                                    <option value="auto" <?php selected($options['dark_mode'], 'auto'); ?>>هوشمند (تشخیص خودکار سیستم کاربر)</option>
                                    <option value="light" <?php selected($options['dark_mode'], 'light'); ?>>غیرفعال (همیشه روشن)</option>
                                    <option value="dark" <?php selected($options['dark_mode'], 'dark'); ?>>فعال (همیشه تاریک)</option>
                                </select>
                            </div>
                            <div class="jwc-equal-grid">
                                <div class="jwc-input-group">
                                    <label>رنگ پس‌زمینه (Dark Background)</label>
                                    <div class="jwc-color-control"><input type="color" name="settings[dark_bg_color]" value="<?php echo esc_attr( $options['dark_bg_color'] ); ?>"><span dir="ltr"><?php echo esc_attr( $options['dark_bg_color'] ); ?></span></div>
                                </div>
                                <div class="jwc-input-group">
                                    <label>رنگ باکس‌ها (Dark Surface)</label>
                                    <div class="jwc-color-control"><input type="color" name="settings[dark_card_color]" value="<?php echo esc_attr( $options['dark_card_color'] ); ?>"><span dir="ltr"><?php echo esc_attr( $options['dark_card_color'] ); ?></span></div>
                                </div>
                            </div>
                            <div class="jwc-input-group" style="margin-top: 20px;">
                                <label>رنگ متن‌ها (Dark Text)</label>
                                <div class="jwc-color-control"><input type="color" name="settings[dark_text_color]" value="<?php echo esc_attr( $options['dark_text_color'] ); ?>"><span dir="ltr"><?php echo esc_attr( $options['dark_text_color'] ); ?></span></div>
                            </div>
                        </div>

                        <div class="jwc-card">
                            <h3>تنظیمات موبایل</h3>
                            <div class="jwc-input-group"><label>فاصله نوار چسبان از پایین صفحه (پیکسل)</label><input type="number" name="settings[sticky_bottom_margin]" value="<?php echo esc_attr( $options['sticky_bottom_margin'] ); ?>" dir="ltr" placeholder="0"><small>اگر قالب شما در موبایل منوی ناوبری پایینی دارد، مقدار آن را وارد کنید (مثلاً 60) تا نوار دکمه خرید روی آن قرار نگیرد.</small></div>
                        </div>
                        <div class="jwc-card">
                            <h3>عناوین مراحل پرداخت</h3>
                            <div class="jwc-equal-grid">
                                <div class="jwc-input-group"><label>متن دکمه پشتیبانی</label><input type="text" name="settings[text_support_btn]" value="<?php echo esc_attr( $options['text_support_btn'] ); ?>"></div>
                                <div class="jwc-input-group"><label>مرحله اول (سبد خرید)</label><input type="text" name="settings[text_step_cart]" value="<?php echo esc_attr( $options['text_step_cart'] ); ?>"></div>
                            </div>
                            <div class="jwc-equal-grid" style="margin-top: 20px;">
                                <div class="jwc-input-group"><label>مرحله دوم (پرداخت)</label><input type="text" name="settings[text_step_checkout]" value="<?php echo esc_attr( $options['text_step_checkout'] ); ?>"></div>
                                <div class="jwc-input-group"><label>مرحله سوم (تکمیل)</label><input type="text" name="settings[text_step_thankyou]" value="<?php echo esc_attr( $options['text_step_thankyou'] ); ?>"></div>
                            </div>
                        </div>
                    </div>

                    <div class="jwc-tab-content" id="tab-support">
                        <div class="jwc-page-header"><h1>راه‌های ارتباطی</h1><p>اطلاعات پشتیبانی را وارد کنید. پر نکردن هر فیلد باعث مخفی شدن آن بخش در پاپ‌آپ می‌شود.</p></div>
                        <div class="jwc-support-grid">
                            <div class="jwc-support-card"><div class="jwc-sup-header"><img src="<?php echo esc_url( JWC_PLUGIN_URL . 'assets/images/telegram.png' ); ?>" alt="Telegram"><h4>تلگرام</h4></div><div class="jwc-input-group"><label>عنوان نمایشی</label><input type="text" name="settings[sup_tel_title]" value="<?php echo esc_attr($options['sup_tel_title']); ?>"></div><div class="jwc-input-group"><label>لینک چت (ID)</label><input type="url" name="settings[sup_tel_link]" value="<?php echo esc_url($options['sup_tel_link']); ?>" dir="ltr" placeholder="https://t.me/..."></div></div>
                            <div class="jwc-support-card"><div class="jwc-sup-header"><img src="<?php echo esc_url( JWC_PLUGIN_URL . 'assets/images/whatsapp.png' ); ?>" alt="WhatsApp"><h4>واتس‌اپ</h4></div><div class="jwc-input-group"><label>عنوان نمایشی</label><input type="text" name="settings[sup_wa_title]" value="<?php echo esc_attr($options['sup_wa_title']); ?>"></div><div class="jwc-input-group"><label>لینک چت</label><input type="url" name="settings[sup_wa_link]" value="<?php echo esc_url($options['sup_wa_link']); ?>" dir="ltr" placeholder="https://wa.me/..."></div></div>
                            <div class="jwc-support-card"><div class="jwc-sup-header"><img src="<?php echo esc_url( JWC_PLUGIN_URL . 'assets/images/rubika.png' ); ?>" alt="Rubika"><h4>روبیکا</h4></div><div class="jwc-input-group"><label>عنوان نمایشی</label><input type="text" name="settings[sup_rub_title]" value="<?php echo esc_attr($options['sup_rub_title']); ?>"></div><div class="jwc-input-group"><label>لینک چت</label><input type="url" name="settings[sup_rub_link]" value="<?php echo esc_url($options['sup_rub_link']); ?>" dir="ltr" placeholder="https://rubika.ir/..."></div></div>
                            <div class="jwc-support-card"><div class="jwc-sup-header"><img src="<?php echo esc_url( JWC_PLUGIN_URL . 'assets/images/phone.png' ); ?>" alt="Phone"><h4>تماس تلفنی</h4></div><div class="jwc-equal-grid"><div class="jwc-input-group"><label>عنوان</label><input type="text" name="settings[sup_phone_title]" value="<?php echo esc_attr($options['sup_phone_title']); ?>"></div><div class="jwc-input-group"><label>توضیح کوتاه</label><input type="text" name="settings[sup_phone_desc]" value="<?php echo esc_attr($options['sup_phone_desc']); ?>"></div></div><div class="jwc-input-group"><label>شماره تماس (فقط عدد)</label><input type="text" name="settings[sup_phone_link]" value="<?php echo esc_attr($options['sup_phone_link']); ?>" dir="ltr" placeholder="0912..."></div></div>
                        </div>
                    </div>

                    <div class="jwc-tab-content" id="tab-thankyou">
                        <div class="jwc-page-header"><h1>شخصی‌سازی صفحه تشکر</h1><p>پیام‌های نمایش داده شده پس از ثبت سفارش را به صورت مجزا برای هر وضعیت مدیریت کنید.</p></div>

                        <div class="jwc-status-box jwc-success">
                            <div class="jwc-status-header"><div class="jwc-status-badge"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div><div><h4>وضعیت: پرداخت موفق</h4><span>پیامی که پس از تکمیل موفقیت‌آمیز تراکنش نمایش داده می‌شود.</span></div></div>
                            <div class="jwc-status-fields"><div class="jwc-equal-grid"><div class="jwc-input-group"><label>عنوان اصلی</label><input type="text" name="settings[thankyou_success_title]" value="<?php echo esc_attr( $options['thankyou_success_title'] ); ?>"></div><div class="jwc-input-group"><label>متن توضیحات</label><textarea name="settings[thankyou_success_desc]" rows="2"><?php echo esc_textarea( $options['thankyou_success_desc'] ); ?></textarea></div></div></div>
                        </div>

                        <div class="jwc-status-box jwc-info">
                            <div class="jwc-status-header"><div class="jwc-status-badge"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 256 256"><path d="M208,116v36a80,80,0,0,1-160,0V76a20,20,0,0,1,40,0V44a20,20,0,0,1,40,0V60a20,20,0,0,1,40,0v56a20,20,0,0,1,40,0Z" opacity="0.2"></path><path d="M188,88a27.75,27.75,0,0,0-12,2.71V60a28,28,0,0,0-41.36-24.6A28,28,0,0,0,80,44v6.71A27.75,27.75,0,0,0,68,48,28,28,0,0,0,40,76v76a88,88,0,0,0,176,0V116A28,28,0,0,0,188,88Zm12,64a72,72,0,0,1-144,0V76a12,12,0,0,1,24,0v44a8,8,0,0,0,16,0V44a12,12,0,0,1,24,0v68a8,8,0,0,0,16,0V60a12,12,0,0,1,24,0v68.67A48.08,48.08,0,0,0,120,176a8,8,0,0,0,16,0,32,32,0,0,1,32-32,8,8,0,0,0,8-8V116a12,12,0,0,1,24,0Z"></path></svg></div><div><h4>وضعیت: در انتظار بررسی (کارت به کارت)</h4><span>پیامی که برای سفارش‌های نیازمند تایید نمایش داده می‌شود.</span></div></div>
                            <div class="jwc-status-fields"><div class="jwc-equal-grid"><div class="jwc-input-group"><label>عنوان اصلی</label><input type="text" name="settings[thankyou_onhold_title]" value="<?php echo esc_attr( $options['thankyou_onhold_title'] ); ?>"></div><div class="jwc-input-group"><label>متن توضیحات</label><textarea name="settings[thankyou_onhold_desc]" rows="2"><?php echo esc_textarea( $options['thankyou_onhold_desc'] ); ?></textarea></div></div></div>
                        </div>

                        <div class="jwc-status-box jwc-warning">
                            <div class="jwc-status-header"><div class="jwc-status-badge"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg></div><div><h4>وضعیت: در انتظار پرداخت</h4><span>پیامی که برای سفارش‌های ثبت شده اما پرداخت نشده نمایش داده می‌شود.</span></div></div>
                            <div class="jwc-status-fields"><div class="jwc-equal-grid"><div class="jwc-input-group"><label>عنوان اصلی</label><input type="text" name="settings[thankyou_pending_title]" value="<?php echo esc_attr( $options['thankyou_pending_title'] ); ?>"></div><div class="jwc-input-group"><label>متن توضیحات</label><textarea name="settings[thankyou_pending_desc]" rows="2"><?php echo esc_textarea( $options['thankyou_pending_desc'] ); ?></textarea></div></div></div>
                        </div>
                        
                        <div class="jwc-status-box jwc-error">
                            <div class="jwc-status-header"><div class="jwc-status-badge"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></div><div><h4>وضعیت: پرداخت ناموفق</h4><span>پیامی که در صورت بروز خطا در درگاه بانکی نمایش داده می‌شود.</span></div></div>
                            <div class="jwc-status-fields"><div class="jwc-equal-grid"><div class="jwc-input-group"><label>عنوان اصلی</label><input type="text" name="settings[thankyou_failed_title]" value="<?php echo esc_attr( $options['thankyou_failed_title'] ); ?>"></div><div class="jwc-input-group"><label>متن توضیحات</label><textarea name="settings[thankyou_failed_desc]" rows="2"><?php echo esc_textarea( $options['thankyou_failed_desc'] ); ?></textarea></div></div></div>
                        </div>

                        <div class="jwc-status-box jwc-gray">
                            <div class="jwc-status-header"><div class="jwc-status-badge"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"></path><polyline points="21 3 21 8 16 8"></polyline></svg></div><div><h4>وضعیت: سفارش لغو شد</h4><span>پیامی که در صورت انصراف از خرید نمایش داده می‌شود.</span></div></div>
                            <div class="jwc-status-fields"><div class="jwc-equal-grid"><div class="jwc-input-group"><label>عنوان اصلی</label><input type="text" name="settings[thankyou_cancel_title]" value="<?php echo esc_attr( $options['thankyou_cancel_title'] ); ?>"></div><div class="jwc-input-group"><label>متن توضیحات</label><textarea name="settings[thankyou_cancel_desc]" rows="2"><?php echo esc_textarea( $options['thankyou_cancel_desc'] ); ?></textarea></div></div></div>
                        </div>
                    </div>
                </div>

                <div class="jwc-app-footer">
                    <button type="submit" class="jwc-btn-primary">
                        <span class="jwc-btn-text">ذخیره تغییرات افزونه</span>
                        <svg class="jwc-btn-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <div class="jwc-spinner" style="display: none;"></div>
                    </button>
                    <div class="jwc-ajax-message" style="margin-right: 15px;"></div>
                </div>
            </form>
        </main>
    </div>
</div>

<div class="jwc-success-toast-overlay" id="jwcSuccessToast">
    <div class="jwc-toast-content">
        <div class="jwc-toast-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
        <h4 class="jwc-toast-title">زنده باد</h4>
        <p class="jwc-toast-text">جادوی شما با موفقیت انجام شد.</p>
    </div>
</div>