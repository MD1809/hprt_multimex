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
