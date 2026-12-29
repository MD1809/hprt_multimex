<?php
if (!defined('ABSPATH')) {
    exit;
}

hprt_vn_register_post_page_admin([
    'post_type'         => 'hprt_brand',
    'title_placeholder' => hprt_admin_lang() === 'en' ? 'Brand name (e.g., HPRT, Hanin, iDPRT...)' : 'Tên thương hiệu (vd: HPRT, Hanin, iDPRT...)',
    'back_label'        => hprt_admin_lang() === 'en' ? 'Back to Brand List' : 'Quay lại danh sách thương hiệu',
]);
