<?php
if (!defined('ABSPATH')) {
    exit;
}

function hprt_vn_default_gallery_albums(): array {
    $img_base = get_template_directory_uri() . '/assets/images/';
    return [
        [
            'title'  => 'Nhà máy & Công nghệ sản xuất HPRT',
            'images' => [
                $img_base . 'pillar_industrial-hanin-industrial.png',
                $img_base . 'pillar_commercial-intelligent-commercial.png',
                $img_base . 'pillar_consumer-consumer-electronics.png',
                $img_base . 'banners/pc-moved-to-haningroup.jpg',
            ],
        ],
        [
            'title'  => 'Triển lãm & Sản phẩm nổi bật',
            'images' => [
                $img_base . 'news/news-1.png',
                $img_base . 'news/news-2.jpg',
                $img_base . 'news/news-3.png',
                $img_base . 'brands/brand-HPRT.jpg',
            ],
        ],
    ];
}

function hprt_vn_default_gallery_videos(): array {
    $img_base = get_template_directory_uri() . '/assets/images/';
    return [
        [
            'title' => 'Giới thiệu tập đoàn công nghệ in ấn HPRT',
            'desc'  => 'Tổng quan quy mô nhà máy, dây chuyền tự động hóa và năng lực R&D toàn cầu của HPRT.',
            'url'   => 'https://www.youtube.com/channel/UC8Bb4ybZVKUwrX5OfGDbcDg/videos',
            'thumb' => $img_base . 'pillar_industrial-hanin-industrial.png',
        ],
        [
            'title' => 'Giải pháp máy in hóa đơn POS & tem nhãn cho bán lẻ – F&B',
            'desc'  => 'Trình diễn tốc độ in, cắt giấy tự động và kết nối đa nền tảng trên dòng máy in nhiệt HPRT.',
            'url'   => 'https://www.youtube.com/channel/UC8Bb4ybZVKUwrX5OfGDbcDg/videos',
            'thumb' => $img_base . 'news/news-1.png',
        ],
        [
            'title' => 'Ứng dụng máy in mã vạch công nghiệp & kho vận TMĐT',
            'desc'  => 'Hướng dẫn lắp giấy, in đơn vận chuyển và tối ưu quy trình đóng gói cho kho hàng.',
            'url'   => 'https://www.youtube.com/channel/UC8Bb4ybZVKUwrX5OfGDbcDg/videos',
            'thumb' => $img_base . 'news/news-3.png',
        ],
    ];
}

function hprt_vn_get_gallery_albums(): array {
    if (!get_option('hprt_vn_gallery_initialized', false)) {
        return hprt_vn_default_gallery_albums();
    }
    $saved = get_option('hprt_vn_gallery_albums', []);
    return is_array($saved) ? $saved : [];
}

function hprt_vn_get_exhibition_albums(): array {
    $saved = get_option('hprt_vn_exhibition_albums', []);
    return is_array($saved) ? $saved : [];
}

function hprt_vn_get_gallery_videos(): array {
    if (!get_option('hprt_vn_gallery_initialized', false)) {
        return hprt_vn_default_gallery_videos();
    }
    $saved = get_option('hprt_vn_gallery_videos', []);
    return is_array($saved) ? $saved : [];
}

add_action('admin_menu', function (): void {
    add_menu_page(
        hprt_admin_t('gal.title'),
        hprt_admin_t('menu.gallery'),
        'edit_posts',
        'hprt-gallery',
        'hprt_vn_render_gallery_admin_page',
        'dashicons-format-gallery',
        25
    );
}, 99990);

add_action('admin_enqueue_scripts', function (string $hook): void {
    if ($hook === 'toplevel_page_hprt-gallery') {
        wp_enqueue_media();
    }
});

