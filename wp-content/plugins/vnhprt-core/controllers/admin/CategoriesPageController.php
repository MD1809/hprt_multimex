<?php
if (!defined('ABSPATH')) {
    exit;
}

function hprt_vn_managed_taxonomies(): array {
    return ['hprt_category', 'hprt_industry'];
}

function hprt_vn_is_viewing_tax_trash(): bool {
    return is_admin() && sanitize_key((string) ($_GET['hprt_trash'] ?? '')) === '1';
}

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

add_action('hprt_category_add_form_fields', function (): void {
    $is_en = (hprt_admin_lang() === 'en');
    ?>
    <div class="form-field hprt-cat-banner-field">
        <label for="hprt_cat_banner_image"><?php echo $is_en ? 'Category Banner Image' : 'Ảnh Banner danh mục'; ?></label>
        <?php hprt_vn_render_banner_uploader('hprt_cat_banner_image', 'hprt_cat_banner_image', '', $is_en ? 'Leave empty to use default 4-product image grid' : 'Để trống sẽ dùng lưới 4 ảnh sản phẩm mặc định'); ?>
    </div>
    <?php
});

add_action('hprt_category_edit_form_fields', function (WP_Term $term): void {
    $img = hprt_vn_get_category_banner($term);
    $is_en = (hprt_admin_lang() === 'en');
    ?>
    <tr class="form-field">
        <th scope="row"><label for="hprt_cat_banner_image"><?php echo $is_en ? 'Category Banner Image' : 'Ảnh Banner danh mục'; ?></label></th>
        <td>
            <?php hprt_vn_render_banner_uploader('hprt_cat_banner_image', 'hprt_cat_banner_image', $img, $is_en ? 'Leave empty to use default 4-product image grid' : 'Để trống sẽ dùng lưới 4 ảnh sản phẩm mặc định'); ?>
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
        $new[$k] = $k === 'posts' ? hprt_admin_t('cat.col_count') : $v;
        if ($k === 'cb') {
            $new['hprt_cat_img'] = hprt_admin_t('common.image');
        }
    }
    return $new;
});

add_filter('manage_edit-hprt_industry_columns', function (array $cols): array {
    if (isset($cols['posts'])) {
        $cols['posts'] = hprt_admin_t('cat.col_count');
    }
    return $cols;
});

foreach (['hprt_category', 'hprt_industry'] as $hprt_col_tax) {
    add_filter('manage_edit-' . $hprt_col_tax . '_columns', function (array $cols): array {
        foreach (array_keys($cols) as $k) {
            if (strpos((string) $k, 'language_') === 0) {
                unset($cols[$k]);
            }
        }
        return $cols;
    }, 999);
}

add_filter('manage_hprt_category_custom_column', function (string $content, string $col, int $term_id): string {
    if ($col !== 'hprt_cat_img') {
        return $content;
    }
    $term = get_term($term_id, 'hprt_category');
    if (!$term || is_wp_error($term)) {
        return '-';
    }
    $img = hprt_vn_get_category_banner($term);
    if ($img === '') {
        return '<span class="hprt-table-thumb-empty">-</span>';
    }
    return '<img src="' . esc_url($img) . '" class="hprt-table-thumb" alt="">';
}, 10, 3);

add_filter('taxonomy_parent_dropdown_args', function (array $args): array {
    $args['hprt_is_dropdown'] = true;
    return $args;
});

add_action('pre_get_terms', function (WP_Term_Query $query): void {
    if (!empty($GLOBALS['hprt_skip_tax_trash_filter']) || !empty($query->query_vars['hprt_skip_trash_filter'])) {
        return;
    }
    $taxes = (array) ($query->query_vars['taxonomy'] ?? []);
    if (empty(array_intersect($taxes, hprt_vn_managed_taxonomies()))) {
        return;
    }

    global $pagenow;
    $in_tax_screen = is_admin() && $pagenow === 'edit-tags.php';
    $is_list_query = $in_tax_screen && empty($query->query_vars['hprt_is_dropdown']);

    if ($is_list_query && !isset($_GET['lang']) && empty($query->query_vars['lang']) && function_exists('hprt_admin_lang')) {
        $query->query_vars['lang'] = hprt_admin_lang();
    }

    $meta_query = (array) ($query->query_vars['meta_query'] ?? []);
    if ($is_list_query && hprt_vn_is_viewing_tax_trash()) {
        $meta_query[] = [
            'key'   => '_hprt_trashed',
            'value' => '1',
        ];
    } else {
        $meta_query[] = [
            'relation' => 'OR',
            ['key' => '_hprt_trashed', 'compare' => 'NOT EXISTS'],
            ['key' => '_hprt_trashed', 'value' => '1', 'compare' => '!='],
        ];
    }
    $query->query_vars['meta_query'] = $meta_query;
});

