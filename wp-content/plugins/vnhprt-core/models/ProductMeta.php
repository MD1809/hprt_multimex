<?php
if (!defined('ABSPATH')) {
    exit;
}

function hprt_vn_get_product_meta(int $post_id): array {
    $highlights_raw = get_post_meta($post_id, '_hprt_highlights', true);
    $raw_list = is_array($highlights_raw) ? $highlights_raw : [(string) $highlights_raw];
    $highlights = [];
    foreach ($raw_list as $item) {
        $parts = preg_split('/[\r\n●]+/u', (string) $item) ?: [];
        foreach ($parts as $part) {
            $clean = trim($part, " \t\n\r\0\x0B•●-");
            if ($clean !== '') {
                $highlights[] = $clean;
            }
        }
    }

    $specs_raw = get_post_meta($post_id, '_hprt_specs_json', true);
    $specs = is_array($specs_raw) ? $specs_raw : json_decode((string) $specs_raw, true);
    if (!is_array($specs)) {
        $specs = [];
    }

    $downloads_raw = get_post_meta($post_id, '_hprt_downloads_json', true);
    $downloads = is_array($downloads_raw) ? $downloads_raw : json_decode((string) $downloads_raw, true);
    if (!is_array($downloads)) {
        $downloads = [];
    }

    $gallery_ids = get_post_meta($post_id, '_hprt_gallery_ids', true);
    if (!is_array($gallery_ids)) {
        $gallery_ids = array_values(array_filter(array_map('intval', explode(',', (string) $gallery_ids))));
    }

    return [
        'model_code'      => (string) get_post_meta($post_id, '_hprt_model_code', true),
        'short_tagline'   => (string) get_post_meta($post_id, '_hprt_tagline', true),
        'badge'           => (string) get_post_meta($post_id, '_hprt_badge', true),
        'is_featured'     => (bool) get_post_meta($post_id, '_hprt_featured', true),
        'warranty_months' => (int) (get_post_meta($post_id, '_hprt_warranty_months', true) ?: 12),
        'multimex_url'    => (string) get_post_meta($post_id, '_hprt_multimex_url', true),
        'highlights'      => $highlights,
        'specs'           => $specs,
        'downloads'       => $downloads,
        'gallery_ids'     => $gallery_ids,
    ];
}

add_action('add_meta_boxes', function (): void {
    add_meta_box(
        'hprt_product_details_box',
        'Thông tin & Thông số kỹ thuật HPRT Việt Nam',
        'hprt_vn_render_product_metabox',
        'hprt_product',
        'normal',
        'high'
    );
});

