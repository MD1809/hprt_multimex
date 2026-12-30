<?php
if (!defined('ABSPATH')) {
    exit;
}

add_filter('show_admin_bar', '__return_false');

define('HPRT_THEME_VERSION', '2.0.0');
define('HPRT_THEME_DIR', get_template_directory());
define('HPRT_THEME_URI', get_template_directory_uri());

add_action('after_setup_theme', function (): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('elementor');

    register_nav_menus([
        'primary'          => 'Menu chính (Header)',
        'footer_products'  => 'Footer - Sản phẩm',
        'footer_solutions' => 'Footer - Giải pháp',
    ]);
});

add_action('wp_enqueue_scripts', function (): void {
    $v = HPRT_THEME_URI . '/assets/vendor';

    wp_enqueue_style('hprt-swiper', $v . '/newhprt/styles/swiper.min.css', [], HPRT_THEME_VERSION);
    wp_enqueue_style('hprt-main', $v . '/newhprt/styles/main.css', ['hprt-swiper'], HPRT_THEME_VERSION);
    wp_enqueue_style('hprt-newh-style', $v . '/newh/style.css', ['hprt-main'], HPRT_THEME_VERSION);
    wp_enqueue_style('hprt-select2', $v . '/styles/select2.css', ['hprt-newh-style'], HPRT_THEME_VERSION);
    wp_enqueue_style('hprt-xp', $v . '/newhprt/styles/xp.css', ['hprt-select2'], HPRT_THEME_VERSION);
    $css_ver = file_exists(HPRT_THEME_DIR . '/assets/css/vn-exact.css') ? (string) filemtime(HPRT_THEME_DIR . '/assets/css/vn-exact.css') : HPRT_THEME_VERSION;
    wp_enqueue_style('hprt-vn-exact', HPRT_THEME_URI . '/assets/css/vn-exact.css', ['hprt-xp'], $css_ver);

    wp_enqueue_script('hprt-jq', $v . '/newhprt/js/jquery.min.js', [], HPRT_THEME_VERSION, false);
    wp_enqueue_script('hprt-swiper-js', $v . '/newhprt/js/swiper.min.js', ['hprt-jq'], HPRT_THEME_VERSION, true);
    wp_enqueue_script('hprt-velocity', $v . '/newhprt/js/velocity1.5.0.min.js', ['hprt-jq'], HPRT_THEME_VERSION, true);
    wp_enqueue_script('hprt-countto', $v . '/newhprt/js/jquery.countTo.js', ['hprt-jq'], HPRT_THEME_VERSION, true);
    wp_enqueue_script('hprt-slide', $v . '/newhprt/js/slide.js', ['hprt-jq'], HPRT_THEME_VERSION, true);
    wp_enqueue_script('hprt-main-js', $v . '/newhprt/js/main.js', ['hprt-jq', 'hprt-velocity'], HPRT_THEME_VERSION, true);
    wp_enqueue_script('hprt-newh-script', $v . '/newh/script.js', ['hprt-jq'], HPRT_THEME_VERSION, true);
    wp_enqueue_script('hprt-select2-js', $v . '/js/select2.js', ['hprt-jq'], HPRT_THEME_VERSION, true);
    $js_ver = file_exists(HPRT_THEME_DIR . '/assets/js/vn-exact.js') ? (string) filemtime(HPRT_THEME_DIR . '/assets/js/vn-exact.js') : HPRT_THEME_VERSION;
    wp_enqueue_script('hprt-vn-exact-js', HPRT_THEME_URI . '/assets/js/vn-exact.js', ['hprt-main-js', 'hprt-swiper-js', 'hprt-countto'], $js_ver, true);

    wp_localize_script('hprt-vn-exact-js', 'hprtVnConfig', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'homeUrl' => home_url('/'),
        'nonce'   => wp_create_nonce('hprt_vn_quote_nonce'),
    ]);
});

function hprt_vendor_url(string $rel): string {
    return HPRT_THEME_URI . '/assets/vendor/' . ltrim($rel, '/');
}

function hprt_image_url(string $rel): string {
    return HPRT_THEME_URI . '/assets/images/' . ltrim($rel, '/');
}

