jQuery(document).ready(function($) {
    
    // مدیریت پاپ‌آپ پشتیبانی
    const modal = document.querySelector('.support-modal-overlay');
    const openBtn = document.querySelector('#openSupport');
    const closeBtnFull = document.querySelector('#closeSupportFull');
    
    if (openBtn && modal) {
        openBtn.addEventListener('click', function(e) { 
            e.preventDefault(); 
            modal.classList.add('active'); 
            document.body.style.overflow = 'hidden'; 
        });

        if (closeBtnFull) {
            closeBtnFull.addEventListener('click', function(e) { 
                e.preventDefault(); 
                modal.classList.remove('active'); 
                document.body.style.overflow = ''; 
            });
        }

        modal.addEventListener('click', function(event) { 
            if (event.target === modal) {
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }

    // انیمیشن نوار پیشرفت
    if (typeof jwc_data !== 'undefined' && $('.progress-fill-line').length) {
        let prog = "0%"; 
        if (jwc_data.current_step === 'checkout') prog = "50%";
        else if (jwc_data.current_step === 'thankyou') prog = "100%";
        
        setTimeout(function() { $('.progress-fill-line').css('width', prog); }, 300);
    }

    // آپدیت لایو مبلغ نوار چسبان (Ajax)
    $(document).on('updated_cart_totals updated_cart', function() {
        var $totalElement = $('.cart_totals .order-total .woocommerce-Price-amount').last();
        if ($totalElement.length) {
            var totalHtml = $totalElement.html();
            $('.h-sticky-val').html('<span class="woocommerce-Price-amount amount">' + totalHtml + '</span>');
        }
    });

});