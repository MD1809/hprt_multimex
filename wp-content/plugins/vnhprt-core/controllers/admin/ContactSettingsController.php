<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_menu', function (): void {
    add_menu_page(
        hprt_admin_t('contact.title'),
        hprt_admin_t('menu.contact'),
        'edit_posts',
        'hprt-contact-info',
        'hprt_vn_render_contact_info_page',
        'dashicons-phone',
        27
    );
}, 99990);

function hprt_vn_render_contact_info_page(): void {
    if (!current_user_can('edit_posts')) {
        wp_die('Không có quyền truy cập.');
    }
    $c = hprt_vn_company_info();
    $branches = is_array($c['branches'] ?? null) ? $c['branches'] : [];
    $is_en = (hprt_admin_lang() === 'en');
    ?>
    <div class="wrap hprt-dashboard-wrap">
        <?php if (isset($_GET['updated']) && $_GET['updated'] === '1') : ?>
            <div class="notice notice-success is-dismissible"><p><?php echo esc_html(hprt_admin_t('contact.saved')); ?></p></div>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="hprt-banners-form">
            <?php wp_nonce_field('hprt_vn_save_contact_info'); ?>
            <input type="hidden" name="action" value="hprt_save_contact_info">

            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
                <h1 style="margin:0;"><?php echo esc_html(hprt_admin_t('contact.title')); ?></h1>
                <button type="submit" class="button button-primary button-large"><?php echo esc_html(hprt_admin_t('common.save')); ?></button>
            </div>

            <div class="hprt-card" style="padding:20px;margin-bottom:20px;">
                <h2 style="margin:0 0 14px;font-size:16px;"><?php echo $is_en ? 'General Information' : 'Thông tin chung'; ?></h2>
                <div class="hprt-mb-grid">
                    <div class="hprt-mb-field">
                        <label><?php echo $is_en ? 'Contact Box Title' : 'Tiêu đề hộp liên hệ'; ?></label>
                        <input type="text" name="contact_box_title" value="<?php echo esc_attr((string) ($c['contact_box_title'] ?? 'LIÊN HỆ HPRT VIỆT NAM')); ?>">
                    </div>
                    <div class="hprt-mb-field">
                        <label><?php echo $is_en ? 'Company Name' : 'Tên công ty'; ?></label>
                        <input type="text" name="company_name" value="<?php echo esc_attr((string) ($c['company_name'] ?? '')); ?>">
                    </div>
                    <div class="hprt-mb-field">
                        <label><?php echo $is_en ? 'Tax ID (MST)' : 'Mã số thuế (MST)'; ?></label>
                        <input type="text" name="mst" value="<?php echo esc_attr((string) ($c['mst'] ?? '')); ?>">
                    </div>
                    <div class="hprt-mb-field">
                        <label><?php echo $is_en ? 'Quote Email' : 'Email nhận báo giá'; ?></label>
                        <input type="email" name="email" value="<?php echo esc_attr((string) ($c['email'] ?? '')); ?>">
                    </div>
                    <div class="hprt-mb-field">
                        <label><?php echo $is_en ? 'Support Email' : 'Email hỗ trợ kỹ thuật'; ?></label>
                        <input type="email" name="support_email" value="<?php echo esc_attr((string) ($c['support_email'] ?? '')); ?>">
                    </div>
                    <div class="hprt-mb-field">
                        <label>Website</label>
                        <input type="url" name="multimex_url" value="<?php echo esc_attr((string) ($c['multimex_url'] ?? '')); ?>" placeholder="https://...">
                    </div>
                    <div class="hprt-mb-field hprt-mb-full">
                        <label>Facebook URL</label>
                        <input type="url" name="facebook_url" value="<?php echo esc_attr((string) ($c['facebook_url'] ?? '')); ?>" placeholder="https://facebook.com/...">
                    </div>
                </div>
            </div>

            <div class="hprt-card" style="padding:20px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <h2 style="margin:0;font-size:16px;"><?php echo $is_en ? 'Branches / Offices' : 'Danh sách Chi nhánh / Văn phòng'; ?></h2>
                    <button type="button" class="button" id="hprt-add-branch-row">+ <?php echo $is_en ? 'Add Branch' : 'Thêm chi nhánh'; ?></button>
                </div>
                <div id="hprt-branches-list">
                    <?php foreach ($branches as $br) : ?>
                        <div class="hprt-branch-admin-item" style="border:1px solid #e5e7eb;border-radius:8px;padding:14px;margin-bottom:12px;background:#f9fafb;position:relative;">
                            <button type="button" class="button-link hprt-remove-branch-row" style="position:absolute;top:10px;right:14px;color:#dc2626;text-decoration:none;font-weight:600;">Xóa</button>
                            <div class="hprt-mb-grid">
                                <div class="hprt-mb-field">
                                    <label>Tên chi nhánh / Khu vực *</label>
                                    <input type="text" name="br_region[]" value="<?php echo esc_attr((string) ($br['region'] ?? '')); ?>" required placeholder="Ví dụ: Trụ sở chính Hà Nội">
                                </div>
                                <div class="hprt-mb-field">
                                    <label>Số điện thoại</label>
                                    <input type="text" name="br_phone[]" value="<?php echo esc_attr((string) ($br['phone'] ?? '')); ?>" placeholder="0243.9949.888">
                                </div>
                                <div class="hprt-mb-field hprt-mb-full">
                                    <label>Địa chỉ</label>
                                    <input type="text" name="br_address[]" value="<?php echo esc_attr((string) ($br['address'] ?? '')); ?>" placeholder="Số nhà, đường, quận/huyện, tỉnh/thành phố">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </form>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var list = document.getElementById('hprt-branches-list');
        var addBtn = document.getElementById('hprt-add-branch-row');
        if (addBtn && list) {
            addBtn.addEventListener('click', function () {
                var div = document.createElement('div');
                div.className = 'hprt-branch-admin-item';
                div.style.cssText = 'border:1px solid #e5e7eb;border-radius:8px;padding:14px;margin-bottom:12px;background:#f9fafb;position:relative;';
                div.innerHTML = '<button type="button" class="button-link hprt-remove-branch-row" style="position:absolute;top:10px;right:14px;color:#dc2626;text-decoration:none;font-weight:600;">Xóa</button>' +
                    '<div class="hprt-mb-grid">' +
                    '<div class="hprt-mb-field"><label>Tên chi nhánh / Khu vực *</label><input type="text" name="br_region[]" required placeholder="Ví dụ: Chi nhánh Đà Nẵng"></div>' +
                    '<div class="hprt-mb-field"><label>Số điện thoại</label><input type="text" name="br_phone[]" placeholder="0243.9949.888"></div>' +
                    '<div class="hprt-mb-field hprt-mb-full"><label>Địa chỉ</label><input type="text" name="br_address[]" placeholder="Địa chỉ chi nhánh"></div>' +
                    '</div>';
                list.appendChild(div);
            });
        }
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('hprt-remove-branch-row')) {
                var item = e.target.closest('.hprt-branch-admin-item');
                if (item) item.remove();
            }
        });
    });
    </script>
    <?php
}

