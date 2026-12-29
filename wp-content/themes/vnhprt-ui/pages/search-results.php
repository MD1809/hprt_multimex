<?php

get_header();
?>
<?php hprt_vn_breadcrumbs(); ?>
<section class="container-fluid uc-product uc-bg" style="min-height:420px;">
    <div class="container">
        <div class="row">
            <div class="col-24 g-titleLine">
                <h2><?php echo esc_html(hprt_t('search.results_for')); ?> &ldquo;<?php echo esc_html(get_search_query()); ?>&rdquo;</h2>
            </div>
        </div>
        <div class="row box box1">
            <?php if (have_posts()) : while (have_posts()) : the_post();
                $is_prod = get_post_type() === 'hprt_product';
                $model = $is_prod ? (get_post_meta(get_the_ID(), '_hprt_model_code', true) ?: get_the_title()) : get_the_title();
                $thumb = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
            ?>
                <div class="col-12 col-sm-6 col-md-4 item">
                    <div class="img">
                        <a href="<?php the_permalink(); ?>">
                            <?php if ($thumb) : ?>
                                <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>">
                            <?php else : ?>
                                <span style="color:#f36f2f;font-weight:700;"><?php echo esc_html($model); ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                    <h3><a href="<?php the_permalink(); ?>"><?php echo esc_html($model); ?></a></h3>
                    <p><?php echo esc_html($is_prod ? (get_post_meta(get_the_ID(), '_hprt_tagline', true) ?: get_the_title()) : wp_trim_words(get_the_excerpt(), 16)); ?></p>
                </div>
            <?php endwhile; else : ?>
                <div class="col-24"><p><?php echo esc_html(hprt_t('search.empty')); ?> <a href="<?php echo esc_url(get_post_type_archive_link('hprt_product')); ?>" style="color:#f36f2f;"><?php echo esc_html(hprt_t('search.view_all_prod')); ?> &rarr;</a></p></div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php get_footer();
