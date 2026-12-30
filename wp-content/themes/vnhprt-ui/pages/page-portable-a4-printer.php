<?php
/**
 * Portable A4 Printer Landing Page Template
 * Bilingual (Vietnamese + English) matching https://www.hprt.com/Portable-A4-Printers/
 */
if (!defined('ABSPATH')) {
    exit;
}

$is_en = (hprt_lang() === 'en');
$img_base = get_template_directory_uri() . '/assets/images/portable-a4-printer/';
$oem_url = hprt_url('/dich-vu-oem-odm/');
$a4_cat_url = hprt_url('/dien-tu-tieu-dung/') . '#document-printers';

if (!function_exists('hprt_a4_product_url')) {
    function hprt_a4_product_url(string $model, string $fallback): string {
        $q = new WP_Query([
            'post_type'      => 'hprt_product',
            'post_status'    => 'publish',
            's'              => $model,
            'posts_per_page' => 10,
            'lang'           => hprt_lang(),
        ]);
        if ($q->have_posts()) {
            $pattern = '/\b' . preg_quote($model, '/') . '\b/i';
            foreach ($q->posts as $p) {
                if (preg_match($pattern, $p->post_title)) {
                    return get_permalink($p->ID);
                }
            }
            foreach ($q->posts as $p) {
                if (stripos($p->post_title, $model) !== false) {
                    return get_permalink($p->ID);
                }
            }
        }
        return $fallback;
    }
}

$u_mt800     = hprt_a4_product_url('MT800', $a4_cat_url);
$u_mt800q    = hprt_a4_product_url('MT800Q', $a4_cat_url);
$u_mt810     = hprt_a4_product_url('MT810', $a4_cat_url);
$u_mt866     = '#inquiry-form';
$u_mt610     = hprt_a4_product_url('MT610', $a4_cat_url);
$u_mt610pro  = hprt_a4_product_url('MT610', $a4_cat_url);
$u_mt620     = hprt_a4_product_url('MT620', $a4_cat_url);
$u_mt620pro  = hprt_a4_product_url('MT620', $a4_cat_url);

get_header();
?>
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/portable-a4-printer.css?v=1.0'); ?>">

