<?php
/**
 * Name Tag Printer Landing Page (Bilingual VI / EN)
 * Matches https://www.hprt.com/Name-Tag-Printer/
 */

get_header();

$is_en = (function_exists('hprt_lang') && hprt_lang() === 'en');
$img_base = get_template_directory_uri() . '/assets/images/name-tag-printer/';
$label_cat_url = hprt_url('/danh-muc/may-in-ma-vach-tem-nhan/');
$oem_url = hprt_url('/dich-vu-oem-odm/');
$contact_url = hprt_url('/lien-he/');

$applications = $is_en ? array(
    array(
        'title' => 'School/University Visitor Pass Printing',
        'img'   => $img_base . 'school.jpg',
        'desc'  => 'Schools and educational institutions often require a secure and efficient method for managing visitors, from parents and guardians to external contractors. Our name badge printer machines streamline the visitor management process by producing high-quality name tags and visitor passes on-demand.',
    ),
    array(
        'title' => 'Corporate Office Visitor Badge/Tag Printing',
        'img'   => $img_base . 'office.jpg',
        'desc'  => 'In corporate environments, visitor management is a key part. Our paper badge printers allow businesses to customize visitor badges with company logos, visitor names, and visit details, reinforcing brand consistency.',
    ),
    array(
        'title' => 'Event Badge Printing',
        'img'   => $img_base . 'conference.jpg',
        'desc'  => "In the events industry, whether it's a conference, trade show, or music festival, efficient badge printing is crucial for managing large crowds and ensuring smooth operations. Our thermal badge printers allow for quick customization of badges, including printing attendee names, company logos, and event-specific details.",
    ),
    array(
        'title' => 'Clinic Client Name Tag Printing',
        'img'   => $img_base . 'clinic.jpg',
        'desc'  => 'In healthcare settings, managing patient and visitor flow is critical. Our name tag printers provide a reliable solution for clinics to efficiently print client name tags, improving patient management and ensuring compliance with health regulations.',
    ),
) : array(
    array(
        'title' => 'In Thẻ Khách Tại Trường Học / Đại Học',
        'img'   => $img_base . 'school.jpg',
        'desc'  => 'Các trường học và cơ sở giáo dục luôn cần phương thức quản lý khách ra vào an toàn và hiệu quả, từ phụ huynh đến nhà thầu bên ngoài. Máy in thẻ tên của chúng tôi tối ưu quy trình tiếp đón bằng cách in nhanh thẻ tên và thẻ khách theo yêu cầu.',
    ),
    array(
        'title' => 'In Thẻ Khách / Thẻ Tên Tại Văn Phòng Doanh Nghiệp',
        'img'   => $img_base . 'office.jpg',
        'desc'  => 'Trong môi trường doanh nghiệp, quản lý khách ra vào là yếu tố then chốt. Máy in thẻ giấy giúp doanh nghiệp tùy biến thẻ khách với logo công ty, họ tên khách và thông tin cuộc hẹn, tăng tính đồng bộ thương hiệu.',
    ),
    array(
        'title' => 'In Thẻ Đeo Sự Kiện & Hội Nghị',
        'img'   => $img_base . 'conference.jpg',
        'desc'  => 'Trong ngành tổ chức sự kiện, hội nghị, triển lãm hay lễ hội, việc in thẻ nhanh chóng giúp kiểm soát lưu lượng khách lớn và vận hành trơn tru. Máy in nhiệt cho phép tùy chỉnh ngay tên khách mời, logo và thông tin sự kiện.',
    ),
    array(
        'title' => 'In Thẻ Tên Khách Hàng Tại Phòng Khám & Bệnh Viện',
        'img'   => $img_base . 'clinic.jpg',
        'desc'  => 'Tại các cơ sở y tế, kiểm soát luồng bệnh nhân và khách thăm rất quan trọng. Máy in thẻ tên cung cấp giải pháp ổn định giúp phòng khám in thẻ nhanh chóng, nâng cao hiệu quả điều phối và tuân thủ quy chuẩn y tế.',
    ),
);

