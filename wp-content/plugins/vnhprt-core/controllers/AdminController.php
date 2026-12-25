<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_menu', function (): void {
    global $menu, $submenu;

    remove_menu_page('edit-comments.php');
    remove_menu_page('tools.php');
    remove_menu_page('themes.php');
    remove_menu_page('plugins.php');
    remove_menu_page('edit.php?post_type=page');
    remove_menu_page('elementor');
    remove_menu_page('edit.php?post_type=elementor_library');
    remove_menu_page('edit.php?post_type=acf-field-group');

    foreach ($menu as $idx => $item) {
        $slug  = strtolower((string) ($item[2] ?? ''));
        $title = strtolower(wp_strip_all_tags((string) ($item[0] ?? '')));
        if (str_contains($slug, 'elementor') || str_contains($title, 'elementor') || str_contains($slug, 'wp-one') || str_contains($slug, 'acf')) {
            unset($menu[$idx]);
        }
    }

    remove_submenu_page('index.php', 'update-core.php');
    foreach (['edit.php?post_type=hprt_product', 'edit.php?post_type=hprt_solution'] as $parent_slug) {
        if (!empty($submenu[$parent_slug]) && is_array($submenu[$parent_slug])) {
            foreach ($submenu[$parent_slug] as $key => $sub_item) {
                $slug = html_entity_decode((string) ($sub_item[2] ?? ''), ENT_QUOTES, 'UTF-8');
                if (str_contains($slug, 'taxonomy=hprt_category') || str_contains($slug, 'taxonomy=hprt_industry')) {
                    unset($submenu[$parent_slug][$key]);
                }
            }
        }
    }

    if (isset($menu[2][0])) {
        $menu[2][0] = 'Tổng quan';
    }
    if (isset($menu[5][0])) {
        $menu[5][0] = 'Tin tức';
    }
    if (isset($submenu['edit.php'][5][0])) {
        $submenu['edit.php'][5][0] = 'Tất cả tin tức';
    }
    if (isset($submenu['edit.php'][10][0])) {
        $submenu['edit.php'][10][0] = 'Thêm tin tức';
    }
    if (isset($menu[10][0])) {
        $menu[10][0] = 'Thư viện ảnh';
    }
    if (isset($menu[20][0])) {
        $menu[20][0] = 'Trang';
    }
    if (isset($menu[70][0])) {
        $menu[70][0] = 'Thành viên';
    }
    if (isset($menu[80][0])) {
        $menu[80][0] = 'Cài đặt hệ thống';
    }

    foreach ($menu as $idx => $item) {
        if (($item[2] ?? '') === 'edit.php?post_type=hprt_product') {
            $menu[$idx][0] = 'Sản phẩm';
        }
    }
    if (isset($submenu['edit.php?post_type=hprt_product'][5][0])) {
        $submenu['edit.php?post_type=hprt_product'][5][0] = 'Tất cả sản phẩm';
    }
    if (isset($submenu['edit.php?post_type=hprt_product'][10][0])) {
        $submenu['edit.php?post_type=hprt_product'][10][0] = 'Thêm sản phẩm mới';
    }
    if (isset($submenu['edit.php?post_type=hprt_solution'][5][0])) {
        $submenu['edit.php?post_type=hprt_solution'][5][0] = 'Tất cả giải pháp';
    }

    if (!current_user_can('manage_options')) {
        remove_menu_page('options-general.php');
        remove_menu_page('users.php');
    }

    add_menu_page(
        'Danh mục sản phẩm',
        'Danh mục',
        'edit_posts',
        'edit-tags.php?taxonomy=hprt_category&post_type=hprt_product',
        '',
        'dashicons-category',
        4
    );

    add_menu_page(
        'Ngành ứng dụng',
        'Ngành ứng dụng',
        'edit_posts',
        'edit-tags.php?taxonomy=hprt_industry&post_type=hprt_product',
        '',
        'dashicons-awards',
        6
    );

    add_menu_page(
        'Đăng xuất',
        'Đăng xuất',
        'read',
        'hprt-logout',
        '__return_null',
        'dashicons-exit',
        999
    );
}, 99999);

