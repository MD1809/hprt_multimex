<?php
/**
 * Template Name: Weighing & Packaging Machine WM1 (Máy cân và đóng gói)
 * Description: Bilingual (VI + EN) Semi-Automatic Cling Film Wrapping Machine WM1 page matching HPRT layout & sample data, with dynamic header/footer, Polylang language switch, dynamic blog query, and dynamic inquiry form.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$is_en = function_exists('hprt_lang') && hprt_lang() === 'en';
$img_base = get_template_directory_uri() . '/assets/images/wm1/';
?>
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/wm1.css?v=1'); ?>">

<main class="hprt-wm1-page">

    <!-- Banner -->
    <div class="banner">
        <div class="banner-all">
            <div class="banner-txt">
                <div class="banner-txt-top">
                    <h1><?php echo $is_en ? 'Semi-Automatic Cling Film Wrapping Machine' : 'Máy đóng gói phim bán tự động'; ?></h1>
                    <p><?php echo $is_en
                        ? 'Faster food packaging solution for supermarkets, e-commerce, warehouses'
                        : 'Giải pháp đóng gói thực phẩm nhanh hơn cho siêu thị, thương mại điện tử, kho'; ?></p>
                </div>

                <div class="banner-contact">
                    <a href="#inquiry-form"><span><?php echo $is_en ? 'Request a Quote' : 'Yêu cầu báo giá'; ?></span></a>
                    <a href="<?php echo esc_url(hprt_url('/dich-vu-oem-odm/')); ?>"><span class="btn-oem"><?php echo $is_en ? 'OEM / ODM Services' : 'Dịch vụ OEM / ODM'; ?></span></a>
                </div>
            </div>
            <div class="banner-img">
                <img src="<?php echo esc_url($img_base . 'WM-1.png'); ?>" alt="<?php echo esc_attr($is_en ? 'Semi-Automatic Cling Film Wrapping Machine WM1' : 'Máy đóng gói phim bán tự động WM1'); ?>">
            </div>
        </div>
    </div>

    <!-- Overview & Specifications -->
    <div class="Ser">
        <div class="Ser-model">
            <div class="title">
                <h2><?php echo $is_en ? 'Semi-Automatic Wrapping Machine - WM1' : 'Máy đóng gói bán tự động - WM1'; ?></h2>
                <i></i>
            </div>
            <div class="imgtxt">
                <div class="imgtxt-LR">
                    <div class="imgtxt-lt imgtxt-lt-img">
                        <div class="imgtxt-rt-2">
                            <div class="imgtxt-rt-iframe">
                                <iframe src="https://www.youtube.com/embed/icygVhoLYs4" title="WM1 Overview Video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            </div>
                        </div>
                        <?php if ($is_en) : ?>
                            <p>WM1 is a revolutionary all-in-one wrapping solution designed for vegetables, fruits, seafood, meat, and more. Ideal for supermarkets, farms, meat processing facilities, distribution centers, and warehouses.</p>
                            <p>This automatic film machine combines <strong style="color: #f36f2f;">weighing, wrapping, and labeling</strong>, delivering exceptional efficiency at <strong style="color: #f36f2f;">15.5 packs per minute — three times faster</strong> than manual methods. Powered by an Android-based system, it integrates seamlessly with your WMS for real-time data management. It handles products from 0.04kg to 3kg, with or without trays, and supports multiple film sizes and types (PVC, PET, PE).</p>
                            <p>Today, the growing cling film wrapping machine market presents an excellent business opportunity for distributors and dealers. Partner with us today to bring the WM1 to market and grow your business!</p>
                            <p>Contact us now to get the price for this cling film wrapping machine!</p>
                        <?php else : ?>
                            <p>WM1 là một giải pháp đóng gói toàn diện cách mạng được thiết kế cho rau, trái cây, hải sản, thịt và nhiều hơn nữa. Lý tưởng cho siêu thị, trang trại, cơ sở chế biến thịt, trung tâm phân phối và kho.</p>
                            <p>Máy phim tự động này kết hợp <strong style="color: #f36f2f;">cân, đóng gói và dán nhãn</strong> cung cấp hiệu quả đặc biệt tại <strong style="color: #f36f2f;">15,5 gói mỗi phút - nhanh gấp ba lần</strong> hơn các phương pháp thủ công. Được hỗ trợ bởi một hệ thống dựa trên Android, nó tích hợp liền mạch với WMS của bạn, cho phép quản lý dữ liệu thời gian thực. Máy đóng gói tự động này xử lý các sản phẩm từ 0,04kg đến 3kg, có hoặc không có pallet, và hỗ trợ các kích thước và loại phim khác nhau (PVC, PET, PE).</p>
                            <p>Ngày nay, thị trường máy đóng gói bám đang phát triển là một cơ hội kinh doanh tuyệt vời cho các nhà phân phối và đại lý. Hãy hợp tác với chúng tôi hôm nay để đưa WM1 ra thị trường và phát triển doanh nghiệp của bạn!</p>
                            <p>Liên hệ với chúng tôi bây giờ để có được giá máy đóng gói phim bám này!</p>
                        <?php endif; ?>
                        <a class="con-a" href="#inquiry-form"><?php echo $is_en ? 'Contact Us' : 'Liên hệ với chúng tôi'; ?></a>
                    </div>
                    <div class="imgtxt-rt">
                        <div class="imgtxt-rt-iframe">
                            <iframe src="https://www.youtube.com/embed/icygVhoLYs4" title="WM1 Overview Video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Specifications -->
        <div class="Ser-model">
            <div class="title">
                <h2><?php echo $is_en ? 'Technical Specifications' : 'Thông số kỹ thuật'; ?></h2>
                <i></i>
            </div>
            <div class="imgtxt">
                <div class="imgtxt-LR reversed">
                    <div class="imgtxt-lt imgtxt-lt-img">
                        <div class="imgtxt-rt-2">
                            <img src="<?php echo esc_url($img_base . 'WM-1_a.png'); ?>" alt="WM1 Specifications">
                        </div>
                        <div class="model-table">
                            <table>
                                <tbody>
                                    <tr>
                                        <td><strong><?php echo $is_en ? 'Display' : 'Hiển thị'; ?></strong></td>
                                        <td><?php echo $is_en ? '11.6-inch color resistive touch screen' : 'Màn hình điện trở màu 11,6 inch'; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong><?php echo $is_en ? 'Max. Capacity' : 'Trọng lượng tối đa'; ?></strong></td>
                                        <td>6 kg</td>
                                    </tr>
                                    <tr>
                                        <td><strong><?php echo $is_en ? 'Min. Division' : 'Trọng lượng tối thiểu'; ?></strong></td>
                                        <td><?php echo $is_en ? '1g (up to 3kg), 2g (3kg ~ 6kg)' : '1g (cho 3kg hoặc ít hơn), 2g (cho 3kg ~ 6kg)'; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong><?php echo $is_en ? 'Accuracy' : 'Độ chính xác'; ?></strong></td>
                                        <td>1/3000</td>
                                    </tr>
                                    <tr>
                                        <td><strong><?php echo $is_en ? 'Wrapping Weight Range' : 'Phạm vi cân bọc'; ?></strong></td>
                                        <td>0,04kg ~ 3kg</td>
                                    </tr>
                                    <tr>
                                        <td><strong><?php echo $is_en ? 'Wrapping Speed' : 'Tốc độ đóng gói'; ?></strong></td>
                                        <td><?php echo $is_en ? '15.5 packs / min' : '15,5 gói / phút'; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong><?php echo $is_en ? 'Packaged Goods' : 'Hàng hóa đóng gói'; ?></strong></td>
                                        <td><?php echo $is_en ? 'With tray, without tray' : 'Với pallet, không có pallet'; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong><?php echo $is_en ? 'Package Dimensions' : 'Kích thước đóng gói'; ?></strong></td>
                                        <td>
                                            <?php if ($is_en) : ?>
                                                Length 80mm ~ 360mm;<br>Width 80mm ~ 250mm;<br>Height 10mm ~ 170mm
                                            <?php else : ?>
                                                Chiều dài 80mm ~ 360mm;<br>Chiều rộng 80mm ~ 250mm;<br>Chiều cao 10mm ~ 170mm
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong><?php echo $is_en ? 'Film Width & Length' : 'Kích thước phim đóng gói'; ?></strong></td>
                                        <td><?php echo $is_en ? '350mm ~ 500mm / roll, 1000m / roll' : '350mm ~ 500mm / cuộn, 1000mm / cuộn'; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong><?php echo $is_en ? 'Cling Film Type' : 'Loại phim bám'; ?></strong></td>
                                        <td>PVC, PET, PE</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="imgtxt-rt imgtxt-rt-img">
                        <img src="<?php echo esc_url($img_base . 'WM-1_a.png'); ?>" alt="WM1 Specifications">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Why Choose WM1 -->
    <div class="why-choose-us">
        <div class="title">
            <h2><?php echo $is_en ? 'Why Choose WM1?' : 'Tại sao nên chọn WM1?'; ?></h2>
            <i></i>
        </div>
        <div class="choose-box">
            <div class="choose-l choose">
                <ul>
                    <li>
                        <h3><?php echo $is_en ? '3x Higher Efficiency' : '3x hiệu quả cao hơn'; ?></h3>
                        <div>
                            <p><?php echo $is_en ? '15.5 packs/min vs. traditional 5 packs/min' : '15,5 gói / phút so với 5 gói truyền thống / phút'; ?></p>
                        </div>
                    </li>
                    <li>
                        <h3><?php echo $is_en ? 'All-in-One Design' : 'Thiết kế tất cả trong một'; ?></h3>
                        <div>
                            <p><?php echo $is_en ? 'Integrates weighing, wrapping, and labeling in one machine' : 'Tích hợp cân nặng, đóng gói và dán nhãn trong một máy'; ?></p>
                        </div>
                    </li>
                    <li>
                        <h3><?php echo $is_en ? 'Smart Management' : 'Quản lý thông minh'; ?></h3>
                        <div>
                            <p><?php echo $is_en ? 'Android-based system with seamless WMS integration' : 'Hệ thống dựa trên Android tích hợp WMS liền mạch'; ?></p>
                        </div>
                    </li>
                    <li>
                        <h3><?php echo $is_en ? 'Premium Package Quality' : 'Chất lượng gói cao cấp'; ?></h3>
                        <div>
                            <p><?php echo $is_en ? 'Consistent, neat appearance with firm sealing' : 'Một cách nhất quán, vẻ ngoài gọn gàng với niêm phong vững chắc'; ?></p>
                        </div>
                    </li>
                    <li>
                        <h3><?php echo $is_en ? 'Cost Efficiency' : 'Hiệu quả chi phí'; ?></h3>
                        <div>
                            <p><?php echo $is_en ? 'Reduces labor costs by replacing 2–3 workers' : 'Giảm chi phí lao động bằng cách thay thế 2-3 công nhân'; ?></p>
                        </div>
                    </li>
                    <li>
                        <h3><?php echo $is_en ? 'Space-Saving Design' : 'Thiết kế tiết kiệm không gian'; ?></h3>
                        <div>
                            <p><?php echo $is_en ? 'Compact, mobile unit with feet and casters for easy movement' : 'Máy nhỏ gọn, di động với ba chân và con lăn để di chuyển dễ dàng'; ?></p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Comparison Table -->
    <div class="table-vs">
        <div class="title">
            <h2><?php echo $is_en ? 'Manual Packaging VS. WM1 Semi-Automatic Packaging' : 'Bao bì thủ công VS. WM1 Bao bì bán tự động'; ?></h2>
            <i></i>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th><?php echo $is_en ? 'Comparison Items' : 'Các mục so sánh'; ?></th>
                        <th><?php echo $is_en ? 'Manual Packaging' : 'Bao bì thủ công'; ?></th>
                        <th>WM1</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="first-column"><?php echo $is_en ? 'Wrapping Speed' : 'Tốc độ đóng gói'; ?></td>
                        <td><?php echo $is_en ? '5 packs / min' : '5 gói / phút'; ?></td>
                        <td><?php echo $is_en ? '15.5 packs / min' : '15,5 gói / phút'; ?></td>
                    </tr>
                    <tr>
                        <td class="first-column"><?php echo $is_en ? 'Operators Replaced' : 'Số lượng nhà điều hành được thay thế'; ?></td>
                        <td>1</td>
                        <td>3</td>
                    </tr>
                    <tr>
                        <td class="first-column"><?php echo $is_en ? 'Hygiene' : 'Vệ sinh'; ?></td>
                        <td><span class="stars">★★</span></td>
                        <td><span class="stars">★★★★★</span></td>
                    </tr>
                    <tr>
                        <td class="first-column"><?php echo $is_en ? 'Energy Consumption' : 'Tiêu thụ năng lượng'; ?></td>
                        <td><span class="stars">★★★</span></td>
                        <td><span class="stars">★★★</span></td>
                    </tr>
                    <tr>
                        <td class="first-column"><?php echo $is_en ? 'Cling Film Cost' : 'Chi phí phim bám'; ?></td>
                        <td class="negative"><?php echo $is_en ? 'High waste' : 'lãng phí cao'; ?></td>
                        <td class="positive"><?php echo $is_en
                            ? 'Reduces cling film usage by 20%–30% with four-sided simultaneous stretching,<br>also supports a wider variety of film types.'
                            : 'Giảm sử dụng phim bám 20% -30% với kéo dài đồng thời bốn mặt, <br>cũng hỗ trợ một loạt các loại phim rộng hơn.'; ?></td>
                    </tr>
                    <tr>
                        <td class="first-column"><?php echo $is_en ? 'Floor Space' : 'Không gian sàn'; ?></td>
                        <td><span class="stars">★★</span></td>
                        <td><span class="stars">★★★★★</span></td>
                    </tr>
                    <tr>
                        <td class="first-column"><?php echo $is_en ? 'Packaging Quality' : 'Chất lượng đóng gói'; ?></td>
                        <td class="negative"><?php echo $is_en ? 'Inconsistent, weak sealing' : 'Không nhất quán, niêm phong yếu'; ?></td>
                        <td class="positive"><?php echo $is_en ? 'Tight, consistent, firm sealing' : 'Đặt chẽ, nhất quán, niêm phong vững chắc'; ?></td>
                    </tr>
                    <tr>
                        <td class="first-column"><?php echo $is_en ? 'Production Management' : 'Quản lý sản xuất'; ?></td>
                        <td class="negative"><?php echo $is_en ? 'Hard to manage' : 'Khó quản lý'; ?></td>
                        <td class="positive"><?php echo $is_en ? 'Easy digital management' : 'Quản lý kỹ thuật số dễ dàng'; ?></td>
                    </tr>
                    <tr>
                        <td class="first-column"><?php echo $is_en ? 'Production Design' : 'Thiết kế sản xuất'; ?></td>
                        <td class="negative"><?php echo $is_en ? 'Labor-intensive' : 'Nhiều lao động'; ?></td>
                        <td class="positive"><?php echo $is_en ? 'Automated and efficient' : 'Tự động và hiệu quả'; ?></td>
                    </tr>
                    <tr>
                        <td class="first-column"><?php echo $is_en ? 'Labor Cost' : 'Chi phí lao động'; ?></td>
                        <td class="negative"><?php echo $is_en ? '$1,400 per worker / month' : '$ 1,400 mỗi công nhân / tháng'; ?></td>
                        <td class="positive"><?php echo $is_en ? 'Saves $33,600 per year (2 workers)' : 'Tiết kiệm $33,600 mỗi năm (2 công nhân)'; ?></td>
                    </tr>
                    <tr>
                        <td rowspan="2" class="first-column"><?php echo $is_en ? 'Equipment Cost' : 'Chi phí thiết bị'; ?></td>
                        <td class="negative"><?php echo $is_en ? 'Manual wrapper: $50 / unit' : 'Máy đóng gói thủ công: $ 50 / đơn vị'; ?></td>
                        <td class="positive"><?php echo $is_en ? 'Automated process, fewer machines needed' : 'Quá trình tự động, cần ít máy hơn'; ?></td>
                    </tr>
                    <tr>
                        <td class="negative"><?php echo $is_en ? 'Label scale: $500 / unit' : 'Quy mô nhãn: $ 500 / đơn vị'; ?></td>
                        <td class="positive"><?php echo $is_en ? 'Saves the cost of 3 redundant units' : 'Tiết kiệm chi phí của 3 đơn vị dư thừa'; ?></td>
                    </tr>
                    <tr>
                        <td class="first-column"><?php echo $is_en ? 'Total Equipment Savings' : 'Tổng tiết kiệm thiết bị'; ?></td>
                        <td>-</td>
                        <td class="positive"><?php echo $is_en ? '$1,650 annual savings' : '1.650 USD tiết kiệm hàng năm'; ?></td>
                    </tr>
                    <tr>
                        <td class="first-column"><?php echo $is_en ? 'Total Annual Cost Savings' : 'Tổng tiết kiệm chi phí hàng năm'; ?></td>
                        <td>-</td>
                        <td class="amount"><span class="stars">★</span> <?php echo $is_en ? '$34,150 per machine' : '$ 34,150 mỗi máy'; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- WM1 Working Videos -->
    <div class="Working">
        <div class="title">
            <h2><?php echo $is_en ? 'WM1 in Action' : 'WM1 làm việc'; ?></h2>
            <i></i>
        </div>
        <div class="Working-video">
            <div class="Working-video-link">
                <iframe src="https://www.youtube.com/embed/DllhUBrx9q0" title="WM1 Working Video 1" allowfullscreen></iframe>
            </div>
            <div class="Working-video-link">
                <iframe src="https://www.youtube.com/embed/YJ_RK5_miuw" title="WM1 Working Video 2" allowfullscreen></iframe>
            </div>
            <div class="Working-video-link">
                <iframe src="https://www.youtube.com/embed/8rn39K9uifM" title="WM1 Working Video 3" allowfullscreen></iframe>
            </div>
            <div class="Working-video-link">
                <iframe src="https://www.youtube.com/embed/qg0fNL2v3QU" title="WM1 Working Video 4" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <!-- Industries -->
    <div class="Industries">
        <div class="title">
            <h2><?php echo $is_en ? 'Industries' : 'Các ngành công nghiệp'; ?></h2>
            <i></i>
        </div>
        <div class="Industries-img">
            <div class="Industries-only">
                <img src="<?php echo esc_url($img_base . 'Farms.png'); ?>" alt="<?php echo esc_attr($is_en ? 'Farms' : 'Trang trại'); ?>">
                <h3><?php echo $is_en ? 'Farms' : 'Trang trại'; ?></h3>
            </div>
            <div class="Industries-only">
                <img src="<?php echo esc_url($img_base . 'Supermarkets.png'); ?>" alt="<?php echo esc_attr($is_en ? 'Supermarkets' : 'Siêu thị'); ?>">
                <h3><?php echo $is_en ? 'Supermarkets' : 'Siêu thị'; ?></h3>
            </div>
            <div class="Industries-only">
                <img src="<?php echo esc_url($img_base . 'Meat-Processing.png'); ?>" alt="<?php echo esc_attr($is_en ? 'Meat Processing' : 'Xử lý thịt'); ?>">
                <h3><?php echo $is_en ? 'Meat Processing' : 'Xử lý thịt'; ?></h3>
            </div>
            <div class="Industries-only">
                <img src="<?php echo esc_url($img_base . 'Logistics-Distribution.png'); ?>" alt="<?php echo esc_attr($is_en ? 'Logistics & Distribution' : 'Hậu cần & Phân phối'); ?>">
                <h3><?php echo $is_en ? 'Logistics & Distribution' : 'Hậu cần & Phân phối'; ?></h3>
            </div>
        </div>
    </div>

    <!-- Dynamic Blog Section -->
    <?php
    $wm1_blog = new WP_Query([
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'category_name'  => $is_en ? 'weighing-packaging-en' : 'may-can-va-dong-goi',
        'lang'           => $is_en ? 'en' : 'vi',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);
    if ($wm1_blog->have_posts()) :
    ?>
    <div class="BLOG-WM1">
        <div class="title">
            <h2>Blog</h2>
            <i></i>
        </div>
        <div class="BLOG-width">
            <?php while ($wm1_blog->have_posts()) : $wm1_blog->the_post();
                $thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
                if (!$thumb) {
                    $thumb = $img_base . 'WM1-automatic-cling-film-wrapping-machine.png';
                }
                $excerpt = get_the_excerpt();
                if (!$excerpt) {
                    $excerpt = wp_trim_words(wp_strip_all_tags(get_the_content()), 30);
                }
            ?>
            <a href="<?php echo esc_url(get_permalink()); ?>">
                <div class="blog-wm1">
                    <div class="bl-wm-img">
                        <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                    </div>
                    <div class="bl-wm-txt">
                        <h3><?php echo esc_html(get_the_title()); ?></h3>
                        <p><?php echo esc_html($excerpt); ?></p>
                        <span class="bl-btn"><?php echo $is_en ? 'Learn More' : 'Tìm hiểu thêm'; ?></span>
                    </div>
                </div>
            </a>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Dynamic Inquiry Form -->
    <section id="inquiry-form" class="hprt-wm1-inquiry">
        <div class="hprt-wm1-inquiry-card">
            <h2><?php echo $is_en ? 'Send an Inquiry Now' : 'Gửi yêu cầu ngay'; ?></h2>
            <p class="hprt-wm1-inquiry-sub"><?php echo $is_en
                ? 'Leave your project or WM1 machine inquiry and our Vietnam team will respond promptly.'
                : 'Vui lòng để lại thông tin yêu cầu báo giá máy WM1, đội ngũ HPRT Việt Nam sẽ liên hệ tư vấn sớm nhất.'; ?></p>

            <form class="hprt-ajax-quote-form" method="post">
                <input type="hidden" name="action" value="hprt_submit_quote">
                <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">
                <input type="hidden" name="topic" value="<?php echo esc_attr($is_en ? 'WM1 Wrapping Machine Inquiry' : 'Yêu cầu tư vấn Máy cân và đóng gói WM1'); ?>">

                <div class="hprt-quote-grid">
                    <div class="hprt-quote-field">
                        <label for="wm1-fullname"><?php echo $is_en ? 'Full Name *' : 'Họ và tên *'; ?></label>
                        <input id="wm1-fullname" type="text" name="full_name" required placeholder="<?php echo esc_attr($is_en ? 'Enter your name' : 'Nhập họ và tên'); ?>">
                    </div>

                    <div class="hprt-quote-field">
                        <label for="wm1-phone"><?php echo $is_en ? 'Phone Number *' : 'Số điện thoại *'; ?></label>
                        <input id="wm1-phone" type="tel" name="phone" required placeholder="<?php echo esc_attr($is_en ? 'Enter phone number' : 'Nhập số điện thoại'); ?>">
                    </div>

                    <div class="hprt-quote-field">
                        <label for="wm1-email">Email *</label>
                        <input id="wm1-email" type="email" name="email" required placeholder="<?php echo esc_attr($is_en ? 'Enter email address' : 'Nhập địa chỉ email'); ?>">
                    </div>

                    <div class="hprt-quote-field">
                        <label for="wm1-company"><?php echo $is_en ? 'Company Name' : 'Tên công ty'; ?></label>
                        <input id="wm1-company" type="text" name="company" placeholder="<?php echo esc_attr($is_en ? 'Optional' : 'Không bắt buộc'); ?>">
                    </div>

                    <div class="hprt-quote-field full">
                        <label for="wm1-branch"><?php echo $is_en ? 'Support Branch *' : 'Chi nhánh tiếp nhận *'; ?></label>
                        <select id="wm1-branch" name="branch" required>
                            <?php if (function_exists('hprt_vn_render_branch_options')) { hprt_vn_render_branch_options(true); } ?>
                        </select>
                    </div>

                    <div class="hprt-quote-field full">
                        <label for="wm1-message"><?php echo $is_en ? 'Message / Requirements *' : 'Nội dung yêu cầu *'; ?></label>
                        <textarea id="wm1-message" name="message" rows="4" required placeholder="<?php echo esc_attr($is_en ? 'Enter your requirements...' : 'Nhập nội dung yêu cầu của bạn...'); ?>"></textarea>
                    </div>

                    <div class="hprt-quote-field full" style="align-items: center; margin-top: 6px;">
                        <button type="submit"><?php echo $is_en ? 'Submit' : 'Gửi yêu cầu'; ?></button>
                    </div>
                </div>

                <div class="hprt-ajax-feedback" style="margin-top: 14px; text-align: center;"></div>
            </form>
        </div>
    </section>

</main>

<?php get_footer(); ?>
