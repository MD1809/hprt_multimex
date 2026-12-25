<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('init', 'hprt_vn_register_post_types');

function hprt_vn_register_post_types(): void {

    register_taxonomy('hprt_category', ['hprt_product'], [
        'labels' => [
            'name'          => 'Danh mục sản phẩm',
            'singular_name' => 'Danh mục',
            'search_items'  => 'Tìm danh mục',
            'all_items'     => 'Tất cả danh mục',
            'edit_item'     => 'Sửa danh mục',
            'update_item'   => 'Cập nhật danh mục',
            'add_new_item'  => 'Thêm danh mục mới',
            'menu_name'     => 'Danh mục sản phẩm',
        ],
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'danh-muc', 'with_front' => false],
    ]);

    register_taxonomy('hprt_industry', ['hprt_product', 'hprt_solution'], [
        'labels' => [
            'name'          => 'Ngành ứng dụng',
            'singular_name' => 'Ngành ứng dụng',
            'all_items'     => 'Tất cả ngành',
            'add_new_item'  => 'Thêm ngành ứng dụng',
            'menu_name'     => 'Ngành ứng dụng',
        ],
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'nganh-ung-dung', 'with_front' => false],
    ]);

    register_post_type('hprt_product', [
        'labels' => [
            'name'               => 'Sản phẩm HPRT',
            'singular_name'      => 'Sản phẩm',
            'add_new'            => 'Thêm sản phẩm',
            'add_new_item'       => 'Thêm sản phẩm HPRT mới',
            'edit_item'          => 'Chỉnh sửa sản phẩm',
            'new_item'           => 'Sản phẩm mới',
            'view_item'          => 'Xem sản phẩm',
            'search_items'       => 'Tìm kiếm sản phẩm',
            'not_found'          => 'Không tìm thấy sản phẩm',
            'menu_name'          => 'Sản phẩm HPRT',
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
            'name'          => 'Giải pháp ngành',
            'singular_name' => 'Giải pháp',
            'add_new_item'  => 'Thêm giải pháp mới',
            'edit_item'     => 'Chỉnh sửa giải pháp',
            'menu_name'     => 'Giải pháp',
        ],
        'public'        => true,
        'has_archive'   => 'giai-phap',
        'rewrite'       => ['slug' => 'giai-phap', 'with_front' => false],
        'menu_icon'     => 'dashicons-lightbulb',
        'menu_position' => 6,
        'supports'      => ['title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'],
        'show_in_rest'  => true,
        'taxonomies'    => ['hprt_industry'],
    ]);

    register_post_type('hprt_policy', [
        'labels' => [
            'name'          => 'Chính sách & Điều khoản',
            'singular_name' => 'Chính sách',
            'add_new'       => 'Thêm chính sách',
            'add_new_item'  => 'Thêm chính sách mới',
            'edit_item'     => 'Chỉnh sửa chính sách',
            'new_item'      => 'Chính sách mới',
            'search_items'  => 'Tìm chính sách',
            'not_found'     => 'Không tìm thấy chính sách',
            'menu_name'     => 'Chính sách',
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
            'name'          => 'Yêu cầu báo giá',
            'singular_name' => 'Yêu cầu báo giá',
            'menu_name'     => 'Báo giá & Liên hệ',
            'all_items'     => 'Danh sách yêu cầu',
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
        if ($k === 'title') {
            $new['hprt_model'] = 'Mã Model';
            $new['hprt_badge'] = 'Nhãn';
        }
    }
    return $new;
});

add_action('manage_hprt_product_posts_custom_column', function (string $col, int $post_id): void {
    if ($col === 'hprt_model') {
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
        'inq_phone'   => 'Số điện thoại',
        'inq_email'   => 'Email',
        'inq_product' => 'Sản phẩm / Chủ đề',
        'inq_branch'  => 'Chi nhánh phụ trách',
        'date'        => 'Ngày gửi',
    ];
});

add_action('manage_hprt_inquiry_posts_custom_column', function (string $col, int $post_id): void {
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
