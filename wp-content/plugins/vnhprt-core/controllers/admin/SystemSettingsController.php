<?php
if (!defined('ABSPATH')) {
    exit;
}

function hprt_vn_get_system_settings(): array {
    $default_langs = [
        ['code' => 'vi', 'label' => 'Tiếng Việt', 'active' => '1'],
        ['code' => 'en', 'label' => 'English', 'active' => '0'],
    ];

    $hidden_langs = get_option('hprt_vn_lang_hidden', []);
    if (!is_array($hidden_langs)) {
        $hidden_langs = [];
    }

    $saved_langs = [];
    if (function_exists('PLL') && isset(PLL()->model)) {
        $pll_langs = PLL()->model->get_languages_list();
        if (is_array($pll_langs) && !empty($pll_langs)) {
            $def_slug = function_exists('pll_default_language') ? (string) pll_default_language('slug') : 'vi';
            foreach ($pll_langs as $pl) {
                $slug = (string) $pl->slug;
                $is_def = ($slug === $def_slug);
                $saved_langs[] = [
                    'code'    => $slug,
                    'label'   => (string) $pl->name,
                    'active'  => $is_def ? '1' : '0',
                    'visible' => ($is_def || !in_array($slug, $hidden_langs, true)) ? '1' : '0',
                ];
            }
        }
    }

    if (empty($saved_langs)) {
        $opt_langs = get_option('hprt_vn_lang_items', null);
        $saved_langs = (is_array($opt_langs) && !empty($opt_langs)) ? $opt_langs : $default_langs;
        foreach ($saved_langs as &$item) {
            $c = (string) ($item['code'] ?? '');
            $item['visible'] = (($item['active'] ?? '') === '1' || !in_array($c, $hidden_langs, true)) ? '1' : '0';
        }
        unset($item);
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
        hprt_admin_t('sys.page_title'),
        hprt_admin_t('menu.system_settings'),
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
            <div class="notice notice-success is-dismissible inline" style="margin:0 0 16px;"><p><?php echo esc_html(hprt_admin_t('sys.saved')); ?></p></div>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="hprtSystemSettingsForm">
            <?php wp_nonce_field('hprt_vn_save_system_settings'); ?>
            <input type="hidden" name="action" value="hprt_save_system_settings">

            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
                <h1 style="margin:0;"><?php echo esc_html(hprt_admin_t('sys.page_title')); ?></h1>
                <button type="submit" class="button button-primary button-large"><?php echo esc_html(hprt_admin_t('common.save_settings')); ?></button>
            </div>

            <div class="hprt-card" style="padding:22px;margin-bottom:20px;">
                <h2 style="margin:0 0 16px;font-size:16px;border-bottom:1px solid #f1f5f9;padding-bottom:10px;"><?php echo esc_html(hprt_admin_t('sys.sec_basic')); ?></h2>
                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;">
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:6px;"><?php echo esc_html(hprt_admin_t('sys.site_title')); ?></label>
                        <input type="text" name="site_title" value="<?php echo esc_attr($s['site_title']); ?>" placeholder="Ví dụ: HPRT Việt Nam" style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:6px;"><?php echo esc_html(hprt_admin_t('sys.site_tagline')); ?></label>
                        <input type="text" name="site_tagline" value="<?php echo esc_attr($s['site_tagline']); ?>" placeholder="Mô tả ngắn hiển thị trên tab trình duyệt..." style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:6px;"><?php echo esc_html(hprt_admin_t('sys.admin_email')); ?></label>
                        <input type="email" name="admin_email" value="<?php echo esc_attr($s['admin_email']); ?>" placeholder="admin@tenmien.vn" style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:6px;"><?php echo esc_html(hprt_admin_t('sys.timezone')); ?></label>
                        <select name="timezone" style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                            <?php foreach ($timezones as $tz_val => $tz_label) : ?>
                                <option value="<?php echo esc_attr($tz_val); ?>" <?php selected($s['timezone'], $tz_val); ?>><?php echo esc_html($tz_label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div style="grid-column:1 / -1;">
                        <label style="display:block;font-weight:600;margin-bottom:6px;"><?php echo esc_html(hprt_admin_t('sys.footer_copy')); ?></label>
                        <input type="text" name="footer_copyright" value="<?php echo esc_attr($s['footer_copyright']); ?>" placeholder="HPRT Việt Nam..." style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:6px;"><?php echo esc_html(hprt_admin_t('sys.logo_label')); ?></label>
                        <?php
                        if (function_exists('hprt_vn_render_banner_uploader')) {
                            hprt_vn_render_banner_uploader('site_logo_url', 'logo_url', $s['logo_url'], hprt_admin_t('sys.logo_hint'));
                        } else {
                            echo '<input type="url" name="logo_url" value="' . esc_attr($s['logo_url']) . '" style="width:100%;">';
                        }
                        ?>
                    </div>
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:6px;"><?php echo esc_html(hprt_admin_t('sys.favicon_label')); ?></label>
                        <?php
                        if (function_exists('hprt_vn_render_banner_uploader')) {
                            hprt_vn_render_banner_uploader('site_favicon_url', 'favicon_url', $s['favicon_url'], hprt_admin_t('sys.favicon_hint'));
                        } else {
                            echo '<input type="url" name="favicon_url" value="' . esc_attr($s['favicon_url']) . '" style="width:100%;">';
                        }
                        ?>
                    </div>
                </div>
            </div>

            <div class="hprt-card" style="padding:22px;">
                <h2 style="margin:0 0 16px;font-size:16px;border-bottom:1px solid #f1f5f9;padding-bottom:10px;"><?php echo esc_html(hprt_admin_t('sys.sec_lang')); ?></h2>

                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;align-items:end;margin-bottom:20px;">
                    <div>
                        <label style="display:flex;align-items:center;gap:8px;font-weight:600;cursor:pointer;padding:9px 12px;border:1px solid #e2e8f0;border-radius:8px;background:#f8fafc;">
                            <input type="checkbox" name="lang_enabled" value="1" <?php checked($s['lang_enabled'], '1'); ?>>
                            <span><?php echo esc_html(hprt_admin_t('sys.lang_header_toggle')); ?></span>
                        </label>
                    </div>
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:6px;"><?php echo esc_html(hprt_admin_t('sys.admin_lang')); ?></label>
                        <select name="admin_lang" style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                            <option value="vi" <?php selected($s['admin_lang'], 'vi'); ?>>Tiếng Việt</option>
                            <option value="" <?php selected($s['admin_lang'], ''); ?>>English</option>
                        </select>
                    </div>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                    <label style="font-weight:600;"><?php echo esc_html(hprt_admin_t('sys.lang_list_title')); ?></label>
                </div>

                <div id="hprtLangList" style="display:flex;flex-direction:column;gap:10px;">
                    <?php foreach ($s['lang_items'] as $idx => $item) :
                        $is_def = (($item['active'] ?? '') === '1');
                        $is_vis = (($item['visible'] ?? '1') === '1');
                    ?>
                        <div class="hprt-lang-row" style="display:grid;grid-template-columns:1.2fr 0.6fr auto auto;gap:12px;align-items:center;padding:10px 14px;border:1px solid #e2e8f0;border-radius:8px;background:#f8fafc;">
                            <input type="text" name="lang_items[<?php echo (int) $idx; ?>][label]" value="<?php echo esc_attr((string) ($item['label'] ?? '')); ?>" placeholder="Tên hiển thị (vd: English)" style="padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;">
                            <input type="text" name="lang_items[<?php echo (int) $idx; ?>][code]" value="<?php echo esc_attr((string) ($item['code'] ?? '')); ?>" readonly style="padding:7px 10px;border:1px solid #e2e8f0;border-radius:6px;background:#f1f5f9;color:#64748b;font-family:monospace;">
                            <label style="display:flex;align-items:center;gap:5px;font-size:13px;white-space:nowrap;cursor:pointer;">
                                <input type="radio" class="hprt-lang-def-radio" name="lang_active_idx" value="<?php echo (int) $idx; ?>" <?php checked($is_def); ?>>
                                <span><?php echo esc_html(hprt_admin_t('sys.lang_default')); ?></span>
                            </label>
                            <label style="display:flex;align-items:center;gap:5px;font-size:13px;white-space:nowrap;cursor:pointer;">
                                <input type="checkbox" class="hprt-lang-vis-chk" name="lang_items[<?php echo (int) $idx; ?>][visible]" value="1" <?php checked($is_vis); ?> <?php echo $is_def ? 'disabled' : ''; ?>>
                                <span><?php echo esc_html(hprt_admin_t('sys.lang_visible')); ?></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </form>
    </div>

    <script>
    jQuery(function ($) {
        $(document).on('change', '.hprt-lang-def-radio', function () {
            $('.hprt-lang-row').each(function () {
                var $row = $(this);
                var isDef = $row.find('.hprt-lang-def-radio').is(':checked');
                var $chk = $row.find('.hprt-lang-vis-chk');
                if (isDef) {
                    $chk.prop('checked', true).prop('disabled', true);
                } else {
                    $chk.prop('disabled', false);
                }
            });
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
    $admin_lang   = sanitize_text_field(wp_unslash((string) ($_POST['admin_lang'] ?? 'vi')));
    if (!in_array($admin_lang, ['vi', ''], true)) {
        $admin_lang = 'vi';
    }

    $active_idx = isset($_POST['lang_active_idx']) ? (int) $_POST['lang_active_idx'] : 0;
    $raw_items  = isset($_POST['lang_items']) && is_array($_POST['lang_items']) ? $_POST['lang_items'] : [];
    $clean_items = [];
    $hidden_langs = [];
    $default_code = '';
    foreach ($raw_items as $idx => $item) {
        if (!is_array($item)) {
            continue;
        }
        $lbl  = sanitize_text_field(wp_unslash((string) ($item['label'] ?? '')));
        $code = sanitize_title(wp_unslash((string) ($item['code'] ?? '')));
        if ($lbl !== '' && $code !== '') {
            $is_def = ((int) $idx === $active_idx);
            if ($is_def) {
                $default_code = $code;
            }
            $is_vis = ($is_def || !empty($item['visible']));
            if (!$is_vis) {
                $hidden_langs[] = $code;
            }
            $clean_items[] = [
                'label'   => $lbl,
                'code'    => $code,
                'active'  => $is_def ? '1' : '0',
                'visible' => $is_vis ? '1' : '0',
            ];
        }
    }
    if ($default_code === '' && !empty($clean_items)) {
        $clean_items[0]['active']  = '1';
        $clean_items[0]['visible'] = '1';
        $default_code = $clean_items[0]['code'];
        $hidden_langs = array_values(array_diff($hidden_langs, [$default_code]));
    }

    update_option('hprt_vn_lang_enabled', $lang_enabled);
    update_option('WPLANG', $admin_lang);
    update_user_meta(get_current_user_id(), 'locale', $admin_lang);
    update_option('hprt_vn_lang_items', $clean_items);
    update_option('hprt_vn_lang_hidden', $hidden_langs);

    // Sync labels and default language with Polylang (never delete languages)
    if (function_exists('PLL') && isset(PLL()->model) && !empty($clean_items)) {
        $existing = [];
        foreach (PLL()->model->get_languages_list() as $pl) {
            $existing[$pl->slug] = $pl;
        }

        foreach ($clean_items as $ci) {
            $slug = $ci['code'];
            if (isset($existing[$slug]) && $existing[$slug]->name !== $ci['label']) {
                wp_update_term($existing[$slug]->term_id, 'language', ['name' => $ci['label']]);
            }
        }

        if ($default_code !== '' && isset(PLL()->options)) {
            PLL()->options['default_lang'] = $default_code;
            PLL()->options->save();
        }
        PLL()->model->clean_languages_cache();
        flush_rewrite_rules(false);
    }

    wp_safe_redirect(admin_url('admin.php?page=hprt-system-settings&updated=1'));
    exit;
});
