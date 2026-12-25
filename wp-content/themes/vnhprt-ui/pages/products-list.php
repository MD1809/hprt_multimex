<?php

get_header();
$categories   = hprt_vn_get_categories();
$current_term = is_tax('hprt_category') ? get_queried_object() : null;
$display_cats = $current_term ? [$current_term] : $categories;

$cat_groups    = [];
$banner_thumbs = [];
$filter_models = [];
$filter_inds   = [];
$avail_res     = [];
$avail_conn    = [];
$all_res_opts  = ['203 dpi', '300 dpi', '600 dpi'];
$all_conn_opts = ['USB', 'Bluetooth', 'Wi-Fi', 'LAN', 'RS232'];

foreach ($display_cats as $cat) {
    $prods = get_posts([
        'post_type'      => 'hprt_product',
        'posts_per_page' => -1,
        'tax_query'      => [[
            'taxonomy' => 'hprt_category',
            'field'    => 'term_id',
            'terms'    => $cat->term_id,
        ]],
    ]);
    if (empty($prods)) {
        continue;
    }

    $items_data = [];
    foreach ($prods as $p) {
        $meta  = hprt_vn_get_product_meta($p->ID);
        $model = $meta['model_code'] ?: $p->post_title;
        $thumb = get_the_post_thumbnail_url($p->ID, 'medium_large');
        if ($thumb && count($banner_thumbs) < 4) {
            $banner_thumbs[] = ['url' => $thumb, 'alt' => $model];
        }
        if ($model && !in_array($model, $filter_models, true) && count($filter_models) < 16) {
            $filter_models[] = $model;
        }

        $ind_terms = wp_get_post_terms($p->ID, 'hprt_industry');
        $ind_slugs = [];
        if (!is_wp_error($ind_terms)) {
            foreach ($ind_terms as $it) {
                $ind_slugs[] = $it->slug;
                $filter_inds[$it->slug] = $it->name;
            }
        }

        $spec_blob = strtolower($model . ' ' . $p->post_title . ' ' . $meta['short_tagline']);
        if (!empty($meta['specs']) && is_array($meta['specs'])) {
            $spec_blob .= ' ' . strtolower((string) wp_json_encode($meta['specs'], JSON_UNESCAPED_UNICODE));
        }

        foreach ($all_res_opts as $ro) {
            if (str_contains($spec_blob, strtolower($ro)) && !in_array($ro, $avail_res, true)) {
                $avail_res[] = $ro;
            }
        }
        foreach ($all_conn_opts as $co) {
            if (str_contains($spec_blob, strtolower($co)) && !in_array($co, $avail_conn, true)) {
                $avail_conn[] = $co;
            }
        }

        $items_data[] = [
            'post'      => $p,
            'meta'      => $meta,
            'model'     => $model,
            'thumb'     => $thumb,
            'ind_slugs' => $ind_slugs,
            'spec_blob' => $spec_blob,
        ];
    }

    $cat_groups[] = [
        'cat'   => $cat,
        'items' => $items_data,
    ];
}

$banner_title = $current_term ? $current_term->name : 'Tất cả sản phẩm HPRT';
$banner_desc  = ($current_term && !empty($current_term->description))
    ? $current_term->description
    : 'Hệ sinh thái máy in hóa đơn nhiệt POS, máy in mã vạch, máy in di động, máy quét và thiết bị kiểm kho chính hãng HPRT phân phối bởi Multimex Việt Nam.';
$banners        = function_exists('hprt_vn_get_banners') ? hprt_vn_get_banners() : [];
$custom_cat_img = '';
if ($current_term && function_exists('hprt_vn_get_category_banner')) {
    $custom_cat_img = hprt_vn_get_category_banner($current_term);
} elseif (!$current_term && !empty($banners['cat_all_img'])) {
    $custom_cat_img = $banners['cat_all_img'];
}
?>