add_filter('custom_menu_order', '__return_true');
add_filter('menu_order', function (array $menu_order): array {
    $desired = [
        'index.php',
        'edit-tags.php?taxonomy=hprt_category&post_type=hprt_product',
        'edit.php?post_type=hprt_product',
        'edit-tags.php?taxonomy=hprt_industry&post_type=hprt_product',
        'edit.php?post_type=hprt_brand',
        'edit.php',
        'upload.php',
        'edit.php?post_type=hprt_solution',
        'edit.php?post_type=hprt_policy',
        'edit.php?post_type=hprt_inquiry',
        'users.php',
        'options-general.php',
        'hprt-logout',
    ];

    $ordered = [];
    foreach ($desired as $item) {
        if (in_array($item, $menu_order, true)) {
            $ordered[] = $item;
        }
    }
    foreach ($menu_order as $item) {
        if (!in_array($item, $ordered, true)) {
            $ordered[] = $item;
        }
    }
    return $ordered;
});

add_filter('parent_file', function (string $parent_file): string {
    global $pagenow;
    if ($pagenow === 'edit-tags.php' || $pagenow === 'term.php') {
        $tax = sanitize_key($_GET['taxonomy'] ?? '');
        if ($tax === 'hprt_category') {
            return 'edit-tags.php?taxonomy=hprt_category&post_type=hprt_product';
        }
        if ($tax === 'hprt_industry') {
            return 'edit-tags.php?taxonomy=hprt_industry&post_type=hprt_product';
        }
    }
    return $parent_file;
});

add_action('adminmenu', function (): void {
    ?>
    <li id="hprt-sidebar-brand">
        <a href="<?php echo esc_url(admin_url()); ?>" class="hprt-brand-link">
            <span class="hprt-brand-badge" aria-hidden="true">H</span>
            <span class="hprt-brand-text">
                <strong>VNHPRT</strong>
                <small>Quản trị hệ thống</small>
            </span>
        </a>
    </li>
    <?php
});

add_action('in_admin_header', function (): void {
    include HPRT_VN_CORE_PATH . 'views/admin-topbar.php';
});

add_action('admin_init', function (): void {
    global $pagenow;
    if ($pagenow === 'edit-comments.php' || $pagenow === 'comment.php') {
        wp_safe_redirect(admin_url());
        exit;
    }
    if ($pagenow === 'admin.php' && ($_GET['page'] ?? '') === 'hprt-logout') {
        wp_logout();
        wp_safe_redirect(wp_login_url());
        exit;
    }
});

add_action('add_meta_boxes', function (): void {
    foreach (['hprt_product', 'hprt_solution', 'hprt_inquiry'] as $pt) {
        remove_meta_box('postcustom', $pt, 'normal');
        remove_meta_box('commentstatusdiv', $pt, 'normal');
        remove_meta_box('commentsdiv', $pt, 'normal');
        remove_meta_box('trackbacksdiv', $pt, 'normal');
        remove_meta_box('authordiv', $pt, 'normal');
    }
}, 99);

add_action('admin_bar_menu', function (WP_Admin_Bar $wp_admin_bar): void {
    $wp_admin_bar->remove_node('wp-logo');
    $wp_admin_bar->remove_node('comments');
    $wp_admin_bar->remove_node('updates');
    $wp_admin_bar->remove_node('search');
}, 999);

