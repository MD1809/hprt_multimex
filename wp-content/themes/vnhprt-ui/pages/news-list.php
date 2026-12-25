<?php

get_header();
$news_imgs = [
    hprt_image_url('news/news-1.png'),
    hprt_image_url('news/news-2.jpg'),
    hprt_image_url('news/news-3.png'),
];
$idx = 0;
?>
<?php hprt_vn_breadcrumbs(); ?>

<section class="container-fluid uc-index-3 uc-bg" style="padding: 48px 0;">
    <div class="container">
        <div class="row">
            <div class="col-24 g-title">
                <h2>Tin tức, Dự án &amp; Hoạt động tại Việt Nam</h2>
                <p>Cập nhật sản phẩm HPRT mới, case study triển khai của Multimex và hướng dẫn kỹ thuật.</p>
            </div>
        </div>
        <div class="row list">
            <?php if (have_posts()) : while (have_posts()) : the_post();
                $img_src = get_the_post_thumbnail_url(get_the_ID(), 'medium_large') ?: ($news_imgs[$idx % 3]);
                $idx++;
            ?>
                <div class="col-24 col-sm-8 item animate" style="opacity:1;">
                    <div class="img">
                        <a href="<?php the_permalink(); ?>">
                            <img src="<?php echo esc_url($img_src); ?>" alt="<?php the_title_attribute(); ?>" class="cover" style="height:210px;">
                        </a>
                    </div>
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <p style="font-size:14px;color:#666;margin-top:8px;"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>
                </div>
            <?php endwhile; endif; ?>
        </div>
    </div>
</section>

<?php get_footer();
