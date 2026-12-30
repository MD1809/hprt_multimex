<?php
/**
 * Instant Camera Landing Page Template
 * Bilingual (Vietnamese + English) matching https://www.hprt.com/Instant-Camera-Supplier/
 */
if (!defined('ABSPATH')) {
    exit;
}

$is_en = (hprt_lang() === 'en');
$img_base = get_template_directory_uri() . '/assets/images/instant-camera/';
$ic_cat_url = hprt_url('/dien-tu-tieu-dung/') . '#instant-camera';

if (!function_exists('hprt_ic_product_url')) {
    function hprt_ic_product_url(string $slug_hint, string $model, string $fallback): string {
        $q = new WP_Query([
            'post_type'      => 'hprt_product',
            'post_status'    => 'publish',
            's'              => $model,
            'posts_per_page' => 10,
            'lang'           => hprt_lang(),
        ]);
        if ($q->have_posts()) {
            foreach ($q->posts as $p) {
                if (stripos($p->post_name, $slug_hint) !== false) {
                    return get_permalink($p->ID);
                }
            }
            $pattern = '/\b' . preg_quote($model, '/') . '\b/i';
            foreach ($q->posts as $p) {
                if (preg_match($pattern, $p->post_title)) {
                    return get_permalink($p->ID);
                }
            }
            return get_permalink($q->posts[0]->ID);
        }
        return $fallback;
    }
}

$u_m6  = hprt_ic_product_url('instant-camera-m6', 'M6', $ic_cat_url);
$u_z1  = hprt_ic_product_url('instant-camera-z1', 'Z1', $ic_cat_url);
$u_z2  = hprt_ic_product_url('instant-camera-z2', 'Z2', $ic_cat_url);
$u_z3  = hprt_ic_product_url('instant-print-camera-z3', 'Z3', $ic_cat_url);
$u_z5  = hprt_ic_product_url('instant-camera-z5', 'Z5', $ic_cat_url);
$u_z5s = hprt_ic_product_url('instant-camera-z5s', 'Z5S', $ic_cat_url);

get_header();
?>
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/instant-camera.css?v=1.1'); ?>">

