jQuery(document).ready(function($) {
    
    // ۱. سیستم تب‌ها + اسکرول خودکار به بالا
    $('.jwc-tabs-nav li').on('click', function() {
        var tabId = $(this).data('tab');
        $('.jwc-tabs-nav li').removeClass('active');
        $(this).addClass('active');
        $('.jwc-tab-content').removeClass('active');
        $('#' + tabId).addClass('active');
        
        // وقتی کاربر تب رو عوض می‌کنه، اسکرول ناحیه محتوا رو به بالا برگردون
        $('.jwc-scrollable-area').animate({ scrollTop: 0 }, 300);
    });

    // ۲. آپلودر رسانه وردپرس
    var mediaUploader;
    $('.jwc-upload-btn').on('click', function(e) {
        e.preventDefault();
        var $input = $(this).siblings('input');
        if (mediaUploader) { mediaUploader.open(); return; }
        mediaUploader = wp.media({ title: 'انتخاب تصویر', button: { text: 'انتخاب' }, multiple: false });
        mediaUploader.on('select', function() {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $input.val(attachment.url);
        });
        mediaUploader.open();
    });

    // ۳. رنگ داینامیک داخل اینپوت‌ها هنگام تغییر
    $('input[type="color"]').on('input', function() {
        $(this).siblings('span').text($(this).val());
    });

    // ۴. ذخیره AJAX با پاپ‌آپ لوکس و اعمال زنده رنگ
    $('#jwc-settings-form').on('submit', function(e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $form.find('.jwc-btn-primary');
        var $btnText = $btn.find('.jwc-btn-text');
        var $btnIcon = $btn.find('.jwc-btn-icon');
        var $spinner = $btn.find('.jwc-spinner');

        // حالت لودینگ
        $btn.prop('disabled', true);
        $btnText.text('در حال ذخیره...');
        $btnIcon.hide();
        $spinner.show();

        var formData = $form.serializeArray();
        formData.push({ name: 'action', value: 'jwc_save_settings' });
        formData.push({ name: 'security', value: jwc_admin_obj.nonce });

        $.post(jwc_admin_obj.ajax_url, formData, function(response) {
            
            // برگرداندن دکمه به حالت اولیه
            $btn.prop('disabled', false);
            $btnText.text('ذخیره تغییرات افزونه');
            $spinner.hide();
            $btnIcon.show();

            if (response.success) {
                // نمایش پاپ‌آپ بلور موفقیت
                $('#jwcSuccessToast').addClass('active');

                // اعمال رنگ جدید به صورت زنده (بدون رفرش)
                var newColor = $('input[name="settings[primary_color]"]').val();
                document.documentElement.style.setProperty('--jwc-brand-color', newColor);

                // مخفی کردن پاپ‌آپ بعد از 2.5 ثانیه
                setTimeout(function() { 
                    $('#jwcSuccessToast').removeClass('active'); 
                }, 2500);

            } else {
                alert(response.data.message);
            }
        }).fail(function() {
            $btn.prop('disabled', false);
            $btnText.text('ذخیره تغییرات افزونه');
            $spinner.hide();
            $btnIcon.show();
            alert('خطا در ارتباط با سرور.');
        });
    });
});