<?php
/**
 * Thermal Receipt Printer Landing Page Template
 * Bilingual (Vietnamese + English) matching https://www.hprt.com/Thermal-Receipt-Printer/
 */
if (!defined('ABSPATH')) {
    exit;
}

$is_en = (hprt_lang() === 'en');
$img_base = get_template_directory_uri() . '/assets/images/thermal-receipt-printer/';
$contact_url = hprt_url('/lien-he/');
$oem_url = hprt_url('/dich-vu-oem-odm/');
$pos_cat_url = hprt_url('/danh-muc/may-in-hoa-don-pos/');
$mobile_cat_url = hprt_url('/danh-muc/may-in-di-dong/');

if (!function_exists('hprt_rp_product_url')) {
    function hprt_rp_product_url(string $model, string $fallback): string {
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

$u_tp80n  = hprt_rp_product_url('TP80N', $pos_cat_url);
$u_tp807  = hprt_rp_product_url('TP807', $pos_cat_url);
$u_tp808  = hprt_rp_product_url('TP808', $pos_cat_url);
$u_tp805  = hprt_rp_product_url('TP805', $pos_cat_url);
$u_kp806  = hprt_rp_product_url('KP806', $pos_cat_url);
$u_tp80k  = hprt_rp_product_url('TP80K', $pos_cat_url);
$u_tp801  = hprt_rp_product_url('TP801', $pos_cat_url);
$u_tp809  = hprt_rp_product_url('TP809', $pos_cat_url);
$u_tp806  = hprt_rp_product_url('TP806', $pos_cat_url);
$u_tp585  = hprt_rp_product_url('TP585', $pos_cat_url);

get_header();
?>
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/thermal-receipt-printer.css?v=1.0'); ?>">

<main class="hprt-receipt-page">

    <!-- 1. Banner -->
    <section class="banner">
        <img src="<?php echo esc_url($img_base . 'banner.jpg'); ?>" alt="Receipt Printers" class="banner-p">
        <img src="<?php echo esc_url($img_base . 'banner-m.jpg'); ?>" alt="Receipt Printers" class="banner-m">
        <div class="banner-txt">
            <h1><?php echo $is_en ? 'Receipt Printers' : 'Máy in hóa đơn nhiệt'; ?></h1>
            <p><?php echo $is_en
                ? '20-Year Factory, Receipts Printing Solutions for Every Industry'
                : 'Nhà máy 20 năm kinh nghiệm, Giải pháp in hóa đơn cho mọi ngành nghề'; ?></p>
            <div class="banner-contact">
                <a href="#inquiry-form"><span><?php echo $is_en ? 'Request A Quote' : 'Yêu cầu báo giá'; ?></span></a>
                <a href="<?php echo esc_url($oem_url); ?>" class="btn-dark"><span><?php echo $is_en ? 'OEM/ODM Service' : 'Dịch vụ OEM/ODM'; ?></span></a>
            </div>
        </div>
    </section>

    <div class="max-width">

        <!-- 2. Intro -->
        <section class="container_1">
            <div class="content">
                <h3><?php echo $is_en ? 'HPRT - Global Leading Thermal Receipt Printer Manufacturer' : 'HPRT - Nhà sản xuất máy in hóa đơn nhiệt hàng đầu thế giới'; ?></h3>
                <p><?php echo $is_en
                    ? 'Welcome to HPRT, the source factory of receipt printers. As the global leader in the thermal printing industry, HPRT offers a wide range of thermal receipt printers.'
                    : 'Chào mừng đến với HPRT – nhà máy sản xuất máy in hóa đơn gốc. Là thương hiệu dẫn đầu toàn cầu trong lĩnh vực in nhiệt, HPRT cung cấp đa dạng các dòng máy in hóa đơn chất lượng cao.'; ?></p>
                <p><?php echo $is_en
                    ? 'Our receipt printers support the latest connectivity technologies, including USB, Wi-Fi, Bluetooth, Ethernet, Serial, and Parallel. Furthermore, our devices are fully compatible with market-leading programming languages and software platforms, ensuring seamless integration into various systems.'
                    : 'Máy in hóa đơn HPRT hỗ trợ đầy đủ các chuẩn kết nối mới nhất như USB, Wi-Fi, Bluetooth, Ethernet, Serial và Parallel, đồng thời tương thích hoàn hảo với các nền tảng phần mềm POS phổ biến trên thị trường.'; ?></p>
                <p><?php echo $is_en
                    ? 'We invite distributors, resellers, and system integrators to <a href="' . esc_url($contact_url) . '">contact us</a> for mutually beneficial cooperation. OEM/ODM receipt printers are available.'
                    : 'Chúng tôi hân hạnh mời các nhà phân phối, đại lý và đơn vị tích hợp hệ thống <a href="' . esc_url($contact_url) . '">liên hệ với chúng tôi</a> để hợp tác phát triển. Hỗ trợ đầy đủ dịch vụ OEM/ODM.'; ?></p>
            </div>
            <div class="image">
                <img src="<?php echo esc_url($img_base . 'pos-collection.jpg'); ?>" alt="Thermal Receipt Printer">
            </div>
        </section>

        <!-- 3. Point-of-Sale (POS) Receipt Printers -->
        <section>
            <div class="title">
                <h2><?php echo $is_en ? 'Point-of-Sale (POS) Receipt Printers' : 'Máy in hóa đơn bán hàng (POS)'; ?></h2>
                <i></i>
                <p><?php echo $is_en
                    ? 'HPRT POS receipt printers, including thermal POS printers, Portable receipt printers, POS printer modules for kiosks, etc.. HPRT has a full line of printers for every type of work environment, ranging from solutions for aesthetically-minded users looking for a stylish printer to printers for merchants who need a more durable option.'
                    : 'Dòng máy in hóa đơn POS của HPRT bao gồm máy in POS để bàn, máy in hóa đơn di động và mô-đun máy in cho kiosk, đáp ứng mọi môi trường làm việc từ quầy thu ngân sang trọng đến nhà bếp cường độ cao.'; ?></p>
            </div>
            <div class="printer-container">
                <div class="printer-item">
                    <a href="<?php echo esc_url($pos_cat_url); ?>">
                        <img src="<?php echo esc_url($img_base . 'POS-printer.png'); ?>" alt="Thermal POS Printers">
                    </a>
                    <h2><?php echo $is_en ? 'Thermal POS Printers' : 'Máy in POS nhiệt để bàn'; ?></h2>
                    <a href="<?php echo esc_url($pos_cat_url); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <a href="<?php echo esc_url($mobile_cat_url); ?>">
                        <img src="<?php echo esc_url($img_base . '3-inch-Mobile-Receipt-Printer-HM-E300.png'); ?>" alt="Portable Receipt Printers">
                    </a>
                    <h2><?php echo $is_en ? 'Portable Receipt Printers' : 'Máy in hóa đơn di động'; ?></h2>
                    <a href="<?php echo esc_url($mobile_cat_url); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <a href="<?php echo esc_url($u_tp808); ?>">
                        <img src="<?php echo esc_url($img_base . 'Kiosk-POS-Printer-Module.png'); ?>" alt="Kiosk POS Printer Module">
                    </a>
                    <h2><?php echo $is_en ? 'Kiosk POS Printer Module' : 'Mô-đun máy in POS Kiosk'; ?></h2>
                    <a href="<?php echo esc_url($u_tp808); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </div>
        </section>

        <!-- 4. Wireless/Bluetooth Receipt Printer -->
        <section>
            <div class="title">
                <h2><?php echo $is_en ? 'Wireless/Bluetooth Receipt Printer' : 'Máy in hóa đơn không dây / Bluetooth'; ?></h2>
                <i></i>
                <p><?php echo $is_en
                    ? 'Bluetooth receipt printers enable businesses to print receipts anywhere without the clutter of cables. HPRT manufactures both Bluetooth and WiFi receipt printers. Our wireless receipt printers provide a seamless, efficient, and mobile receipt printing solution.'
                    : 'Máy in hóa đơn Bluetooth & Wi-Fi giúp cửa hàng in bill ở mọi vị trí mà không vướng dây cáp, mang lại giải pháp in ấn linh hoạt, gọn gàng và hiệu quả cao.'; ?></p>
            </div>
            <div class="printer-container">
                <div class="printer-item2">
                    <a href="<?php echo esc_url($u_tp80n); ?>"><img src="<?php echo esc_url($img_base . 'Thermal-Receipt-Printer-TP80N-H.png'); ?>" alt="TP80N-H"></a>
                    <h2>TP80N-H</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Bluetooth Thermal Receipt Printer' : 'Máy in hóa đơn nhiệt Bluetooth'; ?></h2>
                    <a href="<?php echo esc_url($u_tp80n); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item2">
                    <a href="<?php echo esc_url($u_tp807); ?>"><img src="<?php echo esc_url($img_base . '3-inch-Thermal-POS-Printer-TP807.png'); ?>" alt="TP807"></a>
                    <h2>TP807</h2>
                    <h2 class="sub-name"><?php echo $is_en ? '80mm Bluetooth Receipt Printer' : 'Máy in hóa đơn Bluetooth 80mm'; ?></h2>
                    <a href="<?php echo esc_url($u_tp807); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item2">
                    <a href="<?php echo esc_url($u_tp808); ?>"><img src="<?php echo esc_url($img_base . 'POS-printer.png'); ?>" alt="TP808"></a>
                    <h2>TP808</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Wireless Receipt Printer' : 'Máy in hóa đơn không dây'; ?></h2>
                    <a href="<?php echo esc_url($u_tp808); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item2">
                    <a href="<?php echo esc_url($pos_cat_url); ?>"><img src="<?php echo esc_url($img_base . 'SP900-POS-Printer.png'); ?>" alt="SP900"></a>
                    <h2>SP900</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Bluetooth Receipt Printer' : 'Máy in hóa đơn Bluetooth'; ?></h2>
                    <a href="<?php echo esc_url($pos_cat_url); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </div>
        </section>

        <!-- 5. USB/Ethernet Receipt Printer -->
        <section>
            <div class="title">
                <h2><?php echo $is_en ? 'USB/Ethernet Receipt Printer' : 'Máy in hóa đơn USB / LAN (Ethernet)'; ?></h2>
                <i></i>
                <p><?php echo $is_en
                    ? 'USB and Ethernet receipt printers offer reliable and fast printing solutions for businesses. The USB connection allows for simple plug-and-play setup. Ethernet printers are ideal for businesses that require multiple terminals to access the printer across a network.'
                    : 'Máy in hóa đơn cổng USB và mạng LAN mang lại độ ổn định và tốc độ vượt trội: cắm là chạy qua USB hoặc chia sẻ in ấn đồng thời cho nhiều máy thu ngân qua mạng LAN.'; ?></p>
            </div>
            <div class="printer-container">
                <div class="printer-item">
                    <a href="<?php echo esc_url($u_tp805); ?>"><img src="<?php echo esc_url($img_base . '80mm-Thermal-POS-Receipt-Printer.png'); ?>" alt="TP805L"></a>
                    <h2>TP805L</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'USB/Ethernet Receipt Printer' : 'Máy in hóa đơn USB / LAN'; ?></h2>
                    <a href="<?php echo esc_url($u_tp805); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <a href="<?php echo esc_url($u_kp806); ?>"><img src="<?php echo esc_url($img_base . 'Ethernet-Receipt-Printer.png'); ?>" alt="KP806 PLUS"></a>
                    <h2>KP806 PLUS</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Ethernet Receipt Printer' : 'Máy in hóa đơn bếp mạng LAN'; ?></h2>
                    <a href="<?php echo esc_url($u_kp806); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <a href="<?php echo esc_url($u_tp80k); ?>"><img src="<?php echo esc_url($img_base . 'USB-Receipt-Printer.png'); ?>" alt="TP80K"></a>
                    <h2>TP80K</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'USB Receipt Printer' : 'Máy in hóa đơn USB'; ?></h2>
                    <a href="<?php echo esc_url($u_tp80k); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </div>
        </section>

        <!-- 6. Custom Receipt Printer -->
        <section>
            <div class="title">
                <h2><?php echo $is_en ? 'Custom Receipt Printer' : 'Máy in hóa đơn tùy chỉnh (OEM/ODM)'; ?></h2>
                <i></i>
            </div>
            <div class="container_1">
                <div class="content">
                    <p><?php echo $is_en
                        ? 'HPRT has 19 years of experience in the R&D and manufacturing of receipt printers. We provide custom receipt printers tailored to industries such as retail, hospitality, healthcare, logistics, banking and financial services and more.'
                        : 'HPRT có gần 20 năm kinh nghiệm R&D và sản xuất máy in hóa đơn. Chúng tôi cung cấp giải pháp máy in tùy chỉnh riêng cho bán lẻ, nhà hàng, y tế, logistics, ngân hàng và nhiều lĩnh vực khác.'; ?></p>
                    <p><?php echo $is_en
                        ? 'Our receipt printers are highly customizable, supporting diverse operating systems and offering options like Wi-Fi and Bluetooth connectivity. HPRT printers integrate seamlessly with various POS systems.'
                        : 'Thiết bị dễ dàng tùy biến về phần cứng, firmware, cổng kết nối Wi-Fi/Bluetooth và tương thích đa hệ điều hành để tích hợp mượt mà với mọi hệ thống POS.'; ?></p>
                    <p><?php echo $is_en
                        ? "We offer comprehensive technical support and warranty services. Whether you're a printer brand, software developer, or system integrator, HPRT is your trusted partner in custom receipt printers."
                        : 'Chúng tôi cung cấp dịch vụ hỗ trợ kỹ thuật và bảo hành toàn diện cho các thương hiệu máy in, nhà phát triển phần mềm và đơn vị tích hợp hệ thống.'; ?></p>
                    <p><?php echo $is_en ? 'Contact us today to discuss your specific printer needs.' : 'Hãy liên hệ với chúng tôi ngay hôm nay để trao đổi nhu cầu riêng của bạn.'; ?></p>
                    <div class="contact-1">
                        <a href="<?php echo esc_url($contact_url); ?>"><?php echo $is_en ? 'Contact Us' : 'Liên hệ ngay'; ?></a>
                    </div>
                </div>
                <div class="image">
                    <img src="<?php echo esc_url($img_base . 'pos.png'); ?>" alt="Custom Thermal Receipt Printer">
                </div>
            </div>
        </section>

        <!-- 7. Receipt Printer Videos -->
        <section>
            <div class="title">
                <h2><?php echo $is_en ? 'Receipt Printer Videos' : 'Video máy in hóa đơn HPRT'; ?></h2>
                <i></i>
            </div>
            <div class="YTB">
                <div class="ytb">
                    <ul>
                        <li><iframe src="https://www.youtube.com/embed/1ETGTFl0g9A" title="HPRT Receipt Printer Video 1" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe></li>
                        <li><iframe src="https://www.youtube.com/embed/62f1lzLhOuw" title="HPRT Receipt Printer Video 2" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe></li>
                        <li><iframe src="https://www.youtube.com/embed/OS1az1xOecQ" title="HPRT Receipt Printer Video 3" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe></li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- 8. Best Selling Thermal Receipt Printers -->
        <section>
            <div class="title">
                <h2><?php echo $is_en ? 'Best Selling Thermal Receipt Printers' : 'Các dòng máy in hóa đơn bán chạy nhất'; ?></h2>
                <i></i>
            </div>
            <div class="content-container">
                <div class="content-item">
                    <div class="text">
                        <h2><?php echo $is_en ? 'Best Bluetooth/Wi-Fi Receipt Printer' : 'Máy in hóa đơn Bluetooth / Wi-Fi tốt nhất'; ?></h2>
                        <p>
                            <a href="<?php echo esc_url($u_tp80n); ?>">TP80N/TP80NL</a>,
                            <a href="<?php echo esc_url($u_tp807); ?>">TP807</a>,
                            <a href="<?php echo esc_url($u_tp808); ?>">TP808</a>,
                            <a href="<?php echo esc_url($u_tp801); ?>">TP801</a>,
                            <a href="<?php echo esc_url($u_tp809); ?>">TP809</a>,
                            <a href="<?php echo esc_url($u_tp806); ?>">TP806</a>,
                            <a href="<?php echo esc_url($u_tp805); ?>">TP805</a>
                            <?php echo $is_en
                                ? ' provide wireless connectivity options, facilitating easy integration into existing POS systems and ensuring flexible placement within business environments.'
                                : ' cung cấp tùy chọn kết nối không dây linh hoạt, dễ dàng tích hợp vào hệ thống POS hiện có và bố trí gọn gàng tại quầy thu ngân.'; ?>
                        </p>
                    </div>
                    <div class="image"><img src="<?php echo esc_url($img_base . 'm1.jpg'); ?>" alt="Best Bluetooth/Wi-Fi Receipt Printer"></div>
                </div>
                <div class="content-item">
                    <div class="text">
                        <h2><?php echo $is_en ? 'Best Kitchen Printer' : 'Máy in bếp tốt nhất'; ?></h2>
                        <p>
                            <a href="<?php echo esc_url($u_kp806); ?>">KP806 PLUS</a>,
                            <a href="<?php echo esc_url($u_tp805); ?>">TP805</a>,
                            <a href="<?php echo esc_url($u_tp806); ?>">TP806</a>
                            <?php echo $is_en
                                ? ' are built to endure the demanding conditions of a commercial kitchen, offering consistent and speedy printing to streamline order processing.'
                                : ' được thiết kế chịu nhiệt, chống dầu mỡ trong môi trường bếp nhà hàng, đảm bảo in bill order liên tục và nhanh chóng.'; ?>
                        </p>
                    </div>
                    <div class="image"><img src="<?php echo esc_url($img_base . 'm2.jpg'); ?>" alt="Best Kitchen Printer"></div>
                </div>
                <div class="content-item">
                    <div class="text">
                        <h2><?php echo $is_en ? 'Best Wall-mounted Receipt Printer' : 'Máy in hóa đơn treo tường tốt nhất'; ?></h2>
                        <p>
                            <a href="<?php echo esc_url($u_tp80k); ?>">TP80K</a>,
                            <a href="<?php echo esc_url($u_tp805); ?>">TP805</a>
                            <?php echo $is_en
                                ? ' can be mounted on walls, saving counter space and making them ideal for locations with limited space.'
                                : ' hỗ trợ gắn tường tiện lợi, tối ưu diện tích quầy pha chế và khu vực có không gian hẹp.'; ?>
                        </p>
                    </div>
                    <div class="image"><img src="<?php echo esc_url($img_base . 'm3.jpg'); ?>" alt="Best Wall-mounted Receipt Printer"></div>
                </div>
                <div class="content-item">
                    <div class="text">
                        <h2><?php echo $is_en ? 'Best Cloud Receipt Printer (mPOS)' : 'Máy in hóa đơn Cloud (mPOS) tốt nhất'; ?></h2>
                        <p>
                            <a href="<?php echo esc_url($u_tp808); ?>">TP808-i</a>
                            <?php echo $is_en
                                ? ' is tailored for cloud-based point of sale systems, offering seamless connectivity and remote printing capabilities.'
                                : ' được tối ưu cho các hệ thống bán hàng nền tảng đám mây, hỗ trợ kết nối ổn định và in đơn hàng từ xa.'; ?>
                        </p>
                    </div>
                    <div class="image"><img src="<?php echo esc_url($img_base . 'm4.png'); ?>" alt="Best Cloud Receipt Printer"></div>
                </div>
                <div class="content-item">
                    <div class="text">
                        <h2><?php echo $is_en ? 'Best 58mm Thermal Receipt Printer' : 'Máy in hóa đơn nhiệt 58mm tốt nhất'; ?></h2>
                        <p>
                            <a href="<?php echo esc_url($u_tp585); ?>">TP585/585L</a>
                            <?php echo $is_en
                                ? ' are compact and efficient, suited for businesses that require smaller receipt widths and portability.'
                                : ' sở hữu thiết kế nhỏ gọn, hiệu năng ổn định, phù hợp cho các mô hình bán lẻ cần khổ giấy 58mm tiết kiệm.'; ?>
                        </p>
                    </div>
                    <div class="image"><img src="<?php echo esc_url($img_base . 'm5.png'); ?>" alt="Best 58mm Thermal Receipt Printer"></div>
                </div>
            </div>
        </section>

        <!-- 9. Why HPRT Thermal Receipt Printers? -->
        <section class="itt-Others">
            <div class="title">
                <h2><?php echo $is_en ? 'Why HPRT Thermal Receipt Printers?' : 'Tại sao nên chọn máy in hóa đơn nhiệt HPRT?'; ?></h2>
                <i></i>
                <p><?php echo $is_en
                    ? '20-Year Thermal Receipt Printer factory. Global top printer brands choose us as their ODM manufacturer, entrusting us with full responsibility for R&D and manufacturing.'
                    : 'Nhà máy sản xuất máy in hóa đơn 20 năm kinh nghiệm, là đối tác ODM tin cậy của các thương hiệu máy in hàng đầu toàn cầu.'; ?></p>
            </div>
            <div class="itt-why">
                <div class="itt-whys-1">
                    <h3><?php echo $is_en ? 'Up to 150-Kilometer Thermal Printer Head (TPH) Lifetime' : 'Tuổi thọ đầu in nhiệt lên đến 150 km'; ?></h3>
                    <p><?php echo $is_en
                        ? 'The PRT advanced thermal printer mechanism offers clear, stable, and durable receipt printing performance.'
                        : 'Cơ chế đầu in nhiệt tiên tiến của PRT mang lại bản in sắc nét, vận hành ổn định và bền bỉ lâu dài.'; ?></p>
                </div>
                <div class="itt-whys-1">
                    <h3><?php echo $is_en ? 'Up to 2 Million Receipt Paper Cuts' : 'Độ bền dao cắt lên đến 2 triệu lần cắt'; ?></h3>
                    <p><?php echo $is_en
                        ? 'Dual cutter technology addresses common issues such as cutter wear, uneven cutting, and incomplete cuts.'
                        : 'Công nghệ dao cắt kép khắc phục triệt để tình trạng mòn dao, cắt lệch hoặc kẹt giấy.'; ?></p>
                </div>
                <div class="itt-whys-1">
                    <h3><?php echo $is_en ? 'Print and Media Width Options' : 'Tùy chọn khổ in & khổ giấy linh hoạt'; ?></h3>
                    <p><?php echo $is_en
                        ? 'Supports receipt printing widths of 48/72 mm and media widths of 58/80 mm, with an adjustable paper guide to accommodate various paper widths.'
                        : 'Hỗ trợ khổ in 48/72 mm và cuộn giấy 58/80 mm với thanh dẫn hướng điều chỉnh linh hoạt.'; ?></p>
                </div>
                <div class="itt-whys-1">
                    <h3><?php echo $is_en ? 'Easy-Paper Loading Design' : 'Thiết kế nạp giấy dễ dàng'; ?></h3>
                    <p><?php echo $is_en
                        ? 'Features a drop-in easy-loading paper structure, supporting both upward and forward paper feed for easy and efficient operation.'
                        : 'Cơ cấu thả cuộn giấy nhanh chóng, hỗ trợ ra giấy phía trên hoặc phía trước thuận tiện thao tác.'; ?></p>
                </div>
                <div class="itt-whys-1">
                    <h3><?php echo $is_en ? 'All-Metal Printer Mechanism Structure' : 'Khung cơ khí hoàn toàn bằng kim loại'; ?></h3>
                    <p><?php echo $is_en
                        ? 'Enhances the receipt printer’s stability, heat dissipation, and electrostatic discharge capability.'
                        : 'Tăng độ vững chắc, khả năng tản nhiệt và chống tĩnh điện cho máy in khi hoạt động liên tục.'; ?></p>
                </div>
                <div class="itt-whys-1">
                    <h3><?php echo $is_en ? 'Dual Row DIP Switch Design' : 'Thiết kế công tắc DIP 2 hàng tiện lợi'; ?></h3>
                    <p><?php echo $is_en
                        ? 'Allows for easy adjustment of serial port transmission parameters and printing density even when the printer is not powered on.'
                        : 'Cho phép cài đặt nhanh tốc độ truyền cổng Serial và độ đậm nét ngay cả khi chưa bật nguồn máy.'; ?></p>
                </div>
            </div>
        </section>

        <!-- 10. Excellence in Receipt Printer Manufacturing and Support -->
        <section class="itt-Others">
            <div class="title-1">
                <h2><?php echo $is_en ? 'Excellence in Receipt Printer Manufacturing and Support' : 'Năng lực sản xuất & hỗ trợ hàng đầu'; ?></h2>
                <i></i>
                <div class="short-about">
                    <p><?php echo $is_en
                        ? 'HPRT is your trusted partner for thermal and thermal transfer printers for commercial, industrial and individual applications.'
                        : 'HPRT là đối tác tin cậy trong lĩnh vực máy in nhiệt cho ứng dụng thương mại, công nghiệp và cá nhân.'; ?></p>
                </div>
            </div>
            <div class="itt-why">
                <div class="itt-whys">
                    <img src="<?php echo esc_url($img_base . 'cooperate-3.png'); ?>" alt="3,000,000+ Printers Shipped">
                    <h3><?php echo $is_en ? '3,000,000+ Printers Shipped in 2023' : 'Hơn 3.000.000+ máy xuất xưởng mỗi năm'; ?></h3>
                    <p><?php echo $is_en ? 'Trusted by 30+ printer brands' : 'Được tin dùng bởi 30+ thương hiệu máy in'; ?></p>
                    <p><?php echo $is_en ? '1200+ production workers' : 'Hơn 1.200 nhân sự sản xuất'; ?></p>
                    <p><?php echo $is_en ? 'Daily production capacity up to 10,000 printers' : 'Công suất lên đến 10.000 máy/ngày'; ?></p>
                </div>
                <div class="itt-whys">
                    <img src="<?php echo esc_url($img_base . 'R-D-3.png'); ?>" alt="400+ R&D Engineers">
                    <h3><?php echo $is_en ? '400+ R&D Engineers to Support Your Needs' : 'Đội ngũ 400+ kỹ sư R&D chuyên sâu'; ?></h3>
                    <p><?php echo $is_en
                        ? 'Specialized in printer software, firmware and driver development, appearance design, reliability tests, mechanical design, technical support, and more'
                        : 'Chuyên phát triển phần mềm, firmware, driver, thiết kế kiểu dáng, cơ khí và kiểm thử độ bền'; ?></p>
                </div>
                <div class="itt-whys">
                    <img src="<?php echo esc_url($img_base . 'support-3.png'); ?>" alt="Dedicated Customer Support">
                    <h3><?php echo $is_en ? 'Dedicated Customer Support' : 'Hỗ trợ khách hàng tận tâm'; ?></h3>
                    <p><?php echo $is_en ? 'Daily 10-hour phone support.' : 'Hỗ trợ qua điện thoại 10 giờ mỗi ngày.'; ?></p>
                    <p><?php echo $is_en ? '5-day, 8-hour email and instant messaging support.' : 'Hỗ trợ email và tin nhắn trực tuyến 5 ngày/tuần.'; ?></p>
                    <p><?php echo $is_en ? '24-hour response for malfunctions.' : 'Phản hồi xử lý sự cố trong vòng 24 giờ.'; ?></p>
                </div>
                <div class="itt-whys">
                    <img src="<?php echo esc_url($img_base . 'standard-3.png'); ?>" alt="Certifications">
                    <h3><?php echo $is_en ? 'Certifications' : 'Chứng nhận tiêu chuẩn'; ?></h3>
                    <p>ISO 9000 | ISO 14001 | CE | FCC | CB | ROHS | CCC</p>
                </div>
            </div>
        </section>

        <!-- 11. ISO-certified Production Facilities -->
        <section class="pt-Others">
            <div class="title-1">
                <h2><?php echo $is_en ? 'ISO-certified Production Facilities' : 'Nhà máy sản xuất đạt chuẩn ISO'; ?></h2>
                <i></i>
                <div class="short-about">
                    <p><?php echo $is_en
                        ? 'We are proud to manufacture printers in our 30,000 sqm factory featuring dust-free workshops, 5 SMT production lines, and 35 production lines.'
                        : 'Sản xuất tại nhà máy rộng 30.000 m² với phòng sạch không bụi, 5 dây chuyền SMT và 35 dây chuyền lắp ráp hiện đại.'; ?></p>
                </div>
            </div>
            <div class="pt-other">
                <div class="pt-others"><img src="<?php echo esc_url($img_base . 'hanin-printer-factory-workshop-a.jpg'); ?>" alt="Workshop A"></div>
                <div class="pt-others"><img src="<?php echo esc_url($img_base . 'hanin-printer-factory-workshop-b.jpg'); ?>" alt="Workshop B"></div>
                <div class="pt-others"><img src="<?php echo esc_url($img_base . 'hanin-printer-factory-workshop-c.jpg'); ?>" alt="Workshop C"></div>
                <div class="pt-others"><img src="<?php echo esc_url($img_base . 'hanin-printer-factory-workshop-d.jpg'); ?>" alt="Workshop D"></div>
            </div>
        </section>

        <!-- 12. Rigorous Quality Control Procedure -->
        <section class="Applications">
            <div class="title-1">
                <h2><?php echo $is_en ? 'Rigorous Quality Control Procedure' : 'Quy trình kiểm soát chất lượng nghiêm ngặt'; ?></h2>
                <i></i>
            </div>
            <div class="applications">
                <div class="Applications-T">
                    <div class="Applications-TXT">
                        <p><?php echo $is_en
                            ? 'Incoming raw materials are subjected to a quality inspection upon arrival. If they pass the inspection, they are stored in the warehouse.'
                            : 'Nguyên vật liệu đầu vào (IQC) được kiểm tra chất lượng nghiêm ngặt trước khi nhập kho sản xuất.'; ?></p>
                        <p><?php echo $is_en
                            ? 'During the manufacturing process, IPQC personnel inspect every machine on the production line to ensure they meet quality standards.'
                            : 'Trong quá trình lắp ráp, đội ngũ IPQC kiểm tra từng thiết bị trực tiếp trên dây chuyền để đảm bảo đạt chuẩn kỹ thuật.'; ?></p>
                        <p><?php echo $is_en
                            ? 'After manufacturing is complete, printers undergo a final quality control check. Once products pass the OQC, they are stored in the warehouse for distribution.'
                            : 'Sau khi hoàn thiện, toàn bộ máy in trải qua bước kiểm định xuất xưởng (OQC) trước khi đóng gói và phân phối.'; ?></p>
                    </div>
                </div>
                <div class="applications-img">
                    <img src="<?php echo esc_url($img_base . 'Quality-Control-Procedure.jpg'); ?>" alt="Quality Control Procedure">
                </div>
            </div>
        </section>

        <!-- 13. Comprehensive Product Test -->
        <section class="pt-Others">
            <div class="title-1">
                <h2><?php echo $is_en ? 'Comprehensive Product Test' : 'Kiểm thử sản phẩm toàn diện'; ?></h2>
                <i></i>
                <div class="short-about">
                    <p><?php echo $is_en
                        ? 'Every printer undergoes rigorous testing, including salt spray, vibration, temperature, electrostatic, and drop tests, to ensure superior durability, stability, and quality in various environments.'
                        : 'Mỗi máy in đều trải qua các bài kiểm tra khắt khe như phun muối, rung lắc, nhiệt độ khắc nghiệt, chống tĩnh điện và thử nghiệm thả rơi.'; ?></p>
                </div>
            </div>
            <div class="pt-other">
                <div class="pt-others"><img src="<?php echo esc_url($img_base . 'hanin-printer-factory-workshop.jpg'); ?>" alt="Product Test 1"></div>
                <div class="pt-others"><img src="<?php echo esc_url($img_base . 'printer-test-1.jpg'); ?>" alt="Product Test 2"></div>
                <div class="pt-others"><img src="<?php echo esc_url($img_base . 'printer-test-4.jpg'); ?>" alt="Product Test 3"></div>
                <div class="pt-others"><img src="<?php echo esc_url($img_base . 'printer-test-2.jpg'); ?>" alt="Product Test 4"></div>
            </div>
        </section>

        <!-- 14. Certification -->
        <section class="pt-Others">
            <div class="title-1">
                <h2><?php echo $is_en ? 'Certification' : 'Chứng nhận quốc tế'; ?></h2>
                <i></i>
            </div>
            <div class="pt-other">
                <div class="pt-others-1"><img src="<?php echo esc_url($img_base . 'CE-certificate.jpg'); ?>" alt="CE Certificate"></div>
                <div class="pt-others-1"><img src="<?php echo esc_url($img_base . 'CE-certificate.jpg'); ?>" alt="CE Certificate"></div>
                <div class="pt-others-1"><img src="<?php echo esc_url($img_base . 'FCC-certificate.jpg'); ?>" alt="FCC Certificate"></div>
                <div class="pt-others-1"><img src="<?php echo esc_url($img_base . 'UKCA-certificate.png'); ?>" alt="UKCA Certificate"></div>
            </div>
        </section>

    </div>

    <!-- 15. Inquiry Form -->
    <section class="hprt-rp-inquiry" id="inquiry-form">
        <div class="hprt-rp-inquiry-box">
            <h2><?php echo $is_en ? 'SEND INQUIRY NOW' : 'Gửi yêu cầu tư vấn & báo giá'; ?></h2>
            <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                <input type="hidden" name="action" value="hprt_vn_submit_inquiry">
                <?php wp_nonce_field('hprt_vn_inquiry_nonce', '_wpnonce'); ?>
                <input type="hidden" name="product_interest" value="Thermal Receipt Printer">
                <div class="hprt-rp-form-row">
                    <label><?php echo $is_en ? 'Branch:' : 'Chi nhánh:'; ?></label>
                    <select name="branch" required>
                        <?php hprt_vn_render_branch_options(true); ?>
                    </select>
                </div>
                <div class="hprt-rp-form-row">
                    <label><?php echo $is_en ? 'Full Name *:' : 'Họ và tên *:'; ?></label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="hprt-rp-form-row">
                    <label><?php echo $is_en ? 'E-mail *:' : 'Email *:'; ?></label>
                    <input type="email" name="email" required>
                </div>
                <div class="hprt-rp-form-row">
                    <label><?php echo $is_en ? 'Company:' : 'Công ty:'; ?></label>
                    <input type="text" name="company">
                </div>
                <div class="hprt-rp-form-row">
                    <label><?php echo $is_en ? 'Message *:' : 'Nội dung yêu cầu *:'; ?></label>
                    <textarea name="message" required></textarea>
                </div>
                <button type="submit" class="hprt-rp-submit"><?php echo $is_en ? 'Send' : 'Gửi yêu cầu'; ?></button>
            </form>
        </div>
    </section>

</main>

<?php
get_footer();
