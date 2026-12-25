<?php
if (!defined('ABSPATH')) {
    exit;
}

function hprt_vn_get_banners(): array {
    $saved = get_option('hprt_vn_banners', []);
    if (!is_array($saved)) {
        $saved = [];
    }
    return [
        'home_pc'       => (string) ($saved['home_pc'] ?? ''),
        'home_mobile'   => (string) ($saved['home_mobile'] ?? ''),
        'home_link'     => (string) ($saved['home_link'] ?? ''),
        'brands_img'    => (string) ($saved['brands_img'] ?? ''),
        'brands_title'  => (string) ($saved['brands_title'] ?? 'THƯƠNG HIỆU'),
        'brands_desc'   => (string) ($saved['brands_desc'] ?? 'Hệ sinh thái thương hiệu HPRT tại Việt Nam'),
        'cat_all_img'   => (string) ($saved['cat_all_img'] ?? ''),
        'cat_images'    => is_array($saved['cat_images'] ?? null) ? $saved['cat_images'] : [],
    ];
}

function hprt_vn_get_category_banner(WP_Term $term): string {
    $meta_img = (string) get_term_meta($term->term_id, 'hprt_cat_banner_image', true);
    if ($meta_img !== '') {
        return $meta_img;
    }
    $banners = hprt_vn_get_banners();
    return (string) ($banners['cat_images'][$term->slug] ?? '');
}

function hprt_vn_render_banner_uploader(string $id, string $name, string $value, string $hint = ''): void {
    $has_img = $value !== '';
    ?>
    <div class="hprt-banner-uploader" data-uploader-id="<?php echo esc_attr($id); ?>">
        <input type="hidden" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($value); ?>">
        <div class="hprt-banner-dropzone hprt-banner-pick <?php echo $has_img ? 'has-image' : ''; ?>" data-target="<?php echo esc_attr($id); ?>" role="button" tabindex="0">
            <img src="<?php echo $has_img ? esc_url($value) : ''; ?>" class="hprt-banner-preview" data-preview="<?php echo esc_attr($id); ?>" alt="" <?php echo $has_img ? '' : 'style="display:none;"'; ?>>
            <div class="hprt-banner-placeholder" <?php echo $has_img ? 'style="display:none;"' : ''; ?>>
                <span class="dashicons dashicons-cloud-upload"></span>
                <span class="hprt-banner-placeholder-title">Nhấn để tải ảnh lên hoặc chọn từ Thư viện</span>
                <?php if ($hint !== '') : ?>
                    <span class="hprt-banner-placeholder-hint"><?php echo esc_html($hint); ?></span>
                <?php endif; ?>
            </div>
        </div>
        <div class="hprt-banner-actions" <?php echo $has_img ? '' : 'style="display:none;"'; ?>>
            <button type="button" class="button hprt-banner-pick" data-target="<?php echo esc_attr($id); ?>">Thay đổi ảnh</button>
            <button type="button" class="button hprt-banner-clear" data-target="<?php echo esc_attr($id); ?>">Xóa ảnh</button>
        </div>
    </div>
    <?php
}

add_action('admin_menu', function (): void {
    add_submenu_page(
        'index.php',
        'Banner Trang chủ',
        'Banner Trang chủ',
        'edit_posts',
        'hprt-banner-home',
        function (): void {
            $banner_section = 'home';
            $banners = hprt_vn_get_banners();
            include HPRT_VN_CORE_PATH . 'views/admin-banner-section.php';
        }
    );

    add_submenu_page(
        'edit.php?post_type=hprt_product',
        'Banner trang Sản phẩm',
        'Banner trang Sản phẩm',
        'edit_posts',
        'hprt-banner-products',
        function (): void {
            $banner_section = 'products';
            $banners = hprt_vn_get_banners();
            include HPRT_VN_CORE_PATH . 'views/admin-banner-section.php';
        }
    );

    add_submenu_page(
        'edit.php?post_type=hprt_brand',
        'Banner trang Thương hiệu',
        'Banner trang Thương hiệu',
        'edit_posts',
        'hprt-banner-brands',
        function (): void {
            $banner_section = 'brands';
            $banners = hprt_vn_get_banners();
            include HPRT_VN_CORE_PATH . 'views/admin-banner-section.php';
        }
    );
}, 99990);

