<?php
if (!defined('ABSPATH')) {
    exit;
}

hprt_vn_register_post_page_admin([
    'post_type'         => 'post',
    'title_placeholder' => 'Tiêu đề tin tức',
    'back_label'        => 'Quay lại danh sách tin tức',
]);

add_action('init', function (): void {
    $obj = get_post_type_object('post');
    if ($obj && isset($obj->labels)) {
        $obj->labels->name          = 'Tin tức';
        $obj->labels->singular_name = 'Tin tức';
        $obj->labels->add_new       = 'Thêm tin tức mới';
        $obj->labels->add_new_item  = 'Thêm tin tức mới';
        $obj->labels->edit_item     = 'Chỉnh sửa tin tức';
        $obj->labels->new_item      = 'Tin tức mới';
        $obj->labels->search_items  = 'Tìm tin tức';
        $obj->labels->not_found     = 'Không tìm thấy tin tức nào';
    }
}, 20);

add_filter('manage_post_posts_columns', function (array $cols): array {
    unset($cols['author'], $cols['tags'], $cols['comments']);
    if (isset($cols['categories'])) {
        $cols['categories'] = 'Chuyên mục';
    }
    return $cols;
}, 99);
