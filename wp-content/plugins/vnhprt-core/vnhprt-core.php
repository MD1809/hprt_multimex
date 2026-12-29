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
