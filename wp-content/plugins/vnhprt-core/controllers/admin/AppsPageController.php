<?php
if (!defined('ABSPATH')) {
    exit;
}

function hprt_vn_get_apps_hero(): string {
    return (string) get_option('hprt_vn_apps_hero', '');
}

function hprt_vn_get_apps(): array {
    $saved = get_option('hprt_vn_apps', []);
    return is_array($saved) ? $saved : [];
}

add_action('admin_menu', function (): void {
    add_menu_page(
        hprt_admin_t('app.title'),
        hprt_admin_t('menu.apps'),
        'edit_posts',
        'hprt-apps',
        'hprt_vn_render_apps_admin_page',
        'dashicons-smartphone',
        26
    );
}, 99990);

add_action('admin_enqueue_scripts', function (string $hook): void {
    if ($hook === 'toplevel_page_hprt-apps') {
        wp_enqueue_media();
    }
});

function hprt_vn_render_apps_admin_page(): void {
    if (!current_user_can('edit_posts')) {
        wp_die('Không có quyền truy cập.');
    }
    $hero_img = hprt_vn_get_apps_hero();
    $apps     = hprt_vn_get_apps();
    $is_en    = (hprt_admin_lang() === 'en');
    ?>
    <div class="wrap hprt-dashboard-wrap">
        <?php if (isset($_GET['updated']) && $_GET['updated'] === '1') : ?>
            <div class="notice notice-success is-dismissible inline" style="margin:0 0 16px;"><p><?php echo esc_html(hprt_admin_t('app.saved')); ?></p></div>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="hprt-banners-form">
            <?php wp_nonce_field('hprt_vn_save_apps'); ?>
            <input type="hidden" name="action" value="hprt_save_apps">

            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
                <h1 style="margin:0;"><?php echo esc_html(hprt_admin_t('app.title')); ?></h1>
                <button type="submit" class="button button-primary button-large"><?php echo esc_html(hprt_admin_t('common.save')); ?></button>
            </div>

            <div class="hprt-card" style="padding:20px;margin-bottom:20px;">
                <h2 style="margin:0 0 12px;font-size:16px;"><?php echo $is_en ? 'Hero Banner' : 'Banner đầu trang (Hero Banner)'; ?></h2>
                <?php
                if (function_exists('hprt_vn_render_banner_uploader')) {
                    hprt_vn_render_banner_uploader('apps_hero_img', 'apps_hero_img', $hero_img, $is_en ? 'Leave empty to hide Hero Banner on /app-downloads/' : 'Để trống sẽ ẩn Hero Banner trên trang /tai-ung-dung/');
                } else {
                    echo '<input type="url" name="apps_hero_img" value="' . esc_attr($hero_img) . '" placeholder="https://..." style="width:100%;">';
                }
                ?>
            </div>

            <div class="hprt-card" style="padding:20px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                    <h2 style="margin:0;font-size:16px;"><?php echo $is_en ? 'App Cards / Images' : 'Danh sách ảnh / card ứng dụng'; ?></h2>
                    <button type="button" class="button" id="hprt-add-app-row">+ <?php echo $is_en ? 'Add App' : 'Thêm ứng dụng'; ?></button>
                </div>

                <div id="hprt-apps-list">
                    <?php if (empty($apps)) : ?>
                        <p id="hprt-apps-empty-hint" style="color:#6b7280;margin:0;"><?php echo $is_en ? 'No apps yet. Click + Add App to create one.' : 'Chưa có ứng dụng nào. Nhấn <strong>+ Thêm ứng dụng</strong> để thêm mới.'; ?></p>
                    <?php else : ?>
                        <?php foreach ($apps as $app) : ?>
                            <div class="hprt-app-admin-item" style="border:1px solid #e5e7eb;border-radius:8px;padding:16px;margin-bottom:14px;background:#f9fafb;position:relative;">
                                <button type="button" class="button-link hprt-remove-app-row" style="position:absolute;top:12px;right:14px;color:#dc2626;text-decoration:none;font-weight:600;"><?php echo esc_html(hprt_admin_t('common.delete')); ?></button>
                                <div class="hprt-mb-grid">
                                    <div class="hprt-mb-field">
                                        <label><?php echo $is_en ? 'App Name' : 'Tên ứng dụng'; ?></label>
                                        <input type="text" name="app_name[]" value="<?php echo esc_attr((string) ($app['name'] ?? '')); ?>" placeholder="Ví dụ: POSEditor">
                                    </div>
                                    <div class="hprt-mb-field">
                                        <label>Liên kết khi bấm vào (tùy chọn)</label>
                                        <input type="url" name="app_ios[]" value="<?php echo esc_attr((string) ($app['ios_url'] ?? '')); ?>" placeholder="https://...">
                                    </div>
                                    <div class="hprt-mb-field hprt-mb-full">
                                        <label>URL Ảnh banner ứng dụng (khuyên dùng ảnh thiết kế sẵn như web gốc)</label>
                                        <div style="display:flex;gap:8px;align-items:center;">
                                            <input type="url" name="app_banner[]" class="hprt-app-banner-input" value="<?php echo esc_attr((string) ($app['banner_url'] ?? '')); ?>" placeholder="https://..." style="flex:1;">
                                            <button type="button" class="button hprt-pick-app-img">Chọn ảnh</button>
                                        </div>
                                    </div>
                                    <div class="hprt-mb-field hprt-mb-full">
                                        <label>Mô tả (dùng khi không có ảnh banner)</label>
                                        <textarea name="app_desc[]" rows="2" placeholder="Mô tả ngắn..."><?php echo esc_textarea((string) ($app['description'] ?? '')); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var list = document.getElementById('hprt-apps-list');
        var addBtn = document.getElementById('hprt-add-app-row');
        if (addBtn && list) {
            addBtn.addEventListener('click', function () {
                var hint = document.getElementById('hprt-apps-empty-hint');
                if (hint) hint.remove();
                var tpl = document.createElement('div');
                tpl.className = 'hprt-app-admin-item';
                tpl.style.cssText = 'border:1px solid #e5e7eb;border-radius:8px;padding:16px;margin-bottom:14px;background:#f9fafb;position:relative;';
                tpl.innerHTML = '<button type="button" class="button-link hprt-remove-app-row" style="position:absolute;top:12px;right:14px;color:#dc2626;text-decoration:none;font-weight:600;">Xóa</button>' +
                    '<div class="hprt-mb-grid">' +
                    '<div class="hprt-mb-field"><label>Tên ứng dụng</label><input type="text" name="app_name[]" placeholder="Ví dụ: POSEditor"></div>' +
                    '<div class="hprt-mb-field"><label>Liên kết khi bấm vào (tùy chọn)</label><input type="url" name="app_ios[]" placeholder="https://..."></div>' +
                    '<div class="hprt-mb-field hprt-mb-full"><label>URL Ảnh banner ứng dụng (khuyên dùng ảnh thiết kế sẵn như web gốc)</label><div style="display:flex;gap:8px;align-items:center;"><input type="url" name="app_banner[]" class="hprt-app-banner-input" placeholder="https://..." style="flex:1;"><button type="button" class="button hprt-pick-app-img">Chọn ảnh</button></div></div>' +
                    '<div class="hprt-mb-field hprt-mb-full"><label>Mô tả (dùng khi không có ảnh banner)</label><textarea name="app_desc[]" rows="2" placeholder="Mô tả ngắn..."></textarea></div>' +
                    '</div>';
                list.appendChild(tpl);
            });
        }
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('hprt-remove-app-row')) {
                var item = e.target.closest('.hprt-app-admin-item');
                if (item) item.remove();
            }
            if (e.target.classList.contains('hprt-pick-app-img') && window.wp && wp.media) {
                e.preventDefault();
                var wrap = e.target.closest('.hprt-mb-field');
                var input = wrap ? wrap.querySelector('.hprt-app-banner-input') : null;
                if (!input) return;
                var frame = wp.media({ title: 'Chọn ảnh banner ứng dụng', button: { text: 'Sử dụng ảnh này' }, multiple: false });
                frame.on('select', function () {
                    var att = frame.state().get('selection').first().toJSON();
                    if (att && att.url) input.value = att.url;
                });
                frame.open();
            }
        });
    });
    </script>
    <?php
}

