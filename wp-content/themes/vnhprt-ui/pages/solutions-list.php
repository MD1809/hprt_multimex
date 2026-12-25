<?php

get_header();
?>
<?php hprt_vn_breadcrumbs(); ?>

<section class="container-fluid uc-solution-1 uc-bg">
    <div class="container">
        <div class="row">
            <div class="col-24">
                <div class="g-title">
                    <h2>Giải pháp in ấn &amp; mã vạch HPRT tại Việt Nam</h2>
                </div>
                <div class="con">
                    HPRT và Multimex Việt Nam cung cấp giải pháp tổng thể từ máy in hóa đơn POS, máy in mã vạch/tem nhãn, máy in di động đến thiết bị kiểm kho PDA và hệ thống in công nghiệp cho doanh nghiệp Bán lẻ, F&amp;B, Kho vận – Logistics, Y tế và Sản xuất tại Việt Nam.
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid uc-solution-2 uc-bg">
    <div class="container">
        <div class="row list">
            <div class="col-24">
                <?php while (have_posts()) : the_post(); ?>
                    <div class="item on">
                        <div class="part1">
                            <div class="g-titleLine">
                                <a href="<?php the_permalink(); ?>"><b><?php the_title(); ?></b></a>
                            </div>
                        </div>
                        <div class="btns">
                            <img src="<?php echo esc_url(hprt_image_url('icons/add.png')); ?>" alt="" class="icon1">
                            <img src="<?php echo esc_url(hprt_image_url('icons/close.png')); ?>" alt="" class="icon2">
                        </div>
                        <div class="part2" style="display:block;">
                            <p><?php echo esc_html(get_the_excerpt() ?: wp_trim_words(get_the_content(), 40)); ?></p>
                            <p style="margin-top:10px;"><a href="<?php the_permalink(); ?>" class="uc-btn orange" style="display:inline-block;padding:8px 18px;">Xem chi tiết giải pháp</a></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer();
