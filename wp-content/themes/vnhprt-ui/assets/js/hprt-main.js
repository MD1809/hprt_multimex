document.addEventListener('DOMContentLoaded', () => {

    const catLinks = document.querySelectorAll('.hprt-mega-cat-link');
    const panels = document.querySelectorAll('.hprt-mega-panel');
    catLinks.forEach((link) => {
        link.addEventListener('mouseenter', () => {
            const targetId = link.getAttribute('data-cat-target');
            catLinks.forEach((l) => l.classList.remove('is-active'));
            panels.forEach((p) => p.classList.remove('is-active'));
            link.classList.add('is-active');
            const target = document.getElementById(targetId);
            if (target) target.classList.add('is-active');
        });
    });

    const searchToggle = document.getElementById('hprtSearchToggle');
    const searchBar = document.getElementById('hprtSearchBar');
    if (searchToggle && searchBar) {
        searchToggle.addEventListener('click', () => {
            searchBar.classList.toggle('is-open');
            const input = searchBar.querySelector('input');
            if (searchBar.classList.contains('is-open') && input) input.focus();
        });
    }

    const mobileToggle = document.getElementById('hprtMobileToggle');
    const mobileClose = document.getElementById('hprtMobileClose');
    const drawer = document.getElementById('hprtMobileDrawer');
    const backdrop = document.getElementById('hprtDrawerBackdrop');
    const closeDrawer = () => {
        if (drawer) drawer.classList.remove('is-open');
        if (backdrop) backdrop.classList.remove('is-open');
    };
    if (mobileToggle && drawer) {
        mobileToggle.addEventListener('click', () => {
            drawer.classList.add('is-open');
            if (backdrop) backdrop.classList.add('is-open');
        });
    }
    if (mobileClose) mobileClose.addEventListener('click', closeDrawer);
    if (backdrop) backdrop.addEventListener('click', closeDrawer);

    const slides = document.querySelectorAll('.hprt-hero-slide');
    const dots = document.querySelectorAll('#hprtHeroDots button');
    if (slides.length > 1) {
        let current = 0;
        const showSlide = (idx) => {
            slides.forEach((s) => s.classList.remove('is-active'));
            dots.forEach((d) => d.classList.remove('is-active'));
            current = idx % slides.length;
            slides[current].classList.add('is-active');
            if (dots[current]) dots[current].classList.add('is-active');
        };
        dots.forEach((d, idx) => d.addEventListener('click', () => showSlide(idx)));
        setInterval(() => showSlide(current + 1), 6500);
    }

    const mainPhoto = document.getElementById('hprtMainPhoto');
    const thumbBtns = document.querySelectorAll('.hprt-thumb-btn');
    if (mainPhoto && thumbBtns.length) {
        thumbBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const src = btn.getAttribute('data-src');
                if (src) mainPhoto.src = src;
                thumbBtns.forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');
            });
        });
    }

    const dlSearch = document.getElementById('hprtDlSearch');
    const dlTable = document.getElementById('hprtDlTable');
    if (dlSearch && dlTable) {
        const rows = dlTable.querySelectorAll('tbody tr');
        dlSearch.addEventListener('input', () => {
            const q = dlSearch.value.trim().toLowerCase();
            rows.forEach((tr) => {
                const hay = tr.getAttribute('data-search') || '';
                tr.style.display = !q || hay.includes(q) ? '' : 'none';
            });
        });
    }

    document.querySelectorAll('.hprt-quote-form').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            const feedback = form.querySelector('.hprt-form-feedback');
            const ajaxUrl = form.getAttribute('data-ajax-url');
            if (!ajaxUrl) return;

            if (btn) btn.disabled = true;
            if (feedback) {
                feedback.className = 'hprt-form-feedback';
                feedback.textContent = 'Đang gửi yêu cầu...';
            }

            try {
                const res = await fetch(ajaxUrl, {
                    method: 'POST',
                    body: new FormData(form),
                });
                const json = await res.json();
                if (json.success) {
                    if (feedback) {
                        feedback.className = 'hprt-form-feedback is-ok';
                        feedback.textContent = json.data?.message || 'Đã gửi yêu cầu thành công!';
                    }
                    form.reset();
                } else {
                    if (feedback) {
                        feedback.className = 'hprt-form-feedback is-err';
                        feedback.textContent = json.data?.message || 'Có lỗi xảy ra, vui lòng kiểm tra lại.';
                    }
                }
            } catch (err) {
                if (feedback) {
                    feedback.className = 'hprt-form-feedback is-err';
                    feedback.textContent = 'Không thể kết nối máy chủ. Vui lòng gọi Hotline Multimex.';
                }
            } finally {
                if (btn) btn.disabled = false;
            }
        });
    });

    const goTop = document.getElementById('hprtGoTop');
    if (goTop) {
        window.addEventListener('scroll', () => {
            goTop.classList.toggle('is-visible', window.scrollY > 360);
        });
        goTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }
});
