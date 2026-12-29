<?php
/**
 * Template Name: Về chúng tôi (Giới thiệu HPRT Việt Nam)
 */
get_header();
$company    = function_exists('hprt_vn_company_info') ? hprt_vn_company_info() : [];
$banner_img = hprt_image_url('banners/pc-moved-to-haningroup.jpg');
$is_en      = (function_exists('hprt_lang') && hprt_lang() === 'en');
?>
<?php hprt_vn_breadcrumbs(); ?>

<div class="g-bannerBoxLink" style="background-image: url('<?php echo esc_url($banner_img); ?>'); background-size: cover; background-position: center;">
    <div class="menu">
        <a href="javascript:void(0)" class="on"><?php echo esc_html(hprt_t('nav.about_us')); ?></a>
        <a href="<?php echo esc_url(hprt_url('/tin-tuc/')); ?>"><?php echo esc_html(hprt_t('nav.news_events')); ?></a>
        <a href="<?php echo esc_url(hprt_url('/category/su-kien-trien-lam/')); ?>"><?php echo esc_html(hprt_t('nav.events_exhibitions', 'Sự kiện & Triển lãm')); ?></a>
        <a href="<?php echo esc_url(hprt_url('/category/blog-huong-dan/')); ?>"><?php echo esc_html(hprt_t('nav.blog_guides')); ?></a>
        <a href="<?php echo esc_url(hprt_url('/category/bai-viet-noi-bat/')); ?>"><?php echo esc_html(hprt_t('nav.featured_articles')); ?></a>
        <a href="<?php echo esc_url(hprt_url('/thu-vien/')); ?>"><?php echo esc_html(hprt_t('nav.gallery')); ?></a>
        <a href="https://www.youtube.com/channel/UC8Bb4ybZVKUwrX5OfGDbcDg/videos" target="_blank" rel="noopener"><?php echo esc_html(hprt_t('nav.video')); ?></a>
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
                    <h2><?php echo $is_en ? 'WHO WE ARE' : 'CHÚNG TÔI LÀ AI'; ?></h2>
                </div>
            </div>
            <div class="col-24 intro">
                <?php if ($is_en) : ?>
                <p>
                    <strong>HPRT</strong> is a global brand under Xiamen Hanin Co., Ltd. Founded in 2012, Hanin is a national high-tech enterprise and a world-leading printing equipment manufacturer providing professional, integrated printing solutions across industries. With proprietary core technologies and presence in over 80 countries and regions, HPRT empowers businesses with IoT connectivity and smart automation.<br><br>
                    HPRT's product ecosystem spans the full spectrum of printing technology: from thermal print mechanisms to complete printers, from 2D to 3D printing, and from traditional devices to smart connected solutions across industrial, commercial, mobile, and consumer segments.<br><br>
                    Our continuous innovation has earned prestigious international accolades including the <em>Red Dot: Best of the Best Design Award</em> and the China Patent Award, while contributing to global printing industry standards and operating certified Green Factories.<br><br>
                    In Vietnam, official distribution and nationwide warranty services are operated by <strong><?php echo esc_html($company['company_name'] ?? 'Multimex Vietnam Co., Ltd.'); ?></strong> (Tax ID: <strong><?php echo esc_html($company['mst'] ?? '0107267493'); ?></strong>), ensuring genuine CO/CQ documentation and dedicated technical support across Hanoi, Da Nang, and Ho Chi Minh City.
                </p>
                <?php else : ?>
                <p>
                    <strong>HPRT</strong> là thương hiệu toàn cầu trực thuộc Xiamen Hanin Co., Ltd. Được thành lập từ năm 2012, Hanin là doanh nghiệp công nghệ cao cấp quốc gia và nhà cung cấp thiết bị in ấn hàng đầu thế giới, mang đến các giải pháp in ấn chuyên nghiệp, đồng bộ cho nhiều ngành nghề. Với công nghệ lõi tự chủ và sự hiện diện tại hơn 80 quốc gia và vùng lãnh thổ, HPRT hỗ trợ doanh nghiệp kết nối IoT và tự động hóa thông minh.<br><br>
                    Hệ sinh thái sản phẩm của HPRT bao phủ toàn diện công nghệ in ấn: từ cơ chế đầu in nhiệt đến máy in hoàn chỉnh, từ in 2D đến in 3D, từ thiết bị truyền thống đến các giải pháp thông minh kết nối mạng. Các dòng sản phẩm đáp ứng linh hoạt từ quy mô công nghiệp đến di động, thương mại đến tiêu dùng, in đơn sắc đến in màu, tối ưu toàn bộ quy trình từ thu thập dữ liệu đến xuất bản in.<br><br>
                    Những nỗ lực đổi mới sáng tạo đã giúp HPRT đạt nhiều giải thưởng uy tín quốc tế như <em>Red Dot: Best of the Best Design Award</em>, Giải thưởng Sáng chế Trung Quốc và tham gia xây dựng nhiều tiêu chuẩn kỹ thuật của ngành in ấn toàn cầu, đồng thời vận hành nhà máy đạt chứng nhận Nhà máy Xanh hướng tới phát triển bền vững.<br><br>
                    Tại Việt Nam, hệ thống phân phối và bảo hành chính hãng được vận hành bởi <strong><?php echo esc_html($company['company_name'] ?? 'Công Ty TNHH Thương Mại Và Dịch Vụ Tổng Hợp Multimex Việt Nam'); ?></strong> (MST: <strong><?php echo esc_html($company['mst'] ?? '0107267493'); ?></strong>), đảm bảo đầy đủ chứng từ CO/CQ, bảo hành 3 miền (Hà Nội, Đà Nẵng, TP.HCM) và hỗ trợ kỹ thuật chuyên sâu cho doanh nghiệp &amp; đại lý trên toàn quốc.
                </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid uc-about-7">
    <div class="container">
        <div class="row">
            <div class="col-24 g-title">
                <h2><?php echo esc_html(hprt_t('nav.video')); ?></h2>
                <p><?php echo $is_en ? 'Watch the video to learn more about HPRT' : 'Xem video để tìm hiểu thêm về HPRT'; ?></p>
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
                <h2><?php echo esc_html(hprt_t('home.why_title')); ?></h2>
                <p><?php echo esc_html(hprt_t('home.why_sub')); ?></p>
            </div>
        </div>
        <div class="row list">
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_1-img74-2-1.jpg')); ?>" alt="HPRT Production Lines" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="56">56</span><sup>+</sup></h3>
                <div class="info"><?php echo esc_html(hprt_t('home.stat_1')); ?></div>
            </div>
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_2-img74-2-2.jpg')); ?>" alt="HPRT Patents" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="700">700</span><sup>+</sup></h3>
                <div class="info"><?php echo esc_html(hprt_t('home.stat_2')); ?></div>
            </div>
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_3-img74-2-3.jpg')); ?>" alt="HPRT R&D Team" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="2000">2000</span><sup>+</sup></h3>
                <div class="info"><?php echo esc_html(hprt_t('home.stat_3')); ?></div>
            </div>
            <div class="col-12 col-sm-6 item animate">
                <div class="img"><img src="<?php echo esc_url(hprt_vn_site_asset('why_4-img74-2-4.jpg')); ?>" alt="HPRT Global Distribution" class="cover"></div>
                <h3><span class="timer1" data-speed="2500" data-from="0" data-to="80">80</span><sup>+</sup></h3>
                <div class="info"><?php echo esc_html(hprt_t('home.stat_4')); ?></div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid uc-about-3">
    <div class="row">
        <div class="col-24 col-sm-14 intro">
            <div class="g-title">
                <h2><?php echo $is_en ? 'Manufacturing Capacity' : 'Năng lực sản xuất'; ?></h2>
                <p><?php echo $is_en ? 'Professional printing equipment manufacturer' : 'Nhà sản xuất thiết bị in ấn chuyên nghiệp'; ?></p>
            </div>
            <div class="title">
                <div class="txt"><?php echo $is_en ? 'SMT Lines' : 'Dây chuyền SMT'; ?></div>
                <div class="txt">
                    <i>7</i><i>49</i>
                </div>
                <div class="txt"><?php echo $is_en ? 'Printer Assembly Lines' : 'Dây chuyền lắp ráp máy in'; ?></div>
            </div>
            <div class="table">
                <table>
                    <tbody>
                        <tr>
                            <th><?php echo $is_en ? 'Factory Area' : 'Khu vực nhà máy'; ?></th>
                            <th><?php echo $is_en ? 'Campus Area (m&sup2;)' : 'Diện tích khuôn viên (m&sup2;)'; ?></th>
                            <th><?php echo $is_en ? 'Floor Area (m&sup2;)' : 'Diện tích nhà xưởng (m&sup2;)'; ?></th>
                        </tr>
                        <tr>
                            <td><?php echo $is_en ? 'Huli Factory' : 'Nhà máy Huli'; ?></td>
                            <td>2,965</td>
                            <td>14,824</td>
                        </tr>
                        <tr>
                            <td><?php echo $is_en ? "Tong'an Factory" : "Nhà máy Tong'an"; ?></td>
                            <td>19,195</td>
                            <td>21,056</td>
                        </tr>
                        <tr>
                            <td><strong><?php echo $is_en ? 'Total' : 'Tổng cộng'; ?></strong></td>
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
                <h2><?php echo $is_en ? 'Corporate Culture' : 'Văn hóa doanh nghiệp'; ?></h2>
                <p><?php echo $is_en ? 'Efficiency builds the brand, integrity shapes the future' : 'Hiệu quả tạo nên thương hiệu, uy tín kiến tạo tương lai'; ?></p>
            </div>
        </div>
        <div class="row list">
            <div class="col-24 col-sm-8 item">
                <span class="hprt-culture-icon" aria-hidden="true">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#f36f2f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                </span>
                <h3><?php echo $is_en ? 'VISION' : 'TẦM NHÌN'; ?></h3>
                <p><?php echo $is_en ? 'To become a pioneering global leader in printing technology' : 'Trở thành thương hiệu tiên phong dẫn đầu toàn cầu trong ngành công nghệ in ấn'; ?></p>
            </div>
            <div class="col-24 col-sm-8 item">
                <span class="hprt-culture-icon" aria-hidden="true">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#f36f2f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                </span>
                <h3><?php echo $is_en ? 'MISSION' : 'SỨ MỆNH'; ?></h3>
                <p><?php echo $is_en ? 'To simplify printing and elevate the value of life' : 'Đơn giản hóa việc in ấn và nâng tầm giá trị cuộc sống'; ?></p>
            </div>
            <div class="col-24 col-sm-8 item">
                <span class="hprt-culture-icon" aria-hidden="true">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#f36f2f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </span>
                <h3><?php echo $is_en ? 'VALUES' : 'GIÁ TRỊ'; ?></h3>
                <?php if ($is_en) : ?>
                    <p>Innovation &amp; Expertise<br>Customer-Centricity &amp; Open Collaboration<br>Perseverance &amp; Pursuit of Perfection</p>
                <?php else : ?>
                    <p>Đổi mới &amp; Chuyên môn cao<br>Lấy khách hàng làm trung tâm &amp; Hợp tác cởi mở<br>Bền bỉ kiên định &amp; Theo đuổi sự hoàn hảo</p>
                <?php endif; ?>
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
                <h2><?php echo $is_en ? 'Core Values' : 'Giá trị cốt lõi'; ?></h2>
                <p><?php echo $is_en ? 'Printing the world, shaping the future' : 'In ấn thế giới, kiến tạo tương lai'; ?></p>
            </div>
            <div class="list">
                <div class="item">
                    <h3><?php echo $is_en ? 'Integrity' : 'Chính trực'; ?></h3>
                    <p><?php echo $is_en ? 'Integrity is the foundation of sustainable growth; transparent and honest governance builds lasting trust.' : 'Chính trực là nguyên tắc đầu tiên trong phát triển doanh nghiệp; chỉ có quản trị minh bạch và trung thực mới giúp doanh nghiệp đứng vững lâu dài.'; ?></p>
                </div>
                <div class="item">
                    <h3><?php echo $is_en ? 'Pursuit of Excellence' : 'Theo đuổi sự xuất sắc'; ?></h3>
                    <p><?php echo $is_en ? 'Continuously raising quality standards to craft refined products with engineering dedication.' : 'Không ngừng nâng cao tiêu chuẩn chất lượng để tạo ra những sản phẩm hoàn thiện nhất bằng tinh thần kỹ nghệ.'; ?></p>
                </div>
                <div class="item">
                    <h3><?php echo $is_en ? 'Dedication & Care' : 'Tận tâm & Nhân ái'; ?></h3>
                    <p><?php echo $is_en ? 'Listening closely, sharing openly, and bringing genuine care to every interaction with partners and customers.' : 'Bắt đầu từ chính mình, luôn lắng nghe, sẻ chia và đặt sự tận tâm trong từng tương tác với đồng nghiệp, đối tác và khách hàng.'; ?></p>
                </div>
                <div class="item">
                    <h3><?php echo $is_en ? 'Win-Win Cooperation' : 'Hợp tác cùng thắng'; ?></h3>
                    <p><?php echo $is_en ? 'Collaboration is essential for sustainable success—uniting teams and partner ecosystems to grow together.' : 'Hợp tác là nền tảng không thể thiếu của sự phát triển bền vững; kết nối sức mạnh tập thể và hệ sinh thái đối tác để cùng thành công.'; ?></p>
                </div>
                <div class="item">
                    <h3><?php echo $is_en ? 'Pragmatism' : 'Thực tiễn'; ?></h3>
                    <p><?php echo $is_en ? 'Connecting innovative thinking with practical execution and measurable results.' : 'Luôn gắn tư duy đổi mới với hành động thực tế và hiệu quả đo lường được.'; ?></p>
                </div>
                <div class="item">
                    <h3><?php echo $is_en ? 'Innovation' : 'Đổi mới sáng tạo'; ?></h3>
                    <p><?php echo $is_en ? 'Daring to pioneer, experiment, and create next-generation printing technologies.' : 'Dám tiên phong, không ngừng thử nghiệm và kiến tạo những công nghệ mới cho thị trường.'; ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid uc-about-6 uc-bg">
    <div class="row">
        <div class="col-24 col-sm-14 intro">
            <div class="g-title">
                <h2><?php echo $is_en ? 'R&D Organization' : 'Cơ cấu tổ chức R&D'; ?></h2>
                <p><?php echo $is_en ? 'Strict quality control across every product line' : 'Chất lượng sản phẩm được kiểm soát nghiêm ngặt'; ?></p>
            </div>
            <div class="list">
                <div class="item">
                    <h3><?php echo $is_en ? 'Software & Hardware Dept.' : 'Phòng Phần mềm & Phòng Phần cứng'; ?></h3>
                    <p><?php echo $is_en ? 'Research, development, and testing of firmware and control boards for printers and print mechanisms.' : 'Nghiên cứu, phát triển và kiểm thử firmware, mạch điều khiển cho máy in và cơ chế đầu in.'; ?></p>
                </div>
                <div class="item">
                    <h3><?php echo $is_en ? 'Design Quality Assurance (DQA)' : 'Phòng Đảm bảo chất lượng (DQA)'; ?></h3>
                    <p><?php echo $is_en ? 'Testing durability, reliability, and operational standards of printers and components.' : 'Thực hiện kiểm thử độ bền, độ ổn định và tiêu chuẩn vận hành của máy in và linh kiện.'; ?></p>
                </div>
                <div class="item">
                    <h3><?php echo $is_en ? 'Mechanical Engineering Dept.' : 'Phòng Cơ khí'; ?></h3>
                    <p><?php echo $is_en ? 'Industrial design, mechanical structure optimization, and assembly precision.' : 'Thiết kế kiểu dáng công nghiệp, tối ưu kết cấu cơ khí và độ chính xác lắp ráp.'; ?></p>
                </div>
                <div class="item">
                    <h3><?php echo $is_en ? 'Engineering Dept.' : 'Phòng Kỹ thuật'; ?></h3>
                    <p><?php echo $is_en ? 'Pilot production, field technical support, and test fixture design.' : 'Phụ trách sản xuất thử nghiệm, hỗ trợ kỹ thuật hiện trường và thiết kế đồ gá kiểm tra.'; ?></p>
                </div>
                <div class="item">
                    <h3><?php echo $is_en ? 'System Application Dept.' : 'Phòng Ứng dụng hệ thống'; ?></h3>
                    <p><?php echo $is_en ? 'Developing cross-platform SDKs, drivers, and enterprise software integration solutions.' : 'Phát triển SDK, driver đa nền tảng và giải pháp tích hợp phần mềm cho khách hàng doanh nghiệp.'; ?></p>
                </div>
            </div>
            <div class="tag-box">
                <div class="uc-tag red"><?php echo $is_en ? '400+ R&D Staff' : '400+ Nhân sự R&D'; ?></div>
                <div class="uc-tag red"><?php echo $is_en ? '70% Bachelor Degree or Above' : '70% Trình độ Đại học trở lên'; ?></div>
            </div>
        </div>
        <div class="col-24 col-sm-10 img-box">
            <img src="<?php echo esc_url(hprt_image_url('pillar_consumer-consumer-electronics.png')); ?>" alt="Đội ngũ kỹ sư R&amp;D HPRT">
        </div>
    </div>
</section>

<?php get_footer();
