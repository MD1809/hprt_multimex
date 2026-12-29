<?php
if (!defined('ABSPATH')) {
    exit;
}
$user = wp_get_current_user();
?>
<div id="hprt-admin-topbar">
    <div class="hprt-topbar-left">
        <button type="button" id="hprt-admin-menu-toggle" class="hprt-admin-menu-toggle" aria-label="Mở menu quản trị" aria-expanded="false">
            <span class="dashicons dashicons-menu-alt3" aria-hidden="true"></span>
        </button>
        <span class="hprt-topbar-title"><?php echo esc_html(hprt_admin_t('topbar.title')); ?></span>
    </div>
    <div class="hprt-topbar-right">
        <span class="hprt-topbar-user">
            <span class="hprt-user-dot"></span>
            <?php echo esc_html($user->display_name ?: $user->user_login); ?>
        </span>
    </div>
</div>
<div id="hprt-admin-menu-backdrop" aria-hidden="true"></div>
