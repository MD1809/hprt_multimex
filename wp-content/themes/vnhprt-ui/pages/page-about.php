<?php
/**
 * Template Name: Về chúng tôi (Giới thiệu HPRT Việt Nam)
 */
get_header();
$company    = function_exists('hprt_vn_company_info') ? hprt_vn_company_info() : [];
$banner_img = hprt_image_url('banners/pc-moved-to-haningroup.jpg');
?>
<?php hprt_vn_breadcrumbs(); ?>

<div class="g-bannerBoxLink" style="background-image: url('<?php echo esc_url($banner_img); ?>'); background-size: cover; background-position: center;">
    <div class="menu">
        <a href="javascript:void(0)" class="on">Về chúng tôi</a>
        <a href="<?php echo esc_url(home_url('/tin-tuc/')); ?>">Tin tức &amp; Sự kiện</a>
        <a href="<?php echo esc_url(home_url('/category/su-kien-trien-lam/')); ?>">Sự kiện &amp; Triển lãm</a>
        <a href="<?php echo esc_url(home_url('/category/blog-huong-dan/')); ?>">Blog &amp; Hướng dẫn</a>
        <a href="<?php echo esc_url(home_url('/category/bai-viet-noi-bat/')); ?>">Bài viết nổi bật</a>
        <a href="<?php echo esc_url(home_url('/thu-vien/')); ?>">Thư viện ảnh &amp; Video</a>
        <a href="https://www.youtube.com/channel/UC8Bb4ybZVKUwrX5OfGDbcDg/videos" target="_blank" rel="noopener">Video</a>
    </div>
</div>

