<?php
/**
 * Additive Manufacturing Landing Page Template
 * Bilingual (Vietnamese + English) matching https://www.hprt.com/Solutions/Additive-Manufacturing/
 */
if (!defined('ABSPATH')) {
    exit;
}

$is_en = (hprt_lang() === 'en');
$img_base = get_template_directory_uri() . '/assets/images/additive-manufacturing/';
$am_cat_url = hprt_url('/danh-muc/may-in-3d-cong-nghiep/');

if (!function_exists('hprt_am_product_url')) {
    function hprt_am_product_url(string $model, string $fallback): string {
        $q = new WP_Query([
            'post_type'      => 'hprt_product',
            'post_status'    => 'publish',
            's'              => $model,
            'posts_per_page' => 5,
            'lang'           => hprt_lang(),
        ]);
        if ($q->have_posts()) {
            foreach ($q->posts as $p) {
                if (stripos($p->post_title, $model) !== false) {
                    return get_permalink($p->ID);
                }
            }
            return get_permalink($q->posts[0]->ID);
        }
        return $fallback;
    }
}

$u_sjf_p380  = hprt_am_product_url('SJF-P380', $am_cat_url);
$u_dlp_d192  = hprt_am_product_url('DLP-D192', $am_cat_url);
$u_lcd_l228  = hprt_am_product_url('LCD-L228', $am_cat_url);
$u_slm_s480  = hprt_am_product_url('SLM-S480', $am_cat_url);
$u_fdm_f110  = hprt_am_product_url('FDM-F110', $am_cat_url);
$u_fdm_f210  = hprt_am_product_url('F210', $am_cat_url);
$u_ham_pc800 = hprt_am_product_url('HAM-PC800', $am_cat_url);
$u_ham_pd400 = hprt_am_product_url('HAM-PD400', $am_cat_url);

get_header();
?>
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/additive-manufacturing.css?v=1.0'); ?>">

