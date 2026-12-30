<?php
/**
 * Solutions Archive / Landing Page (Bilingual VI / EN)
 * Matches https://www.hprt.com/Solutions.html with internal Polylang links.
 */

get_header();

$is_en = (function_exists('hprt_lang') && hprt_lang() === 'en');
$sol_img_base = get_template_directory_uri() . '/assets/images/solutions/';

$page_title = $is_en ? 'Solutions' : 'Giải pháp';
$page_intro = $is_en
    ? 'HPRT is a leading supplier specialized in designing, manufacturing and marketing POS, label and mobile printers, provides customers with total printing solutions for all businesses. We have experienced R&D team with around 100 engineers, who have rich experiences in print application software, multi-platform driver, embedded system, hardware/mechanical design, testing and QC, etc. HPRT gains lots of industry leading patent design, and supplies many big companies from home and abroad with OEM/ODM products.'
    : 'HPRT là nhà cung cấp hàng đầu chuyên thiết kế, sản xuất và phân phối máy in hóa đơn POS, máy in tem nhãn và máy in di động, mang đến cho khách hàng giải pháp in ấn toàn diện cho mọi mô hình doanh nghiệp. Chúng tôi sở hữu đội ngũ R&D giàu kinh nghiệm với khoảng 100 kỹ sư chuyên sâu về phần mềm ứng dụng in ấn, trình điều khiển đa nền tảng, hệ thống nhúng, thiết kế phần cứng/cơ khí, kiểm thử và QC. HPRT đạt được nhiều thiết kế bằng sáng chế dẫn đầu ngành và cung cấp sản phẩm OEM/ODM cho nhiều tập đoàn lớn trong và ngoài nước.';

$more_label = $is_en ? 'View Solution Details' : 'Xem chi tiết giải pháp';
$toggle_label = $is_en ? 'Toggle solution summary' : 'Xem tóm tắt giải pháp';

