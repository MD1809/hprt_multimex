<?php
if (!defined('ABSPATH')) {
    exit;
}

remove_action('welcome_panel', 'wp_welcome_panel');

add_action('wp_dashboard_setup', function (): void {
    remove_meta_box('dashboard_primary', 'dashboard', 'side');
    remove_meta_box('dashboard_secondary', 'dashboard', 'side');
    remove_meta_box('dashboard_quick_press', 'dashboard', 'side');
    remove_meta_box('dashboard_recent_drafts', 'dashboard', 'side');
    remove_meta_box('dashboard_activity', 'dashboard', 'normal');
    remove_meta_box('dashboard_right_now', 'dashboard', 'normal');
    remove_meta_box('dashboard_site_health', 'dashboard', 'normal');
    remove_meta_box('e-dashboard-overview', 'dashboard', 'normal');

    wp_add_dashboard_widget(
        'hprt_vn_overview_widget',
        'Tổng quan hệ thống VNHPRT',
        'hprt_vn_render_overview_widget'
    );
});

function hprt_vn_render_overview_widget(): void {
    $cat_count = wp_count_terms(['taxonomy' => 'hprt_category', 'hide_empty' => false]);
    $ind_count = wp_count_terms(['taxonomy' => 'hprt_industry', 'hide_empty' => false]);

    $stats = [
        'prod_count' => (int) (wp_count_posts('hprt_product')->publish ?? 0),
        'sol_count'  => (int) (wp_count_posts('hprt_solution')->publish ?? 0),
        'inq_count'  => (int) (wp_count_posts('hprt_inquiry')->publish ?? 0),
        'news_count' => (int) (wp_count_posts('post')->publish ?? 0),
        'page_count' => (int) (wp_count_posts('page')->publish ?? 0),
        'cat_count'  => is_wp_error($cat_count) ? 0 : (int) $cat_count,
        'ind_count'  => is_wp_error($ind_count) ? 0 : (int) $ind_count,
    ];

    $inquiries = get_posts([
        'post_type'      => 'hprt_inquiry',
        'posts_per_page' => 6,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);

    $top_cats = get_terms([
        'taxonomy'   => 'hprt_category',
        'hide_empty' => false,
        'orderby'    => 'count',
        'order'      => 'DESC',
        'number'     => 6,
    ]);

    include HPRT_VN_CORE_PATH . 'views/admin-dashboard.php';
}
