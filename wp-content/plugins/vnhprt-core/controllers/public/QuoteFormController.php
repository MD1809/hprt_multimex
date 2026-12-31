<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_ajax_hprt_submit_quote', 'hprt_vn_handle_quote_submission');
add_action('wp_ajax_nopriv_hprt_submit_quote', 'hprt_vn_handle_quote_submission');

function hprt_vn_handle_quote_submission(): void {
    check_ajax_referer('hprt_vn_quote_nonce', 'nonce');

    $name      = sanitize_text_field($_POST['full_name'] ?? '');
    $phone     = sanitize_text_field($_POST['phone'] ?? '');
    $raw_email = trim(wp_unslash((string) ($_POST['email'] ?? '')));
    $email     = sanitize_email($raw_email);
    $company   = sanitize_text_field($_POST['company'] ?? '');
    $topic     = sanitize_text_field($_POST['topic'] ?? 'Yêu cầu báo giá sản phẩm');
    $product   = sanitize_text_field($_POST['product_name'] ?? '');
    $branch    = sanitize_text_field($_POST['branch'] ?? 'Hà Nội');
    $message   = trim(sanitize_textarea_field($_POST['message'] ?? ''));

    if ($name === '' || ($phone === '' && $raw_email === '')) {
        wp_send_json_error(['message' => 'Vui lòng nhập họ tên và số điện thoại hoặc email liên hệ.'], 400);
    }

    if ($phone !== '' && !preg_match('/^[0-9+\-\s().]{8,15}$/', $phone)) {
        wp_send_json_error(['message' => 'Số điện thoại không hợp lệ. Vui lòng nhập 8–15 chữ số.'], 400);
    }

    if ($raw_email !== '' && (!is_email($raw_email) || $email === '')) {
        wp_send_json_error(['message' => 'Địa chỉ email không hợp lệ.'], 400);
    }

    if ($message === '') {
        wp_send_json_error(['message' => 'Vui lòng nhập nội dung yêu cầu.'], 400);
    }

    $title = sprintf('[%s] %s - %s', $branch, $name, $product ?: $topic);
    $body  = "Họ tên: {$name}\nCông ty: {$company}\nĐiện thoại: {$phone}\nEmail: {$email}\nChủ đề: {$topic}\nSản phẩm quan tâm: {$product}\nChi nhánh tiếp nhận: {$branch}\n\nNội dung chi tiết:\n{$message}";

    $inquiry_id = wp_insert_post([
        'post_type'    => 'hprt_inquiry',
        'post_title'   => $title,
        'post_content' => $body,
        'post_status'  => 'publish',
    ]);

    if (is_wp_error($inquiry_id)) {
        wp_send_json_error(['message' => 'Không thể lưu yêu cầu lúc này. Vui lòng gọi Hotline Multimex.'], 500);
    }

    update_post_meta($inquiry_id, '_hprt_inq_phone', $phone);
    update_post_meta($inquiry_id, '_hprt_inq_email', $email);
    update_post_meta($inquiry_id, '_hprt_inq_company', $company);
    update_post_meta($inquiry_id, '_hprt_inq_topic', $topic);
    update_post_meta($inquiry_id, '_hprt_inq_product', $product ?: $topic);
    update_post_meta($inquiry_id, '_hprt_inq_branch', $branch);

    $info = hprt_vn_company_info();
    @wp_mail($info['email'], '[HPRT Việt Nam] ' . $title, $body);

    wp_send_json_success([
        'message' => 'Cảm ơn Quý khách! Yêu cầu tư vấn & báo giá đã được gửi tới Multimex Việt Nam (' . esc_html($branch) . '). Chuyên viên kinh doanh sẽ phản hồi trong thời gian sớm nhất.',
        'id'      => $inquiry_id,
    ]);
}

add_action('wp_ajax_hprt_subscribe_newsletter', 'hprt_vn_handle_newsletter_subscription');
add_action('wp_ajax_nopriv_hprt_subscribe_newsletter', 'hprt_vn_handle_newsletter_subscription');