add_action('admin_post_hprt_save_apps', function (): void {
    if (!current_user_can('edit_posts')) {
        wp_die('Không có quyền thực hiện.');
    }
    check_admin_referer('hprt_vn_save_apps');

    $hero_img = esc_url_raw((string) ($_POST['apps_hero_img'] ?? ''));
    update_option('hprt_vn_apps_hero', $hero_img);

    $names   = $_POST['app_name'] ?? [];
    $ios     = $_POST['app_ios'] ?? [];
    $banners = $_POST['app_banner'] ?? [];
    $descs   = $_POST['app_desc'] ?? [];

    $apps = [];
    if (is_array($names)) {
        foreach ($names as $i => $raw_name) {
            $name   = sanitize_text_field((string) $raw_name);
            $banner = esc_url_raw((string) ($banners[$i] ?? ''));
            $desc   = sanitize_textarea_field((string) ($descs[$i] ?? ''));
            $link   = esc_url_raw((string) ($ios[$i] ?? ''));
            if ($name === '' && $banner === '' && $desc === '') {
                continue;
            }
            $apps[] = [
                'name'        => $name,
                'banner_url'  => $banner,
                'ios_url'     => $link,
                'description' => $desc,
            ];
        }
    }

    update_option('hprt_vn_apps', $apps);
    wp_safe_redirect(admin_url('admin.php?page=hprt-apps&updated=1'));
    exit;
});
