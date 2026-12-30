<?php
/**
 * Position Printing Machine DA188SL POS Landing Page (Bilingual VI / EN)
 * Matches https://www.hprt.com/Product/Position-Printing-Machine-DA188SLPOS.html
 */

get_header();

$is_en = (function_exists('hprt_lang') && hprt_lang() === 'en');
$img_base = get_template_directory_uri() . '/assets/images/da188slpos/';

$slides = array(
    array(
        'full'  => $img_base . 'jacquard-fabric-position-printing-by-Hanin-DA188SL-POS_2.jpg',
        'thumb' => $img_base . 'jacquard-fabric-position-printing-by-Hanin-DA188SL-POS.jpg',
        'alt'   => 'Jacquard fabric position printing by Hanin DA188SL POS',
    ),
    array(
        'full'  => $img_base . 'Hanin-DA188SL-POS-for-jacquard-printing_2.jpg',
        'thumb' => $img_base . 'Hanin-DA188SL-POS-for-jacquard-printing.jpg',
        'alt'   => 'Hanin DA188SL POS for jacquard printing',
    ),
    array(
        'full'  => $img_base . 'high-precision-printing-jacquard-by-Hanin-DA188SL-POS_2.jpg',
        'thumb' => $img_base . 'high-precision-printing-jacquard-by-Hanin-DA188SL-POS.jpg',
        'alt'   => 'High-precision printing jacquard by Hanin DA188SL POS',
    ),
    array(
        'full'  => $img_base . 'Flawless-printing-over-sequin-fabric-Hanin-DA188SL-POS_2.jpg',
        'thumb' => $img_base . 'Flawless-printing-over-sequin-fabric-Hanin-DA188SL-POS.jpg',
        'alt'   => 'Flawless printing over sequin fabric Hanin DA188SL POS',
    ),
);

$features = $is_en ? array(
    array('title' => 'High-Speed Printing', 'desc' => '16 Kyocera printheads deliver relentless speed: 250 m²/h in positioning mode and 540 m²/h for standard jobs.'),
    array('title' => 'High-Precision Visual Positioning', 'desc' => 'Proprietary vision system masters complex textures like jacquard, embroidery, sequins, and lace for a perfect print, every time.'),
    array('title' => 'Photo-Quality HD Imaging', 'desc' => 'Up to 1800dpi physical resolution renders intricate patterns with photographic detail and vibrant, true-to-life color.'),
    array('title' => 'Broad Media & Ink Compatibility', 'desc' => 'Use acid, reactive, or pigment inks to print on virtually any fabric—from cotton and silk to polyester and blends.'),
    array('title' => 'Intelligent Printhead Protection', 'desc' => 'An advanced sensor system protects expensive printheads from scratches and damage for worry-free production.'),
    array('title' => 'Automated & Effortless', 'desc' => 'From one-touch printhead maintenance to automated belt cleaning, the modular design simplifies daily tasks, reducing labor costs and minimizing downtime.'),
) : array(
    array('title' => 'Tốc độ in siêu cao', 'desc' => 'Trang bị 16 đầu in Kyocera mang lại tốc độ vượt trội: 250 m²/giờ ở chế độ in định vị và lên đến 540 m²/giờ cho tác vụ in tiêu chuẩn.'),
    array('title' => 'Định vị thị giác độ chính xác cao', 'desc' => 'Hệ thống thị giác độc quyền xử lý hoàn hảo các bề mặt dệt phức tạp như gấm jacquard, vải thêu, kim sa và ren cho bản in chuẩn xác tuyệt đối.'),
    array('title' => 'Hình ảnh HD chuẩn nhiếp ảnh', 'desc' => 'Độ phân giải vật lý lên tới 1800dpi tái tạo họa tiết tinh xảo sắc nét như ảnh chụp cùng màu sắc sống động, trung thực.'),
    array('title' => 'Tương thích đa dạng mực & chất liệu', 'desc' => 'Hỗ trợ mực axit, mực hoạt tính hoặc mực pigment để in trên hầu hết các loại vải — từ cotton, lụa tơ tằm đến polyester và vải pha.'),
    array('title' => 'Bảo vệ đầu in thông minh', 'desc' => 'Hệ thống cảm biến tiên tiến bảo vệ đầu in giá trị cao khỏi trầy xước và va chạm, giúp vận hành sản xuất an tâm liên tục.'),
    array('title' => 'Tự động hóa & Dễ vận hành', 'desc' => 'Từ bảo trì đầu in một chạm đến vệ sinh băng tải tự động, thiết kế mô-đun giúp đơn giản hóa thao tác hằng ngày, giảm chi phí nhân công và thời gian dừng máy.'),
);