add_filter('pre_get_document_title', function (): string {
    $s = function_exists('hprt_vn_get_system_settings') ? hprt_vn_get_system_settings() : [];
    $name = trim((string) ($s['site_title'] ?? get_bloginfo('name')));
    $desc = trim((string) ($s['site_tagline'] ?? get_bloginfo('description')));
    if ($name !== '' && $desc !== '') {
        return $name . ' - ' . $desc;
    }
    return $name ?: ($desc ?: 'HPRT Việt Nam');
}, 999);

add_action('wp_head', function (): void {
    $s = function_exists('hprt_vn_get_system_settings') ? hprt_vn_get_system_settings() : [];
    $custom_icon = trim((string) ($s['favicon_url'] ?? ''));
    if ($custom_icon !== '') {
        echo '<link rel="icon" href="' . esc_url($custom_icon) . '">' . "\n";
        echo '<link rel="apple-touch-icon" href="' . esc_url($custom_icon) . '">' . "\n";
    }
}, 5);

function hprt_lang(): string {
    if (function_exists('pll_current_language')) {
        $l = (string) pll_current_language('slug');
        if ($l !== '') {
            return $l;
        }
    }
    return 'vi';
}

add_filter('pll_get_post_types', function (array $post_types): array {
    foreach (['hprt_product', 'hprt_solution', 'hprt_brand', 'hprt_policy'] as $pt) {
        $post_types[$pt] = $pt;
    }
    return $post_types;
});

add_filter('pll_get_taxonomies', function (array $taxonomies): array {
    foreach (['hprt_category', 'hprt_industry'] as $tax) {
        $taxonomies[$tax] = $tax;
    }
    return $taxonomies;
});

