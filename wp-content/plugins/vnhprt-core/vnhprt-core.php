<?php
/**
 * Plugin Name: VNHPRT Core
 * Description: Quản lý danh mục sản phẩm HPRT, thông số kỹ thuật, giải pháp, trung tâm tải Driver và tiếp nhận yêu cầu báo giá cho Multimex Việt Nam.
 * Version: 1.0.0
 * Author: Multimex Việt Nam
 * Text Domain: hprt-vn
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('MEDIA_TRASH')) {
    define('MEDIA_TRASH', true);
}

define('HPRT_VN_CORE_VERSION', '1.0.0');
define('HPRT_VN_CORE_PATH', plugin_dir_path(__FILE__));
define('HPRT_VN_CORE_URL', plugin_dir_url(__FILE__));

function hprt_admin_lang(): string {
    $wplang = (string) get_option('WPLANG', 'vi');
    if (function_exists('get_user_locale') && did_action('init')) {
        $ul = (string) get_user_locale();
        if ($ul !== '') {
            return str_starts_with($ul, 'vi') ? 'vi' : 'en';
        }
    }
    return ($wplang === '' || str_starts_with($wplang, 'en')) ? 'en' : 'vi';
}

function hprt_admin_t(string $key, string $fallback = ''): string {
    static $dicts = [];
    $lang = hprt_admin_lang();
    if (!isset($dicts['vi'])) {
        $vi_file = HPRT_VN_CORE_PATH . 'languages/vi.php';
        $dicts['vi'] = file_exists($vi_file) ? (array) require $vi_file : [];
    }
    if (!isset($dicts[$lang])) {
        $lang_file = HPRT_VN_CORE_PATH . 'languages/' . sanitize_file_name($lang) . '.php';
        $dicts[$lang] = file_exists($lang_file) ? (array) require $lang_file : [];
    }
    if (isset($dicts[$lang][$key])) {
        return (string) $dicts[$lang][$key];
    }
    if (isset($dicts['vi'][$key])) {
        return (string) $dicts['vi'][$key];
    }
    return $fallback !== '' ? $fallback : $key;
}

add_action('admin_post_hprt_switch_admin_lang', function (): void {
    if (!current_user_can('edit_posts')) {
        wp_die('Không có quyền thực hiện.');
    }
    check_admin_referer('hprt_switch_admin_lang');

    $target  = (($_GET['lang'] ?? '') === 'en') ? 'en' : 'vi';
    $user_id = get_current_user_id();
    if ($user_id > 0) {
        update_user_meta($user_id, 'locale', $target === 'en' ? 'en_US' : 'vi');
        update_user_meta($user_id, 'pll_filter_content', $target);
    }

    $redirect = isset($_GET['redirect_to']) ? esc_url_raw(wp_unslash((string) $_GET['redirect_to'])) : admin_url();
    if ($redirect === '') {
        $redirect = admin_url();
    }
    wp_safe_redirect($redirect);
    exit;
});

add_action('init', function (): void {
    if (!is_admin() || wp_doing_ajax() || isset($_GET['lang'])) {
        return;
    }
    $uid = get_current_user_id();
    if ($uid > 0) {
        $target = hprt_admin_lang();
        if (get_user_meta($uid, 'pll_filter_content', true) !== $target) {
            update_user_meta($uid, 'pll_filter_content', $target);
        }
    }
}, 1);

add_action('pre_get_posts', function (\WP_Query $query): void {
    global $pagenow;
    if (!is_admin() || !$query->is_main_query() || $pagenow !== 'edit.php') {
        return;
    }
    $pt = (string) $query->get('post_type');
    if ($pt === '') {
        $pt = 'post';
    }
    $polylang_pts = ['post', 'hprt_product', 'hprt_solution', 'hprt_brand', 'hprt_policy'];
    if (in_array($pt, $polylang_pts, true) && !isset($_GET['lang']) && (string) $query->get('lang') === '') {
        $query->set('lang', hprt_admin_lang());
    }
});

$hprt_strip_pll_cols = function (array $cols): array {
    foreach (array_keys($cols) as $k) {
        if (strpos((string) $k, 'language_') === 0) {
            unset($cols[$k]);
        }
    }
    return $cols;
};
add_filter('manage_posts_columns', $hprt_strip_pll_cols, PHP_INT_MAX);
foreach (['post', 'hprt_product', 'hprt_solution', 'hprt_brand', 'hprt_policy'] as $hprt_pl_pt) {
    add_filter('manage_' . $hprt_pl_pt . '_posts_columns', $hprt_strip_pll_cols, PHP_INT_MAX);
    add_filter('manage_edit-' . $hprt_pl_pt . '_columns', $hprt_strip_pll_cols, PHP_INT_MAX);
    add_filter('views_edit-' . $hprt_pl_pt, function (array $views): array {
        $lang = hprt_admin_lang();
        $lang_view = $views[$lang] ?? ($views['pll_' . $lang] ?? '');
        if (isset($views['all']) && $lang_view !== '' && preg_match('/<span class="count">\([^)]+\)<\/span>/', $lang_view, $m)) {
            $views['all'] = preg_replace('/<span class="count">\([^)]+\)<\/span>/', $m[0], $views['all'], 1);
        }
        unset($views['vi'], $views['en'], $views['pll_vi'], $views['pll_en']);
        return $views;
    }, PHP_INT_MAX);
}

require_once HPRT_VN_CORE_PATH . 'models/CompanyInfo.php';
require_once HPRT_VN_CORE_PATH . 'models/PostTypes.php';
require_once HPRT_VN_CORE_PATH . 'models/ProductMeta.php';

require_once HPRT_VN_CORE_PATH . 'controllers/public/QuoteFormController.php';

require_once HPRT_VN_CORE_PATH . 'controllers/admin/AdminLayoutController.php';
require_once HPRT_VN_CORE_PATH . 'controllers/admin/DashboardPageController.php';
require_once HPRT_VN_CORE_PATH . 'controllers/admin/BannersPageController.php';
require_once HPRT_VN_CORE_PATH . 'controllers/admin/AppsPageController.php';
require_once HPRT_VN_CORE_PATH . 'controllers/admin/ContactSettingsController.php';
require_once HPRT_VN_CORE_PATH . 'controllers/admin/CategoriesPageController.php';
require_once HPRT_VN_CORE_PATH . 'controllers/admin/ProductsPageController.php';
require_once HPRT_VN_CORE_PATH . 'controllers/admin/BrandsPageController.php';
require_once HPRT_VN_CORE_PATH . 'controllers/admin/NewsPageController.php';
require_once HPRT_VN_CORE_PATH . 'controllers/admin/GalleryPageController.php';
require_once HPRT_VN_CORE_PATH . 'controllers/admin/SolutionsPageController.php';
require_once HPRT_VN_CORE_PATH . 'controllers/admin/PoliciesPageController.php';
require_once HPRT_VN_CORE_PATH . 'controllers/admin/InquiriesPageController.php';
require_once HPRT_VN_CORE_PATH . 'controllers/admin/UsersPageController.php';
require_once HPRT_VN_CORE_PATH . 'controllers/admin/SystemSettingsController.php';

register_activation_hook(__FILE__, function () {
    hprt_vn_register_post_types();
    flush_rewrite_rules();
});

// Rewrite hardcoded localhost:8088 URLs when accessed via Cloudflare Tunnel / external host
function hprt_vn_rewrite_local_urls($value) {
    if (empty($_SERVER['HTTP_HOST'])) {
        return $value;
    }
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $origin = $scheme . $_SERVER['HTTP_HOST'];
    if ($origin === 'http://localhost:8088') {
        return $value;
    }
    if (is_string($value)) {
        return str_replace(['http://localhost:8088', 'https://localhost:8088'], $origin, $value);
    }
    if (is_array($value)) {
        foreach ($value as $k => $v) {
            $value[$k] = hprt_vn_rewrite_local_urls($v);
        }
    }
    return $value;
}

if (!empty($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] !== 'localhost:8088') {
    foreach ([
        'wp_get_attachment_url',
        'the_content',
        'style_loader_src',
        'script_loader_src',
        'option_hprt_vn_banners',
        'option_hprt_vn_site_logo',
        'option_hprt_vn_site_favicon',
        'option_hprt_vn_apps_hero',
        'option_hprt_vn_apps',
        'option_hprt_vn_gallery_albums',
        'option_hprt_vn_gallery_videos',
    ] as $hprt_hook) {
        add_filter($hprt_hook, 'hprt_vn_rewrite_local_urls', 99);
    }
}