$fabrics = $is_en ? array(
    array('title' => 'Jacquard Fabric Printing', 'img' => $img_base . 'Jacquard-Fabric-Printing.png', 'desc' => 'Precisely map intricate patterns onto woven textures, turning jacquard into high-end custom fabrics for European/American home textiles and designer apparel.'),
    array('title' => 'Embroidery Fabric Printing', 'img' => $img_base . 'Embroidery-Fabric-Printing.png', 'desc' => 'Our vision system and algorithms perfectly align prints with existing embroidery, enabling art-level, value-added printing for ethnic garments like Saris and Punjabi suits.'),
    array('title' => 'Sequin Fabric Printing', 'img' => $img_base . 'Sequin-Fabric-Printing.png', 'desc' => 'Accurately recognizes complex textures of sequins and metallic threads, enabling seamless pattern extension and precise adhesion. Perfect for luxury Saris, Lehengas, and costumes.'),
    array('title' => 'Lace Fabric Printing', 'img' => $img_base . 'Lace-Fabric-Printing.png', 'desc' => 'Achieve sharp, bleed-free printing on delicate openwork lace. Turn standard lace bases into exclusive designer fabrics favored by lingerie and bridal markets.'),
    array('title' => 'Double-Sided Silk Printing', 'img' => $img_base . 'Double-Sided-Silk-Printing.png', 'desc' => 'Achieves precise registration and color penetration for double-sided patterns on silk, perfect for printing premium scarves, ties, and luxury accessories.'),
) : array(
    array('title' => 'In định vị trên vải gấm Jacquard', 'img' => $img_base . 'Jacquard-Fabric-Printing.png', 'desc' => 'Ánh xạ chính xác họa tiết phức tạp lên bề mặt dệt nổi jacquard, biến vải gấm thành dòng vải thiết kế cao cấp cho nội thất và thời trang.'),
    array('title' => 'In định vị trên vải thêu', 'img' => $img_base . 'Embroidery-Fabric-Printing.png', 'desc' => 'Hệ thống thị giác và thuật toán căn chỉnh chuẩn xác từng đường thêu có sẵn, nâng tầm giá trị nghệ thuật cho trang phục truyền thống và thời trang cao cấp.'),
    array('title' => 'In trên vải đính kim sa (Sequin)', 'img' => $img_base . 'Sequin-Fabric-Printing.png', 'desc' => 'Nhận diện chính xác bề mặt kim sa và chỉ kim loại, giúp họa tiết nối liền mạch và bám mực chuẩn xác cho đầm dạ hội, trang phục biểu diễn.'),
    array('title' => 'In trên vải ren (Lace)', 'img' => $img_base . 'Lace-Fabric-Printing.png', 'desc' => 'In sắc nét, không lem nhòe trên nền vải ren đục lỗ tinh tế. Biến vải ren tiêu chuẩn thành chất liệu độc quyền cho thời trang cưới và nội y cao cấp.'),
    array('title' => 'In lụa tơ tằm hai mặt', 'img' => $img_base . 'Double-Sided-Silk-Printing.png', 'desc' => 'Đạt độ khớp vị trí và độ xuyên màu đồng đều cho họa tiết hai mặt trên lụa, lý tưởng để sản xuất khăn choàng, cà vạt và phụ kiện xa xỉ.'),
);

