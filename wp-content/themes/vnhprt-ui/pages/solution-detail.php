<?php
/**
 * Single Solution Detail Template (Bilingual VI / EN)
 * Data-driven layout for Catering, Retail, Logistics, and Healthcare industries.
 */

get_header();

$is_en = (function_exists('hprt_lang') && hprt_lang() === 'en');
$sol_img_base = get_template_directory_uri() . '/assets/images/solutions/';

/**
 * Resolve an internal hprt_product permalink by its VI slug (Polylang-aware).
 */
$hprt_sol_prod_url = function (string $vi_slug) use ($is_en): string {
    $post = get_page_by_path($vi_slug, OBJECT, 'hprt_product');
    if ($post instanceof WP_Post) {
        if ($is_en && function_exists('pll_get_post')) {
            $tr_id = pll_get_post($post->ID, 'en');
            if ($tr_id) {
                return (string) get_permalink($tr_id);
            }
        }
        return (string) get_permalink($post->ID);
    }
    return hprt_url('/san-pham/');
};

$industry_tabs = array(
    array(
        'slugs' => ['catering-industry', 'catering-industry-en'],
        'label' => $is_en ? 'Catering Industry' : 'Ngành Dịch vụ Ăn uống (F&B)',
        'url'   => hprt_url('/giai-phap/catering-industry/'),
    ),
    array(
        'slugs' => ['retail-industry', 'retail-industry-en'],
        'label' => $is_en ? 'Retail Industry' : 'Ngành Bán lẻ',
        'url'   => hprt_url('/giai-phap/retail-industry/'),
    ),
    array(
        'slugs' => ['logistics-industry', 'logistics-industry-en'],
        'label' => $is_en ? 'Logistics Industry' : 'Ngành Logistics & Bãi xe thông minh',
        'url'   => hprt_url('/giai-phap/logistics-industry/'),
    ),
    array(
        'slugs' => ['healthcare-industry', 'healthcare-industry-en'],
        'label' => $is_en ? 'Healthcare Industry' : 'Ngành Y tế & Giám định Bảo hiểm',
        'url'   => hprt_url('/giai-phap/healthcare-industry/'),
    ),
);

