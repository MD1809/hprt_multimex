<?php
/**
 * Portable Photo Printer Landing Page Template
 * Bilingual (Vietnamese + English) matching https://www.hprt.com/Product/photo-printers/
 */
if (!defined('ABSPATH')) {
    exit;
}

$is_en = (hprt_lang() === 'en');
$img_base = get_template_directory_uri() . '/assets/images/portable-photo-printer/';
$contact_url = hprt_url('/lien-he/');

/**
 * Resolve product detail permalink by model code in current language.
 */
if (!function_exists('hprt_pp_product_url')) {
    function hprt_pp_product_url(string $model, string $fallback): string {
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

$fallback_cat = hprt_url('/dien-tu-tieu-dung/') . '#photo-printers';
$url_mt53    = hprt_pp_product_url('MT53', $fallback_cat);
$url_cp2100  = hprt_pp_product_url('CP2100', $fallback_cat);
$url_z1      = hprt_pp_product_url('Z1', $fallback_cat);
$url_cp4000l = hprt_pp_product_url('CP4000L', $fallback_cat);
$url_cp4100  = hprt_pp_product_url('CP4100', $fallback_cat);
$url_cp4000  = hprt_pp_product_url('CP4000', $fallback_cat);

get_header();
?>
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/portable-photo-printer.css?v=1.1'); ?>">

<main class="hprt-portable-photo-page">

    <!-- 1. Banner -->
    <section class="banner">
        <img src="<?php echo esc_url($img_base . 'photo-printer-banner.jpg'); ?>" alt="Photo Printer" class="banner-p">
        <img src="<?php echo esc_url($img_base . 'photo-printer-banner-m.jpg'); ?>" alt="Photo Printer" class="banner-m">
        <div class="banner-txt">
            <h1><?php echo $is_en ? 'PHOTO PRINTER' : 'MÁY IN ẢNH DI ĐỘNG'; ?></h1>
            <p><?php echo $is_en ? 'Instant Photo Printing, Anything, Anywhere' : 'In ảnh lấy liền mọi lúc, mọi nơi'; ?></p>
            <div class="banner-contact">
                <a href="#inquiry-form"><?php echo $is_en ? 'Get A Quote' : 'Nhận báo giá'; ?></a>
            </div>
        </div>
    </section>

    <!-- 2. Mini Portable Photo Printer -->
    <section class="chanpinbf-mini" id="PRODUCT">
        <div class="title">
            <h2><?php echo $is_en ? 'Mini Portable Photo Printer, Print on-the-go' : 'Máy in ảnh mini bỏ túi, in mọi lúc mọi nơi'; ?></h2>
            <i></i>
            <p><?php echo $is_en
                ? 'Print colorful pictures from your phone with this range of pocket-sized portable photo printers.'
                : 'In những bức ảnh rực rỡ trực tiếp từ điện thoại với dòng máy in ảnh di động kích thước bỏ túi.'; ?></p>
        </div>
        <ul class="mini-3">
            <li>
                <img src="<?php echo esc_url($img_base . 'MT53-1.png'); ?>" alt="MT53">
                <div class="text">
                    <h3>MT53</h3>
                    <h3 class="sub-spec"><?php echo $is_en ? 'Pocket photo printer' : 'Máy in ảnh bỏ túi'; ?></h3>
                    <h3 class="sub-spec">Zink | Bluetooth</h3>
                    <h3 class="sub-spec">20 x 84.3 x 118 mm</h3>
                </div>
                <div class="list">
                    <p><?php echo $is_en ? 'Inkless photo printer. No cartridge is needed.' : 'Máy in ảnh không mực (ZINK), không cần hộp mực.'; ?></p>
                    <p><?php echo $is_en ? 'Bluetooth photo printer for wireless printing.' : 'Kết nối Bluetooth in ảnh không dây tiện lợi.'; ?></p>
                    <p><?php echo $is_en ? 'Free photo edit App.' : 'Ứng dụng chỉnh sửa ảnh miễn phí đi kèm.'; ?></p>
                </div>
                <div class="center-learn">
                    <a href="<?php echo esc_url($url_mt53); ?>"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </li>
            <li>
                <img src="<?php echo esc_url($img_base . 'CP2100-1.png'); ?>" alt="CP2100">
                <div class="text">
                    <h3>CP2100</h3>
                    <h3 class="sub-spec"><?php echo $is_en ? 'Portable photo printer' : 'Máy in ảnh di động'; ?></h3>
                    <h3 class="sub-spec"><?php echo $is_en ? 'Sublimation | Bluetooth' : 'In nhiệt thăng hoa | Bluetooth'; ?></h3>
                    <h3 class="sub-spec">146 x 83 x 34 mm</h3>
                </div>
                <div class="list">
                    <p><?php echo $is_en ? 'High-quality mini photo printer.' : 'Máy in ảnh mini chất lượng sắc nét cao.'; ?></p>
                    <p><?php echo $is_en ? 'Dye-sublimation printing that will last up to 100 years when stored in an album.' : 'Công nghệ in nhiệt thăng hoa giúp ảnh bền màu tới 100 năm khi lưu giữ trong album.'; ?></p>
                </div>
                <div class="center-learn">
                    <a href="<?php echo esc_url($url_cp2100); ?>"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </li>
            <li>
                <img src="<?php echo esc_url($img_base . 'z1.png'); ?>" alt="Z1">
                <div class="text">
                    <h3>Z1</h3>
                    <h3 class="sub-spec"><?php echo $is_en ? 'Instant print camera' : 'Máy ảnh chụp lấy liền'; ?></h3>
                    <h3 class="sub-spec">Zink | Bluetooth</h3>
                    <h3 class="sub-spec">121 x 79.5 x 32.8 mm</h3>
                </div>
                <div class="list">
                    <p><?php echo $is_en ? 'Capture and print two-in-one.' : 'Tích hợp 2 trong 1: Chụp ảnh và in lấy liền.'; ?></p>
                    <p><?php echo $is_en ? 'This camera printer is an ideal companion for capturing and printing breathtaking photos while traveling.' : 'Người bạn đồng hành lý tưởng để ghi lại và in ngay những khoảnh khắc tuyệt đẹp khi du lịch.'; ?></p>
                </div>
                <div class="center-learn">
                    <a href="<?php echo esc_url($url_z1); ?>"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </li>
        </ul>
    </section>

    <!-- 3. Compact Photo Printer -->
    <section class="chanpinbf-comp">
        <div class="title">
            <h2><?php echo $is_en ? 'Compact Photo Printer, High-quality Printing' : 'Máy in ảnh nhỏ gọn, chất lượng in vượt trội'; ?></h2>
            <i></i>
            <p><?php echo $is_en
                ? 'Dye sublimation for vibrant, and long-lasting photo printing. High-quality home photo printer.'
                : 'Công nghệ in nhiệt thăng hoa cho màu sắc sống động và bền lâu. Giải pháp máy in ảnh gia đình chất lượng cao.'; ?></p>
        </div>
        <ul class="compact-2">
            <li>
                <img src="<?php echo esc_url($img_base . 'CP4000L-1.png'); ?>" alt="CP4000L">
                <div class="text">
                    <h3>CP4000L</h3>
                    <h3 class="sub-spec"><?php echo $is_en ? 'Small Photo Printer' : 'Máy in ảnh cỡ nhỏ'; ?></h3>
                    <h3 class="sub-spec"><?php echo $is_en ? 'Sublimation | WIFI, USB' : 'In nhiệt thăng hoa | Wi-Fi, USB'; ?></h3>
                    <h3 class="sub-spec">180 x 126 x 65 mm</h3>
                </div>
                <div class="list">
                    <p><?php echo $is_en ? 'Easy-to-use dye sublimation photo printer for home or mobile printing.' : 'Máy in ảnh nhiệt thăng hoa dễ sử dụng cho gia đình hoặc in từ thiết bị di động.'; ?></p>
                </div>
                <div class="center-learn">
                    <a href="<?php echo esc_url($url_cp4000l); ?>"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </li>
            <li>
                <img src="<?php echo esc_url($img_base . 'CP4100-1.png'); ?>" alt="CP4100">
                <div class="text">
                    <h3>CP4100</h3>
                    <h3 class="sub-spec"><?php echo $is_en ? 'Mobile Photo Printer' : 'Máy in ảnh di động 4x6'; ?></h3>
                    <h3 class="sub-spec"><?php echo $is_en ? 'Sublimation | WIFI' : 'In nhiệt thăng hoa | Wi-Fi'; ?></h3>
                    <h3 class="sub-spec">200 x 130 x 75 mm</h3>
                </div>
                <div class="list">
                    <p><?php echo $is_en ? 'Phone photo printer for wireless photo printing. AR video printing.' : 'Máy in ảnh từ điện thoại qua Wi-Fi không dây, hỗ trợ in ảnh AR sống động.'; ?></p>
                </div>
                <div class="center-learn">
                    <a href="<?php echo esc_url($url_cp4100); ?>"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </li>
            <li>
                <img src="<?php echo esc_url($img_base . 'CP4000-1.png'); ?>" alt="CP4000">
                <div class="text">
                    <h3>CP4000</h3>
                    <h3 class="sub-spec"><?php echo $is_en ? 'Compact Photo Printer' : 'Máy in ảnh gia đình chuyên nghiệp'; ?></h3>
                    <h3 class="sub-spec"><?php echo $is_en ? 'Sublimation | WIFI, USB' : 'In nhiệt thăng hoa | Wi-Fi, USB'; ?></h3>
                    <h3 class="sub-spec">185 x 65 x 140 mm</h3>
                </div>
                <div class="list">
                    <p><?php echo $is_en
                        ? 'Professional quality photo printing. Prints 4x6" photos and id photos. Support WIFI connection. LCD display to preview before printing.'
                        : 'Chất lượng in chuyên nghiệp, hỗ trợ khổ 4x6" và ảnh thẻ. Kết nối Wi-Fi kèm màn hình LCD xem trước khi in.'; ?></p>
                </div>
                <div class="center-learn">
                    <a href="<?php echo esc_url($url_cp4000); ?>"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></a>
                </div>
            </li>
        </ul>
    </section>

    <!-- 4. Which is The Best Photo Printer? -->
    <section class="application">
        <div class="title">
            <h2><?php echo $is_en ? 'Which is The Best Photo Printer?' : 'Máy in ảnh nào phù hợp nhất với bạn?'; ?></h2>
            <i></i>
        </div>
        <ul class="application-6">
            <li>
                <img src="<?php echo esc_url($img_base . 'MT53-2.jpg'); ?>" alt="MT53">
                <div class="text"><h3>MT53</h3></div>
                <div class="list">
                    <p><?php echo $is_en
                        ? 'Best instant photo printer for on-the-go printing, social events, trips and photo sticker printer. This pocket printer uses ZINK inkless printing technology.'
                        : 'Lựa chọn tối ưu cho in ảnh tức thì khi di chuyển, dã ngoại, sự kiện và in ảnh sticker nhờ công nghệ không mực ZINK siêu gọn nhẹ.'; ?></p>
                </div>
            </li>
            <li>
                <img src="<?php echo esc_url($img_base . 'CP2100-2.jpg'); ?>" alt="CP2100">
                <div class="text"><h3>CP2100</h3></div>
                <div class="list">
                    <p><?php echo $is_en
                        ? 'Best portable photo printer that produces high-quality photo. This mobile picture printer uses dye-sublimation printing technology, which is known for producing photos with great color accuracy and longevity.'
                        : 'Máy in ảnh di động cho độ chính xác màu sắc vượt trội và độ bền ảnh lâu dài nhờ công nghệ in nhiệt thăng hoa cao cấp.'; ?></p>
                </div>
            </li>
            <li>
                <img src="<?php echo esc_url($img_base . 'Z1-2.jpg'); ?>" alt="Z1">
                <div class="text"><h3>Z1</h3></div>
                <div class="list">
                    <p><?php echo $is_en
                        ? "Best instant print camera perfect for travelers, vloggers, or anyone who wants to capture and print memories on the spot. It's a camera and printer two-in-one, making it convenient to take pictures and print them instantly wherever you are."
                        : 'Máy ảnh chụp lấy liền 2 trong 1 hoàn hảo cho người thích du lịch, vlog hoặc muốn chụp và in ảnh kỷ niệm ngay tại chỗ.'; ?></p>
                </div>
            </li>
            <li>
                <img src="<?php echo esc_url($img_base . 'CP4000-2.jpg'); ?>" alt="CP4000">
                <div class="text"><h3>CP4000</h3></div>
                <div class="list">
                    <p><?php echo $is_en
                        ? 'The CP4000 surpasses expectations as it serves as the best home photo printer while also meeting the needs of professional photographers and small businesses. It prints 4x6" photos, ID photos, and more. It has an LCD display for previewing prints, unlike the CP4000L model.'
                        : 'Đáp ứng tốt cả nhu cầu gia đình lẫn nhiếp ảnh gia và cửa hàng nhỏ. In ảnh 4x6", ảnh thẻ và trang bị màn hình LCD xem trước tiện lợi.'; ?></p>
                </div>
            </li>
            <li>
                <img src="<?php echo esc_url($img_base . 'CP4000L-2.jpg'); ?>" alt="CP4000L">
                <div class="text"><h3>CP4000L</h3></div>
                <div class="list">
                    <p><?php echo $is_en
                        ? 'Best instant photo print for someone who needs an easy-to-use and professional home printer. Its small size and one-button design make it perfect for personal projects, crafting, scrapbooking, or any other hobbies involving photos.'
                        : 'Máy in ảnh gia đình dễ sử dụng với thiết kế tối giản một nút bấm, lý tưởng cho dự án cá nhân, làm đồ thủ công và lưu giữ scrapbook.'; ?></p>
                </div>
            </li>
            <li>
                <img src="<?php echo esc_url($img_base . 'CP4100-2.jpg'); ?>" alt="CP4100">
                <div class="text"><h3>CP4100</h3></div>
                <div class="list">
                    <p><?php echo $is_en
                        ? 'Best portable 4x6 photo printer. Perfect for personal snapshots, ID photo printing, creating personalized photo albums, daily journals, photo walls, and more.'
                        : 'Máy in ảnh 4x6 di động lý tưởng để in ảnh lưu niệm cá nhân, ảnh thẻ, nhật ký ảnh, album gia đình và trang trí góc làm việc.'; ?></p>
                </div>
            </li>
        </ul>
    </section>

    <!-- 5. Videos -->
    <section>
        <div class="title">
            <h2><?php echo $is_en ? 'Hanin Photo Printers Videos' : 'Video giới thiệu máy in ảnh HPRT'; ?></h2>
            <i></i>
        </div>
        <div class="video">
            <div class="video-left">
                <iframe src="https://www.youtube.com/embed/LVgIO4B00Qc" title="HPRT Photo Printer Video 1" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
            </div>
            <div class="video-right">
                <iframe src="https://www.youtube.com/embed/bZiIejgqW68" title="HPRT Photo Printer Video 2" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                <iframe src="https://www.youtube.com/embed/KSg0q-26iOM" title="HPRT Photo Printer Video 3" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
            </div>
        </div>
    </section>

    <!-- 6. OEM/ODM Service -->
    <section class="Center-2O" id="SERVICE">
        <div class="title">
            <h2><?php echo $is_en ? 'OEM/ODM Service' : 'Dịch vụ OEM/ODM'; ?></h2>
            <i></i>
        </div>
        <div class="center-2">
            <div class="center-left">
                <div class="title-2O">
                    <h3><?php echo $is_en ? 'Photo Printer OEM/ODM/Wholesale' : 'Gia công OEM/ODM & Phân phối sỉ máy in ảnh'; ?></h3>
                </div>
                <div class="text-2O">
                    <p><?php echo $is_en ? 'Need to custom photo printer with your logo?' : 'Bạn cần tùy biến máy in ảnh mang thương hiệu & logo riêng?'; ?></p>
                    <p><?php echo $is_en ? 'Contact us today!' : 'Hãy liên hệ ngay với chúng tôi!'; ?></p>
                </div>
                <div class="center-learn">
                    <a href="<?php echo esc_url(hprt_url('/dich-vu-oem-odm/')); ?>"><?php echo $is_en ? 'Learn More' : 'Tìm hiểu thêm'; ?></a>
                </div>
            </div>
            <div class="center-right">
                <img src="<?php echo esc_url($img_base . 'ODM&OEM.jpg'); ?>" alt="OEM ODM Photo Printer">
            </div>
        </div>
    </section>

    <!-- 7. FAQ -->
    <section class="faq" id="ABOUT">
        <div class="title">
            <h2><?php echo $is_en ? 'FAQ' : 'Câu hỏi thường gặp (FAQ)'; ?></h2>
            <i></i>
        </div>
        <div class="FAQ-QA">
            <?php
            $faq_groups = $is_en ? [
                [
                    'title' => 'Sublimation Photo Printer FAQ',
                    'items' => [
                        ['q' => 'What is a sublimation photo printer and how does it work?', 'a' => 'Sublimation photo printer or thermal dye sublimation photo printer, is a type of printer that uses heat to transfer dye onto photo paper, resulting in high-quality, long-lasting prints. It works by using heat to transfer the pigments from the ribbon onto the photo paper.'],
                        ['q' => 'What are the advantages of using sublimation photo printer?', 'a' => 'Thermal sublimation printing offers precise temperature control, enabling it to achieve 256 levels of grayscale and seamless color blending. Unlike inkjet printers, it avoids ink droplet diffusion issues, resulting in an impressively high actual resolution. A color thermal sublimation print at 300×300 dpi matches the quality of a color inkjet print at 4800×4800 dpi.'],
                        ['q' => 'What types of paper can be used with a sublimation photo printer?', 'a' => 'You can use a variety of paper sizes and types, including glossy, matte, and sticker paper.'],
                        ['q' => 'How long do prints from a sublimation photo printer last?', 'a' => 'Prints from a thermal dye sublimation photo printer can last up to 100 years, depending on the quality of the paper used and the conditions in which the prints are stored.'],
                        ['q' => 'How much do sublimation photo printers cost?', 'a' => 'The cost can vary depending on the model and features, but they typically range from $100 to $500.'],
                        ['q' => 'How do I maintain my sublimation photo printer?', 'a' => 'Regularly clean the print head and replace the ink ribbon and paper as needed. It is also important to store the printer and paper in a cool, dry place to prevent damage or degradation.'],
                    ],
                ],
                [
                    'title' => 'Zink Photo Printer FAQ',
                    'items' => [
                        ['q' => 'What is a Zink printer and how does it work?', 'a' => 'ZINK printer uses Zink (Zero Ink) technology to produce prints without the need for ink cartridges or ribbons. A Zink photo printer works by using special paper that contains embedded dye crystals. When the paper is heated, the crystals melt and create the desired image.'],
                        ['q' => 'What are the advantages of using a Zink photo printer?', 'a' => 'The advantages include the convenience of not needing ink cartridges or ribbons, the ability to print photos on the go, and the ability to print photos directly from a mobile device.'],
                        ['q' => 'What types of paper can be used with a Zink photo printer?', 'a' => 'A Zink photo printer is designed to work with Zink paper, which is a specific type of paper that is compatible with Zink (Zero Ink) printing technology.'],
                        ['q' => 'How long do prints from a Zink photo printer last?', 'a' => 'Prints from a Zink printer are typically fade-resistant and water-resistant, but the longevity of the prints can vary depending on the conditions in which they are stored.'],
                        ['q' => 'How fast can a Zink photo printer print?', 'a' => 'It can vary depending on the model, but most can print a 2x3 inch photo in less than a minute.'],
                        ['q' => 'Can Zink printers print from mobile devices?', 'a' => 'Yes, many Zink printers have built-in Wi-Fi or Bluetooth connectivity, allowing for easy printing from mobile devices.'],
                        ['q' => 'How much do Zink photo printers cost?', 'a' => 'It can vary depending on the model and features, but they typically range from $50 to $200.'],
                        ['q' => 'How do I maintain my Zink photo printer?', 'a' => 'Keep it clean and free from dust and debris. Store the paper in a cool, dry place to prevent damage or degradation.'],
                    ],
                ],
                [
                    'title' => 'Portable Photo Printer FAQ',
                    'items' => [
                        ['q' => 'What is a portable photo printer?', 'a' => 'A portable photo printer is a compact device that allows you to print photos directly from your mobile phone or camera while on the go. It is designed to be lightweight and easy to carry.'],
                        ['q' => 'How does a portable photo printer work?', 'a' => 'Portable photo printers typically use ZINK (Zero Ink) or thermal dye sublimation printing technologies. Both technologies offer convenient and ink-free printing options for portable photo printers.'],
                        ['q' => 'Can I print photos wirelessly with a portable photo printer?', 'a' => 'Yes, most portable photo printers support wireless connectivity, such as Bluetooth or Wi-Fi. This enables you to wirelessly send photos from your smartphone or tablet to the printer.'],
                        ['q' => 'What paper size can a portable photo printer handle?', 'a' => 'Portable photo printers are designed to print on various paper sizes, typically ranging from 2x3 inches to 4x6 inches, depending on the specific model.'],
                        ['q' => 'Are the prints from portable photo printers of good quality?', 'a' => 'Yes, portable photo printers are capable of producing high-quality prints with vibrant colors and sharp details when used with compatible photo paper.'],
                        ['q' => 'Can I edit my photos before printing with a portable photo printer?', 'a' => 'Yes, many portable photo printers are compatible with mobile apps that allow you to edit your photos with filters, frames, text overlays, and basic editing tools before printing.'],
                        ['q' => 'Are portable photo printers compatible with all devices?', 'a' => 'Portable photo printers are designed to be compatible with Android and iOS phones, tablets, and digital cameras.'],
                    ],
                ],
                [
                    'title' => 'Compact Photo Printer FAQ',
                    'items' => [
                        ['q' => 'What sizes of paper can a compact photo printer handle?', 'a' => 'Compact photo printers typically support various paper sizes, such as 4x6 inches, 5x7 inches, and even smaller sizes like 2x3 inches, depending on the printer model.'],
                        ['q' => 'Are compact photo printers compatible with specific photo paper brands?', 'a' => 'Compact photo printers are generally compatible with specific photo paper brands recommended by the manufacturer to achieve the best print quality and ensure proper printer operation.'],
                        ['q' => 'How long do the prints from a compact photo printer last?', 'a' => 'Under optimal conditions, prints from a dye-sublimation compact photo printer can last for several years without significant fading or degradation.'],
                        ['q' => 'Are compact photo printers compatible with both Windows and Mac operating systems?', 'a' => 'Yes, most compact photo printers are designed to be compatible with both Windows and Mac operating systems.'],
                    ],
                ],
            ] : [
                [
                    'title' => 'Câu hỏi về Máy in ảnh nhiệt thăng hoa (Sublimation)',
                    'items' => [
                        ['q' => 'Máy in ảnh nhiệt thăng hoa là gì và hoạt động như thế nào?', 'a' => 'Máy in ảnh nhiệt thăng hoa sử dụng nhiệt để chuyển lớp mực từ ruy-băng lên giấy ảnh chuyên dụng, tạo ra bản in sắc nét, chuyển sắc mượt mà và bền màu lâu dài.'],
                        ['q' => 'Ưu điểm của công nghệ in nhiệt thăng hoa là gì?', 'a' => 'Công nghệ này kiểm soát nhiệt độ chính xác với 256 mức thang độ xám, tránh hiện tượng nhòe giọt mực như máy in phun, cho chất lượng ảnh 300×300 dpi tương đương độ mịn của máy in phun 4800×4800 dpi.'],
                        ['q' => 'Có thể dùng những loại giấy nào cho máy in ảnh thăng hoa?', 'a' => 'Bạn có thể sử dụng nhiều loại giấy ảnh chính hãng như giấy bóng (glossy), giấy mờ (matte) hoặc giấy decal dán ảnh theo từng kích thước máy hỗ trợ.'],
                        ['q' => 'Ảnh in từ máy thăng hoa giữ màu được bao lâu?', 'a' => 'Bản in có lớp phủ bảo vệ giúp giữ màu lên tới 100 năm khi được bảo quản đúng cách trong album ảnh.'],
                    ],
                ],
                [
                    'title' => 'Câu hỏi về Máy in ảnh không mực ZINK',
                    'items' => [
                        ['q' => 'Máy in ảnh ZINK là gì và hoạt động ra sao?', 'a' => 'ZINK (Zero Ink) là công nghệ in không dùng hộp mực hay ruy-băng. Giấy ảnh ZINK chứa sẵn các tinh thể màu bên trong; khi đầu in gia nhiệt, các tinh thể này kích hoạt để tạo thành bức ảnh hoàn chỉnh.'],
                        ['q' => 'Ưu điểm của máy in ảnh ZINK là gì?', 'a' => 'Siêu nhỏ gọn bỏ túi, không cần thay hộp mực, dễ dàng mang theo du lịch và in ảnh trực tiếp từ điện thoại qua Bluetooth.'],
                        ['q' => 'Ảnh in ZINK có chống nước và phai màu không?', 'a' => 'Giấy ảnh ZINK có khả năng chống nước nhẹ, chống nhòe và chống rách, rất phù hợp để dán sổ tay hoặc làm quà lưu niệm.'],
                    ],
                ],
                [
                    'title' => 'Câu hỏi về Máy in ảnh di động (Portable Photo Printer)',
                    'items' => [
                        ['q' => 'Máy in ảnh di động có thể in không dây từ điện thoại không?', 'a' => 'Có, hầu hết các dòng máy in ảnh di động HPRT hỗ trợ kết nối không dây Bluetooth hoặc Wi-Fi để in trực tiếp từ smartphone Android/iOS.'],
                        ['q' => 'Máy in ảnh di động hỗ trợ khổ giấy nào?', 'a' => 'Tùy dòng máy, kích thước giấy phổ biến từ 2x3 inch (MT53, CP2100, Z1) đến 4x6 inch (CP4000, CP4000L, CP4100).'],
                        ['q' => 'Có thể chỉnh sửa ảnh trước khi in không?', 'a' => 'Có, ứng dụng di động đi kèm của HPRT cung cấp đầy đủ bộ lọc màu, khung ảnh, chữ trang trí và công cụ cắt ghép ảnh thẻ trước khi in.'],
                    ],
                ],
                [
                    'title' => 'Câu hỏi về Máy in ảnh nhỏ gọn (Compact Photo Printer)',
                    'items' => [
                        ['q' => 'Máy in ảnh nhỏ gọn hỗ trợ hệ điều hành nào?', 'a' => 'Các dòng máy như CP4000/CP4000L/CP4100 hỗ trợ kết nối điện thoại iOS/Android và tương thích cả máy tính Windows/Mac qua cổng USB hoặc Wi-Fi.'],
                        ['q' => 'Nên sử dụng loại giấy ảnh nào để đạt chất lượng tốt nhất?', 'a' => 'Khuyên dùng combo giấy ảnh và ruy-băng mực chính hãng HPRT để đảm bảo màu sắc chuẩn xác, lớp cán màng bảo vệ bền đẹp và bảo vệ đầu in.'],
                    ],
                ],
            ];
            foreach ($faq_groups as $g_idx => $group) :
                $cid = 'hprt-pp-faq-' . ($g_idx + 1);
            ?>
            <div class="faq-section">
                <div class="faq-title" onclick="hprtTogglePpFaq('<?php echo esc_attr($cid); ?>', this)">
                    <span><?php echo esc_html($group['title']); ?></span>
                    <span class="faq-icon" aria-hidden="true">+</span>
                </div>
                <div class="faq-content" id="<?php echo esc_attr($cid); ?>">
                    <ul class="photo-sub">
                        <?php foreach ($group['items'] as $qa) : ?>
                        <li>
                            <div class="title-photo"><h4><?php echo esc_html($qa['q']); ?></h4></div>
                            <div class="text-qa"><p><?php echo esc_html($qa['a']); ?></p></div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 8. Featured Blog Articles (Dynamic from system posts) -->
    <?php
    $blog_query = new WP_Query([
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 4,
        'lang'           => hprt_lang(),
    ]);
    if ($blog_query->have_posts()) :
        $fallback_imgs = [
            $img_base . 'HPRT-Mini-Photo-Printer.jpg',
            $img_base . 'ZINK-Photo-printer.jpg',
            $img_base . 'compact-photo-printer.jpg',
            $img_base . 'OEM-Photo-printer.jpg',
        ];
    ?>
    <section>
        <div class="title">
            <h2><?php echo $is_en ? 'Featured Blog Articles' : 'Bài viết nổi bật'; ?></h2>
            <i></i>
        </div>
        <div class="blog-section">
            <?php $b_idx = 0; while ($blog_query->have_posts()) : $blog_query->the_post();
                $thumb = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
                if (!$thumb) {
                    $thumb = $fallback_imgs[$b_idx % count($fallback_imgs)];
                }
                $b_idx++;
            ?>
            <a href="<?php the_permalink(); ?>" class="blog-post">
                <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>">
                <div class="blog-content">
                    <h3><?php the_title(); ?></h3>
                    <span class="blog-btn"><?php echo $is_en ? 'Learn More' : 'Xem chi tiết'; ?></span>
                </div>
            </a>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- 9. Inquiry Form -->
    <section class="hprt-pb-inquiry" id="inquiry-form">
        <div class="hprt-pb-inquiry-box">
            <h2><?php echo $is_en ? 'Contact form - Get a quote' : 'Gửi yêu cầu tư vấn & báo giá'; ?></h2>
            <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                <input type="hidden" name="action" value="hprt_vn_submit_inquiry">
                <?php wp_nonce_field('hprt_vn_inquiry_nonce', '_wpnonce'); ?>
                <input type="hidden" name="product_interest" value="Portable Photo Printer">
                <div class="hprt-pb-form-row">
                    <label><?php echo $is_en ? 'Branch:' : 'Chi nhánh:'; ?></label>
                    <select name="branch" required>
                        <?php hprt_vn_render_branch_options(true); ?>
                    </select>
                </div>
                <div class="hprt-pb-form-row">
                    <label><?php echo $is_en ? 'Full Name *:' : 'Họ và tên *:'; ?></label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="hprt-pb-form-row">
                    <label><?php echo $is_en ? 'E-mail *:' : 'Email *:'; ?></label>
                    <input type="email" name="email" required>
                </div>
                <div class="hprt-pb-form-row">
                    <label><?php echo $is_en ? 'Company *:' : 'Công ty:'; ?></label>
                    <input type="text" name="company">
                </div>
                <div class="hprt-pb-form-row">
                    <label><?php echo $is_en ? 'Message *:' : 'Nội dung yêu cầu *:'; ?></label>
                    <textarea name="message" required></textarea>
                </div>
                <button type="submit" class="hprt-pb-submit"><?php echo $is_en ? 'Submit' : 'Gửi yêu cầu'; ?></button>
            </form>
        </div>
    </section>

</main>

<script>
function hprtTogglePpFaq(id, titleEl) {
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