add_action('admin_enqueue_scripts', function (string $hook): void {
    $is_banner_page = str_contains($hook, 'hprt-banner-');
    $is_cat_tax = in_array($hook, ['edit-tags.php', 'term.php'], true)
        && sanitize_key((string) ($_GET['taxonomy'] ?? '')) === 'hprt_category';

    if ($is_banner_page || $is_cat_tax) {
        wp_enqueue_media();
    }
});

add_action('admin_post_hprt_save_banner_section', function (): void {
    if (!current_user_can('edit_posts')) {
        wp_die('Không có quyền thực hiện.');
    }
    check_admin_referer('hprt_vn_save_banner_section');

    $section = sanitize_key((string) ($_POST['banner_section'] ?? 'home'));
    $data = get_option('hprt_vn_banners', []);
    if (!is_array($data)) {
        $data = [];
    }

    if ($section === 'home') {
        $data['home_pc']     = esc_url_raw((string) ($_POST['home_pc'] ?? ''));
        $data['home_mobile'] = esc_url_raw((string) ($_POST['home_mobile'] ?? ''));
        $data['home_link']   = sanitize_text_field((string) ($_POST['home_link'] ?? ''));
        $redirect = admin_url('index.php?page=hprt-banner-home&updated=1');
    } elseif ($section === 'products') {
        $data['cat_all_img'] = esc_url_raw((string) ($_POST['cat_all_img'] ?? ''));
        $redirect = admin_url('edit.php?post_type=hprt_product&page=hprt-banner-products&updated=1');
    } elseif ($section === 'brands') {
        $data['brands_img']   = esc_url_raw((string) ($_POST['brands_img'] ?? ''));
        $data['brands_title'] = sanitize_text_field((string) ($_POST['brands_title'] ?? 'THƯƠNG HIỆU'));
        $data['brands_desc']  = sanitize_text_field((string) ($_POST['brands_desc'] ?? ''));
        $redirect = admin_url('edit.php?post_type=hprt_brand&page=hprt-banner-brands&updated=1');
    } else {
        $redirect = admin_url('index.php');
    }

    update_option('hprt_vn_banners', $data);
    wp_safe_redirect($redirect);
    exit;
});

add_action('hprt_category_add_form_fields', function (): void {
    ?>
    <div class="form-field hprt-cat-banner-field">
        <label for="hprt_cat_banner_image">Ảnh Banner danh mục</label>
        <?php hprt_vn_render_banner_uploader('hprt_cat_banner_image', 'hprt_cat_banner_image', '', 'Để trống sẽ dùng lưới 4 ảnh sản phẩm mặc định'); ?>
    </div>
    <?php
});

add_action('hprt_category_edit_form_fields', function (WP_Term $term): void {
    $img = hprt_vn_get_category_banner($term);
    ?>
    <tr class="form-field">
        <th scope="row"><label for="hprt_cat_banner_image">Ảnh Banner danh mục</label></th>
        <td>
            <?php hprt_vn_render_banner_uploader('hprt_cat_banner_image', 'hprt_cat_banner_image', $img, 'Để trống sẽ dùng lưới 4 ảnh sản phẩm mặc định'); ?>
        </td>
    </tr>
    <?php
});

$hprt_save_cat_banner = function (int $term_id): void {
    if (!isset($_POST['hprt_cat_banner_image'])) {
        return;
    }
    $url = esc_url_raw((string) $_POST['hprt_cat_banner_image']);
    if ($url !== '') {
        update_term_meta($term_id, 'hprt_cat_banner_image', $url);
    } else {
        delete_term_meta($term_id, 'hprt_cat_banner_image');
    }
};

