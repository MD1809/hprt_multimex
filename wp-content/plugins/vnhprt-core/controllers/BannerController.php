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
