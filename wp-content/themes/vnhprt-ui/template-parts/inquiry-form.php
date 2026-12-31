<?php
/**
 * Shared Bilingual Inquiry Form (matches HPRT "SEND INQUIRY NOW" layout + dynamic Admin branch & AJAX submission).
 */

if (!defined('ABSPATH')) {
    exit;
}

$lang            = function_exists('hprt_lang') ? hprt_lang() : 'vi';
$is_en           = ($lang === 'en');
$title           = isset($args['title']) && $args['title'] !== ''
    ? (string) $args['title']
    : ($is_en ? 'SEND INQUIRY NOW' : 'GỬI YÊU CẦU TƯ VẤN NGAY');
$default_product = isset($args['default_product']) ? (string) $args['default_product'] : '';
$section_id      = isset($args['section_id']) ? (string) $args['section_id'] : '';
$form_uid        = wp_unique_id('hprt-inq-');

$inquiry_types = $is_en
    ? array(
        'Request for Information' => 'Request for Information',
        'Become a Partner'        => 'Become a Partner',
        'Technical Support'       => 'Technical Support',
        'Customer Service'        => 'Customer Service',
        'Technical Development'   => 'Technical Development (OEM/ODM)',
        'Other'                   => 'Other',
    )
    : array(
        'Yêu cầu báo giá sản phẩm' => 'Yêu cầu thông tin & Báo giá',
        'Trở thành đối tác'        => 'Trở thành đại lý phân phối',
        'Hỗ trợ kỹ thuật'          => 'Hỗ trợ kỹ thuật & Bảo hành',
        'Dịch vụ khách hàng'       => 'Dịch vụ khách hàng',
        'Hợp tác OEM/ODM'          => 'Hợp tác phát triển kỹ thuật (OEM/ODM)',
        'Khác'                     => 'Khác',
    );

$product_types = $is_en
    ? array(
        'POS Printer'                 => 'POS Printer',
        'Label Printer'               => 'Label Printer',
        'Mobile Printer'              => 'Mobile Printer',
        'Barcode Scanner'             => 'Barcode Scanner',
        'A4 Printer'                  => 'A4 Printer',
        'Photo Printer'               => 'Photo Printer',
        'Instant Camera'              => 'Instant Camera',
        'TTO Printer'                 => 'TTO Printer',
        'Digital Textile Printer'     => 'Digital Textile Printer',
        '3D Printer'                  => '3D Printer',
        'PDA'                         => 'PDA',
        'Commercial Scale'            => 'Commercial Scale',
        'Weighing & Packaging Machine'=> 'Weighing & Packaging Machine',
        'Printer Mechanism'           => 'Printer Mechanism',
        'Other'                       => 'Other',
    )
    : array(
        'Máy in hóa đơn POS'          => 'Máy in hóa đơn POS',
        'Máy in mã vạch & tem nhãn'   => 'Máy in mã vạch & tem nhãn',
        'Máy in di động'              => 'Máy in di động',
        'Máy quét mã vạch'            => 'Máy quét mã vạch',
        'Máy in A4 di động'           => 'Máy in A4 di động',
        'Máy in ảnh'                  => 'Máy in ảnh',
        'Máy ảnh chụp lấy liền'       => 'Máy ảnh chụp lấy liền',
        'Máy in truyền nhiệt TTO'     => 'Máy in truyền nhiệt TTO',
        'Máy in dệt kỹ thuật số'      => 'Máy in dệt kỹ thuật số',
        'Máy in 3D công nghiệp'       => 'Máy in 3D công nghiệp',
        'Thiết bị kiểm kho PDA'       => 'Thiết bị kiểm kho PDA',
        'Cân điện tử thương mại'      => 'Cân điện tử thương mại',
        'Máy cân & đóng gói'          => 'Máy cân & đóng gói',
        'Cơ chế máy in (Mechanism)'   => 'Cơ chế máy in (Mechanism)',
        'Khác'                        => 'Khác',
    );