<section class="container-fluid hprt-cat-banner">
    <div class="container">
        <div class="hprt-cat-banner-inner">
            <div class="hprt-cat-banner-copy">
                <h1><?php echo esc_html($banner_title); ?></h1>
                <p><?php echo esc_html($banner_desc); ?></p>
            </div>
            <?php if (!empty($custom_cat_img)) : ?>
                <div class="hprt-cat-banner-custom">
                    <img src="<?php echo esc_url($custom_cat_img); ?>" alt="<?php echo esc_attr($banner_title); ?>">
                </div>
            <?php elseif (!empty($banner_thumbs)) : ?>
                <div class="hprt-cat-banner-media">
                    <?php foreach ($banner_thumbs as $bt) : ?>
                        <div class="hprt-cat-banner-img">
                            <img src="<?php echo esc_url($bt['url']); ?>" alt="<?php echo esc_attr($bt['alt']); ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php hprt_vn_breadcrumbs(); ?>

<section class="container-fluid uc-product uc-bg">
    <div class="container" id="productlist">
        <div class="row filter-box">
            <div class="col-24 col-sm-4">
                <b>Danh mục</b>
            </div>
            <div class="col-24 col-sm-20 filter">
                <a href="<?php echo esc_url(get_post_type_archive_link('hprt_product')); ?>" class="item <?php echo !$current_term ? 'on' : ''; ?>">Tất cả</a>
                <?php foreach ($categories as $cat) : ?>
                    <a href="<?php echo esc_url(get_term_link($cat)); ?>" class="item <?php echo ($current_term && $current_term->term_id === $cat->term_id) ? 'on' : ''; ?>">
                        <?php echo esc_html($cat->name); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Bộ lọc sản phẩm (đóng/mở giống vn.hprt.com) -->
        <div class="hprt-prod-filter-card" id="hprtProdFilterCard">
            <div class="hprt-pf-head">
                <div class="hprt-pf-title">Bộ lọc sản phẩm</div>
                <div class="hprt-pf-actions">
                    <button type="button" class="hprt-pf-reset" id="hprtPfReset" style="display:none;">Xóa bộ lọc</button>
                    <button type="button" class="hprt-pf-toggle" id="hprtPfToggle" aria-expanded="true" title="Thu gọn / Mở rộng">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                </div>
            </div>
            <div class="hprt-pf-body" id="hprtPfBody">
                <?php if (!empty($filter_models)) : ?>
                <div class="hprt-pf-row">
                    <span class="hprt-pf-label">Mô hình sản phẩm</span>
                    <div class="hprt-pf-options">
                        <?php foreach ($filter_models as $fm) : ?>
                            <button type="button" class="hprt-pf-chip" data-filter-type="model" data-filter-val="<?php echo esc_attr(strtolower($fm)); ?>"><?php echo esc_html($fm); ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($filter_inds)) : ?>
                <div class="hprt-pf-row">
                    <span class="hprt-pf-label">Ngành ứng dụng</span>
                    <div class="hprt-pf-options">
                        <?php foreach ($filter_inds as $islug => $iname) : ?>
                            <button type="button" class="hprt-pf-chip" data-filter-type="industry" data-filter-val="<?php echo esc_attr($islug); ?>"><?php echo esc_html($iname); ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($avail_res)) : ?>
                <div class="hprt-pf-row">
                    <span class="hprt-pf-label">Độ phân giải</span>
                    <div class="hprt-pf-options">
                        <?php foreach ($avail_res as $res) : ?>
                            <button type="button" class="hprt-pf-chip" data-filter-type="spec" data-filter-val="<?php echo esc_attr(strtolower($res)); ?>"><?php echo esc_html($res); ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($avail_conn)) : ?>
                <div class="hprt-pf-row">
                    <span class="hprt-pf-label">Cổng kết nối</span>
                    <div class="hprt-pf-options">
                        <?php foreach ($avail_conn as $conn) : ?>
                            <button type="button" class="hprt-pf-chip" data-filter-type="spec" data-filter-val="<?php echo esc_attr(strtolower($conn)); ?>"><?php echo esc_html($conn); ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div id="hprtPfEmpty" class="hprt-pf-empty" style="display:none;">
            <p>Không tìm thấy sản phẩm phù hợp với bộ lọc đã chọn.</p>
            <button type="button" class="uc-btn orange" id="hprtPfEmptyReset">Đặt lại bộ lọc</button>
        </div>

        <?php foreach ($cat_groups as $grp) :
            $cat = $grp['cat'];
        ?>
            <div class="row box box1 hprt-cat-group">
                <div class="col-24 g-titleLine"><h2><?php echo esc_html($cat->name); ?></h2></div>
                <?php foreach ($grp['items'] as $it) :
                    $p     = $it['post'];
                    $meta  = $it['meta'];
                    $model = $it['model'];
                    $thumb = $it['thumb'];
                ?>
                    <div class="col-12 col-sm-6 col-md-4 item hprt-prod-card"
                         data-model="<?php echo esc_attr(strtolower($model)); ?>"
                         data-industries="<?php echo esc_attr(implode(',', $it['ind_slugs'])); ?>"
                         data-specs="<?php echo esc_attr($it['spec_blob']); ?>">
                        <div class="img">
                            <a href="<?php echo esc_url(get_permalink($p->ID)); ?>">
                                <?php if ($thumb) : ?>
                                    <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($p->post_title); ?>" title="<?php echo esc_attr($p->post_title); ?>" loading="lazy">
                                <?php else : ?>
                                    <span style="color:#999;font-weight:700;"><?php echo esc_html($model); ?></span>
                                <?php endif; ?>
                            </a>
                        </div>
                        <h3>
                            <a href="<?php echo esc_url(get_permalink($p->ID)); ?>"><?php echo esc_html($model); ?></a>
                        </h3>
                        <p><?php echo esc_html($meta['short_tagline'] ?: $p->post_title); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="container-fluid uc-contact-1">
    <div class="container">
        <div class="row">
            <div class="col-24 col-sm-24 mail-box">
                <form class="hprt-ajax-quote-form" method="post">
                    <input type="hidden" name="action" value="hprt_submit_quote">
                    <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">
                    <h3>Gửi yêu cầu tư vấn &amp; báo giá tại Việt Nam</h3>
                    <ul>
                        <li>
                            <span class="txt">Chủ đề liên hệ: <i class="uc-orange">*</i></span>
                            <select class="uc-select" name="topic">
                                <option value="Yêu cầu báo giá sản phẩm">Yêu cầu báo giá sản phẩm</option>
                                <option value="Trở thành đại lý Multimex">Đăng ký đại lý phân phối</option>
                                <option value="Hỗ trợ kỹ thuật">Hỗ trợ kỹ thuật &amp; Bảo hành</option>
                            </select>
                        </li>
                        <li>
                            <span class="txt">Chi nhánh tiếp nhận: <i class="uc-orange">*</i></span>
                            <select class="uc-select" name="branch">
                                <option value="Hà Nội">Hà Nội – Lô 18 KĐT Định Công (0243.9949.888)</option>
                                <option value="Đà Nẵng">Đà Nẵng – 276/5 Hải Phòng</option>
                                <option value="TP. Hồ Chí Minh">TP.HCM – 159/43/12 Bạch Đằng (0283.8826.668)</option>
                            </select>
                        </li>
                        <li>
                            <span class="txt">Họ và tên: <i class="uc-orange">*</i></span>
                            <input class="uc-input" name="full_name" type="text" required placeholder="Nhập họ tên của bạn">
                        </li>
                        <li>
                            <span class="txt">Điện thoại: <i class="uc-orange">*</i></span>
                            <input class="uc-input" name="phone" type="text" required placeholder="Số điện thoại liên hệ">
                        </li>
                        <li>
                            <span class="txt">Email:</span>
                            <input class="uc-input" name="email" type="email" placeholder="Email công việc">
                        </li>
                        <li>
                            <span class="txt">Tên công ty:</span>
                            <input class="uc-input" name="company" type="text" placeholder="Tên doanh nghiệp">
                        </li>
                        <li>
                            <span class="txt">Thông điệp: <i class="uc-orange">*</i></span>
                            <textarea class="uc-textarea" name="message" cols="30" rows="6" required placeholder="Model quan tâm, số lượng và yêu cầu chi tiết..."></textarea>
                        </li>
                        <li>
                            <span class="txt">&nbsp;</span>
                            <input type="submit" value="Gửi yêu cầu" class="uc-btn orange">
                        </li>
                    </ul>
                    <div class="hprt-ajax-feedback"></div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