add_action('admin_post_hprt_save_contact_info', function (): void {
    if (!current_user_can('edit_posts')) {
        wp_die('Không có quyền thực hiện.');
    }
    check_admin_referer('hprt_vn_save_contact_info');

    $regions = $_POST['br_region'] ?? [];
    $phones  = $_POST['br_phone'] ?? [];
    $addrs   = $_POST['br_address'] ?? [];
    $branches = [];
    if (is_array($regions)) {
        foreach ($regions as $i => $raw_reg) {
            $reg = sanitize_text_field((string) $raw_reg);
            if ($reg === '') {
                continue;
            }
            $branches[] = [
                'region'  => $reg,
                'phone'   => sanitize_text_field((string) ($phones[$i] ?? '')),
                'address' => sanitize_text_field((string) ($addrs[$i] ?? '')),
                'hours'   => 'Thứ 2 – Thứ 7: 08:00 – 17:30',
            ];
        }
    }

    $data = [
        'contact_box_title' => sanitize_text_field((string) ($_POST['contact_box_title'] ?? 'LIÊN HỆ HPRT VIỆT NAM')),
        'company_name'      => sanitize_text_field((string) ($_POST['company_name'] ?? '')),
        'mst'               => sanitize_text_field((string) ($_POST['mst'] ?? '')),
        'email'             => sanitize_email((string) ($_POST['email'] ?? '')),
        'support_email'     => sanitize_email((string) ($_POST['support_email'] ?? '')),
        'multimex_url'      => esc_url_raw((string) ($_POST['multimex_url'] ?? '')),
        'facebook_url'      => esc_url_raw((string) ($_POST['facebook_url'] ?? '')),
        'branches'          => $branches,
    ];

    update_option('hprt_vn_company_info', $data);
    wp_safe_redirect(admin_url('admin.php?page=hprt-contact-info&updated=1'));
    exit;
});