add_action('admin_enqueue_scripts', function (string $hook): void {
    $css_path = HPRT_VN_CORE_PATH . 'assets/css/admin.css';
    $ver = file_exists($css_path) ? (string) filemtime($css_path) : HPRT_VN_CORE_VERSION;
    wp_enqueue_style('hprt-vn-admin', HPRT_VN_CORE_URL . 'assets/css/admin.css', [], $ver);

    if (in_array($hook, ['post.php', 'post-new.php'], true) && get_post_type() === 'hprt_product') {
        wp_enqueue_media();
    }

    $js_path = HPRT_VN_CORE_PATH . 'assets/js/admin.js';
    $js_ver = file_exists($js_path) ? (string) filemtime($js_path) : HPRT_VN_CORE_VERSION;
    wp_enqueue_script('hprt-vn-admin-js', HPRT_VN_CORE_URL . 'assets/js/admin.js', ['jquery'], $js_ver, true);

    wp_dequeue_script('elementor-ai-media-library');
    wp_deregister_script('elementor-ai-media-library');
    wp_dequeue_script('elementor-ai-gutenberg');
    wp_deregister_script('elementor-ai-gutenberg');
}, 99999);

add_action('login_enqueue_scripts', function (): void {
    $css_path = HPRT_VN_CORE_PATH . 'assets/css/login.css';
    $ver = file_exists($css_path) ? (string) filemtime($css_path) : HPRT_VN_CORE_VERSION;
    wp_enqueue_style('hprt-vn-login', HPRT_VN_CORE_URL . 'assets/css/login.css', [], $ver);
}, 999);

add_filter('login_headertext', function (): string {
    $logo_path = WP_CONTENT_DIR . '/themes/vnhprt-ui/assets/images/logo_hprt.png';
    if (file_exists($logo_path)) {
        $logo_url = content_url('themes/vnhprt-ui/assets/images/logo_hprt.png?v=' . filemtime($logo_path));
        $badge = '<img src="' . esc_url($logo_url) . '" alt="VNHPRT" class="hprt-login-logo-img">';
    } else {
        $badge = '<span class="hprt-login-brand-badge" aria-hidden="true">H</span>';
    }
    return $badge
         . '<span class="hprt-login-brand-name">VNHPRT</span>'
         . '<span class="hprt-login-brand-sub">Hệ thống quản trị nội bộ &bull; Multimex Việt Nam</span>';
});
add_filter('login_headerurl', fn(): string => home_url('/'));
add_filter('admin_title', fn(): string => 'hprt - Nhà sản xuất máy in nhiệt, máy in mã vạch, máy in POS hàng đầu', 999);
add_filter('login_title', fn(): string => 'hprt - Nhà sản xuất máy in nhiệt, máy in mã vạch, máy in POS hàng đầu', 999);
add_action('login_footer', function (): void {
    echo '<div class="hprt-login-footer">&copy; ' . esc_html(gmdate('Y')) . ' VNHPRT &bull; Phân phối chính hãng bởi Multimex Việt Nam</div>';
    echo '<script>document.addEventListener("DOMContentLoaded",function(){var u=document.getElementById("user_login"),p=document.getElementById("user_pass");if(u)u.placeholder="Nhập tên đăng nhập hoặc email...";if(p)p.placeholder="Nhập mật khẩu...";var fm=document.querySelector("#loginform .forgetmenot"),lost=document.querySelector("#nav a");if(fm&&lost){fm.classList.add("hprt-remember-row");lost.classList.add("hprt-lost-link");fm.appendChild(lost);var nav=document.getElementById("nav");if(nav)nav.style.display="none";}});</script>';
});

function hprt_vn_render_admin_favicon(): void {
    $icon_path = WP_CONTENT_DIR . '/themes/vnhprt-ui/assets/images/logo_hprt.png';
    if (file_exists($icon_path)) {
        $icon_url = content_url('themes/vnhprt-ui/assets/images/logo_hprt.png?v=' . filemtime($icon_path));
        echo '<link rel="icon" type="image/png" href="' . esc_url($icon_url) . '">' . "\n";
    }
}
add_action('admin_head', 'hprt_vn_render_admin_favicon', 5);
add_action('login_head', 'hprt_vn_render_admin_favicon', 5);

