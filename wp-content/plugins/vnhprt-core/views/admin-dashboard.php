<?php
if (!defined('ABSPATH')) {
    exit;
}

?>
<div class="hprt-dash-intro">
    <p>Theo dõi nhanh tình trạng yêu cầu báo giá, danh mục sản phẩm, giải pháp và nội dung trên hệ thống VNHPRT.</p>
</div>

<div class="hprt-dash-stats">
    <a href="<?php echo esc_url(admin_url('edit.php?post_type=hprt_inquiry')); ?>" class="hprt-stat-card is-highlight">
        <span class="hprt-stat-kicker">YÊU CẦU BÁO GIÁ</span>
        <span class="hprt-stat-num"><?php echo esc_html((string) $stats['inq_count']); ?></span>
        <span class="hprt-stat-sub">Liên hệ &amp; tư vấn khách hàng</span>
    </a>
    <a href="<?php echo esc_url(admin_url('edit.php?post_type=hprt_product')); ?>" class="hprt-stat-card">
        <span class="hprt-stat-kicker">SẢN PHẨM ĐANG HIỂN THỊ</span>
        <span class="hprt-stat-num"><?php echo esc_html((string) $stats['prod_count']); ?></span>
        <span class="hprt-stat-sub"><?php echo esc_html((string) $stats['prod_count']); ?> tổng SP &bull; <?php echo esc_html((string) $stats['cat_count']); ?> danh mục</span>
    </a>
    <a href="<?php echo esc_url(admin_url('edit.php?post_type=hprt_solution')); ?>" class="hprt-stat-card">
        <span class="hprt-stat-kicker">GIẢI PHÁP NGÀNH</span>
        <span class="hprt-stat-num"><?php echo esc_html((string) $stats['sol_count']); ?></span>
        <span class="hprt-stat-sub"><?php echo esc_html((string) $stats['ind_count']); ?> ngành ứng dụng</span>
    </a>
    <a href="<?php echo esc_url(admin_url('edit.php')); ?>" class="hprt-stat-card">
        <span class="hprt-stat-kicker">TIN TỨC &amp; TRANG</span>
        <span class="hprt-stat-num"><?php echo esc_html((string) ($stats['news_count'] + $stats['page_count'])); ?></span>
        <span class="hprt-stat-sub"><?php echo esc_html((string) $stats['news_count']); ?> tin tức &bull; <?php echo esc_html((string) $stats['page_count']); ?> trang tĩnh</span>
    </a>
</div>

<div class="hprt-dash-split">
    <div class="hprt-panel">
        <div class="hprt-panel-head">
            <div>
                <h3>Yêu cầu liên hệ &amp; Báo giá mới nhất</h3>
                <p>6 yêu cầu gần đây nhất từ khách hàng trên website.</p>
            </div>
            <a href="<?php echo esc_url(admin_url('edit.php?post_type=hprt_inquiry')); ?>" class="hprt-panel-link">Xem tất cả &rarr;</a>
        </div>
        <?php if (empty($inquiries)) : ?>
            <div class="hprt-empty-state">Chưa có yêu cầu báo giá nào từ khách hàng.</div>
        <?php else : ?>
            <table class="hprt-clean-table">
                <thead>
                    <tr>
                        <th>Khách hàng</th>
                        <th>SĐT</th>
                        <th>Sản phẩm</th>
                        <th>Chi nhánh</th>
                        <th>Thời gian</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inquiries as $inq) :
                        $phone   = get_post_meta($inq->ID, '_hprt_inq_phone', true) ?: '—';
                        $product = get_post_meta($inq->ID, '_hprt_inq_product', true) ?: '—';
                        $branch  = get_post_meta($inq->ID, '_hprt_inq_branch', true) ?: '—';
                        $edit    = get_edit_post_link($inq->ID);
                    ?>
                    <tr>
                        <td><a href="<?php echo esc_url((string) $edit); ?>"><strong><?php echo esc_html($inq->post_title); ?></strong></a></td>
                        <td><?php echo esc_html($phone); ?></td>
                        <td><?php echo esc_html($product); ?></td>
                        <td><span class="hprt-branch-pill"><?php echo esc_html($branch); ?></span></td>
                        <td><?php echo esc_html(get_the_date('d/m/Y H:i', $inq)); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="hprt-panel">
        <div class="hprt-panel-head">
            <div>
                <h3>Phân bổ sản phẩm theo danh mục</h3>
                <p>Top danh mục nhiều sản phẩm nhất.</p>
            </div>
            <a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy=hprt_category&post_type=hprt_product')); ?>" class="hprt-panel-link">Danh mục &rarr;</a>
        </div>
        <?php if (!empty($top_cats) && !is_wp_error($top_cats)) :
            $max_count = max(1, (int) $top_cats[0]->count);
        ?>
            <div class="hprt-cat-bars">
                <?php foreach ($top_cats as $cat) :
                    $pct = min(100, round(($cat->count / $max_count) * 100));
                ?>
                    <a href="<?php echo esc_url(admin_url('edit.php?post_type=hprt_product&hprt_category=' . $cat->slug)); ?>" class="hprt-cat-row">
                        <div class="hprt-cat-meta">
                            <span><?php echo esc_html($cat->name); ?></span>
                            <strong><?php echo esc_html((string) $cat->count); ?> SP</strong>
                        </div>
                        <div class="hprt-cat-track">
                            <div class="hprt-cat-fill" style="width: <?php echo esc_attr((string) $pct); ?>%;"></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="hprt-empty-state">Chưa có danh mục sản phẩm.</div>
        <?php endif; ?>
    </div>
</div>
