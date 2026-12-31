<?php
if (!defined('ABSPATH')) {
    exit;
}
$sys_settings = function_exists('hprt_vn_get_system_settings') ? hprt_vn_get_system_settings() : [];
$logo_url     = trim((string) ($sys_settings['logo_url'] ?? ''));
$site_name    = !empty($sys_settings['site_title']) ? $sys_settings['site_title'] : 'HPRT Việt Nam';
$lang_enabled = ($sys_settings['lang_enabled'] ?? '1') === '1';

$pll_langs = function_exists('pll_the_languages') ? pll_the_languages(['raw' => 1]) : [];
$hidden_langs = get_option('hprt_vn_lang_hidden', []);
if (!is_array($hidden_langs)) {
    $hidden_langs = [];
}
$cur_lang_code = hprt_lang();
$lang_label = $cur_lang_code === 'en' ? 'English' : 'Tiếng Việt';
$lang_links = [];
if (!empty($pll_langs) && is_array($pll_langs)) {
    foreach ($pll_langs as $pl) {
        $pl_slug = (string) ($pl['slug'] ?? '');
        if (in_array($pl_slug, $hidden_langs, true) && empty($pl['current_lang'])) {
            continue;
        }
        $lang_links[] = [
            'label'  => (string) ($pl['name'] ?? ''),
            'url'    => (string) ($pl['url'] ?? home_url('/')),
            'active' => !empty($pl['current_lang']),
        ];
        if (!empty($pl['current_lang'])) {
            $lang_label = (string) ($pl['name'] ?? $lang_label);
        }
    }
} else {
    $lang_links[] = ['label' => 'Tiếng Việt', 'url' => home_url('/'), 'active' => true];
}
$solutions = get_posts(['post_type' => 'hprt_solution', 'posts_per_page' => 6, 'orderby' => 'menu_order', 'order' => 'ASC']);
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
                        <a href="<?php echo esc_url(hprt_url('/')); ?>" class="hprt-nav-link <?php echo $is_home ? 'active' : ''; ?>"><?php echo esc_html(hprt_t('nav.home')); ?></a>
                    </li>

                    <li class="hprt-nav-item has-hprt-nav-dropdown">
                        <a href="<?php echo esc_url(get_post_type_archive_link('hprt_product')); ?>" class="hprt-nav-link <?php echo $is_prod ? 'active' : ''; ?>"><?php echo esc_html(hprt_t('nav.products')); ?></a>
                        <div class="hprt-nav-dropdown hprt-nav-mega-menu">
                            <div class="hprt-nav-mega-grid">
                                <div class="hprt-nav-mega-col">
                                    <h3><?php echo esc_html(hprt_t('nav.printers')); ?></h3>
                                    <ul>
                                        <li><a href="<?php echo esc_url(hprt_url('/danh-muc/may-in-hoa-don-pos/')); ?>"><?php echo esc_html(hprt_t('cat.pos')); ?></a></li>
                                        <li><a href="<?php echo esc_url(hprt_url('/danh-muc/may-in-ma-vach-tem-nhan/')); ?>"><?php echo esc_html(hprt_t('cat.label')); ?></a></li>
                                        <li><a href="<?php echo esc_url(hprt_url('/danh-muc/may-in-di-dong/')); ?>"><?php echo esc_html(hprt_t('cat.mobile')); ?></a></li>
                                    </ul>
                                    <div class="hprt-nav-mega-col" style="padding-top:10px;">
                                        <h3><?php echo esc_html(hprt_t('nav.industrial_printers')); ?></h3>
                                        <ul>
                                            <li><a href="<?php echo esc_url(hprt_url('/may-in-det-ky-thuat-so/')); ?>"><?php echo esc_html(hprt_t('cat.textile')); ?></a></li>
                                            <li><a href="<?php echo esc_url(hprt_url('/danh-muc/may-in-3d-cong-nghiep/')); ?>"><?php echo esc_html(hprt_t('cat.3d')); ?></a></li>
                                            <li><a href="<?php echo esc_url(hprt_url('/danh-muc/may-in-truyen-nhiet-tto/')); ?>"><?php echo esc_html(hprt_t('cat.tto')); ?></a></li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="hprt-nav-mega-col">
                                    <h3><?php echo esc_html(hprt_t('nav.consumer_elec')); ?></h3>
                                    <ul>
                                        <li><a href="<?php echo esc_url(hprt_url('/dien-tu-tieu-dung/') . '#instant-camera'); ?>"><?php echo esc_html(hprt_t('cat.instant_cam')); ?></a></li>
                                        <li><a href="<?php echo esc_url(hprt_url('/dien-tu-tieu-dung/') . '#photo-printers'); ?>"><?php echo esc_html(hprt_t('cat.photo_printer')); ?></a></li>
                                        <li><a href="<?php echo esc_url(hprt_url('/dien-tu-tieu-dung/') . '#document-printers'); ?>"><?php echo esc_html(hprt_t('cat.portable_a4')); ?></a></li>
                                        <li><a href="<?php echo esc_url(hprt_url('/dien-tu-tieu-dung/') . '#portable-label-printers'); ?>"><?php echo esc_html(hprt_t('cat.pocket_label')); ?></a></li>
                                        <li><a href="<?php echo esc_url(hprt_url('/dien-tu-tieu-dung/') . '#commercial-3d-printers'); ?>"><?php echo esc_html(hprt_t('cat.fdm_3d')); ?></a></li>
                                        <li><a href="<?php echo esc_url(hprt_url('/dien-tu-tieu-dung/') . '#logistics-label-printers'); ?>"><?php echo esc_html(hprt_t('cat.shipping_label')); ?></a></li>
                                    </ul>
                                </div>

                                <div class="hprt-nav-mega-col">
                                    <h3><?php echo esc_html(hprt_t('nav.commercial_equip')); ?></h3>
                                    <ul>
                                        <li><a href="<?php echo esc_url(hprt_url('/danh-muc/can-dien-tu-thuong-mai/')); ?>"><?php echo esc_html(hprt_t('cat.scale')); ?></a></li>
                                        <li><a href="<?php echo esc_url(hprt_url('/may-can-va-dong-goi/')); ?>"><?php echo esc_html(hprt_t('cat.weigh_pack')); ?></a></li>
                                    </ul>
                                    <h3 class="mt-4"><?php echo esc_html(hprt_t('nav.scanners_pda')); ?></h3>
                                    <ul>
                                        <li><a href="<?php echo esc_url(hprt_url('/danh-muc/may-quet-ma-vach/')); ?>"><?php echo esc_html(hprt_t('cat.scanner')); ?></a></li>
                                        <li><a href="<?php echo esc_url(hprt_url('/danh-muc/thiet-bi-kiem-kho-pda/')); ?>"><?php echo esc_html(hprt_t('cat.pda')); ?></a></li>
                                    </ul>
                                </div>

                                <div class="hprt-nav-mega-col">
                                    <h3><?php echo esc_html(hprt_t('nav.mechanisms')); ?></h3>
                                    <ul>
                                        <li><a href="<?php echo esc_url(hprt_url('/co-che-may-in/')); ?>"><?php echo esc_html(hprt_t('cat.mechanism')); ?></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="hprt-nav-item"><a href="<?php echo esc_url(hprt_url('/thuong-hieu/')); ?>" class="hprt-nav-link <?php echo is_page(['thuong-hieu', 'brands']) ? 'active' : ''; ?>"><?php echo esc_html(hprt_t('nav.brands')); ?></a></li>

                    <li class="hprt-nav-item has-hprt-nav-dropdown">
                        <a href="<?php echo esc_url(hprt_url('/ho-tro-tai-ve/')); ?>" class="hprt-nav-link <?php echo is_page(['ho-tro-tai-ve', 'downloads']) ? 'active' : ''; ?>"><?php echo esc_html(hprt_t('nav.downloads')); ?></a>
                        <ul class="hprt-nav-dropdown hprt-nav-simple-hprt-nav-dropdown">
                            <li><a href="<?php echo esc_url(hprt_url('/ho-tro-tai-ve/')); ?>"><?php echo esc_html(hprt_t('nav.downloads')); ?></a></li>
                            <li><a href="<?php echo esc_url(hprt_url('/tai-ung-dung/')); ?>"><?php echo esc_html(hprt_t('nav.app_downloads')); ?></a></li>
                            <li><a href="http://herelinkdownload.hprt.com.cn/?lang=en-US#/" target="_blank" rel="noopener">Herelink</a></li>
                            <li><a href="<?php echo esc_url(hprt_url('/phan-mem-thiet-ke-tem-nhan/')); ?>"><?php echo esc_html(hprt_t('nav.label_designer')); ?></a></li>
                        </ul>
                    </li>

                    <li class="hprt-nav-item has-hprt-nav-dropdown">
                        <a href="<?php echo esc_url(get_post_type_archive_link('hprt_solution')); ?>" class="hprt-nav-link <?php echo $is_sol ? 'active' : ''; ?>"><?php echo esc_html(hprt_t('nav.solutions')); ?></a>
                        <div class="hprt-nav-dropdown hprt-nav-mega-menu hprt-nav-solutions-menu">
                            <div class="hprt-nav-solutions-layout">
                                <div class="hprt-nav-solutions-sidebar">
                                    <div class="hprt-nav-sol-tab active" data-target="sol-industry"><?php echo esc_html(hprt_t('nav.by_industry')); ?></div>
                                    <div class="hprt-nav-sol-tab" data-target="sol-application"><?php echo esc_html(hprt_t('nav.by_device')); ?></div>
                                </div>
                                <div class="hprt-nav-sol-content">
                                    <div id="sol-industry" class="hprt-nav-sol-panel active">
                                        <ul class="hprt-nav-sub-grid">
                                            <?php foreach ($solutions as $sol) : ?>
                                                <li><a href="<?php echo esc_url(get_permalink($sol->ID)); ?>"><?php echo esc_html($sol->post_title); ?></a></li>
                                            <?php endforeach; ?>
                                            <li><a href="<?php echo esc_url(hprt_url('/dich-vu-oem-odm/')); ?>"><?php echo esc_html((function_exists('hprt_lang') && hprt_lang() === 'en') ? 'OEM/ODM Solution' : 'Giải pháp OEM / ODM'); ?></a></li>
                                        </ul>
                                    </div>
                                    <div id="sol-application" class="hprt-nav-sol-panel">
                                        <ul class="hprt-nav-sub-grid">
                                            <?php
                                            $sol_is_en = (function_exists('hprt_lang') && hprt_lang() === 'en');
                                            $da188_post = get_page_by_path('position-printing-machine-da188slpos', OBJECT, 'hprt_product');
                                            $da188_url = hprt_url('/danh-muc/may-in-det-ky-thuat-so/');
                                            if ($da188_post instanceof WP_Post) {
                                                $da188_id = ($sol_is_en && function_exists('pll_get_post')) ? (pll_get_post($da188_post->ID, 'en') ?: $da188_post->ID) : $da188_post->ID;
                                                $da188_url = (string) get_permalink($da188_id);
                                            }
                                            $sol_apps = [
                                                ['label' => $sol_is_en ? 'Position Printing Machine' : 'Máy in định vị', 'url' => $da188_url],
                                                ['label' => $sol_is_en ? 'Thermal Receipt Printer' : 'Máy in hóa đơn nhiệt', 'url' => hprt_url('/may-in-hoa-don-nhiet/')],
                                                ['label' => $sol_is_en ? 'Additive Manufacturing' : 'Sản xuất bồi đắp (In 3D)', 'url' => hprt_url('/san-xuat-boi-dap-3d/')],
                                                ['label' => $sol_is_en ? 'E-commerce Packaging' : 'Đóng gói thương mại điện tử', 'url' => hprt_url('/danh-muc/can-dien-tu-thuong-mai/')],
                                                ['label' => $sol_is_en ? 'Thermal Label Printer' : 'Máy in tem nhãn nhiệt', 'url' => hprt_url('/may-in-tem-nhan-nhiet/')],
                                                ['label' => $sol_is_en ? 'Thermal Printer Mechanism' : 'Cơ chế máy in nhiệt', 'url' => hprt_url('/co-che-may-in/')],
                                                ['label' => $sol_is_en ? 'Name Tag Printer' : 'Máy in bảng tên', 'url' => hprt_url('/may-in-bang-ten/')],
                                                ['label' => $sol_is_en ? 'Portable A4 Printer' : 'Máy in A4 di động', 'url' => hprt_url('/may-in-a4-di-dong/')],
                                                ['label' => $sol_is_en ? 'Instant Camera' : 'Máy ảnh tức thời', 'url' => hprt_url('/may-anh-tuc-thoi/')],
                                                ['label' => $sol_is_en ? 'Photo Booth Printer' : 'Máy in ảnh Photo Booth', 'url' => hprt_url('/may-in-anh-photo-booth/')],
                                                ['label' => $sol_is_en ? 'Portable Photo Printer' : 'Máy in ảnh di động', 'url' => hprt_url('/may-in-anh-di-dong/')],
                                                ['label' => $sol_is_en ? 'Automatic Cling Film Wrapping Machine' : 'Máy bọc màng thực phẩm tự động', 'url' => hprt_url('/may-can-va-dong-goi/')],
                                            ];
                                            foreach ($sol_apps as $sa) : ?>
                                                <li><a href="<?php echo esc_url($sa['url']); ?>"><?php echo esc_html($sa['label']); ?></a></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="hprt-nav-item">
                        <a href="<?php echo esc_url(hprt_url('/lien-he/')); ?>" class="hprt-nav-link <?php echo is_page(['lien-he', 'contact']) ? 'active' : ''; ?>"><?php echo esc_html(hprt_t('nav.contact')); ?></a>
                    </li>

                    <li class="hprt-nav-item has-hprt-nav-dropdown">
                        <?php $about_is_en = (hprt_lang() === 'en'); ?>
                        <a href="<?php echo esc_url(hprt_url('/gioi-thieu/')); ?>" class="hprt-nav-link <?php echo (is_page(['gioi-thieu', 'about', 'thu-vien', 'gallery', 'su-kien', 'events', 'trien-lam', 'exhibition', 'tin-tuc', 'news', 'blog', 'blog-2', 'bai-viet-noi-bat', 'featured-articles']) || is_home() || is_category() || is_singular('post') || is_singular('hprt_policy')) ? 'active' : ''; ?>"><?php echo esc_html(hprt_t('nav.about')); ?></a>
                        <ul class="hprt-nav-dropdown hprt-nav-simple-hprt-nav-dropdown">
                            <li><a href="<?php echo esc_url(hprt_url('/gioi-thieu/')); ?>"><?php echo $about_is_en ? 'About HPRT' : 'Về HPRT'; ?></a></li>
                            <li><a href="https://shop.hprt.com/?hprtwebsite" target="_blank" rel="noopener"><?php echo $about_is_en ? 'Online Store' : 'Cửa hàng trực tuyến'; ?></a></li>
                            <li><a href="<?php echo esc_url(hprt_url('/su-kien/')); ?>"><?php echo $about_is_en ? 'Events' : 'Sự kiện'; ?></a></li>
                            <li><a href="<?php echo esc_url(hprt_url('/thu-vien/')); ?>"><?php echo $about_is_en ? 'Gallery' : 'Thư viện'; ?></a></li>
                            <li><a href="<?php echo esc_url(hprt_url('/trien-lam/')); ?>"><?php echo $about_is_en ? 'Exhibition' : 'Triển lãm'; ?></a></li>
                            <li><a href="<?php echo esc_url(hprt_url('/tin-tuc/')); ?>"><?php echo $about_is_en ? 'News' : 'Tin tức'; ?></a></li>
                            <li><a href="<?php echo esc_url(hprt_url('/blog/')); ?>"><?php echo $about_is_en ? 'Blog' : 'Blog'; ?></a></li>
                            <li><a href="<?php echo esc_url(hprt_url('/bai-viet-noi-bat/')); ?>"><?php echo $about_is_en ? 'Featured Articles' : 'Bài viết nổi bật'; ?></a></li>
                            <li><a href="https://www.youtube.com/channel/UC8Bb4ybZVKUwrX5OfGDbcDg/videos" target="_blank" rel="noopener"><?php echo $about_is_en ? 'Video' : 'Video'; ?></a></li>
                            <li><a href="<?php echo esc_url(hprt_url('/chinh-sach/chinh-sach-an-toan-san-pham/')); ?>"><?php echo $about_is_en ? 'Support' : 'Hỗ trợ'; ?></a></li>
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
                    <button class="hprt-nav-lang-btn notranslate">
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
                    <input type="text" class="hprt-nav-search-input" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php echo esc_attr(hprt_t('nav.search_placeholder')); ?>">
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
                    <h2><?php echo esc_html(hprt_t('nav.select_lang')); ?></h2>
                    <div class="hprt-nav-modal-search-container">
                        <div class="hprt-nav-modal-search-wrap">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="hprt-nav-search-icon">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="text" placeholder="<?php echo esc_attr(hprt_t('nav.search_lang_ph')); ?>" class="hprt-nav-lang-input">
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
                    <?php foreach ($lang_links as $ll) : ?>
                        <a href="<?php echo esc_url($ll['url']); ?>" class="hprt-nav-lang-option <?php echo !empty($ll['active']) ? 'active' : ''; ?>"><?php echo esc_html($ll['label']); ?></a>
                    <?php endforeach; ?>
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
                            <li><a href="<?php echo esc_url(hprt_url('/may-in-det-ky-thuat-so/')); ?>">Máy in dệt kỹ thuật số</a></li>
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
                            <li><a href="<?php echo esc_url(hprt_url('/may-can-va-dong-goi/')); ?>"><?php echo esc_html(hprt_t('cat.weigh_pack')); ?></a></li>
                            <li><a href="<?php echo esc_url(hprt_url('/dien-tu-tieu-dung/')); ?>"><?php echo esc_html(hprt_t('nav.consumer_elec')); ?></a></li>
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
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(hprt_url('/')); ?>" class="hprt-nav-drawer-link"><?php echo esc_html(hprt_t('nav.home')); ?></a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(get_post_type_archive_link('hprt_product')); ?>" class="hprt-nav-drawer-link"><?php echo esc_html(hprt_t('nav.all_products')); ?></a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(hprt_url('/thuong-hieu/')); ?>" class="hprt-nav-drawer-link"><?php echo esc_html(hprt_t('nav.brands')); ?></a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(get_post_type_archive_link('hprt_solution')); ?>" class="hprt-nav-drawer-link"><?php echo esc_html(hprt_t('nav.solutions')); ?></a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(hprt_url('/ho-tro-tai-ve/')); ?>" class="hprt-nav-drawer-link"><?php echo esc_html(hprt_t('nav.downloads')); ?></a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(hprt_url('/tin-tuc/')); ?>" class="hprt-nav-drawer-link"><?php echo esc_html(hprt_t('nav.news_events')); ?></a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(hprt_url('/gioi-thieu/')); ?>" class="hprt-nav-drawer-link"><?php echo esc_html(hprt_t('nav.about_us')); ?></a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(hprt_url('/thu-vien/')); ?>" class="hprt-nav-drawer-link"><?php echo esc_html(hprt_t('nav.gallery')); ?></a></li>
                <li class="hprt-nav-acc-item"><a href="https://www.youtube.com/channel/UC8Bb4ybZVKUwrX5OfGDbcDg/videos" target="_blank" rel="noopener" class="hprt-nav-drawer-link"><?php echo esc_html(hprt_t('nav.video')); ?></a></li>
                <li class="hprt-nav-acc-item"><a href="<?php echo esc_url(hprt_url('/lien-he/')); ?>" class="hprt-nav-drawer-link"><?php echo esc_html(hprt_t('nav.contact')); ?></a></li>
                <?php if ($lang_enabled) : ?>
                <li class="hprt-nav-acc-item"><a href="javascript:void(0)" class="hprt-nav-drawer-link hprt-nav-mob-lang-trigger"><?php echo esc_html(hprt_t('nav.lang_prefix')); ?>: <?php echo esc_html($lang_label); ?></a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
<div class="hprt-nav-overlay"></div>