add_action('admin_notices', function (): void {
    global $pagenow;
    if ($pagenow !== 'edit-tags.php') {
        return;
    }
    $taxonomy = sanitize_key((string) ($_GET['taxonomy'] ?? ''));
    if (!in_array($taxonomy, hprt_vn_managed_taxonomies(), true)) {
        return;
    }

    $admin_lang = function_exists('hprt_admin_lang') ? hprt_admin_lang() : 'vi';
    $all_terms = get_terms([
        'taxonomy'               => $taxonomy,
        'hide_empty'             => false,
        'hprt_skip_trash_filter' => true,
        'lang'                   => $admin_lang,
        'fields'                 => 'ids',
    ]);
    $trashed_terms = get_terms([
        'taxonomy'               => $taxonomy,
        'hide_empty'             => false,
        'hprt_skip_trash_filter' => true,
        'lang'                   => $admin_lang,
        'meta_key'               => '_hprt_trashed',
        'meta_value'             => '1',
        'fields'                 => 'ids',
    ]);

    $total_count   = is_array($all_terms) ? count($all_terms) : 0;
    $trashed_count = is_array($trashed_terms) ? count($trashed_terms) : 0;
    $active_count  = max(0, $total_count - $trashed_count);
    $is_trash      = hprt_vn_is_viewing_tax_trash();

    $base_url  = admin_url('edit-tags.php?taxonomy=' . $taxonomy . '&post_type=hprt_product');
    $trash_url = add_query_arg('hprt_trash', '1', $base_url);
    ?>
    <ul class="subsubsub hprt-tax-views">
        <li class="all">
            <a href="<?php echo esc_url($base_url); ?>" class="<?php echo $is_trash ? '' : 'current'; ?>">
                Đang hiển thị <span class="count">(<?php echo (int) $active_count; ?>)</span>
            </a>
        </li>
        <li class="trash">
            <a href="<?php echo esc_url($trash_url); ?>" class="<?php echo $is_trash ? 'current' : ''; ?>">
                Thùng rác <span class="count">(<?php echo (int) $trashed_count; ?>)</span>
            </a>
        </li>
    </ul>
    <?php

    if (!empty($_GET['hprt_notice'])) {
        $msgs = [
            'trashed'  => 'Đã chuyển vào thùng rác.',
            'restored' => 'Đã khôi phục thành công.',
            'deleted'  => 'Đã xóa vĩnh viễn.',
        ];
        $key = sanitize_key((string) $_GET['hprt_notice']);
        if (isset($msgs[$key])) {
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html($msgs[$key]) . '</p></div>';
        }
    }
});