function hprt_vn_render_product_metabox(WP_Post $post): void {
    wp_nonce_field('hprt_vn_save_product', 'hprt_vn_product_nonce');
    $m = hprt_vn_get_product_meta($post->ID);
    $specs_pretty = !empty($m['specs']) ? wp_json_encode($m['specs'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '';
    $dl_pretty = !empty($m['downloads']) ? wp_json_encode($m['downloads'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '';
    include HPRT_VN_CORE_PATH . 'views/product-metabox.php';
}

add_action('save_post_hprt_product', function (int $post_id): void {
    if (!isset($_POST['hprt_vn_product_nonce']) || !wp_verify_nonce($_POST['hprt_vn_product_nonce'], 'hprt_vn_save_product')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    update_post_meta($post_id, '_hprt_model_code', sanitize_text_field($_POST['hprt_model_code'] ?? ''));
    update_post_meta($post_id, '_hprt_tagline', sanitize_text_field($_POST['hprt_tagline'] ?? ''));
    update_post_meta($post_id, '_hprt_badge', sanitize_text_field($_POST['hprt_badge'] ?? ''));
    update_post_meta($post_id, '_hprt_warranty_months', absint($_POST['hprt_warranty_months'] ?? 12));
    update_post_meta($post_id, '_hprt_multimex_url', esc_url_raw($_POST['hprt_multimex_url'] ?? ''));
    update_post_meta($post_id, '_hprt_featured', !empty($_POST['hprt_featured']) ? '1' : '0');

    $hl_raw = (string) ($_POST['hprt_highlights'] ?? '');
    $hl = array_values(array_filter(array_map('sanitize_text_field', explode("\n", $hl_raw))));
    update_post_meta($post_id, '_hprt_highlights', $hl);

    $g_raw = (string) ($_POST['hprt_gallery_ids'] ?? '');
    $g_ids = array_values(array_filter(array_map('absint', explode(',', $g_raw))));
    update_post_meta($post_id, '_hprt_gallery_ids', $g_ids);

    $spec_groups = $_POST['hprt_spec_groups'] ?? null;
    $spec_keys   = $_POST['hprt_spec_keys'] ?? null;
    $spec_vals   = $_POST['hprt_spec_vals'] ?? null;
    if (is_array($spec_keys) && is_array($spec_vals)) {
        $grouped = [];
        foreach ($spec_keys as $i => $raw_k) {
            $g = is_array($spec_groups) ? sanitize_text_field((string) ($spec_groups[$i] ?? '')) : '';
            $g = $g !== '' ? $g : 'Thông số';
            $k = sanitize_text_field((string) $raw_k);
            $v = sanitize_text_field((string) ($spec_vals[$i] ?? ''));
            if ($k !== '' || $v !== '') {
                if (!isset($grouped[$g])) {
                    $grouped[$g] = [
                        'group' => $g,
                        'items' => [],
                    ];
                }
                $grouped[$g]['items'][] = [
                    'label' => $k,
                    'value' => $v,
                ];
            }
        }
        update_post_meta($post_id, '_hprt_specs_json', wp_json_encode(array_values($grouped), JSON_UNESCAPED_UNICODE));
    } elseif (isset($_POST['hprt_specs_json'])) {
        $specs_raw = wp_unslash((string) $_POST['hprt_specs_json']);
        $specs_dec = json_decode($specs_raw, true);
        if (is_array($specs_dec)) {
            update_post_meta($post_id, '_hprt_specs_json', wp_json_encode($specs_dec, JSON_UNESCAPED_UNICODE));
        }
    }

    $dl_names    = $_POST['hprt_dl_names'] ?? null;
    $dl_types    = $_POST['hprt_dl_types'] ?? null;
    $dl_os       = $_POST['hprt_dl_os'] ?? null;
    $dl_versions = $_POST['hprt_dl_versions'] ?? null;
    $dl_urls     = $_POST['hprt_dl_urls'] ?? null;
    if (is_array($dl_names) && is_array($dl_urls)) {
        $dl_arr = [];
        foreach ($dl_names as $i => $raw_name) {
            $name = sanitize_text_field((string) $raw_name);
            $type = sanitize_text_field((string) ($dl_types[$i] ?? 'Driver'));
            $os   = is_array($dl_os) ? sanitize_text_field((string) ($dl_os[$i] ?? '-')) : '-';
            $ver  = is_array($dl_versions) ? sanitize_text_field((string) ($dl_versions[$i] ?? '')) : '';
            $url  = esc_url_raw((string) ($dl_urls[$i] ?? ''));
            if ($name !== '' || $url !== '') {
                $dl_arr[] = [
                    'name'    => $name,
                    'type'    => $type ?: 'Driver',
                    'os'      => $os ?: '-',
                    'version' => $ver,
                    'url'     => $url,
                ];
            }
        }
        update_post_meta($post_id, '_hprt_downloads_json', wp_json_encode($dl_arr, JSON_UNESCAPED_UNICODE));
    } elseif (isset($_POST['hprt_downloads_json'])) {
        $dl_raw = wp_unslash((string) $_POST['hprt_downloads_json']);
        $dl_dec = json_decode($dl_raw, true);
        if (is_array($dl_dec)) {
            update_post_meta($post_id, '_hprt_downloads_json', wp_json_encode($dl_dec, JSON_UNESCAPED_UNICODE));
        }
    }
}, 99);