$industries_data = array(
    'catering' => array(
        'slugs'         => ['catering-industry', 'catering-industry-en'],
        'title'         => $is_en ? 'Catering Industry' : 'Ngành Dịch vụ Ăn uống (F&B)',
        'banner'        => $sol_img_base . 'catering/catering-banner.jpg',
        'icons'         => array(
            array('src' => $sol_img_base . 'catering/f88934032adb6fa2a34f398dea6ed8c9.png', 'alt' => 'Front Desk'),
            array('src' => $sol_img_base . 'catering/4b477b49e7180bd1c10b1451a7405bac.png', 'alt' => 'Kitchen'),
            array('src' => $sol_img_base . 'catering/566dc1c7bacb016b81c04e32eed4a9a9.png', 'alt' => 'Take-out'),
        ),
        'intro'         => $is_en ? array(
            'Breathtaking design, splash-proof, smoke-proof, efficient printing',
            'meeting the needs of front desk, kitchen, take-out, etc',
        ) : array(
            'Thiết kế ấn tượng, chống bắn nước, chống khói dầu, tốc độ in vượt trội',
            'đáp ứng hoàn hảo nhu cầu quầy thu ngân, nhà bếp và đơn mang đi',
        ),
        'section_title' => $is_en ? 'CATERING INDUSTRY PRODUCTS' : 'SẢN PHẨM NGÀNH DỊCH VỤ ĂN UỐNG (F&B)',
        'products'      => array(
            array(
                'model' => 'TP809',
                'desc'  => $is_en ? '80mm Thermal Receipt Printer' : '80mm Máy in hóa đơn nhiệt',
                'img'   => $sol_img_base . 'catering/a8a84738a7a4612700d1623c0d03ebb0.jpg',
                'slug'  => '3-inch-thermal-pos-printer',
            ),
            array(
                'model' => 'TP805',
                'desc'  => $is_en ? '80mm Thermal POS Receipt Printer' : '80mm Máy in hóa đơn POS nhiệt',
                'img'   => $sol_img_base . 'catering/3-inch-Thermal-POS-Printer.jpg',
                'slug'  => '3-inch-thermal-pos-printer-tp805',
            ),
            array(
                'model' => 'KP806 PLUS',
                'desc'  => $is_en ? '80mm Thermal Kitchen Printer' : '80mm Máy in hóa đơn nhà bếp nhiệt',
                'img'   => $sol_img_base . 'catering/6bd986d0f2a36f58f0864954d299689c.jpg',
                'slug'  => '3-inch-thermal-pos-printer-for-kitchen-kp806-plus',
            ),
            array(
                'model' => 'TP808-i',
                'desc'  => $is_en ? 'Thermal Cloud Receipt Printer • mPOS' : 'Máy in hóa đơn Cloud nhiệt • mPOS',
                'img'   => $sol_img_base . 'catering/Wi-Fi Cloud Printer.jpeg',
                'slug'  => '3-inch-thermal-pos-printer-tp808',
            ),
        ),
    ),
    'retail' => array(
        'slugs'         => ['retail-industry', 'retail-industry-en'],
        'title'         => $is_en ? 'Retail Industry' : 'Ngành Bán lẻ',
        'banner'        => $sol_img_base . 'retail/banner.jpg',
        'icons'         => array(
            array('src' => $sol_img_base . 'retail/icon1.png', 'alt' => 'Supermarket'),
            array('src' => $sol_img_base . 'retail/icon2.png', 'alt' => 'Retail Store'),
            array('src' => $sol_img_base . 'retail/icon3.png', 'alt' => 'Fast Printing'),
        ),
        'intro'         => $is_en ? array(
            'Patented cutters with long lifespan',
            'providing smooth and efficient printing for supermarkets or retail stores in rush hours',
        ) : array(
            'Dao cắt được cấp bằng sáng chế với tuổi thọ vượt trội',
            'mang lại khả năng in ấn mượt mà, hiệu quả cho siêu thị và cửa hàng bán lẻ vào giờ cao điểm',
        ),
        'section_title' => $is_en ? 'Retail Industry PRODUCTS' : 'SẢN PHẨM NGÀNH BÁN LẺ',
        'products'      => array(
            array(
                'model' => 'TP808',
                'desc'  => $is_en ? '80mm Bluetooth Thermal Receipt Printer' : '80mm Bluetooth Máy in hóa đơn nhiệt',
                'img'   => $sol_img_base . 'retail/tp808.jpg',
                'slug'  => '3-inch-thermal-pos-printer-tp808',
            ),
            array(
                'model' => 'TP806',
                'desc'  => $is_en ? '80mm Thermal POS Printer' : '80mm Máy in hóa đơn POS nhiệt',
                'img'   => $sol_img_base . 'retail/tp806.jpg',
                'slug'  => '3-inch-thermal-pos-printer-tp806',
            ),
            array(
                'model' => 'TP805',
                'desc'  => $is_en ? '80mm Thermal POS Receipt Printer' : '80mm Máy in hóa đơn POS nhiệt',
                'img'   => $sol_img_base . 'retail/tp805.jpg',
                'slug'  => '3-inch-thermal-pos-printer-tp805',
            ),
            array(
                'model' => 'TP801',
                'desc'  => $is_en ? '80mm Wireless Thermal Receipt Printer' : '80mm Wireless Máy in hóa đơn nhiệt',
                'img'   => $sol_img_base . 'retail/tp801.jpg',
                'slug'  => '3-inch-thermal-pos-printer-tp801',
            ),
        ),
    ),
    'logistics' => array(
        'slugs'         => ['logistics-industry', 'logistics-industry-en'],
        'title'         => $is_en ? 'Logistics Industry' : 'Ngành Logistics & Bãi xe thông minh',
        'banner'        => $sol_img_base . 'logistics/banner.jpg',
        'icons'         => array(
            array('src' => $sol_img_base . 'logistics/icon1.png', 'alt' => 'Compact & Portable'),
            array('src' => $sol_img_base . 'logistics/icon2.png', 'alt' => 'Bluetooth'),
            array('src' => $sol_img_base . 'logistics/icon3.png', 'alt' => 'Express Bills'),
        ),
        'intro'         => $is_en ? array(
            'Compact and portable, long standby time, Bluetooth connection, multifunctional',
            'providing efficient solutions for logistics bills, labels and receipts printing',
        ) : array(
            'Nhỏ gọn và di động, thời gian chờ dài, kết nối Bluetooth đa chức năng',
            'cung cấp giải pháp hiệu quả cho in vận đơn, tem nhãn kho vận và biên lai giao nhận',
        ),
        'section_title' => $is_en ? 'Logistics Industry PRODUCTS' : 'SẢN PHẨM NGÀNH LOGISTICS',
        'products'      => array(
            array(
                'model' => 'HT100/HT130',
                'desc'  => $is_en ? '4" Thermal transfer Label Printer' : '4" Thermal transfer Máy in tem nhãn',
                'img'   => $sol_img_base . 'logistics/ht100.jpg',
                'slug'  => '4-inch-thermal-transfer-label-printer-ht100-ht130',
            ),
            array(
                'model' => 'HD100/HD130',
                'desc'  => $is_en ? '4" Direct Thermal Label Printer' : '4" In nhiệt trực tiếp Máy in tem nhãn',
                'img'   => $sol_img_base . 'logistics/hd100.jpg',
                'slug'  => '4-inch-direct-thermal-label-printer-hd100-hd130',
            ),
            array(
                'model' => 'LPQ80',
                'desc'  => $is_en ? '3" Thermal Label Printer' : '3" Máy in tem nhãn nhiệt',
                'img'   => $sol_img_base . 'logistics/lpq80.jpg',
                'slug'  => '3-inch-thermal-label-printer-lpq80',
            ),
            array(
                'model' => 'HD2000',
                'desc'  => $is_en ? '4" Thermal Label Printer' : '4" Máy in tem nhãn nhiệt',
                'img'   => $sol_img_base . 'logistics/hd2000.png',
                'slug'  => '4-inch-thermal-label-printer-hd2000',
            ),
        ),
    ),
    'healthcare' => array(
        'slugs'         => ['healthcare-industry', 'healthcare-industry-en'],
        'title'         => $is_en ? 'Healthcare Industry' : 'Ngành Y tế & Giám định Bảo hiểm',
        'banner'        => $sol_img_base . 'healthcare/banner.jpg',
        'icons'         => array(
            array('src' => $sol_img_base . 'healthcare/icon1.png', 'alt' => 'Hospital Equipment'),
            array('src' => $sol_img_base . 'healthcare/icon2.png', 'alt' => 'Drug Barcodes'),
            array('src' => $sol_img_base . 'healthcare/icon3.png', 'alt' => 'Case Records'),
        ),
        'intro'         => $is_en ? array(
            'Adapt to the labels and receipts printing of hospital equipment, barcodes, drugs, wards and case records',
            'simplifying process and achieving efficient management',
        ) : array(
            'Đáp ứng in tem nhãn và phiếu cho thiết bị bệnh viện, mã vạch thuốc, phòng bệnh và hồ sơ bệnh án',
            'đơn giản hóa quy trình và nâng cao hiệu quả quản lý y tế',
        ),
        'section_title' => $is_en ? 'Healthcare Industry PRODUCTS' : 'SẢN PHẨM NGÀNH Y TẾ',
        'products'      => array(
            array(
                'model' => 'LPQ58',
                'desc'  => $is_en ? '2" Thermal Label Printer' : '2" Máy in tem nhãn nhiệt',
                'img'   => $sol_img_base . 'healthcare/lpq58.jpg',
                'slug'  => '2-inch-thermal-label-printer-lpq58',
            ),
            array(
                'model' => 'Alpha',
                'desc'  => $is_en ? '4" Thermal Transfer Label Printer' : '4" Truyền nhiệt gián tiếp (Ribbon) Máy in tem nhãn',
                'img'   => $sol_img_base . 'healthcare/alpha.jpg',
                'slug'  => '4-inch-thermal-transfer-label-printer-alpha',
            ),
            array(
                'model' => 'Prime',
                'desc'  => $is_en ? '4" Thermal Transfer Label Printer' : '4" Truyền nhiệt gián tiếp (Ribbon) Máy in tem nhãn',
                'img'   => $sol_img_base . 'healthcare/prime.jpg',
                'slug'  => '4-inch-thermal-transfer-label-printer-prime',
            ),
            array(
                'model' => 'Elite',
                'desc'  => $is_en ? '4" Thermal Transfer Label Printer' : '4" Truyền nhiệt gián tiếp (Ribbon) Máy in tem nhãn',
                'img'   => $sol_img_base . 'healthcare/elite.jpg',
                'slug'  => '4-inch-thermal-transfer-label-printer-elite',
            ),
        ),
    ),
);

