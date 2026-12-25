<?php
/**
 * Template Name: Liên hệ & Chi nhánh Multimex
 */
get_header();
$company = function_exists('hprt_vn_company_info') ? hprt_vn_company_info() : [];
?>
<?php hprt_vn_breadcrumbs(); ?>

<section class="container-fluid uc-contact-1" id="bao-gia">
    <div class="container">
        <div class="row">
            <div class="col-24 col-sm-12 mail-box">
                <form class="hprt-ajax-quote-form" id="registSubmit" method="post">
                    <input type="hidden" name="action" value="hprt_submit_quote">
                    <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">
                    <h3>Liên hệ Multimex Việt Nam</h3>
                    <ul>
                        <li>
                            <span class="txt"><b>Loại yêu cầu</b><i class="uc-orange">*</i></span>
                            <div style="width:70%">
                                <select class="uc-select" name="topic">
                                    <option value="Yêu cầu báo giá sản phẩm">Yêu cầu thông tin &amp; Báo giá</option>
                                    <option value="Trở thành đối tác">Trở thành đại lý phân phối</option>
                                    <option value="Hỗ trợ kỹ thuật">Hỗ trợ kỹ thuật &amp; Bảo hành</option>
                                    <option value="Dịch vụ khách hàng">Dịch vụ khách hàng</option>
                                </select>
                            </div>
                        </li>
                        <li>
                            <span class="txt"><b>Chi nhánh</b><i class="uc-orange">*</i></span>
                            <div style="width:70%">
                                <select class="uc-select" name="branch">
                                    <option value="Hà Nội">Trụ sở Hà Nội – Lô 18 KĐT Định Công (0243.9949.888)</option>
                                    <option value="Đà Nẵng">Chi nhánh Đà Nẵng – 276/5 Hải Phòng</option>
                                    <option value="TP. Hồ Chí Minh">Chi nhánh TP.HCM – 159/43/12 Bạch Đằng (0283.8826.668)</option>
                                </select>
                            </div>
                        </li>
                        <li>
                            <span class="txt"><b>Sản phẩm</b></span>
                            <input class="uc-input" name="product_name" type="text" placeholder="Ví dụ: HPRT TP80K, N41, HM-A300...">
                        </li>
                        <li>
                            <span class="txt"><b>Họ và tên</b><i class="uc-orange">*</i></span>
                            <input class="uc-input" name="full_name" type="text" required placeholder="Vui lòng nhập họ tên">
                        </li>
                        <li>
                            <span class="txt"><b>Điện thoại</b><i class="uc-orange">*</i></span>
                            <input class="uc-input" name="phone" type="text" required placeholder="Số điện thoại liên hệ">
                        </li>
                        <li>
                            <span class="txt"><b>Email</b></span>
                            <input class="uc-input" name="email" type="email" placeholder="Vui lòng nhập email công việc">
                        </li>
                        <li>
                            <span class="txt"><b>Công ty</b></span>
                            <input class="uc-input" name="company" type="text" placeholder="Tên công ty / cửa hàng">
                        </li>
                        <li>
                            <span class="txt"><b>Nội dung</b><i class="uc-orange">*</i></span>
                            <textarea class="uc-textarea" name="message" cols="30" rows="6" required placeholder="Vui lòng nhập sản phẩm hoặc dịch vụ bạn cần"></textarea>
                        </li>
                        <li>
                            <span class="txt">&nbsp;</span>
                            <input type="submit" value="Gửi yêu cầu" class="uc-btn orange">
                        </li>
                    </ul>
                    <div class="hprt-ajax-feedback"></div>
                </form>
            </div>

            <div class="col-24 col-sm-12">
                <div class="multimex-branch-box">
                    <h4>Nhà phân phối chính thức HPRT tại Việt Nam</h4>
                    <p style="font-size:15px;font-weight:700;color:#111;margin-bottom:4px;">
                        <?php echo esc_html($company['company_name'] ?? 'Công Ty TNHH Thương Mại Và Dịch Vụ Tổng Hợp Multimex Việt Nam'); ?>
                    </p>
                    <p style="font-size:14px;color:#555;margin-bottom:14px;">
                        MST: <strong><?php echo esc_html($company['mst'] ?? '0107267493'); ?></strong>
                    </p>
                    <?php foreach (($company['branches'] ?? []) as $br) : ?>
                        <div class="multimex-branch-item">
                            <strong><?php echo esc_html($br['region']); ?></strong>
                            <div>Địa chỉ: <?php echo esc_html($br['address']); ?></div>
                            <div>Điện thoại: <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9]/', '', $br['phone'])); ?>" style="color:#f36f2f;font-weight:600;"><?php echo esc_html($br['phone']); ?></a></div>
                        </div>
                    <?php endforeach; ?>
                    <div class="multimex-branch-item">
                        <strong>Kênh chính thức Multimex</strong>
                        <div>Website: <a href="<?php echo esc_url($company['multimex_url'] ?? 'https://multimex.com.vn/'); ?>" target="_blank" rel="noopener" style="color:#f36f2f;">multimex.com.vn</a></div>
                        <div>Facebook: <a href="<?php echo esc_url($company['facebook_url'] ?? '#'); ?>" target="_blank" rel="noopener" style="color:#f36f2f;">facebook.com/masomavachmultimexvn</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer();
