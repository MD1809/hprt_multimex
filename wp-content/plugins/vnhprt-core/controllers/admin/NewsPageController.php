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
