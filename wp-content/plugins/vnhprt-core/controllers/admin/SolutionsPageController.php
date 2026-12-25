<?php
if (!defined('ABSPATH')) {
    exit;
}

hprt_vn_register_post_page_admin([
    'post_type'         => 'hprt_solution',
    'title_placeholder' => 'Tên giải pháp',
    'back_label'        => 'Quay lại danh sách giải pháp',
]);
