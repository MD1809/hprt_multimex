<?php
if (!defined('ABSPATH')) {
    exit;
}

hprt_vn_register_post_page_admin([
    'post_type'         => 'hprt_inquiry',
    'use_block_editor'  => true,
    'title_placeholder' => hprt_admin_lang() === 'en' ? 'Request Title / Customer Name' : 'Tiêu đề yêu cầu / Tên khách hàng',
    'back_label'        => hprt_admin_lang() === 'en' ? 'Back to Quote Requests' : 'Quay lại danh sách yêu cầu',
]);
