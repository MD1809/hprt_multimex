<?php
if (!defined('ABSPATH')) {
    exit;
}
$company = function_exists('hprt_vn_company_info') ? hprt_vn_company_info() : [];
?>
<footer class="container-fluid">
    <div class="container" style="max-width:80%">
        <div class="row ft1">
            <div class="col-24 col-sm-5 item">
                <div class="title">Sản phẩm</div>
                <ul class="list">
                    <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-hoa-don-pos/')); ?>">Máy in hóa đơn POS</a></li>
                    <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-ma-vach-tem-nhan/')); ?>">Máy in mã vạch / nhãn</a></li>
                    <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-di-dong/')); ?>">Máy in di động</a></li>
                    <li><a href="<?php echo esc_url(home_url('/danh-muc/thiet-bi-in-tieu-dung/')); ?>">Điện tử tiêu dùng</a></li>
                    <li><a href="<?php echo esc_url(home_url('/danh-muc/may-quet-ma-vach/')); ?>">Máy quét mã vạch</a></li>
                    <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-truyen-nhiet-tto/')); ?>">Máy in TTO</a></li>
                    <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-det-ky-thuat-so/')); ?>">Máy in dệt kỹ thuật số</a></li>
                    <li><a href="<?php echo esc_url(home_url('/danh-muc/may-in-3d-cong-nghiep/')); ?>">Máy in 3D</a></li>
                    <li><a href="<?php echo esc_url(home_url('/danh-muc/thiet-bi-kiem-kho-pda/')); ?>">Thiết bị PDA</a></li>
                    <li><a href="<?php echo esc_url(home_url('/danh-muc/can-dien-tu-thuong-mai/')); ?>">Cân thương mại</a></li>
                </ul>
            </div>

            <div class="col-24 col-sm-4 item">
                <div class="title">Về HPRT Việt Nam</div>
                <ul class="list">
                    <li><a href="<?php echo esc_url(home_url('/gioi-thieu/')); ?>">Về chúng tôi</a></li>
                    <li><a href="<?php echo esc_url(home_url('/tin-tuc/')); ?>">Tin tức &amp; Sự kiện</a></li>
                    <li><a href="<?php echo esc_url(home_url('/thu-vien/')); ?>">Thư viện ảnh &amp; Video</a></li>
                    <li><a href="https://www.youtube.com/channel/UC8Bb4ybZVKUwrX5OfGDbcDg/videos" target="_blank" rel="noopener">Video</a></li>
                    <li><a href="<?php echo esc_url(home_url('/ho-tro-tai-ve/')); ?>">Hỗ trợ &amp; Tải Driver</a></li>
                    <li><a href="<?php echo esc_url(home_url('/lien-he/')); ?>">Liên hệ</a></li>
                </ul>
            </div>

            <div class="col-24 col-sm-4 item">
                <div class="title">Giải pháp</div>
                <ul class="list">
                    <li><a href="<?php echo esc_url(home_url('/giai-phap/catering-industry/')); ?>">Nhà hàng &amp; F&amp;B</a></li>
                    <li><a href="<?php echo esc_url(home_url('/giai-phap/retail-industry/')); ?>">Bán lẻ &amp; Siêu thị</a></li>
                    <li><a href="<?php echo esc_url(home_url('/giai-phap/logistics-industry/')); ?>">Ngành Logistics</a></li>
                    <li><a href="<?php echo esc_url(home_url('/giai-phap/healthcare-industry/')); ?>">Ngành Y tế &amp; Dược phẩm</a></li>
                </ul>
            </div>

            <div class="col-24 col-sm-7 item2" style="padding-bottom: 2rem;">
                <div class="title">Liên hệ Multimex Việt Nam</div>
                <div class="txt"><?php echo esc_html($company['company_name'] ?? 'Công Ty TNHH Thương Mại Và Dịch Vụ Tổng Hợp Multimex Việt Nam'); ?></div>
                <div class="txt3">MST: <?php echo esc_html($company['mst'] ?? '0107267493'); ?></div>
                <div class="txt3">HN: Lô 18 Khu Đô Thị Định Công, Q. Hoàng Mai, Hà Nội</div>
                <div class="txt3">ĐN: Số 276/5 đường Hải Phòng, Q. Thanh Khê, Đà Nẵng</div>
                <div class="txt3">HCM: Số 159/43/12 Bạch Đằng, P.2, Q. Tân Bình, TP.HCM</div>
                <div class="txt" style="margin-top:8px;">Hotline:</div>
                <div class="txt3">(HN) 0243.9949.888 / (HCM) 0283.8826.668</div>
                <div class="con">
                    <a class="share-item" href="https://www.linkedin.com/company/hanin-official/" target="_blank" rel="noopener">
                        <img src="<?php echo esc_url(hprt_image_url('icons/linkedin.png')); ?>" alt="LinkedIn">
                    </a>
                    <a class="share-item" href="https://www.tiktok.com/@hanin_printer" target="_blank" rel="noopener">
                        <img src="<?php echo esc_url(hprt_image_url('icons/icon-TikTok_1.png')); ?>" alt="TikTok">
                    </a>
                    <a class="share-item" href="https://www.instagram.com/hanin_printer/" target="_blank" rel="noopener">
                        <img src="<?php echo esc_url(hprt_image_url('icons/icon-share2.png')); ?>" alt="Instagram">
                    </a>
                    <a class="share-item" href="https://www.youtube.com/channel/UC8Bb4ybZVKUwrX5OfGDbcDg/videos" target="_blank" rel="noopener">
                        <img src="<?php echo esc_url(hprt_image_url('icons/icon-share3.png')); ?>" alt="YouTube">
                    </a>
                    <a class="share-item" href="<?php echo esc_url($company['facebook_url'] ?? 'https://www.facebook.com/masomavachmultimexvn/'); ?>" target="_blank" rel="noopener">
                        <img src="<?php echo esc_url(hprt_image_url('icons/Facebook.png')); ?>" alt="Facebook Multimex">
                    </a>
                </div>
            </div>

            <div class="col-24 col-sm-4 item">
                <div class="title" style="font-size: 19px;">Đăng ký nhận tin</div>
                <form class="subscribe" method="post">
                    <input type="email" name="sub_email" id="sub_email" class="sub_email" placeholder="Chèn email của bạn" required>
                    <input type="submit" value="Đăng ký" class="sub_submit">
                </form>
                <p class="sub_email_res"></p>
            </div>
        </div>
    </div>

    <div class="row ft2">
        <div class="col-24">
            <?php
            $sys_s = function_exists('hprt_vn_get_system_settings') ? hprt_vn_get_system_settings() : [];
            $copy_txt = trim((string) ($sys_s['footer_copyright'] ?? ''));
            if ($copy_txt === '') {
                $copy_txt = 'HPRT Việt Nam (hprt.com.vn) – Phân phối bởi Multimex Việt Nam.';
            }
            ?>
            &copy;<?php echo esc_html(date('Y')); ?> <?php echo esc_html($copy_txt); ?>
            <a class="nav-item" href="<?php echo esc_url(home_url('/gioi-thieu/')); ?>">Giới thiệu</a>&nbsp;
            <a class="nav-item" href="<?php echo esc_url(home_url('/ho-tro-tai-ve/')); ?>">Hỗ trợ kỹ thuật</a>&nbsp;
            <a class="nav-item" href="<?php echo esc_url(home_url('/chinh-sach/chinh-sach-bao-mat/')); ?>">Chính sách bảo mật</a>&nbsp;
            <a class="nav-item" href="<?php echo esc_url(home_url('/chinh-sach/dieu-khoan-su-dung/')); ?>">Điều khoản sử dụng</a>&nbsp;
            <a class="nav-item" href="<?php echo esc_url(home_url('/lien-he/')); ?>">Liên hệ</a>
        </div>
    </div>
