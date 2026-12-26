<?php

get_header();
$news_posts = get_posts([
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 3,
    'orderby'        => 'date',
    'order'          => 'DESC',
]);
$featured_articles = get_posts([
    'post_type'      => ['post', 'hprt_solution'],
    'post_status'    => 'publish',
    'posts_per_page' => 10,
    'post__not_in'   => [1],
    'orderby'        => 'date',
    'order'          => 'DESC',
]);
$news_imgs = [
    hprt_image_url('news/news-1.png'),
    hprt_image_url('news/news-2.jpg'),
    hprt_image_url('news/news-3.png'),
];
?>

<div class="Home-banner-top">
    <?php
    $banners     = function_exists('hprt_vn_get_banners') ? hprt_vn_get_banners() : [];
    $home_pc     = !empty($banners['home_pc']) ? $banners['home_pc'] : hprt_image_url('banners/pc-moved-to-haningroup.jpg');
    $home_mobile = !empty($banners['home_mobile']) ? $banners['home_mobile'] : hprt_image_url('banners/m-moved-to-haningroup.jpg');
    $home_link   = !empty($banners['home_link']) ? $banners['home_link'] : get_post_type_archive_link('hprt_product');
    ?>
    <section class="home-banner-single">
        <a class="banner-link" href="<?php echo esc_url($home_link); ?>">
            <picture>
                <source media="(max-width: 767px)" srcset="<?php echo esc_url($home_mobile); ?>">
                <img src="<?php echo esc_url($home_pc); ?>" alt="HPRT Việt Nam – Giải pháp in ấn thông minh & thiết bị mã vạch" fetchpriority="high">
            </picture>
        </a>
    </section>
</div>

<section class="container-fluid uc-index-3 uc-bg" style="padding-top: 56px;">
    <div class="container">
        <div class="row">
            <div class="col-24 g-title">
                <h2>Gặp HPRT tại Việt Nam &amp; Triển lãm toàn cầu</h2>
                <p>Khám phá các dòng máy in mới, dự án triển khai cùng Multimex và sự kiện nổi bật của HPRT.</p>
            </div>
        </div>

        <div class="row list">
            <?php foreach ($news_posts as $idx => $np) :
                $img_src = get_the_post_thumbnail_url($np->ID, 'medium_large') ?: ($news_imgs[$idx] ?? $news_imgs[0]);
            ?>
                <div class="col-24 col-sm-8 item animate">
                    <div class="img">
                        <a href="<?php echo esc_url(get_permalink($np->ID)); ?>">
                            <img src="<?php echo esc_url($img_src); ?>" alt="<?php echo esc_attr($np->post_title); ?>" class="cover" style="height: 210px;">
                        </a>
                    </div>
                    <h3><a href="<?php echo esc_url(get_permalink($np->ID)); ?>"><?php echo esc_html($np->post_title); ?></a></h3>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="row list2 d-none d-sm-flex" style="width:100%;">
            <div class="col-24 col-sm-24 box">
                <div class="g-titleLine">Tin tức &amp; Giải pháp<a href="<?php echo esc_url(home_url('/tin-tuc/')); ?>" class="more">THÊM+</a></div>
                <div class="hprt-home-articles-grid">
                    <?php foreach ($featured_articles as $fa) : ?>
                        <div class="con">
                            <a href="<?php echo esc_url(get_permalink($fa->ID)); ?>">
                                <h4 title="<?php echo esc_attr($fa->post_title); ?>">
                                    <?php echo esc_html($fa->post_title); ?>
                                </h4>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid uc-index-4">
    <div class="container">
        <div class="row">
            <div class="col-24 g-title">
                <h2>Tại sao chọn HPRT Việt Nam</h2>
                <p>Tương lai của bạn, bản in chuyên nghiệp cùng Multimex</p>
            </div>
        </div>
        <div class="row list">
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_1-img74-2-1.jpg')); ?>" alt="Dây chuyền sản xuất HPRT" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="56">56</span><sup>+</sup></h3>
                <div class="info">56+ dây chuyền sản xuất cơ chế máy in và thiết bị in ấn hiện đại.</div>
            </div>
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_2-img74-2-2.jpg')); ?>" alt="Bằng sáng chế HPRT" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="700">700</span><sup>+</sup></h3>
                <div class="info">Hơn 700 bằng sáng chế công nghệ in nhiệt &amp; mã vạch được cấp phép.</div>
            </div>
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_3-img74-2-3.jpg')); ?>" alt="Đội ngũ R&D HPRT" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="2000">2000</span><sup>+</sup></h3>
                <div class="info">Gần 2.000 nhân sự toàn cầu, hơn 600 kỹ sư R&amp;D phần cứng &amp; SDK.</div>
            </div>
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_4-img74-2-4.jpg')); ?>" alt="Hệ thống phân phối Multimex" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="80">80</span><sup>+</sup></h3>
                <div class="info">Hiện diện tại 80+ quốc gia; tại Việt Nam phân phối &amp; bảo hành chính hãng bởi Multimex (HN, ĐN, TP.HCM).</div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
