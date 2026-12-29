<?php

get_header();
while (have_posts()) : the_post();
?>
<?php hprt_vn_breadcrumbs(); ?>
<section class="container-fluid uc-solution-1 uc-bg">
    <div class="container">
        <div class="row">
            <div class="col-24">
                <div class="g-title">
                    <h2><?php the_title(); ?></h2>
                </div>
                <div class="con" style="font-size:15px;line-height:1.8;">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$ind_terms = get_the_terms(get_the_ID(), 'hprt_industry');
$sol_prods = [];
if ($ind_terms && !is_wp_error($ind_terms)) {
    $sol_prods = get_posts([
        'post_type'      => 'hprt_product',
        'post_status'    => 'publish',
        'posts_per_page' => 12,
        'tax_query'      => [[
            'taxonomy' => 'hprt_industry',
            'field'    => 'term_id',
            'terms'    => wp_list_pluck($ind_terms, 'term_id'),
        ]],
    ]);
}
if (!empty($sol_prods)) : ?>
<section class="container-fluid uc-product uc-bg hprt-sol-prods-sec">
    <div class="container">
        <div class="g-titleLine"><?php echo esc_html(hprt_t('sol.related_products')); ?></div>
        <div class="hprt-cat-cards-grid" style="margin-top:18px;">
            <?php foreach ($sol_prods as $sp) :
                $sp_meta  = function_exists('hprt_vn_get_product_meta') ? hprt_vn_get_product_meta($sp->ID) : [];
                $sp_model = !empty($sp_meta['model_code']) ? $sp_meta['model_code'] : $sp->post_title;
                $sp_thumb = get_the_post_thumbnail_url($sp->ID, 'medium_large');
                $sp_bullets = array_slice($sp_meta['highlights'] ?? [], 0, 3);
            ?>
                <div class="item hprt-prod-card-rich">
                    <div class="img">
                        <a href="<?php echo esc_url(get_permalink($sp->ID)); ?>">
                            <?php if ($sp_thumb) : ?>
                                <img src="<?php echo esc_url($sp_thumb); ?>" alt="<?php echo esc_attr($sp->post_title); ?>" loading="lazy">
                            <?php else : ?>
                                <span style="color:#999;font-weight:700;"><?php echo esc_html($sp_model); ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                    <div class="hprt-prod-card-body">
                        <div><span class="hprt-prod-model-pill"><?php echo esc_html($sp_model); ?></span></div>
                        <h3><a href="<?php echo esc_url(get_permalink($sp->ID)); ?>"><?php echo esc_html($sp->post_title); ?></a></h3>
                        <?php if (!empty($sp_bullets)) : ?>
                            <ul class="hprt-prod-bullets">
                                <?php foreach ($sp_bullets as $bl) : ?>
                                    <li><?php echo esc_html($bl); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php elseif (!empty($sp_meta['short_tagline'])) : ?>
                            <p style="font-size:13.5px;color:#4b5563;margin:0 0 16px;flex:1;"><?php echo esc_html($sp_meta['short_tagline']); ?></p>
                        <?php endif; ?>
                        <a href="<?php echo esc_url(get_permalink($sp->ID)); ?>" class="hprt-prod-detail-btn"><?php echo esc_html(hprt_t('common.view_detail')); ?></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="container-fluid uc-contact-1">
    <div class="container">
        <div class="row">
            <div class="col-24 mail-box">
                <form class="hprt-ajax-quote-form" method="post">
                    <input type="hidden" name="action" value="hprt_submit_quote">
                    <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">
                    <input type="hidden" name="product_name" value="<?php echo esc_attr(get_the_title()); ?>">
                    <h3><?php echo esc_html(hprt_t('sol.quote_title', 'Nhận tư vấn triển khai giải pháp từ Multimex')); ?></h3>
                    <ul>
                        <li><span class="txt"><?php echo esc_html(hprt_t('contact.fullname')); ?>: <i class="uc-orange">*</i></span><input class="uc-input" name="full_name" type="text" required></li>
                        <li><span class="txt"><?php echo esc_html(hprt_t('contact.phone')); ?>: <i class="uc-orange">*</i></span><input class="uc-input" name="phone" type="tel" pattern="[0-9+\-\s\(\).]{8,15}" title="<?php echo esc_attr(hprt_t('contact.phone_title', 'Vui lòng nhập số điện thoại hợp lệ (8-15 chữ số)')); ?>" required></li>
                        <li><span class="txt"><?php echo esc_html(hprt_t('contact.email')); ?>:</span><input class="uc-input" name="email" type="email"></li>
                        <li><span class="txt"><?php echo esc_html(hprt_t('contact.branch')); ?>:</span>
                            <select class="uc-select" name="branch">
                                <option value="Hà Nội"><?php echo esc_html(hprt_t('contact.branch_hn', 'Hà Nội (0243.9949.888)')); ?></option>
                                <option value="Đà Nẵng"><?php echo esc_html(hprt_t('contact.branch_dn_opt', 'Đà Nẵng')); ?></option>
                                <option value="TP. Hồ Chí Minh"><?php echo esc_html(hprt_t('contact.branch_hcm_opt', 'TP.HCM (0283.8826.668)')); ?></option>
                            </select>
                        </li>
                        <li><span class="txt"><?php echo esc_html(hprt_t('contact.message')); ?>: <i class="uc-orange">*</i></span><textarea class="uc-textarea" name="message" rows="5" required></textarea></li>
                        <li><span class="txt">&nbsp;</span><input type="submit" value="<?php echo esc_attr(hprt_t('contact.submit')); ?>" class="uc-btn orange"></li>
                    </ul>
                    <div class="hprt-ajax-feedback"></div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php endwhile;
get_footer();