function hprt_vn_render_gallery_admin_page(): void {
    if (!current_user_can('edit_posts')) {
        wp_die('Không có quyền truy cập.');
    }
    $albums     = hprt_vn_get_gallery_albums();
    $ex_albums  = hprt_vn_get_exhibition_albums();
    $videos     = hprt_vn_get_gallery_videos();
    ?>
    <div class="wrap hprt-dashboard-wrap">
        <?php if (isset($_GET['updated']) && $_GET['updated'] === '1') : ?>
            <div class="notice notice-success is-dismissible inline" style="margin:0 0 16px;"><p>Đã lưu cấu hình Thư viện ảnh, Triển lãm &amp; Video thành công.</p></div>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="hprtGalleryForm">
            <?php wp_nonce_field('hprt_vn_save_gallery'); ?>
            <input type="hidden" name="action" value="hprt_save_gallery">

            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
                <h1 style="margin:0;">Quản lý Thư viện ảnh, Triển lãm &amp; Video</h1>
                <button type="submit" class="button button-primary button-large">Lưu cấu hình Thư viện</button>
            </div>

            <div class="hprt-card" style="padding:20px;margin-bottom:24px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                    <h2 style="margin:0;font-size:16px;">Các nhóm hình ảnh — Thư viện (Gallery)</h2>
                    <button type="button" class="button hprt-add-album-btn" data-container="#hprtAlbumsContainer" data-prefix="albums">+ Thêm nhóm ảnh</button>
                </div>

                <div id="hprtAlbumsContainer" style="display:flex;flex-direction:column;gap:16px;">
                    <?php foreach ($albums as $a_idx => $album) :
                        $a_title    = (string) ($album['title'] ?? '');
                        $a_title_en = (string) ($album['title_en'] ?? '');
                        $a_images   = is_array($album['images'] ?? null) ? $album['images'] : [];
                    ?>
                        <div class="hprt-album-box" data-prefix="albums" data-album-idx="<?php echo (int) $a_idx; ?>" style="border:1px solid #e2e8f0;border-radius:10px;padding:16px;background:#f8fafc;">
                            <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;flex-wrap:wrap;">
                                <input type="text" name="albums[<?php echo (int) $a_idx; ?>][title]" value="<?php echo esc_attr($a_title); ?>" placeholder="Tiêu đề Tiếng Việt (vd: QUẦY LỄ TÂN)" style="flex:1;min-width:180px;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;font-weight:600;">
                                <input type="text" name="albums[<?php echo (int) $a_idx; ?>][title_en]" value="<?php echo esc_attr($a_title_en); ?>" placeholder="Tiêu đề Tiếng Anh (vd: RECEPTION)" style="flex:1;min-width:180px;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                                <button type="button" class="button hprt-pick-album-imgs">+ Chọn / Tải ảnh</button>
                                <button type="button" class="button hprt-remove-album" style="color:#dc2626;border-color:#fca5a5;">Xóa nhóm</button>
                            </div>
                            <div class="hprt-album-imgs-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:10px;">
                                <?php foreach ($a_images as $img_url) : ?>
                                    <div class="hprt-album-img-item" style="position:relative;border:1px solid #cbd5e1;border-radius:8px;overflow:hidden;background:#fff;height:96px;">
                                        <input type="hidden" name="albums[<?php echo (int) $a_idx; ?>][images][]" value="<?php echo esc_attr($img_url); ?>">
                                        <img src="<?php echo esc_url($img_url); ?>" alt="" style="width:100%;height:100%;object-fit:cover;display:block;">
                                        <button type="button" class="hprt-remove-album-img" title="Xóa ảnh" style="position:absolute;top:4px;right:4px;width:22px;height:22px;border-radius:50%;border:none;background:rgba(0,0,0,0.65);color:#fff;cursor:pointer;line-height:1;">&times;</button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="hprt-card" style="padding:20px;margin-bottom:24px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                    <h2 style="margin:0;font-size:16px;">Các nhóm hình ảnh — Triển lãm (Exhibition)</h2>
                    <button type="button" class="button hprt-add-album-btn" data-container="#hprtExhibitionContainer" data-prefix="exhibition_albums">+ Thêm nhóm triển lãm</button>
                </div>

                <div id="hprtExhibitionContainer" style="display:flex;flex-direction:column;gap:16px;">
                    <?php foreach ($ex_albums as $e_idx => $album) :
                        $e_title  = (string) ($album['title'] ?? '');
                        $e_images = is_array($album['images'] ?? null) ? $album['images'] : [];
                    ?>
                        <div class="hprt-album-box" data-prefix="exhibition_albums" data-album-idx="<?php echo (int) $e_idx; ?>" style="border:1px solid #e2e8f0;border-radius:10px;padding:16px;background:#f8fafc;">
                            <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;flex-wrap:wrap;">
                                <input type="text" name="exhibition_albums[<?php echo (int) $e_idx; ?>][title]" value="<?php echo esc_attr($e_title); ?>" placeholder="Tên triển lãm (vd: NRF 2020, GITEX 2019...)" style="flex:1;min-width:220px;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;font-weight:600;">
                                <button type="button" class="button hprt-pick-album-imgs">+ Chọn / Tải ảnh</button>
                                <button type="button" class="button hprt-remove-album" style="color:#dc2626;border-color:#fca5a5;">Xóa nhóm</button>
                            </div>
                            <div class="hprt-album-imgs-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:10px;">
                                <?php foreach ($e_images as $img_url) : ?>
                                    <div class="hprt-album-img-item" style="position:relative;border:1px solid #cbd5e1;border-radius:8px;overflow:hidden;background:#fff;height:96px;">
                                        <input type="hidden" name="exhibition_albums[<?php echo (int) $e_idx; ?>][images][]" value="<?php echo esc_attr($img_url); ?>">
                                        <img src="<?php echo esc_url($img_url); ?>" alt="" style="width:100%;height:100%;object-fit:cover;display:block;">
                                        <button type="button" class="hprt-remove-album-img" title="Xóa ảnh" style="position:absolute;top:4px;right:4px;width:22px;height:22px;border-radius:50%;border:none;background:rgba(0,0,0,0.65);color:#fff;cursor:pointer;line-height:1;">&times;</button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="hprt-card" style="padding:20px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                    <h2 style="margin:0;font-size:16px;">Danh sách Video giới thiệu</h2>
                    <button type="button" class="button" id="hprtAddVideoBtn">+ Thêm video</button>
                </div>

                <div id="hprtVideosContainer" style="display:flex;flex-direction:column;gap:14px;">
                    <?php foreach ($videos as $v_idx => $vid) : ?>
                        <div class="hprt-video-row" style="border:1px solid #e2e8f0;border-radius:10px;padding:14px;background:#f8fafc;display:grid;grid-template-columns:1fr 1fr auto;gap:10px;align-items:start;">
                            <div>
                                <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Tiêu đề video</label>
                                <input type="text" name="videos[<?php echo (int) $v_idx; ?>][title]" value="<?php echo esc_attr((string) ($vid['title'] ?? '')); ?>" placeholder="Tiêu đề video" style="width:100%;padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;margin-bottom:8px;">
                                <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Mô tả ngắn</label>
                                <input type="text" name="videos[<?php echo (int) $v_idx; ?>][desc]" value="<?php echo esc_attr((string) ($vid['desc'] ?? '')); ?>" placeholder="Mô tả ngắn..." style="width:100%;padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;">
                            </div>
                            <div>
                                <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Đường dẫn YouTube / Video</label>
                                <input type="url" name="videos[<?php echo (int) $v_idx; ?>][url]" value="<?php echo esc_attr((string) ($vid['url'] ?? '')); ?>" placeholder="https://www.youtube.com/..." style="width:100%;padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;margin-bottom:8px;">
                                <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Ảnh bìa video (URL hoặc chọn Media)</label>
                                <div style="display:flex;gap:6px;">
                                    <input type="url" class="hprt-video-thumb-input" name="videos[<?php echo (int) $v_idx; ?>][thumb]" value="<?php echo esc_attr((string) ($vid['thumb'] ?? '')); ?>" placeholder="https://..." style="flex:1;padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;">
                                    <button type="button" class="button hprt-pick-video-thumb">Chọn ảnh</button>
                                </div>
                            </div>
                            <button type="button" class="button hprt-remove-video" style="color:#dc2626;border-color:#fca5a5;margin-top:20px;">Xóa</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </form>
    </div>

    <script>
    jQuery(function ($) {
        var nextAlbumIdx = {
            albums: <?php echo count($albums); ?>,
            exhibition_albums: <?php echo count($ex_albums); ?>
        };
        var nextVideoIdx = <?php echo count($videos); ?>;

        $('.hprt-add-album-btn').on('click', function () {
            var prefix = $(this).data('prefix');
            var $container = $($(this).data('container'));
            var idx = nextAlbumIdx[prefix]++;
            var extraEn = prefix === 'albums'
                ? '<input type="text" name="' + prefix + '[' + idx + '][title_en]" value="" placeholder="Tiêu đề Tiếng Anh" style="flex:1;min-width:180px;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;">'
                : '';
            var html = '<div class="hprt-album-box" data-prefix="' + prefix + '" data-album-idx="' + idx + '" style="border:1px solid #e2e8f0;border-radius:10px;padding:16px;background:#f8fafc;">' +
                '<div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;flex-wrap:wrap;">' +
                    '<input type="text" name="' + prefix + '[' + idx + '][title]" value="" placeholder="Tiêu đề nhóm ảnh..." style="flex:1;min-width:180px;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;font-weight:600;">' +
                    extraEn +
                    '<button type="button" class="button hprt-pick-album-imgs">+ Chọn / Tải ảnh</button>' +
                    '<button type="button" class="button hprt-remove-album" style="color:#dc2626;border-color:#fca5a5;">Xóa nhóm</button>' +
                '</div>' +
                '<div class="hprt-album-imgs-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:10px;"></div>' +
            '</div>';
            $container.append(html);
        });

        $(document).on('click', '.hprt-remove-album', function () {
            $(this).closest('.hprt-album-box').remove();
        });

        $(document).on('click', '.hprt-remove-album-img', function () {
            $(this).closest('.hprt-album-img-item').remove();
        });

        $(document).on('click', '.hprt-pick-album-imgs', function () {
            var $box = $(this).closest('.hprt-album-box');
            var prefix = $box.data('prefix') || 'albums';
            var idx = $box.data('album-idx');
            var $grid = $box.find('.hprt-album-imgs-grid');
            var frame = wp.media({
                title: 'Chọn hình ảnh cho nhóm',
                button: { text: 'Thêm vào nhóm' },
                multiple: true
            });
            frame.on('select', function () {
                var selection = frame.state().get('selection').toJSON();
                selection.forEach(function (att) {
                    if (!att.url) return;
                    var itemHtml = '<div class="hprt-album-img-item" style="position:relative;border:1px solid #cbd5e1;border-radius:8px;overflow:hidden;background:#fff;height:96px;">' +
                        '<input type="hidden" name="' + prefix + '[' + idx + '][images][]" value="' + $('<div>').text(att.url).html() + '">' +
                        '<img src="' + $('<div>').text(att.url).html() + '" alt="" style="width:100%;height:100%;object-fit:cover;display:block;">' +
                        '<button type="button" class="hprt-remove-album-img" title="Xóa ảnh" style="position:absolute;top:4px;right:4px;width:22px;height:22px;border-radius:50%;border:none;background:rgba(0,0,0,0.65);color:#fff;cursor:pointer;line-height:1;">&times;</button>' +
                    '</div>';
                    $grid.append(itemHtml);
                });
            });
            frame.open();
        });

        $('#hprtAddVideoBtn').on('click', function () {
            var idx = nextVideoIdx++;
            var html = '<div class="hprt-video-row" style="border:1px solid #e2e8f0;border-radius:10px;padding:14px;background:#f8fafc;display:grid;grid-template-columns:1fr 1fr auto;gap:10px;align-items:start;">' +
                '<div>' +
                    '<label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Tiêu đề video</label>' +
                    '<input type="text" name="videos[' + idx + '][title]" value="" placeholder="Tiêu đề video" style="width:100%;padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;margin-bottom:8px;">' +
                    '<label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Mô tả ngắn</label>' +
                    '<input type="text" name="videos[' + idx + '][desc]" value="" placeholder="Mô tả ngắn..." style="width:100%;padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;">' +
                '</div>' +
                '<div>' +
                    '<label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Đường dẫn YouTube / Video</label>' +
                    '<input type="url" name="videos[' + idx + '][url]" value="" placeholder="https://www.youtube.com/..." style="width:100%;padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;margin-bottom:8px;">' +
                    '<label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Ảnh bìa video (URL hoặc chọn Media)</label>' +
                    '<div style="display:flex;gap:6px;">' +
                        '<input type="url" class="hprt-video-thumb-input" name="videos[' + idx + '][thumb]" value="" placeholder="https://..." style="flex:1;padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;">' +
                        '<button type="button" class="button hprt-pick-video-thumb">Chọn ảnh</button>' +
                    '</div>' +
                '</div>' +
                '<button type="button" class="button hprt-remove-video" style="color:#dc2626;border-color:#fca5a5;margin-top:20px;">Xóa</button>' +
            '</div>';
            $('#hprtVideosContainer').append(html);
        });

        $(document).on('click', '.hprt-remove-video', function () {
            $(this).closest('.hprt-video-row').remove();
        });

        $(document).on('click', '.hprt-pick-video-thumb', function () {
            var $input = $(this).siblings('.hprt-video-thumb-input');
            var frame = wp.media({
                title: 'Chọn ảnh bìa video',
                button: { text: 'Sử dụng ảnh này' },
                multiple: false
            });
            frame.on('select', function () {
                var att = frame.state().get('selection').first().toJSON();
                if (att && att.url) $input.val(att.url);
            });
            frame.open();
        });
    });
    </script>
    <?php
}