$faqs = $is_en ? array(
    array(
        'q' => '1. Who Needs Visitor Badge ID Printers?',
        'a' => array(
            'Visitor badge ID printer is a vital solution for the following organizations:',
            '● Schools and Educational Institutions',
            '● Corporate Offices',
            '● Hospitals and Healthcare Facilities',
            '● Events and Conferences',
            '● Government Agencies',
            '● Sports Venues and Leisure Facilities',
            '● Construction Sites',
        ),
    ),
    array(
        'q' => '2. Which is the best conference/event badge printer?',
        'a' => array(
            'When selecting the best badge printer machine for conference badges, convention badges, or custom badges, consider print volume, speed, connectivity, and event environment. The iDPRT SP310 and SP320 models cater to different needs:',
            '● For black and white, quick, and economical paper/label badge printing, consider the iDPRT SP310.',
            '● For black and white, high-volume, fast, and wireless paper/label badge printing, the iDPRT SP320 is optimal.',
        ),
    ),
    array(
        'q' => '3. How to Make Name Labels?',
        'a' => array(
            'Creating name labels with an iDPRT thermal printer is quick and easy:',
            '1. Select a label printer: iDPRT thermal label printers require only thermal labels—no ink or ribbons needed.',
            '2. Custom name labels with Label Design Software: Use compatible software such as HPRT Label Designer to add names, titles, logos, and QR codes.',
            '3. Set print preferences: Adjust printer settings to fit label size and layout.',
            '4. Print Name Labels: Print crisp monochrome name labels in seconds.',
        ),
    ),
    array(
        'q' => '4. How to find the visitor badge printer machine for your needs?',
        'a' => array(
            'Before buying a visitor badge printer, consider:',
            '● Name tags/labels vs. plastic ID cards: Name tag printers are ideal for temporary paper/label visitor badges.',
            '● Issuance frequency: High-traffic lobbies benefit from faster thermal printers.',
            '● Software compatibility: Ensure smooth integration with your visitor management system.',
            '● Portability: Consider wireless/Bluetooth options if hosting off-site events.',
        ),
    ),
    array(
        'q' => '5. Can I use iDPRT badge printers for purposes other than printing badges?',
        'a' => array(
            'Absolutely. Beyond visitor badges, iDPRT thermal printers can print:',
            '● Barcode labels for inventory management and sales tracking',
            '● Price tags for retail and merchandising',
            '● Product labels for branding and information',
            '● Inventory and shipping labels for warehouse logistics',
        ),
    ),
) : array(
    array(
        'q' => '1. Những đơn vị nào cần sử dụng máy in thẻ tên / thẻ khách?',
        'a' => array(
            'Máy in thẻ tên khách là giải pháp thiết yếu cho các tổ chức sau:',
            '● Trường học và cơ sở giáo dục',
            '● Văn phòng công ty, tòa nhà doanh nghiệp',
            '● Bệnh viện và phòng khám y tế',
            '● Sự kiện, hội nghị và triển lãm',
            '● Cơ quan hành chính nhà nước',
            '● Khu vui chơi, sân vận động và công trường',
        ),
    ),
    array(
        'q' => '2. Dòng máy nào phù hợp nhất cho in thẻ sự kiện / hội nghị?',
        'a' => array(
            'Tùy theo sản lượng in, tốc độ và kết nối tại sự kiện:',
            '● iDPRT SP310: Phù hợp in thẻ giấy/tem nhãn đơn sắc nhanh gọn, tiết kiệm chi phí.',
            '● iDPRT SP320: Tối ưu cho nhu cầu in số lượng lớn, tốc độ cực nhanh và hỗ trợ kết nối không dây Bluetooth.',
        ),
    ),
    array(
        'q' => '3. Quy trình tạo và in nhãn tên nhanh như thế nào?',
        'a' => array(
            '1. Chọn máy in nhiệt trực tiếp: Chỉ cần giấy tem nhiệt, không cần mực hay ruy-băng.',
            '2. Thiết kế nhãn tên: Dùng phần mềm HPRT Label Designer để chèn tên, chức danh, logo và mã QR.',
            '3. Thiết lập khổ giấy: Căn chỉnh kích thước nhãn trong trình điều khiển.',
            '4. In ngay lập tức với độ nét cao.',
        ),
    ),
    array(
        'q' => '4. Cách chọn máy in thẻ khách phù hợp nhu cầu?',
        'a' => array(
            '● Xác định nhu cầu in nhãn dán tạm thời (Name Tag) hay thẻ nhựa cứng.',
            '● Đánh giá lưu lượng khách ra vào hằng ngày để chọn tốc độ in phù hợp.',
            '● Kiểm tra khả năng tương thích với phần mềm quản lý khách (Windows/Mac/Linux/Mobile).',
        ),
    ),
    array(
        'q' => '5. Máy in thẻ iDPRT có dùng cho mục đích khác được không?',
        'a' => array(
            'Hoàn toàn được. Ngoài in thẻ tên và thẻ sự kiện, máy còn in tốt:',
            '● Tem mã vạch quản lý kho và bán hàng',
            '● Tem giá sản phẩm bán lẻ',
            '● Tem nhãn thương hiệu và nhãn vận chuyển logistics',
        ),
    ),
);
?>

