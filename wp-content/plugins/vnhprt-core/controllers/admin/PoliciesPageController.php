<?php
if (!defined('ABSPATH')) {
    exit;
}

hprt_vn_register_post_page_admin([
    'post_type'         => 'hprt_policy',
    'title_placeholder' => hprt_admin_lang() === 'en' ? 'Policy title' : 'Tiêu đề chính sách',
    'back_label'        => hprt_admin_lang() === 'en' ? 'Back to Policy List' : 'Quay lại danh sách chính sách',
]);
