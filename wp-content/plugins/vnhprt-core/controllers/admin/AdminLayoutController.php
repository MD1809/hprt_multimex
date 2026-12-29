<?php
if (!defined('ABSPATH')) {
    exit;
}

function hprt_vn_register_post_page_admin(array $cfg): void {
    $pt = $cfg['post_type'];

    if (empty($cfg['use_block_editor'])) {
        add_filter('use_block_editor_for_post_type', function (bool $use, string $type) use ($pt): bool {
            return $type === $pt ? false : $use;
        }, 10, 2);
    }

    add_filter("get_user_option_screen_layout_{$pt}", fn(): int => 1);
    add_filter("get_user_option_closedpostboxes_{$pt}", fn(): array => []);
    add_filter("get_user_option_metaboxhidden_{$pt}", fn(): array => []);

    add_filter('views_edit-' . $pt, function (array $views) use ($pt): array {
        $filtered = [];
        if (isset($views['all'])) {
            $filtered['all'] = $views['all'];
        }
        if (isset($views['trash'])) {
            $filtered['trash'] = $views['trash'];
        } else {
            $is_trash = sanitize_key((string) ($_GET['post_status'] ?? '')) === 'trash';
            $url = admin_url('edit.php?post_status=trash&post_type=' . $pt);
            $filtered['trash'] = sprintf(
                '<a href="%s" class="%s">Thùng rác <span class="count">(0)</span></a>',
                esc_url($url),
                $is_trash ? 'current' : ''
            );
        }
        return $filtered;
    });

    if (!empty($cfg['title_placeholder'])) {
        add_filter('enter_title_here', function (string $title, WP_Post $post) use ($pt, $cfg): string {
            return $post->post_type === $pt ? $cfg['title_placeholder'] : $title;
        }, 10, 2);
    }

    if (!empty($cfg['back_label'])) {
        add_action('edit_form_top', function (WP_Post $post) use ($pt, $cfg): void {
            if ($post->post_type !== $pt) {
                return;
            }
            $url = $pt === 'post' ? admin_url('edit.php') : admin_url('edit.php?post_type=' . $pt);
            echo '<div class="hprt-back-bar"><a href="' . esc_url($url) . '" class="hprt-back-link">&larr; ' . esc_html($cfg['back_label']) . '</a></div>';
        });
    }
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
    remove_menu_page('mlang');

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
        $menu[2][0] = hprt_admin_t('menu.dashboard');
    }
    if (isset($menu[5][0])) {
        $menu[5][0] = hprt_admin_t('menu.news');
    }
    if (isset($submenu['edit.php'][5][0])) {
        $submenu['edit.php'][5][0] = hprt_admin_lang() === 'en' ? 'All News' : 'Tất cả tin tức';
    }
    if (isset($submenu['edit.php'][10][0])) {
        $submenu['edit.php'][10][0] = hprt_admin_lang() === 'en' ? 'Add News' : 'Thêm tin tức';
    }
    if (isset($menu[10][0])) {
        $menu[10][0] = hprt_admin_t('menu.media');
    }
    if (isset($menu[20][0])) {
        $menu[20][0] = hprt_admin_lang() === 'en' ? 'Pages' : 'Trang';
    }
    if (isset($menu[70][0])) {
        $menu[70][0] = hprt_admin_t('menu.users');
    }
    if (isset($menu[80][0])) {
        $menu[80][0] = hprt_admin_t('menu.system_settings');
    }

    foreach ($menu as $idx => $item) {
        if (($item[2] ?? '') === 'edit.php?post_type=hprt_product') {
            $menu[$idx][0] = hprt_admin_t('menu.products');
        }
    }
    if (isset($submenu['edit.php?post_type=hprt_product'][5][0])) {
        $submenu['edit.php?post_type=hprt_product'][5][0] = hprt_admin_lang() === 'en' ? 'All Products' : 'Tất cả sản phẩm';
    }
    if (isset($submenu['edit.php?post_type=hprt_product'][10][0])) {
        $submenu['edit.php?post_type=hprt_product'][10][0] = hprt_admin_t('cpt.product_add');
    }
    if (isset($submenu['edit.php?post_type=hprt_solution'][5][0])) {
        $submenu['edit.php?post_type=hprt_solution'][5][0] = hprt_admin_lang() === 'en' ? 'All Solutions' : 'Tất cả giải pháp';
    }

    remove_menu_page('options-general.php');

    if (!current_user_can('manage_options')) {
        remove_menu_page('users.php');
    }

    add_menu_page(
        hprt_admin_t('cpt.category'),
        hprt_admin_t('menu.categories'),
        'edit_posts',
        'edit-tags.php?taxonomy=hprt_category&post_type=hprt_product',
        '',
        'dashicons-category',
        4
    );

    add_menu_page(
        hprt_admin_t('menu.industries'),
        hprt_admin_t('menu.industries'),
        'edit_posts',
        'edit-tags.php?taxonomy=hprt_industry&post_type=hprt_product',
        '',
        'dashicons-awards',
        6
    );

    add_menu_page(
        hprt_admin_t('common.logout'),
        hprt_admin_t('common.logout'),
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
        'edit.php?post_type=hprt_product',
        'edit-tags.php?taxonomy=hprt_category&post_type=hprt_product',
        'edit-tags.php?taxonomy=hprt_industry&post_type=hprt_product',
        'edit.php?post_type=hprt_brand',
        'edit.php?post_type=hprt_solution',
        'edit.php',
        'hprt-gallery',
        'hprt-apps',
        'edit.php?post_type=hprt_policy',
        'upload.php',
        'edit.php?post_type=hprt_inquiry',
        'hprt-contact-info',
        'users.php',
        'hprt-system-settings',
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

add_action('adminmenu', function (): void {
    ?>
    <li id="hprt-sidebar-brand">
        <a href="<?php echo esc_url(admin_url()); ?>" class="hprt-brand-link">
            <span class="hprt-brand-badge" aria-hidden="true">H</span>
            <span class="hprt-brand-text">
                <strong>VNHPRT</strong>
                <small><?php echo esc_html(hprt_admin_lang() === 'en' ? 'Admin System' : 'Quản trị hệ thống'); ?></small>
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
    foreach (['hprt_product', 'hprt_solution', 'hprt_inquiry', 'post'] as $pt) {
        remove_meta_box('postcustom', $pt, 'normal');
        remove_meta_box('commentstatusdiv', $pt, 'normal');
        remove_meta_box('commentsdiv', $pt, 'normal');
        remove_meta_box('trackbacksdiv', $pt, 'normal');
        remove_meta_box('authordiv', $pt, 'normal');
    }
    remove_meta_box('formatdiv', 'post', 'side');
    remove_meta_box('tagsdiv-post_tag', 'post', 'side');
    remove_meta_box('revisionsdiv', 'post', 'normal');
    remove_meta_box('slugdiv', 'post', 'normal');
    remove_meta_box('postexcerpt', 'post', 'normal');
    remove_meta_box('pageparentdiv', 'post', 'side');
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
    wp_localize_script('hprt-vn-admin-js', 'hprtAdminI18n', [
        'grpProducts' => hprt_admin_t('menu.grp_products'),
        'grpContent'  => hprt_admin_t('menu.grp_content'),
        'grpSystem'   => hprt_admin_t('menu.grp_system'),
    ]);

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

add_filter('post_row_actions', function (array $actions, WP_Post $post): array {
    if ($post->post_status === 'trash') {
        return $actions;
    }
    if (isset($actions['edit'])) {
        $actions['edit'] = preg_replace('/>[^<]*<\/a>/', '>' . esc_html(hprt_admin_t('common.edit')) . '</a>', $actions['edit']);
    }
    if (isset($actions['trash'])) {
        $actions['trash'] = preg_replace('/>[^<]*<\/a>/', '>' . esc_html(hprt_admin_t('common.delete')) . '</a>', $actions['trash']);
    }
    return $actions;
}, 20, 2);

add_action('enqueue_block_editor_assets', function (): void {
    wp_dequeue_script('elementor-ai-gutenberg');
    wp_deregister_script('elementor-ai-gutenberg');
    $js = "wp.domReady(function(){ if (wp.data && wp.data.select('core/edit-post') && wp.data.select('core/edit-post').isFeatureActive('fullscreenMode')) { wp.data.dispatch('core/edit-post').toggleFeature('fullscreenMode'); } });";
    wp_add_inline_script('wp-edit-post', $js);
}, 99999);

add_filter('admin_footer_text', fn(): string => 'Hệ thống quản trị <strong>VNHPRT</strong> – Phân phối &amp; Bảo hành bởi <strong>Multimex Việt Nam</strong>.');
