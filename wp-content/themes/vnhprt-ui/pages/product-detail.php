<?php

get_header();

while (have_posts()) : the_post();
    $meta = hprt_vn_get_product_meta(get_the_ID());
    $model = $meta['model_code'] ?: get_the_title();
    $overview_imgs = get_post_meta(get_the_ID(), '_hprt_overview_imgs', true);
    if (!is_array($overview_imgs)) {
        $overview_imgs = [];
    }

    $gallery_urls = [];
    if (has_post_thumbnail()) {
        $gallery_urls[] = get_the_post_thumbnail_url(get_the_ID(), 'large');
    }
    foreach ($meta['gallery_ids'] as $gid) {
        $u = wp_get_attachment_image_url($gid, 'large');
        if ($u && !in_array($u, $gallery_urls, true)) {
            $gallery_urls[] = $u;
        }
    }
?>

<section class="container-fluid uc-productDetail-1-filter uc-bg">
    <?php hprt_vn_breadcrumbs(); ?>
    <div class="container">
        <div class="row">
            <div class="col-24 filter">
                <div class="code"><?php echo esc_html($model); ?></div>
                <div class="operate">
                    <span class="item on" data-target="#sec-overview"><?php echo esc_html(hprt_t('prod.desc_tab')); ?></span>
                    <?php if (!empty($meta['specs'])) : ?>
                        <span class="item" data-target="#sec-specs"><?php echo esc_html(hprt_t('prod.specs_tab')); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($meta['downloads'])) : ?>
                        <span class="item" data-target="#sec-downloads"><?php echo esc_html(hprt_t('prod.download_tab')); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="uc-productDetail-1-filter-space"></div>

