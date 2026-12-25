<?php
if (!defined('ABSPATH')) {
    exit;
}
$user = wp_get_current_user();
?>
<div id="hprt-admin-topbar">
    <div class="hprt-topbar-left">
        <span class="hprt-topbar-title">Hệ thống quản trị VNHPRT</span>
    </div>
    <div class="hprt-topbar-right">
        <span class="hprt-topbar-user">
            <span class="hprt-user-dot"></span>
            <?php echo esc_html($user->display_name ?: $user->user_login); ?>
        </span>
    </div>
</div>
