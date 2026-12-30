<?php
/**
 * Template Name: OEM/ODM Manufacturer (Dịch vụ OEM / ODM)
 * Description: Bilingual (VI + EN) OEM/ODM Thermal Printer Manufacturer page matching HPRT layout & sample data, with dynamic header/footer, Polylang language switch, FAQ accordion, and dynamic inquiry form.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$is_en = function_exists('hprt_lang') && hprt_lang() === 'en';
$img_base = get_template_directory_uri() . '/assets/images/oem/';
?>
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/oem.css?v=1'); ?>">

<main class="hprt-oem-page">

    <!-- Banner -->
    <div class="banner">
        <div class="banner-h1">
            <h1><?php echo $is_en ? '22 Years Printer OEM/ODM' : '22 Năm Sản Xuất Máy In OEM/ODM'; ?></h1>
            <h3><?php echo $is_en ? '3 Million Printers Shipped Annually' : '3 Triệu Máy In Xuất Xưởng Mỗi Năm'; ?></h3>
            <p><?php echo $is_en
                ? '2000+ Employees, 733 Patents, FCC, ROHS, CE, BSMI, SDOC, ISO9001 Certified'
                : '2000+ Nhân Sự, 733 Bằng Sáng Chế, Chứng Nhận FCC, ROHS, CE, BSMI, SDOC, ISO9001'; ?></p>
        </div>
        <div class="banner-img">
            <img src="<?php echo esc_url($img_base . 'banner-8.png'); ?>" alt="<?php echo esc_attr($is_en ? '22 Years Printer OEM/ODM' : '22 Năm Sản Xuất Máy In OEM/ODM'); ?>">
        </div>
    </div>

    <!-- Leading Manufacturer -->
    <div class="about-index">
        <div class="title">
            <h2><?php echo $is_en ? 'Leading OEM/ODM Thermal Printer Manufacturer' : 'Nhà Sản Xuất Máy In Nhiệt OEM/ODM Hàng Đầu'; ?></h2>
            <i></i>
            <div class="short-about">
                <p><?php echo $is_en
                    ? 'Xiamen Hanin Co.,Ltd.(HPRT) provides printer OEM/ODM service, including POS Receipt Printer, Barcode Printer, Label Printer, Mobile Printer, Portable A4 Printer and Photo Printer. Whether you need direct thermal, thermal transfer, dye sublimation or Zink printing tech, we can customize printers to meet your specific needs.'
                    : 'Xiamen Hanin Co., Ltd. (HPRT) cung cấp dịch vụ OEM/ODM máy in toàn diện, bao gồm máy in hóa đơn POS, máy in mã vạch, máy in nhãn, máy in di động, máy in A4 di động và máy in ảnh. Dù bạn cần công nghệ in nhiệt trực tiếp, truyền nhiệt, thăng hoa nhiệt hay Zink, chúng tôi đều có thể tùy chỉnh theo đúng yêu cầu.'; ?></p>
            </div>
        </div>

        <ul class="about-img">
            <li>
                <a href="<?php echo esc_url(hprt_url('/danh-muc/may-in-hoa-don-pos/')); ?>">
                    <img src="<?php echo esc_url($img_base . 'Thermal-POS-Printer-tp809.jpeg'); ?>" alt="POS Printer">
                    <div class="text"><p><strong><?php echo $is_en ? 'POS Printer' : 'Máy in POS'; ?></strong></p></div>
                </a>
            </li>
            <li>
                <a href="<?php echo esc_url(hprt_url('/danh-muc/may-in-ma-vach-tem-nhan/')); ?>">
                    <img src="<?php echo esc_url($img_base . 'Supermarket-Label-Cloud-Printer-SL42.jpg'); ?>" alt="Barcode Label Printer">
                    <div class="text"><p><strong><?php echo $is_en ? 'Barcode Label Printer' : 'Máy in mã vạch / nhãn'; ?></strong></p></div>
                </a>
            </li>
            <li>
                <a href="<?php echo esc_url(hprt_url('/danh-muc/may-in-di-dong/')); ?>">
                    <img src="<?php echo esc_url($img_base . 'Receipt-Printer-HM-A300S.jpg'); ?>" alt="Mobile Printer">
                    <div class="text"><p><strong><?php echo $is_en ? 'Mobile Printer' : 'Máy in di động'; ?></strong></p></div>
                </a>
            </li>
            <li>
                <a href="<?php echo esc_url(hprt_url('/dien-tu-tieu-dung/') . '#document-printers'); ?>">
                    <img src="<?php echo esc_url($img_base . 'mini-portable-A4-printer-HPRT-MT800.jpg'); ?>" alt="Portable A4 Printer">
                    <div class="text"><p><strong><?php echo $is_en ? 'Portable A4 Printer' : 'Máy in A4 di động'; ?></strong></p></div>
                </a>
            </li>
            <li>
                <a href="<?php echo esc_url(hprt_url('/dien-tu-tieu-dung/') . '#photo-printers'); ?>">
                    <img src="<?php echo esc_url($img_base . 'photo-printer-HPRT-CP4100.jpg'); ?>" alt="Photo Printer">
                    <div class="text"><p><strong><?php echo $is_en ? 'Photo Printer' : 'Máy in ảnh'; ?></strong></p></div>
                </a>
            </li>
        </ul>

        <div class="Flower-learn">
            <a href="<?php echo esc_url(hprt_url('/san-pham/')); ?>">
                <strong><?php echo $is_en ? 'View All Products' : 'Xem tất cả sản phẩm'; ?></strong>
            </a>
        </div>
    </div>

    <!-- About Us & Video -->
    <div class="video">
        <div class="video-ytb">
            <div class="title">
                <h2><?php echo $is_en ? 'About Us' : 'Về Chúng Tôi'; ?></h2>
                <i></i>
                <div class="short-about">
                    <p><?php echo $is_en
                        ? '22-Year Thermal Printer Manufacturer. Global top printer brands choose us as their ODM manufacturer, entrusting us with full responsibility for R&D and manufacturing.'
                        : 'Nhà sản xuất máy in nhiệt 22 năm kinh nghiệm. Các thương hiệu máy in hàng đầu toàn cầu lựa chọn HPRT làm đối tác ODM, tin tưởng giao trọn quy trình R&D và sản xuất.'; ?></p>
                </div>
            </div>
            <div class="about-youtube">
                <div class="youtube">
                    <iframe src="https://www.youtube.com/embed/XzHlfpRHDUg" title="HPRT OEM/ODM Factory Video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- Trusted By -->
    <div class="Trusted">
        <div class="Trusted-img">
            <img src="<?php echo esc_url($img_base . 'standard-4.png'); ?>" alt="Trusted">
        </div>
        <ul class="trusted">
            <li><strong><?php echo $is_en ? 'Trusted by:' : 'Đối tác tin cậy:'; ?></strong></li>
            <li><strong>POSBANK</strong></li>
            <li><strong>Newland</strong></li>
            <li><strong>SUNMI</strong></li>
            <li><strong>Walmart</strong></li>
            <li><strong>Advantech</strong></li>
        </ul>
    </div>

    <!-- 6-Step OEM/ODM Service -->
    <div class="itt-Others">
        <div class="title">
            <h2><?php echo $is_en ? 'OEM/ODM Service' : 'Quy Trình Dịch Vụ OEM/ODM'; ?></h2>
            <i></i>
            <div class="short-about">
                <p><?php echo $is_en
                    ? 'Xiamen Hanin Co., Ltd. is experienced in providing customized solutions to meet specific demand from the clients.'
                    : 'Xiamen Hanin Co., Ltd. giàu kinh nghiệm cung cấp giải pháp tùy chỉnh chuyên sâu đáp ứng chính xác từng nhu cầu của khách hàng.'; ?></p>
            </div>
        </div>

        <div class="itt-other">
            <div class="itt-others">
                <h3><?php echo $is_en ? 'Step 1. Requirement Gathering' : 'Bước 1. Tiếp nhận yêu cầu'; ?></h3>
                <p><?php echo $is_en
                    ? 'We start with a detailed consultation to understand your unique requirements, ensuring our solutions align perfectly with your business goals.'
                    : 'Tư vấn chuyên sâu để nắm bắt đầy đủ yêu cầu kỹ thuật và mục tiêu kinh doanh của doanh nghiệp bạn.'; ?></p>
            </div>
            <div class="itt-others">
                <h3><?php echo $is_en ? 'Step 2. Design Engineering' : 'Bước 2. Thiết kế kỹ thuật'; ?></h3>
                <p><?php echo $is_en
                    ? 'Our expert engineers craft initial designs, inviting your feedback for refinement. This collaborative approach ensures the final product aligns with your vision.'
                    : 'Đội ngũ kỹ sư thiết kế bản mẫu ban đầu và phối hợp chỉnh sửa theo phản hồi để sản phẩm bám sát tầm nhìn của bạn.'; ?></p>
            </div>
            <div class="itt-others">
                <h3><?php echo $is_en ? 'Step 3. Motherboard Development and Fabrication' : 'Bước 3. Phát triển bo mạch & Chế tạo mẫu'; ?></h3>
                <p><?php echo $is_en
                    ? 'Upon design approval, we formalize the partnership and begin prototype development, turning your concept into reality.'
                    : 'Sau khi duyệt thiết kế, hai bên ký kết hợp tác và triển khai chế tạo nguyên mẫu, biến ý tưởng thành sản phẩm thực tế.'; ?></p>
            </div>
            <div class="itt-others">
                <h3><?php echo $is_en ? 'Step 4. Quality Assurance and Testing' : 'Bước 4. Đảm bảo chất lượng sản xuất'; ?></h3>
                <p><?php echo $is_en
                    ? 'We manufacture high-quality printers, adhering to strict quality standards.'
                    : 'Sản xuất hàng loạt máy in chất lượng cao tuân thủ nghiêm ngặt các tiêu chuẩn kiểm soát chất lượng.'; ?></p>
            </div>
            <div class="itt-others">
                <h3><?php echo $is_en ? 'Step 5. Testing and Compliance' : 'Bước 5. Kiểm thử & Chứng nhận tiêu chuẩn'; ?></h3>
                <p><?php echo $is_en
                    ? 'Each printer undergoes rigorous testing for performance and reliability, ensuring compliance with industry standards.'
                    : 'Mỗi máy in đều trải qua kiểm thử hiệu năng và độ bền khắt khe, đảm bảo đạt chuẩn quốc tế.'; ?></p>
            </div>
            <div class="itt-others">
                <h3><?php echo $is_en ? 'Step 6. Delivery and After-Sales Support' : 'Bước 6. Giao hàng & Hỗ trợ sau bán'; ?></h3>
                <p><?php echo $is_en
                    ? 'Timely delivery and comprehensive after-sales support ensure your satisfaction.'
                    : 'Giao hàng đúng tiến độ cùng chính sách hậu mãi, bảo hành và hỗ trợ kỹ thuật toàn diện.'; ?></p>
            </div>
        </div>
    </div>

    <!-- Full Line of Printers -->
    <div class="about-index-product">
        <div class="title">
            <h2><?php echo $is_en ? 'Full Line of Printers' : 'Đầy Đủ Các Dòng Máy In'; ?></h2>
            <i></i>
            <div class="text-product">
                <p><?php echo $is_en
                    ? 'A broad range of printers for retail, manufacturing, logistics, hospitality, healthcare, banking, etc. for POS receipts printing, shipping label printing, barcode label printing, product label printing, asset tag printing, portable printing, photo printing and more.'
                    : 'Danh mục máy in đa dạng cho bán lẻ, sản xuất, logistics, nhà hàng, y tế, ngân hàng... phục vụ in hóa đơn POS, tem vận chuyển, nhãn mã vạch, nhãn sản phẩm, tem tài sản, in di động và in ảnh.'; ?></p>
            </div>
        </div>

        <ul class="about-img-FULL">
            <li>
                <a href="<?php echo esc_url(hprt_product_url('tp585-2-inch-thermal-receipt-printer-tp585-585l', '/danh-muc/may-in-hoa-don-pos/')); ?>">
                    <img src="<?php echo esc_url($img_base . '1D-Barcode-Printer.png'); ?>" alt="58mm Thermal Receipt Printer">
                    <div class="text"><h3><?php echo $is_en ? '58mm Thermal Receipt Printer' : 'Máy in hóa đơn nhiệt 58mm'; ?></h3></div>
                </a>
            </li>
            <li>
                <a href="<?php echo esc_url(hprt_product_url('3-inch-thermal-pos-printer-tp808', '/danh-muc/may-in-hoa-don-pos/')); ?>">
                    <img src="<?php echo esc_url($img_base . 'POS-Printer.jpeg'); ?>" alt="80mm Thermal POS Printer">
                    <div class="text"><h3><?php echo $is_en ? '80mm Thermal POS Printer' : 'Máy in hóa đơn POS 80mm'; ?></h3></div>
                </a>
            </li>
            <li>
                <a href="<?php echo esc_url(hprt_product_url('3-inch-direct-thermal-label-printer-sl32', '/danh-muc/may-in-ma-vach-tem-nhan/')); ?>">
                    <img src="<?php echo esc_url($img_base . 'Thermal-Label-Printer.jpg'); ?>" alt="2, 3-inch Desktop Barcode Label Printer">
                    <div class="text"><h3><?php echo $is_en ? '2, 3-inch Desktop Barcode Label Printer (Thermal/Thermal Transfer)' : 'Máy in nhãn mã vạch để bàn 2, 3-inch'; ?></h3></div>
                </a>
            </li>
            <li>
                <a href="<?php echo esc_url(hprt_product_url('4-inch-thermal-transfer-label-printer', '/danh-muc/may-in-ma-vach-tem-nhan/')); ?>">
                    <img src="<?php echo esc_url($img_base . 'thermal-transfer-pcb-printer.jpg'); ?>" alt="4-inch Desktop Label Printer">
                    <div class="text"><h3><?php echo $is_en ? '4-inch Desktop Label Printer (Thermal/Thermal Transfer, 100m/300m Ribbon)' : 'Máy in nhãn để bàn 4-inch (Ribbon 100m/300m)'; ?></h3></div>
                </a>
            </li>
            <li>
                <a href="<?php echo esc_url(hprt_product_url('shipping-label-printer-n41', '/danh-muc/may-in-ma-vach-tem-nhan/')); ?>">
                    <img src="<?php echo esc_url($img_base . 'Portable-Express-Printer.jpeg'); ?>" alt="Shipping Label Printer">
                    <div class="text"><h3><?php echo $is_en ? 'Shipping Label Printer' : 'Máy in nhãn vận chuyển'; ?></h3></div>
                </a>
            </li>
            <li>
                <a href="<?php echo esc_url(hprt_product_url('industrial-barcode-printer-bravo-bingo-bravo-l', '/danh-muc/may-in-ma-vach-tem-nhan/')); ?>">
                    <img src="<?php echo esc_url($img_base . 'Industrial-Barcode-Printer.png'); ?>" alt="4, 6-inch Industrial Barcode Label Printer">
                    <div class="text"><h3><?php echo $is_en ? '4, 6-inch Industrial Barcode Label Printer' : 'Máy in mã vạch công nghiệp 4, 6-inch'; ?></h3></div>
                </a>
            </li>
            <li>
                <a href="<?php echo esc_url(hprt_product_url('mobile-printer-for-a4-paper-mt800', '/dien-tu-tieu-dung/')); ?>">
                    <img src="<?php echo esc_url($img_base . 'Intelligent-A4-Printer.png'); ?>" alt="Portable A4 Printer">
                    <div class="text"><h3><?php echo $is_en ? 'Portable A4 Printer' : 'Máy in A4 di động'; ?></h3></div>
                </a>
            </li>
            <li>
                <a href="<?php echo esc_url(hprt_product_url('mobile-label-printer-qutie', '/dien-tu-tieu-dung/')); ?>">
                    <img src="<?php echo esc_url($img_base . 'small-label-printer.jpg'); ?>" alt="Mini Label Printer">
                    <div class="text"><h3><?php echo $is_en ? 'Mini Label Printer' : 'Máy in nhãn mini'; ?></h3></div>
                </a>
            </li>
            <li>
                <a href="<?php echo esc_url(hprt_product_url('mini-photo-printer', '/dien-tu-tieu-dung/')); ?>">
                    <img src="<?php echo esc_url($img_base . 'Zink-Photo-Printer.jpg'); ?>" alt="Portable Photo Printer">
                    <div class="text"><h3><?php echo $is_en ? 'Portable Photo Printer' : 'Máy in ảnh di động'; ?></h3></div>
                </a>
            </li>
        </ul>
    </div>

    <!-- Partner with HPRT -->
    <div class="Contact-us">
        <div class="title">
            <h2><?php echo $is_en ? 'Partner with HPRT' : 'Hợp Tác Cùng HPRT'; ?></h2>
            <i></i>
            <div class="text-product">
                <p><?php echo $is_en
                    ? 'Our success is rooted in our customers’ achievements. We are dedicated to turning your innovative ideas into superior quality products. If you are looking for a trustworthy OEM/ODM printer factory, please contact us.'
                    : 'Thành công của chúng tôi gắn liền với thành công của khách hàng. HPRT cam kết biến mọi ý tưởng sáng tạo của bạn thành sản phẩm chất lượng vượt trội. Hãy liên hệ nếu bạn đang tìm kiếm nhà máy sản xuất máy in OEM/ODM uy tín.'; ?></p>
            </div>
        </div>
        <div class="contact">
            <h2><?php echo $is_en ? 'Start an OEM/ODM Partnership' : 'Bắt Đầu Hợp Tác OEM/ODM Ngay Hôm Nay'; ?></h2>
            <div class="contact-us">
                <a href="#inquiry-form"><strong><?php echo $is_en ? 'Contact Us' : 'Liên hệ với chúng tôi'; ?></strong></a>
            </div>
        </div>
    </div>

    <!-- FAQ -->
    <section class="hprt-faq">
        <div class="title">
            <h2><?php echo $is_en ? 'FAQ' : 'Câu Hỏi Thường Gặp (FAQ)'; ?></h2>
            <i></i>
        </div>

        <?php
        $faqs = $is_en ? [
            [
                'q' => 'What are your main product lines?',
                'a' => '<p>We specialize in a wide range of thermal printing solutions, including thermal printer mechanisms, POS printers, label printers, barcode printers, panel printers, and kiosk printers.</p><p>In addition, we also provide portable A4 printers, photo printers, instant cameras, scanners, PDAs, TTO printers, 3D printers, digital textile printers, and other related products to meet diversified application needs.</p>',
            ],
            [
                'q' => 'We would like to have our own brand, is that OK?',
                'a' => '<p>Yes. We support OEM and ODM services, including private labeling and customized product design.</p><p>Different models have different MOQ requirements, especially for OEM/ODM projects. Please contact us for detailed information.</p>',
            ],
            [
                'q' => 'Can you offer driver / SDK for the printers?',
                'a' => '<p>Yes. We provide drivers for Windows, Linux, OPOS, and macOS.</p><p>We also offer SDKs for WinCE, WinMobile, Android, and iOS, ensuring easy integration with various systems and platforms.</p>',
            ],
            [
                'q' => 'What is the warranty for your products?',
                'a' => '<ul><li>• 12 months warranty for finished printers</li><li>• 6 months warranty for the thermal print head of finished printers</li></ul>',
            ],
            [
                'q' => 'How do you control quality?',
                'a' => '<p>We operate under a strict quality management system and are ISO 9001 certified.</p><p>Our products have obtained multiple international certifications, including CCC, CE, FCC, RoHS, MIC, BSMI, PSE, and BIS, ensuring stable quality and global compliance.</p>',
            ],
            [
                'q' => 'Can you supply samples?',
                'a' => '<p>Yes. For selected models, we can provide 1–2 free samples.</p><p>The customer is responsible for the shipping cost. Please contact us to confirm sample availability and details.</p>',
            ],
            [
                'q' => 'What is your lead time?',
                'a' => '<ul><li>• For items in stock: immediate or short lead time</li><li>• For items not in stock: approximately 3 to 45 days</li></ul>',
            ],
            [
                'q' => 'What is your MOQ?',
                'a' => '<p>Our standard MOQ is 100 units.</p><p>Trial orders are welcome, and MOQ requirements may vary for OEM/ODM projects depending on the customization level.</p>',
            ],
        ] : [
            [
                'q' => 'Các dòng sản phẩm chính của HPRT là gì?',
                'a' => '<p>Chúng tôi chuyên về giải pháp in nhiệt đa dạng, gồm cơ chế máy in nhiệt, máy in hóa đơn POS, máy in nhãn, máy in mã vạch, máy in gắn bảng điều khiển (panel) và máy in kiosk.</p><p>Bên cạnh đó, HPRT còn cung cấp máy in A4 di động, máy in ảnh, máy ảnh tức thời, máy quét mã vạch, PDA, máy in TTO, máy in 3D, máy in dệt kỹ thuật số và nhiều thiết bị liên quan khác.</p>',
            ],
            [
                'q' => 'Chúng tôi muốn đặt thương hiệu riêng (OEM/ODM), có được không?',
                'a' => '<p>Có. HPRT hỗ trợ đầy đủ dịch vụ OEM và ODM, bao gồm in thương hiệu riêng và thiết kế tùy chỉnh theo yêu cầu.</p><p>Mỗi dòng máy sẽ có yêu cầu MOQ khác nhau tùy mức độ tùy biến. Vui lòng liên hệ để được tư vấn chi tiết.</p>',
            ],
            [
                'q' => 'HPRT có cung cấp Driver / SDK cho máy in không?',
                'a' => '<p>Có. Chúng tôi cung cấp đầy đủ driver cho Windows, Linux, OPOS và macOS.</p><p>Đồng thời cung cấp SDK cho WinCE, WinMobile, Android và iOS để tích hợp dễ dàng vào mọi hệ thống phần mềm.</p>',
            ],
            [
                'q' => 'Chế độ bảo hành sản phẩm như thế nào?',
                'a' => '<ul><li>• Bảo hành 12 tháng cho máy in thành phẩm</li><li>• Bảo hành 6 tháng cho đầu in nhiệt của máy in thành phẩm</li></ul>',
            ],
            [
                'q' => 'HPRT kiểm soát chất lượng bằng cách nào?',
                'a' => '<p>Chúng tôi vận hành hệ thống quản lý chất lượng nghiêm ngặt đạt chứng nhận ISO 9001.</p><p>Sản phẩm đạt hàng loạt chứng nhận quốc tế như CCC, CE, FCC, RoHS, MIC, BSMI, PSE và BIS.</p>',
            ],
            [
                'q' => 'Có thể cung cấp hàng mẫu (sample) không?',
                'a' => '<p>Có. Với một số dòng máy nhất định, chúng tôi hỗ trợ cung cấp 1–2 mẫu miễn phí.</p><p>Khách hàng chỉ chịu chi phí vận chuyển. Vui lòng liên hệ để xác nhận tình trạng mẫu.</p>',
            ],
            [
                'q' => 'Thời gian giao hàng (Lead time) là bao lâu?',
                'a' => '<ul><li>• Với hàng có sẵn kho: giao ngay hoặc trong thời gian rất ngắn</li><li>• Với đơn đặt sản xuất mới: khoảng 3 đến 45 ngày tùy số lượng</li></ul>',
            ],
            [
                'q' => 'Số lượng đặt hàng tối thiểu (MOQ) là bao nhiêu?',
                'a' => '<p>MOQ tiêu chuẩn của chúng tôi là 100 chiếc.</p><p>HPRT luôn hoan nghênh các đơn hàng dùng thử; với dự án OEM/ODM, MOQ sẽ linh hoạt theo mức độ tùy chỉnh.</p>',
            ],
        ];
        foreach ($faqs as $idx => $faq) :
        ?>
        <div class="hprt-faq-item<?php echo $idx === 0 ? ' active' : ''; ?>">
            <button type="button" class="hprt-faq-question">
                <span><?php echo esc_html($faq['q']); ?></span>
                <span class="hprt-faq-icon">+</span>
            </button>
            <div class="hprt-faq-answer-wrapper">
                <div class="hprt-faq-answer">
                    <?php echo $faq['a']; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </section>

    <!-- Why Choose Us -->
    <div class="itt-Others">
        <div class="title">
            <h2><?php echo $is_en ? 'Why Choose Us' : 'Tại Sao Chọn HPRT'; ?></h2>
            <i></i>
        </div>
        <div class="itt-Why">
            <div class="title-1">
                <h2><?php echo $is_en ? 'Excellence in Printer Manufacturing and Support' : 'Năng Lực Sản Xuất & Hỗ Trợ Hàng Đầu'; ?></h2>
                <i></i>
                <div class="short-about">
                    <p><?php echo $is_en
                        ? 'HPRT is your trusted partner for thermal and thermal transfer printers for commercial, industrial and individual applications.'
                        : 'HPRT là đối tác tin cậy về máy in nhiệt trực tiếp và truyền nhiệt cho thương mại, công nghiệp và người dùng cá nhân.'; ?></p>
                </div>
            </div>
            <div class="itt-why">
                <div class="itt-whys">
                    <img src="<?php echo esc_url($img_base . 'cooperate-3.png'); ?>" alt="3,000,000+ Printers Shipped">
                    <h3><?php echo $is_en ? '3,000,000+ Printers Shipped in 2023' : 'Hơn 3.000.000 Máy In Xuất Xưởng'; ?></h3>
                    <p><?php echo $is_en ? 'Trusted by 30+ printer brands' : 'Được hơn 30 thương hiệu máy in tin dùng'; ?></p>
                    <p><?php echo $is_en ? '1200+ production workers' : 'Hơn 1.200 công nhân sản xuất'; ?></p>
                    <p><?php echo $is_en ? 'Daily production capacity up to 10,000 printers' : 'Công suất lên tới 10.000 máy/ngày'; ?></p>
                </div>
                <div class="itt-whys">
                    <img src="<?php echo esc_url($img_base . 'R-D-3.png'); ?>" alt="400+ R&D Engineers">
                    <h3><?php echo $is_en ? '400+ R&D Engineers to Support Your Needs' : '400+ Kỹ Sư R&D Hỗ Trợ Chuyên Sâu'; ?></h3>
                    <p><?php echo $is_en
                        ? 'Specialized in printer software, firmware and driver development, appearance design, reliability tests, mechanical design, technical support, and more'
                        : 'Chuyên sâu về phần mềm, firmware, driver, thiết kế kiểu dáng, kiểm thử độ bền, cơ khí và hỗ trợ kỹ thuật'; ?></p>
                </div>
                <div class="itt-whys">
                    <img src="<?php echo esc_url($img_base . 'support-3.png'); ?>" alt="Dedicated Customer Support">
                    <h3><?php echo $is_en ? 'Dedicated Customer Support' : 'Hỗ Trợ Khách Hàng Tận Tâm'; ?></h3>
                    <p><?php echo $is_en ? 'Daily 10-hour phone support.' : 'Hỗ trợ điện thoại 10 giờ mỗi ngày.'; ?></p>
                    <p><?php echo $is_en ? '5-day, 8-hour email and instant messaging support.' : 'Hỗ trợ email & chat 8 giờ/ngày, 5 ngày/tuần.'; ?></p>
                    <p><?php echo $is_en ? '24-hour response for malfunctions.' : 'Phản hồi xử lý sự cố trong vòng 24 giờ.'; ?></p>
                </div>
                <div class="itt-whys">
                    <img src="<?php echo esc_url($img_base . 'standard-3.png'); ?>" alt="Certifications">
                    <h3><?php echo $is_en ? 'Certifications' : 'Chứng Nhận Quốc Tế'; ?></h3>
                    <p>ISO 9000 | ISO 14001 | CE | FCC | CB | ROHS | CCC</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ISO-certified Production Facilities -->
    <div class="pt-Others">
        <div class="title-1">
            <h2><?php echo $is_en ? 'ISO-certified Production Facilities' : 'Nhà Máy Sản Xuất Đạt Chuẩn ISO'; ?></h2>
            <i></i>
            <div class="short-about">
                <p><?php echo $is_en
                    ? 'We are proud to manufacture printers in our 30,000 sqm factory featuring dust-free workshops, 5 SMT production lines, and 35 production lines.'
                    : 'Tự hào sản xuất trong nhà máy rộng 30.000 m² với xưởng không bụi, 5 dây chuyền SMT và 35 dây chuyền lắp ráp hiện đại.'; ?></p>
            </div>
        </div>
        <div class="pt-other">
            <div class="pt-others"><img src="<?php echo esc_url($img_base . 'hanin-printer-factory-workshop-a.jpg'); ?>" alt="Factory Workshop A" loading="lazy"></div>
            <div class="pt-others"><img src="<?php echo esc_url($img_base . 'hanin-printer-factory-workshop-b.jpg'); ?>" alt="Factory Workshop B" loading="lazy"></div>
            <div class="pt-others"><img src="<?php echo esc_url($img_base . 'hanin-printer-factory-workshop-c.jpg'); ?>" alt="Factory Workshop C" loading="lazy"></div>
            <div class="pt-others"><img src="<?php echo esc_url($img_base . 'hanin-printer-factory-workshop-d.jpg'); ?>" alt="Factory Workshop D" loading="lazy"></div>
        </div>
    </div>

    <!-- Rigorous Quality Control Procedure -->
    <div class="Applications">
        <div class="title-1">
            <h2><?php echo $is_en ? 'Rigorous Quality Control Procedure' : 'Quy Trình Kiểm Soát Chất Lượng Nghiêm Ngặt'; ?></h2>
            <i></i>
        </div>
        <div class="applications">
            <div class="Applications-T">
                <div class="Applications-TXT">
                    <?php if ($is_en) : ?>
                        <p>Incoming raw materials are subjected to a quality inspection upon arrival. If they pass the inspection, they are stored in the warehouse.</p>
                        <p>During the manufacturing process, IPQC personnel inspect every machine on the production line to ensure they meet quality standards.</p>
                        <p>After manufacturing is complete, printers undergo a final quality control check. Once products pass the OQC, they are stored in the warehouse for distribution.</p>
                    <?php else : ?>
                        <p>Nguyên vật liệu đầu vào (IQC) đều được kiểm tra chất lượng nghiêm ngặt ngay khi nhập kho; chỉ những linh kiện đạt chuẩn mới được đưa vào lưu trữ.</p>
                        <p>Trong suốt quá trình sản xuất, đội ngũ IPQC kiểm tra từng thiết bị ngay trên dây chuyền để đảm bảo tuân thủ chặt chẽ tiêu chuẩn kỹ thuật.</p>
                        <p>Sau khi hoàn thiện lắp ráp, sản phẩm trải qua khâu kiểm tra đầu ra (OQC) toàn diện trước khi nhập kho xuất xưởng.</p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="applications-img">
                <img src="<?php echo esc_url($img_base . 'Quality-Control-Procedure.jpg'); ?>" alt="Quality Control Procedure" loading="lazy">
            </div>
        </div>
    </div>

    <!-- Comprehensive Product Test -->
    <div class="pt-Others">
        <div class="title-1">
            <h2><?php echo $is_en ? 'Comprehensive Product Test' : 'Kiểm Thử Sản Phẩm Toàn Diện'; ?></h2>
            <i></i>
            <div class="short-about">
                <p><?php echo $is_en
                    ? 'Every printer undergoes rigorous testing, including salt spray, vibration, temperature, electrostatic, and drop tests, to ensure superior durability, stability, and quality in various environments.'
                    : 'Mỗi máy in đều trải qua hàng loạt bài thử nghiệm khắc nghiệt gồm phun muối, rung lắc, nhiệt độ khắc nghiệt, phóng tĩnh điện và thả rơi để đảm bảo độ bền và độ ổn định vượt trội.'; ?></p>
            </div>
        </div>
        <div class="pt-other">
            <div class="pt-others"><img src="<?php echo esc_url($img_base . 'hanin-printer-factory-workshop.jpg'); ?>" alt="Product Testing 1" loading="lazy"></div>
            <div class="pt-others"><img src="<?php echo esc_url($img_base . 'printer-test-1.jpg'); ?>" alt="Product Testing 2" loading="lazy"></div>
            <div class="pt-others"><img src="<?php echo esc_url($img_base . 'printer-test-4.jpg'); ?>" alt="Product Testing 3" loading="lazy"></div>
            <div class="pt-others"><img src="<?php echo esc_url($img_base . 'printer-test-2.jpg'); ?>" alt="Product Testing 4" loading="lazy"></div>
        </div>
    </div>

    <!-- Certification -->
    <div class="pt-Others">
        <div class="title-1">
            <h2><?php echo $is_en ? 'Certification' : 'Chứng Nhận'; ?></h2>
            <i></i>
        </div>
        <div class="pt-other">
            <div class="pt-others-1"><img src="<?php echo esc_url($img_base . 'CE-certificate.jpg'); ?>" alt="CE certificate" loading="lazy"></div>
            <div class="pt-others-1"><img src="<?php echo esc_url($img_base . 'CE-certificate.jpg'); ?>" alt="CE certificate" loading="lazy"></div>
            <div class="pt-others-1"><img src="<?php echo esc_url($img_base . 'FCC-certificate.jpg'); ?>" alt="FCC certificate" loading="lazy"></div>
            <div class="pt-others-1"><img src="<?php echo esc_url($img_base . 'UKCA-certificate.png'); ?>" alt="UKCA certificate" loading="lazy"></div>
        </div>
    </div>

    <!-- Dynamic Inquiry Form -->
    <section id="inquiry-form" class="hprt-oem-inquiry">
        <div class="hprt-oem-inquiry-card">
            <h2><?php echo $is_en ? 'SEND INQUIRY NOW' : 'GỬI YÊU CẦU TƯ VẤN OEM/ODM'; ?></h2>
            <p class="hprt-oem-inquiry-sub"><?php echo $is_en
                ? 'Tell us about your OEM/ODM printer project and our team will respond promptly.'
                : 'Vui lòng để lại thông tin dự án OEM/ODM của bạn, đội ngũ HPRT Việt Nam sẽ liên hệ tư vấn sớm nhất.'; ?></p>

            <form class="hprt-ajax-quote-form" method="post">
                <input type="hidden" name="action" value="hprt_submit_quote">
                <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">
                <input type="hidden" name="topic" value="<?php echo esc_attr($is_en ? 'OEM/ODM Printer Inquiry' : 'Yêu cầu hợp tác OEM/ODM'); ?>">

                <div class="hprt-quote-grid">
                    <div class="hprt-quote-field">
                        <label for="oem-fullname"><?php echo $is_en ? 'Full Name *' : 'Họ và tên *'; ?></label>
                        <input id="oem-fullname" type="text" name="full_name" required placeholder="<?php echo esc_attr($is_en ? 'Enter your name' : 'Nhập họ và tên'); ?>">
                    </div>

                    <div class="hprt-quote-field">
                        <label for="oem-phone"><?php echo $is_en ? 'Phone Number *' : 'Số điện thoại *'; ?></label>
                        <input id="oem-phone" type="tel" name="phone" required placeholder="<?php echo esc_attr($is_en ? 'Enter phone number' : 'Nhập số điện thoại'); ?>">
                    </div>

                    <div class="hprt-quote-field">
                        <label for="oem-email">Email *</label>
                        <input id="oem-email" type="email" name="email" required placeholder="<?php echo esc_attr($is_en ? 'Business email preferred' : 'Nhập địa chỉ email'); ?>">
                    </div>

                    <div class="hprt-quote-field">
                        <label for="oem-company"><?php echo $is_en ? 'Company Name' : 'Tên công ty'; ?></label>
                        <input id="oem-company" type="text" name="company" placeholder="<?php echo esc_attr($is_en ? 'Optional' : 'Không bắt buộc'); ?>">
                    </div>

                    <div class="hprt-quote-field full">
                        <label for="oem-branch"><?php echo $is_en ? 'Support Branch *' : 'Chi nhánh tiếp nhận *'; ?></label>
                        <select id="oem-branch" name="branch" required>
                            <?php if (function_exists('hprt_vn_render_branch_options')) { hprt_vn_render_branch_options(true); } ?>
                        </select>
                    </div>

                    <div class="hprt-quote-field full">
                        <label for="oem-message"><?php echo $is_en ? 'Message / Requirements *' : 'Nội dung yêu cầu *'; ?></label>
                        <textarea id="oem-message" name="message" rows="4" required placeholder="<?php echo esc_attr($is_en ? 'Enter the services or printer models you need...' : 'Nhập dòng máy hoặc nhu cầu tùy biến OEM/ODM của bạn...'); ?>"></textarea>
                    </div>

                    <div class="hprt-quote-field full" style="align-items: center; margin-top: 6px;">
                        <button type="submit"><?php echo $is_en ? 'Send' : 'Gửi yêu cầu'; ?></button>
                    </div>
                </div>

                <div class="hprt-ajax-feedback" style="margin-top: 14px; text-align: center;"></div>
            </form>
        </div>
    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const items = document.querySelectorAll('.hprt-oem-page .hprt-faq-item');
    items.forEach(function (item) {
        const button = item.querySelector('.hprt-faq-question');
        const wrapper = item.querySelector('.hprt-faq-answer-wrapper');
        if (!button || !wrapper) return;

        if (item.classList.contains('active')) {
            wrapper.style.height = wrapper.scrollHeight + 'px';
        }

        button.addEventListener('click', function () {
            items.forEach(function (other) {
                if (other !== item) {
                    other.classList.remove('active');
                    const w = other.querySelector('.hprt-faq-answer-wrapper');
                    if (w) w.style.height = '0px';
                }
            });
            item.classList.toggle('active');
            wrapper.style.height = item.classList.contains('active') ? wrapper.scrollHeight + 'px' : '0px';
        });
    });
});
</script>

<?php get_footer(); ?>