<main class="hprt-nametag-page">
    <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/name-tag-printer.css?v=1.0'); ?>">

    <!-- Banner -->
    <div class="banner">
        <img src="<?php echo esc_url($img_base . 'Name-Tag-Printer.jpg'); ?>" alt="Name Tag Printer" class="banner-p">
        <img src="<?php echo esc_url($img_base . 'Name-Tag-Printer-m.png'); ?>" alt="Name Tag Printer" class="banner-m">
        <div class="banner-txt">
            <?php if ($is_en) : ?>
                <h1>Name Tag Printer<br><span>Seamless Integration with Visitor Management Systems, Print Visitor Name Badges On-Site.</span></h1>
                <div class="banner-contact">
                    <a href="#inquiry-form"><span>REQUEST A QUOTE</span></a>
                    <a href="<?php echo esc_url($oem_url); ?>"><span style="background:#111;border-color:#111;">OEM/ODM Service</span></a>
                </div>
            <?php else : ?>
                <h1>Máy In Bảng Tên (Name Tag)<br><span>Tích hợp mượt mà với hệ thống quản lý khách, in thẻ tên khách hàng trực tiếp tại chỗ.</span></h1>
                <div class="banner-contact">
                    <a href="#inquiry-form"><span>YÊU CẦU BÁO GIÁ</span></a>
                    <a href="<?php echo esc_url($oem_url); ?>"><span style="background:#111;border-color:#111;">Dịch vụ OEM / ODM</span></a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="nt-max-width">
        <!-- Intro Block -->
        <div class="container_1">
            <div class="content">
                <h3><?php echo esc_html($is_en ? 'Enhance Visitor Management With iDPRT Name Badge Printers' : 'Nâng Cao Quản Lý Khách Ra Vào Với Máy In Thẻ Tên iDPRT'); ?></h3>
                <div class="image2">
                    <img src="<?php echo esc_url($img_base . 'badge-printer.jpg'); ?>" alt="badge-printer">
                </div>
                <p><?php echo esc_html($is_en
                    ? 'iDPRT, with 20 years of printer R&D and manufacturing experience, offers reliable and affordable printers for visitor name tag/badge printing. Our thermal printers are an ideal name badge maker for schools, offices, events, clinics, etc.'
                    : 'Với 20 năm kinh nghiệm R&D và sản xuất máy in, iDPRT cung cấp các dòng máy in thẻ tên khách ổn định với chi phí hợp lý. Đây là giải pháp lý tưởng cho trường học, văn phòng, sự kiện và phòng khám.'); ?></p>
                <br>
                <?php if ($is_en) : ?>
                    <p><span>●</span> Inkless thermal printing for hassle-free maintenance</p>
                    <p><span>●</span> Reliable and fast printing for on-demand name badges</p>
                    <p><span>●</span> Cost-effective printers, saving more compared to other printer brands</p>
                    <p><span>●</span> Compatible with all paper brands</p>
                    <p><span>●</span> Easy to integrate with visitor management software</p>
                <?php else : ?>
                    <p><span>●</span> Công nghệ in nhiệt không mực, bảo trì đơn giản</p>
                    <p><span>●</span> Tốc độ in nhanh và ổn định theo yêu cầu tại quầy lễ tân</p>
                    <p><span>●</span> Chi phí đầu tư và vận hành tiết kiệm vượt trội</p>
                    <p><span>●</span> Tương thích linh hoạt với mọi loại giấy in nhiệt phổ thông</p>
                    <p><span>●</span> Dễ dàng tích hợp với phần mềm quản lý khách ra vào</p>
                <?php endif; ?>
                <p style="margin:25px 0;"><a href="<?php echo esc_url($label_cat_url); ?>" class="nt-explore-btn"><?php echo esc_html($is_en ? 'Explore All Label Printers' : 'Khám Phá Tất Cả Máy In Tem Nhãn'); ?></a></p>
            </div>
            <div class="image">
                <img src="<?php echo esc_url($img_base . 'badge-printer.jpg'); ?>" alt="badge-printer">
            </div>
        </div>

        <!-- Product Blocks: SP310 & SP320 -->
        <div class="Product">
            <div class="container_1">
                <div class="content">
                    <a href="<?php echo esc_url($label_cat_url); ?>"><h3><?php echo esc_html($is_en ? 'SP310 Thermal Visitor Badge Printer: Compact Efficiency' : 'Máy In Thẻ Khách Nhiệt SP310: Nhỏ Gọn & Hiệu Quả'); ?></h3></a>
                    <div class="image2">
                        <img src="<?php echo esc_url($img_base . 'SP310-Thermal-Visitor-Badge-Printer.png'); ?>" alt="SP310 Thermal Visitor Badge Printer">
                    </div>
                    <p><?php echo esc_html($is_en
                        ? "The SP310 is a compact yet powerful 3-inch name tag machine. It efficiently produces black-and-white name tags featuring text, barcodes, logos, ID photos, and symbols. It's a perfect name label machine alternative to the Dymo450."
                        : 'SP310 là máy in thẻ tên khổ 3 inch nhỏ gọn nhưng mạnh mẽ, in sắc nét văn bản, mã vạch, logo, ảnh chân dung và ký hiệu. Là lựa chọn thay thế hoàn hảo cho Dymo450.'); ?></p>
                    <a href="#inquiry-form"><p><?php echo esc_html($is_en ? 'Get A Quote >>' : 'Nhận Báo Giá >>'); ?></p></a>
                    <?php if ($is_en) : ?>
                        <p><strong>Key Features:</strong></p>
                        <p>• Direct Thermal Printing Technology: Ink and cartridge-free operation for hassle-free maintenance.</p>
                        <p>• Label Support: Compatible with labels up to 3.15 inches wide.</p>
                        <p>• High Resolution: Prints with a 203 DPI resolution, producing up to 100 2x3 inch labels per minute (102 mm/s), 50% faster than standard printers.</p>
                        <p>• Broad Compatibility: Works seamlessly with Windows, Mac, and Linux via USB connection.</p>
                    <?php else : ?>
                        <p><strong>Tính năng nổi bật:</strong></p>
                        <p>• In nhiệt trực tiếp: Không cần mực hay hộp mực, vận hành tiết kiệm.</p>
                        <p>• Hỗ trợ nhãn rộng tối đa 3.15 inch (80mm).</p>
                        <p>• Độ phân giải 203 DPI, tốc độ in tới 100 nhãn/phút (102 mm/s), nhanh hơn 50% máy thông thường.</p>
                        <p>• Tương thích Windows, Mac và Linux qua cổng USB.</p>
                    <?php endif; ?>
                </div>
                <div class="image">
                    <img src="<?php echo esc_url($img_base . 'SP310-Thermal-Visitor-Badge-Printer.png'); ?>" alt="SP310 Thermal Visitor Badge Printer">
                </div>
            </div>

            <div class="container_1">
                <div class="content">
                    <a href="<?php echo esc_url($label_cat_url); ?>"><h3><?php echo esc_html($is_en ? 'SP320 Wireless Thermal Visitor Badge Label Printer: High-Volume Mobility' : 'Máy In Thẻ Khách Không Dây SP320: Tốc Độ Cao & Linh Hoạt'); ?></h3></a>
                    <div class="image2">
                        <img src="<?php echo esc_url($img_base . 'SP320-Wireless-Thermal-Visitor-Badge-Label-Printer.png'); ?>" alt="SP320 Wireless Thermal Visitor Badge Label Printer">
                    </div>
                    <p><?php echo esc_html($is_en
                        ? 'The SP320 is an outstanding name badge machine, offering high-volume on-site printing of visitor passes. With Bluetooth connectivity, it provides greater flexibility and ease of use for efficient visitor identification.'
                        : 'SP320 là dòng máy in thẻ tên công suất lớn chuyên dụng in thẻ khách tại sự kiện, hỗ trợ kết nối Bluetooth linh hoạt giúp vận hành dễ dàng và chuyên nghiệp.'); ?></p>
                    <a href="#inquiry-form"><p><?php echo esc_html($is_en ? 'Get A Quote >>' : 'Nhận Báo Giá >>'); ?></p></a>
                    <?php if ($is_en) : ?>
                        <p><strong>Key Features:</strong></p>
                        <p>• Direct Thermal Printing: Operates without ink or cartridges, reducing ongoing costs.</p>
                        <p>• Broad Compatibility: Works with any thermal paper brand, offering significant cost savings.</p>
                        <p>• Bluetooth Wireless Printing: Enables wireless printing from smartphones (iPhone and Android).</p>
                        <p>• Ultra-Fast Printing Speed: Prints up to 140 2x3 inch labels per minute (7 IPS or 180 mm/s) at 203 DPI.</p>
                        <p>• Cross-Platform Compatibility: Compatible with Windows, Mac, and Linux.</p>
                    <?php else : ?>
                        <p><strong>Tính năng nổi bật:</strong></p>
                        <p>• In nhiệt trực tiếp không mực, giảm tối đa chi phí vật tư.</p>
                        <p>• Tương thích mọi thương hiệu giấy nhiệt phổ thông.</p>
                        <p>• Kết nối Bluetooth không dây, in trực tiếp từ điện thoại iPhone và Android.</p>
                        <p>• Tốc độ siêu nhanh 180 mm/s (140 nhãn/phút) ở độ phân giải 203 DPI.</p>
                        <p>• Hỗ trợ đầy đủ Windows, Mac và Linux.</p>
                    <?php endif; ?>
                </div>
                <div class="image">
                    <img src="<?php echo esc_url($img_base . 'SP320-Wireless-Thermal-Visitor-Badge-Label-Printer.png'); ?>" alt="SP320 Wireless Thermal Visitor Badge Label Printer">
                </div>
            </div>
        </div>

        <!-- Applications Title -->
        <div class="title">
            <h2><?php echo esc_html($is_en ? 'Name Tag Printers Applications' : 'Ứng Dụng Thực Tế Của Máy In Bảng Tên'); ?></h2>
            <i></i>
        </div>

        <!-- Applications List -->
        <div class="content-container">
            <?php foreach ($applications as $app) : ?>
                <div class="content-item">
                    <div class="text">
                        <h2><?php echo esc_html($app['title']); ?></h2>
                        <div class="image2">
                            <img src="<?php echo esc_url($app['img']); ?>" alt="<?php echo esc_attr($app['title']); ?>" loading="lazy">
                        </div>
                        <p><?php echo esc_html($app['desc']); ?></p>
                    </div>
                    <div class="image">
                        <img src="<?php echo esc_url($app['img']); ?>" alt="<?php echo esc_attr($app['title']); ?>" loading="lazy">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Contact CTA -->
        <div class="contact-tag">
            <h2><?php echo esc_html($is_en ? "Let's streamline your identification process." : 'Tối ưu hóa quy trình nhận diện và tiếp đón khách ngay hôm nay.'); ?></h2>
            <a href="<?php echo esc_url($contact_url); ?>" class="contact-tag-us"><?php echo esc_html($is_en ? 'Contact Us' : 'Liên Hệ Ngay'); ?></a>
        </div>
    </div>

    <!-- FAQ -->
    <div class="faq">
        <div class="faq-header">
            <h2><?php echo esc_html($is_en ? 'Frequently Asked Questions' : 'Câu Hỏi Thường Gặp (FAQ)'); ?></h2>
        </div>
        <div class="FAQ-QA">
            <?php foreach ($faqs as $idx => $fq) : ?>
                <div class="faq-section">
                    <div class="faq-title" role="button" tabindex="0" aria-expanded="false">
                        <span><?php echo esc_html($fq['q']); ?></span>
                        <span class="faq-toggle-icon">+</span>
                    </div>
                    <div class="faq-content">
                        <?php foreach ($fq['a'] as $line) : ?>
                            <p><?php echo esc_html($line); ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Dynamic Quote Form -->
    <section id="inquiry-form" class="container-fluid uc-contact-1">
        <div class="container">
            <div class="row">
                <div class="col-24 mail-box">
                    <form class="hprt-ajax-quote-form" method="post">
                        <input type="hidden" name="action" value="hprt_submit_quote">
                        <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">
                        <input type="hidden" name="product_name" value="Name Tag Printer (SP310 / SP320)">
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
    document.querySelectorAll('.hprt-nametag-page .faq-title').forEach(function (btn) {
        function toggle() {
            var content = btn.nextElementSibling;
            var icon = btn.querySelector('.faq-toggle-icon');
            if (!content) return;
            var isOpen = content.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (icon) icon.textContent = isOpen ? '−' : '+';
        }
        btn.addEventListener('click', toggle);
        btn.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggle();
            }
        });
    });
});
</script>

<?php get_footer();