<section class="container-fluid uc-about-1">
    <div class="container">
        <div class="row">
            <div class="col-24 uc-pb20">
                <img src="<?php echo esc_url(hprt_image_url('logo.png')); ?>" alt="HPRT" class="logo">
            </div>
        </div>
        <div class="row">
            <div class="col-24">
                <div class="g-title">
                    <h2>CHÚNG TÔI LÀ AI</h2>
                </div>
            </div>
            <div class="col-24 intro">
                <p>
                    <strong>HPRT</strong> là thương hiệu toàn cầu trực thuộc Xiamen Hanin Co., Ltd. Được thành lập từ năm 2012, Hanin là doanh nghiệp công nghệ cao cấp quốc gia và nhà cung cấp thiết bị in ấn hàng đầu thế giới, mang đến các giải pháp in ấn chuyên nghiệp, đồng bộ cho nhiều ngành nghề. Với công nghệ lõi tự chủ và sự hiện diện tại hơn 80 quốc gia và vùng lãnh thổ, HPRT hỗ trợ doanh nghiệp kết nối IoT và tự động hóa thông minh.<br><br>
                    Hệ sinh thái sản phẩm của HPRT bao phủ toàn diện công nghệ in ấn: từ cơ chế đầu in nhiệt đến máy in hoàn chỉnh, từ in 2D đến in 3D, từ thiết bị truyền thống đến các giải pháp thông minh kết nối mạng. Các dòng sản phẩm đáp ứng linh hoạt từ quy mô công nghiệp đến di động, thương mại đến tiêu dùng, in đơn sắc đến in màu, tối ưu toàn bộ quy trình từ thu thập dữ liệu đến xuất bản in.<br><br>
                    Những nỗ lực đổi mới sáng tạo đã giúp HPRT đạt nhiều giải thưởng uy tín quốc tế như <em>Red Dot: Best of the Best Design Award</em>, Giải thưởng Sáng chế Trung Quốc và tham gia xây dựng nhiều tiêu chuẩn kỹ thuật của ngành in ấn toàn cầu, đồng thời vận hành nhà máy đạt chứng nhận Nhà máy Xanh hướng tới phát triển bền vững.<br><br>
                    Tại Việt Nam, hệ thống phân phối và bảo hành chính hãng được vận hành bởi <strong><?php echo esc_html($company['company_name'] ?? 'Công Ty TNHH Thương Mại Và Dịch Vụ Tổng Hợp Multimex Việt Nam'); ?></strong> (MST: <strong><?php echo esc_html($company['mst'] ?? '0107267493'); ?></strong>), đảm bảo đầy đủ chứng từ CO/CQ, bảo hành 3 miền (Hà Nội, Đà Nẵng, TP.HCM) và hỗ trợ kỹ thuật chuyên sâu cho doanh nghiệp &amp; đại lý trên toàn quốc.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid uc-about-7">
    <div class="container">
        <div class="row">
            <div class="col-24 g-title">
                <h2>Video</h2>
                <p>Xem video để tìm hiểu thêm về HPRT</p>
            </div>
        </div>
        <div class="row">
            <div class="col-24 hprt-about-video-wrap">
                <iframe width="1200" height="600" src="https://www.youtube.com/embed/f6ulUEN21vQ" title="Giới thiệu HPRT - Xiamen Hanin Electronic Technology Co., Ltd." frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid uc-index-4 uc-bg">
    <div class="container">
        <div class="row">
            <div class="col-24 g-title">
                <h2>TẠI SAO CHỌN HPRT</h2>
                <p>In ấn dễ dàng hơn, cuộc sống tốt đẹp hơn</p>
            </div>
        </div>
        <div class="row list">
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_1-img74-2-1.jpg')); ?>" alt="Dây chuyền sản xuất HPRT" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="56">56</span><sup>+</sup></h3>
                <div class="info">56+ dây chuyền sản xuất cơ chế máy in và thiết bị in ấn.</div>
            </div>
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_2-img74-2-2.jpg')); ?>" alt="Bằng sáng chế HPRT" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="700">700</span><sup>+</sup></h3>
                <div class="info">Sở hữu hơn 700 bằng sáng chế công nghệ in ấn &amp; mã vạch.</div>
            </div>
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_3-img74-2-3.jpg')); ?>" alt="Đội ngũ R&D HPRT" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="2000">2000</span><sup>+</sup></h3>
                <div class="info">Gần 2.000 nhân sự, gồm hơn 400 kỹ sư trong đội ngũ R&amp;D.</div>
            </div>
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_4-img74-2-4.jpg')); ?>" alt="Phân phối toàn cầu" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="80">80</span><sup>+</sup></h3>
                <div class="info">Sản phẩm xuất khẩu tới hơn 80 quốc gia với gần 120 đối tác chiến lược.</div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid uc-about-3">
    <div class="row">
        <div class="col-24 col-sm-14 intro">
            <div class="g-title">
                <h2>Năng lực sản xuất</h2>
                <p>Nhà sản xuất thiết bị in ấn chuyên nghiệp</p>
            </div>
            <div class="title">
                <div class="txt">Dây chuyền SMT</div>
                <div class="txt">
                    <i>7</i><i>49</i>
                </div>
                <div class="txt">Dây chuyền lắp ráp máy in</div>
            </div>
            <div class="table">
                <table>
                    <tbody>
                        <tr>
                            <th>Khu vực nhà máy</th>
                            <th>Diện tích khuôn viên (m&sup2;)</th>
                            <th>Diện tích nhà xưởng (m&sup2;)</th>
                        </tr>
                        <tr>
                            <td>Nhà máy Huli</td>
                            <td>2,965</td>
                            <td>14,824</td>
                        </tr>
                        <tr>
                            <td>Nhà máy Tong'an</td>
                            <td>19,195</td>
                            <td>21,056</td>
                        </tr>
                        <tr>
                            <td><strong>Tổng cộng</strong></td>
                            <td><strong>22,160</strong></td>
                            <td><strong>35,880</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-24 col-sm-10 img">
            <img src="<?php echo esc_url(hprt_image_url('pillar_industrial-hanin-industrial.png')); ?>" alt="Nhà máy sản xuất HPRT">
        </div>
    </div>
</section>

