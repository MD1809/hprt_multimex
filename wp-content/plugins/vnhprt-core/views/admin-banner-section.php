<?php
if (!defined('ABSPATH')) {
    exit;
}

$titles = [
    'home'     => 'Banner Trang chủ',
    'products' => 'Banner trang Tất cả sản phẩm (/san-pham/)',
    'brands'   => 'Banner trang Thương hiệu (/thuong-hieu/)',
];
$page_title = $titles[$banner_section] ?? 'Quản lý Banner';
?>
<div class="wrap hprt-dashboard-wrap">
    <h1><?php echo esc_html($page_title); ?></h1>

    <?php if (isset($_GET['updated']) && $_GET['updated'] === '1') : ?>
        <div class="notice notice-success is-dismissible"><p>Đã lưu cấu hình banner thành công.</p></div>
    <?php endif; ?>

    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="hprt-banners-form">
        <?php wp_nonce_field('hprt_vn_save_banner_section'); ?>
        <input type="hidden" name="action" value="hprt_save_banner_section">
        <input type="hidden" name="banner_section" value="<?php echo esc_attr($banner_section); ?>">

        <div class="hprt-card">
            <?php if ($banner_section === 'home') : ?>
                <div class="hprt-banner-grid-2">
                    <div class="hprt-banner-field">
                        <label for="home_pc">Ảnh Desktop (PC)</label>
                        <?php hprt_vn_render_banner_uploader('home_pc', 'home_pc', $banners['home_pc'], 'Để trống sẽ dùng ảnh mặc định'); ?>
                    </div>
                    <div class="hprt-banner-field">
                        <label for="home_mobile">Ảnh Mobile</label>
                        <?php hprt_vn_render_banner_uploader('home_mobile', 'home_mobile', $banners['home_mobile'], 'Để trống sẽ dùng ảnh mặc định'); ?>
                    </div>
                    <div class="hprt-banner-field hprt-banner-field-full">
                        <label for="home_link">Liên kết khi nhấn Banner</label>
                        <input type="text" id="home_link" name="home_link" value="<?php echo esc_attr($banners['home_link']); ?>" placeholder="Ví dụ: /san-pham/ (để trống mặc định trỏ về trang Sản phẩm)">
                    </div>
                </div>

            <?php elseif ($banner_section === 'products') : ?>
                <div class="hprt-banner-field">
                    <label for="cat_all_img">Ảnh Banner trang Tất cả sản phẩm</label>
                    <?php hprt_vn_render_banner_uploader('cat_all_img', 'cat_all_img', $banners['cat_all_img'], 'Để trống sẽ dùng lưới 4 ảnh sản phẩm mặc định'); ?>
                    <p class="description">Để chỉnh banner riêng cho từng danh mục sản phẩm, vào mục <strong>Danh mục</strong> và sửa danh mục tương ứng.</p>
                </div>

            <?php elseif ($banner_section === 'brands') : ?>
                <div class="hprt-banner-grid-2">
                    <div class="hprt-banner-col-info">
                        <div class="hprt-banner-field">
                            <label for="brands_title">Tiêu đề Banner</label>
                            <input type="text" id="brands_title" name="brands_title" value="<?php echo esc_attr($banners['brands_title']); ?>" placeholder="THƯƠNG HIỆU">
                        </div>
                        <div class="hprt-banner-field">
                            <label for="brands_desc">Mô tả ngắn</label>
                            <textarea id="brands_desc" name="brands_desc" rows="4" placeholder="Hệ sinh thái thương hiệu HPRT tại Việt Nam"><?php echo esc_textarea($banners['brands_desc']); ?></textarea>
                        </div>
                    </div>
                    <div class="hprt-banner-field">
                        <label for="brands_img">Ảnh nền Banner</label>
                        <?php hprt_vn_render_banner_uploader('brands_img', 'brands_img', $banners['brands_img'], 'Để trống sẽ dùng ảnh mặc định'); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <p class="submit">
            <button type="submit" class="button button-primary button-large">Lưu cấu hình Banner</button>
        </p>
    </form>
</div>
