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
$avail_width   = [];
$avail_os      = [];
$all_res_opts  = ['203 dpi', '300 dpi', '600 dpi'];
$all_conn_opts = ['USB', 'Bluetooth', 'Wi-Fi', 'LAN', 'RS232'];
$all_w_opts    = ['58mm', '80mm', '104mm', '108mm'];
$all_os_opts   = ['Android', 'iOS', 'Windows', 'Linux', 'macOS'];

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
        foreach ($all_w_opts as $wo) {
            if (str_contains($spec_blob, strtolower($wo)) && !in_array($wo, $avail_width, true)) {
                $avail_width[] = $wo;
            }
        }
        foreach ($all_os_opts as $oo) {
            if (str_contains($spec_blob, strtolower($oo)) && !in_array($oo, $avail_os, true)) {
                $avail_os[] = $oo;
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

<?php if ($current_term && !empty($custom_cat_img)) : ?>
<section class="container-fluid hprt-cat-banner has-custom-banner" style="background-image: url('<?php echo esc_url($custom_cat_img); ?>');">
    <div class="container">
        <div class="hprt-cat-banner-inner">
            <div class="hprt-cat-banner-copy">
                <h1><?php echo esc_html($banner_title); ?></h1>
                <p><?php echo esc_html($banner_desc); ?></p>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="container-fluid uc-product uc-bg <?php echo !$current_term ? 'hprt-all-products-page' : ('hprt-category-page' . (empty($custom_cat_img) ? ' no-banner' : '')); ?>">
    <div class="container" id="productlist">
        <?php if ($current_term) : ?>
            <?php hprt_vn_breadcrumbs(); ?>
        <?php endif; ?>
        <?php if (!$current_term) : ?>
        <div class="row filter-box">
            <div class="col-24 col-sm-4">
                <b><?php echo esc_html(hprt_t('nav.products')); ?></b>
            </div>
            <div class="col-24 col-sm-20 filter">
                <a href="<?php echo esc_url(get_post_type_archive_link('hprt_product')); ?>" class="item <?php echo !$current_term ? 'on' : ''; ?>"><?php echo esc_html(hprt_t('common.all')); ?></a>
                <?php foreach ($categories as $cat) : ?>
                    <a href="<?php echo esc_url(get_term_link($cat)); ?>" class="item <?php echo ($current_term && $current_term->term_id === $cat->term_id) ? 'on' : ''; ?>">
                        <?php echo esc_html($cat->name); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($current_term) : ?>
        <!-- Bộ lọc sản phẩm (đóng/mở giống vn.hprt.com) -->
        <div class="hprt-prod-filter-card" id="hprtProdFilterCard">
            <div class="hprt-pf-head">
                <div class="hprt-pf-title">
                    <?php echo esc_html(hprt_t('prod.filter_title')); ?>
                    <span class="hprt-pf-count" id="hprtPfCount"><?php echo esc_html(hprt_t('prod.found_prefix')); ?> <strong><?php echo count($cat_groups[0]['items'] ?? []); ?></strong> <?php echo esc_html(hprt_t('prod.found_suffix')); ?></span>
                </div>
                <div class="hprt-pf-actions">
                    <button type="button" class="hprt-pf-reset" id="hprtPfReset" style="display:none;"><?php echo esc_html(hprt_t('prod.clear_filter')); ?></button>
                    <button type="button" class="hprt-pf-toggle" id="hprtPfToggle" aria-expanded="true" title="Thu gọn / Mở rộng">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                </div>
            </div>
            <div class="hprt-pf-body" id="hprtPfBody">
                <?php if (!empty($filter_models)) : ?>
                <div class="hprt-pf-row">
                    <span class="hprt-pf-label"><?php echo esc_html(hprt_t('prod.filter_model')); ?></span>
                    <div class="hprt-pf-options">
                        <?php foreach ($filter_models as $fm) : ?>
                            <button type="button" class="hprt-pf-chip" data-filter-type="model" data-filter-val="<?php echo esc_attr(strtolower($fm)); ?>"><?php echo esc_html($fm); ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($filter_inds)) : ?>
                <div class="hprt-pf-row">
                    <span class="hprt-pf-label"><?php echo esc_html(hprt_t('prod.filter_industry')); ?></span>
                    <div class="hprt-pf-options">
                        <?php foreach ($filter_inds as $islug => $iname) : ?>
                            <button type="button" class="hprt-pf-chip" data-filter-type="industry" data-filter-val="<?php echo esc_attr($islug); ?>"><?php echo esc_html($iname); ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($avail_res)) : ?>
                <div class="hprt-pf-row">
                    <span class="hprt-pf-label"><?php echo esc_html(hprt_t('prod.filter_res')); ?></span>
                    <div class="hprt-pf-options">
                        <?php foreach ($avail_res as $res) : ?>
                            <button type="button" class="hprt-pf-chip" data-filter-type="spec" data-filter-val="<?php echo esc_attr(strtolower($res)); ?>"><?php echo esc_html($res); ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($avail_conn)) : ?>
                <div class="hprt-pf-row">
                    <span class="hprt-pf-label"><?php echo esc_html(hprt_t('prod.filter_conn')); ?></span>
                    <div class="hprt-pf-options">
                        <?php foreach ($avail_conn as $conn) : ?>
                            <button type="button" class="hprt-pf-chip" data-filter-type="spec" data-filter-val="<?php echo esc_attr(strtolower($conn)); ?>"><?php echo esc_html($conn); ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($avail_width)) : ?>
                <div class="hprt-pf-row">
                    <span class="hprt-pf-label"><?php echo esc_html(hprt_t('prod.filter_width')); ?></span>
                    <div class="hprt-pf-options">
                        <?php foreach ($avail_width as $w) : ?>
                            <button type="button" class="hprt-pf-chip" data-filter-type="spec" data-filter-val="<?php echo esc_attr(strtolower($w)); ?>"><?php echo esc_html($w); ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($avail_os)) : ?>
                <div class="hprt-pf-row">
                    <span class="hprt-pf-label"><?php echo esc_html(hprt_t('prod.filter_os')); ?></span>
                    <div class="hprt-pf-options">
                        <?php foreach ($avail_os as $os) : ?>
                            <button type="button" class="hprt-pf-chip" data-filter-type="spec" data-filter-val="<?php echo esc_attr(strtolower($os)); ?>"><?php echo esc_html($os); ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="hprt-pf-row hprt-pf-row-selected">
                    <span class="hprt-pf-label"><?php echo esc_html(hprt_t('prod.selected', 'Chọn')); ?></span>
                    <div class="hprt-pf-options" id="hprtPfSelected">
                        <span class="hprt-pf-none"><?php echo esc_html(hprt_t('prod.none_selected', 'Không có bộ lọc được chọn')); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div id="hprtPfEmpty" class="hprt-pf-empty" style="display:none;">
            <p><?php echo esc_html(hprt_t('prod.empty')); ?></p>
            <button type="button" class="uc-btn orange" id="hprtPfEmptyReset"><?php echo esc_html(hprt_t('prod.reset_filter', 'Đặt lại bộ lọc')); ?></button>
        </div>
        <?php endif; ?>

        <?php foreach ($cat_groups as $grp) :
            $cat = $grp['cat'];
        ?>
            <div class="row box box1 hprt-cat-group <?php echo $current_term ? 'hprt-cat-grid-wrap' : ''; ?>">
                <?php if (!$current_term) : ?>
                    <div class="col-24 g-titleLine"><h2><?php echo esc_html($cat->name); ?></h2></div>
                <?php endif; ?>
                <?php if ($current_term) : ?><div class="hprt-cat-cards-grid"><?php endif; ?>
                <?php foreach ($grp['items'] as $it) :
                    $p     = $it['post'];
                    $meta  = $it['meta'];
                    $model = $it['model'];
                    $thumb = $it['thumb'];
                    $badge_text = $meta['badge'] ?: ($meta['is_featured'] ? hprt_t('prod.hot_badge') : '');
                    $bullets = array_slice($meta['highlights'] ?? [], 0, 5);
                    $card_title = $p->post_title;
                    if ($model !== '' && str_starts_with($card_title, $model)) {
                        $trimmed = ltrim(substr($card_title, strlen($model)), " \t–—-:");
                        if ($trimmed !== '') {
                            $card_title = $trimmed;
                        }
                    }
                ?>
                    <?php if ($current_term) : ?>
                    <div class="item hprt-prod-card hprt-prod-card-rich"
                         data-model="<?php echo esc_attr(strtolower($model)); ?>"
                         data-industries="<?php echo esc_attr(implode(',', $it['ind_slugs'])); ?>"
                         data-specs="<?php echo esc_attr($it['spec_blob']); ?>">
                        <?php if ($badge_text !== '') : ?>
                            <span class="hprt-prod-hot"><?php echo esc_html($badge_text); ?></span>
                        <?php endif; ?>
                        <div class="img">
                            <a href="<?php echo esc_url(get_permalink($p->ID)); ?>">
                                <?php if ($thumb) : ?>
                                    <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($p->post_title); ?>" title="<?php echo esc_attr($p->post_title); ?>" loading="lazy">
                                <?php else : ?>
                                    <span style="color:#999;font-weight:700;"><?php echo esc_html($model); ?></span>
                                <?php endif; ?>
                            </a>
                        </div>
                        <div class="hprt-prod-card-body">
                            <div>
                                <span class="hprt-prod-model-pill"><?php echo esc_html($model); ?></span>
                            </div>
                            <h3>
                                <a href="<?php echo esc_url(get_permalink($p->ID)); ?>"><?php echo esc_html($card_title); ?></a>
                            </h3>
                            <?php if (!empty($bullets)) : ?>
                                <ul class="hprt-prod-bullets">
                                    <?php foreach ($bullets as $bl) : ?>
                                        <li><?php echo esc_html($bl); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else : ?>
                                <p><?php echo esc_html($meta['short_tagline'] ?: $p->post_title); ?></p>
                            <?php endif; ?>
                            <a href="<?php echo esc_url(get_permalink($p->ID)); ?>" class="hprt-prod-detail-btn"><?php echo esc_html(hprt_t('common.view_detail')); ?></a>
                        </div>
                    </div>
                    <?php else : ?>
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
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if ($current_term) : ?></div><?php endif; ?>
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
                    <h3><?php echo esc_html(hprt_t('sol.quote_title', 'Gửi yêu cầu tư vấn & báo giá tại Việt Nam')); ?></h3>
                    <ul>
                        <li>
                            <span class="txt"><?php echo esc_html(hprt_t('contact.req_type')); ?>: <i class="uc-orange">*</i></span>
                            <select class="uc-select" name="topic">
                                <option value="Yêu cầu báo giá sản phẩm"><?php echo esc_html(hprt_t('contact.topic_quote', 'Yêu cầu báo giá sản phẩm')); ?></option>
                                <option value="Trở thành đại lý Multimex"><?php echo esc_html(hprt_t('contact.topic_dealer', 'Đăng ký đại lý phân phối')); ?></option>
                                <option value="Hỗ trợ kỹ thuật"><?php echo esc_html(hprt_t('contact.topic_support', 'Hỗ trợ kỹ thuật & Bảo hành')); ?></option>
                            </select>
                        </li>
                        <li>
                            <span class="txt"><?php echo esc_html(hprt_t('contact.branch')); ?>: <i class="uc-orange">*</i></span>
                            <select class="uc-select" name="branch">
                                <option value="Hà Nội"><?php echo esc_html(hprt_t('contact.branch_hn', 'Hà Nội – Lô 18 KĐT Định Công (0243.9949.888)')); ?></option>
                                <option value="Đà Nẵng"><?php echo esc_html(hprt_t('contact.branch_dn_opt', 'Đà Nẵng – 276/5 Hải Phòng')); ?></option>
                                <option value="TP. Hồ Chí Minh"><?php echo esc_html(hprt_t('contact.branch_hcm_opt', 'TP.HCM – 159/43/12 Bạch Đằng (0283.8826.668)')); ?></option>
                            </select>
                        </li>
                        <li>
                            <span class="txt"><?php echo esc_html(hprt_t('contact.fullname')); ?>: <i class="uc-orange">*</i></span>
                            <input class="uc-input" name="full_name" type="text" required placeholder="<?php echo esc_attr(hprt_t('contact.fullname_ph', 'Nhập họ tên của bạn')); ?>">
                        </li>
                        <li>
                            <span class="txt"><?php echo esc_html(hprt_t('contact.phone')); ?>: <i class="uc-orange">*</i></span>
                            <input class="uc-input" name="phone" type="tel" pattern="[0-9+\-\s\(\).]{8,15}" title="<?php echo esc_attr(hprt_t('contact.phone_title', 'Vui lòng nhập số điện thoại hợp lệ (8-15 chữ số)')); ?>" required placeholder="<?php echo esc_attr(hprt_t('contact.phone_ph', 'Số điện thoại liên hệ')); ?>">
                        </li>
                        <li>
                            <span class="txt"><?php echo esc_html(hprt_t('contact.email')); ?>:</span>
                            <input class="uc-input" name="email" type="email" placeholder="<?php echo esc_attr(hprt_t('contact.email_ph', 'Email công việc')); ?>">
                        </li>
                        <li>
                            <span class="txt"><?php echo esc_html(hprt_t('contact.company')); ?>:</span>
                            <input class="uc-input" name="company" type="text" placeholder="<?php echo esc_attr(hprt_t('contact.company_ph', 'Tên doanh nghiệp')); ?>">
                        </li>
                        <li>
                            <span class="txt"><?php echo esc_html(hprt_t('contact.message')); ?>: <i class="uc-orange">*</i></span>
                            <textarea class="uc-textarea" name="message" cols="30" rows="6" required placeholder="<?php echo esc_attr(hprt_t('contact.message_ph', 'Model quan tâm, số lượng và yêu cầu chi tiết...')); ?>"></textarea>
                        </li>
                        <li>
                            <span class="txt">&nbsp;</span>
                            <input type="submit" value="<?php echo esc_attr(hprt_t('contact.submit')); ?>" class="uc-btn orange">
                        </li>
                    </ul>
                    <div class="hprt-ajax-feedback"></div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
