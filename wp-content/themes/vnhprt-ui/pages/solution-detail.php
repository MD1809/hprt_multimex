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

<section class="container-fluid uc-contact-1">
    <div class="container">
        <div class="row">
            <div class="col-24 mail-box">
                <form class="hprt-ajax-quote-form" method="post">
                    <input type="hidden" name="action" value="hprt_submit_quote">
                    <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">
                    <input type="hidden" name="product_name" value="<?php echo esc_attr(get_the_title()); ?>">
                    <h3>Nhận tư vấn triển khai giải pháp từ Multimex</h3>
                    <ul>
                        <li><span class="txt">Họ và tên: <i class="uc-orange">*</i></span><input class="uc-input" name="full_name" type="text" required></li>
                        <li><span class="txt">Điện thoại: <i class="uc-orange">*</i></span><input class="uc-input" name="phone" type="text" required></li>
                        <li><span class="txt">Email:</span><input class="uc-input" name="email" type="email"></li>
                        <li><span class="txt">Chi nhánh:</span>
                            <select class="uc-select" name="branch">
                                <option value="Hà Nội">Hà Nội (0243.9949.888)</option>
                                <option value="Đà Nẵng">Đà Nẵng</option>
                                <option value="TP. Hồ Chí Minh">TP.HCM (0283.8826.668)</option>
                            </select>
                        </li>
                        <li><span class="txt">Nhu cầu chi tiết: <i class="uc-orange">*</i></span><textarea class="uc-textarea" name="message" rows="5" required></textarea></li>
                        <li><span class="txt">&nbsp;</span><input type="submit" value="Gửi yêu cầu" class="uc-btn orange"></li>
                    </ul>
                    <div class="hprt-ajax-feedback"></div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php endwhile;
get_footer();