add_action('created_hprt_category', $hprt_save_cat_banner);
add_action('edited_hprt_category', $hprt_save_cat_banner);

add_filter('manage_edit-hprt_category_columns', function (array $cols): array {
    $new = [];
    foreach ($cols as $k => $v) {
        $new[$k] = $v;
        if ($k === 'cb') {
            $new['hprt_cat_img'] = 'Hình ảnh';
        }
    }
    return $new;
});

add_filter('manage_hprt_category_custom_column', function (string $content, string $col, int $term_id): string {
    if ($col !== 'hprt_cat_img') {
        return $content;
    }
    $term = get_term($term_id, 'hprt_category');
    if (!$term || is_wp_error($term)) {
        return '—';
    }
    $img = hprt_vn_get_category_banner($term);
    if ($img === '') {
        return '<span class="hprt-table-thumb-empty">-</span>';
    }
    return '<img src="' . esc_url($img) . '" class="hprt-table-thumb" alt="">';
}, 10, 3);

add_action('wp_ajax_hprt_get_term', function (): void {
    check_ajax_referer('hprt_vn_term_modal', 'nonce');
    if (!current_user_can('edit_posts')) {
        wp_send_json_error(['message' => 'Không có quyền thực hiện.'], 403);
    }

    $term_id  = absint($_GET['term_id'] ?? 0);
    $taxonomy = sanitize_key((string) ($_GET['taxonomy'] ?? ''));
    if (!$term_id || !in_array($taxonomy, ['hprt_category', 'hprt_industry'], true)) {
        wp_send_json_error(['message' => 'Dữ liệu không hợp lệ.'], 400);
    }

    $term = get_term($term_id, $taxonomy);
    if (!$term || is_wp_error($term)) {
        wp_send_json_error(['message' => 'Không tìm thấy mục này.'], 404);
    }

    wp_send_json_success([
        'term_id'      => $term->term_id,
        'name'         => html_entity_decode($term->name, ENT_QUOTES, 'UTF-8'),
        'slug'         => $term->slug,
        'parent'       => (int) $term->parent,
        'description'  => $term->description,
        'banner_image' => $taxonomy === 'hprt_category' ? hprt_vn_get_category_banner($term) : '',
    ]);
});

add_action('wp_ajax_hprt_update_term', function (): void {
    check_ajax_referer('hprt_vn_term_modal', 'nonce');
    if (!current_user_can('edit_posts')) {
        wp_send_json_error(['message' => 'Không có quyền thực hiện.'], 403);
    }

    $term_id  = absint($_POST['term_id'] ?? 0);
    $taxonomy = sanitize_key((string) ($_POST['taxonomy'] ?? ''));
    $name     = sanitize_text_field((string) ($_POST['name'] ?? ''));
    if (!$term_id || $name === '' || !in_array($taxonomy, ['hprt_category', 'hprt_industry'], true)) {
        wp_send_json_error(['message' => 'Vui lòng nhập đầy đủ tên hợp lệ.'], 400);
    }

    $args = [
        'name'        => $name,
        'slug'        => sanitize_title((string) ($_POST['slug'] ?? '')),
        'description' => sanitize_textarea_field((string) ($_POST['description'] ?? '')),
    ];
    if ($taxonomy === 'hprt_category') {
        $parent = absint($_POST['parent'] ?? 0);
        $args['parent'] = $parent === $term_id ? 0 : $parent;
    }

    $updated = wp_update_term($term_id, $taxonomy, $args);
    if (is_wp_error($updated)) {
        wp_send_json_error(['message' => $updated->get_error_message()], 400);
    }

    if ($taxonomy === 'hprt_category') {
        $banner_url = esc_url_raw((string) ($_POST['hprt_cat_banner_image'] ?? ''));
        if ($banner_url !== '') {
            update_term_meta($term_id, 'hprt_cat_banner_image', $banner_url);
        } else {
            delete_term_meta($term_id, 'hprt_cat_banner_image');
        }
    }

    wp_send_json_success(['term_id' => $term_id]);
});

