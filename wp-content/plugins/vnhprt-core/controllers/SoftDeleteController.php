<?php
if (!defined('ABSPATH')) {
    exit;
}

function hprt_vn_soft_delete_taxonomies(): array {
    return ['hprt_category', 'hprt_industry'];
}

function hprt_vn_is_viewing_tax_trash(): bool {
    return is_admin() && sanitize_key((string) ($_GET['hprt_trash'] ?? '')) === '1';
}

function hprt_vn_is_viewing_user_trash(): bool {
    return is_admin() && sanitize_key((string) ($_GET['hprt_trash'] ?? '')) === '1';
}

add_filter('taxonomy_parent_dropdown_args', function (array $args): array {
    $args['hprt_is_dropdown'] = true;
    return $args;
});

add_action('pre_get_terms', function (WP_Term_Query $query): void {
    if (!empty($query->query_vars['hprt_skip_trash_filter'])) {
        return;
    }
    $taxes = (array) ($query->query_vars['taxonomy'] ?? []);
    if (empty(array_intersect($taxes, hprt_vn_soft_delete_taxonomies()))) {
        return;
    }

    global $pagenow;
    $in_tax_screen = is_admin() && $pagenow === 'edit-tags.php';
    $is_list_query = $in_tax_screen && empty($query->query_vars['hprt_is_dropdown']);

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
    if (!in_array($taxonomy, hprt_vn_soft_delete_taxonomies(), true)) {
        return;
    }

    $all_terms = get_terms([
        'taxonomy'               => $taxonomy,
        'hide_empty'             => false,
        'hprt_skip_trash_filter' => true,
        'fields'                 => 'ids',
    ]);
    $trashed_terms = get_terms([
        'taxonomy'               => $taxonomy,
        'hide_empty'             => false,
        'hprt_skip_trash_filter' => true,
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

foreach (hprt_vn_soft_delete_taxonomies() as $hprt_tax) {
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
            foreach ($term_ids as $tid) {
                wp_delete_term((int) $tid, $hprt_tax);
            }
            return add_query_arg('hprt_notice', 'deleted', $redirect_to);
        }
        return $redirect_to;
    }, 10, 3);
}

$hprt_handle_term_action = function (string $mode): void {
    $term_id  = absint($_GET['term_id'] ?? 0);
    $taxonomy = sanitize_key((string) ($_GET['taxonomy'] ?? ''));
    if (!$term_id || !in_array($taxonomy, hprt_vn_soft_delete_taxonomies(), true)) {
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
        wp_delete_term($term_id, $taxonomy);
        wp_safe_redirect(add_query_arg(['hprt_trash' => '1', 'hprt_notice' => 'deleted'], $base_url));
    }
    exit;
};

add_action('admin_post_hprt_trash_term', fn() => $hprt_handle_term_action('trash'));
add_action('admin_post_hprt_restore_term', fn() => $hprt_handle_term_action('restore'));
add_action('admin_post_hprt_delete_term_perm', fn() => $hprt_handle_term_action('delete'));

add_filter('authenticate', function ($user) {
    if ($user instanceof WP_User && get_user_meta($user->ID, '_hprt_user_trashed', true) === '1') {
        return new WP_Error('hprt_user_trashed', 'Tài khoản này đã bị tạm khóa / chuyển vào thùng rác.');
    }
    return $user;
}, 99);

add_action('pre_get_users', function (WP_User_Query $query): void {
    global $pagenow;
    if (!is_admin() || $pagenow !== 'users.php' || !empty($query->query_vars['hprt_skip_trash_filter'])) {
        return;
    }
    $meta_query = (array) ($query->query_vars['meta_query'] ?? []);
    if (hprt_vn_is_viewing_user_trash()) {
        $meta_query[] = [
            'key'   => '_hprt_user_trashed',
            'value' => '1',
        ];
    } else {
        $meta_query[] = [
            'relation' => 'OR',
            ['key' => '_hprt_user_trashed', 'compare' => 'NOT EXISTS'],
            ['key' => '_hprt_user_trashed', 'value' => '1', 'compare' => '!='],
        ];
    }
    $query->query_vars['meta_query'] = $meta_query;
});

add_filter('views_users', function (array $views): array {
    $trashed = get_users([
        'meta_key'               => '_hprt_user_trashed',
        'meta_value'             => '1',
        'fields'                 => 'ID',
        'hprt_skip_trash_filter' => true,
    ]);
    $trashed_count = count($trashed);
    $is_trash = hprt_vn_is_viewing_user_trash();
    if ($is_trash && isset($views['all'])) {
        $views['all'] = str_replace('class="current"', '', $views['all']);
    }
    $views['hprt_trash'] = sprintf(
        '<a href="%s" class="%s">Thùng rác <span class="count">(%d)</span></a>',
        esc_url(admin_url('users.php?hprt_trash=1')),
        $is_trash ? 'current' : '',
        $trashed_count
    );
    return $views;
});

add_filter('user_row_actions', function (array $actions, WP_User $user_object): array {
    if ($user_object->ID === get_current_user_id()) {
        return $actions;
    }
    $is_trashed = get_user_meta($user_object->ID, '_hprt_user_trashed', true) === '1';
    if ($is_trashed) {
        $restore_url = wp_nonce_url(
            admin_url('admin-post.php?action=hprt_restore_user&user_id=' . $user_object->ID),
            'hprt_user_action_' . $user_object->ID
        );
        $delete_url = wp_nonce_url(
            admin_url('admin-post.php?action=hprt_delete_user_perm&user_id=' . $user_object->ID),
            'hprt_user_action_' . $user_object->ID
        );
        return [
            'untrash' => '<a href="' . esc_url($restore_url) . '">Khôi phục</a>',
            'delete'  => '<a href="' . esc_url($delete_url) . '" class="submitdelete" onclick="return confirm(\'Xóa vĩnh viễn thành viên này? Hành động này không thể hoàn tác.\');">Xóa vĩnh viễn</a>',
        ];
    }

    if (isset($actions['delete'])) {
        $trash_url = wp_nonce_url(
            admin_url('admin-post.php?action=hprt_trash_user&user_id=' . $user_object->ID),
            'hprt_user_action_' . $user_object->ID
        );
        unset($actions['delete']);
        $actions['trash'] = '<a href="' . esc_url($trash_url) . '" class="submitdelete">Xóa</a>';
    }
    unset($actions['view']);
    return $actions;
}, 20, 2);

add_filter('bulk_actions-users', function (array $actions): array {
    unset($actions['delete']);
    if (hprt_vn_is_viewing_user_trash()) {
        $actions['hprt_restore_users']     = 'Khôi phục';
        $actions['hprt_delete_users_perm'] = 'Xóa vĩnh viễn';
    } else {
        $actions['hprt_trash_users'] = 'Bỏ vào thùng rác';
    }
    return $actions;
});

add_filter('handle_bulk_actions-users', function (string $redirect_to, string $doaction, array $user_ids): string {
    if (!current_user_can('delete_users')) {
        return $redirect_to;
    }
    $me = get_current_user_id();
    if ($doaction === 'hprt_trash_users') {
        foreach ($user_ids as $uid) {
            if ((int) $uid !== $me) {
                update_user_meta((int) $uid, '_hprt_user_trashed', '1');
            }
        }
        return add_query_arg('hprt_user_notice', 'trashed', $redirect_to);
    }
    if ($doaction === 'hprt_restore_users') {
        foreach ($user_ids as $uid) {
            delete_user_meta((int) $uid, '_hprt_user_trashed');
        }
        return add_query_arg('hprt_user_notice', 'restored', $redirect_to);
    }
    if ($doaction === 'hprt_delete_users_perm') {
        require_once ABSPATH . 'wp-admin/includes/user.php';
        foreach ($user_ids as $uid) {
            if ((int) $uid !== $me) {
                wp_delete_user((int) $uid, $me);
            }
        }
        return add_query_arg('hprt_user_notice', 'deleted', $redirect_to);
    }
    return $redirect_to;
}, 10, 3);

$hprt_handle_user_action = function (string $mode): void {
    $user_id = absint($_GET['user_id'] ?? 0);
    if (!$user_id || $user_id === get_current_user_id()) {
        wp_die('Không thể thao tác trên tài khoản này.');
    }
    check_admin_referer('hprt_user_action_' . $user_id);
    if (!current_user_can('delete_users')) {
        wp_die('Không có quyền thực hiện.');
    }

    $base_url = admin_url('users.php');
    if ($mode === 'trash') {
        update_user_meta($user_id, '_hprt_user_trashed', '1');
        wp_safe_redirect(add_query_arg('hprt_user_notice', 'trashed', $base_url));
    } elseif ($mode === 'restore') {
        delete_user_meta($user_id, '_hprt_user_trashed');
        wp_safe_redirect(add_query_arg(['hprt_trash' => '1', 'hprt_user_notice' => 'restored'], $base_url));
    } elseif ($mode === 'delete') {
        require_once ABSPATH . 'wp-admin/includes/user.php';
        wp_delete_user($user_id, get_current_user_id());
        wp_safe_redirect(add_query_arg(['hprt_trash' => '1', 'hprt_user_notice' => 'deleted'], $base_url));
    }
    exit;
};

add_action('admin_post_hprt_trash_user', fn() => $hprt_handle_user_action('trash'));
add_action('admin_post_hprt_restore_user', fn() => $hprt_handle_user_action('restore'));
add_action('admin_post_hprt_delete_user_perm', fn() => $hprt_handle_user_action('delete'));

add_action('admin_notices', function (): void {
    global $pagenow;
    if ($pagenow !== 'users.php' || empty($_GET['hprt_user_notice'])) {
        return;
    }
    $msgs = [
        'trashed'  => 'Đã chuyển thành viên vào thùng rác.',
        'restored' => 'Đã khôi phục thành viên.',
        'deleted'  => 'Đã xóa vĩnh viễn thành viên.',
    ];
    $key = sanitize_key((string) $_GET['hprt_user_notice']);
    if (isset($msgs[$key])) {
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html($msgs[$key]) . '</p></div>';
    }
});

foreach (['hprt_product', 'hprt_brand', 'post', 'hprt_solution', 'hprt_policy', 'hprt_inquiry'] as $hprt_pt) {
    add_filter('views_edit-' . $hprt_pt, function (array $views) use ($hprt_pt): array {
        $filtered = [];
        if (isset($views['all'])) {
            $filtered['all'] = $views['all'];
        }
        if (isset($views['trash'])) {
            $filtered['trash'] = $views['trash'];
        } else {
            $is_trash = sanitize_key((string) ($_GET['post_status'] ?? '')) === 'trash';
            $url = admin_url('edit.php?post_status=trash&post_type=' . $hprt_pt);
            $filtered['trash'] = sprintf(
                '<a href="%s" class="%s">Thùng rác <span class="count">(0)</span></a>',
                esc_url($url),
                $is_trash ? 'current' : ''
            );
        }
        return $filtered;
    });
}

add_filter('post_row_actions', function (array $actions, WP_Post $post): array {
    if ($post->post_status === 'trash') {
        return $actions;
    }
    if (isset($actions['edit'])) {
        $actions['edit'] = preg_replace('/>[^<]*<\/a>/', '>Chỉnh sửa</a>', $actions['edit']);
    }
    if (isset($actions['trash'])) {
        $actions['trash'] = preg_replace('/>[^<]*<\/a>/', '>Xóa</a>', $actions['trash']);
    }
    return $actions;
}, 20, 2);