<main class="hprt-a4-page">

    <!-- 1. Banner -->
    <section class="banner">
        <img src="<?php echo esc_url($img_base . 'Portable-Thermal-A4-Printer-12.jpg'); ?>" alt="Portable A4 Printer" class="banner-p">
        <img src="<?php echo esc_url($img_base . 'Portable-Thermal-A4-Printer-14-m.jpg'); ?>" alt="Portable A4 Printer" class="banner-m">
        <div class="banner-txt">
            <h1><?php echo $is_en ? 'Portable A4 Printer' : 'Máy in A4 di động'; ?></h1>
            <p><?php echo $is_en
                ? "Print On the Go with HPRT's Mobile Thermal Inkless A4 Printers"
                : 'In ấn mọi lúc mọi nơi với dòng máy in nhiệt A4 không mực di động từ HPRT'; ?></p>
            <div class="banner-contact">
                <a href="#inquiry-form"><span><?php echo $is_en ? 'REQUEST A Quote' : 'Yêu cầu báo giá'; ?></span></a>
                <a href="<?php echo esc_url($oem_url); ?>" class="btn-dark"><span><?php echo $is_en ? 'OEM/ODM Service' : 'Dịch vụ OEM/ODM'; ?></span></a>
            </div>
        </div>
    </section>

    <div class="max-width">

        <!-- 2. Intro + Video -->
        <section class="intro-section">
            <div class="intro-content">
                <h3><?php echo $is_en ? 'HPRT - The Leading Manufacturer of Mobile A4 Printers' : 'HPRT - Nhà sản xuất máy in A4 di động hàng đầu'; ?></h3>
                <p><?php echo $is_en
                    ? 'HPRT, a 20-year printer manufacturer, supplies a wide range of mobile thermal A4 printers. Our portable inkless A4 printers are engineered to meet the on-the-go printing needs for various industries.'
                    : 'HPRT với hơn 20 năm kinh nghiệm sản xuất máy in cung cấp đa dạng các dòng máy in nhiệt A4 di động. Máy in A4 không mực nhỏ gọn của chúng tôi được thiết kế đáp ứng hoàn hảo nhu cầu in ấn lưu động cho nhiều ngành nghề.'; ?></p>
                <ul class="intro-checks">
                    <li><span class="check-mark">√</span><span><?php echo $is_en ? 'Compact and Lightweight, Fits in Your Hand' : 'Nhỏ gọn và siêu nhẹ, vừa vặn trong lòng bàn tay'; ?></span></li>
                    <li><span class="check-mark">√</span><span><?php echo $is_en ? 'Inkless Printing, Crisp and Clear up to 300dpi' : 'In không cần mực, sắc nét và rõ ràng lên đến 300dpi'; ?></span></li>
                    <li><span class="check-mark">√</span><span><?php echo $is_en ? 'USB and Bluetooth Connectivity' : 'Kết nối linh hoạt qua USB Type-C và Bluetooth'; ?></span></li>
                    <li><span class="check-mark">√</span><span><?php echo $is_en ? 'Print Directly from iOS/Android Devices, Windows/Mac Laptops' : 'In trực tiếp từ điện thoại iOS/Android và laptop Windows/Mac'; ?></span></li>
                    <li><span class="check-mark">√</span><span><?php echo $is_en ? 'Built-In Rechargeable Battery' : 'Tích hợp pin sạc dung lượng cao dùng mọi nơi'; ?></span></li>
                    <li><span class="check-mark">√</span><span><?php echo $is_en ? 'No Ink or Toner Needed' : 'Không cần hộp mực hay ống mực truyền thống'; ?></span></li>
                </ul>
                <p><?php echo $is_en
                    ? 'These compact A4 printers are also an ideal choice for home and office users who need a small, portable, wireless printer rather than a large, bulky one.'
                    : 'Đây cũng là lựa chọn lý tưởng cho người dùng gia đình và văn phòng cần một chiếc máy in không dây nhỏ gọn, cơ động thay vì máy in cồng kềnh truyền thống.'; ?></p>
            </div>
            <div class="intro-video">
                <div class="video-box">
                    <iframe src="https://www.youtube.com/embed/aPJTK1NQ0E4" title="HPRT Portable A4 Printer" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                </div>
            </div>
        </section>

        <!-- 3. Alternating 2-Column Showcase -->
        <section class="showcase-wrap">
            <div class="title-1">
                <h2><?php echo $is_en ? 'HPRT Portable Thermal A4 Printers' : 'Các dòng máy in nhiệt A4 di động HPRT'; ?></h2>
                <i></i>
                <p class="short-about"><?php echo $is_en
                    ? 'Wirelss inkless A4 printers for traveling businesspeople, field workers, public safety officials, drivers, healthcare professionals, and more.'
                    : 'Máy in A4 không dây không mực dành cho doanh nhân công tác, nhân viên hiện trường, lực lượng công vụ, tài xế, nhân viên y tế và nhiều lĩnh vực khác.'; ?></p>
            </div>

            <!-- MT800 -->
            <div class="container_1">
                <div class="content">
                    <h3><a href="<?php echo esc_url($u_mt800); ?>"><?php echo $is_en ? 'MT800 Portable Thermal A4 Printer' : 'Máy in nhiệt A4 di động MT800'; ?></a></h3>
                    <p class="model-desc"><?php echo $is_en
                        ? 'Professional mobile A4 printer with high-resolution 300dpi printing, perfect for professionals on the go.'
                        : 'Máy in A4 di động chuyên nghiệp với độ phân giải cao 300dpi, lý tưởng cho người thường xuyên di chuyển.'; ?></p>
                    <ul class="model-specs">
                        <li>• <?php echo $is_en ? 'Thermal transfer printing' : 'Công nghệ in truyền nhiệt (Thermal Transfer)'; ?></li>
                        <li>• <?php echo $is_en ? 'Lightweight and compact at 694g' : 'Nhẹ và nhỏ gọn chỉ 694g'; ?></li>
                        <li>• <?php echo $is_en ? 'USB Type C, Bluetooth 4.0' : 'Kết nối USB Type-C, Bluetooth 4.0'; ?></li>
                        <li>• <?php echo $is_en ? 'Up to 15mm/s print speed' : 'Tốc độ in lên đến 15mm/giây'; ?></li>
                        <li>• <?php echo $is_en ? 'Compatible with Windows, iOS, Android, MAC' : 'Tương thích Windows, iOS, Android, MAC'; ?></li>
                        <li>• <?php echo $is_en ? '300dpi high resolution printing' : 'Độ phân giải in sắc nét 300dpi'; ?></li>
                    </ul>
                    <a href="<?php echo esc_url($u_mt800); ?>" class="learn-more-btn"><?php echo $is_en ? 'Learn More' : 'Tìm hiểu thêm'; ?></a>
                </div>
                <div class="image">
                    <a href="<?php echo esc_url($u_mt800); ?>"><img src="<?php echo esc_url($img_base . 'MT800-Portable-A4-Printer_2.jpg'); ?>" alt="MT800 Portable Thermal A4 Printer"></a>
                </div>
            </div>

            <!-- MT800Q -->
            <div class="container_1 container_2">
                <div class="content">
                    <h3><a href="<?php echo esc_url($u_mt800q); ?>"><?php echo $is_en ? 'MT800Q Inkless A4 Mini Printer' : 'Máy in mini A4 không mực MT800Q'; ?></a></h3>
                    <p class="model-desc"><?php echo $is_en
                        ? 'Elegant small handheld A4 printer with battery, perfect for home, office and travel.'
                        : 'Máy in A4 cầm tay thiết kế tinh tế tích hợp pin, hoàn hảo cho gia đình, văn phòng và du lịch.'; ?></p>
                    <ul class="model-specs">
                        <li>• <?php echo $is_en ? 'Thermal transfer printing' : 'Công nghệ in truyền nhiệt (Thermal Transfer)'; ?></li>
                        <li>• <?php echo $is_en ? 'Lightweight and compact at 735.5g' : 'Nhẹ và nhỏ gọn chỉ 735,5g'; ?></li>
                        <li>• <?php echo $is_en ? 'USB Type C, Bluetooth 4.0' : 'Kết nối USB Type-C, Bluetooth 4.0'; ?></li>
                        <li>• <?php echo $is_en ? 'Up to 15mm/s print speed' : 'Tốc độ in lên đến 15mm/giây'; ?></li>
                        <li>• <?php echo $is_en ? 'Compatible with Windows, iOS, Android, MAC' : 'Tương thích Windows, iOS, Android, MAC'; ?></li>
                        <li>• <?php echo $is_en ? '300dpi high resolution printing' : 'Độ phân giải in sắc nét 300dpi'; ?></li>
                    </ul>
                    <a href="<?php echo esc_url($u_mt800q); ?>" class="learn-more-btn"><?php echo $is_en ? 'Learn More' : 'Tìm hiểu thêm'; ?></a>
                </div>
                <div class="image">
                    <a href="<?php echo esc_url($u_mt800q); ?>"><img src="<?php echo esc_url($img_base . 'MT800Q-thermal-A4-printer.jpg'); ?>" alt="MT800Q Inkless A4 Mini Printer"></a>
                </div>
            </div>

            <!-- MT810 -->
            <div class="container_1">
                <div class="content">
                    <h3><a href="<?php echo esc_url($u_mt810); ?>"><?php echo $is_en ? 'MT810 Small Mobile Printer' : 'Máy in di động nhỏ gọn MT810'; ?></a></h3>
                    <p class="model-desc"><?php echo $is_en
                        ? 'Fast printing thermal A4 printer, supports two different widths with variable lengths, offering flexibility for diverse mobile printing tasks.'
                        : 'Máy in nhiệt A4 tốc độ cao, hỗ trợ 2 khổ giấy với độ dài tùy biến linh hoạt cho nhiều tác vụ in ấn di động.'; ?></p>
                    <ul class="model-specs">
                        <li>• <?php echo $is_en ? 'Direct thermal printing' : 'Công nghệ in nhiệt trực tiếp'; ?></li>
                        <li>• <?php echo $is_en ? 'Lightweight and compact at 921g' : 'Nhẹ và nhỏ gọn chỉ 921g'; ?></li>
                        <li>• <?php echo $is_en ? 'USB Type C, Bluetooth 5.0 (support multi-user Bluetooth connectivity)' : 'USB Type-C, Bluetooth 5.0 (hỗ trợ kết nối đa người dùng)'; ?></li>
                        <li>• <?php echo $is_en ? 'Up to 30mm/s print speed' : 'Tốc độ in lên đến 30mm/giây'; ?></li>
                        <li>• <?php echo $is_en ? 'Compatible with Windows, iOS, Android, MAC' : 'Tương thích Windows, iOS, Android, MAC'; ?></li>
                        <li>• <?php echo $is_en ? '203dpi print resolution' : 'Độ phân giải in 203dpi'; ?></li>
                        <li>• <?php echo $is_en ? 'Support 4"(110mm) and 8"(210mm) width paper rolls' : 'Hỗ trợ cuộn giấy khổ 4" (110mm) và 8" (210mm)'; ?></li>
                    </ul>
                    <a href="<?php echo esc_url($u_mt810); ?>" class="learn-more-btn"><?php echo $is_en ? 'Learn More' : 'Tìm hiểu thêm'; ?></a>
                </div>
                <div class="image">
                    <a href="<?php echo esc_url($u_mt810); ?>"><img src="<?php echo esc_url($img_base . 'MT810-thermal-A4-printer.jpg'); ?>" alt="MT810 Small Mobile Printer"></a>
                </div>
            </div>

            <!-- MT866 -->
            <div class="container_1 container_2">
                <div class="content">
                    <h3><a href="<?php echo esc_url($u_mt866); ?>"><?php echo $is_en ? 'MT866 Bluetooth A4 Printer' : 'Máy in A4 Bluetooth MT866'; ?></a></h3>
                    <p class="model-desc"><?php echo $is_en
                        ? 'High resolution direct thermal A4 paper printing up to 300dpi.'
                        : 'Máy in nhiệt trực tiếp khổ giấy A4 độ phân giải cao lên đến 300dpi.'; ?></p>
                    <ul class="model-specs">
                        <li>• <?php echo $is_en ? 'Direct thermal printing' : 'Công nghệ in nhiệt trực tiếp'; ?></li>
                        <li>• <?php echo $is_en ? 'Lightweight and compact at 694g' : 'Nhẹ và nhỏ gọn chỉ 694g'; ?></li>
                        <li>• <?php echo $is_en ? 'USB Type C, Bluetooth 4.0' : 'Kết nối USB Type-C, Bluetooth 4.0'; ?></li>
                        <li>• <?php echo $is_en ? 'Up to 30mm/s print speed' : 'Tốc độ in lên đến 30mm/giây'; ?></li>
                        <li>• <?php echo $is_en ? 'Compatible with Windows, iOS, Android, MAC' : 'Tương thích Windows, iOS, Android, MAC'; ?></li>
                        <li>• <?php echo $is_en ? '300dpi print resolution' : 'Độ phân giải in 300dpi'; ?></li>
                    </ul>
                    <a href="<?php echo esc_url($u_mt866); ?>" class="learn-more-btn"><?php echo $is_en ? 'Get A Quote' : 'Nhận báo giá'; ?></a>
                </div>
                <div class="image">
                    <a href="<?php echo esc_url($u_mt866); ?>"><img src="<?php echo esc_url($img_base . 'MT866-Mobile-A4-Printer.jpg'); ?>" alt="MT866 Bluetooth A4 Printer"></a>
                </div>
            </div>

            <!-- MT610 -->
            <div class="container_1">
                <div class="content">
                    <h3><a href="<?php echo esc_url($u_mt610); ?>"><?php echo $is_en ? 'MT610 Mobile Bluetooth A4 Printer' : 'Máy in A4 Bluetooth di động MT610'; ?></a></h3>
                    <p class="model-desc"><?php echo $is_en
                        ? 'Automatic paper feeding, ideal for multi-page printing when on-the-go.'
                        : 'Cơ chế nạp giấy tự động, lý tưởng cho nhu cầu in nhiều trang khi đang di chuyển.'; ?></p>
                    <ul class="model-specs">
                        <li>• <?php echo $is_en ? 'Direct thermal printing' : 'Công nghệ in nhiệt trực tiếp'; ?></li>
                        <li>• <?php echo $is_en ? 'Lightweight and compact at 500g' : 'Siêu nhẹ và gọn chỉ 500g'; ?></li>
                        <li>• <?php echo $is_en ? 'USB Type C, Bluetooth 5.0' : 'Kết nối USB Type-C, Bluetooth 5.0'; ?></li>
                        <li>• <?php echo $is_en ? 'Up to 30mm/s print speed' : 'Tốc độ in lên đến 30mm/giây'; ?></li>
                        <li>• <?php echo $is_en ? 'Compatible with Windows, iOS, Android, MAC' : 'Tương thích Windows, iOS, Android, MAC'; ?></li>
                        <li>• <?php echo $is_en ? '203dpi print resolution' : 'Độ phân giải in 203dpi'; ?></li>
                    </ul>
                    <a href="<?php echo esc_url($u_mt610); ?>" class="learn-more-btn"><?php echo $is_en ? 'Learn More' : 'Tìm hiểu thêm'; ?></a>
                </div>
                <div class="image">
                    <a href="<?php echo esc_url($u_mt610); ?>"><img src="<?php echo esc_url($img_base . 'MT610-Mini-A4-printer.jpg'); ?>" alt="MT610 Mobile Bluetooth A4 Printer"></a>
                </div>
            </div>

            <!-- MT610 Pro -->
            <div class="container_1 container_2">
                <div class="content">
                    <h3><a href="<?php echo esc_url($u_mt610pro); ?>"><?php echo $is_en ? 'MT610 Pro Mobile A4 Printer' : 'Máy in A4 di động MT610 Pro'; ?></a></h3>
                    <p class="model-desc"><?php echo $is_en
                        ? 'An upgrade version of MT610 Pro with higher resolution (300dpi) and support for 100~216mm width paper or labels.'
                        : 'Phiên bản nâng cấp với độ phân giải cao hơn (300dpi) và hỗ trợ giấy hoặc tem nhãn khổ rộng 100~216mm.'; ?></p>
                    <ul class="model-specs">
                        <li>• <?php echo $is_en ? 'Direct thermal printing' : 'Công nghệ in nhiệt trực tiếp'; ?></li>
                        <li>• <?php echo $is_en ? 'Lightweight and compact at 500g' : 'Siêu nhẹ và gọn chỉ 500g'; ?></li>
                        <li>• <?php echo $is_en ? 'USB Type C, Bluetooth 5.0' : 'Kết nối USB Type-C, Bluetooth 5.0'; ?></li>
                        <li>• <?php echo $is_en ? 'Up to 30mm/s print speed' : 'Tốc độ in lên đến 30mm/giây'; ?></li>
                        <li>• <?php echo $is_en ? 'Compatible with Windows, iOS, Android, MAC' : 'Tương thích Windows, iOS, Android, MAC'; ?></li>
                        <li>• <?php echo $is_en ? '300dpi print resolution' : 'Độ phân giải in 300dpi'; ?></li>
                    </ul>
                    <a href="<?php echo esc_url($u_mt610pro); ?>" class="learn-more-btn"><?php echo $is_en ? 'Learn More' : 'Tìm hiểu thêm'; ?></a>
                </div>
                <div class="image">
                    <a href="<?php echo esc_url($u_mt610pro); ?>"><img src="<?php echo esc_url($img_base . 'MT610Pro-inkless-printer-a4.jpg'); ?>" alt="MT610 Pro Mobile A4 Printer"></a>
                </div>
            </div>
        </section>

        <!-- 4. Comparison Table -->
        <section class="table-section">
            <div class="title-1">
                <h2><?php echo $is_en ? 'Which Portable A4 Printer Should You Choose?' : 'Nên chọn máy in A4 di động nào phù hợp?'; ?></h2>
                <i></i>
            </div>
            <div class="table-scroll">
                <table class="specs-table">
                    <thead>
                        <tr>
                            <th><?php echo $is_en ? 'Model' : 'Model'; ?></th>
                            <th><?php echo $is_en ? 'Print Tech' : 'Công nghệ in'; ?></th>
                            <th><?php echo $is_en ? 'Consumable' : 'Vật tư tiêu hao'; ?></th>
                            <th><?php echo $is_en ? 'Connectivity' : 'Kết nối'; ?></th>
                            <th><?php echo $is_en ? 'Battery & Page Yield' : 'Pin & Số trang in'; ?></th>
                            <th><?php echo $is_en ? 'Compatibility' : 'Tương thích'; ?></th>
                            <th><?php echo $is_en ? 'Quality & Speed' : 'Chất lượng & Tốc độ'; ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="model-col"><a href="<?php echo esc_url($u_mt800); ?>">MT800</a></td>
                            <td><?php echo $is_en ? 'Thermal Transfer / Direct Thermal' : 'Truyền nhiệt / Nhiệt trực tiếp'; ?></td>
                            <td><?php echo $is_en ? 'Ribbon + Plain Paper (or Thermal Paper)' : 'Ruy-băng + Giấy thường (hoặc Giấy nhiệt)'; ?></td>
                            <td>Bluetooth 4.0<br>USB Type-C</td>
                            <td><?php echo $is_en ? '2000mAh / 48 Sheets' : '2000mAh / 48 trang'; ?></td>
                            <td>Android/iOS/PC/Mac</td>
                            <td>300dpi, 15mm/s</td>
                        </tr>
                        <tr>
                            <td class="model-col"><a href="<?php echo esc_url($u_mt800q); ?>">MT800Q</a></td>
                            <td><?php echo $is_en ? 'Thermal Transfer / Direct Thermal' : 'Truyền nhiệt / Nhiệt trực tiếp'; ?></td>
                            <td><?php echo $is_en ? 'Ribbon + Plain Paper (or Thermal Paper)' : 'Ruy-băng + Giấy thường (hoặc Giấy nhiệt)'; ?></td>
                            <td>Bluetooth 4.0<br>USB Type-C</td>
                            <td><?php echo $is_en ? '2000mAh / 48 Sheets' : '2000mAh / 48 trang'; ?></td>
                            <td>Android/iOS/PC/Mac</td>
                            <td>300dpi, 15mm/s</td>
                        </tr>
                        <tr>
                            <td class="model-col"><a href="<?php echo esc_url($u_mt810); ?>">MT810</a></td>
                            <td><?php echo $is_en ? 'Direct Thermal' : 'Nhiệt trực tiếp'; ?></td>
                            <td><?php echo $is_en ? 'Roll Paper (Internal)' : 'Giấy cuộn (Lắp trong máy)'; ?></td>
                            <td>Bluetooth 5.0<br>USB Type-C</td>
                            <td><?php echo $is_en ? '2000mAh / 200 Sheets' : '2000mAh / 200 trang'; ?></td>
                            <td>Android/iOS/PC/Mac</td>
                            <td>203dpi, 30mm/s</td>
                        </tr>
                        <tr>
                            <td class="model-col"><a href="<?php echo esc_url($u_mt610); ?>">MT610</a></td>
                            <td><?php echo $is_en ? 'Direct Thermal' : 'Nhiệt trực tiếp'; ?></td>
                            <td><?php echo $is_en ? 'Thermal Paper / Label' : 'Giấy nhiệt / Tem nhãn'; ?></td>
                            <td>Bluetooth 5.0<br>USB Type-C</td>
                            <td><?php echo $is_en ? '2000mAh / ~70 Sheets' : '2000mAh / ~70 trang'; ?></td>
                            <td>Android/iOS/PC/Mac</td>
                            <td>203dpi, 30mm/s</td>
                        </tr>
                        <tr>
                            <td class="model-col"><a href="<?php echo esc_url($u_mt610pro); ?>">MT610 Pro</a></td>
                            <td><?php echo $is_en ? 'Direct Thermal' : 'Nhiệt trực tiếp'; ?></td>
                            <td><?php echo $is_en ? 'Thermal Paper / Label' : 'Giấy nhiệt / Tem nhãn'; ?></td>
                            <td>Bluetooth 5.0<br>USB Type-C</td>
                            <td><?php echo $is_en ? '2000mAh / ~70 Sheets' : '2000mAh / ~70 trang'; ?></td>
                            <td>Android/iOS/PC/Mac</td>
                            <td>300dpi, 30mm/s</td>
                        </tr>
                        <tr>
                            <td class="model-col"><a href="<?php echo esc_url($u_mt620); ?>">MT620</a></td>
                            <td><?php echo $is_en ? 'Direct Thermal' : 'Nhiệt trực tiếp'; ?></td>
                            <td><?php echo $is_en ? 'Thermal Paper / Label' : 'Giấy nhiệt / Tem nhãn'; ?></td>
                            <td>Bluetooth 5.0<br>USB Type-C</td>
                            <td><?php echo $is_en ? '2000mAh / ~70 Sheets' : '2000mAh / ~70 trang'; ?></td>
                            <td>Android/iOS/PC/Mac</td>
                            <td>203dpi, 30mm/s</td>
                        </tr>
                        <tr>
                            <td class="model-col"><a href="<?php echo esc_url($u_mt620pro); ?>">MT620 Pro</a></td>
                            <td><?php echo $is_en ? 'Direct Thermal' : 'Nhiệt trực tiếp'; ?></td>
                            <td><?php echo $is_en ? 'Thermal Paper / Label' : 'Giấy nhiệt / Tem nhãn'; ?></td>
                            <td>Bluetooth 5.0<br>USB Type-C</td>
                            <td><?php echo $is_en ? '2000mAh / ~70 Sheets' : '2000mAh / ~70 trang'; ?></td>
                            <td>Android/iOS/PC/Mac</td>
                            <td>300dpi, 30mm/s</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- 5. FAQ Accordion -->
        <section class="faq-section">
            <div class="title-1">
                <h2><?php echo $is_en ? 'FAQ' : 'Câu hỏi thường gặp (FAQ)'; ?></h2>
                <i></i>
            </div>
            <div class="faq-list">
                <?php
                $faqs = [
                    [
                        'q_en' => 'Do portable A4 printers require ink or toner?',
                        'a_en' => 'No ink or toner is needed. Direct thermal models print on thermal paper using heat. Thermal transfer models use a ribbon (such as wax/resin ribbon) to transfer the image onto plain paper or other supported media, depending on the model.',
                        'q_vi' => 'Máy in A4 di động có cần mực nước hay mực bột (toner) không?',
                        'a_vi' => 'Không cần mực nước hay mực bột. Các dòng in nhiệt trực tiếp dùng nhiệt in lên giấy cảm nhiệt. Các dòng truyền nhiệt dùng cuộn ruy-băng (như ruy-băng wax/resin) để truyền hình ảnh lên giấy A4 thường hoặc vật liệu tương thích tùy từng model.',
                    ],
                    [
                        'q_en' => 'Are A4 thermal printers always black and white?',
                        'a_en' => 'Yes, typical A4 thermal printers are monochrome and rely on heat-sensitive paper, so they’re intended for text documents, PDFs, forms, and simple graphics, not color images.',
                        'q_vi' => 'Máy in nhiệt A4 có luôn là in đen trắng không?',
                        'a_vi' => 'Đúng vậy, các máy in nhiệt A4 thông thường là máy in đơn sắc, phù hợp cho văn bản, file PDF, biểu mẫu và đồ họa đơn giản, không dùng để in ảnh màu.',
                    ],
                    [
                        'q_en' => 'Do portable A4 printers work with phones, tablets, and laptops?',
                        'a_en' => 'Yes, HPRT portable A4 printers work with phones, tablets, and laptops.',
                        'q_vi' => 'Máy in A4 di động có dùng được với điện thoại, máy tính bảng và laptop không?',
                        'a_vi' => 'Có, máy in A4 di động HPRT hoạt động tốt với điện thoại, máy tính bảng (iOS/Android) và laptop (Windows/Mac).',
                    ],
                    [
                        'q_en' => 'Do I need a battery or can I just use AC power?',
                        'a_en' => 'HPRT portable A4 printers include battery so you can print in cars, hotels, or on site without outlets. The printer only needs to be charged when the battery runs out.',
                        'q_vi' => 'Máy có tích hợp pin không hay phải cắm điện trực tiếp?',
                        'a_vi' => 'Máy in A4 di động HPRT tích hợp sẵn pin sạc giúp bạn in trên xe hơi, khách sạn hoặc tại hiện trường mà không cần ổ cắm điện. Chỉ cần sạc lại khi hết pin.',
                    ],
                    [
                        'q_en' => 'Can MT800 print on normal (plain) A4 paper?',
                        'a_en' => 'Thermal transfer version yes (with ribbon); direct thermal needs thermal paper.',
                        'q_vi' => 'MT800 có in được trên giấy A4 thường không?',
                        'a_vi' => 'Ở chế độ truyền nhiệt (có lắp ruy-băng) thì in được trên giấy A4 thường; nếu dùng chế độ nhiệt trực tiếp thì cần giấy nhiệt.',
                    ],
                    [
                        'q_en' => 'What paper do direct thermal portable A4 printers use?',
                        'a_en' => 'Direct thermal portable A4 printers require thermal paper. They do not support standard plain paper because the image is created directly on heat-sensitive thermal paper.',
                        'q_vi' => 'Máy in A4 di động công nghệ nhiệt trực tiếp sử dụng loại giấy nào?',
                        'a_vi' => 'Máy in nhiệt trực tiếp yêu cầu giấy cảm nhiệt. Máy không hỗ trợ giấy văn phòng thông thường vì hình ảnh được tạo trực tiếp bằng nhiệt lên bề mặt giấy cảm nhiệt.',
                    ],
                    [
                        'q_en' => 'What consumables do I need for thermal transfer printing?',
                        'a_en' => 'Thermal transfer printing requires a ribbon (for example, wax/resin ribbon). The printer transfers ribbon ink onto plain paper or other supported media.',
                        'q_vi' => 'In truyền nhiệt cần vật tư tiêu hao gì?',
                        'a_vi' => 'In truyền nhiệt cần cuộn ruy-băng mực (ví dụ ruy-băng wax/resin). Máy sẽ truyền mực từ ruy-băng lên giấy thường hoặc vật liệu in phù hợp.',
                    ],
                    [
                        'q_en' => 'Will thermal prints fade over time?',
                        'a_en' => 'Yes, direct thermal prints may fade over time depending on storage conditions. Avoid heat, sunlight, and friction. For long-term archiving, thermal transfer printing is recommended.',
                        'q_vi' => 'Bản in nhiệt có bị phai màu theo thời gian không?',
                        'a_vi' => 'Có, bản in nhiệt trực tiếp có thể mờ dần theo thời gian tùy điều kiện bảo quản; nên tránh nhiệt độ cao, ánh nắng trực tiếp và ma sát. Nếu cần lưu trữ lâu dài, nên chọn công nghệ in truyền nhiệt.',
                    ],
                    [
                        'q_en' => 'How should I choose between direct thermal and thermal transfer?',
                        'a_en' => 'Choose based on paper preference, print durability, and operating cost. Direct thermal is convenient and uses thermal paper, while thermal transfer uses ribbon and can print on plain paper with better durability.',
                        'q_vi' => 'Nên chọn in nhiệt trực tiếp hay in truyền nhiệt?',
                        'a_vi' => 'Hãy chọn theo loại giấy muốn dùng, độ bền bản in và chi phí vận hành. In nhiệt trực tiếp tiện lợi với giấy nhiệt, trong khi in truyền nhiệt dùng ruy-băng để in trên giấy thường với độ bền lưu trữ cao hơn.',
                    ],
                ];
                foreach ($faqs as $idx => $faq) :
                ?>
                    <details class="P-A4-faq-item"<?php echo $idx === 0 ? ' open' : ''; ?>>
                        <summary><?php echo esc_html($is_en ? $faq['q_en'] : $faq['q_vi']); ?></summary>
                        <div class="P-A4-faq-answer"><?php echo esc_html($is_en ? $faq['a_en'] : $faq['a_vi']); ?></div>
                    </details>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- 6. Technology -->
        <section class="tech-section">
            <div class="title-1">
                <h2><?php echo $is_en ? 'HPRT Portable A4 Printer Technology' : 'Công nghệ máy in A4 di động HPRT'; ?></h2>
                <i></i>
                <p class="short-about"><?php echo $is_en
                    ? 'HPRT offers two main types of portable A4 printer technologies: Direct Thermal and Thermal Transfer.'
                    : 'HPRT cung cấp hai công nghệ in A4 di động chính: In nhiệt trực tiếp (Direct Thermal) và In truyền nhiệt (Thermal Transfer).'; ?></p>
            </div>
            <div class="printer-container">
                <div class="printer-box">
                    <h3><?php echo $is_en ? 'Direct Thermal A4 Printers' : 'Máy in A4 nhiệt trực tiếp'; ?></h3>
                    <p><?php echo $is_en
                        ? "Uses heat-sensitive paper for inkless printing. Ideal for immediate on-site documentation where long-term durability isn't critical."
                        : 'Sử dụng giấy cảm nhiệt để in không cần mực. Lý tưởng cho nhu cầu in tài liệu tức thời tại hiện trường mà không yêu cầu lưu trữ dài hạn.'; ?></p>
                    <ul>
                        <li>● <?php echo $is_en ? 'No ink or toner required' : 'Không cần mực nước hay mực bột'; ?></li>
                        <li>● <?php echo $is_en ? 'Compact and low maintenance' : 'Thiết kế nhỏ gọn, bảo trì tối thiểu'; ?></li>
                        <li>● <?php echo $is_en ? 'Best for short-term use documents' : 'Tối ưu cho tài liệu sử dụng ngắn hạn'; ?></li>
                    </ul>
                    <p class="tech-app-label"><?php echo $is_en ? 'Applications:' : 'Ứng dụng:'; ?></p>
                    <p><?php echo $is_en
                        ? 'Ideal for printing documents where immediate on-site documentation is needed, but long-term durability is not critical.'
                        : 'Phù hợp in phiếu giao nhận, biên bản hiện trường, tài liệu học tập hoặc văn bản dùng ngay.'; ?></p>
                </div>

                <div class="printer-box">
                    <h3><?php echo $is_en ? 'Thermal Transfer A4 Printers' : 'Máy in A4 truyền nhiệt'; ?></h3>
                    <p><?php echo $is_en
                        ? 'Uses heat to transfer ink from a ribbon onto standard paper. Perfect for durable, long-lasting prints.'
                        : 'Sử dụng nhiệt để truyền mực từ ruy-băng lên giấy A4 tiêu chuẩn. Hoàn hảo cho các bản in sắc nét và bền màu lâu dài.'; ?></p>
                    <ul>
                        <li>● <?php echo $is_en ? 'High-quality, durable prints' : 'Chất lượng bản in cao, bền màu lâu dài'; ?></li>
                        <li>● <?php echo $is_en ? 'Resistant to extreme conditions' : 'Chống chịu tốt với điều kiện môi trường khắc nghiệt'; ?></li>
                        <li>● <?php echo $is_en ? 'Ideal for legal documents and archival records' : 'Lý tưởng cho hợp đồng pháp lý và hồ sơ lưu trữ'; ?></li>
                    </ul>
                    <p class="tech-app-label"><?php echo $is_en ? 'Applications:' : 'Ứng dụng:'; ?></p>
                    <p><?php echo $is_en
                        ? 'Ideal for printing documents that require long-term preservation, such as legal contracts, archival records.'
                        : 'Lý tưởng cho in hợp đồng pháp lý, chứng từ tài chính và hồ sơ cần lưu trữ dài hạn.'; ?></p>
                </div>
            </div>
        </section>

        <!-- 7. Mobile A4 Printer Articles -->
        <section class="Article-News">
            <div class="title-1">
                <h2><?php echo $is_en ? 'Mobile A4 Printer Articles' : 'Bài viết về máy in A4 di động'; ?></h2>
                <i></i>
            </div>
            <div class="Article-list">
                <?php
                $fallback_imgs = ['20241241633237759.png', '20241101710384208.png', 'home-a4-printer.jpg'];
                $articles_q = new WP_Query([
                    'post_type'      => 'post',
                    'post_status'    => 'publish',
                    'posts_per_page' => 3,
                    'lang'           => hprt_lang(),
                ]);
                $idx = 0;
                if ($articles_q->have_posts()) :
                    while ($articles_q->have_posts()) :
                        $articles_q->the_post();
                        $thumb = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
                        if (!$thumb) {
                            $thumb = $img_base . $fallback_imgs[$idx % 3];
                        }
                        $idx++;
                        ?>
                        <article class="Article-item">
                            <a href="<?php the_permalink(); ?>" class="Article-thumb">
                                <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                            </a>
                            <div class="Article-body">
                                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <a href="<?php the_permalink(); ?>" class="Article-more"><?php echo $is_en ? 'Read More →' : 'Xem thêm →'; ?></a>
                            </div>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </section>

        <!-- 8. Excellence -->
        <section class="itt-Others">
            <div class="title-1">
                <h2><?php echo $is_en ? 'Excellence in Portable Thermal A4 Printer Manufacturing and Support' : 'Năng lực sản xuất & hỗ trợ máy in A4 di động vượt trội'; ?></h2>
                <i></i>
                <p class="short-about"><?php echo $is_en
                    ? 'HPRT is your trusted partner for small thermal A4 printers. Our printers exported to more than 60 countries.'
                    : 'HPRT là đối tác tin cậy cho các dòng máy in nhiệt A4 nhỏ gọn, xuất khẩu tới hơn 60 quốc gia trên toàn thế giới.'; ?></p>
            </div>
            <div class="itt-other">
                <div class="itt-others">
                    <img src="<?php echo esc_url($img_base . 'cooperate-3.png'); ?>" alt="Production Capacity">
                    <h3><?php echo $is_en ? '3,000,000+ Printers Shipped in 2023' : 'Hơn 3.000.000 máy in xuất xưởng/năm'; ?></h3>
                    <p><?php echo $is_en ? 'Trusted by 30+ printer brands' : 'Được hơn 30 thương hiệu máy in tin chọn'; ?></p>
                    <p><?php echo $is_en ? '1200+ production workers' : 'Hơn 1.200 công nhân sản xuất'; ?></p>
                    <p><?php echo $is_en ? 'Daily production capacity up to 10,000 printers' : 'Công suất lên đến 10.000 máy/ngày'; ?></p>
                </div>
                <div class="itt-others">
                    <img src="<?php echo esc_url($img_base . 'R-D-3.png'); ?>" alt="R&D Engineers">
                    <h3><?php echo $is_en ? '400+ R&D Engineers to Support Your Needs' : '400+ kỹ sư R&D hỗ trợ chuyên sâu'; ?></h3>
                    <p><?php echo $is_en
                        ? 'Specialized in printer software, firmware and driver development, appearance design, reliability tests, mechanical design, technical support, and more'
                        : 'Chuyên phát triển phần mềm, firmware, driver, thiết kế công nghiệp, kiểm thử độ bền, cơ khí và hỗ trợ kỹ thuật toàn diện'; ?></p>
                </div>
                <div class="itt-others">
                    <img src="<?php echo esc_url($img_base . 'support-3.png'); ?>" alt="Customer Support">
                    <h3><?php echo $is_en ? 'Dedicated Customer Support' : 'Hỗ trợ khách hàng tận tâm'; ?></h3>
                    <p><?php echo $is_en ? 'Daily 10-hour phone support.' : 'Hỗ trợ qua điện thoại 10 giờ mỗi ngày.'; ?></p>
                    <p><?php echo $is_en ? '5-day, 8-hour email and instant messaging support.' : 'Hỗ trợ email và tin nhắn trực tuyến 5 ngày/tuần.'; ?></p>
                    <p><?php echo $is_en ? '24-hour response for malfunctions.' : 'Phản hồi sự cố kỹ thuật trong vòng 24 giờ.'; ?></p>
                </div>
                <div class="itt-others">
                    <img src="<?php echo esc_url($img_base . 'standard-3.png'); ?>" alt="Certifications">
                    <h3><?php echo $is_en ? 'Certifications' : 'Tiêu chuẩn & Chứng nhận'; ?></h3>
                    <p>ISO 9000 | ISO 14001 | CE | FCC | CB | ROHS | CCC</p>
                </div>
            </div>
        </section>

        <!-- 9. ISO-certified Production Facilities -->
        <section class="pt-Others">
            <div class="title-1">
                <h2><?php echo $is_en ? 'ISO-certified Production Facilities' : 'Nhà máy sản xuất đạt chuẩn ISO'; ?></h2>
                <i></i>
                <p class="short-about"><?php echo $is_en
                    ? 'We are proud to manufacture printers in our 30,000 sqm factory featuring dust-free workshops, 5 SMT production lines, and 35 production lines.'
                    : 'Tự hào sản xuất trong nhà máy rộng 30.000 m² với phòng sạch không bụi, 5 dây chuyền SMT và 35 dây chuyền lắp ráp hiện đại.'; ?></p>
            </div>
            <div class="pt-other">
                <div class="pt-others"><img src="<?php echo esc_url($img_base . 'hanin-printer-factory-workshop-a.jpg'); ?>" alt="HPRT Factory Workshop A"></div>
                <div class="pt-others"><img src="<?php echo esc_url($img_base . 'hanin-printer-factory-workshop-b.jpg'); ?>" alt="HPRT Factory Workshop B"></div>
                <div class="pt-others"><img src="<?php echo esc_url($img_base . 'hanin-printer-factory-workshop-d.jpg'); ?>" alt="HPRT Factory Workshop D"></div>
            </div>
        </section>

        <!-- 10. Rigorous Quality Control Procedure -->
        <section class="pt-Others">
            <div class="title-1">
                <h2><?php echo $is_en ? 'Rigorous Quality Control Procedure' : 'Quy trình kiểm soát chất lượng nghiêm ngặt'; ?></h2>
                <i></i>
                <div class="short-about">
                    <p><?php echo $is_en
                        ? 'Incoming raw materials are subjected to a quality inspection upon arrival. If they pass the inspection, they are stored in the warehouse.'
                        : 'Nguyên vật liệu đầu vào đều được kiểm tra chất lượng nghiêm ngặt trước khi nhập kho.'; ?></p>
                    <p><?php echo $is_en
                        ? 'During the manufacturing process, IPQC personnel inspect every machine on the production line to ensure they meet quality standards.'
                        : 'Trong quá trình sản xuất, đội ngũ IPQC kiểm tra từng thiết bị trực tiếp trên dây chuyền để đảm bảo đạt chuẩn.'; ?></p>
                    <p><?php echo $is_en
                        ? 'After manufacturing is complete, printers undergo a final quality control check. Once products pass the OQC, they are stored in the warehouse for distribution.'
                        : 'Sau khi hoàn thiện, sản phẩm trải qua bước kiểm tra cuối cùng (OQC) trước khi xuất kho phân phối.'; ?></p>
                </div>
            </div>
            <div class="qc-image-wrap">
                <img src="<?php echo esc_url($img_base . 'Quality-Control-Procedure.jpg'); ?>" alt="Quality Control Procedure">
            </div>
        </section>

        <!-- 11. Comprehensive Product Test -->
        <section class="pt-Others">
            <div class="title-1">
                <h2><?php echo $is_en ? 'Comprehensive Product Test' : 'Kiểm thử sản phẩm toàn diện'; ?></h2>
                <i></i>
                <p class="short-about"><?php echo $is_en
                    ? 'Every printer undergoes rigorous testing, including salt spray, vibration, temperature, electrostatic, and drop tests, to ensure superior durability, stability, and quality in various environments.'
                    : 'Mỗi máy in đều trải qua các bài kiểm tra khắt khe như phun muối, rung lắc, nhiệt độ khắc nghiệt, chống tĩnh điện và thử nghiệm thả rơi để đảm bảo độ bền vượt trội.'; ?></p>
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
            <div class="pt-other certs-4">
                <div class="pt-others-1"><img src="<?php echo esc_url($img_base . 'CE-certificate.jpg'); ?>" alt="CE Certificate"></div>
                <div class="pt-others-1"><img src="<?php echo esc_url($img_base . 'CE-certificate.jpg'); ?>" alt="CE Certificate"></div>
                <div class="pt-others-1"><img src="<?php echo esc_url($img_base . 'FCC-certificate.jpg'); ?>" alt="FCC Certificate"></div>
                <div class="pt-others-1"><img src="<?php echo esc_url($img_base . 'UKCA-certificate.png'); ?>" alt="UKCA Certificate"></div>
            </div>
        </section>

    </div>

    <!-- 13. Inquiry Form -->
    <section class="hprt-a4-inquiry" id="inquiry-form">
        <div class="hprt-a4-inquiry-box">
            <h2><?php echo $is_en ? 'SEND INQUIRY NOW' : 'Gửi yêu cầu tư vấn & báo giá'; ?></h2>
            <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                <input type="hidden" name="action" value="hprt_vn_submit_inquiry">
                <?php wp_nonce_field('hprt_vn_inquiry_nonce', '_wpnonce'); ?>
                <input type="hidden" name="product_interest" value="Portable A4 Printer">
                <div class="hprt-a4-form-row">
                    <label><?php echo $is_en ? 'Branch:' : 'Chi nhánh:'; ?></label>
                    <select name="branch" required>
                        <?php hprt_vn_render_branch_options(true); ?>
                    </select>
                </div>
                <div class="hprt-a4-form-row">
                    <label><?php echo $is_en ? 'Full Name *:' : 'Họ và tên *:'; ?></label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="hprt-a4-form-row">
                    <label><?php echo $is_en ? 'E-mail *:' : 'Email *:'; ?></label>
                    <input type="email" name="email" required>
                </div>
                <div class="hprt-a4-form-row">
                    <label><?php echo $is_en ? 'Company:' : 'Công ty:'; ?></label>
                    <input type="text" name="company">
                </div>
                <div class="hprt-a4-form-row">
                    <label><?php echo $is_en ? 'Message *:' : 'Nội dung yêu cầu *:'; ?></label>
                    <textarea name="message" required></textarea>
                </div>
                <button type="submit" class="hprt-a4-submit"><?php echo $is_en ? 'Send' : 'Gửi yêu cầu'; ?></button>
            </form>
        </div>
    </section>

</main>

<?php
get_footer();
