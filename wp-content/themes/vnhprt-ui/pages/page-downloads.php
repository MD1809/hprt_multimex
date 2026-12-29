<?php
/**
 * Template Name: Hỗ trợ & Tải Driver HPRT
 */
get_header();
$prods = get_posts([
    'post_type'      => 'hprt_product',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'title',
    'order'          => 'ASC',
]);

$dl_items    = [];
$model_opts  = [];
$type_opts   = [];
$os_opts     = [];

foreach ($prods as $p) {
    $m = hprt_vn_get_product_meta($p->ID);
    if (empty($m['downloads'])) {
        continue;
    }
    $model_label = $m['model_code'] ?: $p->post_title;
    $model_key   = strtolower($model_label);
    if ($model_label !== '' && !isset($model_opts[$model_key])) {
        $model_opts[$model_key] = $model_label;
    }

    foreach ($m['downloads'] as $dl) {
        $type = trim((string) ($dl['type'] ?? 'Drivers')) ?: 'Drivers';
        $url  = (string) ($dl['url'] ?? '#');
        $raw_name = trim((string) ($dl['name'] ?? $dl['label'] ?? ''));
        $title = $raw_name !== '' ? $raw_name : ($type . ' – ' . $model_label);

        $os = trim((string) ($dl['os'] ?? ''));
        if ($os === '') {
            $hay = strtolower($title . ' ' . $type);
            if (str_contains($hay, 'windows') || str_contains($hay, 'win')) {
                $os = 'Windows';
            } elseif (str_contains($hay, 'mac')) {
                $os = 'Mac';
            } elseif (str_contains($hay, 'linux')) {
                $os = 'Linux';
            } else {
                $os = '-';
            }
        }
        $ver = trim((string) ($dl['version'] ?? '')) ?: '-';

        $type_key = strtolower($type);
        if (!isset($type_opts[$type_key])) {
            $type_opts[$type_key] = $type;
        }
        if ($os !== '-' && !isset($os_opts[strtolower($os)])) {
            $os_opts[strtolower($os)] = $os;
        }

        $dl_items[] = [
            'post_id'     => $p->ID,
            'permalink'   => get_permalink($p->ID),
            'model_key'   => $model_key,
            'model_label' => $model_label,
            'title'       => $title,
            'type'        => $type,
            'type_key'    => $type_key,
            'os'          => $os,
            'os_key'      => strtolower($os),
            'version'     => $ver,
            'url'         => $url,
        ];
    }
}
asort($model_opts);
asort($type_opts);
asort($os_opts);
?>

<section class="container-fluid hprt-dl-page-wrap">
    <div class="container">
        <div class="hprt-dl-filters">
            <div class="hprt-dl-select-wrap">
                <select id="dl_filter_model" class="hprt-dl-select" aria-label="Lọc theo sản phẩm">
                    <option value=""><?php echo esc_html(hprt_t('dl.all_products', 'Tất cả Sản phẩm')); ?></option>
                    <?php foreach ($model_opts as $mk => $ml) : ?>
                        <option value="<?php echo esc_attr($mk); ?>"><?php echo esc_html($ml); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="hprt-dl-select-wrap">
                <select id="dl_filter_type" class="hprt-dl-select" aria-label="Lọc theo loại tài liệu">
                    <option value=""><?php echo esc_html(hprt_t('dl.all_types', 'Tất cả Loại')); ?></option>
                    <?php foreach ($type_opts as $tk => $tl) : ?>
                        <option value="<?php echo esc_attr($tk); ?>"><?php echo esc_html($tl); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="hprt-dl-select-wrap">
                <select id="dl_filter_os" class="hprt-dl-select" aria-label="Lọc theo hệ điều hành">
                    <option value=""><?php echo esc_html(hprt_t('dl.all_os', 'Tất cả Hệ điều hành')); ?></option>
                    <?php foreach ($os_opts as $ok => $ol) : ?>
                        <option value="<?php echo esc_attr($ok); ?>"><?php echo esc_html($ol); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="hprt-dl-table-scroll">
            <table class="hprt-dl-table" id="hprtDlTable">
                <thead>
                    <tr>
                        <th style="width:44%;"><?php echo esc_html(hprt_t('dl.col_product')); ?></th>
                        <th style="width:14%;"><?php echo esc_html(hprt_t('dl.col_category')); ?></th>
                        <th style="width:14%;"><?php echo esc_html(hprt_t('dl.col_os')); ?></th>
                        <th style="width:12%;"><?php echo esc_html(hprt_t('dl.col_version')); ?></th>
                        <th style="width:16%;"><?php echo esc_html(hprt_t('dl.col_action')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dl_items as $item) : ?>
                        <tr class="hprt-dl-row"
                            data-model="<?php echo esc_attr($item['model_key']); ?>"
                            data-type="<?php echo esc_attr($item['type_key']); ?>"
                            data-os="<?php echo esc_attr($item['os_key']); ?>">
                            <td class="hprt-dl-cell-title">
                                <span class="hprt-dl-list-icon" aria-hidden="true">&#9776;</span>
                                <a href="<?php echo esc_url($item['permalink']); ?>"><?php echo esc_html($item['title']); ?></a>
                            </td>
                            <td class="hprt-dl-cell-center"><?php echo esc_html($item['type']); ?></td>
                            <td class="hprt-dl-cell-center"><?php echo esc_html($item['os']); ?></td>
                            <td class="hprt-dl-cell-center"><?php echo esc_html($item['version']); ?></td>
                            <td class="hprt-dl-cell-center">
                                <a href="<?php echo esc_url($item['url']); ?>"
                                   target="_blank"
                                   rel="noopener"
                                   class="hprt-dl-btn hprt-track-dl"
                                   data-post-id="<?php echo esc_attr((string) $item['post_id']); ?>"
                                   data-dl-type="<?php echo esc_attr($item['type']); ?>">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    <?php echo esc_html(hprt_t('dl.btn_download')); ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div id="hprtDlEmpty" class="hprt-pf-empty" style="display:none;margin-top:20px;">
            <p><?php echo esc_html(hprt_t('dl.empty', 'Không tìm thấy tài liệu phù hợp với bộ lọc đã chọn.')); ?></p>
            <button type="button" class="uc-btn orange" id="hprtDlReset"><?php echo esc_html(hprt_t('prod.reset_filter', 'Đặt lại bộ lọc')); ?></button>
        </div>

        <div class="hprt-dl-pagination" id="hprtDlPagination"></div>
    </div>
</section>

<?php get_footer();
