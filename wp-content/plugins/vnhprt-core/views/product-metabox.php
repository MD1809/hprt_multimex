<?php
if (!defined('ABSPATH')) {
    exit;
}

$specs     = is_array($m['specs'] ?? null) ? $m['specs'] : [];
$downloads = is_array($m['downloads'] ?? null) ? $m['downloads'] : [];
$gal_ids   = is_array($m['gallery_ids'] ?? null) ? $m['gallery_ids'] : [];
$is_en     = (hprt_admin_lang() === 'en');
?>
<div class="hprt-prod-sections">

    <div class="hprt-form-section">
        <h3 class="hprt-section-title"><?php echo $is_en ? '1. Product Identity &amp; Highlights' : '1. Thông tin định danh &amp; Điểm nổi bật'; ?></h3>
        <div class="hprt-sec1-layout">
            <div class="hprt-sec1-fields">
                <div class="hprt-mb-field" id="hprt-title-slot">
                    <label for="title"><?php echo $is_en ? 'Product Name' : 'Tên sản phẩm'; ?> <span style="color:#dc2626;">*</span></label>
                </div>

                <div class="hprt-row-slug-model">
                    <div class="hprt-mb-field" id="hprt-slug-slot">
                        <label for="post_name"><?php echo $is_en ? 'URL Slug' : 'Đường dẫn (Slug)'; ?></label>
                    </div>
                    <div class="hprt-mb-field">
                        <label for="hprt_model_code"><?php echo esc_html(hprt_admin_t('prod.model_code')); ?></label>
                        <input type="text" id="hprt_model_code" name="hprt_model_code" value="<?php echo esc_attr($m['model_code']); ?>" placeholder="<?php echo $is_en ? 'e.g. TP80K, N41...' : 'Ví dụ: TP80K, N41...'; ?>">
                    </div>
                </div>

                <div class="hprt-mb-field">
                    <label for="hprt_tagline"><?php echo esc_html(hprt_admin_t('prod.tagline')); ?></label>
                    <input type="text" id="hprt_tagline" name="hprt_tagline" value="<?php echo esc_attr($m['short_tagline']); ?>" placeholder="<?php echo $is_en ? 'e.g. High-speed 80mm thermal receipt printer' : 'Ví dụ: Máy in hóa đơn nhiệt tốc độ cao 80mm'; ?>">
                </div>

                <div class="hprt-row-meta3">
                    <div class="hprt-mb-field">
                        <label for="hprt_badge"><?php echo esc_html(hprt_admin_t('prod.badge')); ?></label>
                        <select id="hprt_badge" name="hprt_badge">
                            <option value=""><?php echo $is_en ? 'None' : 'Không có'; ?></option>
                            <option value="Nổi bật" <?php selected($m['badge'], 'Nổi bật'); ?>><?php echo $is_en ? 'Featured' : 'Nổi bật'; ?></option>
                            <option value="Mới" <?php selected($m['badge'], 'Mới'); ?>><?php echo $is_en ? 'New' : 'Mới'; ?></option>
                            <option value="Bán chạy" <?php selected($m['badge'], 'Bán chạy'); ?>><?php echo $is_en ? 'Best Seller' : 'Bán chạy'; ?></option>
                        </select>
                    </div>
                    <div class="hprt-mb-field">
                        <label for="hprt_warranty_months"><?php echo $is_en ? 'Multimex Warranty (months)' : 'Bảo hành tại Multimex (tháng)'; ?></label>
                        <input type="number" id="hprt_warranty_months" name="hprt_warranty_months" value="<?php echo esc_attr((string) $m['warranty_months']); ?>" min="0" max="60">
                    </div>
                    <div class="hprt-mb-field">
                        <label for="hprt_multimex_url"><?php echo $is_en ? 'Multimex Reference URL' : 'Liên kết tham chiếu Multimex'; ?></label>
                        <input type="url" id="hprt_multimex_url" name="hprt_multimex_url" value="<?php echo esc_attr($m['multimex_url']); ?>" placeholder="https://multimex.com.vn/...">
                    </div>
                </div>

                <div class="hprt-mb-field">
                    <label for="hprt_highlights"><?php echo esc_html(hprt_admin_t('prod.highlights')); ?></label>
                    <textarea id="hprt_highlights" name="hprt_highlights" rows="4" placeholder="<?php echo $is_en ? 'Enter one highlight per line...' : 'Nhập từng ưu điểm, mỗi dòng 1 ý...'; ?>"><?php echo esc_textarea(implode("\n", $m['highlights'])); ?></textarea>
                </div>

                <div class="hprt-mb-field hprt-mb-checkbox">
                    <label>
                        <input type="checkbox" name="hprt_featured" value="1" <?php checked($m['is_featured']); ?>>
                        <?php echo $is_en ? 'Show in Homepage Featured Products' : 'Hiển thị ở mục Sản phẩm nổi bật Trang chủ'; ?>
                    </label>
                </div>
            </div>

            <div class="hprt-sec1-thumb">
                <div class="hprt-mb-field" id="hprt-featured-img-slot">
                    <label><?php echo $is_en ? 'Main Featured Image' : 'Ảnh đại diện chính'; ?></label>
                </div>
            </div>
        </div>
    </div>

    <div class="hprt-form-section">
        <div class="hprt-section-head">
            <h3 class="hprt-section-title"><?php echo $is_en ? '2. Product Image Gallery' : '2. Thư viện ảnh sản phẩm'; ?></h3>
            <button type="button" class="button hprt-btn-pick-gallery">+ <?php echo $is_en ? 'Select Gallery Images' : 'Chọn ảnh thư viện'; ?></button>
        </div>
        <input type="hidden" id="hprt_gallery_ids" name="hprt_gallery_ids" value="<?php echo esc_attr(implode(',', $gal_ids)); ?>">
        <div class="hprt-gallery-preview" id="hprt_gallery_preview">
            <?php foreach ($gal_ids as $aid) :
                $thumb = wp_get_attachment_image_url((int) $aid, 'thumbnail');
                if (!$thumb) {
                    continue;
                }
            ?>
                <div class="hprt-gal-item" data-id="<?php echo esc_attr((string) $aid); ?>">
                    <img src="<?php echo esc_url($thumb); ?>" alt="">
                    <button type="button" class="hprt-gal-remove" title="Xóa ảnh">&times;</button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="hprt-form-section">
        <div class="hprt-section-head">
            <h3 class="hprt-section-title"><?php echo $is_en ? '3. Technical Specifications' : '3. Bảng thông số kỹ thuật'; ?></h3>
            <button type="button" class="button hprt-btn-add-spec">+ <?php echo $is_en ? 'Add Spec' : 'Thêm thông số'; ?></button>
        </div>
        <?php
        $flat_specs = [];
        foreach ($specs as $k => $v) {
            if (is_array($v) && isset($v['items']) && is_array($v['items'])) {
                $grp_name = (string) ($v['group'] ?? 'Thông số');
                foreach ($v['items'] as $row) {
                    $flat_specs[] = [
                        'group' => $grp_name,
                        'label' => (string) ($row['label'] ?? ''),
                        'value' => (string) ($row['value'] ?? ''),
                    ];
                }
            } else {
                $flat_specs[] = [
                    'group' => 'Thông số',
                    'label' => (string) $k,
                    'value' => is_scalar($v) ? (string) $v : (string) wp_json_encode($v, JSON_UNESCAPED_UNICODE),
                ];
            }
        }
        ?>
        <table class="hprt-repeat-table" id="hprt_specs_table">
            <thead>
                <tr>
                    <th style="width:24%;"><?php echo $is_en ? 'Spec Group' : 'Nhóm thông số'; ?></th>
                    <th style="width:28%;"><?php echo $is_en ? 'Spec Name' : 'Tên thông số'; ?></th>
                    <th><?php echo $is_en ? 'Value' : 'Giá trị'; ?></th>
                    <th style="width:52px;"></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($flat_specs)) : ?>
                    <tr>
                        <td><input type="text" name="hprt_spec_groups[]" placeholder="<?php echo $is_en ? 'e.g. Printing' : 'Ví dụ: In ấn'; ?>"></td>
                        <td><input type="text" name="hprt_spec_keys[]" placeholder="<?php echo $is_en ? 'e.g. Resolution' : 'Ví dụ: Độ phân giải'; ?>"></td>
                        <td><input type="text" name="hprt_spec_vals[]" placeholder="<?php echo $is_en ? 'e.g. 203 dpi' : 'Ví dụ: 203 dpi'; ?>"></td>
                        <td><button type="button" class="hprt-row-remove" title="<?php echo $is_en ? 'Remove row' : 'Xóa dòng'; ?>">&times;</button></td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($flat_specs as $fs) : ?>
                        <tr>
                            <td><input type="text" name="hprt_spec_groups[]" value="<?php echo esc_attr($fs['group']); ?>" placeholder="<?php echo $is_en ? 'Group (e.g. Printing)' : 'Nhóm (vd: In ấn)'; ?>"></td>
                            <td><input type="text" name="hprt_spec_keys[]" value="<?php echo esc_attr($fs['label']); ?>" placeholder="<?php echo $is_en ? 'Spec name' : 'Tên thông số'; ?>"></td>
                            <td><input type="text" name="hprt_spec_vals[]" value="<?php echo esc_attr($fs['value']); ?>" placeholder="<?php echo $is_en ? 'Value' : 'Giá trị'; ?>"></td>
                            <td><button type="button" class="hprt-row-remove" title="<?php echo $is_en ? 'Remove row' : 'Xóa dòng'; ?>">&times;</button></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="hprt-form-section">
        <div class="hprt-section-head">
            <h3 class="hprt-section-title"><?php echo $is_en ? '4. Downloads &amp; Drivers' : '4. Tài liệu &amp; Driver tải về'; ?></h3>
            <button type="button" class="button hprt-btn-add-dl">+ <?php echo $is_en ? 'Add Document' : 'Thêm tài liệu'; ?></button>
        </div>
        <?php
        $dl_type_options = [
            'Drivers'      => 'Drivers',
            'Driver'       => 'Driver',
            'Manual'       => 'Manual (Hướng dẫn)',
            'Label Editor' => 'Label Editor',
            'SDK'          => 'SDK',
            'Leaflet'      => 'Leaflet (Brochure)',
            'Utility'      => 'Utility (Tiện ích)',
            'Software'     => 'Software (Phần mềm)',
        ];
        $dl_os_options = [
            '-'       => '— (Không rõ)',
            'Windows' => 'Windows',
            'Mac'     => 'Mac',
            'Linux'   => 'Linux',
            'Android' => 'Android',
            'iOS'     => 'iOS',
        ];
        ?>
        <table class="hprt-repeat-table" id="hprt_downloads_table">
            <thead>
                <tr>
                    <th style="width:22%;"><?php echo $is_en ? 'Document Name (optional)' : 'Tên tài liệu (tùy chọn)'; ?></th>
                    <th style="width:16%;"><?php echo $is_en ? 'Type' : 'Loại'; ?></th>
                    <th style="width:14%;"><?php echo $is_en ? 'OS' : 'Hệ điều hành'; ?></th>
                    <th style="width:14%;"><?php echo $is_en ? 'Version' : 'Phiên bản'; ?></th>
                    <th><?php echo $is_en ? 'Download URL' : 'Đường dẫn tải (URL)'; ?></th>
                    <th style="width:52px;"></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($downloads)) : ?>
                    <tr>
                        <td><input type="text" name="hprt_dl_names[]" placeholder="Ví dụ: Driver Windows"></td>
                        <td>
                            <select name="hprt_dl_types[]">
                                <?php foreach ($dl_type_options as $opt_val => $opt_label) : ?>
                                    <option value="<?php echo esc_attr($opt_val); ?>"><?php echo esc_html($opt_label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <select name="hprt_dl_os[]">
                                <?php foreach ($dl_os_options as $ov => $ol) : ?>
                                    <option value="<?php echo esc_attr($ov); ?>"><?php echo esc_html($ol); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td><input type="text" name="hprt_dl_versions[]" placeholder="vd: V1.0"></td>
                        <td><input type="url" name="hprt_dl_urls[]" placeholder="https://..."></td>
                        <td><button type="button" class="hprt-row-remove" title="Xóa dòng">&times;</button></td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($downloads as $dl) :
                        $dl_type = (string) ($dl['type'] ?? 'Drivers');
                        $dl_name = (string) ($dl['name'] ?? $dl['label'] ?? '');
                        $dl_os   = (string) ($dl['os'] ?? '-');
                        $dl_ver  = (string) ($dl['version'] ?? '');
                        $opts = $dl_type_options;
                        if ($dl_type !== '' && !isset($opts[$dl_type])) {
                            $opts[$dl_type] = $dl_type;
                        }
                        $os_opts = $dl_os_options;
                        if ($dl_os !== '' && !isset($os_opts[$dl_os])) {
                            $os_opts[$dl_os] = $dl_os;
                        }
                    ?>
                        <tr>
                            <td><input type="text" name="hprt_dl_names[]" value="<?php echo esc_attr($dl_name); ?>" placeholder="Tên tài liệu (tùy chọn)"></td>
                            <td>
                                <select name="hprt_dl_types[]">
                                    <?php foreach ($opts as $opt_val => $opt_label) : ?>
                                        <option value="<?php echo esc_attr($opt_val); ?>" <?php selected($dl_type, $opt_val); ?>><?php echo esc_html($opt_label); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <select name="hprt_dl_os[]">
                                    <?php foreach ($os_opts as $ov => $ol) : ?>
                                        <option value="<?php echo esc_attr($ov); ?>" <?php selected($dl_os, $ov); ?>><?php echo esc_html($ol); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><input type="text" name="hprt_dl_versions[]" value="<?php echo esc_attr($dl_ver); ?>" placeholder="vd: V1.0"></td>
                            <td><input type="url" name="hprt_dl_urls[]" value="<?php echo esc_attr((string) ($dl['url'] ?? '')); ?>" placeholder="https://..."></td>
                            <td><button type="button" class="hprt-row-remove" title="Xóa dòng">&times;</button></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
