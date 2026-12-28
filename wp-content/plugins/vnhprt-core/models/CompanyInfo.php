<?php
if (!defined('ABSPATH')) {
    exit;
}

function hprt_vn_default_company_info(): array {
    return [
        'contact_box_title' => 'LIÊN HỆ HPRT VIỆT NAM',
        'brand_name'        => 'HPRT Việt Nam',
        'company_name'      => 'Công Ty TNHH Thương Mại Và Dịch Vụ Tổng Hợp Multimex Việt Nam',
        'short_name'        => 'Multimex Việt Nam',
        'mst'               => '0107267493',
        'domain'            => 'hprt.com.vn',
        'multimex_url'      => 'https://multimex.com.vn/',
        'facebook_url'      => 'https://www.facebook.com/masomavachmultimexvn/',
        'hotline_hn'        => '0243.9949.888',
        'hotline_hcm'       => '0283.8826.668',
        'email'             => 'info@multimex.com.vn',
        'support_email'     => 'support@hprt.com.vn',
        'branches'          => [
            [
                'region'  => 'Trụ sở chính Hà Nội',
                'address' => 'Lô 18 Khu Đô Thị Định Công, Quận Hoàng Mai, Tp. Hà Nội',
                'phone'   => '0243.9949.888',
                'hours'   => 'Thứ 2 – Thứ 7: 08:00 – 17:30',
            ],
            [
                'region'  => 'Chi nhánh Đà Nẵng',
                'address' => 'Số 276/5 đường Hải Phòng, Quận Thanh Khê, Tp. Đà Nẵng',
                'phone'   => '0243.9949.888',
                'hours'   => 'Thứ 2 – Thứ 7: 08:00 – 17:30',
            ],
            [
                'region'  => 'Chi nhánh TP. Hồ Chí Minh',
                'address' => 'Số 159/43/12 Bạch Đằng, Phường 2, Quận Tân Bình, Tp. Hồ Chí Minh',
                'phone'   => '0283.8826.668',
                'hours'   => 'Thứ 2 – Thứ 7: 08:00 – 17:30',
            ],
        ],
    ];
}

function hprt_vn_company_info(): array {
    $defaults = hprt_vn_default_company_info();
    $saved    = get_option('hprt_vn_company_info', []);
    if (!is_array($saved) || empty($saved)) {
        return $defaults;
    }
    $merged = array_merge($defaults, $saved);
    if (!isset($saved['branches']) || !is_array($saved['branches'])) {
        $merged['branches'] = $defaults['branches'];
    }
    return $merged;
}