</footer>

<div id="online_qq_layer">
    <div id="online_qq_tab">
        <a id="floatShow" href="javascript:void(0);">
            <i>
                <svg width="18" height="14" viewBox="0 0 24 18" fill="#ffffff"><path d="M22 0H2C.9 0 0 .9 0 2v14c0 1.1.9 2 2 2h20c1.1 0 2-.9 2-2V2c0-1.1-.9-2-2-2zm0 4l-10 6.25L2 4V2l10 6.25L22 2v2z"/></svg>
            </i>
            <p>Gửi Yêu Cầu</p>
        </a>
        <a id="floatHide" href="javascript:void(0);">
            <p>Gửi Yêu Cầu Multimex</p>
            <i>&times;</i>
        </a>
    </div>
    <div id="onlineService">
        <div class="online_form">
            <form id="email_form1" class="hprt-ajax-quote-form" method="post">
                <input type="hidden" name="action" value="hprt_submit_quote">
                <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">
                <input type="hidden" name="topic" value="Yêu cầu báo giá nhanh">
                <ul>
                    <li><p>Để lại thông tin, bộ phận kinh doanh Multimex Việt Nam sẽ liên hệ tư vấn &amp; báo giá.</p></li>
                    <li><input type="text" name="full_name" class="meInput" placeholder="Họ và tên *" required></li>
                    <li><input type="tel" name="phone" class="meInput" placeholder="Số điện thoại *" pattern="[0-9+\-\s\(\).]{8,15}" title="Vui lòng nhập số điện thoại hợp lệ (8-15 chữ số)" required></li>
                    <li><input type="email" name="email" class="meInput" placeholder="Email công việc"></li>
                    <li>
                        <select name="branch" class="meInput">
                            <option value="Hà Nội">Chi nhánh Hà Nội (0243.9949.888)</option>
                            <option value="Đà Nẵng">Chi nhánh Đà Nẵng</option>
                            <option value="TP. Hồ Chí Minh">Chi nhánh TP.HCM (0283.8826.668)</option>
                        </select>
                    </li>
                    <li><textarea name="message" class="meText" placeholder="Model quan tâm &amp; nhu cầu chi tiết *" required></textarea></li>
                </ul>
                <div class="m-more">
                    <input type="submit" value="Gửi yêu cầu">
                    <div class="hprt-ajax-feedback"></div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="fixed-mail d-block d-sm-none" style="width: 5rem;">
    <a href="<?php echo esc_url(home_url('/lien-he/')); ?>" class="item">Liên hệ</a>
