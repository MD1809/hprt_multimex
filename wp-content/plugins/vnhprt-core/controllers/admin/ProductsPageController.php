<?php
if (!defined('ABSPATH')) {
    exit;
}

hprt_vn_register_post_page_admin([
    'post_type'         => 'hprt_product',
    'title_placeholder' => hprt_admin_lang() === 'en' ? 'Product Name' : 'Tên sản phẩm',
    'back_label'        => hprt_admin_lang() === 'en' ? 'Back to Product List' : 'Quay lại danh sách sản phẩm',
]);