if ($default_product !== '' && !isset($product_types[$default_product])) {
    $product_types = array($default_product => $default_product) + $product_types;
}
?>
<style>
.hprt-std-inquiry {
    background: #f5f5f5;
    padding: 56px 16px 64px;
    width: 100%;
    box-sizing: border-box;
}
.hprt-std-inquiry__inner {
    max-width: 1120px;
    margin: 0 auto;
}
.hprt-std-inquiry__title {
    text-align: center;
    color: #f36f2f;
    font-size: 20px;
    font-weight: 700;
    letter-spacing: 0.4px;
    text-transform: uppercase;
    margin: 0 0 34px;
}
.hprt-std-inquiry__row {
    display: flex;
    align-items: flex-start;
    margin-bottom: 16px;
}
.hprt-std-inquiry__label {
    width: 185px;
    flex: 0 0 185px;
    padding-top: 10px;
    padding-right: 16px;
    font-size: 14px;
    font-weight: 400;
    color: #333;
    box-sizing: border-box;
}
.hprt-std-inquiry__label .req {
    color: #f36f2f;
    margin-left: 2px;
}
.hprt-std-inquiry__control {
    flex: 1;
    min-width: 0;
}
.hprt-std-inquiry__control input[type="text"],
.hprt-std-inquiry__control input[type="tel"],
.hprt-std-inquiry__control input[type="email"],
.hprt-std-inquiry__control select,
.hprt-std-inquiry__control textarea {
    width: 100%;
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 2px;
    padding: 0 14px;
    font-size: 14px;
    color: #333;
    box-sizing: border-box;
    outline: none;
    transition: border-color 0.2s;
    font-family: inherit;
}
.hprt-std-inquiry__control input[type="text"],
.hprt-std-inquiry__control input[type="tel"],
.hprt-std-inquiry__control input[type="email"],
.hprt-std-inquiry__control select {
    height: 44px;
    line-height: 44px;
}
.hprt-std-inquiry__control textarea {
    min-height: 120px;
    padding: 12px 14px;
    resize: vertical;
    line-height: 1.5;
}
.hprt-std-inquiry__control input:focus,
.hprt-std-inquiry__control select:focus,
.hprt-std-inquiry__control textarea:focus {
    border-color: #f36f2f;
}
.hprt-std-inquiry__submit {
    background: #f36f2f;
    color: #fff;
    border: none;
    border-radius: 2px;
    min-width: 140px;
    height: 44px;
    padding: 0 28px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.hprt-std-inquiry__submit:hover {
    background: #d95a1e;
}
.hprt-std-inquiry .hprt-ajax-feedback {
    margin-top: 12px;
    font-size: 14px;
}
@media (max-width: 767px) {
    .hprt-std-inquiry {
        padding: 40px 14px 48px;
    }
    .hprt-std-inquiry__row {
        flex-direction: column;
        margin-bottom: 14px;
    }
    .hprt-std-inquiry__label {
        width: 100%;
        flex: none;
        padding-top: 0;
        padding-right: 0;
        margin-bottom: 6px;
    }
    .hprt-std-inquiry__control {
        width: 100%;
    }
}
</style>

<section class="hprt-std-inquiry"<?php echo $section_id !== '' ? ' id="' . esc_attr($section_id) . '"' : ''; ?>>
    <div class="hprt-std-inquiry__inner">
        <h2 class="hprt-std-inquiry__title"><?php echo esc_html($title); ?></h2>

        <form class="hprt-ajax-quote-form" method="post">
            <input type="hidden" name="action" value="hprt_submit_quote">
            <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">

            <div class="hprt-std-inquiry__row">
                <label class="hprt-std-inquiry__label" for="<?php echo esc_attr($form_uid); ?>-topic">
                    <?php echo $is_en ? 'Inquiry Type:' : 'Loại yêu cầu:'; ?><span class="req">*</span>
                </label>
                <div class="hprt-std-inquiry__control">
                    <select id="<?php echo esc_attr($form_uid); ?>-topic" name="topic" required>
                        <option value=""><?php echo $is_en ? '- Select inquiry type -' : '- Chọn loại yêu cầu -'; ?></option>
                        <?php foreach ($inquiry_types as $val => $lbl) : ?>
                            <option value="<?php echo esc_attr($val); ?>"><?php echo esc_html($lbl); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="hprt-std-inquiry__row">
                <label class="hprt-std-inquiry__label" for="<?php echo esc_attr($form_uid); ?>-product">
                    <?php echo $is_en ? 'Product Type:' : 'Loại sản phẩm:'; ?>
                </label>
                <div class="hprt-std-inquiry__control">
                    <select id="<?php echo esc_attr($form_uid); ?>-product" name="product_name">
                        <option value=""><?php echo $is_en ? '- Select product type -' : '- Chọn loại sản phẩm -'; ?></option>
                        <?php foreach ($product_types as $val => $lbl) : ?>
                            <option value="<?php echo esc_attr($val); ?>" <?php selected($default_product, $val); ?>><?php echo esc_html($lbl); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="hprt-std-inquiry__row">
                <label class="hprt-std-inquiry__label" for="<?php echo esc_attr($form_uid); ?>-name">
                    <?php echo $is_en ? 'Name:' : 'Họ và tên:'; ?><span class="req">*</span>
                </label>
                <div class="hprt-std-inquiry__control">
                    <input id="<?php echo esc_attr($form_uid); ?>-name" type="text" name="full_name" required>
                </div>
            </div>

            <div class="hprt-std-inquiry__row">
                <label class="hprt-std-inquiry__label" for="<?php echo esc_attr($form_uid); ?>-phone">
                    <?php echo $is_en ? 'Phone Number:' : 'Số điện thoại:'; ?>
                </label>
                <div class="hprt-std-inquiry__control">
                    <input id="<?php echo esc_attr($form_uid); ?>-phone" type="tel" name="phone" pattern="[0-9+\-\s\(\).]{8,15}" placeholder="<?php echo esc_attr($is_en ? 'Enter your phone number' : 'Nhập số điện thoại của bạn'); ?>">
                </div>
            </div>

            <div class="hprt-std-inquiry__row">
                <label class="hprt-std-inquiry__label" for="<?php echo esc_attr($form_uid); ?>-email">
                    Email:<span class="req">*</span>
                </label>
                <div class="hprt-std-inquiry__control">
                    <input id="<?php echo esc_attr($form_uid); ?>-email" type="email" name="email" required placeholder="<?php echo esc_attr($is_en ? 'Business email preferred' : 'Ưu tiên email doanh nghiệp'); ?>">
                </div>
            </div>

            <div class="hprt-std-inquiry__row">
                <label class="hprt-std-inquiry__label" for="<?php echo esc_attr($form_uid); ?>-branch">
                    <?php echo $is_en ? 'Support Branch:' : 'Chi nhánh tiếp nhận:'; ?>
                </label>
                <div class="hprt-std-inquiry__control">
                    <select id="<?php echo esc_attr($form_uid); ?>-branch" name="branch" required>
                        <?php if (function_exists('hprt_vn_render_branch_options')) { hprt_vn_render_branch_options(true); } ?>
                    </select>
                </div>
            </div>

            <div class="hprt-std-inquiry__row">
                <label class="hprt-std-inquiry__label" for="<?php echo esc_attr($form_uid); ?>-company">
                    <?php echo $is_en ? 'Company Name :' : 'Tên công ty :'; ?>
                </label>
                <div class="hprt-std-inquiry__control">
                    <input id="<?php echo esc_attr($form_uid); ?>-company" type="text" name="company">
                </div>
            </div>

            <div class="hprt-std-inquiry__row">
                <label class="hprt-std-inquiry__label" for="<?php echo esc_attr($form_uid); ?>-message">
                    <?php echo $is_en ? 'Message:' : 'Nội dung yêu cầu:'; ?><span class="req">*</span>
                </label>
                <div class="hprt-std-inquiry__control">
                    <textarea id="<?php echo esc_attr($form_uid); ?>-message" name="message" required></textarea>
                </div>
            </div>

            <div class="hprt-std-inquiry__row">
                <span class="hprt-std-inquiry__label">&nbsp;</span>
                <div class="hprt-std-inquiry__control">
                    <button type="submit" class="hprt-std-inquiry__submit"><?php echo $is_en ? 'Send' : 'Gửi yêu cầu'; ?></button>
                    <div class="hprt-ajax-feedback"></div>
                </div>
            </div>
        </form>
    </div>
</section>
