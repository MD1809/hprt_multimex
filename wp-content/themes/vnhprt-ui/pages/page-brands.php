<?php
/**
 * Template Name: Trang Thương hiệu HPRT
 */
get_header();

$brands = get_posts([
    'post_type'      => 'hprt_brand',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'meta_key'       => '_hprt_brand_order',
    'orderby'        => 'meta_value_num',
    'order'          => 'ASC',
]);
?>

<section class="container-fluid hprt-brands-hero">
    <img src="<?php echo esc_url(hprt_image_url('brands/brand.jpg')); ?>" alt="Thương hiệu HPRT" class="hprt-brands-hero-bg">
    <div class="hprt-brands-hero-overlay">
        <h1>THƯƠNG HIỆU</h1>
        <p>Hệ sinh thái thương hiệu HPRT tại Việt Nam</p>
    </div>
</section>

<main class="container-fluid hprt-brands-wrap">
    <div class="container">
        <div class="hprt-brands-list">
            <?php if (empty($brands)) : ?>
                <p style="text-align:center;color:#6b7280;">Chưa có dữ liệu thương hiệu.</p>
            <?php else : ?>
                <?php foreach ($brands as $brand) :
                    $tagline = (string) get_post_meta($brand->ID, '_hprt_brand_tagline', true);
                    $url     = (string) get_post_meta($brand->ID, '_hprt_brand_url', true);
                    $href    = $url ? (str_starts_with($url, 'http') ? $url : home_url($url)) : get_post_type_archive_link('hprt_product');
                    $is_ext  = str_starts_with($href, 'http') && !str_contains($href, home_url());
                    $thumb   = get_the_post_thumbnail_url($brand->ID, 'full');
                ?>
                    <a href="<?php echo esc_url($href); ?>" class="hprt-brand-banner-card" <?php echo $is_ext ? 'target="_blank" rel="noopener"' : ''; ?>>
                        <?php if ($thumb) : ?>
                            <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($brand->post_title); ?>" loading="lazy">
                        <?php else : ?>
                            <div class="hprt-brand-fallback-row">
                                <div class="hprt-brand-left">
                                    <span class="hprt-brand-wordmark"><?php echo esc_html($brand->post_title); ?></span>
                                    <?php if ($tagline) : ?>
                                        <p class="hprt-brand-tag"><?php echo esc_html($tagline); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="hprt-brand-fallback">
                                    <p><?php echo esc_html(wp_strip_all_tags($brand->post_content) ?: $tagline); ?></p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php
get_footer();
