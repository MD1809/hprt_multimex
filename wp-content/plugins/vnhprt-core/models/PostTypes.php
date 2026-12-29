<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('init', 'hprt_vn_register_post_types');

function hprt_vn_register_post_types(): void {

    register_taxonomy('hprt_category', ['hprt_product'], [
        'labels' => [
            'name'          => hprt_admin_t('cpt.category'),
            'singular_name' => hprt_admin_t('menu.categories'),
            'search_items'  => hprt_admin_lang() === 'en' ? 'Search Categories' : 'Tìm danh mục',
            'all_items'     => hprt_admin_lang() === 'en' ? 'All Categories' : 'Tất cả danh mục',
            'edit_item'     => hprt_admin_lang() === 'en' ? 'Edit Category' : 'Sửa danh mục',
            'update_item'   => hprt_admin_lang() === 'en' ? 'Update Category' : 'Cập nhật danh mục',
            'add_new_item'  => hprt_admin_lang() === 'en' ? 'Add New Category' : 'Thêm danh mục mới',
            'menu_name'     => hprt_admin_t('cpt.category'),
        ],
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'danh-muc', 'with_front' => false],
    ]);

    register_taxonomy('hprt_industry', ['hprt_product', 'hprt_solution'], [
        'labels' => [
            'name'              => hprt_admin_t('cpt.industry'),
            'singular_name'     => hprt_admin_t('cpt.industry'),
            'all_items'         => hprt_admin_lang() === 'en' ? 'All Industries' : 'Tất cả ngành',
            'parent_item'       => hprt_admin_lang() === 'en' ? 'Parent Industry' : 'Ngành cha',
            'parent_item_colon' => hprt_admin_lang() === 'en' ? 'Parent Industry:' : 'Ngành cha:',
            'edit_item'         => hprt_admin_lang() === 'en' ? 'Edit Industry' : 'Sửa ngành ứng dụng',
            'update_item'       => hprt_admin_lang() === 'en' ? 'Update Industry' : 'Cập nhật ngành ứng dụng',
            'add_new_item'      => hprt_admin_lang() === 'en' ? 'Add New Industry' : 'Thêm ngành ứng dụng',
            'new_item_name'     => hprt_admin_lang() === 'en' ? 'New Industry Name' : 'Tên ngành mới',
            'search_items'      => hprt_admin_lang() === 'en' ? 'Search Industries' : 'Tìm ngành',
            'menu_name'         => hprt_admin_t('cpt.industry'),
        ],
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'nganh-ung-dung', 'with_front' => false],
    ]);

    register_post_type('hprt_product', [
        'labels' => [
            'name'               => hprt_admin_t('cpt.product'),
            'singular_name'      => hprt_admin_t('menu.products'),
            'add_new'            => hprt_admin_t('common.add_new'),
            'add_new_item'       => hprt_admin_t('cpt.product_add'),
            'edit_item'          => hprt_admin_t('cpt.product_edit'),
            'new_item'           => hprt_admin_t('cpt.product_add'),
            'view_item'          => hprt_admin_lang() === 'en' ? 'View Product' : 'Xem sản phẩm',
            'search_items'       => hprt_admin_lang() === 'en' ? 'Search Products' : 'Tìm kiếm sản phẩm',
            'not_found'          => hprt_admin_lang() === 'en' ? 'No products found' : 'Không tìm thấy sản phẩm',
            'menu_name'          => hprt_admin_t('cpt.product'),
        ],
        'public'             => true,
        'has_archive'        => 'san-pham',
        'rewrite'            => ['slug' => 'san-pham', 'with_front' => false],
        'menu_icon'          => 'dashicons-printer',
        'menu_position'      => 5,
        'supports'           => ['title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'],
        'show_in_rest'       => true,
        'taxonomies'         => ['hprt_category', 'hprt_industry'],
    ]);

    register_post_type('hprt_solution', [
        'labels' => [
            'name'          => hprt_admin_t('cpt.solution'),
            'singular_name' => hprt_admin_t('cpt.solution'),
            'add_new_item'  => hprt_admin_t('cpt.solution_add'),
            'edit_item'     => hprt_admin_t('cpt.solution_edit'),
            'search_items'  => hprt_admin_lang() === 'en' ? 'Search Solutions' : 'Tìm giải pháp',
            'menu_name'     => hprt_admin_t('menu.solutions'),
        ],
        'public'        => true,
        'has_archive'   => 'giai-phap',
        'rewrite'       => ['slug' => 'giai-phap', 'with_front' => false],
        'menu_icon'     => 'dashicons-lightbulb',
        'menu_position' => 6,
        'supports'      => ['title', 'editor', 'excerpt', 'thumbnail'],
        'show_in_rest'  => true,
        'taxonomies'    => ['hprt_industry'],
    ]);

    register_post_type('hprt_brand', [
        'labels' => [
            'name'          => hprt_admin_t('cpt.brand'),
            'singular_name' => hprt_admin_t('cpt.brand'),
            'add_new'       => hprt_admin_t('common.add_new'),
            'add_new_item'  => hprt_admin_t('cpt.brand_add'),
            'edit_item'     => hprt_admin_t('cpt.brand_edit'),
            'new_item'      => hprt_admin_t('cpt.brand_add'),
            'search_items'  => hprt_admin_lang() === 'en' ? 'Search Brands' : 'Tìm thương hiệu',
            'not_found'     => hprt_admin_lang() === 'en' ? 'No brands found' : 'Không tìm thấy thương hiệu',
            'menu_name'     => hprt_admin_t('menu.brands'),
        ],
        'public'        => false,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'menu_icon'     => 'dashicons-tag',
        'menu_position' => 6,
        'supports'      => ['title', 'editor', 'thumbnail'],
        'show_in_rest'  => true,
    ]);

    register_post_type('hprt_policy', [
        'labels' => [
            'name'          => hprt_admin_t('cpt.policy'),
            'singular_name' => hprt_admin_t('cpt.policy'),
            'add_new'       => hprt_admin_t('common.add_new'),
            'add_new_item'  => hprt_admin_t('cpt.policy_add'),
            'edit_item'     => hprt_admin_t('cpt.policy_edit'),
            'new_item'      => hprt_admin_t('cpt.policy_add'),
            'search_items'  => hprt_admin_lang() === 'en' ? 'Search Policies' : 'Tìm chính sách',
            'not_found'     => hprt_admin_lang() === 'en' ? 'No policies found' : 'Không tìm thấy chính sách',
            'menu_name'     => hprt_admin_t('menu.policies'),
        ],
        'public'        => true,
        'has_archive'   => false,
        'rewrite'       => ['slug' => 'chinh-sach', 'with_front' => false],
        'menu_icon'     => 'dashicons-shield',
        'menu_position' => 7,
        'supports'      => ['title', 'editor'],
        'show_in_rest'  => true,
    ]);

    register_post_type('hprt_inquiry', [
        'labels' => [
            'name'          => hprt_admin_t('inq.title'),
            'singular_name' => hprt_admin_t('menu.inquiries'),
            'menu_name'     => hprt_admin_t('menu.inquiries'),
            'all_items'     => hprt_admin_t('inq.title'),
        ],
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => true,
        'menu_icon'       => 'dashicons-email-alt',
        'menu_position'   => 7,
        'supports'        => ['title', 'editor'],
        'capability_type' => 'post',
    ]);
}

