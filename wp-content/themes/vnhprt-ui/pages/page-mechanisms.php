<?php
/**
 * Template Name: Printer Mechanisms (Cơ chế máy in)
 * Description: 100% faithful layout and sample content from HPRT Thermal Printer Mechanism page (VI + EN), with dynamic header/footer, Polylang language switch, and dynamic inquiry form.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$is_en = function_exists('hprt_lang') && hprt_lang() === 'en';
$img_base = get_template_directory_uri() . '/assets/images/mechanisms/';
?>

<main class="hprt-mech-page">

    <!-- banner -->
    <div class="banner">
        <img src="<?php echo esc_url($img_base . 'banner-pc.jpg'); ?>" alt="Printer Mechanism" class="banner-p">
        <img src="<?php echo esc_url($img_base . 'banner-m.jpg'); ?>" alt="Printer Mechanism" class="banner-m">
        <div class="banner-txt">
            <h1><?php echo $is_en ? 'Thermal Printer Mechanism' : 'Máy in nhiệt'; ?></h1>
            <p><?php echo $is_en ? 'PRT - 20 Years Printer Mechanism Manufacturer' : 'PRT - Nhà sản xuất máy in 20 năm'; ?></p>
            <p><?php echo $is_en ? '20 Million Units Sold Annually' : '20 triệu chiếc được bán ra mỗi năm'; ?></p>

            <div class="banner-contact">
                <a href="#inquiry-form"><span><?php echo $is_en ? 'Contact Us' : 'Liên hệ'; ?></span></a>
            </div>
        </div>
    </div>

    <div class="max-width" style="max-width: 1600px; margin: 0 auto;">

        <div class="title-Product">
            <h2></h2>
            <i></i>
        </div>
        <div class="container_1">
            <div class="content" style="width:100%">
                <a href="#inquiry-form" style="background-color:white; border:none; padding:0; margin-top:0;"><h3 style="padding: 10px 0;"><?php echo $is_en ? 'PRT, Leading Thermal Printer Mechanism Factory' : 'PRT, nhà máy máy in nhiệt hàng đầu'; ?></h3></a>
                <br>
                <p><?php echo $is_en
                    ? 'PRT, a subsidiary of HPRT Group, specializes thermal printer mechanisms, thermal printing modules, and thermal printing solutions.'
                    : 'PRT là một công ty con của Tập đoàn HPRT chuyên về máy in nhiệt, mô-đun in nhiệt và các giải pháp in nhiệt.'; ?></p>
                <br>
                <p><?php echo $is_en ? 'We offer a comprehensive product line, covering:' : 'Chúng tôi cung cấp một dòng sản phẩm toàn diện bao gồm:'; ?></p>
                <br>
                <p><span style="color: #bb0007; font-weight: bold;">√</span> <?php echo $is_en ? 'Direct thermal printer mechanisms with a printing width of 1-8 inches' : 'Cơ chế máy in nhiệt trực tiếp với chiều rộng in 1-8 inch'; ?></p>
                <p><span style="color: #bb0007; font-weight: bold;">√</span> <?php echo $is_en ? 'Mechanisms with and without a cutter' : 'Cơ chế có và không có máy cắt'; ?></p>
                <p><span style="color: #bb0007; font-weight: bold;">√</span> <?php echo $is_en ? 'Label printer mechanisms' : 'Máy in nhãn'; ?></p>
                <p><span style="color: #bb0007; font-weight: bold;">√</span> <?php echo $is_en ? 'Kiosk printing modules' : 'Mô-đun in Kiosk'; ?></p>
                <p><span style="color: #bb0007; font-weight: bold;">√</span> <?php echo $is_en ? 'Embedded panel printing modules and label printing modules' : 'Mô-đun in bảng điều khiển nhúng và mô-đun in nhãn'; ?></p>
                <br>
                <p><?php echo $is_en
                    ? 'PRT printer mechanisms are widely used in global financial POS systems, retail receipts, medical devices, label printing, electrical/fire monitoring systems, and IoT printing.'
                    : 'Cơ chế máy in PRT được sử dụng rộng rãi trong các hệ thống POS tài chính toàn cầu, biên lai bán lẻ, thiết bị y tế, in nhãn, hệ thống giám sát điện/cháy và in IoT.'; ?></p>
            </div>
        </div>

        <div class="title-Product">
            <h2><?php echo $is_en ? 'Best-Selling Printer Mechanism Models' : 'Mô hình máy in bán chạy nhất'; ?></h2>
            <i></i>
            <div class="title">
                <i></i>
            </div>
        </div>

        <div class="Product">

            <div class="container_1">
                <div class="content">
                    <h3><?php echo $is_en ? 'M23 58mm Thermal Printer Mechanism' : 'Cơ chế máy in nhiệt M23 58mm'; ?></h3>
                    <br>
                    <p><?php echo $is_en ? '• Paper Width: 58mm' : '• Chiều rộng giấy: 58 mm'; ?></p>
                    <p><?php echo $is_en ? '• Printing Speed: 100 mm/sec' : '• Tốc độ in: 100 mm/giây'; ?></p>
                    <p><?php echo $is_en ? '• Dimensions (WDH): 67.3*18.25*31.9mm' : '• Kích thước (WxH): 67,3 * 18,25 * 31,9mm'; ?></p>
                    <p><?php echo $is_en ? '• Detachable roller design allows easy paper loading' : '• Thiết kế trống có thể tháo rời dễ dàng nạp giấy'; ?></p>
                    <p style="color: #bb0007; font-weight: bold;"><?php echo $is_en ? '• Equipped with gap mark detection, supports adhesive label printing' : '• Được trang bị phát hiện đánh dấu khoảng cách, hỗ trợ in nhãn dính'; ?></p>
                    <p><?php echo $is_en ? '• High-density print head, 8 dots/mm, provides more accurate and clearer prints compared to dot matrix printers' : '• Đầu in mật độ cao, 8 chấm/mm, in chính xác và rõ ràng hơn so với máy in ma trận điểm'; ?></p>
                    <p><?php echo $is_en ? '• Printing lifespan: Mechanism lifespan up to 50 km or 100 million pulses' : '• Tuổi thọ in: Tuổi thọ cơ chế lên tới 50 km hoặc 100 triệu xung'; ?></p>
                    <br>
                </div>
                <div class="image">
                    <img src="<?php echo esc_url($img_base . 'm23l-58mm.png'); ?>" alt="58mm Thermal Printer Mechanism" loading="lazy">
                </div>
            </div>

            <div class="container_1">
                <div class="content">
                    <h3><?php echo $is_en ? 'PT72R 80mm Direct Thermal Printer Mechanism with Cutter' : 'PT72R 80mm cơ chế máy in nhiệt trực tiếp với máy cắt'; ?></h3>
                    <br>
                    <p><?php echo $is_en ? '• Paper Width: 80mm' : '• Chiều rộng giấy: 80mm'; ?></p>
                    <p><?php echo $is_en ? '• Printing Speed: 220 mm/sec' : '• Tốc độ in: 220 mm/giây'; ?></p>
                    <p><?php echo $is_en ? '• Dimensions (WDH): 109.657.242.1mm' : '• Kích thước (WxH): 109,657,242,1 mm'; ?></p>
                    <p><?php echo $is_en ? '• Detachable roller design allows easy paper loading' : '• Thiết kế trống có thể tháo rời dễ dàng nạp giấy'; ?></p>
                    <p style="color: #bb0007; font-weight: bold;"><?php echo $is_en ? '• Roller cutter design, never jams' : '• Thiết kế máy cắt trống, không bao giờ bị tắc nghẽn'; ?></p>
                    <p><?php echo $is_en ? '• Adjustable print speed based on application, up to 220 mm/s' : '• Tốc độ in có thể được điều chỉnh theo ứng dụng, lên đến 220 mm/s'; ?></p>
                    <p><?php echo $is_en ? '• High-density print head, 8 dots/mm, provides more accurate and clearer prints compared to dot matrix printers' : '• Đầu in mật độ cao, 8 chấm/mm, in chính xác và rõ ràng hơn so với máy in ma trận điểm'; ?></p>
                    <p><?php echo $is_en ? '• Printing lifespan: Mechanism lifespan up to 50 km or 100 million pulses' : '• Tuổi thọ in: Tuổi thọ cơ chế lên tới 50 km hoặc 100 triệu xung'; ?></p>
                    <p><?php echo $is_en ? '• Cutter lifespan: Roller cutter with a lifespan of 1 million cuts' : '• Cuộc sống công cụ: Máy cắt trống, cuộc sống là 1 triệu lần cắt'; ?></p>
                    <p><?php echo $is_en ? '• Comprehensive detection features: thermal head temperature detection, paper shortage detection, platen position detection, cutter position detection' : '• Chức năng phát hiện toàn diện: phát hiện nhiệt độ đầu nhạy cảm, phát hiện thiếu giấy, phát hiện vị trí ép, phát hiện vị trí cắt'; ?></p>
                    <p><?php echo $is_en ? '• Low printing noise' : '• Tiếng ồn in thấp'; ?></p>
                    <br>
                </div>
                <div class="image">
                    <img src="<?php echo esc_url($img_base . 'pt72r-80mm.jpg'); ?>" alt="80mm Direct Thermal Printer Mechanism with Cutter" loading="lazy">
                </div>
            </div>

            <div class="container_1">
                <div class="content">
                    <a href="#inquiry-form" style="background-color:white; border:none; padding:0; margin-top:0;"><h3 style="padding: 10px 0;"><?php echo $is_en ? 'PT1043P 114mm Direct Thermal Printer Mechanism' : 'PT1043P 114mm cơ chế máy in nhiệt trực tiếp'; ?></h3></a>
                    <br>
                    <p><?php echo $is_en ? '• Paper Width: 114mm' : '• Chiều rộng giấy: 114mm'; ?></p>
                    <p><?php echo $is_en ? '• Printing Speed: 70 mm/sec' : '• Tốc độ in: 70 mm/giây'; ?></p>
                    <p><?php echo $is_en ? '• Dimensions (WDH): 143.631.418.5mm' : '• Kích thước (WxH): 143,631,418,5 mm'; ?></p>
                    <p><?php echo $is_en ? '• Printing Speed: Up to 70 mm/sec' : '• Tốc độ in: lên đến 70 mm/s'; ?></p>
                    <p><?php echo $is_en ? '• Mechanism lifespan: Up to 50 km' : '• Tuổi thọ cơ khí: lên đến 50 km'; ?></p>
                    <p style="color: #bb0007; font-weight: bold;"><?php echo $is_en ? '• Ultra-thin mechanism design, 18.5 mm thickness' : '• Thiết kế cơ chế siêu mỏng, độ dày 18,5 mm'; ?></p>
                    <br>
                </div>
                <div class="image">
                    <img src="<?php echo esc_url($img_base . 'pt1043p-114mm.jpg'); ?>" alt="114mm Direct Thermal Printer Mechanism" loading="lazy">
                </div>
            </div>

            <div class="container_1">
                <div class="content">
                    <a href="#inquiry-form" style="background-color:white; border:none; padding:0; margin-top:0;"><h3 style="padding: 10px 0;"><?php echo $is_en ? 'PT2161P 216mm Direct Thermal Printer Mechanism' : 'Cơ chế máy in nhiệt trực tiếp PT2161P 216mm'; ?></h3></a>
                    <br>
                    <p><?php echo $is_en ? '• Paper Width: 216mm' : '• Chiều rộng giấy: 216 mm'; ?></p>
                    <p><?php echo $is_en ? '• Printing Speed: 50 mm/s' : '• Tốc độ in: 50 mm/giây'; ?></p>
                    <p><?php echo $is_en ? '• Dimensions (WDH): 264.555.937.3mm' : '• Kích thước (WxH): 264,555,937,3 mm'; ?></p>
                    <p><?php echo $is_en ? '• Mechanism lifespan: Up to 50 km, 100 million pulses' : '• Tuổi thọ cơ chế: lên đến 50 km, 100 triệu xung'; ?></p>
                    <p style="color: #bb0007; font-weight: bold;"><?php echo $is_en ? '• Mature and stable design, widely used in medical industry 12-lead ECG machines' : '• Thiết kế trưởng thành và ổn định, được sử dụng rộng rãi trong ngành y tế 12 đầu ECG máy'; ?></p>
                    <br>
                </div>
                <div class="image">
                    <img src="<?php echo esc_url($img_base . 'pt2161p-216mm.jpg'); ?>" alt="216mm Direct Thermal Printer Mechanism" loading="lazy">
                </div>
            </div>

        </div>

        <div class="title-Product">
            <h2><?php echo $is_en ? 'Popular Mechanism Categories' : 'Danh mục cơ chế phổ biến'; ?></h2>
            <i></i>
            <div class="title">
                <i></i>
            </div>
        </div>

        <div class="itt-Others">
            <div class="itt-why">
                <div class="itt-whys">
                    <img src="<?php echo esc_url($img_base . 'cat-1-15-inch.jpg'); ?>" alt="1-1.5 inch Direct Thermal Printer Mechanism" loading="lazy">
                    <div class="itt-h3">
                        <h3><?php echo $is_en ? '1/1.5 Inch Direct Thermal Printer Mechanism' : 'Cơ chế máy in nhiệt trực tiếp 1/1,5 inch'; ?></h3>
                    </div>
                    <p><?php echo $is_en
                        ? 'PRT 1 & 1.5 Inch Thermal Printer Mechanism series are designed for small printing applications, offering efficient printing solutions for portable devices and compact printing needs, such as transportation, medical devices, ATMs, gas stations, and more.'
                        : 'Được thiết kế cho các ứng dụng in nhỏ, dòng máy in nhiệt PRT 1 và 1,5 inch cung cấp các giải pháp in hiệu quả cao cho các thiết bị di động và nhu cầu in nhỏ gọn như vận chuyển, thiết bị y tế, máy ATM, trạm xăng, v.v.'; ?></p>
                </div>
                <div class="itt-whys">
                    <img src="<?php echo esc_url($img_base . 'cat-2-inch-58mm.jpg'); ?>" alt="2 inch 58mm Direct Thermal Printer Mechanism" loading="lazy">
                    <div class="itt-h3">
                        <h3><?php echo $is_en ? '2-Inch Direct Thermal Printer Mechanism' : 'Cơ chế máy in nhiệt trực tiếp 2 inch'; ?></h3>
                    </div>
                    <p>The PRT 58mm printer mechanism series is designed compactly and offers various models to meet different printing needs. They are widely used in receipt and ticket printing and are especially suitable for retail, medical, logistics, and manufacturing industries, providing stable and efficient printing solutions.</p>
                </div>
                <div class="itt-whys">
                    <img src="<?php echo esc_url($img_base . 'cat-3-4-inch.jpg'); ?>" alt="3-4 inch Direct Thermal Printer Mechanism" loading="lazy">
                    <div class="itt-h3">
                        <h3><?php echo $is_en ? '3/4 Inch Direct Thermal Printer Mechanism' : 'Cơ chế máy in nhiệt trực tiếp 3/4 inch'; ?></h3>
                    </div>
                    <p><?php echo $is_en
                        ? 'The PRT 3-inch and 4-inch Direct Thermal Printer Mechanism series offer diverse solutions to meet various printing needs, especially suited for receipt printing in retail, medical, and logistics industries.'
                        : 'Dòng máy in nhiệt trực tiếp PRT 3 inch và 4 inch cung cấp nhiều giải pháp để đáp ứng nhiều nhu cầu in ấn khác nhau, đặc biệt thích hợp cho in hóa đơn trong các ngành bán lẻ, y tế và hậu cần.'; ?></p>
                </div>
                <div class="itt-whys">
                    <img src="<?php echo esc_url($img_base . 'cat-6-8-inch.jpg'); ?>" alt="6-8 inch Direct Thermal Printer Mechanism" loading="lazy">
                    <div class="itt-h3">
                        <h3><?php echo $is_en ? '6/8 Inch Direct Thermal Printer Mechanism' : 'Cơ chế máy in nhiệt trực tiếp 6/8 inch'; ?></h3>
                    </div>
                    <p><?php echo $is_en
                        ? 'PRT 6-inch and 8-inch printer mechanisms offer printing speeds up to 90 mm/s and are designed for high-speed, efficient printing, widely used in the medical industry, such as ECG printing devices. Their compact size and wide voltage compatibility make them easy to integrate and use.'
                        : 'Máy in PRT 6 inch và 8 inch cung cấp tốc độ in lên đến 90 mm/giây và được thiết kế để in tốc độ cao, hiệu quả cao, được sử dụng rộng rãi trong ngành y tế như thiết bị in ECG. Kích thước nhỏ gọn và khả năng tương thích điện áp rộng làm cho nó dễ dàng tích hợp và sử dụng.'; ?></p>
                </div>
                <div class="itt-whys">
                    <img src="<?php echo esc_url($img_base . 'cat-cutter-pt72n.png'); ?>" alt="Thermal Printer Mechanism with Auto Cutter" loading="lazy">
                    <div class="itt-h3">
                        <h3><?php echo $is_en ? 'Thermal Printer Mechanism with Auto Cutter' : 'Cơ chế máy in nhiệt với máy cắt tự động'; ?></h3>
                    </div>
                    <p><?php echo $is_en
                        ? 'PRT thermal printer mechanisms with a cutter automatically cut paper after printing, improving efficiency, especially in scenarios requiring fast continuous printing, such as retail receipts, ticket printing, and label printing.'
                        : 'Máy in nhiệt PRT có máy cắt để tự động cắt giấy sau khi in, tăng hiệu quả, đặc biệt là trong các tình huống đòi hỏi in liên tục nhanh chóng, chẳng hạn như biên lai bán lẻ, in vé và in nhãn.'; ?></p>
                </div>
                <div class="itt-whys">
                    <img src="<?php echo esc_url($img_base . 'cat-label-mech.jpg'); ?>" alt="Label Printer Mechanism" loading="lazy">
                    <div class="itt-h3">
                        <h3><?php echo $is_en ? 'Label Printer Mechanism' : 'Máy in nhãn'; ?></h3>
                    </div>
                    <p><?php echo $is_en
                        ? 'PRT label printer mechanisms are primarily used for printing various labels such as logistics labels, product barcodes, merchandise tags, and asset tags. Compared to receipt printer mechanisms, they can print at higher resolutions and handle thicker, more durable label materials, suitable for high-quality and durable printing scenarios.'
                        : 'Máy in nhãn PRT chủ yếu được sử dụng để in các nhãn khác nhau, chẳng hạn như nhãn hậu cần, mã vạch sản phẩm, nhãn hàng hóa và nhãn tài sản. Chúng có thể được in ở độ phân giải cao hơn so với cơ chế máy in hóa đơn và xử lý vật liệu nhãn dày hơn, bền hơn cho các tình huống in chất lượng cao và bền.'; ?></p>
                </div>
            </div>
        </div>

        <div class="container_1" style="background-color: #f5f5f5; border-radius: 20px; align-items: center; margin-top: 50px; flex-direction: row-reverse;">
            <div class="content">
                <h3 style="color: #bb0007;"><?php echo $is_en ? 'Custom Printer Mechanism' : 'Cơ chế máy in tùy chỉnh'; ?></h3>
                <br>
                <p><?php echo $is_en
                    ? 'During the critical design and manufacturing stages of integrating printing technology into your device, partnering with the right printing mechanism company is essential. Whether you\'re developing a ticket printer, label printer, kiosk printer, medical device, or other innovative solutions, PRT provides tailored thermal printer mechanism solutions to meet your specific requirements.'
                    : 'Trong việc tích hợp công nghệ in vào các giai đoạn thiết kế và sản xuất quan trọng của thiết bị, điều quan trọng là phải làm việc với các công ty cơ quan in phù hợp. Cho dù bạn đang lập hóa đơn máy in, máy in nhãn, máy in kiosk, thiết bị y tế hoặc các giải pháp sáng tạo khác, PRT có thể cung cấp các giải pháp cơ chế máy in nhiệt phù hợp để đáp ứng các yêu cầu cụ thể của bạn.'; ?></p>
                <br>
                <p style="margin: 25px 0;"><a href="#inquiry-form"><?php echo $is_en ? 'Contact Us' : 'Liên hệ'; ?></a></p>
            </div>
            <div class="image image-oem">
                <img src="<?php echo esc_url($img_base . 'custom-pt72r.png'); ?>" alt="ODM &amp; OEM" style="width: 120%;" loading="lazy">
            </div>
        </div>

        <div class="title-Product">
            <h2>Why Choose PRT Thermal Printer Mechanisms?</h2>
            <i></i>
            <div class="title">
                <i></i>
            </div>
        </div>
        <div class="itt-Others">
            <div class="itt-why">
                <div class="itt-whys-1">
                    <div class="itt-h3">
                        <h3><?php echo $is_en ? 'World\'s Leading Thermal Printer Mechanisms Exporter' : 'Nhà xuất khẩu cơ chế in nhiệt hàng đầu thế giới'; ?></h3>
                    </div>
                    <p><?php echo $is_en
                        ? 'Leading thermal printer mechanisms manufacturer. Specialized in thermal printing technology for 20 years, with 766 authorized patents.'
                        : 'Nhà sản xuất cơ chế in nhiệt hàng đầu. Chuyên về công nghệ in nhiệt trong 20 năm, với 766 bằng sáng chế được ủy quyền.'; ?></p>
                </div>

                <div class="itt-whys-1">
                    <div class="itt-h3">
                        <h3><?php echo $is_en ? 'Outstanding Print Head and Cutter Lifespan' : 'Đầu in tuyệt vời và tuổi thọ máy cắt'; ?></h3>
                    </div>
                    <p><?php echo $is_en
                        ? 'The cutter undergoes continuous paper cutting tests at a frequency of once per second in extreme environments, with a lifespan of up to 2 million cuts, ensuring long-term reliability.'
                        : 'Máy cắt giấy này thực hiện kiểm tra cắt giấy liên tục với tần số mỗi giây trong môi trường khắc nghiệt và có tuổi thọ lên đến 2 triệu lần, đảm bảo độ tin cậy lâu dài.'; ?></p>
                </div>

                <div class="itt-whys-1">
                    <div class="itt-h3">
                        <h3><?php echo $is_en ? 'Diverse Product Range to Meet Industry Needs' : 'Phạm vi sản phẩm đa dạng để đáp ứng nhu cầu của ngành'; ?></h3>
                    </div>
                    <p><?php echo $is_en
                        ? 'We offer a wide selection of thermal printer mechanisms, including micro printer mechanism, wide-format printer mechanism, embedded printer mechanism, 58mm/80mm mechanisms, self-peeling printer mechanism, A4 thermal printer mechanism, low-voltage thermal printer mechanisms, receipt printer mechanisms, thermal barcode printer mechanism, color print heads, Polaroid print heads, and receipt print heads.'
                        : 'Chúng tôi cung cấp một loạt các lựa chọn cơ chế máy in nhiệt, bao gồm cơ chế máy in mini, cơ chế máy in khổ rộng, cơ chế máy in nhúng, cơ chế 58mm/80mm, cơ chế máy in tự tước, cơ chế máy in nhiệt A4, cơ chế in nhiệt điện áp thấp, cơ chế máy in hóa đơn, cơ chế máy in mã vạch nhiệt, đầu in màu, đầu in Polaroid và đầu in hóa đơn.'; ?></p>
                </div>

                <div class="itt-whys-1">
                    <div class="itt-h3">
                        <h3><?php echo $is_en ? 'Long Print Lifespan' : 'Tuổi thọ in dài'; ?></h3>
                    </div>
                    <p><?php echo $is_en
                        ? 'The lifespan of our thermal print heads exceeds 50 km, with gears and motors lasting over 100 km, ensuring durable performance and stable operation.'
                        : 'Tuổi thọ của đầu in nhiệt của chúng tôi là hơn 50 km và tuổi thọ của bánh răng và động cơ là hơn 100 km, đảm bảo hiệu suất lâu dài và hoạt động ổn định.'; ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="itt-Others">
        <div class="itt-Why">
            <div class="title-1">
                <h2><?php echo $is_en ? 'Excellence in Printer Mechanism Manufacturing and Support' : 'Cơ chế sản xuất và hỗ trợ máy in tuyệt vời'; ?></h2>
                <i></i>
            </div>
            <div class="itt-why">
                <div class="itt-whys2">
                    <img src="<?php echo esc_url($img_base . 'icon-cooperate.png'); ?>" alt="20,000,000+ Thermal Printers Sold Annually" loading="lazy">
                    <div class="itt-h3">
                        <h3><?php echo $is_en ? '20,000,000+ Thermal Printers Mechanism Sold Annually' : 'Hơn 20.000.000 máy in nhiệt được bán mỗi năm'; ?></h3>
                    </div>
                </div>
                <div class="itt-whys2">
                    <img src="<?php echo esc_url($img_base . 'icon-rd.png'); ?>" alt="2,000 Employees, 50,000 sqm facility" loading="lazy">
                    <div class="itt-h3">
                        <h3><?php echo $is_en ? '2,000 Employees, 50,000 sqm facility' : '2.000 nhân viên, 50.000 mét vuông cơ sở vật chất'; ?></h3>
                    </div>
                </div>
                <div class="itt-whys2">
                    <img src="<?php echo esc_url($img_base . 'icon-support.png'); ?>" alt="Dedicated Customer Support" loading="lazy">
                    <div class="itt-h3">
                        <h3><?php echo $is_en ? 'Dedicated Customer Support' : 'Hỗ trợ khách hàng chuyên dụng'; ?></h3>
                    </div>
                </div>
                <div class="itt-whys2">
                    <img src="<?php echo esc_url($img_base . 'icon-standard.png'); ?>" alt="Certifications" loading="lazy">
                    <div class="itt-h3">
                        <h3><?php echo $is_en ? 'Certifications：ISO 9000 | ISO 14001 | CE | FCC | CB | ROHS | CCC' : 'Chứng nhận: ISO 9000 | ISO 14001 | CE | FCC | CB | RoHS | CCC'; ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="pt-Others">
        <div class="title-1">
            <h2><?php echo $is_en ? 'ISO-certified Production Facilities' : 'Cơ sở sản xuất được chứng nhận ISO'; ?></h2>
            <i></i>
        </div>
        <div class="pt-Other">
            <div class="pt-other">
                <div class="pt-others">
                    <img src="<?php echo esc_url($img_base . 'workshop-a.jpg'); ?>" alt="hanin printer factory workshop" loading="lazy">
                </div>
                <div class="pt-others">
                    <img src="<?php echo esc_url($img_base . 'workshop-b.jpg'); ?>" alt="hanin printer factory workshop" loading="lazy">
                </div>
                <div class="pt-others">
                    <img src="<?php echo esc_url($img_base . 'workshop-d.jpg'); ?>" alt="hanin printer factory workshop" loading="lazy">
                </div>
            </div>
        </div>
    </div>

    <div class="Applications">
        <div class="title-1">
            <h2><?php echo $is_en ? 'Rigorous Quality Control Procedure' : 'Quy trình kiểm soát chất lượng nghiêm ngặt'; ?></h2>
            <i></i>
        </div>
        <div class="applications">
            <div class="Applications-T">
                <div class="Applications-TXT">
                    <p><?php echo $is_en
                        ? 'Incoming raw materials are subjected to a quality inspection upon arrival. If they pass the inspection, they are stored in the warehouse.'
                        : 'Nguyên liệu thô vào nhà máy phải được kiểm tra chất lượng khi đến nơi. Nếu được kiểm tra, chúng sẽ được lưu trữ trong kho.'; ?></p>
                    <p><?php echo $is_en
                        ? 'During the manufacturing process, IPQC personnel inspect every machine on the production line to ensure they meet quality standards.'
                        : 'Trong quá trình sản xuất, nhân viên IPQC kiểm tra từng máy trên dây chuyền sản xuất để đảm bảo chúng đáp ứng các tiêu chuẩn chất lượng.'; ?></p>
                    <p><?php echo $is_en
                        ? 'After manufacturing is complete, printers undergo a final quality control check. Once products pass the OQC, they are stored in the warehouse for distribution.'
                        : 'Sau khi sản xuất, máy in thực hiện kiểm tra QC cuối cùng. Khi sản phẩm đi qua OQC, chúng được lưu trữ trong kho để phân phối.'; ?></p>
                </div>
            </div>
            <div class="applications-img">
                <img src="<?php echo esc_url($img_base . 'qc-procedure.jpg'); ?>" alt="Rigorous Quality Control Procedure" loading="lazy">
            </div>
        </div>
    </div>

    <div class="pt-Others">
        <div class="title-1">
            <h2><?php echo $is_en ? 'Product Lifespan Test' : 'Kiểm tra tuổi thọ sản phẩm'; ?></h2>
            <i></i>
            <div class="short-about">
                <p><?php echo $is_en
                    ? 'The printer cutter undergoes continuous paper cutting tests at a frequency of once per second in extreme environments, with a lifespan of up to 2 million cuts, ensuring long-term reliability.'
                    : 'Máy cắt giấy máy in thực hiện kiểm tra cắt giấy liên tục với tần số mỗi giây trong môi trường khắc nghiệt và có tuổi thọ lên đến 2 triệu lần, đảm bảo độ tin cậy lâu dài.'; ?></p>
            </div>
        </div>
        <div class="pt-Other">
            <div class="pt-other">
                <div class="pt-others">
                    <img src="<?php echo esc_url($img_base . 'test-1.jpg'); ?>" alt="hanin printer factory workshop" loading="lazy">
                </div>
                <div class="pt-others">
                    <img src="<?php echo esc_url($img_base . 'test-4.jpg'); ?>" alt="hanin printer factory workshop" loading="lazy">
                </div>
                <div class="pt-others">
                    <img src="<?php echo esc_url($img_base . 'test-2.jpg'); ?>" alt="hanin printer factory workshop" loading="lazy">
                </div>
            </div>
        </div>
    </div>

    <div class="pt-Others">
        <div class="title-1">
            <h2>Certification</h2>
            <i></i>
        </div>
        <div class="pt-Other">
            <div class="pt-other">
                <div class="pt-others-1">
                    <img src="<?php echo esc_url($img_base . 'cert-ce.jpg'); ?>" alt="CE certificate" loading="lazy">
                </div>
                <div class="pt-others-1">
                    <img src="<?php echo esc_url($img_base . 'cert-ce.jpg'); ?>" alt="CE certificate" loading="lazy">
                </div>
                <div class="pt-others-1">
                    <img src="<?php echo esc_url($img_base . 'cert-fcc.jpg'); ?>" alt="FCC certificate" loading="lazy">
                </div>
                <div class="pt-others-1">
                    <img src="<?php echo esc_url($img_base . 'cert-ukca.png'); ?>" alt="UKCA certificate" loading="lazy">
                </div>
            </div>
        </div>
    </div>
    <br>

    <div class="title-Product">
        <h2><?php echo $is_en ? 'Thermal Printer Mechanism Encyclopedia' : 'Bách khoa toàn thư về máy in nhiệt'; ?></h2>
        <i></i>
    </div>
    <div class="faq" style="padding: 30px 0 50px;">
        <div class="FAQ-QA">
            <div class="faq-section">
                <div class="faq-title" onclick="hprtToggleMechFaq(this)">
                    <span><?php echo $is_en ? '1. What is a Thermal Printer Mechanism?' : '1. Máy in nhiệt là gì?'; ?></span>
                    <i class="fa"></i>
                </div>
                <div class="faq-content">
                    <p><?php echo $is_en
                        ? 'The thermal printer mechanism is the core component inside the thermal printer, excluding the control board, casing, and control panel. It is responsible for converting digital signals into physical print output.'
                        : 'Cơ chế máy in nhiệt là thành phần cốt lõi bên trong máy in nhiệt và không bao gồm bảng điều khiển, vỏ và bảng điều khiển. Nó chịu trách nhiệm chuyển đổi tín hiệu kỹ thuật số thành đầu ra in vật lý.'; ?></p>
                </div>
            </div>

            <div class="faq-section">
                <div class="faq-title" onclick="hprtToggleMechFaq(this)">
                    <span><?php echo $is_en ? '2. Classification of Thermal Printer Mechanisms?' : '2. Phân loại cơ chế máy in nhiệt?'; ?></span>
                    <i class="fa"></i>
                </div>
                <div class="faq-content">
                    <p><?php echo $is_en
                        ? 'Based on print width, thermal printer mechanisms can be classified into 1-inch, 2-inch, 3-inch, 4-inch, 5-inch, 6-inch, and 8-inch mechanism.'
                        : 'Theo chiều rộng in, cơ chế máy in nhiệt có thể được chia thành cơ chế 1 inch, 2 inch, 3 inch, 4 inch, 5 inch, 6 inch và 8 inch.'; ?></p>
                    <p><?php echo $is_en
                        ? 'Based on working voltage, thermal printer mechanisms can be classified into 2.7V-7.2V, 4.2V-8.5V, 12V±10%, and 24V±10% thermal printing.'
                        : 'Theo điện áp làm việc, cơ chế máy in nhiệt có thể được chia thành 2.7V-7.2V, 4.2V-8.5V, 12V ± 10% và 24V ± 10% in nhiệt.'; ?></p>
                    <p><?php echo $is_en
                        ? 'Based on printing function, they can be divided into receipt printer mechanism and label printer mechanism.'
                        : 'Theo chức năng in, nó có thể được chia thành cơ chế máy in hóa đơn và cơ chế máy in nhãn.'; ?></p>
                    <p>Based on whether they have a cutter, they can be divided into Auto-cutter or non-cutter printer mechanisms.</p>
                    <p><?php echo $is_en
                        ? 'Based on paper-loading structure, they can be divided into easy-load paper mechanisms and non-easy-load mechanisms.'
                        : 'Theo cấu trúc nạp giấy, nó có thể được chia thành cơ chế nạp giấy dễ dàng và cơ chế nạp giấy không dễ dàng.'; ?></p>
                </div>
            </div>

            <div class="faq-section">
                <div class="faq-title" onclick="hprtToggleMechFaq(this)">
                    <span><?php echo $is_en ? '3. What is a Thermal Print Head(TPH)?' : '3. Head in nhiệt (TPH) là gì?'; ?></span>
                    <i class="fa"></i>
                </div>
                <div class="faq-content">
                    <p><?php echo $is_en
                        ? 'The thermal print head is the core component of the thermal printer mechanism. The print quality is primarily related to the print head.'
                        : 'Đầu in nhiệt là thành phần cốt lõi của cơ chế máy in nhiệt. Chất lượng in chủ yếu liên quan đến đầu in.'; ?></p>
                    <p><?php echo $is_en
                        ? 'The print head is composed of a ceramic substrate, PCB, and heating elements.'
                        : 'Đầu in bao gồm chất nền gốm, PCB và các yếu tố làm nóng.'; ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Dynamic Inquiry Form -->
    <section id="inquiry-form" class="hprt-mech-inquiry">
        <h2><?php echo $is_en ? 'Send an Inquiry Now' : 'Gửi yêu cầu ngay'; ?></h2>
        <p class="hprt-mech-inquiry-sub"><?php echo $is_en
            ? 'Leave your project requirements and our Vietnam engineering team will respond promptly.'
            : 'Vui lòng để lại thông tin yêu cầu, đội ngũ kỹ thuật HPRT Việt Nam sẽ liên hệ hỗ trợ sớm nhất.'; ?></p>

        <form class="hprt-ajax-quote-form" method="post">
            <input type="hidden" name="action" value="hprt_submit_quote">
            <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">
            <input type="hidden" name="topic" value="<?php echo esc_attr($is_en ? 'Thermal Printer Mechanism Inquiry' : 'Yêu cầu tư vấn Cơ chế máy in'); ?>">

            <div class="hprt-quote-grid">
                <div class="hprt-quote-field">
                    <label for="mech-fullname"><?php echo $is_en ? 'Full Name *' : 'Họ và tên *'; ?></label>
                    <input id="mech-fullname" type="text" name="full_name" required placeholder="<?php echo esc_attr($is_en ? 'Enter your name' : 'Nhập họ và tên'); ?>">
                </div>

                <div class="hprt-quote-field">
                    <label for="mech-phone"><?php echo $is_en ? 'Phone Number *' : 'Số điện thoại *'; ?></label>
                    <input id="mech-phone" type="tel" name="phone" required placeholder="<?php echo esc_attr($is_en ? 'Enter phone number' : 'Nhập số điện thoại'); ?>">
                </div>

                <div class="hprt-quote-field">
                    <label for="mech-email">Email *</label>
                    <input id="mech-email" type="email" name="email" required placeholder="<?php echo esc_attr($is_en ? 'Enter email address' : 'Nhập địa chỉ email'); ?>">
                </div>

                <div class="hprt-quote-field">
                    <label for="mech-company"><?php echo $is_en ? 'Company Name' : 'Tên công ty'; ?></label>
                    <input id="mech-company" type="text" name="company" placeholder="<?php echo esc_attr($is_en ? 'Optional' : 'Không bắt buộc'); ?>">
                </div>

                <div class="hprt-quote-field full">
                    <label for="mech-branch"><?php echo $is_en ? 'Support Branch *' : 'Chi nhánh tiếp nhận *'; ?></label>
                    <select id="mech-branch" name="branch" required>
                        <?php if (function_exists('hprt_vn_render_branch_options')) { hprt_vn_render_branch_options(true); } ?>
                    </select>
                </div>

                <div class="hprt-quote-field full">
                    <label for="mech-message"><?php echo $is_en ? 'Message / Requirements *' : 'Nội dung yêu cầu *'; ?></label>
                    <textarea id="mech-message" name="message" rows="4" required placeholder="<?php echo esc_attr($is_en ? 'Enter your requirements...' : 'Nhập nội dung yêu cầu của bạn...'); ?>"></textarea>
                </div>

                <div class="hprt-quote-field full" style="align-items: center; margin-top: 6px;">
                    <button type="submit"><?php echo $is_en ? 'Submit' : 'Gửi yêu cầu'; ?></button>
                </div>
            </div>

            <div class="hprt-ajax-feedback" style="margin-top: 14px; text-align: center;"></div>
        </form>
    </section>

</main>

<script>
function hprtToggleMechFaq(el) {
    var content = el.nextElementSibling;
    if (!content) return;
    var isOpen = content.style.display === 'block';
    content.style.display = isOpen ? 'none' : 'block';
    el.classList.toggle('open', !isOpen);
}
</script>

<?php get_footer(); ?>