while (have_posts()) : the_post();
    $slug = get_post_field('post_name', get_the_ID());
    $active_ind = null;
    foreach ($industries_data as $ind_data) {
        if (in_array($slug, $ind_data['slugs'], true)) {
            $active_ind = $ind_data;
            break;
        }
    }

    if ($active_ind !== null) :
?>
<main class="hprt-solution-detail-page">
    <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/solution-detail.css?v=1.0'); ?>">

    <div class="g-bannerBoxLink h750" style="background-image: url('<?php echo esc_url($active_ind['banner']); ?>');">
        <div class="menu">
            <?php foreach ($industry_tabs as $tab) :
                $is_on = in_array($slug, $tab['slugs'], true);
            ?>
                <a href="<?php echo esc_url($tab['url']); ?>" class="<?php echo $is_on ? 'on' : ''; ?>"><?php echo esc_html($tab['label']); ?></a>
            <?php endforeach; ?>
        </div>
        <div class="box">
            <h2><?php echo esc_html($active_ind['title']); ?></h2>
            <div class="icon-box">
                <?php foreach ($active_ind['icons'] as $ic) : ?>
                    <div class="icon-item">
                        <img src="<?php echo esc_url($ic['src']); ?>" alt="<?php echo esc_attr($ic['alt']); ?>">
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="intro">
                <?php foreach ($active_ind['intro'] as $line) : ?>
                    <p><?php echo esc_html($line); ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <section class="container-fluid uc-solutionDetail-1 uc-bg">
        <div class="container">
            <div class="row">
                <div class="col-24 g-titleLine">
                    <?php echo esc_html($active_ind['section_title']); ?>
                </div>
            </div>
            <div class="list">
                <?php foreach ($active_ind['products'] as $prod) :
                    $prod_url = $hprt_sol_prod_url($prod['slug']);
                ?>
                    <div class="item">
                        <h3><a href="<?php echo esc_url($prod_url); ?>"><?php echo esc_html($prod['model']); ?></a></h3>
                        <div class="txt2"><?php echo esc_html($prod['desc']); ?></div>
                        <div class="img-box">
                            <a href="<?php echo esc_url($prod_url); ?>">
                                <img src="<?php echo esc_url($prod['img']); ?>" alt="<?php echo esc_attr($prod['model'] . ' - ' . $prod['desc']); ?>" loading="lazy">
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php
    else :
        hprt_vn_breadcrumbs();
?>
<section class="container-fluid uc-solution-1 uc-bg">
    <div class="container">
        <div class="row">
            <div class="col-24">
                <div class="g-title">
                    <h2><?php the_title(); ?></h2>
                </div>
                <div class="con" style="font-size:15px;line-height:1.8;">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
    endif;
endwhile;
get_footer();
