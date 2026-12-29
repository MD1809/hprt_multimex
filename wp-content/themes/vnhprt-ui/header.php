<?php
if (!defined('ABSPATH')) {
    exit;
}
$sys_settings = function_exists('hprt_vn_get_system_settings') ? hprt_vn_get_system_settings() : [];
$logo_url     = trim((string) ($sys_settings['logo_url'] ?? ''));
$site_name    = !empty($sys_settings['site_title']) ? $sys_settings['site_title'] : 'HPRT Việt Nam';
$lang_enabled = ($sys_settings['lang_enabled'] ?? '1') === '1';
$lang_label   = !empty($sys_settings['lang_label']) ? $sys_settings['lang_label'] : 'Tiếng Việt';
$lang_items   = is_array($sys_settings['lang_items'] ?? null) ? $sys_settings['lang_items'] : [];
$solutions = get_posts(['post_type' => 'hprt_solution', 'posts_per_page' => 6]);
$is_home = is_front_page();
$is_prod = is_post_type_archive('hprt_product') || is_tax('hprt_category') || is_singular('hprt_product');
$is_sol  = is_post_type_archive('hprt_solution') || is_singular('hprt_solution');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <?php wp_head(); ?>
</head>
<body id="mybody" <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="hprt-nav-desktop">
    <header class="hprt-nav-header">
        <div class="hprt-nav-container">

            <div class="hprt-nav-logo-area">
                <?php if ($logo_url !== '') : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="hprt-nav-logo">
                    <img src="<?php echo esc_url($logo_url); ?>" class="i1" alt="<?php echo esc_attr($site_name); ?>" title="<?php echo esc_attr($site_name); ?>">
                </a>
                <?php endif; ?>
            </div>

            <nav class="hprt-nav-main">
                <ul class="hprt-nav-list">
                    <li class="hprt-nav-item">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="hprt-nav-link <?php echo $is_home ? 'active' : ''; ?>">Trang chủ</a>
                    </li>

                    <li class="hprt-nav-item has-hprt-nav-dropdown">
                        <a href="<?php echo esc_url(get_post_type_archive_link('hprt_product')); ?>" class="hprt-nav-link <?php echo $is_prod ? 'active' : ''; ?>">Sản phẩm</a>
                        <div class="hprt-nav-dropdown hprt-nav-mega-menu">
                            <div class="hprt-nav-mega-grid">
                                <div class="hprt-nav-mega-col">
                                    <h3>Máy in</h3>
                                    <ul>
                                        <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-hoa-don-pos/')); ?>">Máy in hóa đơn POS</a></li>
                                        <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-ma-vach-tem-nhan/')); ?>">Máy in mã vạch / nhãn</a></li>
                                        <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-di-dong/')); ?>">Máy in di động</a></li>
                                    </ul>
                                    <div class="hprt-nav-mega-col" style="padding-top:10px;">
                                        <h3>Máy in công nghiệp</h3>
                                        <ul>
                                            <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-det-ky-thuat-so/')); ?>">Máy in dệt kỹ thuật số</a></li>
                                            <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-3d-cong-nghiep/')); ?>">Máy in 3D công nghiệp / thương mại</a></li>
                                            <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-truyen-nhiet-tto/')); ?>">Máy in TTO</a></li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="hprt-nav-mega-col">
                                    <h3>Điện tử tiêu dùng</h3>
                                    <ul>
                                        <li><a href="<?php echo esc_url(home_url('/danh-muc/thiet-bi-in-tieu-dung/')); ?>">Máy ảnh lấy liền</a></li>
                                        <li><a href="<?php echo esc_url(home_url('/danh-muc/thiet-bi-in-tieu-dung/')); ?>">Máy in ảnh mini</a></li>
                                        <li><a href="<?php echo esc_url(home_url('/danh-muc/thiet-bi-in-tieu-dung/')); ?>">Máy in A4 di động</a></li>
                                        <li><a href="<?php echo esc_url(home_url('/danh-muc/thiet-bi-in-tieu-dung/')); ?>">Máy in nhãn bỏ túi</a></li>
                                        <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-3d-cong-nghiep/')); ?>">Máy in 3D FDM</a></li>
                                        <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-ma-vach-tem-nhan/')); ?>">Máy in đơn vận chuyển</a></li>
                                    </ul>
                                </div>

                                <div class="hprt-nav-mega-col">
                                    <h3>Thiết bị thương mại</h3>
                                    <ul>
                                        <li><a href="<?php echo esc_url(home_url('/danh-muc/can-dien-tu-thuong-mai/')); ?>">Cân điện tử thương mại</a></li>
                                        <li><a href="<?php echo esc_url(home_url('/danh-muc/can-dien-tu-thuong-mai/')); ?>">Máy cân và đóng gói</a></li>
                                    </ul>
                                    <h3 class="mt-4">Máy quét &amp; Đọc</h3>
                                    <ul>
                                        <li><a href="<?php echo esc_url(home_url('/danh-muc/may-quet-ma-vach/')); ?>">Máy quét mã vạch</a></li>
                                        <li><a href="<?php echo esc_url(home_url('/danh-muc/thiet-bi-kiem-kho-pda/')); ?>">Thiết bị PDA &amp; RFID</a></li>
                                    </ul>
                                </div>

                                <div class="hprt-nav-mega-col">
                                    <h3>Phân phối tại Việt Nam</h3>
                                    <ul>
                                        <li><a href="<?php echo esc_url(get_post_type_archive_link('hprt_product')); ?>">Tất cả sản phẩm (<?php echo (int) wp_count_posts('hprt_product')->publish; ?>)</a></li>
                                        <li><a href="<?php echo esc_url(home_url('/lien-he/#bao-gia')); ?>">Tư vấn &amp; Báo giá Multimex</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="hprt-nav-item"><a href="<?php echo esc_url(home_url('/thuong-hieu/')); ?>" class="hprt-nav-link <?php echo is_page('thuong-hieu') ? 'active' : ''; ?>">Thương hiệu</a></li>

                    <li class="hprt-nav-item has-hprt-nav-dropdown">
                        <a href="<?php echo esc_url(home_url('/ho-tro-tai-ve/')); ?>" class="hprt-nav-link <?php echo is_page('ho-tro-tai-ve') ? 'active' : ''; ?>">Tải về</a>
                        <ul class="hprt-nav-dropdown hprt-nav-simple-hprt-nav-dropdown">
                            <li><a href="<?php echo esc_url(home_url('/ho-tro-tai-ve/')); ?>">Tải về</a></li>
                            <li><a href="<?php echo esc_url(home_url('/tai-ung-dung/')); ?>">Tải ứng dụng</a></li>
                            <li><a href="http://herelinkdownload.hprt.com.cn/?lang=en-US#/" target="_blank" rel="noopener">Phần mềm Herelink</a></li>
                            <li><a href="https://www.hprt.com/LabelDesigner-Detail" target="_blank" rel="noopener">Phần mềm thiết kế tem nhãn</a></li>
                        </ul>
                    </li>

                    <li class="hprt-nav-item has-hprt-nav-dropdown">
                        <a href="<?php echo esc_url(home_url('/giai-phap/')); ?>" class="hprt-nav-link <?php echo $is_sol ? 'active' : ''; ?>">Giải pháp</a>
                        <div class="hprt-nav-dropdown hprt-nav-mega-menu hprt-nav-solutions-menu">
                            <div class="hprt-nav-solutions-layout">
                                <div class="hprt-nav-solutions-sidebar">
                                    <div class="hprt-nav-sol-tab active" data-target="sol-industry">Theo ngành nghề</div>
                                    <div class="hprt-nav-sol-tab" data-target="sol-application">Theo dòng thiết bị</div>
                                </div>
                                <div class="hprt-nav-sol-content">
                                    <div id="sol-industry" class="hprt-nav-sol-panel active">
                                        <ul class="hprt-nav-sub-grid">
                                            <?php foreach ($solutions as $sol) : ?>
                                                <li><a href="<?php echo esc_url(get_permalink($sol->ID)); ?>"><?php echo esc_html($sol->post_title); ?></a></li>
                                            <?php endforeach; ?>
                                            <li><a href="<?php echo esc_url(home_url('/lien-he/')); ?>">Giải pháp tích hợp Multimex</a></li>
                                        </ul>
                                    </div>
                                    <div id="sol-application" class="hprt-nav-sol-panel">
                                        <ul class="hprt-nav-sub-grid">
                                            <?php
                                            $sol_cats = function_exists('hprt_vn_get_categories') ? hprt_vn_get_categories() : [];
                                            foreach ($sol_cats as $sc) :
                                                $sc_link = get_term_link($sc);
                                                if (is_wp_error($sc_link)) {
                                                    continue;
                                                }
                                            ?>
                                                <li><a href="<?php echo esc_url($sc_link); ?>"><?php echo esc_html($sc->name); ?></a></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="hprt-nav-item">
                        <a href="<?php echo esc_url(home_url('/lien-he/')); ?>" class="hprt-nav-link <?php echo is_page('lien-he') ? 'active' : ''; ?>">Liên hệ</a>
                    </li>

                    <li class="hprt-nav-item has-hprt-nav-dropdown">
                        <a href="<?php echo esc_url(home_url('/gioi-thieu/')); ?>" class="hprt-nav-link <?php echo (is_page(['gioi-thieu', 'thu-vien']) || is_home() || is_category() || is_singular('post')) ? 'active' : ''; ?>">Giới thiệu</a>
                        <ul class="hprt-nav-dropdown hprt-nav-simple-hprt-nav-dropdown">
                            <li><a href="<?php echo esc_url(home_url('/gioi-thieu/')); ?>">Về chúng tôi</a></li>
                            <li><a href="<?php echo esc_url(home_url('/tin-tuc/')); ?>">Tin tức &amp; Sự kiện</a></li>
                            <li><a href="<?php echo esc_url(home_url('/category/blog-huong-dan/')); ?>">Blog &amp; Hướng dẫn</a></li>
                            <li><a href="<?php echo esc_url(home_url('/category/bai-viet-noi-bat/')); ?>">Bài viết nổi bật</a></li>
                            <li><a href="<?php echo esc_url(home_url('/thu-vien/')); ?>">Thư viện ảnh &amp; Video</a></li>
                            <li><a href="https://www.youtube.com/channel/UC8Bb4ybZVKUwrX5OfGDbcDg/videos" target="_blank" rel="noopener">Video</a></li>
                            <li><a href="<?php echo esc_url(home_url('/chinh-sach/chinh-sach-an-toan-san-pham/')); ?>">Hỗ trợ</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <div class="hprt-nav-actions">
                <button class="hprt-nav-icon-btn hprt-nav-search-toggle" aria-label="Search">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
                <?php if ($lang_enabled) : ?>
                <div class="hprt-nav-lang-selector">
                    <button class="hprt-nav-lang-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="2" y1="12" x2="22" y2="12"></line>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                        </svg>
                        <span><?php echo esc_html($lang_label); ?></span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="hprt-nav-hprt-nav-modal-search-container">
            <div class="hprt-nav-container">
                <div class="hprt-nav-hprt-nav-modal-search-wrap">
                    <svg class="hprt-nav-search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" class="hprt-nav-search-input" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Tìm kiếm sản phẩm, model hoặc tài liệu...">
                    <button class="hprt-nav-search-close" aria-label="Close Search">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <?php if ($lang_enabled) : ?>
    <div id="hprt-nav-lang-modal" class="hprt-nav-lang-modal">
        <div class="hprt-nav-hprt-nav-lang-modal-wrap">
            <div class="hprt-nav-hprt-nav-lang-modal-content">
                <div class="hprt-nav-modal-header">
                    <h2>Chọn ngôn ngữ</h2>
                    <div class="hprt-nav-modal-search-container">
                        <div class="hprt-nav-modal-search-wrap">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="hprt-nav-search-icon">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="text" placeholder="Tìm ngôn ngữ" class="hprt-nav-lang-input">
                        </div>
                    </div>
                    <button class="hprt-nav-close-modal" aria-label="Close">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <div class="hprt-nav-lang-grid">
                    <?php if (!empty($lang_items)) : ?>
                        <?php foreach ($lang_items as $li) :
                            $l_lbl = (string) ($li['label'] ?? '');
                            $l_url = (string) ($li['url'] ?? home_url('/'));
                            $is_act = ($li['active'] ?? '') === '1';
                            if ($l_lbl === '') continue;
                        ?>
                            <a href="<?php echo esc_url($l_url); ?>" class="hprt-nav-lang-option <?php echo $is_act ? 'active' : ''; ?>"><?php echo esc_html($l_lbl); ?></a>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="hprt-nav-lang-option active"><?php echo esc_html($lang_label); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<div class="hprt-nav-mobile">
    <header class="hprt-nav-mobile-header">
        <div class="hprt-nav-mobile-left">
            <button class="hprt-nav-icon-btn hprt-nav-product-toggle" aria-label="Sản phẩm">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"></rect>
                    <rect x="14" y="3" width="7" height="7"></rect>
                    <rect x="14" y="14" width="7" height="7"></rect>
                    <rect x="3" y="14" width="7" height="7"></rect>
                </svg>
            </button>
        </div>
        <div class="hprt-nav-mobile-center">
            <?php if ($logo_url !== '') : ?>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="hprt-nav-mobile-logo">
                <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($site_name); ?>">
            </a>
            <?php endif; ?>
        </div>
        <div class="hprt-nav-mobile-right">
            <button class="hprt-nav-icon-btn hprt-nav-menu-toggle" aria-label="Menu">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
    </header>

    <div class="hprt-nav-drawer hprt-nav-drawer-product">
        <div class="hprt-nav-drawer-header">
            <h2>Sản phẩm</h2>
            <button class="hprt-nav-drawer-close hprt-nav-close-product" aria-label="Đóng">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="hprt-nav-drawer-content">
            <ul class="hprt-nav-accordion">
                <li class="hprt-nav-acc-item">
                    <div class="hprt-nav-acc-header">MÁY IN</div>
                    <div class="hprt-nav-acc-body">
                        <ul>
                            <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-hoa-don-pos/')); ?>">Máy in hóa đơn POS</a></li>
                            <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-ma-vach-tem-nhan/')); ?>">Máy in mã vạch / nhãn</a></li>
                            <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-di-dong/')); ?>">Máy in di động</a></li>
                            <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-det-ky-thuat-so/')); ?>">Máy in dệt kỹ thuật số</a></li>
                            <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-3d-cong-nghiep/')); ?>">Máy in 3D công nghiệp</a></li>
                            <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-truyen-nhiet-tto/')); ?>">Máy in TTO</a></li>
                        </ul>
                    </div>
                </li>
                <li class="hprt-nav-acc-item">
                    <div class="hprt-nav-acc-header">MÁY QUÉT &amp; THIẾT BỊ KHÁC</div>
                    <div class="hprt-nav-acc-body">
                        <ul>
                            <li><a href="<?php echo esc_url(home_url('/danh-muc/may-quet-ma-vach/')); ?>">Máy quét mã vạch</a></li>
                            <li><a href="<?php echo esc_url(home_url('/danh-muc/thiet-bi-kiem-kho-pda/')); ?>">Thiết bị PDA &amp; RFID</a></li>
                            <li><a href="<?php echo esc_url(home_url('/danh-muc/can-dien-tu-thuong-mai/')); ?>">Cân thương mại</a></li>
                            <li><a href="<?php echo esc_url(home_url('/danh-muc/thiet-bi-in-tieu-dung/')); ?>">Máy in ảnh &amp; Tiêu dùng</a></li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>

    <div class="hprt-nav-drawer hprt-nav-drawer-menu">
        <div class="hprt-nav-drawer-header">
            <h2>Menu</h2>
            <button class="hprt-nav-drawer-close hprt-nav-close-menu" aria-label="Đóng">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="hprt-nav-drawer-content">
            <div class="hprt-nav-mob-search">
                <div class="hprt-nav-mob-search-wrap">
                    <svg class="hprt-nav-search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" class="hprt-nav-mob-hprt-nav-search-input" placeholder="Tìm sản phẩm...">
                </div>
                <button class="hprt-nav-mob-search-btn">Tìm</button>
            </div>
            <ul class="hprt-nav-accordion">
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(home_url('/')); ?>" class="hprt-nav-drawer-link">Trang chủ</a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(get_post_type_archive_link('hprt_product')); ?>" class="hprt-nav-drawer-link">Tất cả sản phẩm</a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(home_url('/thuong-hieu/')); ?>" class="hprt-nav-drawer-link">Thương hiệu</a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(home_url('/giai-phap/')); ?>" class="hprt-nav-drawer-link">Giải pháp</a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(home_url('/ho-tro-tai-ve/')); ?>" class="hprt-nav-drawer-link">Tải về &amp; Driver</a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(home_url('/tin-tuc/')); ?>" class="hprt-nav-drawer-link">Tin tức &amp; Sự kiện</a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(home_url('/gioi-thieu/')); ?>" class="hprt-nav-drawer-link">Về chúng tôi</a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(home_url('/thu-vien/')); ?>" class="hprt-nav-drawer-link">Thư viện ảnh &amp; Video</a></li>
                <li class="hprt-nav-acc-item"><a href="https://www.youtube.com/channel/UC8Bb4ybZVKUwrX5OfGDbcDg/videos" target="_blank" rel="noopener" class="hprt-nav-drawer-link">Video</a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(home_url('/lien-he/')); ?>" class="hprt-nav-drawer-link">Liên hệ</a></li>
            </ul>
        </div>
    </div>
</div>
<div class="hprt-nav-overlay"></div>
