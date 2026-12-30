<?php
/**
 * Thermal Label Printer Landing Page Template
 * Bilingual (Vietnamese + English) matching https://www.hprt.com/Thermal-Label-Printer/
 */
if (!defined('ABSPATH')) {
    exit;
}

$is_en = (hprt_lang() === 'en');
$img_base = get_template_directory_uri() . '/assets/images/thermal-label-printer/';
$contact_url = hprt_url('/lien-he/');
$oem_url = hprt_url('/dich-vu-oem-odm/');
$label_cat_url = hprt_url('/danh-muc/may-in-ma-vach-tem-nhan/');

if (!function_exists('hprt_lp_product_url')) {
    function hprt_lp_product_url(string $model, string $fallback): string {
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

$u_lpq58   = hprt_lp_product_url('LPQ58', $label_cat_url);
$u_lpq80   = hprt_lp_product_url('LPQ80', $label_cat_url);
$u_sl32    = hprt_lp_product_url('SL32', $label_cat_url);
$u_hd100   = hprt_lp_product_url('HD100', $label_cat_url);
$u_ht300   = hprt_lp_product_url('HT300', $label_cat_url);
$u_ares    = hprt_lp_product_url('Ares', $label_cat_url);
$u_gamma   = hprt_lp_product_url('Gamma', $label_cat_url);
$u_apollo  = hprt_lp_product_url('Apollo', $label_cat_url);
$u_ht600   = hprt_lp_product_url('HT600', $label_cat_url);
$u_grand   = hprt_lp_product_url('Grand', $label_cat_url);
$u_glory   = hprt_lp_product_url('Glory-L', $label_cat_url);
$u_bingo   = hprt_lp_product_url('Bingo', $label_cat_url);
$u_sl42    = hprt_lp_product_url('SL42', $label_cat_url);
$u_sl43    = hprt_lp_product_url('SL43', $label_cat_url);
$u_n41     = hprt_lp_product_url('N41', $label_cat_url);
$u_hmt3    = hprt_lp_product_url('HM-T3', $label_cat_url);
$u_hma300s = hprt_lp_product_url('HM-A300S', $label_cat_url);
$u_hma300e = hprt_lp_product_url('HM-A300E', $label_cat_url);
$u_h11     = hprt_lp_product_url('H11', $label_cat_url);
$u_qutie   = hprt_lp_product_url('Qutie', $label_cat_url);
$u_m11     = hprt_lp_product_url('M11', $label_cat_url);

get_header();
?>
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/thermal-label-printer.css?v=1.0'); ?>">

<main class="hprt-label-page">

    <!-- 1. Banner -->
    <section class="banner">
        <img src="<?php echo esc_url($img_base . 'SL32-banner.jpg'); ?>" alt="Thermal Label Printer" class="banner-p">
        <img src="<?php echo esc_url($img_base . 'banner-m.jpg'); ?>" alt="Thermal Label Printer" class="banner-m">
        <div class="banner-txt">
            <h1><?php echo $is_en ? 'Thermal Label Printer' : 'Máy in tem nhãn nhiệt'; ?></h1>
            <p><?php echo $is_en
                ? 'Efficient & Reliable Thermal Label Printing Solutions for Every Need'
                : 'Giải pháp in tem nhãn nhiệt hiệu quả & bền bỉ cho mọi nhu cầu'; ?></p>
            <div class="banner-contact">
                <a href="#inquiry-form"><span><?php echo $is_en ? 'REQUEST A Quote' : 'Yêu cầu báo giá'; ?></span></a>
                <a href="<?php echo esc_url($oem_url); ?>" class="btn-dark"><span><?php echo $is_en ? 'OEM/ODM Service' : 'Dịch vụ OEM/ODM'; ?></span></a>
            </div>
        </div>
    </section>

    <div class="max-width">

        <!-- 2. Intro -->
        <section class="container_1">
            <div class="content">
                <h3><?php echo $is_en ? 'HPRT - Global Leading Thermal Label Printer Manufacturer' : 'HPRT - Nhà sản xuất máy in tem nhãn nhiệt hàng đầu thế giới'; ?></h3>
                <p><?php echo $is_en
                    ? 'With over 20 years of experience, HPRT stands as a leading manufacturer of thermal label sticker printers, serving diverse industries including retail, manufacturing, healthcare, logistics, shipping, and warehousing.'
                    : 'Với hơn 20 năm kinh nghiệm, HPRT là nhà sản xuất máy in tem nhãn mã vạch hàng đầu, phục vụ đa dạng lĩnh vực từ bán lẻ, sản xuất, y tế, logistics, chuyển phát đến kho vận.'; ?></p>
                <p><strong><?php echo $is_en ? 'Key Achievements:' : 'Thành tựu nổi bật:'; ?></strong></p>
                <p>• <?php echo $is_en ? 'Annual shipment of <strong>2.5 million</strong> printers' : 'Sản lượng xuất xưởng hàng năm đạt <strong>2,5 triệu</strong> máy in'; ?></p>
                <p>• <?php echo $is_en ? 'World leading thermal printer mechanism manufacturer' : 'Nhà sản xuất cơ chế đầu in nhiệt hàng đầu thế giới'; ?></p>
                <p>• <?php echo $is_en ? 'Market presence in over <strong>60</strong> countries and regions' : 'Có mặt tại hơn <strong>60</strong> quốc gia và vùng lãnh thổ'; ?></p>
                <p>• <?php echo $is_en ? 'Trusted partner of global top printer brands' : 'Đối tác tin cậy của các thương hiệu máy in lớn toàn cầu'; ?></p>
                <p><?php echo $is_en
                    ? 'We actively seek collaborations with distributors, resellers, and system integrators. Join our global network and leverage our expertise to grow your business.'
                    : 'Chúng tôi luôn chào đón hợp tác cùng các nhà phân phối, đại lý và đơn vị tích hợp hệ thống trên toàn cầu.'; ?></p>
                <a href="<?php echo esc_url($label_cat_url); ?>"><?php echo $is_en ? 'Explore All Label Printers' : 'Xem tất cả máy in tem nhãn'; ?></a>
            </div>
            <div class="image">
                <img src="<?php echo esc_url($img_base . 'Industrial-Label-Printer.jpg'); ?>" alt="Thermal Label Printer">
            </div>
        </section>

        <!-- 3. Popular Categories -->
        <div class="title-Product">
            <h2><?php echo $is_en ? 'POPULAR CATEGORIES' : 'DANH MỤC PHỔ BIẾN'; ?></h2>
            <i></i>
        </div>

        <!-- Category 1: 2 - 3 Inch Direct Thermal -->
        <section>
            <div class="title">
                <h2><?php echo $is_en ? '2 - 3 Inch Direct Thermal Label Printers' : 'Máy in tem nhãn nhiệt trực tiếp 2 - 3 Inch'; ?></h2>
                <i></i>
                <p><?php echo $is_en
                    ? 'Compact and efficient label sticker printer, support print widths up to 2-3 inches and offer resolutions of 203 dpi, perfect for printing price tags, product labels, barcode labels, shipping Labels, organizing stickers, names stickers, etc.'
                    : 'Nhỏ gọn và hiệu quả với khổ in 2-3 inch, độ phân giải 203 dpi, lý tưởng để in tem giá, nhãn sản phẩm, tem mã vạch, tem vận chuyển và nhãn phân loại.'; ?></p>
            </div>
            <div class="printer-container">
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'LPQ58-2-inch-Thermal-Label-Printer.png'); ?>" alt="LPQ58">
                    <h2>LPQ58</h2>
                    <h2 class="sub-name"><?php echo $is_en ? '2-inch Thermal Label Printer' : 'Máy in tem nhãn nhiệt 2-inch'; ?></h2>
                    <a href="<?php echo esc_url($u_lpq58); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'LPQ80-3-inch-Thermal-Label-Machine.png'); ?>" alt="LPQ80">
                    <h2>LPQ80</h2>
                    <h2 class="sub-name"><?php echo $is_en ? '3-inch Thermal Label Machine' : 'Máy in tem nhãn nhiệt 3-inch'; ?></h2>
                    <a href="<?php echo esc_url($u_lpq80); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'SL32-3-inch-Thermal-Label-Printer.png'); ?>" alt="SL32">
                    <h2>SL32</h2>
                    <h2 class="sub-name"><?php echo $is_en ? '3-inch Thermal Label Printer' : 'Máy in tem nhãn nhiệt 3-inch'; ?></h2>
                    <a href="<?php echo esc_url($u_sl32); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </div>
        </section>

        <!-- Category 2: 4 Inch Thermal Label Printers -->
        <section>
            <div class="title">
                <h2><?php echo $is_en ? '4 Inch Thermal Label Printers' : 'Máy in tem nhãn nhiệt 4 Inch'; ?></h2>
                <i></i>
                <p><?php echo $is_en
                    ? 'Reliable and high-performance desktop thermal label printers, support print widths up to 4 inches and offer resolutions of 203 or 300 dpi, ideal for printing small to medium volume printing tasks of product labels, address labels, tags, warehouse labels, barcode labels, healthcare labels, etc.'
                    : 'Dòng máy in để bàn hiệu năng cao khổ 4 inch, độ phân giải 203/300 dpi, phù hợp in tem sản phẩm, tem kho, mã vạch và nhãn y tế khối lượng vừa và nhỏ.'; ?></p>
            </div>
            <div class="printer-container">
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'HD100-HD130-Direct-Thermal-Label-Printer.png'); ?>" alt="HD100/HD130">
                    <h2>HD100/HD130</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Direct Thermal Label Printer' : 'Máy in tem nhãn nhiệt trực tiếp'; ?></h2>
                    <a href="<?php echo esc_url($u_hd100); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'HT300-HT330-Thermal-Barcode-Label-Printer.png'); ?>" alt="HT300/HT330">
                    <h2>HT300/HT330</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Thermal Barcode Label Printer' : 'Máy in tem nhãn mã vạch truyền nhiệt'; ?></h2>
                    <a href="<?php echo esc_url($u_ht300); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'Ares-Ares-Pro-High-performance-Thermal-Thermal-Transfer-Label-Printer.png'); ?>" alt="Ares/Ares Pro">
                    <h2>Ares/Ares Pro</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Thermal/Thermal Transfer Label Printer' : 'Máy in tem nhiệt / truyền nhiệt'; ?></h2>
                    <a href="<?php echo esc_url($u_ares); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </div>
        </section>

        <!-- Category 3: Thermal Transfer Label Printer -->
        <section>
            <div class="title">
                <h2><?php echo $is_en ? 'Thermal Transfer Label Printer' : 'Máy in tem nhãn truyền nhiệt (Ribbon)'; ?></h2>
                <i></i>
                <p><?php echo $is_en
                    ? 'HPRT thermal transfer label printers are designed for high-resolution, long-lasting labels. With connectivity including USB, serial, Ethernet, Bluetooth, and Wi-Fi, they meet diverse requirements. Some models feature a USB host for standalone printing.'
                    : 'Thiết kế cho các loại tem nhãn độ bền cao, sắc nét, không phai. Hỗ trợ USB, Serial, LAN, Bluetooth, Wi-Fi và USB Host in độc lập.'; ?></p>
            </div>
            <div class="printer-container">
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'Gamma-Galaxy-2-inch-Thermal-Transfer-Label-Printer.jpg'); ?>" alt="Gamma/Galaxy">
                    <h2>Gamma/Galaxy</h2>
                    <h2 class="sub-name"><?php echo $is_en ? '2-inch Thermal Transfer Label Printer' : 'Máy in truyền nhiệt 2-inch'; ?></h2>
                    <a href="<?php echo esc_url($u_gamma); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'Apollo-Apollo-Pro-4-inch-Thermal-Transfer-Label-Printer.png'); ?>" alt="Apollo/Apollo Pro">
                    <h2>Apollo/Apollo Pro</h2>
                    <h2 class="sub-name"><?php echo $is_en ? '4-inch Thermal Transfer Label Printer' : 'Máy in truyền nhiệt 4-inch'; ?></h2>
                    <a href="<?php echo esc_url($u_apollo); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'HT600-HT630-Thermal-Transfer-Barcode-Label-Printer.jpg'); ?>" alt="HT600/HT630">
                    <h2>HT600/HT630</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Thermal Transfer Barcode Label Printer' : 'Máy in mã vạch truyền nhiệt'; ?></h2>
                    <a href="<?php echo esc_url($u_ht600); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </div>
        </section>

        <!-- Category 4: Industrial Label Printer -->
        <section>
            <div class="title">
                <h2><?php echo $is_en ? 'Industrial Label Printer' : 'Máy in tem nhãn công nghiệp'; ?></h2>
                <i></i>
                <p><?php echo $is_en
                    ? 'HPRT industrial label printers are designed for high-resolution, high-volume label printing in warehouses, factories, distribution centers and other demanding environments.'
                    : 'Chuyên dụng cho nhu cầu in tem nhãn cường độ cao, độ phân giải lớn tại nhà máy, kho bãi và trung tâm phân phối.'; ?></p>
            </div>
            <div class="printer-container">
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'Grand-600DPI-Barcode-Label-Printer.png'); ?>" alt="Grand">
                    <h2>Grand</h2>
                    <h2 class="sub-name"><?php echo $is_en ? '600DPI Barcode Label Printer' : 'Máy in mã vạch công nghiệp 600DPI'; ?></h2>
                    <a href="<?php echo esc_url($u_grand); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'Glory-L-Industrial-Label-Printer-Machine.png'); ?>" alt="Glory-L">
                    <h2>Glory-L</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Industrial Label Printer Machine' : 'Máy in tem nhãn công nghiệp'; ?></h2>
                    <a href="<?php echo esc_url($u_glory); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'Bingo-Industrial-Thermal-Label-Printer.png'); ?>" alt="Bingo">
                    <h2>Bingo</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Industrial Thermal Label Printer' : 'Máy in tem nhiệt công nghiệp'; ?></h2>
                    <a href="<?php echo esc_url($u_bingo); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </div>
        </section>

        <!-- Category 5: Thermal Shipping Label Printer -->
        <section>
            <div class="title">
                <h2><?php echo $is_en ? 'Thermal Shipping Label Printer' : 'Máy in đơn hàng / tem vận chuyển'; ?></h2>
                <i></i>
                <p><?php echo $is_en
                    ? 'Cost-effective thermal printers for shipping labels. Printing 4″ x 6″ address labels without toner or ink. Compatible with Amazon, Etsy, eBay, Shopify, and more. USB, Bluetooth, Wi-Fi interface available.'
                    : 'Giải pháp in đơn hàng 4x6 inch tiết kiệm chi phí, không cần mực, tương thích tốt với các sàn TMĐT và đơn vị vận chuyển qua USB, Bluetooth, Wi-Fi.'; ?></p>
            </div>
            <div class="printer-container">
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'SL42-Direct-Thermal-Shipping-Label-Printer.png'); ?>" alt="SL42">
                    <h2>SL42</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Direct Thermal Shipping Label Printer' : 'Máy in đơn hàng nhiệt trực tiếp'; ?></h2>
                    <a href="<?php echo esc_url($u_sl42); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'SL43-Wireless-Shipping-Label-Printer.png'); ?>" alt="SL43">
                    <h2>SL43</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Wireless Shipping Label Printer' : 'Máy in đơn hàng không dây'; ?></h2>
                    <a href="<?php echo esc_url($u_sl43); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'N41-4x6-Shipping-Label-Printer.png'); ?>" alt="N41">
                    <h2>N41</h2>
                    <h2 class="sub-name"><?php echo $is_en ? '4 x 6 Shipping Label Printer' : 'Máy in đơn hàng 4 x 6'; ?></h2>
                    <a href="<?php echo esc_url($u_n41); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </div>
        </section>

        <!-- Category 6: Portable Thermal Label Printer -->
        <section>
            <div class="title">
                <h2><?php echo $is_en ? 'Portable Thermal Label Printer' : 'Máy in tem nhãn nhiệt di động'; ?></h2>
                <i></i>
                <p><?php echo $is_en
                    ? 'Print-on-the-go with HPRT mobile thermal label printers. Perfect for label and sticker printing in retail, logistics, field service, and healthcare settings.'
                    : 'In ấn linh hoạt mọi lúc mọi nơi cho bán lẻ, giao nhận, dịch vụ hiện trường và y tế.'; ?></p>
            </div>
            <div class="printer-container">
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'HM-T3-3-inch-Mobile-Label-Printer.png'); ?>" alt="HM-T3">
                    <h2>HM-T3</h2>
                    <h2 class="sub-name"><?php echo $is_en ? '3-inch Mobile Label Printer' : 'Máy in tem nhãn di động 3-inch'; ?></h2>
                    <a href="<?php echo esc_url($u_hmt3); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'HM-A300S-Portable-Shipping-Label-Printer.png'); ?>" alt="HM-A300S">
                    <h2>HM-A300S</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Portable Shipping Label Printer' : 'Máy in tem vận chuyển di động'; ?></h2>
                    <a href="<?php echo esc_url($u_hma300s); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'HM-A300E-Bluetooth-Label-Printer.png'); ?>" alt="HM-A300E">
                    <h2>HM-A300E</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Bluetooth Label Printer' : 'Máy in tem nhãn Bluetooth'; ?></h2>
                    <a href="<?php echo esc_url($u_hma300e); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </div>
        </section>

        <!-- Category 7: Mini Sticker Printer -->
        <section>
            <div class="title">
                <h2><?php echo $is_en ? 'Mini Sticker Printer (For home and office use)' : 'Máy in sticker mini (Cho gia đình & văn phòng)'; ?></h2>
                <i></i>
                <p><?php echo $is_en
                    ? 'No ink or toner needed—print customized stickers and labels directly from your phone. Perfect for organizing your home, kitchen, office, or small business, this portable printer meets all your labeling needs with ease.'
                    : 'Không cần mực in — thiết kế và in tem nhãn trực tiếp từ điện thoại để sắp xếp đồ dùng gia đình, nhà bếp, văn phòng và cửa hàng nhỏ.'; ?></p>
            </div>
            <div class="printer-container">
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'H11-Mini-Portable-Sticker-Printer.png'); ?>" alt="H11">
                    <h2>H11</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Mini Portable Sticker Printer' : 'Máy in sticker mini bỏ túi'; ?></h2>
                    <a href="<?php echo esc_url($u_h11); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'Qutie-Mini-Portable-Sticker-Printer.jpg'); ?>" alt="Qutie">
                    <h2>Qutie</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Mini Pocket Printer' : 'Máy in nhãn mini cầm tay'; ?></h2>
                    <a href="<?php echo esc_url($u_qutie); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
                <div class="printer-item">
                    <img src="<?php echo esc_url($img_base . 'M11-Inkless-Sticker-Printer.jpg'); ?>" alt="M11">
                    <h2>M11</h2>
                    <h2 class="sub-name"><?php echo $is_en ? 'Inkless Sticker Printer' : 'Máy in nhãn không mực'; ?></h2>
                    <a href="<?php echo esc_url($u_m11); ?>" class="learn-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </div>
        </section>

        <!-- 4. Custom Thermal Label Printer -->
        <section class="container_1">
            <div class="content">
                <h3 style="color: #f36f2f;"><?php echo $is_en ? 'Custom Thermal Label Printer' : 'Máy in tem nhãn nhiệt tùy chỉnh (OEM/ODM)'; ?></h3>
                <p><?php echo $is_en
                    ? 'HPRT offers custom thermal label printers tailored to meet the specific needs of businesses across various industries. Direct thermal or thermal transfer, resolution, connectivity options, logo, label editing software, add-ons and other elements can be customized.'
                    : 'HPRT cung cấp giải pháp tùy biến máy in tem nhãn theo yêu cầu riêng của từng doanh nghiệp: công nghệ in nhiệt/truyền nhiệt, độ phân giải, cổng kết nối, logo thương hiệu và phần mềm thiết kế tem.'; ?></p>
                <p><?php echo $is_en
                    ? 'Whether you need off-the-shelf label machines or custom-designed printers, HPRT is your trusted partner in thermal label printing technology. Contact us today to explore how we can support your business needs.'
                    : 'Dù bạn cần sản phẩm có sẵn hay thiết kế riêng theo dự án, hãy liên hệ với HPRT ngay hôm nay để được tư vấn chi tiết.'; ?></p>
                <a href="<?php echo esc_url($contact_url); ?>"><?php echo $is_en ? 'Contact Us' : 'Liên hệ ngay'; ?></a>
            </div>
            <div class="image">
                <img src="<?php echo esc_url($img_base . 'label-printer.jpg'); ?>" alt="Custom Thermal Label Printer">
            </div>
        </section>

        <!-- 5. Thermal Label Printer Videos -->
        <section>
            <div class="title">
                <h2><?php echo $is_en ? 'Thermal Label Printer Videos' : 'Video máy in tem nhãn nhiệt HPRT'; ?></h2>
                <i></i>
            </div>
            <div class="YTB">
                <div class="ytb">
                    <ul>
                        <li><iframe src="https://www.youtube.com/embed/41XvjQ5EFuo" title="Label Printer Video 1" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe></li>
                        <li><iframe src="https://www.youtube.com/embed/sHgI-XOWHLI" title="Label Printer Video 2" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe></li>
                        <li><iframe src="https://www.youtube.com/embed/6AnNPMfwPjY" title="Label Printer Video 3" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe></li>
                        <li><iframe src="https://www.youtube.com/embed/mPtrGip7V_w" title="Label Printer Video 4" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe></li>
                        <li><iframe src="https://www.youtube.com/embed/Zc-FFdIXAis" title="Label Printer Video 5" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe></li>
                        <li><iframe src="https://www.youtube.com/embed/rT0AkObOB88" title="Label Printer Video 6" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe></li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- 6. Best Thermal Label Printer -->
        <section>
            <div class="title">
                <h2><?php echo $is_en ? 'Best Thermal Label Printer' : 'Các dòng máy in tem nhãn tốt nhất'; ?></h2>
                <i></i>
            </div>
            <div class="content-container">
                <div class="content-item">
                    <div class="text">
                        <h2><?php echo $is_en ? 'Best Thermal Printer for Shipping Labels' : 'Máy in tem vận chuyển tốt nhất'; ?></h2>
                        <p><?php echo $is_en
                            ? 'HPRT <a href="' . esc_url($u_sl43) . '">SL43</a> is an excellent 4x6 thermal label printer. It features a USB interface along with optional Wi-Fi and Bluetooth connectivity, making it ideal for online e-commerce sellers to print address labels for packages.'
                            : '<a href="' . esc_url($u_sl43) . '">SL43</a> là máy in đơn hàng 4x6 xuất sắc với cổng USB cùng tùy chọn Wi-Fi/Bluetooth, lý tưởng cho các shop bán hàng online in phiếu giao hàng nhanh chóng.'; ?></p>
                    </div>
                    <div class="image"><img src="<?php echo esc_url($img_base . 'm1.jpg'); ?>" alt="SL43"></div>
                </div>
                <div class="content-item">
                    <div class="text">
                        <h2><?php echo $is_en ? 'Best Thermal Label Printer for Small Business' : 'Máy in tem nhãn tốt nhất cho cửa hàng nhỏ'; ?></h2>
                        <p><?php echo $is_en
                            ? 'The <a href="' . esc_url($u_sl32) . '">SL32</a> thermal label printer offers a perfect balance of affordability and functionality for small businesses. Its compact size, user-friendly interface, and versatile label printing capabilities make it suitable for retail shops, boutiques, coffee shops and start-ups looking to streamline their labeling processes.'
                            : '<a href="' . esc_url($u_sl32) . '">SL32</a> cân bằng hoàn hảo giữa chi phí đầu tư và tính năng cho cửa hàng bán lẻ, quán trà sữa, cà phê và startup nhờ thiết kế gọn nhẹ, dễ dùng.'; ?></p>
                    </div>
                    <div class="image"><img src="<?php echo esc_url($img_base . 'SL32-Best-Thermal-Label-Printer-for-Small-Business.jpg'); ?>" alt="SL32"></div>
                </div>
                <div class="content-item">
                    <div class="text">
                        <h2><?php echo $is_en ? 'Best Industrial Label Printer' : 'Máy in tem nhãn công nghiệp tốt nhất'; ?></h2>
                        <p><?php echo $is_en
                            ? 'The <a href="' . esc_url($u_grand) . '">Grand</a> is a high-performance industrial printer with a robust full-metal body, designed for high-volume printing tasks. It stands out with its ability to produce barcode labels at resolutions up to 600 dpi, capable of printing labels as small as 3mm in height with ±0.2mm accuracy, equipped with USB, serial, Bluetooth, Ethernet, USB Host, and optional WiFi/UHF RFID.'
                            : '<a href="' . esc_url($u_grand) . '">Grand</a> sở hữu thân vỏ kim loại nguyên khối chắc chắn, độ phân giải lên đến 600 dpi, in chuẩn tem siêu nhỏ cao chỉ 3mm với sai số ±0.2mm, hỗ trợ đầy đủ USB, Serial, Bluetooth, LAN, USB Host và tùy chọn RFID.'; ?></p>
                    </div>
                    <div class="image"><img src="<?php echo esc_url($img_base . 'm5.jpg'); ?>" alt="Grand"></div>
                </div>
                <div class="content-item">
                    <div class="text">
                        <h2><?php echo $is_en ? 'Best Portable Thermal Label Printer' : 'Máy in tem nhãn di động tốt nhất'; ?></h2>
                        <p><?php echo $is_en
                            ? 'The <a href="' . esc_url($u_hmt3) . '">HM-T3</a> portable label printer is designed for ultimate portability, making it perfect for on-the-go labeling needs. Its lightweight, battery-powered design allows for label printing anywhere, anytime, catering to field services, event management, or any business requiring mobile labeling solutions.'
                            : '<a href="' . esc_url($u_hmt3) . '">HM-T3</a> siêu nhẹ, chạy pin linh hoạt, đáp ứng hoàn hảo nhu cầu in tem nhãn di động mọi lúc mọi nơi cho dịch vụ hiện trường và quản lý kho.'; ?></p>
                    </div>
                    <div class="image"><img src="<?php echo esc_url($img_base . 'm3.jpg'); ?>" alt="HM-T3"></div>
                </div>
                <div class="content-item">
                    <div class="text">
                        <h2><?php echo $is_en ? 'Best Thermal Printer for Barcode Labels' : 'Máy in tem mã vạch độ nét cao tốt nhất'; ?></h2>
                        <p><?php echo $is_en
                            ? 'The <a href="' . esc_url($u_ht300) . '">HT330</a> 300 dpi thermal label printer excels in producing high-quality barcode labels. This model excels in environments where accurate scanning and tracking are essential, such as warehouses and retail stores.'
                            : '<a href="' . esc_url($u_ht300) . '">HT330</a> độ phân giải 300 dpi cho bản in mã vạch cực kỳ sắc nét và bền lâu bằng công nghệ truyền nhiệt, tối ưu cho kho vận và bán lẻ.'; ?></p>
                    </div>
                    <div class="image"><img src="<?php echo esc_url($img_base . 'm4.jpg'); ?>" alt="HT330"></div>
                </div>
                <div class="content-item">
                    <div class="text">
                        <h2><?php echo $is_en ? 'Best Mini Sticker Printer' : 'Máy in sticker mini tốt nhất'; ?></h2>
                        <p><?php echo $is_en
                            ? 'The <a href="' . esc_url($u_qutie) . '">Qutie</a> label maker machine is a compact, portable Bluetooth sticker printer ideal for home and office organization. It prints labels sized 6mm-15mm with 203DPI inkless thermal printing and easy customization via the Sorticker app.'
                            : '<a href="' . esc_url($u_qutie) . '">Qutie</a> nhỏ gọn kết nối Bluetooth, in nhãn khổ 6mm–15mm không cần mực với độ nét 203 DPI, tùy biến dễ dàng qua ứng dụng điện thoại.'; ?></p>
                    </div>
                    <div class="image"><img src="<?php echo esc_url($img_base . 'qutie-mini-label-maker.jpg'); ?>" alt="Qutie"></div>
                </div>
            </div>
        </section>

    </div>

    <!-- 7. FAQ -->
    <section class="faq">
        <div class="faq-head">
            <h2><?php echo $is_en ? 'Frequently Asked Questions' : 'Câu hỏi thường gặp (FAQ)'; ?></h2>
        </div>
        <div class="FAQ-QA">
            <?php
            $faqs = $is_en ? [
                [
                    'q' => '1. What is a thermal label printer?',
                    'a' => ['Thermal label printers use heat from the print head to darken the material of heat-sensitive, direct thermal labels. This technology eliminates the need for ink or toner, making it cost-effective and low-maintenance for businesses of all sizes.']
                ],
                [
                    'q' => '2. Direct thermal Label Printer vs. Thermal transfer label printer, which should I choose?',
                    'a' => [
                        'Labels printed using a direct thermal label printer can be compromised by heat, extended periods of light, mild chemicals, abrasives, and moisture. For these reasons, direct thermal label printers are normally recommended for printing labels indoor and short term use.',
                        'Unlike direct thermal label printers, thermal transfer label printers have a compartment for an ink ribbon to be mounted and can work in both DT and TT modes. Labels printed using thermal transfer printers provide robust resistance to extreme temperature, harsh chemicals, abrasion, and light—ideal for manufacturing, asset tracking, warehousing, and healthcare.'
                    ]
                ],
                [
                    'q' => '3. How to print shipping label on thermal printer?',
                    'a' => [
                        '1. Ensure your thermal printer is powered on and connected to your computer.',
                        '2. Load the appropriate size thermal labels into your printer.',
                        '3. Choose the shipping platform or software you are using (e.g., USPS, FedEx, UPS, or Shopify).',
                        '4. Create your shipping label within the platform.',
                        '5. Select your thermal printer as the output device, adjust settings if needed, and click Print.'
                    ]
                ],
                [
                    'q' => '4. Can thermal label printers print color?',
                    'a' => [
                        'Standard direct thermal label printers typically print in black on white or light-colored thermal labels. Specialized two-color thermal models can print black and red on compatible two-color paper, while full-color printing requires inkjet or color laser technology.'
                    ]
                ],
                [
                    'q' => '5. Do thermal printed labels fade?',
                    'a' => [
                        'Yes, direct thermal printed labels can fade over time when exposed to heat, UV sunlight, chemicals, or friction. For long-term applications or harsh environments, thermal transfer printing with ribbon produces much more durable labels.'
                    ]
                ],
                [
                    'q' => '6. Does a thermal label printer need ink?',
                    'a' => [
                        'No, direct thermal label printers do not need ink or toner. They apply heat directly to heat-sensitive thermal paper to create the image.'
                    ]
                ],
            ] : [
                [
                    'q' => '1. Máy in tem nhãn nhiệt là gì?',
                    'a' => ['Máy in tem nhãn nhiệt sử dụng nhiệt từ đầu in tác động lên giấy cảm nhiệt để tạo nội dung mà không cần dùng mực nước hay mực bột, giúp tiết kiệm chi phí và bảo trì đơn giản.']
                ],
                [
                    'q' => '2. Nên chọn máy in nhiệt trực tiếp hay máy in truyền nhiệt (dùng Ribbon)?',
                    'a' => [
                        'Máy in nhiệt trực tiếp không cần ruy-băng mực, phù hợp cho tem đơn hàng, tem trà sữa, tem sử dụng ngắn hạn trong nhà.',
                        'Máy in truyền nhiệt có khay lắp ruy-băng mực (và vẫn hỗ trợ cả 2 chế độ), giúp bản in chống nước, chống trầy xước, chịu hóa chất và nhiệt độ cao — phù hợp sản xuất công nghiệp, kho bãi, y tế và tem tài sản dài hạn.'
                    ]
                ],
                [
                    'q' => '3. Cách in tem vận chuyển trên máy in nhiệt?',
                    'a' => [
                        '1. Bật nguồn và kết nối máy in với máy tính hoặc điện thoại.',
                        '2. Lắp đúng cuộn giấy tem nhiệt (ví dụ khổ 100x150mm hoặc 75x100mm).',
                        '3. Mở đơn hàng trên phần mềm bán hàng hoặc sàn TMĐT, chọn đúng máy in nhiệt và khổ giấy rồi nhấn In.'
                    ]
                ],
                [
                    'q' => '4. Máy in tem nhãn nhiệt có in được nhiều màu không?',
                    'a' => ['Máy in nhiệt tiêu chuẩn in chữ/mã vạch màu đen trên nền giấy trắng hoặc giấy màu. Để in nhiều màu rực rỡ, bạn cần dùng công nghệ in phun hoặc laser màu.']
                ],
                [
                    'q' => '5. Tem in nhiệt có bị phai theo thời gian không?',
                    'a' => ['Tem in nhiệt trực tiếp có thể mờ dần nếu tiếp xúc lâu với nắng gắt, nhiệt độ cao hoặc ma sát. Nếu cần lưu trữ lâu năm ngoài trời, hãy chọn máy in truyền nhiệt dùng ruy-băng Resin/Wax-Resin.']
                ],
                [
                    'q' => '6. Máy in tem nhãn nhiệt có cần đổ mực không?',
                    'a' => ['Máy in nhiệt trực tiếp hoàn toàn không cần mực hay toner; bạn chỉ cần thay cuộn giấy tem cảm nhiệt khi hết giấy.']
                ],
            ];
            foreach ($faqs as $idx => $item) :
                $cid = 'hprt-lp-faq-' . ($idx + 1);
            ?>
            <div class="faq-section">
                <div class="faq-title" onclick="hprtToggleLpFaq('<?php echo esc_attr($cid); ?>', this)">
                    <span><?php echo esc_html($item['q']); ?></span>
                    <span class="faq-icon" aria-hidden="true">+</span>
                </div>
                <div class="faq-content" id="<?php echo esc_attr($cid); ?>">
                    <?php foreach ($item['a'] as $p) : ?>
                        <p><?php echo esc_html($p); ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="max-width">

        <!-- 8. Excellence in Label Printer Manufacturing and Support -->
        <section class="itt-Others">
            <div class="title-1">
                <h2><?php echo $is_en ? 'Excellence in Label Printer Manufacturing and Support' : 'Năng lực sản xuất & hỗ trợ hàng đầu'; ?></h2>
                <i></i>
                <div class="short-about">
                    <p><?php echo $is_en
                        ? 'HPRT is your trusted partner for thermal and thermal transfer printers for commercial, industrial and individual applications.'
                        : 'HPRT là đối tác tin cậy trong lĩnh vực máy in nhiệt và truyền nhiệt cho ứng dụng thương mại, công nghiệp và cá nhân.'; ?></p>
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

        <!-- 9. ISO-certified Production Facilities -->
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
                <div class="pt-others"><img src="<?php echo esc_url($img_base . 'hanin-printer-factory-workshop-d.jpg'); ?>" alt="Workshop D"></div>
            </div>
        </section>

        <!-- 10. Rigorous Quality Control Procedure -->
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

        <!-- 11. Comprehensive Product Test -->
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
                <div class="pt-others"><img src="<?php echo esc_url($img_base . 'printer-test-1.jpg'); ?>" alt="Product Test 1"></div>
                <div class="pt-others"><img src="<?php echo esc_url($img_base . 'printer-test-4.jpg'); ?>" alt="Product Test 2"></div>
                <div class="pt-others"><img src="<?php echo esc_url($img_base . 'printer-test-2.jpg'); ?>" alt="Product Test 3"></div>
            </div>
        </section>

        <!-- 12. Certification -->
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

    <!-- 13. Inquiry Form -->
    <section class="hprt-lp-inquiry" id="inquiry-form">
        <div class="hprt-lp-inquiry-box">
            <h2><?php echo $is_en ? 'SEND INQUIRY NOW' : 'Gửi yêu cầu tư vấn & báo giá'; ?></h2>
            <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                <input type="hidden" name="action" value="hprt_vn_submit_inquiry">
                <?php wp_nonce_field('hprt_vn_inquiry_nonce', '_wpnonce'); ?>
                <input type="hidden" name="product_interest" value="Thermal Label Printer">
                <div class="hprt-lp-form-row">
                    <label><?php echo $is_en ? 'Branch:' : 'Chi nhánh:'; ?></label>
                    <select name="branch" required>
                        <?php hprt_vn_render_branch_options(true); ?>
                    </select>
                </div>
                <div class="hprt-lp-form-row">
                    <label><?php echo $is_en ? 'Full Name *:' : 'Họ và tên *:'; ?></label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="hprt-lp-form-row">
                    <label><?php echo $is_en ? 'E-mail *:' : 'Email *:'; ?></label>
                    <input type="email" name="email" required>
                </div>
                <div class="hprt-lp-form-row">
                    <label><?php echo $is_en ? 'Company:' : 'Công ty:'; ?></label>
                    <input type="text" name="company">
                </div>
                <div class="hprt-lp-form-row">
                    <label><?php echo $is_en ? 'Message *:' : 'Nội dung yêu cầu *:'; ?></label>
                    <textarea name="message" required></textarea>
                </div>
                <button type="submit" class="hprt-lp-submit"><?php echo $is_en ? 'Send' : 'Gửi yêu cầu'; ?></button>
            </form>
        </div>
    </section>

</main>

<script>
function hprtToggleLpFaq(id, titleEl) {
    var content = document.getElementById(id);
    if (!content) return;
    var icon = titleEl.querySelector('.faq-icon');
    var isOpen = content.style.display === 'block';
    if (isOpen) {
        content.style.display = 'none';
        titleEl.classList.remove('open');
        if (icon) icon.textContent = '+';
    } else {
        content.style.display = 'block';
        titleEl.classList.add('open');
        if (icon) icon.textContent = '−';
    }
}
</script>

<?php
get_footer();
