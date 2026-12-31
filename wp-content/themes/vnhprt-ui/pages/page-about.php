<?php
/**
 * Template Name: Về chúng tôi (Giới thiệu HPRT Việt Nam)
 * Bilingual (Vietnamese + English) matching https://www.hprt.com/AboutHPRT.html
 */
if (!defined('ABSPATH')) {
    exit;
}

$is_en    = (function_exists('hprt_lang') && hprt_lang() === 'en');
$img_base = get_template_directory_uri() . '/assets/images/about/';

get_header();
?>
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/about-hprt.css?v=1.2'); ?>">

<main class="hprt-about-page">

    <!-- 1. Banner & Sub-navigation Bar -->
    <?php
    get_template_part('template-parts/about-banner-nav', null, array(
        'banner_img' => $img_base . 'company.jpg',
        'active_key' => 'about',
    ));
    ?>

    <!-- 2. WHO ARE WE -->
    <section class="uc-about-1">
        <div class="about-card">
            <img src="<?php echo esc_url($img_base . 'brand.png'); ?>" alt="HPRT Brand" class="logo">
            <div class="g-title">
                <h2><?php echo $is_en ? 'WHO ARE WE' : 'CHÚNG TÔI LÀ AI'; ?></h2>
            </div>
            <div class="intro">
                <?php if ($is_en) : ?>
                    <p>HPRT is a leading global brand powered by Xiamen Hanin Co., Ltd. Founded in 2012, Hanin is a national high-tech enterprise and a global leader in printing equipment, offering professional, end-to-end printing solutions across diverse industries. With self-developed core technologies and a strong presence in over 80 countries and regions, Hanin empowers businesses with IoT-enabled connectivity and intelligent automation.</p>
                    <p>Hanin boasts an exceptionally comprehensive product portfolio, covering the full spectrum of printing technology. Our offerings range from core printer mechanisms to fully-assembled machines, from 2D to 3D printing, and from traditional to smart, IoT-enabled solutions. Catering to every need, our products are designed for applications spanning industrial-grade to portable, commercial to consumer, and monochrome to full-color. This extensive lineup ensures we support the entire workflow, from data acquisition to final output, creating a complete ecosystem of printing solutions.</p>
                    <p>Our commitment to innovation has earned us prestigious international honors, including the Red Dot: Best of the Best Design Award and the China Patent Award, as well as national titles such as "state-level technologically advanced 'little giant' enterprises" and "state-level model enterprises in service manufacturing". Hanin also leads in setting industry standards, actively shaping the future of the global printing sector.</p>
                    <p>From manufacturing floors to smart offices, Hanin's products are engineered to optimize efficiency while aligning with global sustainability initiatives. We operate Fujian Provincial Green Factory-certified facilities and align our eco-conscious manufacturing practices with global carbon neutrality goals. Hanin doesn't just print—we transform how industries create, communicate, and collaborate.</p>
                <?php else : ?>
                    <p>HPRT là thương hiệu toàn cầu hàng đầu thuộc Xiamen Hanin Co., Ltd. Thành lập từ năm 2012, Hanin là doanh nghiệp công nghệ cao cấp quốc gia và nhà sản xuất thiết bị in ấn hàng đầu thế giới, mang đến các giải pháp in ấn chuyên nghiệp, khép kín cho đa dạng ngành nghề. Với công nghệ lõi tự phát triển cùng mạng lưới tại hơn 80 quốc gia và vùng lãnh thổ, Hanin giúp doanh nghiệp kết nối IoT và tự động hóa thông minh.</p>
                    <p>Hanin sở hữu danh mục sản phẩm toàn diện bao phủ mọi công nghệ in ấn: từ cơ chế đầu in nhiệt đến máy in hoàn chỉnh, từ in 2D đến in 3D, và từ thiết bị truyền thống đến các giải pháp thông minh kết nối IoT. Sản phẩm đáp ứng linh hoạt từ quy mô công nghiệp đến di động, thương mại đến tiêu dùng, in đơn sắc đến in màu, tạo thành hệ sinh thái giải pháp in ấn hoàn chỉnh từ thu thập dữ liệu đến xuất bản in.</p>
                    <p>Cam kết đổi mới sáng tạo đã mang lại cho chúng tôi nhiều giải thưởng quốc tế danh giá như Red Dot: Best of the Best Design Award và Giải thưởng Sáng chế Trung Quốc, cùng các danh hiệu cấp quốc gia như Doanh nghiệp công nghệ chuyên sâu "Little Giant" và Doanh nghiệp kiểu mẫu sản xuất dịch vụ. Hanin cũng tiên phong tham gia xây dựng các tiêu chuẩn ngành in toàn cầu.</p>
                    <p>Từ dây chuyền sản xuất công nghiệp đến văn phòng thông minh, sản phẩm Hanin được tối ưu hiệu suất gắn liền với phát triển bền vững, vận hành các nhà máy đạt chứng nhận Nhà máy Xanh cấp tỉnh Phúc Kiến và hướng tới mục tiêu trung hòa carbon toàn cầu.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 3. Video -->
    <section class="uc-about-7">
        <div class="about-inner">
            <div class="g-title">
                <h2><?php echo $is_en ? 'Video' : 'Video giới thiệu'; ?></h2>
                <p><?php echo $is_en ? 'Watch the video to learn more about HPRT' : 'Xem video để tìm hiểu thêm về HPRT'; ?></p>
            </div>
            <div class="video-frame">
                <iframe src="https://www.youtube.com/embed/f6ulUEN21vQ" title="About HPRT - Xiamen Hanin Electronic Technology Co., Ltd." allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
            </div>
        </div>
    </section>

    <!-- 4. WHY HPRT -->
    <section class="uc-index-4">
        <div class="about-inner">
            <div class="g-title">
                <h2><?php echo $is_en ? 'WHY HPRT' : 'VÌ SAO CHỌN HPRT'; ?></h2>
                <p><?php echo $is_en ? 'Easier Printing, Better Life' : 'In ấn dễ dàng hơn, Cuộc sống tốt đẹp hơn'; ?></p>
            </div>
            <div class="list">
                <div class="item">
                    <div class="img"><img src="<?php echo esc_url($img_base . 'why_hprt_22.jpg'); ?>" alt="56 production lines"></div>
                    <h3>56</h3>
                    <div class="info"><?php echo $is_en ? '56 production lines' : '56 dây chuyền sản xuất hiện đại'; ?></div>
                </div>
                <div class="item">
                    <div class="img"><img src="<?php echo esc_url($img_base . 'why_hprt_100.jpg'); ?>" alt="700+ patents"></div>
                    <h3>700<sup>+</sup></h3>
                    <div class="info"><?php echo $is_en ? 'Obtained 700+ authorized patents' : 'Sở hữu hơn 700 bằng sáng chế được cấp phép'; ?></div>
                </div>
                <div class="item">
                    <div class="img"><img src="<?php echo esc_url($img_base . 'why_hprt_2000.jpg'); ?>" alt="2000+ employees"></div>
                    <h3>2000<sup>+</sup></h3>
                    <div class="info"><?php echo $is_en ? 'Nearly 2000 employees, including more than 400 engineers in the R&D team.' : 'Gần 2.000 nhân sự, trong đó có hơn 400 kỹ sư thuộc đội ngũ R&D.'; ?></div>
                </div>
                <div class="item">
                    <div class="img"><img src="<?php echo esc_url($img_base . 'why_hprt_60.jpg'); ?>" alt="80+ countries"></div>
                    <h3>80<sup>+</sup></h3>
                    <div class="info"><?php echo $is_en ? 'Our products have been exported to more than 80 countries and have nearly 120 partners.' : 'Sản phẩm đã xuất khẩu tới hơn 80 quốc gia với gần 120 đối tác toàn cầu.'; ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Manufacturing -->
    <section class="uc-about-3">
        <div class="mfg-grid">
            <div class="intro">
                <div class="g-title">
                    <h2><?php echo $is_en ? 'Manufacturing' : 'Năng lực sản xuất'; ?></h2>
                    <p><?php echo $is_en ? 'Professional printer manufacturer' : 'Nhà sản xuất máy in chuyên nghiệp'; ?></p>
                </div>
                <div class="title">
                    <div class="txt"><?php echo $is_en ? 'SMT Production Lines' : 'Dây chuyền SMT'; ?></div>
                    <div class="txt"><i>7</i><i>49</i></div>
                    <div class="txt"><?php echo $is_en ? 'Printer Production Lines' : 'Dây chuyền lắp ráp máy in'; ?></div>
                </div>
                <div class="table">
                    <table>
                        <thead>
                            <tr>
                                <th><?php echo $is_en ? 'Category' : 'Cơ sở sản xuất'; ?></th>
                                <th><?php echo $is_en ? 'Area Covered (sq.m.)' : 'Diện tích khuôn viên (m²)'; ?></th>
                                <th><?php echo $is_en ? 'Workshop Covered (sq. m.)' : 'Diện tích nhà xưởng (m²)'; ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?php echo $is_en ? 'Huli Manufacturing Base' : 'Nhà máy Huli'; ?></td>
                                <td>2,965</td>
                                <td>14,824</td>
                            </tr>
                            <tr>
                                <td><?php echo $is_en ? "Tong'an Manufacturing Base" : "Nhà máy Tong'an"; ?></td>
                                <td>19,195</td>
                                <td>21,056</td>
                            </tr>
                            <tr>
                                <td><?php echo $is_en ? 'Total' : 'Tổng cộng'; ?></td>
                                <td>22,160</td>
                                <td>35,880</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="img">
                <img src="<?php echo esc_url($img_base . 'img7633.jpg'); ?>" alt="HPRT Manufacturing Base">
            </div>
        </div>
    </section>

    <!-- 6. Company Culture -->
    <section class="uc-about-4">
        <div class="about-inner">
            <div class="g-title">
                <h2><?php echo $is_en ? 'Company Culture' : 'Văn hóa doanh nghiệp'; ?></h2>
                <p><?php echo $is_en ? 'Efficiency makes the brand, and integrity creates the future' : 'Hiệu quả tạo nên thương hiệu, Chính trực kiến tạo tương lai'; ?></p>
            </div>
            <div class="list">
                <div class="item">
                    <img src="<?php echo esc_url($img_base . 'icon74-4-1.png'); ?>" alt="Vision">
                    <h3><?php echo $is_en ? 'VISION' : 'TẦM NHÌN'; ?></h3>
                    <p><?php echo $is_en ? 'To pioneer as the global leader in the printing industry' : 'Tiên phong trở thành doanh nghiệp dẫn đầu ngành công nghiệp in ấn toàn cầu'; ?></p>
                </div>
                <div class="item">
                    <img src="<?php echo esc_url($img_base . 'icon74-4-2.png'); ?>" alt="Mission">
                    <h3><?php echo $is_en ? 'MISSION' : 'SỨ MỆNH'; ?></h3>
                    <p><?php echo $is_en ? "To simplify printing and elevate life's brilliance" : 'Đơn giản hóa việc in ấn và nâng tầm giá trị cuộc sống'; ?></p>
                </div>
                <div class="item">
                    <img src="<?php echo esc_url($img_base . 'icon74-4-3.png'); ?>" alt="Values">
                    <h3><?php echo $is_en ? 'VALUES' : 'GIÁ TRỊ'; ?></h3>
                    <p><?php echo $is_en
                        ? 'Innovation &amp; Expertise<br>Customer Centricity &amp; Inclusive Collaboration<br>Relentless Tenacity &amp; Uncompromising Excellence'
                        : 'Đổi mới &amp; Chuyên môn<br>Lấy khách hàng làm trung tâm &amp; Hợp tác toàn diện<br>Bền bỉ kiên định &amp; Chất lượng vượt trội'; ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Core Value -->
    <section class="uc-about-5">
        <div class="split-grid">
            <div class="img-box">
                <img src="<?php echo esc_url($img_base . 'img765.jpg'); ?>" alt="HPRT Core Value">
            </div>
            <div class="intro">
                <div class="g-title">
                    <h2><?php echo $is_en ? 'Core Value' : 'Giá trị cốt lõi'; ?></h2>
                    <p><?php echo $is_en ? 'Print the world, print the future' : 'In ấn thế giới, kiến tạo tương lai'; ?></p>
                </div>
                <div class="list">
                    <div class="item">
                        <h3><?php echo $is_en ? 'Integrity' : 'Chính trực (Integrity)'; ?></h3>
                        <p><?php echo $is_en
                            ? 'Integrity is the first principle of enterprise development, only integrity management can stand still for a long run.'
                            : 'Chính trực là nguyên tắc hàng đầu trong phát triển doanh nghiệp; chỉ có quản trị minh bạch và giữ chữ tín mới có thể phát triển bền vững.'; ?></p>
                    </div>
                    <div class="item">
                        <h3><?php echo $is_en ? 'Pursuit of Excellence' : 'Theo đuổi sự xuất sắc (Pursuit of Excellence)'; ?></h3>
                        <p><?php echo $is_en
                            ? 'Pursue the best quality, to make the highest quality products with craftsmanship.'
                            : 'Luôn hướng tới chất lượng tốt nhất, chế tác từng sản phẩm với tinh thần tỉ mỉ và chuẩn mực cao nhất.'; ?></p>
                    </div>
                    <div class="item">
                        <h3><?php echo $is_en ? 'Universal Love' : 'Tận tâm &amp; Sẻ chia (Universal Love)'; ?></h3>
                        <p><?php echo $is_en
                            ? 'Begin with oneself, learn to use caring language and caring expression, for oneself and for others.'
                            : 'Bắt đầu từ chính bản thân, luôn lắng nghe, quan tâm và đồng hành cùng đồng nghiệp, đối tác và khách hàng.'; ?></p>
                    </div>
                    <div class="item">
                        <h3><?php echo $is_en ? 'Win-win Cooperation' : 'Hợp tác cùng thắng (Win-win Cooperation)'; ?></h3>
                        <p><?php echo $is_en
                            ? 'Cooperation is indispensable for development of modern society, and fighting alone is destined to fail.'
                            : 'Hợp tác là nền tảng không thể thiếu trong xã hội hiện đại; đồng hành và chia sẻ lợi ích giúp mọi bên cùng phát triển.'; ?></p>
                    </div>
                    <div class="item">
                        <h3><?php echo $is_en ? 'Practice' : 'Thực tiễn (Practice)'; ?></h3>
                        <p><?php echo $is_en ? 'Be sure to think and do.' : 'Tư duy đi đôi với hành động thực tế hiệu quả.'; ?></p>
                    </div>
                    <div class="item">
                        <h3><?php echo $is_en ? 'Innovation' : 'Đổi mới (Innovation)'; ?></h3>
                        <p><?php echo $is_en ? 'Dare to be the first, try and create the new thing.' : 'Dám tiên phong, không ngừng thử nghiệm và sáng tạo những giải pháp mới.'; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Organization -->
    <section class="uc-about-6">
        <div class="split-grid">
            <div class="intro">
                <div class="g-title">
                    <h2><?php echo $is_en ? 'Organization' : 'Cơ cấu tổ chức R&amp;D'; ?></h2>
                    <p><?php echo $is_en ? 'Product quality is strictly controlled' : 'Chất lượng sản phẩm được kiểm soát nghiêm ngặt'; ?></p>
                </div>
                <div class="list">
                    <div class="item">
                        <h3><?php echo $is_en ? 'Software Dept. and Hardware Dept.' : 'Phòng Phần mềm &amp; Phần cứng'; ?></h3>
                        <p><?php echo $is_en
                            ? 'Responsible for development and tests of firmware for printer and printer mechanism'
                            : 'Phụ trách nghiên cứu, phát triển và kiểm thử firmware cho máy in và cơ chế đầu in'; ?></p>
                    </div>
                    <div class="item">
                        <h3><?php echo $is_en ? 'DQA Dept.' : 'Phòng Đảm bảo chất lượng thiết kế (DQA)'; ?></h3>
                        <p><?php echo $is_en
                            ? 'Responsible for reliability tests of printer and printer mechanism'
                            : 'Phụ trách kiểm thử độ tin cậy, độ bền của máy in và cơ chế in'; ?></p>
                    </div>
                    <div class="item">
                        <h3><?php echo $is_en ? 'Mechanical Dept.' : 'Phòng Cơ khí'; ?></h3>
                        <p><?php echo $is_en
                            ? 'Responsible for appearance design and confirmation as well as mechanical structure design'
                            : 'Phụ trách thiết kế kiểu dáng công nghiệp và kết cấu cơ khí chính xác'; ?></p>
                    </div>
                    <div class="item">
                        <h3><?php echo $is_en ? 'Engineering Dept.' : 'Phòng Kỹ thuật'; ?></h3>
                        <p><?php echo $is_en
                            ? 'Responsible for product trial production, technical support, jig design and making, etc.'
                            : 'Phụ trách sản xuất thử nghiệm, hỗ trợ kỹ thuật và chế tạo đồ gá sản xuất'; ?></p>
                    </div>
                    <div class="item">
                        <h3><?php echo $is_en ? 'System Application Dept.' : 'Phòng Ứng dụng hệ thống'; ?></h3>
                        <p><?php echo $is_en
                            ? 'Responsible for system integration, driver/SDK development, and customer application solutions.'
                            : 'Phụ trách tích hợp hệ thống, phát triển driver/SDK và giải pháp ứng dụng cho khách hàng.'; ?></p>
                    </div>
                </div>
                <div class="tag-box">
                    <div class="uc-tag red"><?php echo $is_en ? '400 + R&amp;D Staff' : '400+ Kỹ sư R&amp;D'; ?></div>
                    <div class="uc-tag red"><?php echo $is_en ? '70% Bachelor Degree or above' : '70% trình độ Đại học trở lên'; ?></div>
                </div>
            </div>
            <div class="img-box">
                <img src="<?php echo esc_url($img_base . 'img766.jpg'); ?>" alt="HPRT Organization">
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
