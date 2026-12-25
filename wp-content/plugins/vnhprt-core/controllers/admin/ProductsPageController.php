<?php
if (!defined('ABSPATH')) {
    exit;
}

hprt_vn_register_post_page_admin([
    'post_type'         => 'hprt_product',
    'title_placeholder' => 'Tên sản phẩm',
    'back_label'        => 'Quay lại danh sách sản phẩm',
]);
