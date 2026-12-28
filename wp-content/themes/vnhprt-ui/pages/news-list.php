<?php

get_header();
$news_imgs = [
    hprt_image_url('news/news-1.png'),
    hprt_image_url('news/news-2.jpg'),
    hprt_image_url('news/news-3.png'),
];
$idx = 0;
$current_cat_id = is_category() ? (int) get_queried_object_id() : 0;
$cats = get_categories([
    'taxonomy'   => 'category',
    'hide_empty' => false,
    'exclude'    => [1],
]);
$page_heading = $current_cat_id ? single_cat_title('', false) : 'Tin tức &amp; Sự kiện';
?>
<?php hprt_vn_breadcrumbs(); ?>

<section class="container-fluid uc-index-3 uc-bg" style="padding: 48px 0;">
    <div class="container">
        <div class="row">
            <div class="col-24 g-title">
                <h2><?php echo $current_cat_id ? esc_html($page_heading) : 'Tin tức &amp; Sự kiện'; ?></h2>
                <p>Cập nhật tin tức sản phẩm HPRT mới, sự kiện triển lãm, hướng dẫn kỹ thuật và bài viết nổi bật.</p>
            </div>
        </div>

        <div class="hprt-news-tabs">
            <a href="<?php echo esc_url(home_url('/tin-tuc/')); ?>" class="hprt-news-tab <?php echo $current_cat_id === 0 ? 'is-active' : ''; ?>">Tất cả</a>
            <?php if (!is_wp_error($cats) && !empty($cats)) : ?>
                <?php foreach ($cats as $cat) : ?>
                    <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>" class="hprt-news-tab <?php echo $current_cat_id === (int) $cat->term_id ? 'is-active' : ''; ?>">
                        <?php echo esc_html($cat->name); ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="row list">
            <?php if (have_posts()) : while (have_posts()) : the_post();
                $img_src   = get_the_post_thumbnail_url(get_the_ID(), 'medium_large') ?: ($news_imgs[$idx % 3]);
                $post_cats = get_the_category();
                $cat_name  = (!empty($post_cats) && $post_cats[0]->term_id !== 1) ? $post_cats[0]->name : 'Tin tức';
                $idx++;
            ?>
                <div class="col-24 col-sm-8 item animate hprt-news-card" style="opacity:1;">
                    <div class="img">
                        <a href="<?php the_permalink(); ?>">
                            <img src="<?php echo esc_url($img_src); ?>" alt="<?php the_title_attribute(); ?>" class="cover" style="height:210px;">
                        </a>
                    </div>
                    <div class="hprt-news-meta">
                        <span class="hprt-news-badge"><?php echo esc_html($cat_name); ?></span>
                        <span class="hprt-news-date"><?php echo esc_html(get_the_date('d/m/Y')); ?></span>
                    </div>
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <p style="font-size:14px;color:#666;margin-top:8px;"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>
                </div>
            <?php endwhile; ?>
            <?php else : ?>
                <div class="col-24" style="text-align:center;padding:48px 15px;color:#666;">
                    <p style="font-size:16px;">Chưa có bài viết nào trong chuyên mục này.</p>
                </div>
            <?php endif; ?>
        </div>

        <?php
        $pagination = paginate_links([
            'prev_text' => '&lsaquo; Trước',
            'next_text' => 'Sau &rsaquo;',
            'type'      => 'list',
        ]);
        if ($pagination) :
        ?>
            <div class="hprt-news-pagination">
                <?php echo $pagination; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer();
