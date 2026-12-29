<?php
if (!defined('ABSPATH')) {
    exit;
}

function hprt_vn_is_viewing_user_trash(): bool {
    return is_admin() && sanitize_key((string) ($_GET['hprt_trash'] ?? '')) === '1';
}

remove_action('admin_color_scheme_picker', 'admin_color_scheme_picker');

add_action('admin_notices', function (): void {
    global $pagenow;
    if (in_array($pagenow, ['user-new.php', 'user-edit.php', 'profile.php'], true)) {
        echo '<div class="hprt-back-bar"><a href="' . esc_url(admin_url('users.php')) . '" class="hprt-back-link">&larr; ' . esc_html(hprt_admin_lang() === 'en' ? 'Back to Users' : 'Quay lại danh sách thành viên') . '</a></div>';
    }
    if ($pagenow === 'users.php' && !empty($_GET['hprt_user_notice'])) {
        $is_en = (hprt_admin_lang() === 'en');
        $msgs = [
            'trashed'  => $is_en ? 'User moved to trash.' : 'Đã chuyển thành viên vào thùng rác.',
            'restored' => $is_en ? 'User restored.' : 'Đã khôi phục thành viên.',
            'deleted'  => $is_en ? 'User permanently deleted.' : 'Đã xóa vĩnh viễn thành viên.',
        ];
        $key = sanitize_key((string) $_GET['hprt_user_notice']);
        if (isset($msgs[$key])) {
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html($msgs[$key]) . '</p></div>';
        }
    }
});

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
        '<a href="%s" class="%s">%s <span class="count">(%d)</span></a>',
        esc_url(admin_url('users.php?hprt_trash=1')),
        $is_trash ? 'current' : '',
        esc_html(hprt_admin_lang() === 'en' ? 'Trash' : 'Thùng rác'),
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