<section class="container-fluid uc-about-4 uc-bg">
    <div class="container">
        <div class="row">
            <div class="col-24 g-title">
                <h2>Văn hóa doanh nghiệp</h2>
                <p>Hiệu quả tạo nên thương hiệu, uy tín kiến tạo tương lai</p>
            </div>
        </div>
        <div class="row list">
            <div class="col-24 col-sm-8 item">
                <span class="hprt-culture-icon" aria-hidden="true">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#f36f2f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                </span>
                <h3>TẦM NHÌN</h3>
                <p>Trở thành thương hiệu tiên phong dẫn đầu toàn cầu trong ngành công nghệ in ấn</p>
            </div>
            <div class="col-24 col-sm-8 item">
                <span class="hprt-culture-icon" aria-hidden="true">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#f36f2f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                </span>
                <h3>SỨ MỆNH</h3>
                <p>Đơn giản hóa việc in ấn và nâng tầm giá trị cuộc sống</p>
            </div>
            <div class="col-24 col-sm-8 item">
                <span class="hprt-culture-icon" aria-hidden="true">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#f36f2f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </span>
                <h3>GIÁ TRỊ</h3>
                <p>Đổi mới &amp; Chuyên môn cao<br>Lấy khách hàng làm trung tâm &amp; Hợp tác cởi mở<br>Bền bỉ kiên định &amp; Theo đuổi sự hoàn hảo</p>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid uc-about-5">
    <div class="row">
        <div class="col-24 col-sm-10 img-box">
            <img src="<?php echo esc_url(hprt_image_url('pillar_commercial-intelligent-commercial.png')); ?>" alt="Giá trị cốt lõi HPRT">
        </div>
        <div class="col-24 col-sm-14 intro">
            <div class="g-title">
                <h2>Giá trị cốt lõi</h2>
                <p>In ấn thế giới, kiến tạo tương lai</p>
            </div>
            <div class="list">
                <div class="item">
                    <h3>Chính trực</h3>
                    <p>Chính trực là nguyên tắc đầu tiên trong phát triển doanh nghiệp; chỉ có quản trị minh bạch và trung thực mới giúp doanh nghiệp đứng vững lâu dài.</p>
                </div>
                <div class="item">
                    <h3>Theo đuổi sự xuất sắc</h3>
                    <p>Không ngừng nâng cao tiêu chuẩn chất lượng để tạo ra những sản phẩm hoàn thiện nhất bằng tinh thần kỹ nghệ.</p>
                </div>
                <div class="item">
                    <h3>Tận tâm &amp; Nhân ái</h3>
                    <p>Bắt đầu từ chính mình, luôn lắng nghe, sẻ chia và đặt sự tận tâm trong từng tương tác với đồng nghiệp, đối tác và khách hàng.</p>
                </div>
                <div class="item">
                    <h3>Hợp tác cùng thắng</h3>
                    <p>Hợp tác là nền tảng không thể thiếu của sự phát triển bền vững; kết nối sức mạnh tập thể và hệ sinh thái đối tác để cùng thành công.</p>
                </div>
                <div class="item">
                    <h3>Thực tiễn</h3>
                    <p>Luôn gắn tư duy đổi mới với hành động thực tế và hiệu quả đo lường được.</p>
                </div>
                <div class="item">
                    <h3>Đổi mới sáng tạo</h3>
                    <p>Dám tiên phong, không ngừng thử nghiệm và kiến tạo những công nghệ mới cho thị trường.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid uc-about-6 uc-bg">
    <div class="row">
        <div class="col-24 col-sm-14 intro">
            <div class="g-title">
                <h2>Cơ cấu tổ chức R&amp;D</h2>
                <p>Chất lượng sản phẩm được kiểm soát nghiêm ngặt</p>
            </div>
            <div class="list">
                <div class="item">
                    <h3>Phòng Phần mềm &amp; Phòng Phần cứng</h3>
                    <p>Nghiên cứu, phát triển và kiểm thử firmware, mạch điều khiển cho máy in và cơ chế đầu in.</p>
                </div>
                <div class="item">
                    <h3>Phòng Đảm bảo chất lượng (DQA)</h3>
                    <p>Thực hiện kiểm thử độ bền, độ ổn định và tiêu chuẩn vận hành của máy in và linh kiện.</p>
                </div>
                <div class="item">
                    <h3>Phòng Cơ khí</h3>
                    <p>Thiết kế kiểu dáng công nghiệp, tối ưu kết cấu cơ khí và độ chính xác lắp ráp.</p>
                </div>
                <div class="item">
                    <h3>Phòng Kỹ thuật</h3>
                    <p>Phụ trách sản xuất thử nghiệm, hỗ trợ kỹ thuật hiện trường và thiết kế đồ gá kiểm tra.</p>
                </div>
                <div class="item">
                    <h3>Phòng Ứng dụng hệ thống</h3>
                    <p>Phát triển SDK, driver đa nền tảng và giải pháp tích hợp phần mềm cho khách hàng doanh nghiệp.</p>
                </div>
            </div>
            <div class="tag-box">
                <div class="uc-tag red">400+ Nhân sự R&amp;D</div>
                <div class="uc-tag red">70% Trình độ Đại học trở lên</div>
            </div>
        </div>
        <div class="col-24 col-sm-10 img-box">
            <img src="<?php echo esc_url(hprt_image_url('pillar_consumer-consumer-electronics.png')); ?>" alt="Đội ngũ kỹ sư R&amp;D HPRT">
        </div>
    </div>
</section>

<?php get_footer();
