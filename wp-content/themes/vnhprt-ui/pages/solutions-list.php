<?php

get_header();
?>

<section class="container-fluid uc-solution-1 uc-bg hprt-solutions-intro">
    <div class="container">
        <div class="row">
            <div class="col-24">
                <div class="g-title">
                    <h2><?php echo esc_html(hprt_t('sol.title')); ?></h2>
                </div>
                <div class="con">
                    <?php echo esc_html(hprt_t('sol.intro')); ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid uc-solution-2 uc-bg">
    <div class="container">
        <div class="row list">
            <div class="col-24">
                <?php while (have_posts()) : the_post();
                    $thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
                ?>
                    <div class="item">
                        <div class="part1">
                            <div class="g-titleLine">
                                <a href="<?php the_permalink(); ?>"><b><?php the_title(); ?></b></a>
                            </div>
                            <?php if ($thumb) : ?>
                                <div class="img">
                                    <a href="<?php the_permalink(); ?>">
                                        <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="btns" role="button" tabindex="0" aria-expanded="false" aria-label="Xem tóm tắt giải pháp">
                            <img src="<?php echo esc_url(hprt_image_url('icons/add.png')); ?>" alt="+" class="icon1">
                            <img src="<?php echo esc_url(hprt_image_url('icons/close.png')); ?>" alt="×" class="icon2">
                        </div>
                        <div class="part2">
                            <p><?php echo esc_html(get_the_excerpt() ?: wp_trim_words(wp_strip_all_tags(get_the_content()), 45)); ?></p>
                            <p style="margin-top:12px;margin-bottom:0;text-align:right;">
                                <a href="<?php the_permalink(); ?>" class="hprt-sol-more-btn"><?php echo esc_html(hprt_t('common.view_solution')); ?> &rarr;</a>
                            </p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer();
