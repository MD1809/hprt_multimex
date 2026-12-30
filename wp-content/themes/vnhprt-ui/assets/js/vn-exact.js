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
    $(window).on('scroll load', checkScrollSections);

    if ('IntersectionObserver' in window) {
        var secObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    var $sec = $(entry.target);
                    revealSection($sec, 150);
                    if ($sec.hasClass('uc-index-4')) {
                        runCounters();
                    }
                    secObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.05 });
        $('.uc-index-3, .uc-index-4').each(function () {
            secObserver.observe(this);
        });
    }

    setTimeout(function () {
        $('.uc-index-3, .uc-index-4').each(function () {
            if (!$(this).data('revealed')) {
                $(this).find('.animate').css('opacity', 1);
            }
        });
    }, 1200);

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
            var $bar = $('.uc-productDetail-1-filter');
            var barBottom = $bar.length ? ($bar.position().top + $bar.outerHeight()) : 180;
            var offsetTop = Math.max(0, $('.productDetail-bd').offset().top - barBottom);
            $('html, body').animate({ scrollTop: offsetTop }, 350);
        }
    });

    $('.uc-solution-2 .item .btns').on('click keydown', function (e) {
        if (e.type === 'keydown' && e.key !== 'Enter' && e.key !== ' ') return;
        e.preventDefault();
        var $btn = $(this);
        var $item = $btn.closest('.item');
        $item.toggleClass('on');
        $btn.attr('aria-expanded', $item.hasClass('on') ? 'true' : 'false');
        $item.find('.part2').slideToggle(250);
    });

    $('#floatShow').on('click', function (e) {
        e.preventDefault();
        $('#onlineService').stop(true, true).slideDown(220);
        $('#floatShow').hide();
        $('#floatHide').css('display', 'flex');
    });
    $('#floatHide').on('click', function (e) {
        e.preventDefault();
        $('#onlineService').stop(true, true).slideUp(220);
        $('#floatHide').hide();
        $('#floatShow').css('display', 'flex');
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
        var $form = $(this);
        var $btn = $form.find('.sub_submit');
        var $res = $('.sub_email_res');
        var email = $.trim($('#sub_email').val());
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

        if (!email || !emailRegex.test(email)) {
            $res.css('color', '#f36f2f').text('Vui lòng nhập địa chỉ email hợp lệ.');
            return;
        }

        var ajaxUrl = window.hprtVnConfig ? window.hprtVnConfig.ajaxUrl : '/wp-admin/admin-ajax.php';
        var nonce = window.hprtVnConfig ? window.hprtVnConfig.nonce : '';

        $btn.prop('disabled', true);
        $res.css('color', '#ccc').text('Đang gửi...');

        $.ajax({
            url: ajaxUrl,
            type: 'POST',
            data: {
                action: 'hprt_subscribe_newsletter',
                nonce: nonce,
                email: email
            },
            dataType: 'json',
            success: function (res) {
                if (res && res.success) {
                    $res.css('color', '#4ade80').text(res.data && res.data.message ? res.data.message : 'Cảm ơn bạn đã đăng ký nhận tin từ HPRT Việt Nam!');
                    $('#sub_email').val('');
                } else {
                    $res.css('color', '#f36f2f').text((res && res.data && res.data.message) ? res.data.message : 'Vui lòng nhập địa chỉ email hợp lệ.');
                }
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message)
                    ? xhr.responseJSON.data.message
                    : 'Không thể đăng ký lúc này. Vui lòng thử lại sau.';
                $res.css('color', '#f36f2f').text(msg);
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    var $dlTable = $('#hprtDlTable');
    if ($dlTable.length) {
        var dlPerPage = 20;
        var dlCurrentPage = 1;
        var $allDlRows = $dlTable.find('tbody .hprt-dl-row');

        function renderDownloadsTable(page) {
            var fModel = String($('#dl_filter_model').val() || '');
            var fType = String($('#dl_filter_type').val() || '');
            var fOs = String($('#dl_filter_os').val() || '');

            var matched = [];
            $allDlRows.each(function () {
                var $r = $(this);
                var okM = !fModel || String($r.data('model') || '') === fModel;
                var okT = !fType || String($r.data('type') || '') === fType;
                var okO = !fOs || String($r.data('os') || '') === fOs;
                if (okM && okT && okO) {
                    matched.push(this);
                } else {
                    $r.hide();
                }
            });

            var total = matched.length;
            var totalPages = Math.max(1, Math.ceil(total / dlPerPage));
            dlCurrentPage = Math.min(Math.max(1, page || 1), totalPages);
            var start = (dlCurrentPage - 1) * dlPerPage;
            var end = start + dlPerPage;

            $(matched).each(function (idx) {
                $(this).toggle(idx >= start && idx < end);
            });

            $('#hprtDlEmpty').toggle(total === 0);
            $dlTable.toggle(total > 0);

            var $pag = $('#hprtDlPagination').empty();
            if (totalPages > 1) {
                var addBtn = function (label, targetPage, isActive, isDisabled) {
                    var $b = $('<button type="button" class="hprt-dl-page-btn"></button>').text(label);
                    if (isActive) $b.addClass('is-active');
                    if (isDisabled) $b.prop('disabled', true);
                    else $b.on('click', function () {
                        renderDownloadsTable(targetPage);
                        $('html, body').animate({ scrollTop: $('.hprt-dl-page-wrap').offset().top - 80 }, 200);
                    });
                    $pag.append($b);
                };
                addBtn('«', dlCurrentPage - 1, false, dlCurrentPage === 1);
                var pStart = Math.max(1, dlCurrentPage - 3);
                var pEnd = Math.min(totalPages, pStart + 6);
                pStart = Math.max(1, pEnd - 6);
                for (var i = pStart; i <= pEnd; i++) {
                    addBtn(String(i), i, i === dlCurrentPage, false);
                }
                addBtn('»', dlCurrentPage + 1, false, dlCurrentPage === totalPages);
            }
        }

        $('#dl_filter_model, #dl_filter_type, #dl_filter_os').on('change', function () {
            renderDownloadsTable(1);
        });
        $('#hprtDlReset').on('click', function () {
            $('#dl_filter_model, #dl_filter_type, #dl_filter_os').val('');
            renderDownloadsTable(1);
        });

        renderDownloadsTable(1);
    }

    $(document).on('click', '.hprt-track-dl', function () {
        var postId = $(this).data('post-id');
        var dlType = $(this).data('dl-type');
        var ajaxUrl = window.hprtVnConfig ? window.hprtVnConfig.ajaxUrl : '/wp-admin/admin-ajax.php';
        if (!postId || !dlType) return;

        var payload = new URLSearchParams({
            action: 'hprt_track_download',
            post_id: String(postId),
            dl_type: String(dlType)
        });
        if (navigator.sendBeacon) {
            navigator.sendBeacon(ajaxUrl, payload);
        } else {
            $.post(ajaxUrl, { action: 'hprt_track_download', post_id: postId, dl_type: dlType });
        }
    });

    function applyProductFilters() {
        var $filterCard = $('#hprtProdFilterCard');
        if (!$filterCard.length) return;

        var activeModels = [];
        var activeInds = [];
        var activeSpecs = [];
        var $selectedBox = $('#hprtPfSelected');
        var selectedChips = [];

        $filterCard.find('.hprt-pf-chip.is-active').each(function () {
            var $c = $(this);
            var t = $c.data('filter-type');
            var v = String($c.data('filter-val') || '');
            selectedChips.push({ el: this, label: $.trim($c.text()) });
            if (t === 'model') activeModels.push(v);
            else if (t === 'industry') activeInds.push(v);
            else if (t === 'spec') activeSpecs.push(v);
        });

        var hasFilter = activeModels.length > 0 || activeInds.length > 0 || activeSpecs.length > 0;
        $('#hprtPfReset').toggle(hasFilter);

        if ($selectedBox.length) {
            $selectedBox.empty();
            if (!hasFilter) {
                $selectedBox.append('<span class="hprt-pf-none">Không có bộ lọc được chọn</span>');
            } else {
                $selectedBox.append('<button type="button" class="hprt-pf-clear-all">Làm sạch tất cả</button>');
                selectedChips.forEach(function (item) {
                    var $tag = $('<button type="button" class="hprt-pf-selected-tag"></button>');
                    $tag.text(item.label + ' ');
                    $tag.append('<span>&times;</span>');
                    $tag.data('chipEl', item.el);
                    $selectedBox.append($tag);
                });
            }
        }

        var totalVisible = 0;
        $('.hprt-prod-card').each(function () {
            var $card = $(this);
            var m = String($card.data('model') || '');
            var inds = String($card.data('industries') || '').split(',').filter(Boolean);
            var specs = String($card.data('specs') || '');

            var okModel = activeModels.length === 0 || activeModels.indexOf(m) !== -1;
            var okInd = activeInds.length === 0 || activeInds.some(function (i) { return inds.indexOf(i) !== -1; });
            var okSpec = activeSpecs.length === 0 || activeSpecs.every(function (s) { return specs.indexOf(s) !== -1; });

            var show = okModel && okInd && okSpec;
            $card.toggle(show);
            if (show) totalVisible++;
        });

        $('.hprt-cat-group').each(function () {
            var $grp = $(this);
            var visibleInGrp = $grp.find('.hprt-prod-card').filter(function () {
                return this.style.display !== 'none';
            }).length;
            $grp.toggle(visibleInGrp > 0);
        });

        $('#hprtPfCount strong').text(totalVisible);
        $('#hprtPfEmpty').toggle(totalVisible === 0);
    }

    $(document).on('click', '#hprtPfToggle', function (e) {
        e.preventDefault();
        var $card = $('#hprtProdFilterCard');
        $card.toggleClass('is-collapsed');
        $(this).attr('aria-expanded', $card.hasClass('is-collapsed') ? 'false' : 'true');
    });

    $(document).on('click', '.hprt-pf-chip', function (e) {
        e.preventDefault();
        $(this).toggleClass('is-active');
        applyProductFilters();
    });

    $(document).on('click', '#hprtPfReset, #hprtPfEmptyReset, .hprt-pf-clear-all', function (e) {
        e.preventDefault();
        $('#hprtProdFilterCard .hprt-pf-chip.is-active').removeClass('is-active');
        applyProductFilters();
    });

    $(document).on('click', '.hprt-pf-selected-tag', function (e) {
        e.preventDefault();
        var chipEl = $(this).data('chipEl');
        if (chipEl) {
            $(chipEl).removeClass('is-active');
            applyProductFilters();
        }
    });
});
