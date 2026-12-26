<?php
/**
 * Template Name: Hỗ trợ & Tải Driver HPRT
 */
get_header();
$prods = get_posts([
    'post_type'      => 'hprt_product',
    'posts_per_page' => 100,
    'orderby'        => 'title',
    'order'          => 'ASC',
]);
?>
<?php hprt_vn_breadcrumbs(); ?>

<section class="container-fluid uc-downloads-3">
    <div class="container">
        <div class="row">
            <div class="col-24 g-title" style="margin-bottom:24px;">
                <h2>Trung tâm tải Driver, SDK &amp; Tài liệu HPRT</h2>
                <p>Lọc theo tên model (TP80K, TP808, N41, HM-A300...) hoặc liên hệ kỹ thuật Multimex HN: 0243.9949.888 / HCM: 0283.8826.668</p>
            </div>
            <div class="col-24 col-sm-12" style="margin:0 auto 24px;">
                <input type="text" class="uc-input" id="s_model" name="s_model" placeholder="Nhập tên model để lọc nhanh..." style="width:100%;height:44px;padding:0 16px;border:1px solid #ddd;border-radius:4px;">
            </div>
        </div>
    </div>
</section>

<section class="container-fluid uc-downloads-2">
    <div class="container">
        <div class="row">
            <div class="col-24" style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;background:#fff;">
                    <thead>
                        <tr style="background:#f5f5f5;border-bottom:2px solid #f36f2f;">
                            <th style="padding:12px 14px;text-align:left;">Model</th>
                            <th style="padding:12px 14px;text-align:left;">Tên sản phẩm</th>
                            <th style="padding:12px 14px;text-align:left;">Danh mục</th>
                            <th style="padding:12px 14px;text-align:left;">Liên kết tải xuống</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prods as $p) :
                            $m = hprt_vn_get_product_meta($p->ID);
                            if (empty($m['downloads'])) continue;
                            $terms = get_the_terms($p->ID, 'hprt_category');
                            $cat_name = ($terms && !is_wp_error($terms)) ? $terms[0]->name : '';
                        ?>
                            <tr class="hprt-dl-row" data-search="<?php echo esc_attr(strtolower($m['model_code'] . ' ' . $p->post_title . ' ' . $cat_name)); ?>" style="border-bottom:1px solid #eee;">
                                <td style="padding:12px 14px;"><strong><a href="<?php echo esc_url(get_permalink($p->ID)); ?>" style="color:#f36f2f;"><?php echo esc_html($m['model_code']); ?></a></strong></td>
                                <td style="padding:12px 14px;"><a href="<?php echo esc_url(get_permalink($p->ID)); ?>"><?php echo esc_html($p->post_title); ?></a></td>
                                <td style="padding:12px 14px;color:#666;"><?php echo esc_html($cat_name); ?></td>
                                <td style="padding:12px 14px;">
                                    <?php foreach ($m['downloads'] as $dl) : ?>
                                        <a href="<?php echo esc_url($dl['url'] ?? '#'); ?>" target="_blank" rel="noopener" class="hprt-track-dl" data-post-id="<?php echo esc_attr((string) $p->ID); ?>" data-dl-type="<?php echo esc_attr($dl['type'] ?? 'Tải về'); ?>" style="display:inline-block;margin:2px 4px 2px 0;padding:4px 10px;background:#fff0e6;color:#f36f2f;border-radius:3px;font-size:12px;font-weight:600;">
                                            <?php echo esc_html($dl['type'] ?? 'Tải về'); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php get_footer();