<main class="hprt-ic-page">

    <!-- 1. Banner -->
    <section class="camera-banner">
        <div class="banner">
            <div class="banner-txt">
                <h1><?php echo $is_en ? 'Instant Cameras for Retailers & Distributors' : 'Máy ảnh chụp lấy liền cho Nhà bán lẻ & Phân phối'; ?></h1>
                <p class="banner-desc"><?php echo $is_en
                    ? 'Hanin instant print cameras. Attractive retail margins, a diverse product range, and manufacturer-direct supply.'
                    : 'Dòng máy ảnh in tức thời Hanin. Biên lợi nhuận bán lẻ hấp dẫn, danh mục sản phẩm đa dạng và nguồn cung trực tiếp từ nhà sản xuất.'; ?></p>
            </div>
            <div class="banner-contact">
                <a href="#inquiry-form"><span><?php echo $is_en ? 'Discuss Retail & Distribution Opportunities' : 'Trao đổi cơ hội hợp tác phân phối'; ?></span></a>
            </div>
        </div>
    </section>

    <!-- 2. About + Video -->
    <section class="camera-about">
        <div class="camera-about-TV">
            <div class="camera-about-t">
                <div class="INSTANT-CAMERA-TITLE-CHOOSE">
                    <h2><?php echo $is_en ? 'Boost Your Retail Success with Hanin Instant Cameras' : 'Bứt phá doanh số bán lẻ cùng máy ảnh lấy liền Hanin'; ?></h2>
                </div>
                <p><?php echo $is_en
                    ? 'Tap into the booming instant camera market-projected to reach $1.5 billion by 2028!'
                    : 'Khai thác thị trường máy ảnh chụp lấy liền đang tăng trưởng mạnh mẽ — dự kiến đạt 1,5 tỷ USD vào năm 2028!'; ?></p>
                <p><?php echo $is_en
                    ? 'Hanin instant cameras appeal to trendsetting Millennials and Gen Z with their unique combination of retro style and advanced technology.'
                    : 'Máy ảnh lấy liền Hanin thu hút thế hệ Millennials và Gen Z nhờ sự kết hợp độc đáo giữa phong cách cổ điển và công nghệ in hiện đại.'; ?></p>
                <p><?php echo $is_en
                    ? 'These cameras are a hit among style-conscious consumers and creative professionals, offering attractive profit margins through both device sales and consumable purchases.'
                    : 'Sản phẩm được người tiêu dùng yêu thích phong cách và các nhà sáng tạo nội dung ưa chuộng, mang lại biên lợi nhuận hấp dẫn từ cả máy ảnh lẫn giấy in tiêu hao.'; ?></p>
                <p><a href="#inquiry-form"><?php echo $is_en ? 'Contact us' : 'Liên hệ ngay'; ?></a> <?php echo $is_en
                    ? 'today to stock Hanin instant cameras in your store!'
                    : 'hôm nay để phân phối máy ảnh lấy liền Hanin tại cửa hàng của bạn!'; ?></p>
            </div>
            <div class="camera-about-v">
                <div class="video-wrap">
                    <iframe src="https://www.youtube.com/embed/hD5uzlXZLxQ" title="Hanin Instant Camera" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Best Selling Instant Cameras -->
    <section class="camera-product">
        <div class="INSTANT-CAMERA-TITLE">
            <h2><?php echo $is_en ? 'Best Selling Instant Cameras' : 'Các dòng máy ảnh lấy liền bán chạy nhất'; ?></h2>
        </div>
        <ul class="product-ul-li">
            <!-- M6 -->
            <li style="background-color: #fbf3dc;">
                <div class="pro-img">
                    <img src="<?php echo esc_url($img_base . 'Instant-Camera-M6.png'); ?>" alt="Instant Camera M6">
                </div>
                <div class="pro-txt">
                    <div class="pro-txt-top">
                        <h3><?php echo $is_en ? 'Instant Camera M6' : 'Máy ảnh chụp lấy liền M6'; ?></h3>
                        <p><span>● </span><?php echo $is_en ? 'Instant Camera & Portable Photo Printer 2-in-1' : 'Máy ảnh lấy liền & Máy in ảnh di động 2-trong-1'; ?></p>
                        <p><span>● </span><?php echo $is_en ? '1/3-inch Sensor & Dye-Sublimation Printing' : 'Cảm biến 1/3-inch & Công nghệ in thăng hoa sắc nét'; ?></p>
                        <p><span>● </span><?php echo $is_en ? 'Bluetooth 5.0, 5 Filters & HeyPhoto App' : 'Bluetooth 5.0, 5 bộ lọc màu & Ứng dụng HeyPhoto'; ?></p>
                    </div>
                    <div class="pro-txt-bottom">
                        <p><?php echo $is_en
                            ? 'A stylish retro instant camera and portable photo printer two-in-one. Capture vibrant moments with the large 1/3-inch sensor, or connect via Bluetooth to print photos directly from your smartphone gallery. Features dye-sublimation technology for true-to-life color.'
                            : 'Thiết kế cổ điển tinh tế kết hợp máy ảnh và máy in ảnh di động 2-trong-1. Ghi lại khoảnh khắc sống động với cảm biến lớn 1/3-inch hoặc kết nối Bluetooth để in ảnh trực tiếp từ điện thoại.'; ?></p>
                    </div>
                </div>
                <div class="pro-learn">
                    <a href="<?php echo esc_url($u_m6); ?>"><?php echo $is_en ? 'Learn More' : 'Tìm hiểu thêm'; ?></a>
                </div>
            </li>

            <!-- Z1 -->
            <li style="background-color: #f8e2e2;">
                <div class="pro-img">
                    <img src="<?php echo esc_url($img_base . 'Instant-Print-Camera-Z1.png'); ?>" alt="Instant Print Camera Z1">
                </div>
                <div class="pro-txt">
                    <div class="pro-txt-top">
                        <h3><?php echo $is_en ? 'Instant Print Camera-Z1' : 'Máy ảnh in lấy liền Z1'; ?></h3>
                        <p><span>● </span><?php echo $is_en ? '2.8-inch Color Screen' : 'Màn hình màu 2.8-inch'; ?></p>
                        <p><span>● </span><?php echo $is_en ? 'Print Area: 2x3 inch / 2x2 inch' : 'Khổ in: 2x3 inch / 2x2 inch'; ?></p>
                        <p><span>● </span><?php echo $is_en ? 'Free Photo Editing App, AR Video Printing' : 'Ứng dụng chỉnh sửa ảnh miễn phí, hỗ trợ in ảnh AR'; ?></p>
                    </div>
                    <div class="pro-txt-bottom">
                        <p><?php echo $is_en
                            ? 'Capture and print two-in-one. This camera printer is an ideal companion for capturing and printing breathtaking photos while traveling.'
                            : 'Chụp và in 2-trong-1. Người bạn đồng hành lý tưởng để ghi lại và in ngay những bức ảnh ấn tượng trong mọi chuyến du lịch.'; ?></p>
                    </div>
                </div>
                <div class="pro-learn">
                    <a href="<?php echo esc_url($u_z1); ?>"><?php echo $is_en ? 'Learn More' : 'Tìm hiểu thêm'; ?></a>
                </div>
            </li>

            <!-- Z2 -->
            <li style="background-color: #f9e7cb;">
                <div class="pro-img">
                    <img src="<?php echo esc_url($img_base . 'Instant-Photo-Camera-Z2.png'); ?>" alt="Instant Photo Camera Z2">
                </div>
                <div class="pro-txt">
                    <div class="pro-txt-top">
                        <h3><?php echo $is_en ? 'Instant Photo Camera-Z2' : 'Máy ảnh chụp lấy liền Z2'; ?></h3>
                        <p><span>● </span><?php echo $is_en ? '2.8-inch Color Screen' : 'Màn hình màu 2.8-inch'; ?></p>
                        <p><span>● </span><?php echo $is_en ? 'Print Area: 2x3 inch' : 'Khổ in: 2x3 inch'; ?></p>
                        <p><span>● </span><?php echo $is_en ? 'Free Photo Editing App, AR Video Printing' : 'Ứng dụng chỉnh sửa ảnh miễn phí, hỗ trợ in ảnh AR'; ?></p>
                    </div>
                    <div class="pro-txt-bottom">
                        <p><?php echo $is_en
                            ? 'Vintage instant camera with retro looking. Makes rectangular images. Fun and easy to use.'
                            : 'Máy ảnh lấy liền phong cách vintage cổ điển, in ảnh khung chữ nhật, thao tác đơn giản và đầy thú vị.'; ?></p>
                    </div>
                </div>
                <div class="pro-learn">
                    <a href="<?php echo esc_url($u_z2); ?>"><?php echo $is_en ? 'Learn More' : 'Tìm hiểu thêm'; ?></a>
                </div>
            </li>

            <!-- Z3 -->
            <li style="background-color: #dbe6e5;">
                <div class="pro-img">
                    <img src="<?php echo esc_url($img_base . 'Best-Instant-Camera-Z3.png'); ?>" alt="Best Instant Camera Z3">
                </div>
                <div class="pro-txt">
                    <div class="pro-txt-top">
                        <h3><?php echo $is_en ? 'Best Instant Camera-Z3' : 'Máy ảnh lấy liền cao cấp Z3'; ?></h3>
                        <p><span>● </span><?php echo $is_en ? '2.8-inch Color Screen | Sublimation' : 'Màn hình màu 2.8-inch | In nhiệt thăng hoa'; ?></p>
                        <p><span>● </span><?php echo $is_en ? 'Free Photo Editing App, AR Video Printing' : 'Ứng dụng chỉnh sửa ảnh miễn phí, hỗ trợ in ảnh AR'; ?></p>
                    </div>
                    <div class="pro-txt-bottom">
                        <p><?php echo $is_en
                            ? 'Professional quality photo printing. High color saturation.'
                            : 'Chất lượng in ảnh chuyên nghiệp với độ bão hòa màu sắc rực rỡ và bền đẹp.'; ?></p>
                    </div>
                </div>
                <div class="pro-learn">
                    <a href="<?php echo esc_url($u_z3); ?>"><?php echo $is_en ? 'Learn More' : 'Tìm hiểu thêm'; ?></a>
                </div>
            </li>

            <!-- Z5 -->
            <li style="background-color: #e0f2f1;">
                <div class="pro-img">
                    <img src="<?php echo esc_url($img_base . 'Instant-Print-Camera-Z5.png'); ?>" alt="Instant Camera Z5">
                </div>
                <div class="pro-txt">
                    <div class="pro-txt-top">
                        <h3><?php echo $is_en ? 'Instant Camera-Z5' : 'Máy ảnh chụp lấy liền Z5'; ?></h3>
                        <p><span>● </span><?php echo $is_en ? 'High-Quality Dye-Sublimation Prints' : 'Bản in thăng hoa chất lượng cao'; ?></p>
                        <p><span>● </span><?php echo $is_en ? 'Classic Pop-up Viewfinder' : 'Kính ngắm bật mở cổ điển'; ?></p>
                        <p><span>● </span><?php echo $is_en ? 'Free Photo Editing App, AR Video Printing' : 'Ứng dụng chỉnh sửa ảnh miễn phí, hỗ trợ in ảnh AR'; ?></p>
                    </div>
                    <div class="pro-txt-bottom">
                        <p><?php echo $is_en
                            ? 'Capture and print stunning, high-quality photos instantly. The Z5 is designed for pure, straightforward fun with its built-in creative filters and all-in-one consumables.'
                            : 'Chụp và in ngay những bức ảnh sắc nét đầy cảm hứng. Z5 tích hợp bộ lọc sáng tạo cùng hộp mực-giấy đồng bộ tiện lợi.'; ?></p>
                    </div>
                </div>
                <div class="pro-learn">
                    <a href="<?php echo esc_url($u_z5); ?>"><?php echo $is_en ? 'Learn More' : 'Tìm hiểu thêm'; ?></a>
                </div>
            </li>

            <!-- Z5S -->
            <li style="background-color: #ede7f6;">
                <div class="pro-img">
                    <img src="<?php echo esc_url($img_base . 'Instant-Print-Camera-Z5S.png'); ?>" alt="Bluetooth Instant Print Camera Z5S">
                </div>
                <div class="pro-txt">
                    <div class="pro-txt-top">
                        <h3><?php echo $is_en ? 'Bluetooth Instant Print Camera-Z5S' : 'Máy ảnh lấy liền Bluetooth Z5S'; ?></h3>
                        <p><span>● </span><?php echo $is_en ? 'Dye-Sublimation for Vivid, Lasting Photos' : 'In thăng hoa cho màu ảnh sống động, bền lâu'; ?></p>
                        <p><span>● </span><?php echo $is_en ? 'Bluetooth 5.0 with HeyPhoto App Support' : 'Bluetooth 5.0 hỗ trợ ứng dụng HeyPhoto'; ?></p>
                        <p><span>● </span><?php echo $is_en ? 'Free Photo Editing App, AR Video Printing' : 'Ứng dụng chỉnh sửa ảnh miễn phí, hỗ trợ in ảnh AR'; ?></p>
                    </div>
                    <div class="pro-txt-bottom">
                        <p><?php echo $is_en
                            ? 'Print professional-grade photos. Connect to the HeyPhoto App via Bluetooth to print from your gallery and unlock more creative modes. The perfect tool for modern creators.'
                            : 'In ảnh chất lượng chuyên nghiệp. Kết nối HeyPhoto qua Bluetooth để in ảnh từ thư viện điện thoại và mở khóa nhiều chế độ sáng tạo.'; ?></p>
                    </div>
                </div>
                <div class="pro-learn">
                    <a href="<?php echo esc_url($u_z5s); ?>"><?php echo $is_en ? 'Learn More' : 'Tìm hiểu thêm'; ?></a>
                </div>
            </li>
        </ul>
    </section>

    <!-- 4. Ideal Partners -->
    <section class="section-partners" id="partners">
        <div class="partners-container">
            <div>
                <div class="eyebrow"><?php echo $is_en ? 'Ideal Partners' : 'Đối tác tiềm năng'; ?></div>
                <h2><strong><?php echo $is_en ? 'Who We Are Looking For' : 'Đối tác chúng tôi tìm kiếm'; ?></strong></h2>
                <p class="partners-lead"><?php echo $is_en
                    ? 'Hanin welcomes partners with existing sales channels for instant cameras, photo printers, camera accessories, consumer electronics, gifts and lifestyle products.'
                    : 'Hanin chào đón các đối tác có kênh phân phối máy ảnh lấy liền, máy in ảnh, phụ kiện máy ảnh, điện tử tiêu dùng, quà tặng và sản phẩm phong cách sống.'; ?></p>
                <a class="btn-partner" href="#inquiry-form"><?php echo $is_en ? 'Discuss Distribution Cooperation' : 'Trao đổi hợp tác phân phối'; ?></a>
            </div>
            <div class="list-box">
                <div class="list-row">
                    <div class="check">✓</div>
                    <div><strong><?php echo $is_en ? 'Importers and regional distributors' : 'Nhà nhập khẩu & Nhà phân phối khu vực'; ?></strong><br><?php echo $is_en ? 'Companies with local market access and distribution networks.' : 'Các doanh nghiệp có mạng lưới phân phối và kênh tiếp cận thị trường nội địa.'; ?></div>
                </div>
                <div class="list-row">
                    <div class="check">✓</div>
                    <div><strong><?php echo $is_en ? 'Wholesalers and brand agents' : 'Nhà bán sỉ & Đại lý thương hiệu'; ?></strong><br><?php echo $is_en ? 'Partners serving consumer electronics, camera, gift or lifestyle retail accounts.' : 'Đối tác cung ứng cho hệ thống điện tử tiêu dùng, cửa hàng máy ảnh và quà tặng.'; ?></div>
                </div>
                <div class="list-row">
                    <div class="check">✓</div>
                    <div><strong><?php echo $is_en ? 'E-commerce sellers' : 'Nhà bán hàng Thương mại điện tử'; ?></strong><br><?php echo $is_en ? 'Online sellers operating on Amazon, eBay, Walmart, Mercado Libre, Shopee, Lazada, Noon and local marketplaces.' : 'Các nhà bán hàng trên Shopee, Lazada, TikTok Shop, Amazon, eBay và các sàn TMĐT.'; ?></div>
                </div>
                <div class="list-row">
                    <div class="check">✓</div>
                    <div><strong><?php echo $is_en ? 'Retail channel partners' : 'Chuỗi bán lẻ & Cửa hàng chuyên doanh'; ?></strong><br><?php echo $is_en ? 'Camera stores, electronics stores, gift shops, department stores, lifestyle stores and retail chains.' : 'Cửa hàng máy ảnh, siêu thị điện máy, cửa hàng quà tặng và chuỗi bán lẻ toàn quốc.'; ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Why Choose -->
    <section class="camera-choose">
        <div class="camera-choose-ul">
            <div class="INSTANT-CAMERA-TITLE-CHOOSE">
                <h2><?php echo $is_en ? 'Why Choose Hanin Instant Camera?' : 'Vì sao nên chọn máy ảnh lấy liền Hanin?'; ?></h2>
            </div>
            <ul class="choose-ul-li">
                <li>
                    <div class="choose-num"><p><strong>01</strong></p></div>
                    <div class="cho-txt">
                        <div class="cho-txt-top"><h3><?php echo $is_en ? 'Award-winning Excellence' : 'Giải thưởng thiết kế quốc tế'; ?></h3></div>
                        <div class="cho-txt-bottom"><p><?php echo $is_en
                            ? 'The Z1 instant camera has garnered multiple international accolades, including the prestigious 2022 Red Dot Award: Best of the Best from Germany, and the American IDEA Design Award.'
                            : 'Mẫu máy ảnh Z1 đã giành nhiều giải thưởng danh giá toàn cầu như German Red Dot Award: Best of the Best 2022 và American IDEA Design Award.'; ?></p></div>
                    </div>
                </li>
                <li>
                    <div class="choose-num"><p><strong>02</strong></p></div>
                    <div class="cho-txt">
                        <div class="cho-txt-top"><h3><?php echo $is_en ? 'Market Leadership' : 'Vị thế dẫn đầu thị trường'; ?></h3></div>
                        <div class="cho-txt-bottom"><p><?php echo $is_en
                            ? "Hanin stands as one of China's leading instant camera brands, with remarkable monthly sales across major e-commerce platforms. Our comprehensive product range ensures we meet diverse customer needs."
                            : 'Hanin là một trong những thương hiệu máy ảnh chụp lấy liền hàng đầu với doanh số ấn tượng trên các nền tảng TMĐT lớn cùng danh mục sản phẩm phong phú.'; ?></p></div>
                    </div>
                </li>
                <li>
                    <div class="choose-num"><p><strong>03</strong></p></div>
                    <div class="cho-txt">
                        <div class="cho-txt-top"><h3><?php echo $is_en ? 'Competitive Pricing' : 'Giá thành cạnh tranh'; ?></h3></div>
                        <div class="cho-txt-bottom"><p><?php echo $is_en
                            ? 'Our cost-effective pricing strategy makes high-quality instant photography accessible to a wider audience without compromising on performance or features.'
                            : 'Chiến lược giá tối ưu trực tiếp từ nhà máy giúp tiếp cận đông đảo người dùng mà vẫn đảm bảo hiệu năng và chất lượng vượt trội.'; ?></p></div>
                    </div>
                </li>
                <li>
                    <div class="choose-num"><p><strong>04</strong></p></div>
                    <div class="cho-txt">
                        <div class="cho-txt-top"><h3><?php echo $is_en ? 'Smart App Integration' : 'Tích hợp ứng dụng thông minh'; ?></h3></div>
                        <div class="cho-txt-bottom"><p><?php echo $is_en
                            ? 'The HeyPhoto App enhances photography experience with innovative features like AR video printing, photo album creation, and ID photo printing.'
                            : 'Ứng dụng HeyPhoto nâng tầm trải nghiệm với các tính năng độc đáo như in ảnh video AR, tạo album ảnh và in ảnh thẻ tiện lợi.'; ?></p></div>
                    </div>
                </li>
            </ul>
        </div>
    </section>

    <!-- 6. Use Cases -->
    <section class="camera-use">
        <div class="INSTANT-CAMERA-TITLE">
            <h2><?php echo $is_en ? 'Hanin Instant Camera: Capture Every Moment' : 'Máy ảnh lấy liền Hanin: Lưu giữ mọi khoảnh khắc'; ?></h2>
        </div>
        <ul class="use-ul-li">
            <li>
                <div class="use-img"><img src="<?php echo esc_url($img_base . 'Small-Instant-Camera-Perfect-for-Travel-Memories.jpg'); ?>" alt="Travel Memories"></div>
                <div class="use-txt">
                    <div class="use-txt-top"><h3><?php echo $is_en ? 'Small Instant Camera - Perfect for Travel Memories' : 'Máy ảnh nhỏ gọn - Lưu giữ kỷ niệm du lịch'; ?></h3></div>
                    <div class="use-txt-bottom"><p><?php echo $is_en
                        ? 'Capture instant souvenirs with our mini instant camera, create travel journals, and share vacation moments instantly.'
                        : 'Chụp và lưu giữ ngay những bức ảnh kỷ niệm cho sổ tay hành trình và chia sẻ tức thì trong mọi chuyến đi.'; ?></p></div>
                </div>
            </li>
            <li>
                <div class="use-img"><img src="<?php echo esc_url($img_base . 'Instant-Digital-Camera-Liven-Up-Any-Party.jpg'); ?>" alt="Liven Up Any Party"></div>
                <div class="use-txt">
                    <div class="use-txt-top"><h3><?php echo $is_en ? 'Instant Digital Camera - Liven Up Any Party' : 'Khuấy động mọi bữa tiệc cùng bạn bè'; ?></h3></div>
                    <div class="use-txt-bottom"><p><?php echo $is_en
                        ? 'Use our instant digital camera to create photo walls, make guest books, and let guests take home instant pictures as party favors.'
                        : 'Tạo tường ảnh kỷ niệm, sổ lưu bút và tặng khách mời những tấm ảnh in lấy liền đầy niềm vui ngay tại tiệc.'; ?></p></div>
                </div>
            </li>
            <li>
                <div class="use-img"><img src="<?php echo esc_url($img_base . 'Instant-Camera-for-Weddings-Create-Unique-Guest-Books.jpg'); ?>" alt="Weddings Guest Books"></div>
                <div class="use-txt">
                    <div class="use-txt-top"><h3><?php echo $is_en ? 'Instant Camera for Weddings - Create Unique Guest Books' : 'Tạo sổ lưu bút cưới độc đáo'; ?></h3></div>
                    <div class="use-txt-bottom"><p><?php echo $is_en
                        ? 'Create unique wedding guest books with cameras that print instantly, set up DIY photo booths, and capture candid moments.'
                        : 'Thiết kế sổ lưu bút ngày cưới ấn tượng, góc chụp ảnh DIY và lưu giữ trọn vẹn những khoảnh khắc tự nhiên.'; ?></p></div>
                </div>
            </li>
            <li>
                <div class="use-img"><img src="<?php echo esc_url($img_base . 'Best-Rated-Instant-Camera-Ideal-Gifts-for-Any-Occasion.jpg'); ?>" alt="Ideal Gifts"></div>
                <div class="use-txt">
                    <div class="use-txt-top"><h3><?php echo $is_en ? 'Best Rated Instant Camera - Ideal Gifts for Any Occasion' : 'Món quà ý nghĩa cho mọi dịp đặc biệt'; ?></h3></div>
                    <div class="use-txt-bottom"><p><?php echo $is_en
                        ? "The ideal present for all occasions: from children's instant cameras for kids' birthdays to camera with instant printer for graduates and holidays."
                        : 'Quà tặng tinh tế cho sinh nhật, lễ tốt nghiệp hay các dịp kỷ niệm dành cho mọi lứa tuổi.'; ?></p></div>
                </div>
            </li>
            <li>
                <div class="use-img"><img src="<?php echo esc_url($img_base . 'DIY-Instant-Digital-Camera-For-Creative-Projects.jpg'); ?>" alt="Creative Projects"></div>
                <div class="use-txt">
                    <div class="use-txt-top"><h3><?php echo $is_en ? 'DIY Instant Digital Camera - For Creative Projects' : 'Sáng tạo dự án thủ công & trang trí DIY'; ?></h3></div>
                    <div class="use-txt-bottom"><p><?php echo $is_en
                        ? 'Perfect for scrapbooking with our DIY instant camera, room decoration, and DIY crafts.'
                        : 'Lý tưởng để làm scrapbook, trang trí góc học tập/phòng ngủ và các sản phẩm thủ công sáng tạo.'; ?></p></div>
                </div>
            </li>
            <li>
                <div class="use-img"><img src="<?php echo esc_url($img_base . 'Instant-Picture-Camera-Elevate-Your-Content-on-Instagram-TikTok.jpg'); ?>" alt="Instagram and TikTok"></div>
                <div class="use-txt">
                    <div class="use-txt-top"><h3><?php echo $is_en ? 'Instant Picture Camera - Elevate Your Content on Instagram & TikTok' : 'Nâng tầm nội dung trên Instagram & TikTok'; ?></h3></div>
                    <div class="use-txt-bottom"><p><?php echo $is_en
                        ? 'Create unique physical content for Instagram/TikTok posts, add instant photos to vlogs, make behind-the-scenes content.'
                        : 'Tạo đạo cụ ảnh thật độc đáo cho bài đăng Instagram/TikTok, vlog và các thước phim hậu trường.'; ?></p></div>
                </div>
            </li>
        </ul>
    </section>

    <!-- 7. Retail Network CTA -->
    <section class="camera-action">
        <div class="camera-contact">
            <h3><?php echo $is_en ? 'Join Hanin Instant Camera Retail Network' : 'Gia nhập mạng lưới bán lẻ máy ảnh lấy liền Hanin'; ?></h3>
            <p><?php echo $is_en
                ? 'Fill out our partnership form today and start benefiting from our exclusive retail benefits.'
                : 'Điền thông tin đăng ký hợp tác ngay hôm nay để nhận chính sách ưu đãi độc quyền dành cho đại lý và nhà phân phối.'; ?></p>
            <div class="action-buttom">
                <a href="#inquiry-form"><?php echo $is_en ? 'Apply Now' : 'Đăng ký ngay'; ?></a>
            </div>
        </div>
    </section>

    <!-- 8. Inquiry Form -->
    <section class="hprt-ic-inquiry" id="inquiry-form">
        <div class="hprt-ic-inquiry-box">
            <h2><?php echo $is_en ? 'SEND INQUIRY NOW' : 'Gửi yêu cầu tư vấn & báo giá'; ?></h2>
            <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                <input type="hidden" name="action" value="hprt_vn_submit_inquiry">
                <?php wp_nonce_field('hprt_vn_inquiry_nonce', '_wpnonce'); ?>
                <input type="hidden" name="product_interest" value="Instant Camera">
                <div class="hprt-ic-form-row">
                    <label><?php echo $is_en ? 'Branch:' : 'Chi nhánh:'; ?></label>
                    <select name="branch" required>
                        <?php hprt_vn_render_branch_options(true); ?>
                    </select>
                </div>
                <div class="hprt-ic-form-row">
                    <label><?php echo $is_en ? 'Full Name *:' : 'Họ và tên *:'; ?></label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="hprt-ic-form-row">
                    <label><?php echo $is_en ? 'E-mail *:' : 'Email *:'; ?></label>
                    <input type="email" name="email" required>
                </div>
                <div class="hprt-ic-form-row">
                    <label><?php echo $is_en ? 'Company:' : 'Công ty:'; ?></label>
                    <input type="text" name="company">
                </div>
                <div class="hprt-ic-form-row">
                    <label><?php echo $is_en ? 'Message *:' : 'Nội dung yêu cầu *:'; ?></label>
                    <textarea name="message" required></textarea>
                </div>
                <button type="submit" class="hprt-ic-submit"><?php echo $is_en ? 'Send' : 'Gửi yêu cầu'; ?></button>
            </form>
        </div>
    </section>

</main>

<?php
get_footer();
