<?php
if (!defined('ABSPATH')) {
    exit;
}

$total_branches = max(1, array_sum($branch_counts));
$branch_palette = [
    'Hà Nội'  => '#2563eb',
    'Đà Nẵng' => '#ff6600',
    'TP.HCM'  => '#10b981',
    'Khác'    => '#8b5cf6',
];
?>
<div class="hprt-dash-intro">
    <p>Theo dõi nhanh tình trạng yêu cầu báo giá, tài liệu tải về và nội dung trên hệ thống VNHPRT.</p>
    <a href="<?php echo esc_url(admin_url('index.php?page=hprt-banner-home')); ?>" class="hprt-topbar-btn hprt-topbar-btn-primary">
        <span class="dashicons dashicons-format-image" style="font-size:16px;width:16px;height:16px;margin-right:6px;"></span>
        Banner Trang chủ
    </a>
</div>

<div class="hprt-dash-stats">
    <a href="<?php echo esc_url(admin_url('edit.php?post_type=hprt_inquiry')); ?>" class="hprt-stat-card">
        <div class="hprt-stat-top">
            <span class="hprt-stat-kicker">YÊU CẦU BÁO GIÁ</span>
            <span class="hprt-stat-icon is-orange"><span class="dashicons dashicons-email-alt"></span></span>
        </div>
        <span class="hprt-stat-num"><?php echo esc_html((string) $stats['inq_count']); ?></span>
        <span class="hprt-stat-sub">Liên hệ &amp; tư vấn khách hàng</span>
    </a>

    <a href="<?php echo esc_url(admin_url('edit.php?post_type=hprt_product')); ?>" class="hprt-stat-card">
        <div class="hprt-stat-top">
            <span class="hprt-stat-kicker">SẢN PHẨM ĐANG HIỂN THỊ</span>
            <span class="hprt-stat-icon is-blue"><span class="dashicons dashicons-products"></span></span>
        </div>
        <span class="hprt-stat-num"><?php echo esc_html((string) $stats['prod_count']); ?></span>
        <span class="hprt-stat-sub"><?php echo esc_html((string) $stats['cat_count']); ?> danh mục &bull; <?php echo esc_html((string) $stats['brand_count']); ?> thương hiệu</span>
    </a>

    <a href="<?php echo esc_url(admin_url('edit.php?post_type=hprt_product')); ?>" class="hprt-stat-card">
        <div class="hprt-stat-top">
            <span class="hprt-stat-kicker">TÀI NGUYÊN TẢI VỀ</span>
            <span class="hprt-stat-icon is-green"><span class="dashicons dashicons-download"></span></span>
        </div>
        <span class="hprt-stat-num"><?php echo esc_html((string) $stats['dl_total']); ?></span>
        <span class="hprt-stat-sub"><?php echo esc_html((string) $stats['dl_drivers']); ?> driver &bull; <?php echo esc_html((string) $stats['dl_docs']); ?> tài liệu &amp; SDK</span>
    </a>

    <a href="<?php echo esc_url(admin_url('edit.php')); ?>" class="hprt-stat-card">
        <div class="hprt-stat-top">
            <span class="hprt-stat-kicker">TIN TỨC &amp; GIẢI PHÁP</span>
            <span class="hprt-stat-icon is-purple"><span class="dashicons dashicons-media-document"></span></span>
        </div>
        <span class="hprt-stat-num"><?php echo esc_html((string) ($stats['news_count'] + $stats['sol_count'])); ?></span>
        <span class="hprt-stat-sub"><?php echo esc_html((string) $stats['news_count']); ?> tin tức &bull; <?php echo esc_html((string) $stats['sol_count']); ?> giải pháp</span>
    </a>
</div>

