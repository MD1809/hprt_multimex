<?php
/**
 * Shared Banner & Sub-navigation Bar for About / Events / Gallery / Exhibition / News pages.
 *
 * Expected variables (via get_template_part args or globals):
 * - $args['banner_img']  (string) Full URL to background image
 * - $args['active_key']  (string) Active menu key: about|events|gallery|exhibition|news|blog|featured|video
 */
if (!defined('ABSPATH')) {
    exit;
}

$is_en      = (function_exists('hprt_lang') && hprt_lang() === 'en');
$banner_img = isset($args['banner_img']) ? $args['banner_img'] : '';
$active_key = isset($args['active_key']) ? $args['active_key'] : 'about';

$nav_items = array(
    'about' => array(
        'label' => $is_en ? 'About HPRT' : 'Về HPRT',
        'url'   => hprt_url('/gioi-thieu/'),
    ),
    'events' => array(
        'label' => $is_en ? 'Events' : 'Sự kiện',
        'url'   => hprt_url('/su-kien/'),
    ),
    'gallery' => array(
        'label' => $is_en ? 'Gallery' : 'Thư viện',
        'url'   => hprt_url('/thu-vien/'),
    ),
    'exhibition' => array(
        'label' => $is_en ? 'Exhibition' : 'Triển lãm',
        'url'   => hprt_url('/trien-lam/'),
    ),
    'news' => array(
        'label' => $is_en ? 'News' : 'Tin tức',
        'url'   => hprt_url('/tin-tuc/'),
    ),
    'blog' => array(
        'label' => 'Blog',
        'url'   => hprt_url('/blog/'),
    ),
    'featured' => array(
        'label' => $is_en ? 'Featured Articles' : 'Bài viết nổi bật',
        'url'   => hprt_url('/bai-viet-noi-bat/'),
    ),
    'video' => array(
        'label'  => 'Video',
        'url'    => 'https://www.youtube.com/channel/UC8Bb4ybZVKUwrX5OfGDbcDg/videos',
        'target' => '_blank',
    ),
);
?>
<div class="g-bannerBoxLink" style="background-image: url('<?php echo esc_url($banner_img); ?>');">
    <nav class="menu" aria-label="<?php echo esc_attr($is_en ? 'About Navigation' : 'Điều hướng Giới thiệu'); ?>">
        <?php foreach ($nav_items as $key => $item) :
            $is_active = ($key === $active_key);
            $href      = $is_active ? 'javascript:void(0)' : esc_url($item['url']);
            $target    = (!empty($item['target']) && !$is_active) ? ' target="_blank" rel="noopener noreferrer"' : '';
        ?>
            <a href="<?php echo $href; ?>"<?php echo $is_active ? ' class="on"' : ''; ?><?php echo $target; ?>><?php echo esc_html($item['label']); ?></a>
        <?php endforeach; ?>
    </nav>
</div>