function hprt_vn_handle_newsletter_subscription(): void {
    check_ajax_referer('hprt_vn_quote_nonce', 'nonce');

    $email = sanitize_email((string) ($_POST['email'] ?? ''));
    if ($email === '' || !is_email($email)) {
        wp_send_json_error(['message' => 'Vui lòng nhập địa chỉ email hợp lệ.'], 400);
    }

    $existing = get_posts([
        'post_type'      => 'hprt_inquiry',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'meta_query'     => [
            ['key' => '_hprt_inq_email', 'value' => $email],
            ['key' => '_hprt_inq_product', 'value' => 'Đăng ký nhận tin'],
        ],
    ]);
    if (!empty($existing)) {
        wp_send_json_success(['message' => 'Email này đã đăng ký nhận tin từ HPRT Việt Nam trước đó!']);
    }

    $sub_id = wp_insert_post([
        'post_type'    => 'hprt_inquiry',
        'post_title'   => '[Đăng ký nhận tin] ' . $email,
        'post_content' => "Email đăng ký nhận tin: {$email}",
        'post_status'  => 'publish',
    ]);

    if (is_wp_error($sub_id)) {
        wp_send_json_error(['message' => 'Không thể đăng ký lúc này. Vui lòng thử lại sau.'], 500);
    }

    update_post_meta($sub_id, '_hprt_inq_email', $email);
    update_post_meta($sub_id, '_hprt_inq_topic', 'Đăng ký nhận tin');
    update_post_meta($sub_id, '_hprt_inq_product', 'Đăng ký nhận tin');
    update_post_meta($sub_id, '_hprt_inq_branch', 'Hệ thống');

    $info = hprt_vn_company_info();
    @wp_mail($info['email'], '[HPRT Việt Nam] Đăng ký nhận tin mới: ' . $email, "Email: {$email}");

    wp_send_json_success(['message' => 'Cảm ơn bạn đã đăng ký nhận tin từ HPRT Việt Nam!']);
}

add_shortcode('hprt_quote_form', function ($atts = []): string {
    $atts = shortcode_atts([
        'product' => '',
        'title'   => 'Yêu cầu tư vấn & Báo giá tại Việt Nam',
    ], $atts);

    $pre_product = sanitize_text_field($atts['product']);
    if (!$pre_product && is_singular('hprt_product')) {
        $model = get_post_meta(get_the_ID(), '_hprt_model_code', true);
        $pre_product = $model ? ($model . ' – ' . get_the_title()) : get_the_title();
    }

    ob_start();
    ?>
    <div class="hprt-quote-card">
        <div class="hprt-quote-head">
            <h3><?php echo esc_html($atts['title']); ?></h3>
            <p>Phân phối chính hãng &amp; Bảo hành bởi <strong>Multimex Việt Nam</strong> (Hà Nội • Đà Nẵng • TP.HCM)</p>
        </div>
        <form class="hprt-quote-form" data-ajax-url="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
            <input type="hidden" name="action" value="hprt_submit_quote">
            <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">
            <div class="hprt-form-grid">
                <div class="hprt-form-group">
                    <label>Chủ đề liên hệ <span>*</span></label>
                    <select name="topic" required>
                        <option value="Yêu cầu báo giá sản phẩm">Yêu cầu báo giá sản phẩm</option>
                        <option value="Tư vấn giải pháp & Demo">Tư vấn giải pháp &amp; Demo thiết bị</option>
                        <option value="Đăng ký đại lý phân phối">Đăng ký đại lý phân phối tại Việt Nam</option>
                        <option value="Hỗ trợ kỹ thuật & Bảo hành">Hỗ trợ kỹ thuật &amp; Bảo hành</option>
                    </select>
                </div>
                <div class="hprt-form-group">
                    <label>Khu vực / Chi nhánh tiếp nhận <span>*</span></label>
                    <select name="branch" required>
                        <option value="Hà Nội">Miền Bắc – Trụ sở Hà Nội (0243.9949.888)</option>
                        <option value="Đà Nẵng">Miền Trung – Chi nhánh Đà Nẵng</option>
                        <option value="TP. Hồ Chí Minh">Miền Nam – Chi nhánh TP.HCM (0283.8826.668)</option>
                    </select>
                </div>
                <div class="hprt-form-group">
                    <label>Họ và tên <span>*</span></label>
                    <input type="text" name="full_name" required placeholder="Nhập họ tên của bạn">
                </div>
                <div class="hprt-form-group">
                    <label>Số điện thoại <span>*</span></label>
                    <input type="tel" name="phone" required placeholder="Ví dụ: 09xx xxx xxx">
                </div>
                <div class="hprt-form-group">
                    <label>Email công việc</label>
                    <input type="email" name="email" placeholder="email@congty.vn">
                </div>
                <div class="hprt-form-group">
                    <label>Tên công ty / Cửa hàng</label>
                    <input type="text" name="company" placeholder="Tên doanh nghiệp">
                </div>
                <div class="hprt-form-group hprt-form-full">
                    <label>Sản phẩm / Model quan tâm</label>
                    <input type="text" name="product_name" value="<?php echo esc_attr($pre_product); ?>" placeholder="Ví dụ: HPRT TP80K, N41, HM-A300...">
                </div>
                <div class="hprt-form-group hprt-form-full">
                    <label>Nhu cầu chi tiết <span>*</span></label>
                    <textarea name="message" rows="4" required placeholder="Số lượng dự kiến, khổ giấy/tem nhãn sử dụng, yêu cầu kết nối (USB/LAN/Wi-Fi/Bluetooth)..."></textarea>
                </div>
            </div>
            <div class="hprt-form-actions">
                <button type="submit" class="hprt-btn hprt-btn-primary">Gửi yêu cầu báo giá</button>
                <span class="hprt-form-note">Hoặc gọi trực tiếp: <strong>(HN) 0243.9949.888</strong> | <strong>(HCM) 0283.8826.668</strong></span>
            </div>
            <div class="hprt-form-feedback" aria-live="polite"></div>
        </form>
    </div>
    <?php
    return (string) ob_get_clean();
});