add_action('admin_footer', function (): void {
    global $pagenow;
    if ($pagenow !== 'edit-tags.php') {
        return;
    }
    $taxonomy = sanitize_key((string) ($_GET['taxonomy'] ?? ''));
    if (!in_array($taxonomy, ['hprt_category', 'hprt_industry'], true)) {
        return;
    }
    $is_cat = $taxonomy === 'hprt_category';
    $title  = $is_cat ? 'Chỉnh sửa danh mục sản phẩm' : 'Chỉnh sửa ngành ứng dụng';
    ?>
    <div id="hprt-edit-term-modal" class="hprt-term-modal" aria-hidden="true">
        <div class="hprt-term-modal-dialog <?php echo $is_cat ? 'is-wide' : ''; ?>">
            <button type="button" class="hprt-modal-close" id="hprt-edit-term-close" aria-label="Đóng">&times;</button>
            <h2><?php echo esc_html($title); ?></h2>
            <form id="hprt-edit-term-form"
                  data-ajax-url="<?php echo esc_url(admin_url('admin-ajax.php')); ?>"
                  data-nonce="<?php echo esc_attr(wp_create_nonce('hprt_vn_term_modal')); ?>"
                  data-taxonomy="<?php echo esc_attr($taxonomy); ?>">
                <input type="hidden" id="hprt-edit-term-id" name="term_id" value="">
                <div class="<?php echo $is_cat ? 'hprt-edit-term-grid' : ''; ?>">
                    <div class="hprt-edit-term-fields">
                        <div class="form-field">
                            <label for="hprt-edit-term-name">Tên</label>
                            <input type="text" id="hprt-edit-term-name" name="name" required>
                        </div>
                        <div class="form-field">
                            <label for="hprt-edit-term-slug">Đường dẫn</label>
                            <input type="text" id="hprt-edit-term-slug" name="slug">
                        </div>
                        <?php if ($is_cat) : ?>
                            <div class="form-field">
                                <label for="hprt-edit-term-parent">Danh mục cha</label>
                                <?php
                                wp_dropdown_categories([
                                    'taxonomy'         => 'hprt_category',
                                    'hide_empty'       => 0,
                                    'name'             => 'parent',
                                    'id'               => 'hprt-edit-term-parent',
                                    'orderby'          => 'name',
                                    'hierarchical'     => 1,
                                    'show_option_none' => 'Trống',
                                    'option_none_value'=> '0',
                                ]);
                                ?>
                            </div>
                        <?php endif; ?>
                        <div class="form-field">
                            <label for="hprt-edit-term-desc">Mô tả</label>
                            <textarea id="hprt-edit-term-desc" name="description" rows="4"></textarea>
                        </div>
                    </div>
                    <?php if ($is_cat) : ?>
                        <div class="form-field hprt-cat-banner-field">
                            <label for="hprt_edit_cat_banner_image">Ảnh Banner danh mục</label>
                            <?php hprt_vn_render_banner_uploader('hprt_edit_cat_banner_image', 'hprt_cat_banner_image', '', 'Để trống sẽ dùng lưới 4 ảnh sản phẩm mặc định'); ?>
                        </div>
                    <?php endif; ?>
                </div>
                <p class="submit hprt-edit-term-submit">
                    <span class="hprt-edit-term-msg" id="hprt-edit-term-msg"></span>
                    <button type="button" class="button" id="hprt-edit-term-cancel">Hủy</button>
                    <button type="submit" class="button button-primary" id="hprt-edit-term-save">Cập nhật</button>
                </p>
            </form>
        </div>
    </div>
    <?php
});