foreach (hprt_vn_managed_taxonomies() as $hprt_tax) {
    add_filter($hprt_tax . '_row_actions', function (array $actions, WP_Term $term) use ($hprt_tax): array {
        $is_trashed = get_term_meta($term->term_id, '_hprt_trashed', true) === '1';
        if ($is_trashed) {
            $restore_url = wp_nonce_url(
                admin_url('admin-post.php?action=hprt_restore_term&taxonomy=' . $hprt_tax . '&term_id=' . $term->term_id),
                'hprt_term_action_' . $term->term_id
            );
            $delete_url = wp_nonce_url(
                admin_url('admin-post.php?action=hprt_delete_term_perm&taxonomy=' . $hprt_tax . '&term_id=' . $term->term_id),
                'hprt_term_action_' . $term->term_id
            );
            return [
                'untrash' => '<a href="' . esc_url($restore_url) . '">Khôi phục</a>',
                'delete'  => '<a href="' . esc_url($delete_url) . '" class="submitdelete" onclick="return confirm(\'Xóa vĩnh viễn mục này? Hành động này không thể hoàn tác.\');">Xóa vĩnh viễn</a>',
            ];
        }

        $trash_url = wp_nonce_url(
            admin_url('admin-post.php?action=hprt_trash_term&taxonomy=' . $hprt_tax . '&term_id=' . $term->term_id),
            'hprt_term_action_' . $term->term_id
        );
        unset($actions['delete'], $actions['inline hide-if-no-js'], $actions['view']);
        $actions['trash'] = '<a href="' . esc_url($trash_url) . '" class="submitdelete">Xóa</a>';
        return $actions;
    }, 20, 2);

    add_filter('bulk_actions-edit-' . $hprt_tax, function (array $actions): array {
        unset($actions['delete']);
        if (hprt_vn_is_viewing_tax_trash()) {
            $actions['hprt_restore_terms']     = 'Khôi phục';
            $actions['hprt_delete_terms_perm'] = 'Xóa vĩnh viễn';
        } else {
            $actions['hprt_trash_terms'] = 'Bỏ vào thùng rác';
        }
        return $actions;
    });

    add_filter('handle_bulk_actions-edit-' . $hprt_tax, function (string $redirect_to, string $doaction, array $term_ids) use ($hprt_tax): string {
        if (!current_user_can('manage_categories')) {
            return $redirect_to;
        }
        if ($doaction === 'hprt_trash_terms') {
            foreach ($term_ids as $tid) {
                update_term_meta((int) $tid, '_hprt_trashed', '1');
            }
            return add_query_arg('hprt_notice', 'trashed', $redirect_to);
        }
        if ($doaction === 'hprt_restore_terms') {
            foreach ($term_ids as $tid) {
                delete_term_meta((int) $tid, '_hprt_trashed');
            }
            return add_query_arg('hprt_notice', 'restored', $redirect_to);
        }
        if ($doaction === 'hprt_delete_terms_perm') {
            $GLOBALS['hprt_skip_tax_trash_filter'] = true;
            foreach ($term_ids as $tid) {
                delete_term_meta((int) $tid, '_hprt_trashed');
                wp_delete_term((int) $tid, $hprt_tax);
            }
            $GLOBALS['hprt_skip_tax_trash_filter'] = false;
            return add_query_arg('hprt_notice', 'deleted', $redirect_to);
        }
        return $redirect_to;
    }, 10, 3);
}

$hprt_handle_term_action = function (string $mode): void {
    $term_id  = absint($_GET['term_id'] ?? 0);
    $taxonomy = sanitize_key((string) ($_GET['taxonomy'] ?? ''));
    if (!$term_id || !in_array($taxonomy, hprt_vn_managed_taxonomies(), true)) {
        wp_die('Dữ liệu không hợp lệ.');
    }
    check_admin_referer('hprt_term_action_' . $term_id);
    if (!current_user_can('manage_categories')) {
        wp_die('Không có quyền thực hiện.');
    }

    $base_url = admin_url('edit-tags.php?taxonomy=' . $taxonomy . '&post_type=hprt_product');
    if ($mode === 'trash') {
        update_term_meta($term_id, '_hprt_trashed', '1');
        wp_safe_redirect(add_query_arg('hprt_notice', 'trashed', $base_url));
    } elseif ($mode === 'restore') {
        delete_term_meta($term_id, '_hprt_trashed');
        wp_safe_redirect(add_query_arg(['hprt_trash' => '1', 'hprt_notice' => 'restored'], $base_url));
    } elseif ($mode === 'delete') {
        $GLOBALS['hprt_skip_tax_trash_filter'] = true;
        delete_term_meta($term_id, '_hprt_trashed');
        wp_delete_term($term_id, $taxonomy);
        $GLOBALS['hprt_skip_tax_trash_filter'] = false;
        wp_safe_redirect(add_query_arg(['hprt_trash' => '1', 'hprt_notice' => 'deleted'], $base_url));
    }
    exit;
};

add_action('admin_post_hprt_trash_term', fn() => $hprt_handle_term_action('trash'));
add_action('admin_post_hprt_restore_term', fn() => $hprt_handle_term_action('restore'));
add_action('admin_post_hprt_delete_term_perm', fn() => $hprt_handle_term_action('delete'));

