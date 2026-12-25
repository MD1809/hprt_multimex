<?php
if (!defined('ABSPATH')) {
    exit;
}

function hprt_vn_get_product_meta(int $post_id): array {
    $highlights = get_post_meta($post_id, '_hprt_highlights', true);
    if (!is_array($highlights)) {
        $highlights = array_values(array_filter(array_map('trim', explode("\n", (string) $highlights))));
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

    $spec_keys = $_POST['hprt_spec_keys'] ?? null;
    $spec_vals = $_POST['hprt_spec_vals'] ?? null;
    if (is_array($spec_keys) && is_array($spec_vals)) {
        $specs_arr = [];
        foreach ($spec_keys as $i => $raw_k) {
            $k = sanitize_text_field((string) $raw_k);
            $v = sanitize_text_field((string) ($spec_vals[$i] ?? ''));
            if ($k !== '') {
                $specs_arr[$k] = $v;
            }
        }
        update_post_meta($post_id, '_hprt_specs_json', wp_json_encode($specs_arr, JSON_UNESCAPED_UNICODE));
    } elseif (isset($_POST['hprt_specs_json'])) {
        $specs_raw = wp_unslash((string) $_POST['hprt_specs_json']);
        $specs_dec = json_decode($specs_raw, true);
        if (is_array($specs_dec)) {
            update_post_meta($post_id, '_hprt_specs_json', wp_json_encode($specs_dec, JSON_UNESCAPED_UNICODE));
        }
    }

    $dl_names = $_POST['hprt_dl_names'] ?? null;
    $dl_types = $_POST['hprt_dl_types'] ?? null;
    $dl_urls  = $_POST['hprt_dl_urls'] ?? null;
    if (is_array($dl_names) && is_array($dl_urls)) {
        $dl_arr = [];
        foreach ($dl_names as $i => $raw_name) {
            $name = sanitize_text_field((string) $raw_name);
            $type = sanitize_text_field((string) ($dl_types[$i] ?? 'Driver'));
            $url  = esc_url_raw((string) ($dl_urls[$i] ?? ''));
            if ($name !== '' || $url !== '') {
                $dl_arr[] = [
                    'name' => $name ?: 'Tài liệu HPRT',
                    'type' => $type ?: 'Driver',
                    'url'  => $url,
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
});

add_action('acf/init', function (): void {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    acf_add_local_field_group([
        'key'      => 'group_hprt_product_vn',
        'title'    => 'Thông số sản phẩm HPRT (ACF)',
        'fields'   => [
            ['key' => 'field_hprt_model', 'label' => 'Mã Model', 'name' => '_hprt_model_code', 'type' => 'text'],
            ['key' => 'field_hprt_tagline', 'label' => 'Mô tả ngắn', 'name' => '_hprt_tagline', 'type' => 'text'],
            ['key' => 'field_hprt_badge', 'label' => 'Nhãn', 'name' => '_hprt_badge', 'type' => 'select', 'choices' => ['' => 'Không', 'Nổi bật' => 'Nổi bật', 'Mới' => 'Mới', 'Bán chạy' => 'Bán chạy']],
            ['key' => 'field_hprt_warranty', 'label' => 'Bảo hành (tháng)', 'name' => '_hprt_warranty_months', 'type' => 'number', 'default_value' => 12],
            ['key' => 'field_hprt_multimex', 'label' => 'URL trên Multimex', 'name' => '_hprt_multimex_url', 'type' => 'url'],
        ],
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'hprt_product']]],
    ]);
});
