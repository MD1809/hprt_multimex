<?php
if (!defined('ABSPATH')) {
    exit;
}

hprt_vn_register_post_page_admin([
    'post_type'         => 'hprt_brand',
    'title_placeholder' => 'Tên thương hiệu (vd: HPRT, Hanin, iDPRT...)',
    'back_label'        => 'Quay lại danh sách thương hiệu',
]);
