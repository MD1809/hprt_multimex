<?php
/**
 * Template Name: Giới thiệu HPRT & Multimex Việt Nam
 */
get_header();
$company = function_exists('hprt_vn_company_info') ? hprt_vn_company_info() : [];
?>
<?php hprt_vn_breadcrumbs(); ?>

<section class="container-fluid uc-about-1">
    <div class="container">
        <div class="row">
            <div class="col-24">
                <div class="g-title">
                    <h2>Về HPRT &amp; Multimex Việt Nam</h2>
                    <p>Thương hiệu thiết bị in ấn toàn cầu &ndash; Phân phối &amp; Bảo hành chính hãng tại Việt Nam</p>
                </div>
                <div class="con" style="font-size:15px;line-height:1.85;color:#444;">
                    <p><strong>HPRT</strong> là nhà sản xuất hàng đầu thế giới chuyên sâu về nghiên cứu (R&amp;D), chế tạo và cung ứng các thiết bị in nhiệt POS, máy in tem nhãn mã vạch, máy in di động, máy quét mã vạch, thiết bị kiểm kho PDA và hệ thống in ấn công nghiệp. Với năng lực tự chủ công nghệ lõi và sự hiện diện tại hơn 80 quốc gia, HPRT mang đến hệ sinh thái thiết bị bền bỉ, đồng bộ từ đầu in nhiệt đến máy hoàn chỉnh.</p>
                    <br>
                    <p>Tại Việt Nam, website <strong>Hprt.com.vn</strong> được vận hành bởi <strong><?php echo esc_html($company['company_name'] ?? 'Công Ty TNHH Thương Mại Và Dịch Vụ Tổng Hợp Multimex Việt Nam'); ?></strong> (MST: <strong><?php echo esc_html($company['mst'] ?? '0107267493'); ?></strong>) với vai trò đại lý/nhà phân phối chính thức, đảm bảo đầy đủ chứng từ CO/CQ, bảo hành 3 miền (Hà Nội, Đà Nẵng, TP.HCM) và hỗ trợ kỹ thuật chuyên sâu cho doanh nghiệp &amp; đại lý trên toàn quốc.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid uc-index-4 uc-bg">
    <div class="container">
        <div class="row">
            <div class="col-24 g-title">
                <h2>Năng lực HPRT &amp; Hệ thống Multimex</h2>
                <p>Tương lai của bạn, bản in chuyên nghiệp</p>
            </div>
        </div>
        <div class="row list">
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_1-img74-2-1.jpg')); ?>" alt="" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="56">56</span><sup>+</sup></h3>
                <div class="info">56+ dây chuyền sản xuất cơ chế máy in và thiết bị in ấn.</div>
            </div>
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_2-img74-2-2.jpg')); ?>" alt="" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="700">700</span><sup>+</sup></h3>
                <div class="info">Hơn 700 bằng sáng chế công nghệ in ấn &amp; mã vạch.</div>
            </div>
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_3-img74-2-3.jpg')); ?>" alt="" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="2000">2000</span><sup>+</sup></h3>
                <div class="info">Gần 2.000 nhân sự, gồm hơn 600 kỹ sư R&amp;D.</div>
            </div>
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_4-img74-2-4.jpg')); ?>" alt="" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="3">3</span><sup> Miền</sup></h3>
                <div class="info">Hệ thống Multimex Việt Nam tại Hà Nội, Đà Nẵng và TP. Hồ Chí Minh.</div>
            </div>
        </div>
    </div>
</section>

<?php get_footer();
