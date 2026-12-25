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

function hprt_vn_build_inquiry_series(int $days): array {
    global $wpdb;
    $end_ts   = current_time('timestamp');
    $start_ts = strtotime('-' . ($days - 1) . ' days', strtotime(gmdate('Y-m-d', $end_ts)));
    $start_dt = gmdate('Y-m-d 00:00:00', $start_ts);

    $rows = $wpdb->get_results($wpdb->prepare(
        "SELECT DATE(post_date) AS d, COUNT(*) AS cnt
         FROM {$wpdb->posts}
         WHERE post_type = 'hprt_inquiry' AND post_status = 'publish' AND post_date >= %s
         GROUP BY DATE(post_date)",
        $start_dt
    ));

    $map = [];
    foreach ($rows as $r) {
        $map[$r->d] = (int) $r->cnt;
    }

    $points = [];
    for ($i = $days - 1; $i >= 0; $i--) {
        $ts  = strtotime("-{$i} days", $end_ts);
        $key = gmdate('Y-m-d', $ts);
        $points[] = [
            'label' => gmdate('d/m', $ts),
            'count' => $map[$key] ?? 0,
        ];
    }
    return $points;
}

function hprt_vn_render_spline_svg(array $points): string {
    $w = 640;
    $h = 210;
    $pad_l = 34;
    $pad_r = 16;
    $pad_t = 16;
    $pad_b = 30;
    $plot_w = $w - $pad_l - $pad_r;
    $plot_h = $h - $pad_t - $pad_b;

    $max_val = 2;
    foreach ($points as $p) {
        if ($p['count'] > $max_val) {
            $max_val = $p['count'];
        }
    }
    $max_y = (int) (ceil($max_val / 2) * 2);
    if ($max_y < 4) {
        $max_y = 4;
    }

    $n = count($points);
    $coords = [];
    foreach ($points as $idx => $p) {
        $x = $n > 1 ? $pad_l + ($idx / ($n - 1)) * $plot_w : $pad_l + $plot_w / 2;
        $y = $pad_t + $plot_h - ($p['count'] / $max_y) * $plot_h;
        $coords[] = ['x' => round($x, 1), 'y' => round($y, 1), 'label' => $p['label'], 'count' => $p['count']];
    }

    $line_d = '';
    foreach ($coords as $i => $c) {
        if ($i === 0) {
            $line_d .= "M {$c['x']} {$c['y']}";
        } else {
            $prev = $coords[$i - 1];
            $cx = round(($prev['x'] + $c['x']) / 2, 1);
            $line_d .= " C {$cx} {$prev['y']}, {$cx} {$c['y']}, {$c['x']} {$c['y']}";
        }
    }
    $last = end($coords);
    $first = reset($coords);
    $bottom_y = $pad_t + $plot_h;
    $area_d = $line_d . " L {$last['x']} {$bottom_y} L {$first['x']} {$bottom_y} Z";

    $uid = 'hprtArea' . wp_rand(100, 999);
    ob_start();
    ?>
    <svg viewBox="0 0 <?php echo $w; ?> <?php echo $h; ?>" class="hprt-spline-svg" preserveAspectRatio="none">
        <defs>
            <linearGradient id="<?php echo esc_attr($uid); ?>" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#ff6600" stop-opacity="0.22"/>
                <stop offset="100%" stop-color="#ff6600" stop-opacity="0.01"/>
            </linearGradient>
        </defs>
        <?php for ($t = 0; $t <= 2; $t++) :
            $tick_val = (int) round(($max_y / 2) * $t);
            $ty = round($pad_t + $plot_h - ($t / 2) * $plot_h, 1);
        ?>
            <line x1="<?php echo $pad_l; ?>" y1="<?php echo $ty; ?>" x2="<?php echo $w - $pad_r; ?>" y2="<?php echo $ty; ?>" stroke="#e5e7eb" stroke-dasharray="4 4"/>
            <text x="<?php echo $pad_l - 8; ?>" y="<?php echo $ty + 4; ?>" text-anchor="end" fill="#9ca3af" font-size="11"><?php echo $tick_val; ?></text>
        <?php endfor; ?>

        <path d="<?php echo esc_attr($area_d); ?>" fill="url(#<?php echo esc_attr($uid); ?>)"/>
        <path d="<?php echo esc_attr($line_d); ?>" fill="none" stroke="#ff6600" stroke-width="2.5" stroke-linecap="round"/>

        <?php
        $step = $n > 10 ? 5 : 1;
        foreach ($coords as $i => $c) :
            if ($c['count'] > 0 || $n <= 10) : ?>
                <circle cx="<?php echo $c['x']; ?>" cy="<?php echo $c['y']; ?>" r="3.5" fill="#ffffff" stroke="#ff6600" stroke-width="2">
                    <title><?php echo esc_attr($c['label'] . ': ' . $c['count'] . ' yêu cầu'); ?></title>
                </circle>
            <?php endif;
            if ($i % $step === 0 || $i === $n - 1) : ?>
                <text x="<?php echo $c['x']; ?>" y="<?php echo $h - 8; ?>" text-anchor="middle" fill="#9ca3af" font-size="11"><?php echo esc_html($c['label']); ?></text>
            <?php endif;
        endforeach; ?>
    </svg>
    <?php
    return (string) ob_get_clean();
}

