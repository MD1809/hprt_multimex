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
                <div class="title"><?php echo esc_html(hprt_t('nav.products')); ?></div>
                <ul class="list">
                    <li><a href="<?php echo esc_url(hprt_url('/danh-muc/may-in-hoa-don-pos/')); ?>"><?php echo esc_html(hprt_t('cat.pos')); ?></a></li>
                    <li><a href="<?php echo esc_url(hprt_url('/danh-muc/may-in-ma-vach-tem-nhan/')); ?>"><?php echo esc_html(hprt_t('cat.label')); ?></a></li>
                    <li><a href="<?php echo esc_url(hprt_url('/danh-muc/may-in-di-dong/')); ?>"><?php echo esc_html(hprt_t('cat.mobile')); ?></a></li>
                    <li><a href="<?php echo esc_url(hprt_url('/danh-muc/thiet-bi-in-tieu-dung/')); ?>"><?php echo esc_html(hprt_t('nav.consumer_elec')); ?></a></li>
                    <li><a href="<?php echo esc_url(hprt_url('/danh-muc/may-quet-ma-vach/')); ?>"><?php echo esc_html(hprt_t('cat.scanner')); ?></a></li>
                    <li><a href="<?php echo esc_url(hprt_url('/danh-muc/may-in-truyen-nhiet-tto/')); ?>"><?php echo esc_html(hprt_t('cat.tto')); ?></a></li>
                    <li><a href="<?php echo esc_url(hprt_url('/danh-muc/may-in-det-ky-thuat-so/')); ?>"><?php echo esc_html(hprt_t('cat.textile')); ?></a></li>
                    <li><a href="<?php echo esc_url(hprt_url('/danh-muc/may-in-3d-cong-nghiep/')); ?>"><?php echo esc_html(hprt_t('cat.3d')); ?></a></li>
                    <li><a href="<?php echo esc_url(hprt_url('/danh-muc/thiet-bi-kiem-kho-pda/')); ?>"><?php echo esc_html(hprt_t('cat.pda')); ?></a></li>
                    <li><a href="<?php echo esc_url(hprt_url('/danh-muc/can-dien-tu-thuong-mai/')); ?>"><?php echo esc_html(hprt_t('cat.scale')); ?></a></li>
                </ul>
            </div>

            <div class="col-24 col-sm-4 item">
                <div class="title"><?php echo esc_html(hprt_t('footer.about_title')); ?></div>
                <ul class="list">
                    <li><a href="<?php echo esc_url(hprt_url('/gioi-thieu/')); ?>"><?php echo esc_html(hprt_t('nav.about_us')); ?></a></li>
                    <li><a href="<?php echo esc_url(hprt_url('/tin-tuc/')); ?>"><?php echo esc_html(hprt_t('nav.news_events')); ?></a></li>
                    <li><a href="<?php echo esc_url(hprt_url('/thu-vien/')); ?>"><?php echo esc_html(hprt_t('nav.gallery')); ?></a></li>
                    <li><a href="https://www.youtube.com/channel/UC8Bb4ybZVKUwrX5OfGDbcDg/videos" target="_blank" rel="noopener"><?php echo esc_html(hprt_t('nav.video')); ?></a></li>
                    <li><a href="<?php echo esc_url(hprt_url('/ho-tro-tai-ve/')); ?>"><?php echo esc_html(hprt_t('nav.downloads')); ?></a></li>
                    <li><a href="<?php echo esc_url(hprt_url('/lien-he/')); ?>"><?php echo esc_html(hprt_t('nav.contact')); ?></a></li>
                </ul>
            </div>

            <div class="col-24 col-sm-4 item">
                <div class="title"><?php echo esc_html(hprt_t('nav.solutions')); ?></div>
                <ul class="list">
                    <?php
                    $ft_sols = get_posts([
                        'post_type'        => 'hprt_solution',
                        'posts_per_page'   => 4,
                        'lang'             => function_exists('hprt_lang') ? hprt_lang() : 'vi',
                        'suppress_filters' => false,
                    ]);
                    foreach ($ft_sols as $fs) :
                    ?>
                        <li><a href="<?php echo esc_url(get_permalink($fs->ID)); ?>"><?php echo esc_html($fs->post_title); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="col-24 col-sm-7 item2" style="padding-bottom: 2rem;">
                <?php
                $ft_en = (function_exists('hprt_lang') && hprt_lang() === 'en');
                $ft_branches = is_array($company['branches'] ?? null) ? $company['branches'] : [];
                $ft_phones = [];
                foreach ($ft_branches as $br) {
                    $p = trim((string) ($br['phone'] ?? ''));
                    if ($p !== '' && !in_array($p, $ft_phones, true)) {
                        $ft_phones[] = $p;
                    }
                }
                ?>
                <div class="title"><?php echo esc_html(hprt_t('footer.contact_title')); ?></div>
                <?php if (!empty($company['company_name'])) : ?>
                    <div class="txt"><?php echo esc_html($company['company_name']); ?></div>
                <?php endif; ?>
                <?php if (!empty($company['mst'])) : ?>
                    <div class="txt3"><?php echo esc_html(hprt_t('contact.tax_id')); ?>: <?php echo esc_html($company['mst']); ?></div>
                <?php endif; ?>
                <?php foreach ($ft_branches as $br) :
                    $br_reg  = trim((string) ($br['region'] ?? ''));
                    $br_addr = trim((string) ($br['address'] ?? ''));
                    if ($br_reg === '' && $br_addr === '') continue;
                ?>
                    <div class="txt3"><?php echo esc_html($br_reg !== '' ? ($br_reg . ': ' . $br_addr) : $br_addr); ?></div>
                <?php endforeach; ?>
                <?php if (!empty($ft_phones)) : ?>
                    <div class="txt" style="margin-top:8px;"><?php echo esc_html(hprt_t('contact.hotline')); ?>:</div>
                    <div class="txt3"><?php echo esc_html(implode(' / ', $ft_phones)); ?></div>
                <?php endif; ?>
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
                <div class="title" style="font-size: 19px;"><?php echo esc_html(hprt_t('footer.newsletter_title')); ?></div>
                <form class="subscribe" method="post">
                    <input type="email" name="sub_email" id="sub_email" class="sub_email" placeholder="<?php echo esc_attr(hprt_t('footer.email_ph')); ?>" required>
                    <input type="submit" value="<?php echo esc_attr(hprt_t('footer.subscribe')); ?>" class="sub_submit">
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
            if ($ft_en) {
                $copy_txt = 'HPRT Vietnam (hprt.com.vn) – Distributed by Multimex Vietnam.';
            } elseif ($copy_txt === '') {
                $copy_txt = 'HPRT Việt Nam (hprt.com.vn) – Phân phối bởi Multimex Việt Nam.';
            }
            ?>
            &copy;<?php echo esc_html(date('Y')); ?> <?php echo esc_html($copy_txt); ?>
            <a class="nav-item" href="<?php echo esc_url(hprt_url('/gioi-thieu/')); ?>"><?php echo esc_html(hprt_t('nav.about')); ?></a>&nbsp;
            <a class="nav-item" href="<?php echo esc_url(hprt_url('/ho-tro-tai-ve/')); ?>"><?php echo esc_html(hprt_t('footer.support_tech')); ?></a>&nbsp;
            <a class="nav-item" href="<?php echo esc_url(hprt_url('/chinh-sach/chinh-sach-bao-mat/')); ?>"><?php echo esc_html(hprt_t('footer.privacy')); ?></a>&nbsp;
            <a class="nav-item" href="<?php echo esc_url(hprt_url('/chinh-sach/dieu-khoan-su-dung/')); ?>"><?php echo esc_html(hprt_t('footer.terms')); ?></a>&nbsp;
            <a class="nav-item" href="<?php echo esc_url(hprt_url('/lien-he/')); ?>"><?php echo esc_html(hprt_t('nav.contact')); ?></a>
        </div>
    </div>
