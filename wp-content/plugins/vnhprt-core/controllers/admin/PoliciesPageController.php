<?php
if (!defined('ABSPATH')) {
    exit;
}

hprt_vn_register_post_page_admin([
    'post_type'         => 'hprt_policy',
    'title_placeholder' => 'Tiêu đề chính sách',
    'back_label'        => 'Quay lại danh sách chính sách',
]);
