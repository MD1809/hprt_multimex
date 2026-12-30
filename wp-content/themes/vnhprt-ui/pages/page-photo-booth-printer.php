<?php
/**
 * Photo Booth Printer (HC-L680) Landing Page Template
 * Bilingual (Vietnamese + English) matching https://www.hprt.com/Photo-Booth-Printer/
 */
if (!defined('ABSPATH')) {
    exit;
}

$is_en = (hprt_lang() === 'en');
$img_base = get_template_directory_uri() . '/assets/images/photo-booth-printer/';
$contact_url = hprt_url('/lien-he/');

get_header();
?>
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/photo-booth-printer.css?v=1.0'); ?>">

<main class="hprt-photobooth-page">

    <!-- 1. Banner -->
    <section class="Booth-banner">
        <div class="banner">
            <div class="banner-txt">
                <h1><?php echo $is_en ? 'Photo Booth Printer - HPRT HC-L680' : 'Máy in ảnh Photo Booth - HPRT HC-L680'; ?></h1>
                <p><?php echo $is_en ? 'All-in-One Turnkey Photo Booth Solution: Instant Camera and Printer in One.' : 'Giải pháp Photo Booth trọn gói All-in-One: Tích hợp Camera chụp ảnh và Máy in lấy liền trong một thiết bị.'; ?></p>
                <div class="banner-contact">
                    <a href="<?php echo esc_url($contact_url); ?>"><?php echo $is_en ? 'Join Our Retail Network' : 'Tham gia mạng lưới bán lẻ'; ?></a>
                </div>
                <div class="banner-contact-m">
                    <a href="<?php echo esc_url($contact_url); ?>"><?php echo $is_en ? 'Join Our Retail Network' : 'Tham gia mạng lưới bán lẻ'; ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. About -->
    <section class="Booth-about">
        <div class="HPRT-BOOTH-TITLE">
            <h2><?php echo $is_en ? 'All-in-one Selfie and Instant Photo Booth Machine' : 'Máy chụp ảnh Selfie và in ảnh lấy liền All-in-One'; ?></h2>
        </div>
        <div class="Booth-about-TV">
            <div class="Booth-about-v">
                <img src="<?php echo esc_url($img_base . 'Turnkey-Photo-Booth-Solution.png'); ?>" alt="HPRT HC-L680 Turnkey Photo Booth Solution">
            </div>
            <div class="Booth-about-t">
                <div class="Booth-about-v-2">
                    <img src="<?php echo esc_url($img_base . 'Turnkey-Photo-Booth-Solution.png'); ?>" alt="HPRT HC-L680 Turnkey Photo Booth Solution">
                </div>
                <p><?php echo $is_en
                    ? 'HPRT is proud to design and manufacture high-quality photo booths for events, parties, weddings, shopping malls, etc.'
                    : 'HPRT tự hào thiết kế và sản xuất các hệ thống Photo Booth chất lượng cao dành cho sự kiện, tiệc tùng, đám cưới, trung tâm thương mại và khu vui chơi.'; ?></p>
                <p><?php echo $is_en
                    ? 'The latest model, the HC-L680, an all-in-one selfie and instant photo booth machine, combines advanced features such as selfies, ID photo creation, mobile phone photo printing, and advertising space. It is portable and versatile, capable of functioning as a tabletop, wall-mounted, or standing photo booth.'
                    : 'Model mới nhất HC-L680 là máy chụp selfie và in ảnh lấy liền đa năng, tích hợp các tính năng tiên tiến như chụp selfie, tạo ảnh thẻ, in ảnh từ điện thoại di động và không gian hiển thị quảng cáo. Thiết kế gọn nhẹ, linh hoạt, có thể lắp đặt dạng để bàn, treo tường hoặc chân đứng.'; ?></p>
                <a href="<?php echo esc_url($contact_url); ?>"><?php echo $is_en ? 'Contact Us' : 'Liên hệ ngay'; ?></a>
            </div>
        </div>
    </section>

    <!-- 3. Technical Specifications -->
    <section class="Booth-about">
        <div class="HPRT-BOOTH-TITLE">
            <h2><?php echo $is_en ? 'HC-L680 Photoshoot Booth Technical Specifications' : 'Thông số kỹ thuật Photo Booth HC-L680'; ?></h2>
        </div>
        <div class="Booth-about-TV">
            <div class="Booth-about-t">
                <div class="Booth-about-v-2">
                    <img src="<?php echo esc_url($img_base . 'img2.png'); ?>" alt="HC-L680 Technical Specifications">
                </div>
                <table class="spec-table">
                    <tbody>
                        <tr>
                            <td><?php echo $is_en ? 'Print Resolution:' : 'Độ phân giải in:'; ?></td>
                            <td>300 dpi</td>
                        </tr>
                        <tr>
                            <td><?php echo $is_en ? 'Print Method:' : 'Công nghệ in:'; ?></td>
                            <td><?php echo $is_en ? 'Thermal dye sublimation' : 'In nhiệt thăng hoa (Thermal dye sublimation)'; ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $is_en ? 'Operating System:' : 'Hệ điều hành:'; ?></td>
                            <td>Android OS</td>
                        </tr>
                        <tr>
                            <td><?php echo $is_en ? 'Display Screen:' : 'Màn hình hiển thị:'; ?></td>
                            <td><?php echo $is_en ? '10.1" 1280×800 IPS LCD capacitive touchscreen (multi-point)' : 'Màn hình cảm ứng điện dung đa điểm IPS LCD 10.1" 1280×800'; ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $is_en ? 'Network Connection:' : 'Kết nối mạng:'; ?></td>
                            <td><?php echo $is_en ? 'Wi-Fi, 4G Netcom' : 'Wi-Fi, 4G Netcom'; ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $is_en ? 'Shooting Method:' : 'Phương thức chụp & in:'; ?></td>
                            <td><?php echo $is_en
                                ? 'Supports local shooting and printing, as well as mobile phone photo printing via WeChat applet'
                                : 'Hỗ trợ chụp và in trực tiếp tại máy, đồng thời hỗ trợ in ảnh từ điện thoại di động'; ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $is_en ? 'Exclusive Supplies:' : 'Vật tư chính hãng:'; ?></td>
                            <td><?php echo $is_en ? 'HPRT official ribbon and HPRT official photo paper' : 'Ruy-băng mực và giấy ảnh chính hãng HPRT'; ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $is_en ? 'Installation Mode:' : 'Kiểu lắp đặt:'; ?></td>
                            <td><?php echo $is_en ? 'Desktop (supports both low and high platform heights), wall-mounted' : 'Để bàn (hỗ trợ chân đế cao/thấp), treo tường'; ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $is_en ? 'Power Supply:' : 'Nguồn điện:'; ?></td>
                            <td>24V / 2A</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="Booth-about-v">
                <img src="<?php echo esc_url($img_base . 'img2.png'); ?>" alt="HC-L680 Technical Specifications">
            </div>
        </div>
    </section>

    <!-- 4. Key Features -->
    <section class="Features">
        <div class="HPRT-BOOTH-TITLE">
            <h2><?php echo $is_en ? 'HC-L680 Selfie Booth Key Features' : 'Tính năng nổi bật của HC-L680 Selfie Booth'; ?></h2>
        </div>
        <div class="features">
            <div class="features-Layout">
                <div class="Layout Layout-l">
                    <ul>
                        <li>
                            <h3><?php echo $is_en ? 'Instant Shooting & Printing:' : 'Chụp & in ảnh tức thì:'; ?></h3>
                            <p><?php echo $is_en ? 'Capture and print memories instantly, anytime.' : 'Lưu giữ và in ngay những khoảnh khắc đáng nhớ mọi lúc, mọi nơi.'; ?></p>
                        </li>
                        <li>
                            <h3><?php echo $is_en ? 'Print ID Photos, Selfies & More:' : 'In ảnh thẻ, Selfie & nhiều hơn nữa:'; ?></h3>
                            <p><?php echo $is_en ? 'Easily print ID photos, selfies, or mobile pics in high quality.' : 'Dễ dàng in ảnh thẻ, ảnh selfie hoặc ảnh từ điện thoại với độ sắc nét cao.'; ?></p>
                        </li>
                        <li>
                            <h3><?php echo $is_en ? 'Wi-Fi & 4G Wireless Connectivity:' : 'Kết nối không dây Wi-Fi & 4G:'; ?></h3>
                            <p><?php echo $is_en ? 'Print directly from your phone via Wi-Fi or 4G.' : 'In trực tiếp từ điện thoại thông qua kết nối Wi-Fi hoặc 4G tốc độ cao.'; ?></p>
                        </li>
                    </ul>
                </div>
                <div class="Layout-c">
                    <img src="<?php echo esc_url($img_base . 'photo-booth-img.png'); ?>" alt="HC-L680 Selfie Booth">
                </div>
                <div class="Layout Layout-r">
                    <ul>
                        <li>
                            <h3><?php echo $is_en ? 'True Color with Dye Sublimation:' : 'Màu sắc chân thực với công nghệ thăng hoa:'; ?></h3>
                            <p><?php echo $is_en ? 'Enjoy vibrant, true-to-life colors in every print.' : 'Tận hưởng màu sắc rực rỡ, sống động như thật trên từng bản in.'; ?></p>
                        </li>
                        <li>
                            <h3><?php echo $is_en ? 'Automatic Lamination:' : 'Cán màng bảo vệ tự động:'; ?></h3>
                            <p><?php echo $is_en ? 'Protect your photos with built-in lamination.' : 'Lớp màng phủ tích hợp giúp chống nước, chống phai màu và bảo vệ ảnh bền lâu.'; ?></p>
                        </li>
                        <li>
                            <h3><?php echo $is_en ? 'Beauty & Editing Features:' : 'Tính năng làm đẹp & chỉnh sửa ảnh:'; ?></h3>
                            <p><?php echo $is_en ? 'Enhance your photos with beauty effects and filters.' : 'Tối ưu bức ảnh với các bộ lọc màu và hiệu ứng làm đẹp chuyên nghiệp.'; ?></p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Why Choose -->
    <section class="Booth-choose">
        <div class="HPRT-BOOTH-TITLE-CHOOSE">
            <h2><?php echo $is_en ? 'Why Choose HPRT Digital Photo Booth?' : 'Tại sao nên chọn Photo Booth kỹ thuật số HPRT?'; ?></h2>
        </div>
        <ul class="choose-ul-li">
            <li>
                <div class="choose-num"><p>01</p></div>
                <div class="cho-txt">
                    <div class="cho-txt-top"><?php echo $is_en ? 'Affordable Price and Superior Quality' : 'Chi phí hợp lý & Chất lượng vượt trội'; ?></div>
                    <div class="cho-txt-bottom">
                        <p><?php echo $is_en
                            ? 'The HC-L680 Photo Booth is priced competitively compared to other branded photo booths. Utilizing advanced thermal dye sublimation technology and premium materials, it delivers consistently high-quality prints and reliable performance.'
                            : 'HC-L680 có mức giá cạnh tranh so với các dòng Photo Booth khác trên thị trường. Sử dụng công nghệ in nhiệt thăng hoa tiên tiến và linh kiện cao cấp, máy mang lại bản in sắc nét ổn định và độ bền vận hành cao.'; ?></p>
                    </div>
                </div>
            </li>
            <li>
                <div class="choose-num"><p>02</p></div>
                <div class="cho-txt">
                    <div class="cho-txt-top"><?php echo $is_en ? 'Compact Size, Easy Integration, and Operation' : 'Thiết kế nhỏ gọn, dễ tích hợp & vận hành'; ?></div>
                    <div class="cho-txt-bottom">
                        <p><?php echo $is_en
                            ? 'Powered by Android OS with an intuitive user interface, the HC-L680 mini photo booth is easy to install, configure, and operate, minimizing training costs and maximizing efficiency.'
                            : 'Chạy hệ điều hành Android với giao diện trực quan, HC-L680 dễ dàng lắp đặt, cấu hình và vận hành, giúp tối thiểu hóa chi phí đào tạo và nâng cao hiệu quả kinh doanh.'; ?></p>
                    </div>
                </div>
            </li>
            <li>
                <div class="choose-num"><p>03</p></div>
                <div class="cho-txt">
                    <div class="cho-txt-top"><?php echo $is_en ? 'Portable, Flexible Installation Options' : 'Di động, tùy chọn lắp đặt linh hoạt'; ?></div>
                    <div class="cho-txt-bottom">
                        <p><?php echo $is_en
                            ? 'Whether desktop or wall-mounted, the HC-L680 portable photo booth adapts to various venues and event settings, providing versatile deployment options to meet diverse requirements.'
                            : 'Dù đặt bàn hay treo tường, Photo Booth di động HC-L680 dễ dàng thích nghi với nhiều không gian và quy mô sự kiện khác nhau, đáp ứng đa dạng nhu cầu triển khai.'; ?></p>
                    </div>
                </div>
            </li>
            <li>
                <div class="choose-num"><p>04</p></div>
                <div class="cho-txt">
                    <div class="cho-txt-top"><?php echo $is_en ? 'Comprehensive Support and Service' : 'Hỗ trợ kỹ thuật & Dịch vụ toàn diện'; ?></div>
                    <div class="cho-txt-bottom">
                        <p><?php echo $is_en
                            ? 'HPRT provides robust pre-sales and post-sales support, including technical training, maintenance services, and prompt customer assistance. Additionally, our R&D team can customize software to meet your specific needs.'
                            : 'HPRT cung cấp dịch vụ hỗ trợ trước và sau bán hàng toàn diện gồm đào tạo kỹ thuật, bảo trì và hỗ trợ khách hàng nhanh chóng. Đội ngũ R&D sẵn sàng tùy chỉnh phần mềm theo yêu cầu riêng của đối tác.'; ?></p>
                    </div>
                </div>
            </li>
        </ul>
    </section>

    <!-- 6. Partner -->
    <section class="Code-hero">
        <h2><?php echo $is_en ? 'Partner with HPRT' : 'Hợp tác cùng HPRT'; ?></h2>
        <p><?php echo $is_en ? 'Expand Your Business with HPRT Photo Booth' : 'Mở rộng mô hình kinh doanh của bạn với HPRT Photo Booth'; ?></p>
        <a class="button" href="<?php echo esc_url($contact_url); ?>"><?php echo $is_en ? 'Get in Touch' : 'Liên hệ hợp tác'; ?></a>
    </section>

    <!-- 7. Applications -->
    <section class="Booth-use">
        <div class="HPRT-BOOTH-TITLE">
            <h2><?php echo $is_en ? 'Our Portable Photo Booth Solution Serves a Variety of Applications' : 'Giải pháp Photo Booth di động phù hợp cho nhiều mô hình ứng dụng'; ?></h2>
        </div>
        <ul class="use-ul-li">
            <li class="use-ul-li-50">
                <img src="<?php echo esc_url($img_base . 'Retail-and-Entertainment-Venues.jpg'); ?>" alt="Retail and Entertainment Venues">
                <h3><?php echo $is_en ? 'Retail and Entertainment Venues' : 'Trung tâm thương mại & Khu vui chơi'; ?></h3>
                <div class="use-txt-bottom">
                    <p><?php echo $is_en
                        ? 'As the photo booth market grows, retail and entertainment venues like shopping malls and amusement parks can leverage the HC-L680 photo booth to engage customers. Its popularity on social media enhances the customer experience by allowing instant photo sharing, making it a must-have attraction.'
                        : 'Các trung tâm thương mại và khu vui chơi giải trí có thể tận dụng HC-L680 để thu hút khách hàng, gia tăng trải nghiệm chia sẻ ảnh tức thì trên mạng xã hội và tạo điểm nhấn check-in nổi bật.'; ?></p>
                </div>
            </li>
            <li class="use-ul-li-50">
                <img src="<?php echo esc_url($img_base . 'Restaurants-and-Bars.jpg'); ?>" alt="Restaurants and Bars">
                <h3><?php echo $is_en ? 'Restaurants and Bars' : 'Nhà hàng, Quán cà phê & Bar'; ?></h3>
                <div class="use-txt-bottom">
                    <p><?php echo $is_en
                        ? 'Incorporating the HC-L680 into restaurants and bars attracts customers and increases engagement. It provides an entertaining way for patrons to capture and share memories, enhancing the social experience and drawing more visitors.'
                        : 'Trang bị HC-L680 tại nhà hàng và quán bar giúp thu hút thực khách, tăng tương tác và mang đến hoạt động giải trí thú vị để khách hàng lưu giữ, chia sẻ kỷ niệm cùng bạn bè.'; ?></p>
                </div>
            </li>
            <li class="use-ul-li-100">
                <img src="<?php echo esc_url($img_base . 'Event-Photo-Booth.jpg'); ?>" alt="Wedding/Party/Event Photo Booth">
                <h3><?php echo $is_en ? 'Wedding/Party/Event Photo Booth' : 'Tiệc cưới, Sinh nhật & Sự kiện'; ?></h3>
                <div class="use-txt-bottom">
                    <p><?php echo $is_en
                        ? 'Event rental services for weddings, parties, and corporate events benefit from the HC-L680 by offering guests an easy-to-use photo booth. Its self-service feature adds fun and convenience, creating memorable experiences and generating additional income.'
                        : 'Đơn vị cho thuê thiết bị sự kiện, tiệc cưới, hội nghị dễ dàng mang đến cho khách mời trải nghiệm tự chụp & in ảnh lấy liền tiện lợi, tạo dấu ấn đáng nhớ và gia tăng doanh thu.'; ?></p>
                </div>
            </li>
            <li class="use-ul-li-100">
                <img src="<?php echo esc_url($img_base . 'Marketing-and-Advertising-Agencies.jpg'); ?>" alt="Marketing and Advertising Agencies">
                <h3><?php echo $is_en ? 'Marketing and Advertising Agencies' : 'Công ty Marketing & Quảng cáo'; ?></h3>
                <div class="use-txt-bottom">
                    <p><?php echo $is_en
                        ? 'Marketing agencies can use the HC-L680 for experiential campaigns, allowing brands to engage guests by offering photo printing alongside product advertising. This boosts brand awareness and consumer interaction at various marketing events.'
                        : 'Các agency marketing có thể sử dụng HC-L680 cho chiến dịch kích hoạt thương hiệu, lồng ghép khung ảnh quảng cáo sản phẩm giúp tăng độ nhận diện và tương tác khách hàng tại sự kiện.'; ?></p>
                </div>
            </li>
            <li class="use-ul-li-100">
                <img src="<?php echo esc_url($img_base . 'Photography-Studios.jpg'); ?>" alt="Photography Studios">
                <h3><?php echo $is_en ? 'Photography Studios' : 'Studio chụp ảnh'; ?></h3>
                <div class="use-txt-bottom">
                    <p><?php echo $is_en
                        ? "Photography studios can expand their offerings with the HC-L680's self-service photo printing. This addition provides an extra revenue stream by enabling clients to print fun photos during or after sessions, enhancing overall customer satisfaction."
                        : 'Các studio chụp ảnh có thể mở rộng dịch vụ in ảnh tự phục vụ với HC-L680, tạo thêm nguồn doanh thu và giúp khách hàng in ngay ảnh kỷ niệm sau buổi chụp.'; ?></p>
                </div>
            </li>
        </ul>
    </section>

    <!-- 8. FAQ -->
    <section class="faq">
        <div class="HPRT-BOOTH-TITLE">
            <h2><?php echo $is_en ? 'FAQ' : 'Câu hỏi thường gặp (FAQ)'; ?></h2>
        </div>
        <div class="FAQ-QA">
            <?php
            $faqs = $is_en ? [
                [
                    'q' => 'What is photo booth?',
                    'a' => 'A photo booth is a portable, enclosed or open-air selfie station that allows individuals or groups to take fun, high-quality photos at events. It typically includes digital cameras, touchscreen interfaces, instant printing capabilities, and various props or digital effects, offering a memorable and interactive experience for guests. Photo booths are commonly used at weddings, parties, corporate events, trade shows, graduation, coffee shops & bars, amusement & theme parks, souvenir shops, etc.'
                ],
                [
                    'q' => 'What kind of service is for photo booth?',
                    'a' => 'A photo booth service provides a fun way to capture memories. It typically includes:<br><strong>1. Photo Capture:</strong> High-quality photos with various backdrops and props.<br><strong>2. Instant Prints:</strong> Guests receive printed photos on-site.<br><strong>3. Customization:</strong> Customizable photo templates and event branding.<br><strong>4. Digital Sharing:</strong> Options to share photos via social media or email.<br><strong>5. Props:</strong> Fun accessories like hats and glasses.<br><strong>6. Event Customization:</strong> Tailored options to match event themes.<br>The HPRT HC-L680 small photo booth is a popular choice for creating memorable, interactive experiences.'
                ],
                [
                    'q' => 'How much does a photo booth cost?',
                    'a' => 'Photo booth prices can vary widely depending on factors such as the type of booth, brand, features, and additional functions. The HPRT HC-L680 selfie photo booth offers an affordable solution for those planning to buy a quality photo booth without the high costs. We are a photo booth factory currently seeking business partners and offer competitive pricing on this model. Contact us today to get the best rates for your business!'
                ],
                [
                    'q' => 'Where to buy a photo booth?',
                    'a' => 'You can buy a photo booth from various photo booth companies, both online and in physical stores. For a cost-effective and easy-to-set-up option, HPRT’s HC-L680 mobile photo booth is an excellent choice. It offers great value and functionality. Whether you’re looking for a photo booth to resell or planning to start a photo booth business, contact us directly to purchase this affordable photo booth and learn more about its features.'
                ],
                [
                    'q' => 'Is the photo booth setup process complex?',
                    'a' => 'The HC-L680 is designed for easy installation, supporting both desktop and wall-mounted setups with detailed installation guides. We also offer installation training to ensure a swift and hassle-free setup.'
                ],
                [
                    'q' => 'Are custom photo booth options available?',
                    'a' => 'Yes, HPRT can offer customized features and interfaces based on partner requirements to meet specific market and client needs.'
                ],
                [
                    'q' => 'What are the maintenance costs for the HC-L680 digital booth?',
                    'a' => 'HPRT provides official ribbons and photo paper to ensure high print quality and device longevity. Additionally, comprehensive technical support helps minimize maintenance costs.'
                ],
            ] : [
                [
                    'q' => 'Photo Booth là gì?',
                    'a' => 'Photo Booth là trạm chụp ảnh selfie di động (dạng mở hoặc buồng kín) cho phép cá nhân hoặc nhóm bạn chụp những bức ảnh chất lượng cao và vui nhộn tại sự kiện. Thiết bị thường gồm camera kỹ thuật số, màn hình cảm ứng, máy in ảnh lấy liền và các hiệu ứng/phụ kiện số, mang lại trải nghiệm tương tác đáng nhớ tại tiệc cưới, sự kiện doanh nghiệp, hội chợ, quán cà phê, khu vui chơi và cửa hàng lưu niệm.'
                ],
                [
                    'q' => 'Dịch vụ Photo Booth bao gồm những gì?',
                    'a' => 'Một dịch vụ Photo Booth chuyên nghiệp thường bao gồm:<br><strong>1. Chụp ảnh:</strong> Ảnh chất lượng cao với nhiều phông nền và phụ kiện.<br><strong>2. In ảnh lấy liền:</strong> Khách mời nhận ảnh in ngay tại chỗ.<br><strong>3. Tùy biến khung ảnh:</strong> Thiết kế template và logo thương hiệu theo sự kiện.<br><strong>4. Chia sẻ kỹ thuật số:</strong> Hỗ trợ chia sẻ ảnh qua mạng xã hội hoặc email.<br><strong>5. Phụ kiện chụp ảnh:</strong> Các đạo cụ vui nhộn đi kèm.<br><strong>6. Tùy chỉnh theo chủ đề:</strong> Giao diện phù hợp từng concept sự kiện.<br>HPRT HC-L680 là lựa chọn phổ biến để tạo nên trải nghiệm tương tác ấn tượng.'
                ],
                [
                    'q' => 'Chi phí đầu tư máy Photo Booth là bao nhiêu?',
                    'a' => 'Giá máy Photo Booth phụ thuộc vào loại máy, thương hiệu, tính năng và cấu hình đi kèm. HPRT HC-L680 mang lại giải pháp chi phí tối ưu mà vẫn đảm bảo chất lượng in cao cấp. Chúng tôi cung cấp mức giá cạnh tranh trực tiếp từ nhà sản xuất cho các đối tác và đại lý. Hãy liên hệ với chúng tôi để nhận báo giá tốt nhất!'
                ],
                [
                    'q' => 'Mua máy Photo Booth chính hãng ở đâu?',
                    'a' => 'Bạn có thể liên hệ trực tiếp với hệ thống phân phối chính thức của HPRT tại Việt Nam để đặt mua HC-L680. Dù bạn cần mua để triển khai kinh doanh, cho thuê sự kiện hay làm đại lý phân phối, chúng tôi luôn sẵn sàng tư vấn chi tiết và hỗ trợ kỹ thuật.'
                ],
                [
                    'q' => 'Quá trình lắp đặt Photo Booth có phức tạp không?',
                    'a' => 'HC-L680 được thiết kế để lắp đặt nhanh chóng, hỗ trợ cả kiểu để bàn và treo tường kèm tài liệu hướng dẫn chi tiết. Chúng tôi cũng hỗ trợ đào tạo lắp đặt và vận hành để bạn triển khai thuận lợi.'
                ],
                [
                    'q' => 'Có hỗ trợ tùy chỉnh phần mềm/tính năng Photo Booth không?',
                    'a' => 'Có, HPRT hỗ trợ tùy chỉnh các tính năng và giao diện phần mềm theo yêu cầu của đối tác để phù hợp với từng thị trường và khách hàng mục tiêu.'
                ],
                [
                    'q' => 'Chi phí bảo trì cho máy HC-L680 như thế nào?',
                    'a' => 'HPRT cung cấp ruy-băng mực và giấy ảnh chính hãng giúp duy trì chất lượng in ổn định và kéo dài tuổi thọ thiết bị, đồng thời hỗ trợ kỹ thuật toàn diện giúp tối ưu chi phí bảo trì.'
                ],
            ];
            foreach ($faqs as $idx => $item) :
                $cid = 'hprt-pb-faq-' . ($idx + 1);
            ?>
            <div class="faq-section">
                <div class="faq-title" onclick="hprtTogglePbFaq('<?php echo esc_attr($cid); ?>', this)">
                    <span><?php echo esc_html($item['q']); ?></span>
                    <span class="faq-icon" aria-hidden="true">+</span>
                </div>
                <div class="faq-content" id="<?php echo esc_attr($cid); ?>">
                    <p><?php echo wp_kses_post($item['a']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 9. Bottom Action -->
    <section class="Booth-action">
        <div class="Booth-contact">
            <h3><?php echo $is_en ? 'Join Us Today and Start Your Photo Booth Partnership Journey!' : 'Tham gia ngay hôm nay và bắt đầu hành trình hợp tác Photo Booth cùng HPRT!'; ?></h3>
            <p><?php echo $is_en
                ? 'Printer distributors, photo booth vendors, and photo booth companies—click below to partner with HPRT and grow the Photo Booth Printer market together for mutual success!'
                : 'Các nhà phân phối máy in, đơn vị cung cấp Photo Booth và doanh nghiệp sự kiện — hãy nhấn nút bên dưới để hợp tác cùng HPRT và mở rộng thị trường máy in Photo Booth!'; ?></p>
            <div class="action-buttom">
                <a href="<?php echo esc_url($contact_url); ?>"><?php echo $is_en ? 'Get in Touch' : 'Liên hệ ngay'; ?></a>
            </div>
        </div>
    </section>

</main>

<script>
function hprtTogglePbFaq(id, titleEl) {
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
