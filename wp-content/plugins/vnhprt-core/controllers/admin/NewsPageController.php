<?php
if (!defined('ABSPATH')) {
    exit;
}

hprt_vn_register_post_page_admin([
    'post_type'         => 'post',
    'title_placeholder' => hprt_admin_lang() === 'en' ? 'News title' : 'Tiêu đề tin tức',
    'back_label'        => hprt_admin_lang() === 'en' ? 'Back to News List' : 'Quay lại danh sách tin tức',
]);

add_action('init', function (): void {
    $obj = get_post_type_object('post');
    if ($obj && isset($obj->labels)) {
        $is_en = (hprt_admin_lang() === 'en');
        $obj->labels->name          = hprt_admin_t('menu.news');
        $obj->labels->singular_name = hprt_admin_t('menu.news');
        $obj->labels->add_new       = $is_en ? 'Add News' : 'Thêm tin tức mới';
        $obj->labels->add_new_item  = $is_en ? 'Add News' : 'Thêm tin tức mới';
        $obj->labels->edit_item     = $is_en ? 'Edit News' : 'Chỉnh sửa tin tức';
        $obj->labels->new_item      = $is_en ? 'New Article' : 'Tin tức mới';
        $obj->labels->search_items  = $is_en ? 'Search News' : 'Tìm tin tức';
        $obj->labels->not_found     = $is_en ? 'No news found' : 'Không tìm thấy tin tức nào';
    }
}, 20);

add_filter('manage_post_posts_columns', function (array $cols): array {
    unset($cols['author'], $cols['tags'], $cols['comments']);
    if (isset($cols['categories'])) {
        $cols['categories'] = hprt_admin_lang() === 'en' ? 'Category' : 'Chuyên mục';
    }
    return $cols;
}, 99);

add_action('add_meta_boxes', function (): void {
    $is_en = (hprt_admin_lang() === 'en');
    add_meta_box(
        'hprt_event_meta_box',
        $is_en ? 'Event Details (for Events & Exhibitions category)' : 'Thông tin Sự kiện (dành cho chuyên mục Sự kiện & Triển lãm)',
        function (\WP_Post $post) use ($is_en): void {
            wp_nonce_field('hprt_save_event_meta', 'hprt_event_meta_nonce');
            $date  = (string) get_post_meta($post->ID, '_hprt_event_date', true);
            $venue = (string) get_post_meta($post->ID, '_hprt_event_venue', true);
            $booth = (string) get_post_meta($post->ID, '_hprt_event_booth', true);
            ?>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;">
                <div>
                    <label for="hprt_event_date" style="display:block;font-weight:600;margin-bottom:4px;"><?php echo $is_en ? 'Date' : 'Thời gian triển lãm'; ?></label>
                    <input type="text" id="hprt_event_date" name="hprt_event_date" value="<?php echo esc_attr($date); ?>" placeholder="September 4, 2026" style="width:100%;">
                </div>
                <div>
                    <label for="hprt_event_venue" style="display:block;font-weight:600;margin-bottom:4px;"><?php echo $is_en ? 'Venue' : 'Địa điểm'; ?></label>
                    <input type="text" id="hprt_event_venue" name="hprt_event_venue" value="<?php echo esc_attr($venue); ?>" placeholder="Messe Berlin" style="width:100%;">
                </div>
                <div>
                    <label for="hprt_event_booth" style="display:block;font-weight:600;margin-bottom:4px;"><?php echo $is_en ? 'Booth No' : 'Số gian hàng'; ?></label>
                    <input type="text" id="hprt_event_booth" name="hprt_event_booth" value="<?php echo esc_attr($booth); ?>" placeholder="No.: H20-139" style="width:100%;">
                </div>
            </div>
            <?php
        },
        'post',
        'normal',
        'default'
    );
});

add_action('save_post_post', function (int $post_id): void {
    if (!isset($_POST['hprt_event_meta_nonce']) || !wp_verify_nonce((string) $_POST['hprt_event_meta_nonce'], 'hprt_save_event_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    foreach (['_hprt_event_date' => 'hprt_event_date', '_hprt_event_venue' => 'hprt_event_venue', '_hprt_event_booth' => 'hprt_event_booth'] as $meta_key => $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $meta_key, sanitize_text_field(wp_unslash((string) $_POST[$field])));
        }
    }
});