add_action('admin_post_hprt_save_gallery', function (): void {
    if (!current_user_can('edit_posts')) {
        wp_die('Không có quyền.');
    }
    check_admin_referer('hprt_vn_save_gallery');

    $clean_albums = hprt_vn_sanitize_album_list($_POST['albums'] ?? []);
    $clean_ex     = hprt_vn_sanitize_album_list($_POST['exhibition_albums'] ?? []);

    $raw_videos = isset($_POST['videos']) && is_array($_POST['videos']) ? $_POST['videos'] : [];
    $clean_videos = [];
    foreach ($raw_videos as $vid) {
        if (!is_array($vid)) {
            continue;
        }
        $title = sanitize_text_field(wp_unslash((string) ($vid['title'] ?? '')));
        $desc  = sanitize_text_field(wp_unslash((string) ($vid['desc'] ?? '')));
        $url   = esc_url_raw(wp_unslash((string) ($vid['url'] ?? '')));
        $thumb = esc_url_raw(wp_unslash((string) ($vid['thumb'] ?? '')));
        if ($title !== '' || $url !== '') {
            $clean_videos[] = [
                'title' => $title,
                'desc'  => $desc,
                'url'   => $url,
                'thumb' => $thumb,
            ];
        }
    }

    update_option('hprt_vn_gallery_albums', $clean_albums);
    update_option('hprt_vn_exhibition_albums', $clean_ex);
    update_option('hprt_vn_gallery_videos', $clean_videos);
    update_option('hprt_vn_gallery_initialized', true);

    wp_safe_redirect(admin_url('admin.php?page=hprt-gallery&updated=1'));
    exit;
});

function hprt_vn_sanitize_album_list($raw_albums): array {
    if (!is_array($raw_albums)) {
        return [];
    }
    $clean = [];
    foreach ($raw_albums as $album) {
        if (!is_array($album)) {
            continue;
        }
        $title    = sanitize_text_field(wp_unslash((string) ($album['title'] ?? '')));
        $title_en = sanitize_text_field(wp_unslash((string) ($album['title_en'] ?? '')));
        $imgs     = [];
        if (isset($album['images']) && is_array($album['images'])) {
            foreach ($album['images'] as $u) {
                $clean_u = esc_url_raw(wp_unslash((string) $u));
                if ($clean_u !== '') {
                    $imgs[] = $clean_u;
                }
            }
        }
        if ($title !== '' || $title_en !== '' || !empty($imgs)) {
            $entry = [
                'title'  => $title,
                'images' => $imgs,
            ];
            if ($title_en !== '') {
                $entry['title_en'] = $title_en;
            }
            $clean[] = $entry;
        }
    }
    return $clean;
}