</div>

<div class="fixed-goTop">
    <a href="javascript:void(0)" class="js_btnGoTop">
        <img src="<?php echo esc_url(hprt_image_url('icons/goTop.png')); ?>" class="icon1" alt="Lên đầu trang">
        <img src="<?php echo esc_url(hprt_image_url('icons/goTop2.png')); ?>" class="icon2" alt="Lên đầu trang">
    </a>
</div>

<section class="uc-alert uc-alert-tips uc-show" id="wqk-uc-alert">
    <div class="box-bottom-left" style="position:relative;">
        <a href="javascript:void(0)" class="close btn-close" style="position:absolute;top:-6px;right:0;font-size:20px;color:#999;">&times;</a>
        <div class="cookie-title">Cookies Policy</div>
        <div class="con" style="font-size:14px;color:#555;line-height:1.6;margin-bottom:14px;">
            Chúng tôi sử dụng cookie trên trang web để cung cấp cho bạn trải nghiệm duyệt web tốt nhất tại HPRT Việt Nam (Multimex).
        </div>
        <div class="operate">
            <a href="javascript:void(0)" class="uc-btn orange" id="wqk-close" style="display:block;width:100%;text-align:center;padding:10px 16px;font-weight:700;text-transform:uppercase;">Được rồi, hiểu rồi!</a>
        </div>
    </div>
</section>

<?php wp_footer(); ?>
</body>
</html>
