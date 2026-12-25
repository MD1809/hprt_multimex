<?php
if (!defined('ABSPATH')) {
    exit;
}

$specs     = is_array($m['specs'] ?? null) ? $m['specs'] : [];
$downloads = is_array($m['downloads'] ?? null) ? $m['downloads'] : [];
$gal_ids   = is_array($m['gallery_ids'] ?? null) ? $m['gallery_ids'] : [];
?>
<div class="hprt-prod-sections">

    <div class="hprt-form-section">
        <h3 class="hprt-section-title">1. Thông tin định danh &amp; Điểm nổi bật</h3>
        <div class="hprt-sec1-layout">
            <div class="hprt-sec1-fields">
                <div class="hprt-mb-field" id="hprt-title-slot">
                    <label for="title">Tên sản phẩm <span style="color:#dc2626;">*</span></label>
                </div>

                <div class="hprt-row-slug-model">
                    <div class="hprt-mb-field" id="hprt-slug-slot">
                        <label for="post_name">Đường dẫn (Slug)</label>
                    </div>
                    <div class="hprt-mb-field">
                        <label for="hprt_model_code">Mã Model</label>
                        <input type="text" id="hprt_model_code" name="hprt_model_code" value="<?php echo esc_attr($m['model_code']); ?>" placeholder="Ví dụ: TP80K, N41...">
                    </div>
                </div>

                <div class="hprt-mb-field">
                    <label for="hprt_tagline">Mô tả ngắn chuẩn tiếng Việt</label>
                    <input type="text" id="hprt_tagline" name="hprt_tagline" value="<?php echo esc_attr($m['short_tagline']); ?>" placeholder="Ví dụ: Máy in hóa đơn nhiệt tốc độ cao 80mm">
                </div>

                <div class="hprt-row-meta3">
                    <div class="hprt-mb-field">
                        <label for="hprt_badge">Nhãn nổi bật</label>
                        <select id="hprt_badge" name="hprt_badge">
                            <option value="">Không có</option>
                            <option value="Nổi bật" <?php selected($m['badge'], 'Nổi bật'); ?>>Nổi bật</option>
                            <option value="Mới" <?php selected($m['badge'], 'Mới'); ?>>Mới</option>
                            <option value="Bán chạy" <?php selected($m['badge'], 'Bán chạy'); ?>>Bán chạy</option>
                        </select>
                    </div>
                    <div class="hprt-mb-field">
                        <label for="hprt_warranty_months">Bảo hành tại Multimex (tháng)</label>
                        <input type="number" id="hprt_warranty_months" name="hprt_warranty_months" value="<?php echo esc_attr((string) $m['warranty_months']); ?>" min="0" max="60">
                    </div>
                    <div class="hprt-mb-field">
                        <label for="hprt_multimex_url">Liên kết tham chiếu Multimex</label>
                        <input type="url" id="hprt_multimex_url" name="hprt_multimex_url" value="<?php echo esc_attr($m['multimex_url']); ?>" placeholder="https://multimex.com.vn/...">
                    </div>
                </div>

                <div class="hprt-mb-field">
                    <label for="hprt_highlights">Điểm nổi bật</label>
                    <textarea id="hprt_highlights" name="hprt_highlights" rows="4" placeholder="Nhập từng ưu điểm, mỗi dòng 1 ý..."><?php echo esc_textarea(implode("\n", $m['highlights'])); ?></textarea>
                </div>

                <div class="hprt-mb-field hprt-mb-checkbox">
                    <label>
                        <input type="checkbox" name="hprt_featured" value="1" <?php checked($m['is_featured']); ?>>
                        Hiển thị ở mục Sản phẩm nổi bật Trang chủ
                    </label>
                </div>
            </div>

            <div class="hprt-sec1-thumb">
                <div class="hprt-mb-field" id="hprt-featured-img-slot">
                    <label>Ảnh đại diện chính</label>
                </div>
            </div>
        </div>
    </div>

    <div class="hprt-form-section">
        <div class="hprt-section-head">
            <h3 class="hprt-section-title">2. Thư viện ảnh sản phẩm</h3>
            <button type="button" class="button hprt-btn-pick-gallery">+ Chọn ảnh thư viện</button>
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
            <h3 class="hprt-section-title">3. Bảng thông số kỹ thuật</h3>
            <button type="button" class="button hprt-btn-add-spec">+ Thêm thông số</button>
        </div>
        <table class="hprt-repeat-table" id="hprt_specs_table">
            <thead>
                <tr>
                    <th style="width:32%;">Tên thông số</th>
                    <th>Giá trị</th>
                    <th style="width:52px;"></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($specs)) : ?>
                    <tr>
                        <td><input type="text" name="hprt_spec_keys[]" placeholder="Ví dụ: Độ phân giải"></td>
                        <td><input type="text" name="hprt_spec_vals[]" placeholder="Ví dụ: 203 dpi"></td>
                        <td><button type="button" class="hprt-row-remove" title="Xóa dòng">&times;</button></td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($specs as $k => $v) : ?>
                        <tr>
                            <td><input type="text" name="hprt_spec_keys[]" value="<?php echo esc_attr((string) $k); ?>" placeholder="Tên thông số"></td>
                            <td><input type="text" name="hprt_spec_vals[]" value="<?php echo esc_attr(is_scalar($v) ? (string) $v : wp_json_encode($v, JSON_UNESCAPED_UNICODE)); ?>" placeholder="Giá trị"></td>
                            <td><button type="button" class="hprt-row-remove" title="Xóa dòng">&times;</button></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="hprt-form-section">
        <div class="hprt-section-head">
            <h3 class="hprt-section-title">4. Tài liệu &amp; Driver tải về</h3>
            <button type="button" class="button hprt-btn-add-dl">+ Thêm tài liệu</button>
        </div>
        <table class="hprt-repeat-table" id="hprt_downloads_table">
            <thead>
                <tr>
                    <th style="width:32%;">Tên tài liệu / Driver</th>
                    <th style="width:18%;">Loại</th>
                    <th>Đường dẫn tải (URL)</th>
                    <th style="width:52px;"></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($downloads)) : ?>
                    <tr>
                        <td><input type="text" name="hprt_dl_names[]" placeholder="Ví dụ: Driver Windows"></td>
                        <td>
                            <select name="hprt_dl_types[]">
                                <option value="Driver">Driver</option>
                                <option value="Manual">Hướng dẫn sử dụng</option>
                                <option value="SDK">SDK</option>
                                <option value="Software">Phần mềm</option>
                            </select>
                        </td>
                        <td><input type="url" name="hprt_dl_urls[]" placeholder="https://..."></td>
                        <td><button type="button" class="hprt-row-remove" title="Xóa dòng">&times;</button></td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($downloads as $dl) :
                        $dl_type = (string) ($dl['type'] ?? 'Driver');
                    ?>
                        <tr>
                            <td><input type="text" name="hprt_dl_names[]" value="<?php echo esc_attr((string) ($dl['name'] ?? '')); ?>" placeholder="Tên tài liệu"></td>
                            <td>
                                <select name="hprt_dl_types[]">
                                    <option value="Driver" <?php selected($dl_type, 'Driver'); ?>>Driver</option>
                                    <option value="Manual" <?php selected($dl_type, 'Manual'); ?>>Hướng dẫn sử dụng</option>
                                    <option value="SDK" <?php selected($dl_type, 'SDK'); ?>>SDK</option>
                                    <option value="Software" <?php selected($dl_type, 'Software'); ?>>Phần mềm</option>
                                </select>
                            </td>
                            <td><input type="url" name="hprt_dl_urls[]" value="<?php echo esc_attr((string) ($dl['url'] ?? '')); ?>" placeholder="https://..."></td>
                            <td><button type="button" class="hprt-row-remove" title="Xóa dòng">&times;</button></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
