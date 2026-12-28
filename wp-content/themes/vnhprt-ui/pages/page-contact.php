<?php
/**
 * Template Name: Liên hệ & Chi nhánh Multimex
 */
get_header();
$company = function_exists('hprt_vn_company_info') ? hprt_vn_company_info() : [];
?>

<section class="container-fluid uc-contact-1 uc-bg hprt-contact-page" id="bao-gia">
    <div class="container">
        <div class="row">
            <div class="col-24 col-sm-12 mail-box">
                <form class="hprt-ajax-quote-form" id="registSubmit" method="post">
                    <input type="hidden" name="action" value="hprt_submit_quote">
                    <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">
                    <h3 class="hprt-contact-form-title">Liên hệ</h3>
                    <ul>
                        <li>
                            <span class="txt"><b>Loại yêu cầu</b><i class="uc-orange">*</i></span>
                            <select class="uc-select" name="topic" required>
                                <option value="">- Chọn một -</option>
                                <option value="Yêu cầu báo giá sản phẩm">Yêu cầu thông tin &amp; Báo giá</option>
                                <option value="Trở thành đối tác">Trở thành đại lý phân phối</option>
                                <option value="Hỗ trợ kỹ thuật">Hỗ trợ kỹ thuật &amp; Bảo hành</option>
                                <option value="Dịch vụ khách hàng">Dịch vụ khách hàng</option>
                            </select>
                        </li>
                        <li>
                            <span class="txt"><b>Chi nhánh</b><i class="uc-orange">*</i></span>
                            <select class="uc-select" name="branch" required>
                                <?php if (!empty($company['branches'])) : ?>
                                    <?php foreach ($company['branches'] as $br) :
                                        $br_label = trim($br['region'] . (!empty($br['phone']) ? ' (' . $br['phone'] . ')' : ''));
                                    ?>
                                        <option value="<?php echo esc_attr($br['region']); ?>"><?php echo esc_html($br_label); ?></option>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <option value="Trụ sở chính">Trụ sở chính</option>
                                <?php endif; ?>
                            </select>
                        </li>
                        <li>
                            <span class="txt"><b>Sản phẩm</b></span>
                            <input class="uc-input" name="product_name" type="text" placeholder="Ví dụ: HPRT TP80K, N41, HM-A300...">
                        </li>
                        <li>
                            <span class="txt"><b>Họ tên</b><i class="uc-orange">*</i></span>
                            <input class="uc-input" name="full_name" type="text" required placeholder="Vui lòng nhập họ tên">
                        </li>
                        <li>
                            <span class="txt"><b>Điện thoại</b><i class="uc-orange">*</i></span>
                            <input class="uc-input" name="phone" type="tel" pattern="[0-9+\-\s\(\).]{8,15}" title="Vui lòng nhập số điện thoại hợp lệ (8-15 chữ số)" required placeholder="Vui lòng điền đầy đủ số điện thoại của bạn tại đây">
                        </li>
                        <li>
                            <span class="txt"><b>Thư điện tử</b></span>
                            <input class="uc-input" name="email" type="email" placeholder="Vui lòng nhập email công việc của bạn.">
                        </li>
                        <li>
                            <span class="txt"><b>Tên công ty</b></span>
                            <input class="uc-input" name="company" type="text" placeholder="Tên công ty / cửa hàng">
                        </li>
                        <li>
                            <span class="txt"><b>Thông điệp</b><i class="uc-orange">*</i></span>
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
                <div class="hprt-contact-info-card">
                    <div class="hprt-contact-phone-badge" aria-hidden="true">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                    </div>
                    <h4><?php echo esc_html($company['contact_box_title'] ?: 'LIÊN HỆ HPRT VIỆT NAM'); ?></h4>
                    <div class="hprt-contact-info-body">
                        <?php if (!empty($company['company_name'])) : ?>
                            <p><strong><?php echo esc_html($company['company_name']); ?></strong></p>
                        <?php endif; ?>
                        <?php if (!empty($company['mst'])) : ?>
                            <p>MST: <?php echo esc_html($company['mst']); ?></p>
                        <?php endif; ?>
                        <?php foreach (($company['branches'] ?? []) as $br) : ?>
                            <div class="hprt-contact-branch-line">
                                <strong><?php echo esc_html($br['region']); ?>:</strong>
                                <?php echo esc_html($br['address']); ?>
                                <?php if (!empty($br['phone'])) : ?>
                                    &ndash; <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9]/', '', $br['phone'])); ?>"><?php echo esc_html($br['phone']); ?></a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <?php if (!empty($company['support_email']) || !empty($company['multimex_url']) || !empty($company['facebook_url'])) : ?>
                        <div class="hprt-contact-branch-line" style="margin-top:14px;">
                            <?php if (!empty($company['support_email'])) : ?>
                                <div>Hỗ trợ kỹ thuật: <a href="mailto:<?php echo esc_attr($company['support_email']); ?>"><?php echo esc_html($company['support_email']); ?></a></div>
                            <?php endif; ?>
                            <?php if (!empty($company['multimex_url'])) : ?>
                                <div>Website: <a href="<?php echo esc_url($company['multimex_url']); ?>" target="_blank" rel="noopener"><?php echo esc_html(preg_replace('#^https?://#', '', rtrim($company['multimex_url'], '/'))); ?></a></div>
                            <?php endif; ?>
                            <?php if (!empty($company['facebook_url'])) : ?>
                                <div>Facebook: <a href="<?php echo esc_url($company['facebook_url']); ?>" target="_blank" rel="noopener"><?php echo esc_html(preg_replace('#^https?://(www\.)?#', '', rtrim($company['facebook_url'], '/'))); ?></a></div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer();
