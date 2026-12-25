<?php

get_header();
$categories = hprt_vn_get_categories();
$current_term = is_tax('hprt_category') ? get_queried_object() : null;
?>

<?php hprt_vn_breadcrumbs(); ?>

<section class="container-fluid uc-product uc-bg">
    <div class="container" id="productlist">
        <div class="row filter-box">
            <div class="col-24 col-sm-4">
                <b>Sản phẩm</b>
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

        <?php
        $display_cats = $current_term ? [$current_term] : $categories;
        foreach ($display_cats as $cat) :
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
        ?>
            <div class="row box box1">
                <div class="col-24 g-titleLine"><h2><?php echo esc_html($cat->name); ?></h2></div>
                <?php foreach ($prods as $p) :
                    $meta = hprt_vn_get_product_meta($p->ID);
                    $model = $meta['model_code'] ?: $p->post_title;
                    $thumb = get_the_post_thumbnail_url($p->ID, 'medium_large');
                ?>
                    <div class="col-12 col-sm-6 col-md-4 item">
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