</footer>

<div id="online_qq_layer">
    <div id="online_qq_tab">
        <a id="floatShow" href="javascript:void(0);">
            <i>
                <svg width="18" height="14" viewBox="0 0 24 18" fill="#ffffff"><path d="M22 0H2C.9 0 0 .9 0 2v14c0 1.1.9 2 2 2h20c1.1 0 2-.9 2-2V2c0-1.1-.9-2-2-2zm0 4l-10 6.25L2 4V2l10 6.25L22 2v2z"/></svg>
            </i>
            <p><?php echo esc_html(hprt_t('float.send_request')); ?></p>
        </a>
        <a id="floatHide" href="javascript:void(0);">
            <p><?php echo esc_html(hprt_t('float.send_request')); ?></p>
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
                    <li><p><?php echo esc_html(hprt_t('float.form_hint')); ?></p></li>
                    <li><input type="text" name="full_name" class="meInput" placeholder="<?php echo esc_attr(hprt_t('float.name_ph')); ?>" required></li>
                    <li><input type="tel" name="phone" class="meInput" placeholder="<?php echo esc_attr(hprt_t('float.phone_ph')); ?>" pattern="[0-9+\-\s\(\).]{8,15}" title="Vui lòng nhập số điện thoại hợp lệ (8-15 chữ số)" required></li>
                    <li><input type="email" name="email" class="meInput" placeholder="<?php echo esc_attr(hprt_t('float.email_ph')); ?>"></li>
                    <li>
                        <select name="branch" class="meInput">
                            <option value="Hà Nội">Hà Nội (0243.9949.888)</option>
                            <option value="Đà Nẵng">Đà Nẵng</option>
                            <option value="TP. Hồ Chí Minh">TP.HCM (0283.8826.668)</option>
                        </select>
                    </li>
                    <li><textarea name="message" class="meText" placeholder="<?php echo esc_attr(hprt_t('float.msg_ph')); ?>" required></textarea></li>
                </ul>
                <div class="m-more">
                    <input type="submit" value="<?php echo esc_attr(hprt_t('float.submit')); ?>">
                    <div class="hprt-ajax-feedback"></div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="fixed-mail d-block d-sm-none" style="width: 5rem;">
    <a href="<?php echo esc_url(hprt_url('/lien-he/')); ?>" class="item"><?php echo esc_html(hprt_t('nav.contact')); ?></a>