$pairs = $is_en ? array(
    array(
        'reversed' => false,
        'c_title'  => 'Challenge: Misprints & Misalignment',
        'c_desc'   => 'Traditional methods struggle with fabric distortion and complex patterns, leading to costly registration errors and misaligned prints.',
        's_title'  => 'Solution: Guaranteed Precision & Alignment',
        's_desc'   => 'Our advanced vision system scans the fabric, locks onto reference points, and compensates for any distortion in real-time, ensuring perfect alignment on every print.',
    ),
    array(
        'reversed' => true,
        'c_title'  => 'Challenge: Inconsistent & Inaccurate Color',
        'c_desc'   => 'Achieving consistent color across different batches is difficult. Reproducing unique or highly saturated brand colors accurately is a constant struggle.',
        's_title'  => 'Solution: Precise Color Management',
        's_desc'   => 'Integrates professional color management software to analyze and match design file colors, automatically generating color profiles and performing real-time calibration to ensure consistency.',
    ),
    array(
        'reversed' => false,
        'c_title'  => 'Challenge: Production Bottlenecks & Delays',
        'c_desc'   => 'Time-consuming pre-production tasks like screen making and equipment calibration; slow printing speeds on traditional machines for complex patterns.',
        's_title'  => 'Solution: Accelerated Production Workflow',
        's_desc'   => 'Features a quick pattern changeover system and automatic parameter settings, shortening prep time. Advanced drive and mechanical systems enable high-speed, stable printing.',
    ),
    array(
        'reversed' => true,
        'c_title'  => 'Challenge: Wasted Materials & Rising Costs',
        'c_desc'   => 'High defect rates due to precision and color issues lead to wasted raw materials. Frequent maintenance and high operator skill requirements drive up costs.',
        's_title'  => 'Solution: Reduced Waste & Lower Costs',
        's_desc'   => 'Reduces defect rates through high-precision printing and color management, minimizing material waste. High automation lowers labor dependence and maintenance downtime.',
    ),
) : array(
    array(
        'reversed' => false,
        'c_title'  => 'Thách thức: In sai lệch & Lệch khớp họa tiết',
        'c_desc'   => 'Phương pháp truyền thống gặp khó khăn trước độ co giãn của vải và họa tiết phức tạp, dẫn đến lỗi căn chỉnh và phế phẩm tốn kém.',
        's_title'  => 'Giải pháp: Định vị chuẩn xác tuyệt đối',
        's_desc'   => 'Hệ thống thị giác quét bề mặt vải, khóa điểm tham chiếu và bù trừ biến dạng theo thời gian thực, đảm bảo bản in khớp hoàn hảo trên từng mét vải.',
    ),
    array(
        'reversed' => true,
        'c_title'  => 'Thách thức: Màu sắc thiếu đồng nhất',
        'c_desc'   => 'Khó duy trì màu sắc đồng đều giữa các lô sản xuất khác nhau; việc tái tạo các gam màu thương hiệu bão hòa cao luôn là bài toán khó.',
        's_title'  => 'Giải pháp: Quản trị màu sắc chuyên sâu',
        's_desc'   => 'Tích hợp phần mềm quản lý màu chuyên nghiệp tự động tạo profile màu và hiệu chuẩn thời gian thực, kiểm soát tỷ lệ mực chuẩn xác giữa mọi lô hàng.',
    ),
    array(
        'reversed' => false,
        'c_title'  => 'Thách thức: Tắc nghẽn & Chậm tiến độ',
        'c_desc'   => 'Tốn nhiều thời gian chế bản lưới và căn chỉnh thiết bị trước khi in; tốc độ máy truyền thống chậm với các mẫu có độ phân giải cao.',
        's_title'  => 'Giải pháp: Tăng tốc quy trình sản xuất',
        's_desc'   => 'Hệ thống chuyển đổi mẫu nhanh và cài đặt thông số tự động giúp rút ngắn thời gian chuẩn bị, kết hợp truyền động cơ khí chính xác cho tốc độ in ổn định.',
    ),
    array(
        'reversed' => true,
        'c_title'  => 'Thách thức: Lãng phí vật tư & Chi phí tăng cao',
        'c_desc'   => 'Tỷ lệ hàng lỗi cao do sai lệch vị trí và màu sắc gây lãng phí vải; bảo trì thường xuyên và yêu cầu thợ lành nghề làm tăng chi phí vận hành.',
        's_title'  => 'Giải pháp: Giảm phế phẩm & Tối ưu chi phí',
        's_desc'   => 'Giảm thiểu tối đa tỷ lệ lỗi nhờ in định vị chính xác, mức độ tự động hóa cao giúp giảm phụ thuộc nhân công và hạn chế thời gian dừng máy bảo trì.',
    ),
);
?>

