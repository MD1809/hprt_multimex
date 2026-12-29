<?php
if (!defined('ABSPATH')) {
    exit;
}

function hprt_vn_get_system_settings(): array {
    $default_langs = [
        ['label' => 'Tiếng Việt', 'url' => home_url('/'), 'active' => '1'],
    ];
    $saved_langs = get_option('hprt_vn_lang_items', null);
    if (!is_array($saved_langs)) {
        $saved_langs = $default_langs;
    }

    $initialized = (bool) get_option('hprt_vn_system_initialized', false);
    $default_logo    = get_template_directory_uri() . '/assets/images/logo.png';
    $default_favicon = get_template_directory_uri() . '/assets/images/logo_hprt.png';

    return [
        'site_title'       => (string) get_option('blogname', 'HPRT Việt Nam'),
        'site_tagline'     => (string) get_option('blogdescription', 'Nhà sản xuất máy in nhiệt, máy in mã vạch, máy in POS hàng đầu'),
        'admin_email'      => (string) get_option('admin_email', ''),
        'timezone'         => (string) (get_option('timezone_string', 'Asia/Ho_Chi_Minh') ?: 'Asia/Ho_Chi_Minh'),
        'logo_url'         => $initialized ? (string) get_option('hprt_vn_site_logo', '') : $default_logo,
        'favicon_url'      => $initialized ? (string) get_option('hprt_vn_site_favicon', '') : $default_favicon,
        'footer_copyright' => (string) get_option('hprt_vn_footer_copyright', 'HPRT Việt Nam (hprt.com.vn) – Phân phối bởi Multimex Việt Nam.'),
        'lang_enabled'     => (string) get_option('hprt_vn_lang_enabled', '1'),
        'lang_label'       => (string) get_option('hprt_vn_lang_label', 'Tiếng Việt'),
        'admin_lang'       => (string) get_option('WPLANG', 'vi'),
        'lang_items'       => $saved_langs,
    ];
}

add_action('admin_menu', function (): void {
    add_menu_page(
        'Cài đặt hệ thống',
        'Cài đặt hệ thống',
        'manage_options',
        'hprt-system-settings',
        'hprt_vn_render_system_settings_page',
        'dashicons-admin-generic',
        80
    );
}, 99990);

add_action('admin_enqueue_scripts', function (string $hook): void {
    if ($hook === 'toplevel_page_hprt-system-settings') {
        wp_enqueue_media();
    }
});