add_shortcode('hprt_product_grid', function ($atts = []): string {
    $atts = shortcode_atts([
        'category' => '',
        'limit'    => 8,
        'featured' => '',
    ], $atts);

    $args = [
        'post_type'      => 'hprt_product',
        'posts_per_page' => (int) $atts['limit'],
        'post_status'    => 'publish',
    ];
    if (!empty($atts['category'])) {
        $args['tax_query'] = [[
            'taxonomy' => 'hprt_category',
            'field'    => 'slug',
            'terms'    => sanitize_title($atts['category']),
        ]];
    }
    if ($atts['featured'] === '1') {
        $args['meta_query'] = [['key' => '_hprt_featured', 'value' => '1']];
    }

    $q = new WP_Query($args);
    if (!$q->have_posts()) {
        return '<p>Chưa có sản phẩm phù hợp.</p>';
    }
    ob_start();
    echo '<div class="hprt-product-grid">';
    while ($q->have_posts()) {
        $q->the_post();
        $meta = hprt_vn_get_product_meta(get_the_ID());
        ?>
        <article class="hprt-card">
            <?php if ($meta['badge']) : ?>
                <span class="hprt-card-badge"><?php echo esc_html($meta['badge']); ?></span>
            <?php endif; ?>
            <a href="<?php the_permalink(); ?>" class="hprt-card-thumb">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('medium_large', ['loading' => 'lazy']); ?>
                <?php else : ?>
                    <div class="hprt-card-placeholder"><?php echo esc_html($meta['model_code'] ?: 'HPRT'); ?></div>
                <?php endif; ?>
            </a>
            <div class="hprt-card-body">
                <?php if ($meta['model_code']) : ?>
                    <div class="hprt-card-model"><?php echo esc_html($meta['model_code']); ?></div>
                <?php endif; ?>
                <h3 class="hprt-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <p class="hprt-card-desc"><?php echo esc_html($meta['short_tagline'] ?: get_the_excerpt()); ?></p>
                <div class="hprt-card-footer">
                    <a href="<?php the_permalink(); ?>" class="hprt-link-more">Xem chi tiết &rarr;</a>
                </div>
            </div>
        </article>
        <?php
    }
    echo '</div>';
    wp_reset_postdata();
    return (string) ob_get_clean();
});
