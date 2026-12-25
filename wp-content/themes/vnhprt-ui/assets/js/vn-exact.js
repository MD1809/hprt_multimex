jQuery(function ($) {

    function revealSection($sec, delay) {
        if ($sec.length && !$sec.data('revealed')) {
            $sec.data('revealed', true);
            if (typeof animateList === 'function') {
                animateList($sec[0], delay || 150);
            } else {
                $sec.find('.animate').css('opacity', 1);
            }
        }
    }

    function runCounters() {
        $('.timer1').each(function () {
            var $el = $(this);
            if (!$el.data('counted') && typeof $.fn.countTo === 'function') {
                $el.data('counted', true);
                $el.countTo();
            }
        });
    }

    function checkScrollSections() {
        var winBottom = $(window).scrollTop() + $(window).height() + 120;
        $('.uc-index-3, .uc-index-4').each(function () {
            if ($(this).offset().top < winBottom) {
                revealSection($(this), 150);
                if ($(this).hasClass('uc-index-4')) {
                    runCounters();
                }
            }
        });
    }
    checkScrollSections();
    $(window).on('scroll', checkScrollSections);

    if ($('.uc-index-1 .swiper-container').length && typeof Swiper !== 'undefined') {
        new Swiper('.uc-index-1 .swiper-container', {
            pagination: { el: '.swiper-pagination', clickable: true },
            autoplay: { delay: 5000, disableOnInteraction: false },
            loop: true
        });
    }

    if ($('.uc-productDetail-1 .swiper-container').length && typeof Swiper !== 'undefined') {
        $('.uc-productDetail-1 .swiper-container').each(function () {
            var $c = $(this);
            new Swiper(this, {
                pagination: { el: $c.find('.swiper-pagination')[0], clickable: true },
                navigation: {
                    nextEl: $c.find('.swiper-button-next')[0],
                    prevEl: $c.find('.swiper-button-prev')[0]
                },
                loop: $c.find('.swiper-slide').length > 1
            });
        });
    }

    $('.uc-productDetail-1-filter .operate .item').on('click', function () {
        var $this = $(this);
        var target = $this.data('target');
        $this.addClass('on').siblings().removeClass('on');
        if (target === '#sec-inquiry') {
            if ($(target).length) {
                $('html, body').animate({ scrollTop: $(target).offset().top - 120 }, 450);
            }
            return;
        }
        var $panels = $('.productDetail-bd .productDetail-bd-con');
        if ($panels.length && $(target).length) {
            $panels.hide();
            $(target).fadeIn(200);
            $('html, body').animate({ scrollTop: $('.productDetail-bd').offset().top - 180 }, 350);
        }
    });

    $('.uc-solution-2 .item .btns, .uc-solution-2 .item .g-titleLine a').on('click', function (e) {
        e.preventDefault();
        var $item = $(this).closest('.item');
        $item.toggleClass('on');
        $item.find('.part2').slideToggle(250);
    });

    $('#floatShow').on('click', function (e) {
        e.preventDefault();
        $('#onlineService').stop(true, true).slideDown(220);
        $('#floatShow').hide();
        $('#floatHide').show();
    });
    $('#floatHide').on('click', function (e) {
        e.preventDefault();
        $('#onlineService').stop(true, true).slideUp(220);
        $('#floatHide').hide();
        $('#floatShow').show();
    });

    if (localStorage.getItem('hprt_vn_cookie_ok') === '1') {
        $('#wqk-uc-alert').removeClass('uc-show').hide();
    }
    $(document).on('click', '#wqk-close, #wqk-uc-alert .btn-close', function (e) {
        e.preventDefault();
        localStorage.setItem('hprt_vn_cookie_ok', '1');
        $('#wqk-uc-alert').fadeOut(250, function () { $(this).removeClass('uc-show'); });
    });

    $('.hprt-nav-search-input, .hprt-nav-mob-hprt-nav-search-input').on('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            var kw = $.trim($(this).val());
            if (kw) {
                window.location.href = (window.hprtVnConfig ? window.hprtVnConfig.homeUrl : '/') + '?s=' + encodeURIComponent(kw);
            }
        }
    });
    $('.hprt-nav-mob-search-btn').on('click', function (e) {
        e.preventDefault();
        var kw = $.trim($('.hprt-nav-mob-hprt-nav-search-input').val());
        if (kw) {
            window.location.href = (window.hprtVnConfig ? window.hprtVnConfig.homeUrl : '/') + '?s=' + encodeURIComponent(kw);
        }
    });

    $(document).on('submit', '.hprt-ajax-quote-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $fb = $form.find('.hprt-ajax-feedback');
        var $btn = $form.find('[type="submit"]');
        var ajaxUrl = window.hprtVnConfig ? window.hprtVnConfig.ajaxUrl : '/wp-admin/admin-ajax.php';

        $btn.prop('disabled', true);
        $fb.removeClass('is-ok is-err').text('Đang gửi yêu cầu...').show();

        $.ajax({
            url: ajaxUrl,
            type: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            success: function (res) {
                if (res && res.success) {
                    $fb.addClass('is-ok').text(res.data && res.data.message ? res.data.message : 'Đã gửi thành công!');
                    $form[0].reset();
                } else {
                    $fb.addClass('is-err').text((res && res.data && res.data.message) ? res.data.message : 'Vui lòng kiểm tra lại thông tin.');
                }
            },
            error: function () {
                $fb.addClass('is-err').text('Không thể gửi yêu cầu lúc này. Vui lòng gọi Hotline Multimex.');
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    $(document).on('submit', 'footer .subscribe', function (e) {
        e.preventDefault();
        var email = $.trim($('#sub_email').val());
        if (!email || email.indexOf('@') === -1) {
            $('.sub_email_res').css('color', '#f36f2f').text('Vui lòng nhập email hợp lệ.');
            return;
        }
        $('.sub_email_res').css('color', '#4ade80').text('Cảm ơn bạn đã đăng ký nhận tin từ HPRT Việt Nam!');
        $('#sub_email').val('');
    });

    $('#s_model').on('input', function () {
        var q = $.trim($(this).val()).toLowerCase();
        $('.hprt-dl-row').each(function () {
            var hay = ($(this).data('search') || '').toString().toLowerCase();
            $(this).toggle(!q || hay.indexOf(q) !== -1);
        });
    });
});
