<?php
/**
 * WP-CLI Importer for HPRT Việt Nam (hprt.com.vn).
 * Usage: wp eval-file /var/www/html/hprt-scripts/wp-import.php
 */

if (!defined('ABSPATH')) {
    exit(1);
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

define('HPRT_IMPORT_DATA_DIR', '/var/www/html/hprt-data');
$data_dir = HPRT_IMPORT_DATA_DIR;
if (!is_dir($data_dir)) {
    WP_CLI::error("Data directory not found: {$data_dir}");
}

function hprt_import_local_image(string $rel_path, int $parent_post_id, string $title = ''): int {
    $data_dir = HPRT_IMPORT_DATA_DIR;
    $rel_clean = ltrim(str_replace('data/', '', $rel_path), '/');
    $src_file = $data_dir . '/' . $rel_clean;
    if (!file_exists($src_file)) {
        return 0;
    }

    // Check if already imported
    $existing = get_posts([
        'post_type'      => 'attachment',
        'posts_per_page' => 1,
        'meta_key'       => '_hprt_src_rel',
        'meta_value'     => $rel_clean,
        'fields'         => 'ids',
    ]);
    if (!empty($existing)) {
        return (int) $existing[0];
    }

    $upload_dir = wp_upload_dir();
    $sub_dir = $upload_dir['basedir'] . '/hprt';
    if (!is_dir($sub_dir)) {
        wp_mkdir_p($sub_dir);
    }

    $filename = basename($src_file);
    $unique_name = wp_unique_filename($sub_dir, $filename);
    $dest_file = $sub_dir . '/' . $unique_name;
    if (!@copy($src_file, $dest_file)) {
        return 0;
    }

    $filetype = wp_check_filetype($unique_name, null);
    $attachment = [
        'guid'           => $upload_dir['baseurl'] . '/hprt/' . $unique_name,
        'post_mime_type' => $filetype['type'] ?: 'image/jpeg',
        'post_title'     => $title ?: pathinfo($unique_name, PATHINFO_FILENAME),
        'post_content'   => '',
        'post_status'    => 'inherit',
    ];
    $attach_id = wp_insert_attachment($attachment, $dest_file, $parent_post_id);
    if (is_wp_error($attach_id) || !$attach_id) {
        return 0;
    }

    $attach_data = wp_generate_attachment_metadata($attach_id, $dest_file);
    wp_update_attachment_metadata($attach_id, $attach_data);
    update_post_meta($attach_id, '_hprt_src_rel', $rel_clean);
    return (int) $attach_id;
}

// 1. Import Categories
WP_CLI::log('Importing HPRT categories...');
$categories = json_decode(file_get_contents($data_dir . '/categories.json'), true) ?: [];
$cat_term_map = [];
foreach ($categories as $cat) {
    $slug = sanitize_title($cat['slug']);
    $term = get_term_by('slug', $slug, 'hprt_category');
    if (!$term) {
        $res = wp_insert_term($cat['name_vn'], 'hprt_category', [
            'slug'        => $slug,
            'description' => $cat['description_vn'] ?? '',
        ]);
        if (!is_wp_error($res)) {
            $term_id = (int) $res['term_id'];
        } else {
            continue;
        }
    } else {
        $term_id = (int) $term->term_id;
        wp_update_term($term_id, 'hprt_category', [
            'name'        => $cat['name_vn'],
            'description' => $cat['description_vn'] ?? '',
        ]);
    }
    update_term_meta($term_id, '_hprt_cat_order', (int) ($cat['order'] ?? 99));
    $cat_term_map[$slug] = $term_id;
}
WP_CLI::log('Categories ready: ' . count($cat_term_map));

// 2. Import Products
$products = json_decode(file_get_contents($data_dir . '/products.json'), true) ?: [];
$multimex = json_decode(@file_get_contents($data_dir . '/multimex_hprt.json'), true) ?: [];
$mx_urls = [];
foreach (($multimex['products'] ?? []) as $mxp) {
    $mx_urls[strtolower($mxp['title'])] = $mxp['url'];
}

$featured_models = ['TP80K', 'TP808', 'TP80N-H', 'N41', 'HM-A300', 'iT4X', 'HD100', 'KP806 PLUS'];
$total = count($products);
WP_CLI::log("Importing {$total} HPRT products...");

foreach ($products as $idx => $p) {
    $wp_slug = sanitize_title($p['wp_slug'] ?? $p['slug']);
    $existing = get_posts([
        'post_type'      => 'hprt_product',
        'posts_per_page' => 1,
        'meta_key'       => '_hprt_source_slug',
        'meta_value'     => $p['slug'],
        'post_status'    => 'any',
        'fields'         => 'ids',
    ]);

    $post_data = [
        'post_type'    => 'hprt_product',
        'post_title'   => $p['title_vn'] ?: $p['model_code'],
        'post_name'    => $wp_slug,
        'post_excerpt' => $p['short_tagline_vn'] ?? '',
        'post_status'  => 'publish',
    ];

    if (!empty($existing)) {
        $post_data['ID'] = (int) $existing[0];
        $post_id = wp_update_post($post_data);
    } else {
        $post_id = wp_insert_post($post_data);
    }
    if (is_wp_error($post_id) || !$post_id) {
        continue;
    }

    update_post_meta($post_id, '_hprt_source_slug', $p['slug']);
    update_post_meta($post_id, '_hprt_model_code', $p['model_code'] ?? '');
    update_post_meta($post_id, '_hprt_tagline', $p['short_tagline_vn'] ?? '');
    update_post_meta($post_id, '_hprt_badge', $p['badge'] ?? '');
    update_post_meta($post_id, '_hprt_warranty_months', 12);
    update_post_meta($post_id, '_hprt_highlights', $p['highlights_vn'] ?? []);
    update_post_meta($post_id, '_hprt_specs_json', wp_json_encode($p['specs'] ?? [], JSON_UNESCAPED_UNICODE));
    update_post_meta($post_id, '_hprt_downloads_json', wp_json_encode($p['downloads'] ?? [], JSON_UNESCAPED_UNICODE));
    update_post_meta($post_id, '_hprt_overview_imgs', $p['overview_images_remote'] ?? []);

    $is_feat = in_array(strtoupper(trim($p['model_code'] ?? '')), array_map('strtoupper', $featured_models), true) || ($p['badge'] ?? '') === 'Nổi bật';
    update_post_meta($post_id, '_hprt_featured', $is_feat ? '1' : '0');

    // Match Multimex URL if model appears in Multimex
    foreach ($mx_urls as $mx_title => $mx_url) {
        if ($p['model_code'] && stripos($mx_title, explode('/', $p['model_code'])[0]) !== false) {
            update_post_meta($post_id, '_hprt_multimex_url', $mx_url);
            break;
        }
    }

    // Assign category
    $cat_slug = $p['category_slug'] ?? '';
    if ($cat_slug && isset($cat_term_map[$cat_slug])) {
        wp_set_object_terms($post_id, [$cat_term_map[$cat_slug]], 'hprt_category');
    }

    // Import local gallery images
    $gallery_ids = [];
    foreach (($p['gallery_local'] ?? []) as $g_idx => $rel_img) {
        $aid = hprt_import_local_image($rel_img, $post_id, ($p['model_code'] ?? 'HPRT') . ' - ' . ($g_idx + 1));
        if ($aid) {
            $gallery_ids[] = $aid;
        }
    }
    if (!empty($gallery_ids)) {
        set_post_thumbnail($post_id, $gallery_ids[0]);
        update_post_meta($post_id, '_hprt_gallery_ids', $gallery_ids);
    }

    if (($idx + 1) % 25 === 0 || ($idx + 1) === $total) {
        WP_CLI::log(sprintf('  Imported %d/%d products', $idx + 1, $total));
    }
}

// 3. Import Industry Solutions
WP_CLI::log('Importing Industry Solutions...');
$solutions = json_decode(@file_get_contents($data_dir . '/solutions.json'), true) ?: [];
$sol_extra_bodies = [
    'catering-industry' => "<h2>Thách thức trong ngành Nhà hàng &amp; Chuỗi F&amp;B tại Việt Nam</h2><p>Giờ cao điểm tại các nhà hàng, quán trà sữa và mô hình bếp mở đòi hỏi máy in order bếp và máy in tem dán ly hoạt động ổn định, không kẹt giấy, chống dầu mỡ và độ ẩm cao.</p><h2>Thiết bị HPRT đề xuất bởi Multimex</h2><ul><li><strong>KP806 PLUS:</strong> Máy in hóa đơn bếp chống nước, báo âm thanh &amp; đèn LED khi có đơn mới.</li><li><strong>TP808 / TP80K:</strong> Máy in hóa đơn thu ngân tốc độ 230–260mm/s, hỗ trợ LAN/Wi-Fi/Bluetooth.</li><li><strong>LPQ80 / D35:</strong> Máy in tem dán ly trà sữa, tem topping sắc nét.</li></ul>",
    'retail-industry'   => "<h2>Tối ưu trải nghiệm thanh toán tại Siêu thị &amp; Chuỗi Bán lẻ</h2><p>Từ cửa hàng tiện lợi đến đại siêu thị, bộ đôi máy in hóa đơn HPRT TP80N-H / TP809, cân điện tử in tem AI và máy quét mã vạch 2D giúp rút ngắn 40% thời gian chờ tại quầy thu ngân.</p>",
    'logistics-industry'=> "<h2>Giải pháp in vận đơn &amp; kiểm kho cho Logistics – TMĐT</h2><p>Đáp ứng khối lượng hàng ngàn đơn hàng mỗi ngày tại kho trung chuyển, sàn TMĐT và đơn vị giao nhận với dòng máy in đơn N41, máy in công nghiệp iT4X và PDA kiểm kho Android.</p>",
    'healthcare-industry'=>"<h2>Chuẩn hóa định danh bệnh nhân &amp; xét nghiệm Y tế</h2><p>HPRT cung cấp máy in vòng đeo tay bệnh nhân, máy in tem ống nghiệm chịu nhiệt/dung môi độ phân giải 300 dpi và máy quét mã vạch y tế chuyên dụng.</p>",
];
foreach ($solutions as $s) {
    $slug = sanitize_title($s['slug']);
    $ex = get_page_by_path($slug, OBJECT, 'hprt_solution');
    $body = $sol_extra_bodies[$slug] ?? '<p>' . esc_html($s['summary_vn']) . '</p>';
    $args = [
        'post_type'    => 'hprt_solution',
        'post_title'   => $s['title_vn'],
        'post_name'    => $slug,
        'post_excerpt' => $s['summary_vn'],
        'post_content' => $body,
        'post_status'  => 'publish',
    ];
    if ($ex) {
        $args['ID'] = $ex->ID;
        wp_update_post($args);
    } else {
        wp_insert_post($args);
    }
}

// 4. Create Core Pages & Set Homepage / News Page
$pages = [
    'trang-chu' => ['title' => 'Trang chủ', 'template' => ''],
    'gioi-thieu' => ['title' => 'Về HPRT & Multimex Việt Nam', 'template' => 'pages/page-about.php'],
    'thuong-hieu' => ['title' => 'Thương hiệu HPRT', 'template' => 'pages/page-brands.php'],
    'ho-tro-tai-ve' => ['title' => 'Hỗ trợ & Tải Driver', 'template' => 'pages/page-downloads.php'],
    'tin-tuc' => ['title' => 'Tin tức & Dự án tại Việt Nam', 'template' => ''],
    'lien-he' => ['title' => 'Liên hệ & Chi nhánh Multimex', 'template' => 'pages/page-contact.php'],
    'chinh-sach-bao-mat' => ['title' => 'Chính sách bảo mật', 'template' => 'pages/page-legal.php'],
    'dieu-khoan-su-dung' => ['title' => 'Điều khoản sử dụng', 'template' => 'pages/page-legal.php'],
];
$page_ids = [];
foreach ($pages as $slug => $cfg) {
    $ex = get_page_by_path($slug, OBJECT, 'page');
    $p_args = [
        'post_type'   => 'page',
        'post_title'  => $cfg['title'],
        'post_name'   => $slug,
        'post_status' => 'publish',
    ];
    if ($ex) {
        $p_args['ID'] = $ex->ID;
        $pid = wp_update_post($p_args);
    } else {
        $pid = wp_insert_post($p_args);
    }
    if ($cfg['template']) {
        update_post_meta($pid, '_wp_page_template', $cfg['template']);
    }
    $page_ids[$slug] = $pid;
}

if (!empty($page_ids['trang-chu'])) {
    update_option('show_on_front', 'page');
    update_option('page_on_front', $page_ids['trang-chu']);
}
if (!empty($page_ids['tin-tuc'])) {
    update_option('page_for_posts', $page_ids['tin-tuc']);
}

// 5. Seed Localized Vietnam News & Projects Posts (aligned with exhibition/product/recognition visuals)
$vn_posts = [
    [
        'slug'    => 'multimex-phan-phoi-chinh-thuc-may-in-hoa-don-hprt-tai-viet-nam',
        'title'   => 'HPRT & Multimex Việt Nam giới thiệu hệ sinh thái máy in hóa đơn & tem nhãn tại triển lãm',
        'excerpt' => 'Hệ thống 3 văn phòng Multimex tại Hà Nội, Đà Nẵng và TP.HCM đảm bảo nguồn hàng HPRT sẵn kho, chứng từ CO/CQ đầy đủ và hỗ trợ kỹ thuật trực tiếp.',
        'content' => '<p>Công Ty TNHH Thương Mại Và Dịch Vụ Tổng Hợp Multimex Việt Nam hiện phân phối trọn bộ danh mục máy in hóa đơn nhiệt POS, máy in mã vạch tem nhãn, máy quét 1D/2D và thiết bị kiểm kho HPRT phục vụ thị trường Việt Nam.</p><p>Khách hàng doanh nghiệp và đại lý khi mua sắm qua hệ thống chính thức HPRT Việt Nam được hưởng chế độ bảo hành chính hãng 12 tháng, hỗ trợ cài đặt Driver/SDK tích hợp phần mềm quản lý bán hàng, ERP và kho vận.</p>',
    ],
    [
        'slug'    => 'hprt-tp80nc-h-tp80k-giai-phap-in-hoa-don-nhiet-80mm-cho-chuoi-fb',
        'title'   => 'Thiết bị in ảnh di động & máy ảnh lấy liền HPRT thu hút khách hàng trẻ Việt Nam',
        'excerpt' => 'Bên cạnh dòng máy in POS TP80K/TP808 và tem nhãn N41, các dòng máy in ảnh bỏ túi không mực ZINK của HPRT ngày càng phổ biến tại Việt Nam.',
        'content' => '<p>Dòng sản phẩm tiêu dùng thông minh của HPRT kết nối Bluetooth qua ứng dụng di động giúp in ảnh tức thì sắc nét, đồng thời song hành cùng danh mục thiết bị POS và mã vạch chuyên dụng do Multimex phân phối.</p>',
    ],
    [
        'slug'    => 'huong-dan-chon-may-in-tem-nhan-ma-vach-phu-hop-cho-kho-van-tmdt',
        'title'   => 'HPRT vinh danh Thương hiệu được người tiêu dùng tin cậy 2026 & cam kết chất lượng tại Việt Nam',
        'excerpt' => 'Với hơn 700 bằng sáng chế và 56 dây chuyền sản xuất, HPRT cùng đại lý Multimex cam kết mang đến thiết bị in ấn đạt chuẩn quốc tế.',
        'content' => '<p>Sự kết hợp giữa năng lực sản xuất quy mô lớn của HPRT và dịch vụ bảo hành – tư vấn giải pháp bản địa của Multimex Việt Nam giúp doanh nghiệp tối ưu chi phí đầu tư và vận hành bền bỉ.</p>',
    ],
];
foreach ($vn_posts as $vp) {
    $ex = get_page_by_path($vp['slug'], OBJECT, 'post');
    $p_args = [
        'post_type'    => 'post',
        'post_title'   => $vp['title'],
        'post_name'    => $vp['slug'],
        'post_excerpt' => $vp['excerpt'],
        'post_content' => $vp['content'],
        'post_status'  => 'publish',
    ];
    if ($ex) {
        $p_args['ID'] = $ex->ID;
        wp_update_post($p_args);
    } else {
        wp_insert_post($p_args);
    }
}

// 6. Set Permalinks & Flush
update_option('permalink_structure', '/%postname%/');
update_option('blogname', 'HPRT Việt Nam – Phân phối chính thức bởi Multimex');
update_option('blogdescription', 'Website chính thức HPRT Việt Nam – Máy in hóa đơn, máy in mã vạch, máy quét & giải pháp in ấn thông minh');
flush_rewrite_rules();

WP_CLI::success('HPRT Việt Nam import & setup completed successfully!');