<div class="productDetail-bd">

    <div class="productDetail-bd-con" id="sec-overview">
        <section class="container-fluid uc-productDetail-1">
            <div class="container">
                <div class="row">

                    <div class="col-24 col-sm-12 d-sm-none">
                        <div class="swiper-container">
                            <div class="swiper-wrapper">
                                <?php foreach ($gallery_urls as $gurl) : ?>
                                    <div class="swiper-slide">
                                        <div class="img-box"><img src="<?php echo esc_url($gurl); ?>" alt="<?php echo esc_attr($model); ?>"></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="swiper-pagination"></div>
                            <div class="swiper-button-next swiper-button-white"></div>
                            <div class="swiper-button-prev swiper-button-white"></div>
                        </div>
                    </div>

                    <div class="col-24 col-sm-12">
                        <div class="intro">
                            <h1><?php the_title(); ?></h1>
                            <div class="con">
                                <?php if (!empty($meta['highlights'])) : ?>
                                    <?php foreach ($meta['highlights'] as $hl) : ?>
                                        <p>&bull; <?php echo esc_html($hl); ?></p>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <p>&bull; <?php echo esc_html($meta['short_tagline'] ?: get_the_excerpt()); ?></p>
                                <?php endif; ?>
                                <p>&bull; <?php echo esc_html(sprintf(hprt_t('prod.warranty_line', 'Phân phối chính hãng & bảo hành %d tháng bởi Multimex Việt Nam (HN • ĐN • TP.HCM).'), (int) $meta['warranty_months'])); ?></p>
                            </div>
                            <div class="operate">
                                <a href="#sec-inquiry" class="uc-btn orange"><?php echo esc_html(hprt_t('prod.request_quote')); ?></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-24 col-sm-12 d-none d-sm-block">
                        <div class="swiper-container">
                            <div class="swiper-wrapper">
                                <?php foreach ($gallery_urls as $gurl) : ?>
                                    <div class="swiper-slide">
                                        <div class="img-box"><img src="<?php echo esc_url($gurl); ?>" alt="<?php echo esc_attr($model); ?>"></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="swiper-pagination"></div>
                            <div class="swiper-button-next swiper-button-white"></div>
                            <div class="swiper-button-prev swiper-button-white"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php if (trim(get_the_content()) !== '' || !empty($overview_imgs)) : ?>
            <section class="container-fluid uc-productDetail-2">
                <div class="container">
                    <div class="row">
                        <div class="col-24">
                            <?php if (trim(get_the_content()) !== '') { the_content(); } ?>
                            <?php foreach ($overview_imgs as $oimg) : ?>
                                <p><img src="<?php echo esc_url($oimg); ?>" alt="<?php echo esc_attr($model); ?>" loading="lazy"></p>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </div>

    <?php if (!empty($meta['specs'])) : ?>
        <div class="productDetail-bd-con" id="sec-specs">
            <section class="container-fluid uc-productDetail-3">
                <div class="container">
                    <div class="row">
                        <div class="col-24">
                            <table>
                                <colgroup>
                                    <col style="width:220px;">
                                    <col style="width:240px;">
                                    <col>
                                </colgroup>
                                <tbody>
                                    <?php foreach ($meta['specs'] as $group) :
                                        $items = $group['items'] ?? [];
                                        $cnt = count($items);
                                        if ($cnt === 0) continue;
                                        foreach ($items as $idx => $row) : ?>
                                            <tr>
                                                <?php if ($idx === 0) : ?>
                                                    <td rowspan="<?php echo (int) $cnt; ?>" class="group-cell"><?php echo esc_html($group['group'] ?? 'Thông số'); ?></td>
                                                <?php endif; ?>
                                                <td><?php echo esc_html($row['label'] ?? ''); ?></td>
                                                <td><?php echo esc_html($row['value'] ?? ''); ?></td>
                                            </tr>
                                        <?php endforeach;
                                    endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    <?php endif; ?>

    <?php if (!empty($meta['downloads'])) : ?>
        <div class="productDetail-bd-con" id="sec-downloads">
            <section class="container-fluid uc-productDetail-4">
                <div class="container">
                    <div class="row">
                        <div class="col-24">
                            <div class="title">
                                <img src="<?php echo esc_url(hprt_image_url('icons/download.png')); ?>" alt="Download">
                                <div class="con">
                                    <h3><?php echo esc_html(hprt_t('prod.dl_heading', 'Trình điều khiển & Tài liệu')); ?></h3>
                                    <p><?php echo esc_html(sprintf(hprt_t('prod.dl_sub', 'Tải Driver, SDK, Manual và phần mềm thiết kế tem mới nhất cho %s'), $model)); ?></p>
                                </div>
                            </div>
                        </div>
                        <?php foreach ($meta['downloads'] as $dl) : ?>
                            <div class="col-8 item">
                                <a href="<?php echo esc_url($dl['url'] ?? '#'); ?>" target="_blank" rel="noopener" class="link hprt-track-dl" data-post-id="<?php echo esc_attr((string) get_the_ID()); ?>" data-dl-type="<?php echo esc_attr($dl['type'] ?? 'Tải xuống'); ?>">
                                    <img style="height:auto;" src="<?php echo esc_url(hprt_image_url('icons/download.png')); ?>" alt="<?php echo esc_attr($dl['type'] ?? 'File'); ?>">
                                    <?php echo esc_html($dl['type'] ?? 'Tải xuống'); ?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        </div>
    <?php endif; ?>
</div>

<section class="container-fluid uc-contact-1" id="sec-inquiry">
    <div class="container">
        <div class="row">
            <div class="col-24 col-sm-24 mail-box">
                <form class="hprt-ajax-quote-form" method="post">
                    <input type="hidden" name="action" value="hprt_submit_quote">
                    <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">
                    <h3><?php echo esc_html(hprt_t('prod.request_quote')); ?>: <?php echo esc_html($model); ?></h3>
                    <ul>
                        <li>
                            <span class="txt"><?php echo esc_html(hprt_t('contact.product')); ?>:</span>
                            <input class="uc-input" name="product_name" type="text" value="<?php echo esc_attr(get_the_title()); ?>">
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
                            <input class="uc-input" name="company" type="text">
                        </li>
                        <li>
                            <span class="txt"><?php echo esc_html(hprt_t('contact.message')); ?>: <i class="uc-orange">*</i></span>
                            <textarea class="uc-textarea" name="message" cols="30" rows="6" required placeholder="<?php echo esc_attr(hprt_t('contact.message_ph', 'Số lượng dự kiến, nhu cầu tư vấn...')); ?>"></textarea>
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

<?php endwhile;
get_footer();