<main class="hprt-am-page">

    <!-- 1. Banner -->
    <section class="banner">
        <img src="<?php echo esc_url($img_base . 'banner-wb.jpg'); ?>" alt="HPRT 3D Printer" class="img-1">
        <img src="<?php echo esc_url($img_base . 'banner-2.jpg'); ?>" alt="HPRT 3D Printer" class="img-2">
        <h1><?php echo $is_en ? 'HPRT Additive Manufacturing' : 'Công nghệ In 3D Công nghiệp HPRT'; ?></h1>
    </section>

    <!-- 2. Equipment & Tabs -->
    <section class="Product" id="producttype">
        <div class="title-h2">
            <h2><?php echo $is_en ? 'Additive Manufacturing Equipment (3D Printers)' : 'Thiết bị sản xuất bồi đắp (Máy in 3D)'; ?></h2>
            <i></i>
        </div>

        <div class="service">
            <div class="service-txt">
                <p><?php echo $is_en
                    ? "HPRT's additive manufacturing (3D printing) technology encompasses Selective Jet Fusion (SJF), Selective Laser Melting (SLM), Stereolithography (SLA), Selective Area Light Transmission (LCD), Digital Light Processing (DLP), and Fused Deposition Modeling (FDM). These technologies enable printing with various materials such as nylon, plastic, and metal, catering to the diverse needs of industries including industrial manufacturing, healthcare, automotive, aerospace, and consumer goods. Additionally, HPRT offers comprehensive 3D printing post-processing solutions, including dyeing treatment and powder cleaning processing equipment."
                    : 'Công nghệ sản xuất bồi đắp (in 3D) của HPRT bao gồm Thiêu kết phun chọn lọc (SJF), Nóng chảy laser chọn lọc (SLM), Quang trùng hợp lập thể (SLA), Truyền sáng chọn lọc (LCD), Xử lý ánh sáng số (DLP) và Đùn sợi nhựa nóng chảy (FDM). Các công nghệ này cho phép in trên nhiều vật liệu như nylon, nhựa kỹ thuật và kim loại, đáp ứng nhu cầu đa dạng từ sản xuất công nghiệp, y tế, ô tô, hàng không vũ trụ đến hàng tiêu dùng. Ngoài ra, HPRT còn cung cấp giải pháp xử lý hậu kỳ in 3D toàn diện như thiết bị nhuộm màu và làm sạch bột tự động.'; ?></p>
            </div>
        </div>

        <!-- Tabs -->
        <div class="Classification" role="tablist">
            <button type="button" class="btn selected" data-cat="category1" onclick="hprtShowAmCategory('category1', this)">
                <strong>SJF</strong>
            </button>
            <button type="button" class="btn" data-cat="category2" onclick="hprtShowAmCategory('category2', this)">
                <strong>SLA</strong>
            </button>
            <button type="button" class="btn" data-cat="category3" onclick="hprtShowAmCategory('category3', this)">
                <strong>SLM</strong>
            </button>
            <button type="button" class="btn" data-cat="category4" onclick="hprtShowAmCategory('category4', this)">
                <strong>FDM</strong>
            </button>
            <button type="button" class="btn" data-cat="category5" onclick="hprtShowAmCategory('category5', this)">
                <strong><?php echo $is_en ? 'Post-processing' : 'Xử lý hậu kỳ'; ?></strong>
            </button>
        </div>

        <!-- Category 1: SJF -->
        <div class="category active" id="category1">
            <a href="<?php echo esc_url($u_sjf_p380); ?>">
                <div class="product-single">
                    <div class="product-img">
                        <img src="<?php echo esc_url($img_base . 'SJF-P380.png'); ?>" alt="SJF-P380">
                    </div>
                    <div class="product-id">
                        <h3>SJF-P380</h3>
                        <p><?php echo $is_en
                            ? 'Industrial-grade Additive Manufacturing Equipment Selective Jet Fusion Technology'
                            : 'Thiết bị in 3D công nghiệp công nghệ thiêu kết phun chọn lọc (Selective Jet Fusion)'; ?></p>
                        <div class="more"><span><?php echo $is_en ? 'Learn More >' : 'Tìm hiểu thêm >'; ?></span></div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Category 2: SLA (DLP-D192 & LCD-L228) -->
        <div class="category" id="category2">
            <div class="Product-2">
                <div class="product-2">
                    <a href="<?php echo esc_url($u_dlp_d192); ?>">
                        <div class="product-img">
                            <img src="<?php echo esc_url($img_base . 'DLP-D192.PNG'); ?>" alt="DLP-D192">
                        </div>
                        <h3>DLP-D192</h3>
                        <p><?php echo $is_en
                            ? 'Industrial-grade Additive Manufacturing Equipment Digital Light Processing Technology'
                            : 'Thiết bị in 3D công nghiệp công nghệ xử lý ánh sáng số (DLP)'; ?></p>
                        <div class="more"><span><?php echo $is_en ? 'Learn More >' : 'Tìm hiểu thêm >'; ?></span></div>
                    </a>
                </div>
                <div class="product-2">
                    <a href="<?php echo esc_url($u_lcd_l228); ?>">
                        <div class="product-img">
                            <img src="<?php echo esc_url($img_base . 'LCD-L228.PNG'); ?>" alt="LCD-L228">
                        </div>
                        <h3>LCD-L228</h3>
                        <p><?php echo $is_en
                            ? 'Commercial-grade Additive Manufacturing Equipment Selective Area Light Transmission Technology'
                            : 'Thiết bị in 3D thương mại công nghệ truyền sáng chọn lọc vùng (LCD)'; ?></p>
                        <div class="more"><span><?php echo $is_en ? 'Learn More >' : 'Tìm hiểu thêm >'; ?></span></div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Category 3: SLM -->
        <div class="category" id="category3">
            <a href="<?php echo esc_url($u_slm_s480); ?>">
                <div class="product-single">
                    <div class="product-img">
                        <img src="<?php echo esc_url($img_base . 'SLM-S480.PNG'); ?>" alt="SLM-S480">
                    </div>
                    <div class="product-id">
                        <h3>SLM-S480</h3>
                        <p><?php echo $is_en
                            ? 'Industrial-grade Additive Manufacturing Equipment Selective Laser Melting Technology'
                            : 'Thiết bị in 3D kim loại công nghiệp công nghệ nóng chảy laser chọn lọc (SLM)'; ?></p>
                        <div class="more"><span><?php echo $is_en ? 'Learn More >' : 'Tìm hiểu thêm >'; ?></span></div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Category 4: FDM -->
        <div class="category" id="category4">
            <div class="Product-2">
                <div class="product-2">
                    <a href="<?php echo esc_url($u_fdm_f110); ?>">
                        <div class="product-img">
                            <img src="<?php echo esc_url($img_base . 'FDM-F110.PNG'); ?>" alt="FDM-F110">
                        </div>
                        <h3>FDM-F110</h3>
                        <p><?php echo $is_en
                            ? 'Consumer-grade Additive Manufacturing Equipment Fused Deposition Modeling Technology'
                            : 'Máy in 3D cá nhân công nghệ đùn sợi nhựa nóng chảy (FDM)'; ?></p>
                        <div class="more"><span><?php echo $is_en ? 'Learn More >' : 'Tìm hiểu thêm >'; ?></span></div>
                    </a>
                </div>
                <div class="product-2">
                    <a href="<?php echo esc_url($u_fdm_f210); ?>">
                        <div class="product-img">
                            <img src="<?php echo esc_url($img_base . 'FDM-F210.PNG'); ?>" alt="FDM-F210">
                        </div>
                        <h3>FDM-F210</h3>
                        <p><?php echo $is_en
                            ? 'Consumer-grade Additive Manufacturing Equipment Fused Deposition Modeling Technology'
                            : 'Máy in 3D để bàn độ chính xác cao công nghệ FDM'; ?></p>
                        <div class="more"><span><?php echo $is_en ? 'Learn More >' : 'Tìm hiểu thêm >'; ?></span></div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Category 5: Post-processing -->
        <div class="category" id="category5">
            <div class="Product-2">
                <div class="product-2">
                    <a href="<?php echo esc_url($u_ham_pc800); ?>">
                        <div class="product-img">
                            <img src="<?php echo esc_url($img_base . 'HAM-PC800.PNG'); ?>" alt="HAM-PC800">
                        </div>
                        <h3>HAM-PC800</h3>
                        <p><?php echo $is_en
                            ? 'Automated Powder Cleaning & Processing Equipment'
                            : 'Thiết bị làm sạch & xử lý bột in 3D tự động'; ?></p>
                        <div class="more"><span><?php echo $is_en ? 'Learn More >' : 'Tìm hiểu thêm >'; ?></span></div>
                    </a>
                </div>
                <div class="product-2">
                    <a href="<?php echo esc_url($u_ham_pd400); ?>">
                        <div class="product-img">
                            <img src="<?php echo esc_url($img_base . 'HAM-PD400.PNG'); ?>" alt="HAM-PD400">
                        </div>
                        <h3>HAM-PD400</h3>
                        <p><?php echo $is_en
                            ? 'Intelligent Deep Dyeing Treatment Equipment'
                            : 'Thiết bị nhuộm màu sâu thông minh cho sản phẩm in 3D'; ?></p>
                        <div class="more"><span><?php echo $is_en ? 'Learn More >' : 'Tìm hiểu thêm >'; ?></span></div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. 3D Printer Video -->
    <section class="YTB">
        <div class="title-h2">
            <h2><?php echo $is_en ? '3D Printer Video' : 'Video máy in 3D HPRT'; ?></h2>
            <i></i>
        </div>
        <div class="ytb">
            <ul>
                <li>
                    <iframe src="https://www.youtube.com/embed/rNNS1We9VzA" title="HPRT 3D Printer Video 1" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
                </li>
                <li>
                    <iframe src="https://www.youtube.com/embed/yUbCBLSwrmM" title="HPRT 3D Printer Video 2" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
                </li>
                <li>
                    <iframe src="https://www.youtube.com/embed/dEB5cYeblYw" title="HPRT 3D Printer Video 3" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
                </li>
                <li>
                    <iframe src="https://www.youtube.com/embed/DnhzvF3p8n4" title="HPRT 3D Printer Video 4" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
                </li>
            </ul>
        </div>
    </section>

    <!-- 4. 3D Printing Technology -->
    <section class="technics">
        <div class="title-h2">
            <h2><?php echo $is_en ? '3D Printing Technology' : 'Công nghệ in 3D'; ?></h2>
            <i></i>
        </div>
        <div class="software-iot">
            <ul class="iot">
                <li>
                    <div class="iot-only">
                        <div class="only-img"><img src="<?php echo esc_url($img_base . 'img-a.png'); ?>" alt="Selective Jet Fusion"></div>
                        <div class="only-txt">
                            <div class="only-title">
                                <h4><?php echo $is_en ? 'Selective Jet Fusion (SJF) Technology' : 'Công nghệ Thiêu kết phun chọn lọc (SJF)'; ?></h4>
                                <p><?php echo $is_en
                                    ? 'Material: Nylon. Characteristics: High strength, good toughness, and heat resistance up to 120°C'
                                    : 'Vật liệu: Nylon. Đặc tính: Độ bền cơ học cao, dẻo dai tốt và chịu nhiệt lên đến 120°C'; ?></p>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="iot-only">
                        <div class="only-img"><img src="<?php echo esc_url($img_base . 'img-b.png'); ?>" alt="Stereolithography"></div>
                        <div class="only-txt">
                            <div class="only-title">
                                <h4><?php echo $is_en ? 'Stereolithography (SLA) Technology' : 'Công nghệ Quang trùng hợp lập thể (SLA)'; ?></h4>
                                <p><?php echo $is_en
                                    ? 'Post-processing options: Polishing, coloring, UV treatment, and more'
                                    : 'Tùy chọn hậu kỳ: Đánh bóng, sơn màu, xử lý UV và nhiều phương pháp hoàn thiện bề mặt'; ?></p>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="iot-only">
                        <div class="only-img"><img src="<?php echo esc_url($img_base . 'img-c.png'); ?>" alt="Digital Light Processing"></div>
                        <div class="only-txt">
                            <div class="only-title">
                                <h4><?php echo $is_en ? 'Digital Light Processing (DLP) Technology' : 'Công nghệ Xử lý ánh sáng số (DLP)'; ?></h4>
                                <p><?php echo $is_en
                                    ? 'Characteristics: High printing precision, high resolution, and smooth surface finish'
                                    : 'Đặc tính: Độ chính xác in rất cao, độ phân giải mịn và bề mặt hoàn thiện láng bóng'; ?></p>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="iot-only">
                        <div class="only-img"><img src="<?php echo esc_url($img_base . 'img-d.png'); ?>" alt="Selective Laser Melting"></div>
                        <div class="only-txt">
                            <div class="only-title">
                                <h4><?php echo $is_en ? 'Selective Laser Melting (SLM) Technology' : 'Công nghệ Nóng chảy laser chọn lọc (SLM)'; ?></h4>
                                <p><?php echo $is_en
                                    ? 'Characteristics: Low density, high strength, good corrosion resistance, and excellent castability'
                                    : 'Đặc tính: Trọng lượng nhẹ, cường độ chịu lực cao, chống ăn mòn tốt và kết cấu kim loại đồng nhất'; ?></p>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </section>

    <!-- 5. 3D Printing Service Provider -->
    <section class="Service-3d">
        <div class="title-h2">
            <h2><?php echo $is_en ? '3D Printing Service Provider' : 'Nhà cung cấp dịch vụ in 3D'; ?></h2>
            <i></i>
        </div>
        <div class="service">
            <div class="service-txt">
                <p><?php echo $is_en
                    ? 'As a leading professional 3D printer developer and manufacturer in China, HPRT not only provides equipment but also offers comprehensive 3D printing services. Our company has independently developed a range of high-end 3D printing equipment, positioning us at the forefront of the industry in both technology and scale. We are committed to delivering high-quality, efficient 3D printing services for prototype models.'
                    : 'Là nhà phát triển và sản xuất máy in 3D chuyên nghiệp hàng đầu, HPRT không chỉ cung cấp thiết bị mà còn cung cấp dịch vụ gia công in 3D toàn diện. Chúng tôi tự chủ công nghệ phát triển các dòng máy in 3D cao cấp, dẫn đầu về quy mô lẫn năng lực kỹ thuật, cam kết mang đến dịch vụ tạo mẫu nhanh chất lượng cao và tối ưu chi phí.'; ?></p>
                <p><?php echo $is_en
                    ? "HPRT's 3D printing technology is widely applied across various sectors of the manufacturing industry. Particularly during the product development stage, 3D printed prototypes can significantly reduce the risks associated with direct mold opening and allow for effective validation before mass production. This service is ideal for key preliminary activities such as exhibitions, appearance and functionality verification, and market promotion. Additionally, HPRT offers personalized customization and small-batch production services to meet the diverse needs of our customers."
                    : 'Công nghệ in 3D của HPRT được ứng dụng rộng rãi trong nhiều ngành sản xuất. Đặc biệt ở giai đoạn R&D sản phẩm, mẫu in 3D giúp giảm đáng kể rủi ro khi mở khuôn trực tiếp và kiểm chứng thiết kế trước sản xuất hàng loạt — lý tưởng cho trưng bày triển lãm, kiểm tra ngoại quan, chức năng và xúc tiến thị trường, đồng thời hỗ trợ sản xuất tùy biến lô nhỏ.'; ?></p>
            </div>
            <div class="service-h3">
                <h3><?php echo $is_en ? '3D Printing Service Process' : 'Quy trình dịch vụ in 3D'; ?></h3>
                <i></i>
            </div>
            <div class="service-process-img">
                <img src="<?php echo esc_url($img_base . 'service-img-1.png'); ?>" alt="3D Printing Service Process">
            </div>
        </div>
    </section>

    <!-- 6. Software -->
    <section class="Software-3d">
        <div class="title-h2">
            <h2><?php echo $is_en ? 'Software' : 'Phần mềm điều khiển & quản lý'; ?></h2>
            <i></i>
        </div>

        <!-- Hanin 3D -->
        <div class="software">
            <div class="software-h3">
                <h3>Hanin 3D</h3>
                <i></i>
                <p><?php echo $is_en
                    ? 'Hanin 3D is a convenient and user-friendly 3D printing software that features a rich model library and cloud slicing, supporting remote printing and photo printing. It allows everyone to create and print 3D objects, enjoying the fun and charm of intelligent 3D printing.'
                    : 'Hanin 3D là phần mềm in 3D thân thiện, tích hợp kho mô hình phong phú và cắt lớp đám mây (cloud slicing), hỗ trợ in từ xa và tạo mẫu từ ảnh chụp, giúp mọi người dễ dàng sáng tạo và in vật thể 3D thông minh.'; ?></p>
            </div>
            <div class="software-bottom">
                <div class="left">
                    <div class="left-txt">
                        <h3>Hanin 3D</h3>
                        <p><?php echo $is_en ? 'Suitable for F110, F210 and other consumer-grade 3D printers' : 'Phù hợp cho F110, F210 và các máy in 3D phổ thông khác'; ?></p>
                    </div>
                    <ul class="advantage">
                        <li>
                            <div class="advantage-only">
                                <div class="advantage-img"><img src="<?php echo esc_url($img_base . 'img-c-1.png'); ?>" alt="Convenient Operation"></div>
                                <div class="advantage-title"><h4><?php echo $is_en ? 'Convenient Operation' : 'Vận hành dễ dàng'; ?></h4></div>
                            </div>
                        </li>
                        <li>
                            <div class="advantage-only">
                                <div class="advantage-img"><img src="<?php echo esc_url($img_base . 'img-c-2.png'); ?>" alt="Massive Model Library"></div>
                                <div class="advantage-title"><h4><?php echo $is_en ? 'Massive Model Library' : 'Kho mô hình khổng lồ'; ?></h4></div>
                            </div>
                        </li>
                        <li>
                            <div class="advantage-only">
                                <div class="advantage-img"><img src="<?php echo esc_url($img_base . 'img-c-3.png'); ?>" alt="Self-timer Modeling"></div>
                                <div class="advantage-title"><h4><?php echo $is_en ? 'Support Self-timer Modeling and Printing' : 'Hỗ trợ tạo mẫu từ ảnh & in ngay'; ?></h4></div>
                            </div>
                        </li>
                        <li>
                            <div class="advantage-only">
                                <div class="advantage-img"><img src="<?php echo esc_url($img_base . 'img-c-4.png'); ?>" alt="Real-time Monitoring"></div>
                                <div class="advantage-title"><h4><?php echo $is_en ? 'Printing Status Real-time Monitoring' : 'Giám sát trạng thái in thời gian thực'; ?></h4></div>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="right">
                    <div class="software-img"><img src="<?php echo esc_url($img_base . 'software-img.PNG'); ?>" alt="Hanin 3D Software"></div>
                </div>
            </div>
        </div>

        <!-- SJF-P380 PRINTING SYSTEM -->
        <div class="software">
            <div class="software-h3">
                <h3>SJF-P380 PRINTING SYSTEM</h3>
                <i></i>
                <p><?php echo $is_en
                    ? "The SJF-P380 system is an integrated hardware and software solution tailored for Hanin's industrial 3D printing technology. This system integrates multiple efficient software applications, supporting the monitoring and optimization of the entire process from design to production. It helps customers improve production efficiency, reduce production costs, and ensure the excellence of product quality."
                    : 'Hệ thống SJF-P380 là giải pháp tích hợp phần cứng và phần mềm chuyên biệt cho công nghệ in 3D công nghiệp của Hanin, hỗ trợ giám sát và tối ưu toàn bộ quy trình từ thiết kế đến sản xuất nhằm nâng cao hiệu suất, giảm chi phí và đảm bảo chất lượng sản phẩm vượt trội.'; ?></p>
            </div>
            <div class="software-bottom">
                <div class="right">
                    <div class="software-img"><img src="<?php echo esc_url($img_base . 'img-pc-3.png'); ?>" alt="SJF-P380 Printing System"></div>
                </div>
                <div class="left">
                    <div class="left-txt">
                        <h3>SJF-P380 PRINTING SYSTEM</h3>
                        <p><?php echo $is_en ? 'Suitable for SJF-P380 and other industrial-grade 3D printers' : 'Phù hợp cho SJF-P380 và các máy in 3D công nghiệp khác'; ?></p>
                    </div>
                    <ul class="advantage">
                        <li><div class="advantage-only"><div class="advantage-title"><p>● <?php echo $is_en ? 'Printer System' : 'Hệ thống máy in'; ?></p></div></div></li>
                        <li><div class="advantage-only"><div class="advantage-title"><p>● <?php echo $is_en ? 'Processing Station System' : 'Hệ thống trạm xử lý'; ?></p></div></div></li>
                        <li><div class="advantage-only"><div class="advantage-title"><p>● <?php echo $is_en ? 'Slicing and Packaging Tools' : 'Công cụ cắt lớp & đóng gói'; ?></p></div></div></li>
                        <li><div class="advantage-only"><div class="advantage-title"><p>● <?php echo $is_en ? 'Printing Management Tool' : 'Công cụ quản lý lệnh in'; ?></p></div></div></li>
                        <li>
                            <div class="advantage-only">
                                <div class="advantage-img"><img src="<?php echo esc_url($img_base . 'img-pc-1.png'); ?>" alt="System Home"></div>
                                <div class="advantage-title"><h4><?php echo $is_en ? 'System Home' : 'Trang chủ hệ thống'; ?></h4></div>
                            </div>
                        </li>
                        <li>
                            <div class="advantage-only">
                                <div class="advantage-img"><img src="<?php echo esc_url($img_base . 'img-pc-2.png'); ?>" alt="Equipment Information"></div>
                                <div class="advantage-title"><h4><?php echo $is_en ? 'Equipment Information' : 'Thông tin thiết bị'; ?></h4></div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Hanin 3D Industrial IoT Platform -->
        <div class="software">
            <div class="software-h3">
                <h3><?php echo $is_en ? 'Hanin 3D Industrial IoT Platform' : 'Nền tảng IoT Công nghiệp Hanin 3D'; ?></h3>
                <i></i>
                <p><?php echo $is_en
                    ? 'The Hanin Industrial IoT Platform is applied in the field of industrial manufacturing, utilizing internet and IoT technologies to achieve automation, intelligence, and networking in enterprise manufacturing. The platform connects 3D printers and associated devices, enabling data collection, transmission, processing, storage, and analysis. It also supports remote control and monitoring of equipment, providing comprehensive services and support for enterprise production and manufacturing.'
                    : 'Nền tảng IoT Công nghiệp Hanin ứng dụng công nghệ Internet vạn vật để tự động hóa và kết nối thông minh dây chuyền sản xuất, liên kết đồng bộ các máy in 3D và thiết bị phụ trợ nhằm thu thập, phân tích dữ liệu, điều khiển và giám sát từ xa cho doanh nghiệp.'; ?></p>
            </div>
            <div class="software-iot">
                <ul class="iot">
                    <?php
                    $iot_items = [
                        ['img' => 'img-1.png', 't_en' => 'Remote Firmware Upgrade', 'd_en' => 'Supports equipment remote system update to reduce operation costs', 't_vi' => 'Nâng cấp Firmware từ xa', 'd_vi' => 'Hỗ trợ cập nhật hệ thống thiết bị từ xa giúp giảm chi phí vận hành'],
                        ['img' => 'img-2.png', 't_en' => 'Data Acquisition', 'd_en' => 'Supports the acquisition of a variety of sensor data', 't_vi' => 'Thu thập dữ liệu', 'd_vi' => 'Hỗ trợ thu thập đa dạng dữ liệu từ hệ thống cảm biến'],
                        ['img' => 'img-3.png', 't_en' => 'Data Analysis', 'd_en' => 'Supports data visualization, such as data anomaly detection', 't_vi' => 'Phân tích dữ liệu', 'd_vi' => 'Hỗ trợ trực quan hóa dữ liệu và phát hiện bất thường kịp thời'],
                        ['img' => 'img-4.png', 't_en' => 'Private Deployment', 'd_en' => 'Supports enterprise-level private deployment system', 't_vi' => 'Triển khai nội bộ', 'd_vi' => 'Hỗ trợ triển khai hệ thống máy chủ riêng cấp doanh nghiệp'],
                        ['img' => 'img-5.png', 't_en' => 'Device Access Management', 'd_en' => 'Provides device registration, authentication, supports unified management of multiple devices', 't_vi' => 'Quản lý truy cập thiết bị', 'd_vi' => 'Đăng ký, xác thực và quản lý tập trung nhiều thiết bị cùng lúc'],
                        ['img' => 'img-6.png', 't_en' => 'Data Security', 'd_en' => 'Adopts advanced encryption technology to protect data security', 't_vi' => 'Bảo mật dữ liệu', 'd_vi' => 'Áp dụng công nghệ mã hóa tiên tiến để bảo vệ an toàn dữ liệu'],
                        ['img' => 'img-7.png', 't_en' => 'User Rights Management', 'd_en' => 'Supports setting strict access control policies', 't_vi' => 'Phân quyền người dùng', 'd_vi' => 'Hỗ trợ thiết lập chính sách kiểm soát truy cập chặt chẽ'],
                        ['img' => 'img-8.png', 't_en' => 'Fault Alarm Push', 'd_en' => 'Pushes the alarm information in time when the equipment is faulty or abnormal', 't_vi' => 'Cảnh báo lỗi tức thời', 'd_vi' => 'Gửi thông báo cảnh báo ngay khi thiết bị gặp sự cố hoặc bất thường'],
                    ];
                    foreach ($iot_items as $item) : ?>
                        <li>
                            <div class="iot-only">
                                <div class="only-img"><img src="<?php echo esc_url($img_base . $item['img']); ?>" alt="<?php echo esc_attr($is_en ? $item['t_en'] : $item['t_vi']); ?>"></div>
                                <div class="only-txt">
                                    <div class="only-title"><h4><?php echo esc_html($is_en ? $item['t_en'] : $item['t_vi']); ?></h4></div>
                                    <div class="only-p"><p><?php echo esc_html($is_en ? $item['d_en'] : $item['d_vi']); ?></p></div>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </section>

    <!-- 7. About Hanin 3D -->
    <section class="About-3d">
        <div class="title-h2">
            <h2><?php echo $is_en ? 'About Hanin 3D' : 'Về Hanin 3D'; ?></h2>
            <i></i>
        </div>
        <div class="about">
            <div class="about-text">
                <p><?php echo $is_en
                    ? 'Xiamen Hanin Co., Ltd. is a national high-tech enterprise specializing in the research and development, production, sales, and service of printing equipment, dedicated to becoming a global leader in the printing industry. With its independently developed core precision technology, it has won honors such as "National Specialized, Refined, and New \'Little Giant\' Enterprise," "National Service-oriented Manufacturing Demonstration Enterprise," and "National Manufacturing Single Champion Demonstration Enterprise," as well as important awards like the "German Red Dot Best Design Award" and the "China Patent Award." Additionally, it has established industry-academia research institutes with several scientific research institutions, becoming an industry pioneer.'
                    : 'Xiamen Hanin Co., Ltd. là doanh nghiệp công nghệ cao cấp quốc gia chuyên nghiên cứu, phát triển, sản xuất và cung cấp dịch vụ thiết bị in ấn toàn cầu. Với công nghệ lõi chính xác tự chủ, công ty đã đạt nhiều danh hiệu uy tín cùng các giải thưởng quốc tế như German Red Dot Best Design Award và China Patent Award, đồng thời hợp tác xây dựng các viện nghiên cứu chuyên sâu cùng nhiều tổ chức khoa học.'; ?></p>
                <p><?php echo $is_en
                    ? 'Hanin Additive Manufacturing Division integrates the research and development, production, and sales of 3D printers and consumables, flexible printing services, and industrial printing software support to provide comprehensive additive manufacturing solutions. Focusing on technologies such as powder bed fusion, laser sintering, and photopolymerization, the product line includes consumer-grade and industrial-grade 3D printers, supporting consumables, software, and solutions. Adhering to a "multi-technology, collaborative development" approach, it actively promotes the application of additive manufacturing technologies in aerospace, automotive, medical, mold, and education fields, meeting the diverse needs of different customers, helping enterprises reduce costs and increase efficiency, and enabling personalized customization.'
                    : 'Khối Sản xuất Bồi đắp Hanin tích hợp R&D, sản xuất máy in 3D, vật tư tiêu hao, dịch vụ in linh hoạt và phần mềm công nghiệp để cung cấp giải pháp in 3D toàn diện. Tập trung vào các công nghệ thiêu kết bột, thiêu kết laser và quang trùng hợp, danh mục sản phẩm trải rộng từ máy in 3D cá nhân đến công nghiệp, ứng dụng mạnh mẽ trong hàng không vũ trụ, ô tô, y tế, khuôn mẫu và giáo dục.'; ?></p>
            </div>
        </div>
    </section>

    <!-- 8. Application Scenarios -->
    <section class="technics">
        <div class="title-h2">
            <h2><?php echo $is_en ? 'Application Scenarios' : 'Kịch bản ứng dụng'; ?></h2>
            <i></i>
            <p><?php echo $is_en
                ? 'The application industries include aerospace and automotive manufacturing, consumer 3C products, dentistry, medical, education, industrial applications, art design, toys, and figurines.'
                : 'Các ngành ứng dụng bao gồm hàng không vũ trụ và sản xuất ô tô, sản phẩm điện tử tiêu dùng 3C, nha khoa, y tế, giáo dục, công nghiệp chế tạo, thiết kế mỹ thuật, đồ chơi và mô hình.'; ?></p>
        </div>
        <div class="software-iot">
            <ul class="iot">
                <?php
                $scenarios = ['img-y-a.png', 'img-y-b.png', 'img-y-3C.png', 'img-y-c.png', 'img-y-d.png', 'img-y-e.png', 'img-y-f.png', 'img-y-g.png'];
                foreach ($scenarios as $s_img) : ?>
                    <li>
                        <div class="iot-only">
                            <div class="only-img"><img src="<?php echo esc_url($img_base . $s_img); ?>" alt="3D Printing Application"></div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- 9. Inquiry Form -->
    <section class="hprt-am-inquiry" id="inquiry-form">
        <div class="hprt-am-inquiry-box">
            <h2><?php echo $is_en ? 'SEND INQUIRY NOW' : 'Gửi yêu cầu tư vấn & báo giá'; ?></h2>
            <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                <input type="hidden" name="action" value="hprt_vn_submit_inquiry">
                <?php wp_nonce_field('hprt_vn_inquiry_nonce', '_wpnonce'); ?>
                <input type="hidden" name="product_interest" value="Additive Manufacturing">
                <div class="hprt-am-form-row">
                    <label><?php echo $is_en ? 'Branch:' : 'Chi nhánh:'; ?></label>
                    <select name="branch" required>
                        <?php hprt_vn_render_branch_options(true); ?>
                    </select>
                </div>
                <div class="hprt-am-form-row">
                    <label><?php echo $is_en ? 'Full Name *:' : 'Họ và tên *:'; ?></label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="hprt-am-form-row">
                    <label><?php echo $is_en ? 'E-mail *:' : 'Email *:'; ?></label>
                    <input type="email" name="email" required>
                </div>
                <div class="hprt-am-form-row">
                    <label><?php echo $is_en ? 'Company:' : 'Công ty:'; ?></label>
                    <input type="text" name="company">
                </div>
                <div class="hprt-am-form-row">
                    <label><?php echo $is_en ? 'Message *:' : 'Nội dung yêu cầu *:'; ?></label>
                    <textarea name="message" required></textarea>
                </div>
                <button type="submit" class="hprt-am-submit"><?php echo $is_en ? 'Send' : 'Gửi yêu cầu'; ?></button>
            </form>
        </div>
    </section>

</main>

<script>
function hprtShowAmCategory(categoryId, btnEl) {
    var categories = document.querySelectorAll('.hprt-am-page .category');
    categories.forEach(function(cat) {
        cat.classList.remove('active');
    });
    var target = document.getElementById(categoryId);
    if (target) {
        target.classList.add('active');
    }
    var buttons = document.querySelectorAll('.hprt-am-page .Classification .btn');
    buttons.forEach(function(btn) {
        btn.classList.remove('selected');
    });
    if (btnEl) {
        btnEl.classList.add('selected');
    }
}
</script>

<?php
get_footer();
