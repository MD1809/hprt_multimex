<?php
if (!defined('ABSPATH')) {
    exit;
}
$user         = wp_get_current_user();
$current_lang = function_exists('hprt_admin_lang') ? hprt_admin_lang() : 'vi';
$is_en        = ($current_lang === 'en');
$lang_label   = $is_en ? 'English' : 'Tiếng Việt';
$current_url  = (is_ssl() ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? '/wp-admin/');
$clean_back   = remove_query_arg(['lang', 'paged'], $current_url);
$nonce        = wp_create_nonce('hprt_switch_admin_lang');
$vi_url       = add_query_arg(['action' => 'hprt_switch_admin_lang', 'lang' => 'vi', '_wpnonce' => $nonce, 'redirect_to' => $clean_back], admin_url('admin-post.php'));
$en_url       = add_query_arg(['action' => 'hprt_switch_admin_lang', 'lang' => 'en', '_wpnonce' => $nonce, 'redirect_to' => $clean_back], admin_url('admin-post.php'));
?>
<div id="hprt-admin-topbar">
    <div class="hprt-topbar-left">
        <button type="button" id="hprt-admin-menu-toggle" class="hprt-admin-menu-toggle" aria-label="Mở menu quản trị" aria-expanded="false">
            <span class="dashicons dashicons-menu-alt3" aria-hidden="true"></span>
        </button>
        <span class="hprt-topbar-title"><?php echo esc_html(hprt_admin_t('topbar.title')); ?></span>
    </div>
    <div class="hprt-topbar-right">
        <button type="button" class="hprt-admin-lang-btn" id="hprtAdminLangBtn" aria-expanded="false" aria-haspopup="dialog">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="2" y1="12" x2="22" y2="12"></line>
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
            </svg>
            <span><?php echo esc_html($lang_label); ?></span>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
        </button>
        <span class="hprt-topbar-user">
            <span class="hprt-user-dot"></span>
            <?php echo esc_html($user->display_name ?: $user->user_login); ?>
        </span>
    </div>
</div>
<div id="hprt-admin-menu-backdrop" aria-hidden="true"></div>

<div id="hprtAdminLangModal" class="hprt-admin-lang-modal" role="dialog" aria-modal="true" aria-labelledby="hprtAdminLangModalTitle" aria-hidden="true">
    <div class="hprt-admin-lang-modal__card">
        <div class="hprt-admin-lang-modal__header">
            <h2 id="hprtAdminLangModalTitle"><?php echo $is_en ? 'Select Language' : 'Chọn khu vực / ngôn ngữ'; ?></h2>
            <div class="hprt-admin-lang-modal__search">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" id="hprtAdminLangSearch" placeholder="<?php echo esc_attr($is_en ? 'Search language' : 'Ngôn ngữ tìm kiếm'); ?>">
            </div>
            <button type="button" class="hprt-admin-lang-modal__close" id="hprtAdminLangClose" aria-label="Close">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        <div class="hprt-admin-lang-modal__grid" id="hprtAdminLangGrid">
            <a href="<?php echo esc_url($vi_url); ?>" class="hprt-admin-lang-card <?php echo $current_lang === 'vi' ? 'is-active' : ''; ?>">Tiếng Việt</a>
            <a href="<?php echo esc_url($en_url); ?>" class="hprt-admin-lang-card <?php echo $current_lang === 'en' ? 'is-active' : ''; ?>">English</a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('hprtAdminLangBtn');
    var modal = document.getElementById('hprtAdminLangModal');
    var closeBtn = document.getElementById('hprtAdminLangClose');
    var searchInput = document.getElementById('hprtAdminLangSearch');
    var grid = document.getElementById('hprtAdminLangGrid');
    if (!btn || !modal) return;

    function openModal() {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        btn.setAttribute('aria-expanded', 'true');
        if (searchInput) {
            searchInput.value = '';
            grid.querySelectorAll('.hprt-admin-lang-card').forEach(function (el) {
                el.style.display = '';
            });
            setTimeout(function () { searchInput.focus(); }, 30);
        }
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        btn.setAttribute('aria-expanded', 'false');
    }

    btn.addEventListener('click', openModal);
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });

    if (searchInput && grid) {
        searchInput.addEventListener('input', function () {
            var q = searchInput.value.trim().toLowerCase();
            grid.querySelectorAll('.hprt-admin-lang-card').forEach(function (el) {
                el.style.display = el.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
            });
        });
    }
});
</script>
