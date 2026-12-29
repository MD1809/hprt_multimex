<?php

get_header();
while (have_posts()) : the_post();
    $post_id   = get_the_ID();
    $post_cats = get_the_category($post_id);
    $cat_links = [];
    $cat_ids   = [];
    foreach ($post_cats as $c) {
        if ((int) $c->term_id === 1) {
            continue;
        }
        $cat_ids[]   = (int) $c->term_id;
        $cat_links[] = '<a href="' . esc_url(get_category_link($c->term_id)) . '" class="hprt-news-badge">' . esc_html($c->name) . '</a>';
    }
    $thumb_url = get_the_post_thumbnail_url($post_id, 'large');
?>
<?php hprt_vn_breadcrumbs(); ?>
<section class="container-fluid" style="padding:40px 0 60px;">
    <div class="container">
        <div class="row">
            <div class="col-24" style="max-width:920px;margin:0 auto;">
                <div class="hprt-news-detail-meta">
                    <?php if (!empty($cat_links)) : ?>
                        <?php echo implode(' ', $cat_links); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <?php endif; ?>
                    <span style="color:#888;font-size:13px;"><?php echo esc_html(hprt_t('common.published_at')); ?>: <?php echo esc_html(get_the_date('d/m/Y')); ?></span>
                </div>
                <h1 style="font-size:28px;color:#222;margin:12px 0 20px;line-height:1.35;"><?php the_title(); ?></h1>
                <?php if ($thumb_url) : ?>
                    <div style="margin-bottom:24px;border-radius:8px;overflow:hidden;">
                        <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php the_title_attribute(); ?>" style="width:100%;max-height:460px;object-fit:cover;">
                    </div>
                <?php endif; ?>
                <div class="hprt-news-content" style="font-size:15px;line-height:1.85;color:#333;">
                    <?php the_content(); ?>
                </div>

                <div style="margin-top:36px;padding-top:24px;border-top:1px solid #eee;">
                    <a href="<?php echo esc_url(hprt_url('/tin-tuc/')); ?>" class="hprt-btn-outline">&larr; <?php echo esc_html(hprt_t('news.back')); ?></a>
                </div>
            </div>
        </div>

        <?php
        $related = new WP_Query([
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => 3,
            'post__not_in'   => [$post_id],
            'category__in'   => !empty($cat_ids) ? $cat_ids : [],
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);
        if (!$related->have_posts() && !empty($cat_ids)) {
            $related = new WP_Query([
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'posts_per_page' => 3,
                'post__not_in'   => [$post_id],
                'orderby'        => 'date',
                'order'          => 'DESC',
            ]);
        }
        if ($related->have_posts()) :
            $fallback_imgs = [
                hprt_image_url('news/news-1.png'),
                hprt_image_url('news/news-2.jpg'),
                hprt_image_url('news/news-3.png'),
            ];
            $r_idx = 0;
        ?>
            <div class="row" style="margin-top:48px;">
                <div class="col-24" style="max-width:920px;margin:0 auto;">
                    <h3 style="font-size:20px;font-weight:700;color:#222;margin-bottom:20px;"><?php echo esc_html(hprt_t('news.related')); ?></h3>
                    <div class="row">
                        <?php while ($related->have_posts()) : $related->the_post();
                            $r_img = get_the_post_thumbnail_url(get_the_ID(), 'medium_large') ?: $fallback_imgs[$r_idx % 3];
                            $r_idx++;
                        ?>
                            <div class="col-24 col-sm-8" style="margin-bottom:20px;">
                                <a href="<?php the_permalink(); ?>" style="display:block;border-radius:6px;overflow:hidden;margin-bottom:10px;">
                                    <img src="<?php echo esc_url($r_img); ?>" alt="<?php the_title_attribute(); ?>" style="width:100%;height:150px;object-fit:cover;">
                                </a>
                                <div style="font-size:12px;color:#888;margin-bottom:4px;"><?php echo esc_html(get_the_date('d/m/Y')); ?></div>
                                <a href="<?php the_permalink(); ?>" style="font-size:15px;font-weight:600;color:#222;line-height:1.4;display:block;"><?php the_title(); ?></a>
                            </div>
                        <?php endwhile; wp_reset_postdata(); ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endwhile;
get_footer();