add_filter('use_block_editor_for_post_type', function (bool $use_block_editor, string $post_type): bool {
    if (in_array($post_type, ['hprt_product', 'hprt_solution', 'hprt_policy', 'hprt_brand', 'post'], true)) {
        return false;
    }
    return $use_block_editor;
}, 10, 2);

foreach (['hprt_product', 'hprt_solution', 'hprt_policy', 'hprt_brand', 'post', 'hprt_inquiry'] as $pt_layout) {
    add_filter("get_user_option_screen_layout_{$pt_layout}", fn(): int => 1);
    add_filter("get_user_option_closedpostboxes_{$pt_layout}", fn(): array => []);
    add_filter("get_user_option_metaboxhidden_{$pt_layout}", fn(): array => []);
}

add_filter('enter_title_here', function (string $title, WP_Post $post): string {
    return match ($post->post_type) {
        'hprt_product'  => 'Tên sản phẩm',
        'hprt_solution' => 'Tên giải pháp',
        'hprt_policy'   => 'Tiêu đề chính sách',
        'hprt_brand'    => 'Tên thương hiệu (vd: HPRT, Hanin, iDPRT...)',
        'post'          => 'Tiêu đề tin tức',
        'hprt_inquiry'  => 'Tiêu đề yêu cầu / Tên khách hàng',
        default         => $title,
    };
}, 10, 2);

add_action('edit_form_top', function (WP_Post $post): void {
    $back_map = [
        'hprt_product'  => ['url' => admin_url('edit.php?post_type=hprt_product'), 'label' => 'Quay lại danh sách sản phẩm'],
        'hprt_solution' => ['url' => admin_url('edit.php?post_type=hprt_solution'), 'label' => 'Quay lại danh sách giải pháp'],
        'hprt_policy'   => ['url' => admin_url('edit.php?post_type=hprt_policy'), 'label' => 'Quay lại danh sách chính sách'],
        'hprt_brand'    => ['url' => admin_url('edit.php?post_type=hprt_brand'), 'label' => 'Quay lại danh sách thương hiệu'],
        'post'          => ['url' => admin_url('edit.php'), 'label' => 'Quay lại danh sách tin tức'],
        'hprt_inquiry'  => ['url' => admin_url('edit.php?post_type=hprt_inquiry'), 'label' => 'Quay lại danh sách yêu cầu'],
    ];
    if (!isset($back_map[$post->post_type])) {
        return;
    }
    $b = $back_map[$post->post_type];
    echo '<div class="hprt-back-bar"><a href="' . esc_url($b['url']) . '" class="hprt-back-link">&larr; ' . esc_html($b['label']) . '</a></div>';
});

remove_action('admin_color_scheme_picker', 'admin_color_scheme_picker');

add_action('admin_notices', function (): void {
    global $pagenow;
    if (in_array($pagenow, ['user-new.php', 'user-edit.php', 'profile.php'], true)) {
        echo '<div class="hprt-back-bar"><a href="' . esc_url(admin_url('users.php')) . '" class="hprt-back-link">&larr; Quay lại danh sách thành viên</a></div>';
    }
});

add_action('enqueue_block_editor_assets', function (): void {
    wp_dequeue_script('elementor-ai-gutenberg');
    wp_deregister_script('elementor-ai-gutenberg');
    $js = "wp.domReady(function(){ if (wp.data && wp.data.select('core/edit-post') && wp.data.select('core/edit-post').isFeatureActive('fullscreenMode')) { wp.data.dispatch('core/edit-post').toggleFeature('fullscreenMode'); } });";
    wp_add_inline_script('wp-edit-post', $js);
}, 99999);

add_filter('admin_footer_text', fn(): string => 'Hệ thống quản trị <strong>VNHPRT</strong> – Phân phối &amp; Bảo hành bởi <strong>Multimex Việt Nam</strong>.');
