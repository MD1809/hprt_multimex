<?php
/**
 * Template Name: Label Designer (Phần mềm thiết kế tem nhãn)
 * Description: Bilingual (VI + EN) Label Designer showcase page matching HPRT layout & sample assets, with dynamic header/footer and Polylang language switching.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$is_en = function_exists('hprt_lang') && hprt_lang() === 'en';
$img_base = get_template_directory_uri() . '/assets/images/label-designer/';
?>
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/label-designer.css?v=1'); ?>">

<main class="hprt-label-designer-page">
    <div class="img-box">
        <div class="image1">
            <img src="<?php echo esc_url($img_base . '1.jpg'); ?>" alt="<?php echo esc_attr($is_en ? 'Label Designer' : 'Phần mềm thiết kế tem nhãn'); ?>">
            <div class="image-info">
                <h1><?php echo $is_en ? 'Label Designer' : 'Phần Mềm Thiết Kế Tem Nhãn'; ?></h1>
                <div class="info">
                    <a href="https://herelabel.top/label/" target="_blank" rel="noopener">
                        <img src="<?php echo esc_url($img_base . 'arrow.png'); ?>" alt="Portal" width="25" height="25">
                        <span><?php echo $is_en
                            ? 'Click to go the label designer portal'
                            : 'Truy cập cổng thiết kế tem nhãn trực tuyến'; ?></span>
                    </a>
                </div>
                <div class="info">
                    <a href="https://herelabel.top/download/" target="_blank" rel="noopener">
                        <img src="<?php echo esc_url($img_base . 'arrow.png'); ?>" alt="Download" width="25" height="25">
                        <span><?php echo $is_en
                            ? 'Click to go the label designer PC and APP download'
                            : 'Tải phần mềm thiết kế tem nhãn cho PC & APP'; ?></span>
                    </a>
                </div>
                <div class="info-note">
                    <?php echo $is_en
                        ? 'Note: MAC OS only available with online version'
                        : 'Lưu ý: macOS chỉ hỗ trợ sử dụng phiên bản trực tuyến'; ?>
                </div>
            </div>
        </div>
        <img src="<?php echo esc_url($img_base . '2.jpg'); ?>" alt="Label Designer Feature 2" loading="lazy">
        <img src="<?php echo esc_url($img_base . '3.jpg'); ?>" alt="Label Designer Feature 3" loading="lazy">
        <img src="<?php echo esc_url($img_base . '4.jpg'); ?>" alt="Label Designer Feature 4" loading="lazy">
        <img src="<?php echo esc_url($img_base . '5.jpg'); ?>" alt="Label Designer Feature 5" loading="lazy">
        <img src="<?php echo esc_url($img_base . '6.jpg'); ?>" alt="Label Designer Feature 6" loading="lazy">
        <img src="<?php echo esc_url($img_base . '7.jpg'); ?>" alt="Label Designer Feature 7" loading="lazy">
    </div>
</main>

<?php get_footer(); ?>