<div class="hprt-dash-charts">
    <div class="hprt-panel">
        <div class="hprt-panel-head">
            <div>
                <h3>Xu hướng Yêu cầu báo giá</h3>
                <p>Thống kê lượng yêu cầu tư vấn gửi từ website.</p>
            </div>
            <div class="hprt-chart-toggle">
                <button type="button" class="hprt-toggle-btn is-active" data-range="7">7 ngày</button>
                <button type="button" class="hprt-toggle-btn" data-range="30">30 ngày</button>
            </div>
        </div>
        <div class="hprt-chart-wrap" data-chart-range="7">
            <?php echo hprt_vn_render_spline_svg($series_7); ?>
        </div>
        <div class="hprt-chart-wrap" data-chart-range="30" style="display:none;">
            <?php echo hprt_vn_render_spline_svg($series_30); ?>
        </div>
    </div>

    <div class="hprt-panel">
        <div class="hprt-panel-head">
            <div>
                <h3>Phân bổ theo Chi nhánh</h3>
                <p>Tỉ lệ tiếp nhận theo khu vực.</p>
            </div>
            <a href="<?php echo esc_url(admin_url('edit.php?post_type=hprt_inquiry')); ?>" class="hprt-panel-link">Chi tiết &rarr;</a>
        </div>
        <div class="hprt-donut-box">
            <?php
            $r = 46;
            $circ = 2 * M_PI * $r;
            $offset = 0;
            ?>
            <svg viewBox="0 0 120 120" class="hprt-donut-svg">
                <circle cx="60" cy="60" r="<?php echo $r; ?>" fill="none" stroke="#f3f4f6" stroke-width="14"/>
                <?php if ($stats['inq_count'] > 0) :
                    foreach ($branch_counts as $label => $cnt) :
                        if ($cnt <= 0) {
                            continue;
                        }
                        $len = ($cnt / $total_branches) * $circ;
                        $color = $branch_palette[$label];
                        ?>
                        <circle cx="60" cy="60" r="<?php echo $r; ?>" fill="none"
                                stroke="<?php echo esc_attr($color); ?>" stroke-width="14"
                                stroke-dasharray="<?php echo round($len, 2) . ' ' . round($circ, 2); ?>"
                                stroke-dashoffset="<?php echo round(-$offset, 2); ?>"
                                transform="rotate(-90 60 60)"/>
                        <?php
                        $offset += $len;
                    endforeach;
                endif; ?>
                <text x="60" y="57" text-anchor="middle" fill="#111827" font-size="20" font-weight="800"><?php echo esc_html((string) $stats['inq_count']); ?></text>
                <text x="60" y="73" text-anchor="middle" fill="#6b7280" font-size="10">Tổng yêu cầu</text>
            </svg>
            <div class="hprt-donut-legend">
                <?php foreach ($branch_counts as $label => $cnt) :
                    $pct = $stats['inq_count'] > 0 ? round(($cnt / $stats['inq_count']) * 100) : 0;
                    ?>
                    <div class="hprt-legend-row">
                        <span class="hprt-legend-label">
                            <i class="hprt-dot" style="background: <?php echo esc_attr($branch_palette[$label]); ?>;"></i>
                            <?php echo esc_html($label); ?>
                        </span>
                        <strong><?php echo esc_html((string) $cnt); ?> (<?php echo esc_html((string) $pct); ?>%)</strong>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="hprt-panel hprt-dash-full">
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
        <div class="hprt-table-scroll">
        <table class="hprt-clean-table">
            <thead>
                <tr>
                    <th>Khách hàng</th>
                    <th>SĐT / Email</th>
                    <th>Sản phẩm / Chủ đề</th>
                    <th>Chi nhánh</th>
                    <th>Thời gian</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inquiries as $inq) :
                    $phone   = get_post_meta($inq->ID, '_hprt_inq_phone', true);
                    $email   = get_post_meta($inq->ID, '_hprt_inq_email', true);
                    $contact = trim(implode(' • ', array_filter([$phone, $email]))) ?: '—';
                    $product = get_post_meta($inq->ID, '_hprt_inq_product', true) ?: '—';
                    $branch  = get_post_meta($inq->ID, '_hprt_inq_branch', true) ?: '—';
                    $edit    = get_edit_post_link($inq->ID);
                ?>
                <tr>
                    <td><a href="<?php echo esc_url((string) $edit); ?>"><strong><?php echo esc_html($inq->post_title); ?></strong></a></td>
                    <td><?php echo esc_html($contact); ?></td>
                    <td><?php echo esc_html($product); ?></td>
                    <td><span class="hprt-branch-pill"><?php echo esc_html($branch); ?></span></td>
                    <td><?php echo esc_html(get_the_date('H:i d/m/Y', $inq)); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</div>