function hprt_vn_render_overview_widget(): void {
    global $wpdb;

    $cat_count = wp_count_terms([
        'taxonomy'   => 'hprt_category',
        'hide_empty' => false,
        'meta_query' => [
            'relation' => 'OR',
            ['key' => '_hprt_trashed', 'compare' => 'NOT EXISTS'],
            ['key' => '_hprt_trashed', 'value' => '1', 'compare' => '!='],
        ],
    ]);

    $dl_rows = $wpdb->get_results("SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_hprt_downloads_json' AND meta_value != '' AND meta_value != '[]'");
    $dl_total = 0;
    $dl_drivers = 0;
    $dl_docs = 0;
    $featured_docs = [];
    foreach ($dl_rows as $r) {
        $arr = json_decode((string) $r->meta_value, true);
        if (!is_array($arr)) {
            continue;
        }
        $prod_title = get_the_title((int) $r->post_id);
        foreach ($arr as $d) {
            $dl_total++;
            $type = (string) ($d['type'] ?? 'Tài liệu');
            if (str_contains(strtolower($type), 'driver')) {
                $dl_drivers++;
            } else {
                $dl_docs++;
            }
            if (count($featured_docs) < 5 && !empty($d['label'])) {
                $featured_docs[] = [
                    'post_id' => (int) $r->post_id,
                    'product' => $prod_title,
                    'label'   => (string) $d['label'],
                    'type'    => $type ?: 'Driver',
                ];
            }
        }
    }

    $stats = [
        'inq_count'   => (int) (wp_count_posts('hprt_inquiry')->publish ?? 0),
        'prod_count'  => (int) (wp_count_posts('hprt_product')->publish ?? 0),
        'brand_count' => (int) (wp_count_posts('hprt_brand')->publish ?? 0),
        'sol_count'   => (int) (wp_count_posts('hprt_solution')->publish ?? 0),
        'news_count'  => (int) (wp_count_posts('post')->publish ?? 0),
        'cat_count'   => is_wp_error($cat_count) ? 0 : (int) $cat_count,
        'dl_total'    => $dl_total,
        'dl_drivers'  => $dl_drivers,
        'dl_docs'     => $dl_docs,
    ];

    $series_7  = hprt_vn_build_inquiry_series(7);
    $series_30 = hprt_vn_build_inquiry_series(30);

    $all_inquiries = get_posts([
        'post_type'      => 'hprt_inquiry',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    ]);
    $branch_counts = ['Hà Nội' => 0, 'Đà Nẵng' => 0, 'TP.HCM' => 0, 'Khác' => 0];
    foreach ($all_inquiries as $inq) {
        $br = (string) (get_post_meta($inq->ID, '_hprt_inq_branch', true) ?: 'Hà Nội');
        if (isset($branch_counts[$br])) {
            $branch_counts[$br]++;
        } else {
            $branch_counts['Khác']++;
        }
    }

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
        'number'     => 5,
    ]);

    $recent_content = get_posts([
        'post_type'      => ['hprt_product', 'post', 'hprt_solution', 'hprt_brand'],
        'posts_per_page' => 6,
        'post_status'    => 'publish',
        'orderby'        => 'modified',
        'order'          => 'DESC',
    ]);

    include HPRT_VN_CORE_PATH . 'views/admin-dashboard.php';
}
