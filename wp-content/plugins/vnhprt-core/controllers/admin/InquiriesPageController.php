<?php
if (!defined('ABSPATH')) {
    exit;
}

hprt_vn_register_post_page_admin([
    'post_type'         => 'hprt_inquiry',
    'use_block_editor'  => true,
    'title_placeholder' => 'Tiêu đề yêu cầu / Tên khách hàng',
    'back_label'        => 'Quay lại danh sách yêu cầu',
]);