function hprt_t(string $key, string $fallback = ''): string {
    static $dicts = [];
    $lang = hprt_lang();
    if (!isset($dicts['vi'])) {
        $vi_file = HPRT_THEME_DIR . '/languages/vi.php';
        $dicts['vi'] = file_exists($vi_file) ? (array) require $vi_file : [];
    }
    if (!isset($dicts[$lang])) {
        $lang_file = HPRT_THEME_DIR . '/languages/' . sanitize_file_name($lang) . '.php';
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

function hprt_url(string $vi_path): string {
    $lang = hprt_lang();
    $clean = trim($vi_path, '/');
    if ($clean === '') {
        return function_exists('pll_home_url') ? (string) pll_home_url($lang) : home_url('/');
    }
    if ($lang === 'vi' || !function_exists('pll_get_post')) {
        return home_url('/' . $clean . '/');
    }
    // Check page by path
    $page = get_page_by_path($clean);
    if ($page instanceof WP_Post) {
        $tr_id = pll_get_post($page->ID, $lang);
        if ($tr_id) {
            return (string) get_permalink($tr_id);
        }
    }
    // Check category or hprt_category / hprt_solution / hprt_policy
    if (strpos($clean, 'danh-muc/') === 0) {
        $slug = substr($clean, strlen('danh-muc/'));
        $term = get_term_by('slug', $slug, 'hprt_category');
        if ($term && !is_wp_error($term) && function_exists('pll_get_term')) {
            $tr_tid = pll_get_term($term->term_id, $lang);
            if ($tr_tid) {
                $link = get_term_link((int) $tr_tid, 'hprt_category');
                if (!is_wp_error($link)) {
                    return (string) $link;
                }
            }
        }
    } elseif (strpos($clean, 'category/') === 0) {
        $slug = substr($clean, strlen('category/'));
        $term = get_term_by('slug', $slug, 'category');
        if ($term && !is_wp_error($term) && function_exists('pll_get_term')) {
            $tr_tid = pll_get_term($term->term_id, $lang);
            if ($tr_tid) {
                $link = get_term_link((int) $tr_tid, 'category');
                if (!is_wp_error($link)) {
                    return (string) $link;
                }
            }
        }
    } elseif (strpos($clean, 'chinh-sach/') === 0) {
        $slug = substr($clean, strlen('chinh-sach/'));
        $p = get_page_by_path($slug, OBJECT, 'hprt_policy');
        if ($p instanceof WP_Post) {
            $tr_id = pll_get_post($p->ID, $lang);
            if ($tr_id) {
                return (string) get_permalink($tr_id);
            }
        }
    } elseif (strpos($clean, 'giai-phap/') === 0) {
        $slug = substr($clean, strlen('giai-phap/'));
        $p = get_page_by_path($slug, OBJECT, 'hprt_solution');
        if ($p instanceof WP_Post) {
            $tr_id = pll_get_post($p->ID, $lang);
            if ($tr_id) {
                return (string) get_permalink($tr_id);
            }
        }
    } elseif (strpos($clean, 'san-pham/') === 0) {
        $slug = substr($clean, strlen('san-pham/'));
        $p = get_page_by_path($slug, OBJECT, 'hprt_product');
        if ($p instanceof WP_Post) {
            $tr_id = pll_get_post($p->ID, $lang);
            if ($tr_id) {
                return (string) get_permalink($tr_id);
            }
        }
    }
    return home_url('/' . $lang . '/' . $clean . '/');
}

function hprt_product_url(string $vi_slug, string $fallback_vi_path = '/san-pham/'): string {
    $lang = hprt_lang();
    $clean = trim($vi_slug, '/');
    $p = get_page_by_path($clean, OBJECT, 'hprt_product');
    if ($p instanceof WP_Post) {
        if ($lang !== 'vi' && function_exists('pll_get_post')) {
            $tr_id = pll_get_post($p->ID, $lang);
            if ($tr_id) {
                return (string) get_permalink($tr_id);
            }
        }
        return (string) get_permalink($p->ID);
    }
    return hprt_url($fallback_vi_path);
}

/**
 * Route legacy hprt_category archive URLs to their dedicated upgraded landing pages.
 */
add_filter('term_link', function ($url, $term, $taxonomy) {
    if ($taxonomy !== 'hprt_category' || !($term instanceof WP_Term)) {
        return $url;
    }
    if (in_array($term->slug, ['thiet-bi-in-tieu-dung', 'consumer-printers'], true)) {
        return hprt_url('/dien-tu-tieu-dung/');
    }
    if (in_array($term->slug, ['may-in-det-ky-thuat-so', 'digital-textile-printers'], true)) {
        return hprt_url('/may-in-det-ky-thuat-so/');
    }
    return $url;
}, 10, 3);

add_action('template_redirect', function () {
    if (is_tax('hprt_category', ['thiet-bi-in-tieu-dung', 'consumer-printers'])) {
        wp_safe_redirect(hprt_url('/dien-tu-tieu-dung/'), 301);
        exit;
    }
    if (is_tax('hprt_category', ['may-in-det-ky-thuat-so', 'digital-textile-printers'])) {
        wp_safe_redirect(hprt_url('/may-in-det-ky-thuat-so/'), 301);
        exit;
    }
});

function hprt_vn_site_asset(string $filename): string {
    $theme_path = HPRT_THEME_DIR . '/assets/images/' . $filename;
    if (file_exists($theme_path)) {
        return HPRT_THEME_URI . '/assets/images/' . $filename;
    }
    return '';
}

function hprt_vn_get_categories(): array {
    $args = [
        'taxonomy'   => 'hprt_category',
        'hide_empty' => false,
    ];
    if (function_exists('pll_current_language')) {
        $args['lang'] = hprt_lang();
    }
    $terms = get_terms($args);
    if (is_wp_error($terms) || empty($terms)) {
        return [];
    }
    usort($terms, function ($a, $b) {
        $oa = (int) (get_term_meta($a->term_id, '_hprt_cat_order', true) ?: 99);
        $ob = (int) (get_term_meta($b->term_id, '_hprt_cat_order', true) ?: 99);
        return $oa <=> $ob;
    });
    return $terms;
}

function hprt_vn_render_branch_options(bool $with_address = true): void {
    $company  = function_exists('hprt_vn_company_info') ? hprt_vn_company_info() : [];
    $branches = is_array($company['branches'] ?? null) ? $company['branches'] : [];
    if (empty($branches)) {
        echo '<option value="Trụ sở chính">Trụ sở chính</option>';
        return;
    }
    foreach ($branches as $br) {
        $region  = trim((string) ($br['region'] ?? ''));
        $address = trim((string) ($br['address'] ?? ''));
        $phone   = trim((string) ($br['phone'] ?? ''));
        if ($region === '') {
            continue;
        }
        $label = $region;
        if ($with_address && $address !== '') {
            $label .= ' – ' . $address;
        }
        if ($phone !== '') {
            $label .= ' (' . $phone . ')';
        }
        echo '<option value="' . esc_attr($region) . '">' . esc_html($label) . '</option>';
    }
}

function hprt_vn_breadcrumbs(): void {
    echo '<div class="crumbs" style="font-size: 14px; margin: 12px auto; max-width: 1440px; padding: 0 15px;">';
    echo '<span style="color: #f36f2f;"><a href="' . esc_url(hprt_url('/')) . '">' . esc_html(hprt_t('crumb.home')) . '</a> &nbsp;&gt;&nbsp;</span>';
    if (is_post_type_archive('hprt_product')) {
        echo '<span>' . esc_html(hprt_t('nav.products')) . '</span>';
    } elseif (is_tax('hprt_category')) {
        $term = get_queried_object();
        echo '<span><a href="' . esc_url(get_post_type_archive_link('hprt_product')) . '">' . esc_html(hprt_t('nav.products')) . '</a> &nbsp;&gt;&nbsp;</span>';
        echo '<span>' . esc_html($term->name) . '</span>';
    } elseif (is_singular('hprt_product')) {
        echo '<span><a href="' . esc_url(get_post_type_archive_link('hprt_product')) . '">' . esc_html(hprt_t('nav.products')) . '</a> &nbsp;&gt;&nbsp;</span>';
        $terms = get_the_terms(get_the_ID(), 'hprt_category');
        if ($terms && !is_wp_error($terms)) {
            $t = $terms[0];
            echo '<span><a href="' . esc_url(get_term_link($t)) . '">' . esc_html($t->name) . '</a> &nbsp;&gt;&nbsp;</span>';
        }
        $model = get_post_meta(get_the_ID(), '_hprt_model_code', true);
        echo '<span>' . esc_html($model ?: get_the_title()) . '</span>';
    } elseif (is_post_type_archive('hprt_solution') || is_singular('hprt_solution')) {
        echo '<span><a href="' . esc_url(get_post_type_archive_link('hprt_solution')) . '">' . esc_html(hprt_t('nav.solutions')) . '</a></span>';
        if (is_singular()) {
            echo '<span> &nbsp;&gt;&nbsp; ' . esc_html(get_the_title()) . '</span>';
        }
    } elseif (is_singular('hprt_policy')) {
        echo '<span>' . esc_html(hprt_t('crumb.policy_support')) . ' &nbsp;&gt;&nbsp; ' . esc_html(get_the_title()) . '</span>';
    } elseif (is_search()) {
        echo '<span>' . esc_html(hprt_t('crumb.search')) . '</span>';
    } elseif (is_page()) {
        echo '<span>' . esc_html(get_the_title()) . '</span>';
    } elseif (is_home() || is_category() || is_single()) {
        echo '<span><a href="' . esc_url(hprt_url('/tin-tuc/')) . '">' . esc_html(hprt_t('nav.news_events')) . '</a></span>';
        if (is_category()) {
            echo '<span> &nbsp;&gt;&nbsp; ' . esc_html(single_cat_title('', false)) . '</span>';
        } elseif (is_single()) {
            echo '<span> &nbsp;&gt;&nbsp; ' . esc_html(get_the_title()) . '</span>';
        }
    }
    echo '</div>';
}

add_action('pre_get_posts', function (WP_Query $q): void {
    if (!is_admin() && $q->is_main_query()) {
        if ($q->is_search()) {
            $q->set('post_type', ['hprt_product', 'hprt_solution', 'post', 'page']);
            $q->set('posts_per_page', 24);
        }
        if ($q->is_post_type_archive('hprt_product') || $q->is_tax('hprt_category')) {
            $q->set('posts_per_page', -1);
        }
        if ($q->is_home() || $q->is_category()) {
            $q->set('posts_per_page', 9);
        }
    }
});

add_action('wp_head', function (): void {
    if (!function_exists('hprt_vn_company_info')) {
        return;
    }
    $info = hprt_vn_company_info();
    $schema = [
        '@context' => 'https://schema.org',
        '@type'    => 'Organization',
        'name'     => 'HPRT Việt Nam – ' . $info['company_name'],
        'url'      => home_url('/'),
        'taxID'    => $info['mst'],
        'sameAs'   => [$info['multimex_url'], $info['facebook_url']],
        'contactPoint' => [
            ['@type' => 'ContactPoint', 'telephone' => '+84-243-9949-888', 'areaServed' => 'VN', 'contactType' => 'sales', 'name' => 'Hà Nội'],
            ['@type' => 'ContactPoint', 'telephone' => '+84-283-8826-668', 'areaServed' => 'VN', 'contactType' => 'sales', 'name' => 'TP. Hồ Chí Minh'],
        ],
    ];
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
});
