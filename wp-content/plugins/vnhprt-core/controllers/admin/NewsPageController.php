<?php
if (!defined('ABSPATH')) {
    exit;
}

hprt_vn_register_post_page_admin([
    'post_type'         => 'post',
    'title_placeholder' => 'Tiêu đề tin tức',
    'back_label'        => 'Quay lại danh sách tin tức',
]);