</div>

<div class="fixed-goTop">
    <a href="javascript:void(0)" class="js_btnGoTop">
        <img src="<?php echo esc_url(hprt_image_url('icons/goTop.png')); ?>" class="icon1" alt="Top">
        <img src="<?php echo esc_url(hprt_image_url('icons/goTop2.png')); ?>" class="icon2" alt="Top">
    </a>
</div>

<section class="uc-alert uc-alert-tips uc-show" id="wqk-uc-alert">
    <div class="box-bottom-left" style="position:relative;">
        <a href="javascript:void(0)" class="close btn-close" style="position:absolute;top:-6px;right:0;font-size:20px;color:#999;">&times;</a>
        <div class="cookie-title"><?php echo esc_html(hprt_t('cookie.title')); ?></div>
        <div class="con" style="font-size:14px;color:#555;line-height:1.6;margin-bottom:14px;">
            <?php echo esc_html(hprt_t('cookie.desc')); ?>
        </div>
        <div class="operate">
            <a href="javascript:void(0)" class="uc-btn orange" id="wqk-close" style="display:block;width:100%;text-align:center;padding:10px 16px;font-weight:700;text-transform:uppercase;"><?php echo esc_html(hprt_t('cookie.ok')); ?></a>
        </div>
    </div>
</section>

<?php wp_footer(); ?>
</body>
</html>