add_filter('manage_hprt_product_posts_columns', function (array $cols): array {
    $new = [];
    foreach ($cols as $k => $v) {
        $new[$k] = $v;
        if ($k === 'cb') {
            $new['hprt_thumb'] = hprt_admin_t('prod.col_thumb');
        }
        if ($k === 'title') {
            $new['hprt_model'] = hprt_admin_t('prod.col_model');
            $new['hprt_badge'] = hprt_admin_t('prod.badge');
        }
    }
    return $new;
});

add_action('manage_hprt_product_posts_custom_column', function (string $col, int $post_id): void {
    if ($col === 'hprt_thumb') {
        $url = get_the_post_thumbnail_url($post_id, 'thumbnail');
        echo $url ? '<img src="' . esc_url($url) . '" class="hprt-table-thumb" alt="">' : '<span class="hprt-table-thumb-empty">—</span>';
    } elseif ($col === 'hprt_model') {
        echo '<strong>' . esc_html(get_post_meta($post_id, '_hprt_model_code', true) ?: '—') . '</strong>';
    } elseif ($col === 'hprt_badge') {
        $badge = get_post_meta($post_id, '_hprt_badge', true);
        if ($badge) {
            echo '<span style="background:#ff6600;color:#fff;padding:2px 8px;border-radius:3px;font-size:11px;">' . esc_html($badge) . '</span>';
        } else {
            echo '—';
        }
    }
}, 10, 2);

add_filter('manage_hprt_inquiry_posts_columns', function (array $cols): array {
    return [
        'cb'          => $cols['cb'],
        'title'       => 'Khách hàng / Tiêu đề',
        'inq_topic'   => 'Phân loại',
        'inq_phone'   => 'Số điện thoại',
        'inq_email'   => 'Email',
        'inq_product' => 'Sản phẩm / Chủ đề',
        'inq_branch'  => 'Chi nhánh phụ trách',
        'date'        => 'Ngày gửi',
    ];
});

