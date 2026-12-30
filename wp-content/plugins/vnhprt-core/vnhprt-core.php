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