$solutions = array(
    array(
        'title' => $is_en ? 'Catering Industry' : 'Ngành Dịch vụ Ăn uống (F&B)',
        'url'   => hprt_url('/giai-phap/catering-industry/'),
        'img'   => $sol_img_base . 'hy65a885ecba806.jpg',
        'paragraphs' => $is_en ? array(
            'HPRT 80mm (3’’) printer TP805, 806 have all metal stent mechanism except plastic cover, metal stent can enhance print head heat dissipation, in order to extend print head’s lifetime and realize high speed printing.',
            'HPRT’s double cutter technology solves the cutter problem fundamentally. The unique cutter jam, paper jam detection and self power-off function prevent damage on printer when accident occurs. Double paper out detection makes printer alarms when paper is out. TP805/TP806 are applicable for restaurant & kitchen and retail industry, they can provide users superior quality printing service with fast printing and easy maintenance.',
        ) : array(
            'Máy in khổ 80mm (3’’) HPRT TP805, TP806 sở hữu khung cơ cấu hoàn toàn bằng kim loại bên dưới lớp vỏ nhựa, giúp tăng cường khả năng tản nhiệt cho đầu in, kéo dài tuổi thọ đầu in và đảm bảo tốc độ in cao ổn định.',
            'Công nghệ dao cắt kép của HPRT giải quyết triệt để vấn đề kẹt dao cắt. Tính năng phát hiện kẹt dao, kẹt giấy độc đáo cùng cơ chế tự ngắt nguồn giúp bảo vệ máy in khi xảy ra sự cố. Cảm biến hết giấy kép tự động cảnh báo khi hết giấy. TP805/TP806 phù hợp cho nhà hàng, bếp và ngành bán lẻ, mang lại dịch vụ in ấn chất lượng cao, tốc độ nhanh và dễ dàng bảo trì.',
        ),
    ),
    array(
        'title' => $is_en ? 'Retail Industry' : 'Ngành Bán lẻ',
        'url'   => hprt_url('/giai-phap/retail-industry/'),
        'img'   => $sol_img_base . 'hy65a8890614d53.jpg',
        'paragraphs' => $is_en ? array(
            'LPQ58, LPQ80 label/receipt printer is featured by fashion design, fast printing and long usage life.',
            'LPQ58, LPQ80 not only have fashion appearance, but also have scientific design, including print head up design, big motor, big gear and other driving components sealed in below paper slot, preventing paper scrap and dust stick to the gear, thus extend the lifespan of gear and other driving components; And easy loading design makes paper replacement more convenient, which improves printing efficiency; Print head easy assembling and disassembling make maintenance and replacement more fast and simple.',
            'LPQ58 & LPQ80’s elegant and fashion design meets the demand of both function and aesthetic pleasure of customers, they can apply in various shops and stores, including restaurant, small supermarket, convenience store, grocery store, book store, equipment store, drug store, clothing or shoes store, fast-food take-out and so on.',
        ) : array(
            'Máy in tem nhãn/hóa đơn LPQ58, LPQ80 nổi bật với thiết kế thời trang, tốc độ in nhanh và tuổi thọ sử dụng lâu dài.',
            'LPQ58, LPQ80 không chỉ có ngoại hình hiện đại mà còn được thiết kế khoa học với đầu in mở lên trên, động cơ lớn, bánh răng lớn và các bộ phận truyền động được bọc kín bên dưới khay giấy, ngăn vụn giấy và bụi bẩn bám vào bánh răng giúp kéo dài tuổi thọ linh kiện. Thiết kế nạp giấy dễ dàng giúp thay cuộn giấy nhanh chóng, nâng cao hiệu suất in; cơ cấu tháo lắp đầu in đơn giản giúp bảo trì và thay thế thuận tiện.',
            'Kiểu dáng thanh lịch của LPQ58 & LPQ80 đáp ứng đồng thời nhu cầu công năng và thẩm mỹ, ứng dụng linh hoạt tại nhà hàng, siêu thị mini, cửa hàng tiện lợi, tạp hóa, hiệu sách, cửa hàng thiết bị, nhà thuốc, shop thời trang/giày dép, quầy đồ ăn nhanh mang đi...',
        ),
    ),
    array(
        'title' => $is_en ? 'Logistics Industry' : 'Ngành Logistics & Bãi xe thông minh',
        'url'   => hprt_url('/giai-phap/logistics-industry/'),
        'img'   => $sol_img_base . 'hy65a88951191d5.jpg',
        'paragraphs' => $is_en ? array(
            '1. Parking management problem and solution: As so many cars in cities, it’s getting more and more difficult to park cars and manage. When smart phone terminal combining with smart parking management system print by Bluetooth emerges, the parking management problem has been fast and effectively resolved.',
            '2. System structure: Open parking lot’s mobile POS charge system is based on GPRS network platform, mobile POS as the terminal toll machine, print receipts by mobile Bluetooth printer, as well as background network computing platform, finally build information management service system.',
            '3. System features and advantages: Features include image automatic identification, real-time data transmission, automatic billing and timing, on-site camera, and convenient Bluetooth printing. Advantages include total solution, real-time GPS monitoring, real-time data guidance, flexible rate management, multiple payment methods (card or cash), intelligent staff scheduling, and complete GIS map service.',
        ) : array(
            '1. Bài toán và giải pháp quản lý bãi đỗ xe: Khi lượng ô tô tại đô thị ngày càng tăng, việc đỗ xe và quản lý trở nên phức tạp. Sự kết hợp giữa thiết bị di động thông minh và hệ thống quản lý bãi xe tích hợp in hóa đơn qua Bluetooth giúp giải quyết bài toán vận hành nhanh chóng và hiệu quả.',
            '2. Cấu trúc hệ thống: Hệ thống thu phí POS di động cho bãi xe ngoài trời hoạt động trên nền tảng mạng GPRS, sử dụng POS di động làm thiết bị thu phí đầu cuối, in biên lai qua máy in Bluetooth di động kết nối với nền tảng máy chủ xử lý dữ liệu tập trung.',
            '3. Tính năng và ưu điểm: Nhận diện hình ảnh tự động, truyền dữ liệu thời gian thực, tính cước và đếm giờ tự động, camera hiện trường và in Bluetooth nhanh gọn. Giải pháp tổng thể hỗ trợ giám sát GPS thời gian thực, thống kê báo cáo đa dạng, thanh toán linh hoạt bằng thẻ hoặc tiền mặt, quản lý biểu phí và bản đồ GIS hoàn chỉnh.',
        ),
    ),
    array(
        'title' => $is_en ? 'Healthcare Industry' : 'Ngành Y tế & Giám định Bảo hiểm',
        'url'   => hprt_url('/giai-phap/healthcare-industry/'),
        'img'   => $sol_img_base . 'hy65a889812fc19.jpg',
        'paragraphs' => $is_en ? array(
            'Mobile printers apply in car insurance and field service industry.',
            'When an incident occurs, traditional workflows took a long time to claim and handle. Until 3G mobile survey system comes out, this problem has been solved. The adjustor sends pictures or 360° video to mobile data terminal by wireless communication, inputs components to be replaced or repaired, gets spare part price and repair fee from database, uploads information for evaluation, and prints receipt on site with our mobile printer.',
            'This system not only increases customer loyalty, but also prevents unreasonable claims and saves customers time and trouble.',
        ) : array(
            'Máy in di động ứng dụng hiệu quả trong lĩnh vực y tế, giám định hiện trường và bảo hiểm.',
            'Trước đây, quy trình xử lý hồ sơ và xác nhận tại hiện trường thường mất nhiều thời gian. Với hệ thống khảo sát di động kết nối không dây, nhân viên có thể chụp ảnh hoặc quay video 360° gửi về thiết bị đầu cuối dữ liệu, nhập danh mục vật tư cần thay thế/sửa chữa, tra cứu đơn giá từ cơ sở dữ liệu, gửi thông tin thẩm định và in ngay biên nhận tại chỗ bằng máy in di động HPRT.',
            'Hệ thống giúp nâng cao trải nghiệm và sự hài lòng của khách hàng, hạn chế sai sót hoặc khiếu nại bất hợp lý, đồng thời tiết kiệm tối đa thời gian xử lý.',
        ),
    ),
);
?>