function hprt_vn_render_system_settings_page(): void {
    if (!current_user_can('manage_options')) {
        wp_die('Không có quyền truy cập.');
    }
    $s = hprt_vn_get_system_settings();
    $timezones = [
        'Asia/Ho_Chi_Minh' => 'Việt Nam (GMT+7 / Asia/Ho_Chi_Minh)',
        'Asia/Bangkok'     => 'Thái Lan (GMT+7 / Asia/Bangkok)',
        'Asia/Singapore'   => 'Singapore (GMT+8 / Asia/Singapore)',
        'Asia/Tokyo'       => 'Nhật Bản (GMT+9 / Asia/Tokyo)',
        'UTC'              => 'UTC (GMT+0)',
    ];
    ?>
    <div class="wrap hprt-dashboard-wrap">
        <?php if (isset($_GET['updated']) && $_GET['updated'] === '1') : ?>
            <div class="notice notice-success is-dismissible inline" style="margin:0 0 16px;"><p>Đã lưu cài đặt hệ thống thành công.</p></div>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="hprtSystemSettingsForm">
            <?php wp_nonce_field('hprt_vn_save_system_settings'); ?>
            <input type="hidden" name="action" value="hprt_save_system_settings">

            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
                <h1 style="margin:0;">Cài đặt hệ thống</h1>
                <button type="submit" class="button button-primary button-large">Lưu cài đặt</button>
            </div>

            <div class="hprt-card" style="padding:22px;margin-bottom:20px;">
                <h2 style="margin:0 0 16px;font-size:16px;border-bottom:1px solid #f1f5f9;padding-bottom:10px;">1. Thông tin cơ bản Website</h2>
                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;">
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:6px;">Tên website</label>
                        <input type="text" name="site_title" value="<?php echo esc_attr($s['site_title']); ?>" placeholder="Ví dụ: HPRT Việt Nam" style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:6px;">Khẩu hiệu / Tiêu đề SEO</label>
                        <input type="text" name="site_tagline" value="<?php echo esc_attr($s['site_tagline']); ?>" placeholder="Mô tả ngắn hiển thị trên tab trình duyệt..." style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:6px;">Email quản trị hệ thống</label>
                        <input type="email" name="admin_email" value="<?php echo esc_attr($s['admin_email']); ?>" placeholder="admin@tenmien.vn" style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:6px;">Múi giờ hiển thị</label>
                        <select name="timezone" style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                            <?php foreach ($timezones as $tz_val => $tz_label) : ?>
                                <option value="<?php echo esc_attr($tz_val); ?>" <?php selected($s['timezone'], $tz_val); ?>><?php echo esc_html($tz_label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div style="grid-column:1 / -1;">
                        <label style="display:block;font-weight:600;margin-bottom:6px;">Dòng bản quyền chân trang (Footer Copyright)</label>
                        <input type="text" name="footer_copyright" value="<?php echo esc_attr($s['footer_copyright']); ?>" placeholder="HPRT Việt Nam..." style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:6px;">Logo Website (Header)</label>
                        <?php
                        if (function_exists('hprt_vn_render_banner_uploader')) {
                            hprt_vn_render_banner_uploader('site_logo_url', 'logo_url', $s['logo_url'], 'Để trống sẽ không hiển thị logo trên Header');
                        } else {
                            echo '<input type="url" name="logo_url" value="' . esc_attr($s['logo_url']) . '" style="width:100%;">';
                        }
                        ?>
                    </div>
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:6px;">Favicon (Biểu tượng tab trình duyệt)</label>
                        <?php
                        if (function_exists('hprt_vn_render_banner_uploader')) {
                            hprt_vn_render_banner_uploader('site_favicon_url', 'favicon_url', $s['favicon_url'], 'Để trống sẽ dùng biểu tượng mặc định của trình duyệt');
                        } else {
                            echo '<input type="url" name="favicon_url" value="' . esc_attr($s['favicon_url']) . '" style="width:100%;">';
                        }
                        ?>
                    </div>
                </div>
            </div>

            <div class="hprt-card" style="padding:22px;">
                <h2 style="margin:0 0 16px;font-size:16px;border-bottom:1px solid #f1f5f9;padding-bottom:10px;">2. Cấu hình Ngôn ngữ</h2>

                <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;align-items:end;margin-bottom:20px;">
                    <div>
                        <label style="display:flex;align-items:center;gap:8px;font-weight:600;cursor:pointer;padding:9px 12px;border:1px solid #e2e8f0;border-radius:8px;background:#f8fafc;">
                            <input type="checkbox" name="lang_enabled" value="1" <?php checked($s['lang_enabled'], '1'); ?>>
                            <span>Hiển thị nút Ngôn ngữ trên Header</span>
                        </label>
                    </div>
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:6px;">Nhãn hiển thị trên nút Header</label>
                        <input type="text" name="lang_label" value="<?php echo esc_attr($s['lang_label']); ?>" placeholder="Tiếng Việt" style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:6px;">Ngôn ngữ trang quản trị (Admin)</label>
                        <select name="admin_lang" style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                            <option value="vi" <?php selected($s['admin_lang'], 'vi'); ?>>Tiếng Việt</option>
                            <option value="" <?php selected($s['admin_lang'], ''); ?>>English (Mặc định WP)</option>
                        </select>
                    </div>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                    <label style="font-weight:600;">Danh sách ngôn ngữ trong popup (khi bấm nút Ngôn ngữ)</label>
                    <button type="button" class="button" id="hprtAddLangBtn">+ Thêm ngôn ngữ</button>
                </div>

                <div id="hprtLangList" style="display:flex;flex-direction:column;gap:10px;">
                    <?php foreach ($s['lang_items'] as $idx => $item) : ?>
                        <div class="hprt-lang-row" style="display:grid;grid-template-columns:1fr 1.4fr auto auto;gap:10px;align-items:center;padding:10px 12px;border:1px solid #e2e8f0;border-radius:8px;background:#f8fafc;">
                            <input type="text" name="lang_items[<?php echo (int) $idx; ?>][label]" value="<?php echo esc_attr((string) ($item['label'] ?? '')); ?>" placeholder="Tên hiển thị (vd: Tiếng Việt)" style="padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;">
                            <input type="url" name="lang_items[<?php echo (int) $idx; ?>][url]" value="<?php echo esc_attr((string) ($item['url'] ?? '')); ?>" placeholder="https://..." style="padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;">
                            <label style="display:flex;align-items:center;gap:5px;font-size:12.5px;white-space:nowrap;">
                                <input type="radio" name="lang_active_idx" value="<?php echo (int) $idx; ?>" <?php checked(($item['active'] ?? '') === '1'); ?>>
                                <span>Mặc định</span>
                            </label>
                            <button type="button" class="button hprt-remove-lang" style="color:#dc2626;border-color:#fca5a5;">Xóa</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </form>
    </div>

    <script>
    jQuery(function ($) {
        var nextLangIdx = <?php echo count($s['lang_items']); ?>;
        $('#hprtAddLangBtn').on('click', function () {
            var idx = nextLangIdx++;
            var html = '<div class="hprt-lang-row" style="display:grid;grid-template-columns:1fr 1.4fr auto auto;gap:10px;align-items:center;padding:10px 12px;border:1px solid #e2e8f0;border-radius:8px;background:#f8fafc;">' +
                '<input type="text" name="lang_items[' + idx + '][label]" value="" placeholder="Tên hiển thị (vd: English)" style="padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;">' +
                '<input type="url" name="lang_items[' + idx + '][url]" value="" placeholder="https://..." style="padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;">' +
                '<label style="display:flex;align-items:center;gap:5px;font-size:12.5px;white-space:nowrap;">' +
                    '<input type="radio" name="lang_active_idx" value="' + idx + '">' +
                    '<span>Mặc định</span>' +
                '</label>' +
                '<button type="button" class="button hprt-remove-lang" style="color:#dc2626;border-color:#fca5a5;">Xóa</button>' +
            '</div>';
            $('#hprtLangList').append(html);
        });
        $(document).on('click', '.hprt-remove-lang', function () {
            $(this).closest('.hprt-lang-row').remove();
        });
    });
    </script>
    <?php
}

add_action('admin_post_hprt_save_system_settings', function (): void {
    if (!current_user_can('manage_options')) {
        wp_die('Không có quyền.');
    }
    check_admin_referer('hprt_vn_save_system_settings');

    $site_title   = sanitize_text_field(wp_unslash((string) ($_POST['site_title'] ?? '')));
    $site_tagline = sanitize_text_field(wp_unslash((string) ($_POST['site_tagline'] ?? '')));
    $admin_email  = sanitize_email(wp_unslash((string) ($_POST['admin_email'] ?? '')));
    $timezone     = sanitize_text_field(wp_unslash((string) ($_POST['timezone'] ?? 'Asia/Ho_Chi_Minh')));
    $logo_url     = esc_url_raw(wp_unslash((string) ($_POST['logo_url'] ?? '')));
    $favicon_url  = esc_url_raw(wp_unslash((string) ($_POST['favicon_url'] ?? '')));
    $copyright    = sanitize_text_field(wp_unslash((string) ($_POST['footer_copyright'] ?? '')));

    if ($site_title !== '') {
        update_option('blogname', $site_title);
    }
    update_option('blogdescription', $site_tagline);
    if ($admin_email !== '' && is_email($admin_email)) {
        update_option('admin_email', $admin_email);
    }
    update_option('timezone_string', $timezone);
    update_option('hprt_vn_site_logo', $logo_url);
    update_option('hprt_vn_site_favicon', $favicon_url);
    update_option('hprt_vn_system_initialized', true);
    update_option('hprt_vn_footer_copyright', $copyright);

    $lang_enabled = isset($_POST['lang_enabled']) ? '1' : '0';
    $lang_label   = sanitize_text_field(wp_unslash((string) ($_POST['lang_label'] ?? 'Tiếng Việt')));
    $admin_lang   = sanitize_text_field(wp_unslash((string) ($_POST['admin_lang'] ?? 'vi')));
    if (!in_array($admin_lang, ['vi', ''], true)) {
        $admin_lang = 'vi';
    }

    $active_idx = isset($_POST['lang_active_idx']) ? (int) $_POST['lang_active_idx'] : -1;
    $raw_items  = isset($_POST['lang_items']) && is_array($_POST['lang_items']) ? $_POST['lang_items'] : [];
    $clean_items = [];
    foreach ($raw_items as $idx => $item) {
        if (!is_array($item)) {
            continue;
        }
        $lbl = sanitize_text_field(wp_unslash((string) ($item['label'] ?? '')));
        $url = esc_url_raw(wp_unslash((string) ($item['url'] ?? '')));
        if ($lbl !== '') {
            $clean_items[] = [
                'label'  => $lbl,
                'url'    => $url ?: home_url('/'),
                'active' => ((int) $idx === $active_idx) ? '1' : '0',
            ];
        }
    }

    update_option('hprt_vn_lang_enabled', $lang_enabled);
    update_option('hprt_vn_lang_label', $lang_label !== '' ? $lang_label : 'Tiếng Việt');
    update_option('WPLANG', $admin_lang);
    update_option('hprt_vn_lang_items', $clean_items);

    wp_safe_redirect(admin_url('admin.php?page=hprt-system-settings&updated=1'));
    exit;
});