<main class="hprt-da188slpos-page">
    <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/da188slpos.css?v=1.0'); ?>">

    <!-- Section 1: Hero -->
    <section class="dp-hero">
        <div class="dp-wrap">
            <div class="dp-hero-grid">
                <div class="dp-hero-text">
                    <?php if ($is_en) : ?>
                        <h1><span class="gradient-text">Positioning Printing</span><br>Digital Textile Printer DA188SL POS</h1>
                        <p class="dp-hero-sub"><strong>250 m²/hr</strong> visual positioning printing on jacquard, embroidery, sequins, lace, and silk fabrics.</p>
                        <a href="#inquiry-form" class="dp-cta-btn">Get a Quote</a>
                    <?php else : ?>
                        <h1><span class="gradient-text">In Định Vị Thị Giác</span><br>Máy In Vải Kỹ Thuật Số DA188SL POS</h1>
                        <p class="dp-hero-sub"><strong>250 m²/giờ</strong> in định vị thông minh trên vải gấm jacquard, vải thêu, kim sa, ren và lụa tơ tằm.</p>
                        <a href="#inquiry-form" class="dp-cta-btn">Nhận Báo Giá</a>
                    <?php endif; ?>
                </div>
                <div class="dp-hero-media">
                    <img src="<?php echo esc_url($img_base . 'Position-Printing-Machine-DA188SLPOS.png'); ?>" alt="Position Printing Machine DA188SL POS" class="hero-glow">
                    <div class="dp-specs-link-wrap">
                        <a href="#specs" class="dp-specs-link"><?php echo esc_html($is_en ? 'View Technical Specs' : 'Xem thông số kỹ thuật'); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Showcase Carousel -->
    <section class="dp-showcase">
        <div class="dp-wrap">
            <div class="dp-sec-head">
                <h2><?php echo esc_html($is_en ? 'DA188SL POS Position Printing Effects Showcase' : 'Hiệu Ứng In Định Vị Thực Tế Trên DA188SL POS'); ?></h2>
                <p><?php echo esc_html($is_en ? 'Witness how the DA188SL POS adds unparalleled value to your fabrics through flawless, precision-positioned printing.' : 'Trực quan hóa cách DA188SL POS gia tăng giá trị vượt trội cho từng thước vải nhờ công nghệ in định vị chuẩn xác.'); ?></p>
            </div>

            <div id="dp-carousel" class="dp-carousel-wrap">
                <div class="dp-carousel-main">
                    <div id="dp-main-stage" class="dp-carousel-stage">
                        <?php foreach ($slides as $i => $s) : ?>
                            <div class="dp-carousel-item <?php echo $i === 0 ? 'is-active' : 'is-hidden'; ?>">
                                <img src="<?php echo esc_url($s['full']); ?>" alt="<?php echo esc_attr($s['alt']); ?>">
                            </div>
                        <?php endforeach; ?>
                        <button id="dp-prev" type="button" class="dp-nav-btn dp-nav-prev" aria-label="Previous">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button id="dp-next" type="button" class="dp-nav-btn dp-nav-next" aria-label="Next">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
                <div class="dp-thumbs">
                    <?php foreach ($slides as $i => $s) : ?>
                        <button type="button" class="dp-thumb-btn <?php echo $i === 0 ? 'is-active' : ''; ?>" data-index="<?php echo (int) $i; ?>">
                            <img src="<?php echo esc_url($s['thumb']); ?>" alt="<?php echo esc_attr($s['alt']); ?>">
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div id="dp-lightbox" class="dp-lightbox" role="dialog" aria-modal="true">
        <button id="dp-lightbox-close" type="button" class="dp-lightbox-close" aria-label="Close">
            <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <img id="dp-lightbox-img" src="" alt="Preview">
    </div>

    <!-- Section 3: What is Digital Positioning Printing? -->
    <section id="tech-intro" class="dp-tech-intro">
        <div class="dp-wrap">
            <h2><?php echo esc_html($is_en ? 'What is Digital Positioning Printing?' : 'In Định Vị Kỹ Thuật Số Là Gì?'); ?></h2>
            <div class="dp-tech-grid">
                <div class="dp-tech-copy">
                    <?php if ($is_en) : ?>
                        <p>Digital Positioning Printing uses an HD industrial camera built into the digital printer to intelligently identify existing textures on fabrics like jacquard, embroidery, sequins, lace, or silk. A powerful computing system then performs fine-tuned, real-time calculations and corrections, directing the printheads to spray the design pattern onto the designated area with extreme accuracy, achieving a perfect fusion of pattern and texture.</p>
                        <h4>Core Capabilities:</h4>
                        <ul>
                            <li><strong>Visual Recognition:</strong> Automatically captures and locks onto the precise position of fabric textures.</li>
                            <li><strong>Real-time Correction:</strong> Microsecond-level dynamic adjustments ensure the printing coordinates are always correct.</li>
                            <li><strong>High-Precision Printing:</strong> Photo-quality detail, no color limitations, and complex patterns are formed in a single pass.</li>
                        </ul>
                    <?php else : ?>
                        <p>Công nghệ In Định Vị Kỹ Thuật Số sử dụng camera công nghiệp HD tích hợp trực tiếp trên máy in để nhận diện thông minh các hoa văn, kết cấu sẵn có trên vải gấm jacquard, vải thêu, kim sa, ren hoặc lụa. Hệ thống xử lý hiệu năng cao tính toán và hiệu chỉnh theo thời gian thực, điều khiển đầu in phun mực chính xác tuyệt đối vào vùng họa tiết chỉ định.</p>
                        <h4>Năng lực cốt lõi:</h4>
                        <ul>
                            <li><strong>Nhận diện thị giác (Visual Recognition):</strong> Tự động chụp và khóa chính xác tọa độ hoa văn dệt trên bề mặt vải.</li>
                            <li><strong>Hiệu chỉnh thời gian thực (Real-time Correction):</strong> Điều chỉnh động ở cấp độ micro-giây giúp tọa độ in luôn chuẩn xác.</li>
                            <li><strong>In độ chính xác cao:</strong> Chi tiết sắc nét chuẩn nhiếp ảnh, không giới hạn màu sắc, hoàn thiện họa tiết phức tạp chỉ trong một lượt in.</li>
                        </ul>
                    <?php endif; ?>
                </div>
                <div class="dp-video-wrap">
                    <iframe src="https://www.youtube.com/embed/xLPbvl11iIU" title="DA188SL POS Video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 4: Speed Advantage & ROI -->
    <section id="speed-advantage" class="dp-dark-sec">
        <div class="dp-wrap">
            <div class="dp-dark-head">
                <h2><?php echo esc_html($is_en ? 'DA188SL POS High-Speed Positioning Printer: Engineered for Profit' : 'Máy In Định Vị Tốc Độ Cao DA188SL POS: Tối Ưu Lợi Nhuận'); ?></h2>
                <p><?php echo esc_html($is_en ? 'Quantifiable benefits of the DA188SL POS, based on a 365x24 production model.' : 'Hiệu quả định lượng thực tế của DA188SL POS dựa trên mô hình vận hành 365 ngày × 24 giờ.'); ?></p>
            </div>

            <div class="dp-vs-row">
                <div class="dp-vs-card is-winner">
                    <h3>Hanin DA188SL POS</h3>
                    <p class="dp-vs-num gradient-text">250 <span><?php echo esc_html($is_en ? 'm²/hr' : 'm²/giờ'); ?></span></p>
                </div>
                <div class="dp-vs-badge">VS</div>
                <div class="dp-vs-card is-other">
                    <h3><?php echo esc_html($is_en ? 'Other Machines' : 'Máy thông thường'); ?></h3>
                    <p class="dp-vs-num">160 <span><?php echo esc_html($is_en ? 'm²/hr' : 'm²/giờ'); ?></span></p>
                </div>
            </div>

            <div class="dp-roi-grid">
                <div class="dp-roi-box">
                    <div class="dp-roi-icon">
                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="8" width="18" height="12" rx="2"/><path d="M7 4h10M5 6h14"/></svg>
                    </div>
                    <h3><?php echo esc_html($is_en ? 'Annual Production Increase' : 'Sản Lượng Tăng Thêm Hằng Năm'); ?></h3>
                    <p class="dp-roi-val">+780,000</p>
                    <p><?php echo esc_html($is_en ? 'm² / year, ushering in a new era of productivity' : 'm² / năm, mở ra chuẩn mực năng suất mới'); ?></p>
                </div>

                <div class="dp-roi-center">
                    <div class="dp-roi-circle">
                        <h3><?php echo esc_html($is_en ? 'Annual Benefits' : 'Lợi Ích Kinh Tế / Năm'); ?></h3>
                        <p>≈ $9,300</p>
                    </div>
                    <div class="dp-roi-sub">
                        <p><?php echo esc_html($is_en ? 'Labor Cost Savings ≈ $7,750' : 'Tiết kiệm nhân công ≈ $7,750'); ?></p>
                        <p><?php echo esc_html($is_en ? 'Electricity Savings ≈ $1,550' : 'Tiết kiệm điện năng ≈ $1,550'); ?></p>
                    </div>
                </div>

                <div class="dp-roi-box">
                    <div class="dp-roi-icon">
                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                    </div>
                    <h3><?php echo esc_html($is_en ? 'Productivity Boost' : 'Tăng Trưởng Năng Suất'); ?></h3>
                    <p class="dp-roi-val">+56%</p>
                    <p><?php echo esc_html($is_en ? 'Significantly higher output in the same amount of time' : 'Sản lượng vượt trội hơn hẳn trong cùng quỹ thời gian'); ?></p>
                </div>
            </div>

            <p class="dp-roi-note">
                <?php echo esc_html($is_en
                    ? '*Annual benefits based on a 365-day production model, comparing a 500,000-meter annual task, with labor at $7/hour and electricity at $0.14/kWh.'
                    : '*Số liệu tính toán dựa trên mô hình sản xuất 365 ngày với sản lượng 500.000 mét/năm, đơn giá nhân công $7/giờ và điện năng $0.14/kWh.'); ?>
            </p>
        </div>
    </section>

    <!-- Section 5: Features -->
    <section id="features" class="dp-features">
        <div class="dp-wrap">
            <div class="dp-sec-head">
                <h2><?php echo esc_html($is_en ? 'DA188SL POS: Beyond Positioning Printing' : 'DA188SL POS: Vượt Xa Giới Hạn In Định Vị'); ?></h2>
                <p><?php echo esc_html($is_en ? 'High-volume, stable, and exceptional textile printing.' : 'Giải pháp in vải công suất lớn, ổn định và chất lượng vượt trội.'); ?></p>
            </div>
            <div class="dp-feat-grid">
                <?php foreach ($features as $f) : ?>
                    <div class="dp-feat-card">
                        <h3><?php echo esc_html($f['title']); ?></h3>
                        <p><?php echo esc_html($f['desc']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Section 6: Applicable Fabrics -->
    <section id="samples" class="dp-samples">
        <div class="dp-wrap">
            <div class="dp-sec-head">
                <h2><?php echo esc_html($is_en ? 'Applicable Fabrics' : 'Các Loại Vải Ứng Dụng'); ?></h2>
                <p><?php echo esc_html($is_en ? 'Digital printing on jacquard, embroidery, sequins, and lace fabrics, as well as double-sided printing on silk.' : 'In kỹ thuật số định vị trên vải gấm jacquard, vải thêu, kim sa, ren cũng như in lụa hai mặt.'); ?></p>
            </div>
            <div class="dp-samples-grid">
                <?php foreach ($fabrics as $fab) : ?>
                    <div class="dp-sample-card">
                        <div class="dp-sample-img">
                            <img src="<?php echo esc_url($fab['img']); ?>" alt="<?php echo esc_attr($fab['title']); ?>" loading="lazy">
                        </div>
                        <div class="dp-sample-body">
                            <h3><?php echo esc_html($fab['title']); ?></h3>
                            <p><?php echo esc_html($fab['desc']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Section 7: Problem vs Solution -->
    <section class="dp-timeline-sec">
        <div class="dp-wrap">
            <div class="dp-dark-head">
                <h2><?php echo esc_html($is_en ? 'How Positioning Printers Solve the Pain Points of Printing Factories?' : 'Máy In Định Vị Giải Quyết Điểm Nghẽn Nhà Máy In Như Thế Nào?'); ?></h2>
                <p><?php echo esc_html($is_en ? "Automating the industry's toughest challenges: achieving flawless prints on textured fabrics like jacquard, embroidery, and lace." : 'Tự động hóa những bài toán khó nhất của ngành dệt in: đạt bản in chuẩn xác trên vải gấm, vải thêu và vải ren.'); ?></p>
            </div>

            <div class="dp-timeline-wrap">
                <div class="dp-timeline-line"></div>
                <?php foreach ($pairs as $pair) : ?>
                    <div class="dp-pair <?php echo $pair['reversed'] ? 'is-reversed' : ''; ?>">
                        <div class="dp-pair-grid">
                            <div class="dp-card-challenge">
                                <div class="dp-pair-icon">
                                    <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                </div>
                                <div>
                                    <h4><?php echo esc_html($pair['c_title']); ?></h4>
                                    <p><?php echo esc_html($pair['c_desc']); ?></p>
                                </div>
                            </div>
                            <div class="dp-card-solution">
                                <div class="dp-pair-icon">
                                    <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                </div>
                                <div>
                                    <h4><?php echo esc_html($pair['s_title']); ?></h4>
                                    <p><?php echo esc_html($pair['s_desc']); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="dp-timeline-node"></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Section 8: Specifications Table -->
    <section id="specs" class="dp-specs">
        <h2><?php echo esc_html($is_en ? 'DA188SL POS Technical Specifications' : 'Thông Số Kỹ Thuật DA188SL POS'); ?></h2>
        <div class="dp-specs-box">
            <table class="dp-specs-table">
                <tbody>
                    <tr><td><?php echo esc_html($is_en ? 'Model' : 'Mã máy (Model)'); ?></td><td>DA188SL POS</td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Name' : 'Tên sản phẩm'); ?></td><td><?php echo esc_html($is_en ? 'High-speed Positioning Printing Conveying-belt Direct to Fabric Digital Textile Printer' : 'Máy in vải kỹ thuật số băng tải in trực tiếp định vị tốc độ cao'); ?></td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Printhead' : 'Đầu in'); ?></td><td><?php echo esc_html($is_en ? '16 Kyocera Printheads' : '16 đầu in Kyocera'); ?></td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Max. Valid Printing Width (mm)' : 'Khổ in hiệu dụng tối đa (mm)'); ?></td><td>1850</td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Max. Fabric Feed Width (mm)' : 'Khổ nạp vải tối đa (mm)'); ?></td><td>1900</td></tr>
                    <tr>
                        <td><?php echo esc_html($is_en ? 'Resolution (dpi)' : 'Độ phân giải (dpi)'); ?><div class="dp-specs-subnote"><?php echo esc_html($is_en ? '(Available per customer selection)' : '(Tùy chọn theo nhu cầu khách hàng)'); ?></div></td>
                        <td>
                            <div class="dp-specs-2col">
                                <div>High-speed Mode 1 @508*600dpi|1pass</div><div>High-speed Mode 2 @600*600dpi|1pass</div>
                                <div>General Mode 1 @508*1200dpi|2pass</div><div>General Mode 2 @600*1200dpi|2pass</div>
                                <div>Quality Mode 1 @508*1800dpi|3pass</div><div>Quality Mode 2 @600*1800dpi|3pass</div>
                            </div>
                        </td>
                    </tr>
                    <tr><td><?php echo esc_html($is_en ? 'Max. Fabric Roll Diameter (on-machine) (mm)' : 'Đường kính cuộn vải tối đa trên máy (mm)'); ?></td><td>Φ500</td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Max. Roll Weight (on-machine) (Kg)' : 'Trọng lượng cuộn vải tối đa trên máy (Kg)'); ?></td><td>100</td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Max. Fabric Roll Diameter (external A-frame) (mm)' : 'Đường kính cuộn vải tối đa giá chữ A ngoài (mm)'); ?></td><td>Φ1600 <span class="dp-specs-subnote"><?php echo esc_html($is_en ? '(with optional external feeding unit)' : '(với bộ cấp vải rời tùy chọn)'); ?></span></td></tr>
                    <tr>
                        <td><?php echo esc_html($is_en ? 'Printing Speed (m²/hr)' : 'Tốc độ in (m²/giờ)'); ?><div class="dp-specs-subnote"><?php echo esc_html($is_en ? '(Non-positioning printing)' : '(Chế độ in thường)'); ?></div></td>
                        <td>
                            <div class="dp-specs-2col">
                                <div>High-speed Mode 1 @508*600dpi|1pass: 540</div><div>High-speed Mode 2 @600*600dpi|1pass: 480</div>
                                <div>General Mode 1 @508*1200dpi|2pass: 270</div><div>General Mode 2 @600*1200dpi|2pass: 240</div>
                                <div>Quality Mode 1 @508*1800dpi|3pass: 180</div><div>Quality Mode 2 @600*1800dpi|3pass: 160</div>
                            </div>
                        </td>
                    </tr>
                    <tr><td><?php echo esc_html($is_en ? 'Printing Speed (m²/hr) (Positioning)' : 'Tốc độ in định vị (m²/giờ)'); ?></td><td>250 <span class="dp-specs-subnote"><?php echo esc_html($is_en ? '(Positioning printing mode)' : '(Chế độ in định vị)'); ?></span></td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Ink Type' : 'Loại mực'); ?></td><td>Reactive, Acid, Pigment, High-temp Disperse</td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Ink Colors' : 'Hệ màu mực'); ?></td><td>C, M, Y, K, O, B, R, G, FM, FY, LM, Gy</td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Print Media' : 'Chất liệu vải in'); ?></td><td><?php echo esc_html($is_en ? 'Cotton, linen, silk, nylon, polyester, blends, elastic fabrics, and other new fiber woven and knitted materials' : 'Cotton, linen, lụa, nylon, polyester, vải pha, vải co giãn và các loại vải dệt thoi/dệt kim sợi mới'); ?></td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Positioning Media' : 'Chất liệu hỗ trợ định vị'); ?></td><td><?php echo esc_html($is_en ? 'Lace, embroidery, jacquard' : 'Vải ren, vải thêu, vải gấm jacquard'); ?></td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Ink Supply & Degassing System' : 'Hệ thống cấp mực & khử khí'); ?></td><td><?php echo esc_html($is_en ? 'Automatic ink supply, degassing, and negative pressure system' : 'Hệ thống cấp mực tự động, khử khí và điều áp âm'); ?></td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Printhead Cleaning & Maintenance' : 'Vệ sinh & bảo trì đầu in'); ?></td><td><?php echo esc_html($is_en ? 'Automatic cleaning and moisturizing system' : 'Hệ thống tự động làm sạch và giữ ẩm đầu in'); ?></td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Height Detection & Correction' : 'Cảm biến chiều cao & hiệu chỉnh'); ?></td><td><?php echo esc_html($is_en ? 'Media height auto-detection system, adjustable conveyor belt correction system' : 'Cảm biến đo độ dày vải tự động, hệ thống hiệu chỉnh băng tải'); ?></td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Control Interface' : 'Giao diện điều khiển'); ?></td><td><?php echo esc_html($is_en ? 'Front and rear dual touchscreen controls' : 'Màn hình cảm ứng kép phía trước và phía sau'); ?></td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Supported Image Formats' : 'Định dạng file ảnh'); ?></td><td>JPG / TIFF / BMP / Other</td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'RIP System' : 'Phần mềm RIP'); ?></td><td>HPRT RIP, Neostampa</td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Positioning System' : 'Hệ thống định vị'); ?></td><td>HPRT Positioning</td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Machine Dimensions: L*W*H (mm)' : 'Kích thước máy: D*R*C (mm)'); ?></td><td>4800 * 2400 * 2000</td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Total Weight (Kg)' : 'Tổng trọng lượng (Kg)'); ?></td><td>4000</td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Power Consumption (Kw)' : 'Công suất tiêu thụ (Kw)'); ?></td><td>Printer ≤ 10Kw</td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Power Requirements' : 'Nguồn điện yêu cầu'); ?></td><td>Printer: AC380V | 3-Phase 5-Wire | 20A (40KW) | 50Hz/60Hz</td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Air Supply Requirements' : 'Khí nén yêu cầu'); ?></td><td>0.6MPa | 1m³/hr <span class="dp-specs-subnote"><?php echo esc_html($is_en ? '(dry, oil-free, water-free)' : '(khí khô, không dầu, không nước)'); ?></span></td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Operating Temperature' : 'Nhiệt độ hoạt động'); ?></td><td>20-30°C</td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Operating Humidity' : 'Độ ẩm hoạt động'); ?></td><td>45%-75% <span class="dp-specs-subnote"><?php echo esc_html($is_en ? '(non-condensing)' : '(không ngưng tụ)'); ?></span></td></tr>
                    <tr><td><?php echo esc_html($is_en ? 'Drying Method (optional)' : 'Hệ thống sấy (tùy chọn)'); ?></td><td><?php echo esc_html($is_en ? 'Electricity-dryer / steam-dryer / natural gas-dryer for digital print' : 'Sấy điện / sấy hơi nước / sấy gas tự nhiên'); ?></td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Section 9: Dynamic Quote Form -->
    <section id="inquiry-form" class="container-fluid uc-contact-1">
        <div class="container">
            <div class="row">
                <div class="col-24 mail-box">
                    <form class="hprt-ajax-quote-form" method="post">
                        <input type="hidden" name="action" value="hprt_submit_quote">
                        <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">
                        <input type="hidden" name="product_name" value="DA188SL POS - Position Printing Machine">
                        <h3><?php echo esc_html($is_en ? 'SEND INQUIRY NOW' : 'GỬI YÊU CẦU TƯ VẤN & BÁO GIÁ'); ?></h3>
                        <ul>
                            <li><span class="txt"><?php echo esc_html(hprt_t('contact.fullname')); ?>: <i class="uc-orange">*</i></span><input class="uc-input" name="full_name" type="text" required></li>
                            <li><span class="txt"><?php echo esc_html(hprt_t('contact.phone')); ?>: <i class="uc-orange">*</i></span><input class="uc-input" name="phone" type="tel" pattern="[0-9+\-\s\(\).]{8,15}" required></li>
                            <li><span class="txt"><?php echo esc_html(hprt_t('contact.email')); ?>:</span><input class="uc-input" name="email" type="email"></li>
                            <li><span class="txt"><?php echo esc_html(hprt_t('contact.branch')); ?>:</span>
                                <select class="uc-select" name="branch">
                                    <?php hprt_vn_render_branch_options(false); ?>
                                </select>
                            </li>
                            <li><span class="txt"><?php echo esc_html(hprt_t('contact.message')); ?>: <i class="uc-orange">*</i></span><textarea class="uc-textarea" name="message" rows="5" required></textarea></li>
                            <li><span class="txt">&nbsp;</span><input type="submit" value="<?php echo esc_attr(hprt_t('contact.submit')); ?>" class="uc-btn orange"></li>
                        </ul>
                        <div class="hprt-ajax-feedback"></div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var carousel = document.getElementById('dp-carousel');
    var stage = document.getElementById('dp-main-stage');
    var items = document.querySelectorAll('.hprt-da188slpos-page .dp-carousel-item');
    var thumbs = document.querySelectorAll('.hprt-da188slpos-page .dp-thumb-btn');
    var prevBtn = document.getElementById('dp-prev');
    var nextBtn = document.getElementById('dp-next');
    var lightbox = document.getElementById('dp-lightbox');
    var lightboxImg = document.getElementById('dp-lightbox-img');
    var closeLightbox = document.getElementById('dp-lightbox-close');
    if (!carousel || !items.length) return;

    var currentIndex = 0;
    var timer = null;

    function updateSlide(idx, manual) {
        if (idx < 0) idx = items.length - 1;
        if (idx >= items.length) idx = 0;
        currentIndex = idx;

        items.forEach(function (el, i) {
            el.classList.toggle('is-active', i === currentIndex);
            el.classList.toggle('is-hidden', i !== currentIndex);
        });
        thumbs.forEach(function (btn, i) {
            btn.classList.toggle('is-active', i === currentIndex);
        });
        if (manual) {
            clearInterval(timer);
            timer = setInterval(function () { updateSlide(currentIndex + 1, false); }, 5000);
        }
    }

    if (prevBtn) prevBtn.addEventListener('click', function (e) { e.stopPropagation(); updateSlide(currentIndex - 1, true); });
    if (nextBtn) nextBtn.addEventListener('click', function (e) { e.stopPropagation(); updateSlide(currentIndex + 1, true); });
    thumbs.forEach(function (btn, i) {
        btn.addEventListener('click', function () { updateSlide(i, true); });
    });

    if (stage && lightbox && lightboxImg) {
        stage.addEventListener('click', function () {
            var activeImg = items[currentIndex].querySelector('img');
            if (activeImg) {
                lightboxImg.src = activeImg.src;
                lightbox.classList.add('is-open');
            }
        });
        if (closeLightbox) closeLightbox.addEventListener('click', function () { lightbox.classList.remove('is-open'); });
        lightbox.addEventListener('click', function (e) {
            if (e.target === lightbox) lightbox.classList.remove('is-open');
        });
    }

    carousel.addEventListener('mouseenter', function () { clearInterval(timer); });
    carousel.addEventListener('mouseleave', function () {
        clearInterval(timer);
        timer = setInterval(function () { updateSlide(currentIndex + 1, false); }, 5000);
    });
    timer = setInterval(function () { updateSlide(currentIndex + 1, false); }, 5000);
});
</script>

<?php get_footer();