<main class="hprt-solutions-page">
    <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/solutions.css?v=1.0'); ?>">

    <section class="container-fluid uc-solution-1 uc-bg hprt-solutions-intro">
        <div class="container">
            <div class="row">
                <div class="col-24">
                    <div class="g-title">
                        <h2><?php echo esc_html($page_title); ?></h2>
                    </div>
                    <div class="con"><?php echo esc_html($page_intro); ?></div>
                </div>
            </div>
        </div>
    </section>

    <section class="container-fluid uc-solution-2 uc-bg">
        <div class="container">
            <div class="row list">
                <div class="col-24">
                    <?php foreach ($solutions as $idx => $sol) : ?>
                        <div class="item">
                            <div class="part1">
                                <div class="g-titleLine">
                                    <a href="<?php echo esc_url($sol['url']); ?>"><b><?php echo esc_html($sol['title']); ?></b></a>
                                </div>
                                <div class="img">
                                    <a href="<?php echo esc_url($sol['url']); ?>">
                                        <img src="<?php echo esc_url($sol['img']); ?>" alt="<?php echo esc_attr($sol['title']); ?>" class="cover" loading="lazy">
                                    </a>
                                </div>
                            </div>
                            <div class="btns" role="button" tabindex="0" aria-expanded="false" aria-label="<?php echo esc_attr($toggle_label); ?>">
                                <img src="<?php echo esc_url($sol_img_base . 'add.png'); ?>" alt="+" class="icon1">
                                <img src="<?php echo esc_url($sol_img_base . 'close.png'); ?>" alt="×" class="icon2">
                            </div>
                            <div class="part2">
                                <?php foreach ($sol['paragraphs'] as $p) : ?>
                                    <p><?php echo esc_html($p); ?></p>
                                <?php endforeach; ?>
                                <div class="hprt-sol-more-wrap">
                                    <a href="<?php echo esc_url($sol['url']); ?>" class="hprt-sol-more-btn"><?php echo esc_html($more_label); ?> &rarr;</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var btns = document.querySelectorAll('.hprt-solutions-page .uc-solution-2 .item .btns');
    btns.forEach(function (btn) {
        function togglePanel() {
            var item = btn.closest('.item');
            if (!item) return;
            var part2 = item.querySelector('.part2');
            if (!part2) return;
            var isOpen = btn.classList.toggle('on');
            part2.classList.toggle('is-open', isOpen);
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
        btn.addEventListener('click', togglePanel);
        btn.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                togglePanel();
            }
        });
    });
});
</script>

<?php get_footer();