add_action('wp_ajax_hprt_get_term', function (): void {
    check_ajax_referer('hprt_vn_term_modal', 'nonce');
    if (!current_user_can('edit_posts')) {
        wp_send_json_error(['message' => 'Không có quyền thực hiện.'], 403);
    }

    $term_id  = absint($_GET['term_id'] ?? 0);
    $taxonomy = sanitize_key((string) ($_GET['taxonomy'] ?? ''));
    if (!$term_id || !in_array($taxonomy, hprt_vn_managed_taxonomies(), true)) {
        wp_send_json_error(['message' => 'Dữ liệu không hợp lệ.'], 400);
    }

    $term = get_term($term_id, $taxonomy);
    if (!$term || is_wp_error($term)) {
        wp_send_json_error(['message' => 'Không tìm thấy mục này.'], 404);
    }

    wp_send_json_success([
        'term_id'      => (int) $term->term_id,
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
    if (!$term_id || $name === '' || !in_array($taxonomy, hprt_vn_managed_taxonomies(), true)) {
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
    if (!in_array($taxonomy, hprt_vn_managed_taxonomies(), true)) {
        return;
    }
    $is_cat     = $taxonomy === 'hprt_category';
    $title      = $is_cat ? 'Chỉnh sửa danh mục sản phẩm' : 'Chỉnh sửa ngành ứng dụng';
    $admin_lang = function_exists('hprt_admin_lang') ? hprt_admin_lang() : 'vi';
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
                            <label for="hprt-edit-term-name"><?php echo $admin_lang === 'en' ? 'Name' : 'Tên'; ?></label>
                            <input type="text" id="hprt-edit-term-name" name="name" required>
                        </div>
                        <div class="form-field">
                            <label for="hprt-edit-term-slug"><?php echo $admin_lang === 'en' ? 'Slug' : 'Đường dẫn'; ?></label>
                            <input type="text" id="hprt-edit-term-slug" name="slug">
                        </div>
                        <?php if ($is_cat) : ?>
                            <div class="form-field">
                                <label for="hprt-edit-term-parent"><?php echo $admin_lang === 'en' ? 'Parent Category' : 'Danh mục cha'; ?></label>
                                <?php
                                wp_dropdown_categories([
                                    'taxonomy'          => 'hprt_category',
                                    'hide_empty'        => 0,
                                    'name'              => 'parent',
                                    'id'                => 'hprt-edit-term-parent',
                                    'orderby'           => 'name',
                                    'hierarchical'      => 1,
                                    'show_option_none'  => $admin_lang === 'en' ? 'None' : 'Trống',
                                    'option_none_value' => '0',
                                    'lang'              => $admin_lang,
                                ]);
                                ?>
                            </div>
                        <?php endif; ?>
                        <div class="form-field">
                            <label for="hprt-edit-term-desc"><?php echo $admin_lang === 'en' ? 'Description' : 'Mô tả'; ?></label>
                            <textarea id="hprt-edit-term-desc" name="description" rows="4"></textarea>
                        </div>
                    </div>
                    <?php if ($is_cat) : ?>
                        <div class="form-field hprt-cat-banner-field">
                            <label for="hprt_edit_cat_banner_image"><?php echo $admin_lang === 'en' ? 'Category Banner Image' : 'Ảnh Banner danh mục'; ?></label>
                            <?php hprt_vn_render_banner_uploader('hprt_edit_cat_banner_image', 'hprt_cat_banner_image', '', $admin_lang === 'en' ? 'Leave blank to use default 4-product grid' : 'Để trống sẽ dùng lưới 4 ảnh sản phẩm mặc định'); ?>
                        </div>
                    <?php endif; ?>
                </div>
                <p class="submit hprt-edit-term-submit">
                    <span class="hprt-edit-term-msg" id="hprt-edit-term-msg"></span>
                    <button type="button" class="button" id="hprt-edit-term-cancel"><?php echo $admin_lang === 'en' ? 'Cancel' : 'Hủy'; ?></button>
                    <button type="submit" class="button button-primary" id="hprt-edit-term-save"><?php echo $admin_lang === 'en' ? 'Update' : 'Cập nhật'; ?></button>
                </p>
            </form>
        </div>
    </div>
    <?php
});