add_action('manage_hprt_inquiry_posts_custom_column', function (string $col, int $post_id): void {
    if ($col === 'inq_topic') {
        $topic = (string) get_post_meta($post_id, '_hprt_inq_topic', true);
        if ($topic === '') {
            $post = get_post($post_id);
            if ($post && str_contains($post->post_title, '[Đăng ký nhận tin]')) {
                $topic = 'Đăng ký nhận tin';
            } elseif ($post && preg_match('/^Chủ đề:\s*(.+)$/mu', $post->post_content, $m)) {
                $topic = trim($m[1]);
            }
        }
        echo $topic !== '' ? '<span class="hprt-branch-pill">' . esc_html($topic) . '</span>' : '—';
        return;
    }
    $map = [
        'inq_phone'   => '_hprt_inq_phone',
        'inq_email'   => '_hprt_inq_email',
        'inq_product' => '_hprt_inq_product',
        'inq_branch'  => '_hprt_inq_branch',
    ];
    if (isset($map[$col])) {
        echo esc_html(get_post_meta($post_id, $map[$col], true) ?: '—');
    }
}, 10, 2);

add_filter('manage_hprt_brand_posts_columns', function (array $cols): array {
    return [
        'cb'           => $cols['cb'],
        'hprt_thumb'   => 'Hình ảnh',
        'title'        => 'Tên thương hiệu',
        'brand_tag'    => 'Mô tả ngắn',
        'brand_url'    => 'Đường dẫn đích',
        'brand_order'  => 'Thứ tự',
        'date'         => 'Ngày cập nhật',
    ];
});

add_action('manage_hprt_brand_posts_custom_column', function (string $col, int $post_id): void {
    if ($col === 'hprt_thumb') {
        $url = get_the_post_thumbnail_url($post_id, 'thumbnail');
        echo $url ? '<img src="' . esc_url($url) . '" class="hprt-table-thumb" alt="">' : '<span class="hprt-table-thumb-empty">—</span>';
    } elseif ($col === 'brand_tag') {
        echo esc_html(get_post_meta($post_id, '_hprt_brand_tagline', true) ?: '—');
    } elseif ($col === 'brand_url') {
        $u = get_post_meta($post_id, '_hprt_brand_url', true);
        echo $u ? '<code>' . esc_html($u) . '</code>' : '—';
    } elseif ($col === 'brand_order') {
        echo esc_html((string) (get_post_meta($post_id, '_hprt_brand_order', true) ?: 0));
    }
}, 10, 2);

add_action('add_meta_boxes', function (): void {
    add_meta_box(
        'hprt_brand_details_box',
        'Thông tin liên kết & Thứ tự hiển thị',
        function (WP_Post $post): void {
            wp_nonce_field('hprt_vn_save_brand', 'hprt_vn_brand_nonce');
            $tagline = (string) get_post_meta($post->ID, '_hprt_brand_tagline', true);
            $url     = (string) get_post_meta($post->ID, '_hprt_brand_url', true);
            $order   = (int) (get_post_meta($post->ID, '_hprt_brand_order', true) ?: 0);
            ?>
            <div class="hprt-mb-grid">
                <div class="hprt-mb-field">
                    <label for="hprt_brand_tagline">Mô tả ngắn / Khẩu hiệu</label>
                    <input type="text" id="hprt_brand_tagline" name="hprt_brand_tagline" value="<?php echo esc_attr($tagline); ?>" placeholder="Ví dụ: Máy in hóa đơn nhiệt POS hàng đầu">
                </div>
                <div class="hprt-mb-field">
                    <label for="hprt_brand_order">Thứ tự hiển thị</label>
                    <input type="number" id="hprt_brand_order" name="hprt_brand_order" value="<?php echo esc_attr((string) $order); ?>" min="0" max="999">
                </div>
                <div class="hprt-mb-field hprt-mb-full">
                    <label for="hprt_brand_url">Đường dẫn đích khi bấm vào (URL)</label>
                    <input type="text" id="hprt_brand_url" name="hprt_brand_url" value="<?php echo esc_attr($url); ?>" placeholder="Ví dụ: /danh-muc/may-in-hoa-don-pos/ hoặc https://...">
                </div>
            </div>
            <?php
        },
        'hprt_brand',
        'normal',
        'high'
    );
});

add_action('save_post_hprt_brand', function (int $post_id): void {
    if (!isset($_POST['hprt_vn_brand_nonce']) || !wp_verify_nonce($_POST['hprt_vn_brand_nonce'], 'hprt_vn_save_brand')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    update_post_meta($post_id, '_hprt_brand_tagline', sanitize_text_field($_POST['hprt_brand_tagline'] ?? ''));
    update_post_meta($post_id, '_hprt_brand_url', sanitize_text_field($_POST['hprt_brand_url'] ?? ''));
    update_post_meta($post_id, '_hprt_brand_order', absint($_POST['hprt_brand_order'] ?? 0));
});
