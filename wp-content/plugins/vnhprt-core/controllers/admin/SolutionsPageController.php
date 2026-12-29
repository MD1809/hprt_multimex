<?php
if (!defined('ABSPATH')) {
    exit;
}

hprt_vn_register_post_page_admin([
    'post_type'         => 'hprt_solution',
    'title_placeholder' => hprt_admin_lang() === 'en' ? 'Solution title' : 'Tên giải pháp',
    'back_label'        => hprt_admin_lang() === 'en' ? 'Back to Solution List' : 'Quay lại danh sách giải pháp',
]);