<div class="hprt-dash-split-equal">
    <div class="hprt-panel">
        <div class="hprt-panel-head">
            <div>
                <h3>Tài liệu &amp; Driver sản phẩm</h3>
                <p>Top 5 tài nguyên có nhiều lượt tải nhất.</p>
            </div>
            <a href="<?php echo esc_url(admin_url('edit.php?post_type=hprt_product')); ?>" class="hprt-panel-link">Chi tiết &rarr;</a>
        </div>
        <?php if (empty($featured_docs)) : ?>
            <div class="hprt-empty-state">Chưa có tài liệu đính kèm nào.</div>
        <?php else : ?>
            <div class="hprt-doc-list">
                <?php foreach ($featured_docs as $doc) : ?>
                    <a href="<?php echo esc_url(get_edit_post_link($doc['post_id'])); ?>" class="hprt-doc-row">
                        <div class="hprt-doc-info">
                            <strong><?php echo esc_html($doc['label']); ?></strong>
                            <span><?php echo esc_html($doc['type']); ?> &bull; <?php echo esc_html($doc['product']); ?></span>
                        </div>
                        <span class="hprt-doc-tag"><?php echo esc_html((string) ($doc['count'] ?? 0)); ?> lượt tải</span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="hprt-panel">
        <div class="hprt-panel-head">
            <div>
                <h3>Phân bổ sản phẩm theo danh mục</h3>
                <p>Top 5 danh mục có nhiều sản phẩm nhất.</p>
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
                            <strong><?php echo esc_html((string) $cat->count); ?> sản phẩm</strong>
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

<div class="hprt-panel hprt-dash-full">
    <div class="hprt-panel-head">
        <div>
            <h3>Nội dung mới cập nhật gần đây</h3>
            <p>6 mục Sản phẩm, Tin tức, Giải pháp hoặc Thương hiệu được thêm / chỉnh sửa gần nhất.</p>
        </div>
    </div>
    <?php
    $type_badges = [
        'hprt_product'  => ['label' => 'Sản phẩm', 'cls' => 'is-blue'],
        'post'          => ['label' => 'Tin tức', 'cls' => 'is-purple'],
        'hprt_solution' => ['label' => 'Giải pháp', 'cls' => 'is-green'],
        'hprt_brand'    => ['label' => 'Thương hiệu', 'cls' => 'is-orange'],
    ];
    ?>
    <div class="hprt-recent-list">
        <?php foreach ($recent_content as $rc) :
            $badge = $type_badges[$rc->post_type] ?? ['label' => 'Nội dung', 'cls' => 'is-blue'];
        ?>
            <a href="<?php echo esc_url((string) get_edit_post_link($rc->ID)); ?>" class="hprt-recent-row">
                <div class="hprt-recent-left">
                    <span class="hprt-type-badge <?php echo esc_attr($badge['cls']); ?>"><?php echo esc_html($badge['label']); ?></span>
                    <strong><?php echo esc_html($rc->post_title); ?></strong>
                </div>
                <span class="hprt-recent-time"><?php echo esc_html(get_the_modified_date('H:i:s d/m/Y', $rc)); ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.hprt-chart-toggle .hprt-toggle-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var range = btn.dataset.range;
            document.querySelectorAll('.hprt-chart-toggle .hprt-toggle-btn').forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
            });
            document.querySelectorAll('.hprt-chart-wrap').forEach(function (w) {
                w.style.display = (w.dataset.chartRange === range) ? 'block' : 'none';
            });
        });
    });
});
</script>
