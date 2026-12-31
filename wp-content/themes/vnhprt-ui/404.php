<?php
/**
 * 404 Error Page Template (Bilingual: VI / EN)
 */

$lang      = function_exists('hprt_lang') ? hprt_lang() : 'vi';
$is_en     = ($lang === 'en');
$home_url  = function_exists('hprt_url') ? hprt_url('/') : home_url('/');
$prods_url = function_exists('hprt_url') ? hprt_url('/san-pham/') : home_url('/san-pham/');

get_header();
?>
<style>
.hprt-404-wrap {
    background: #f5f6f8;
    padding: 80px 16px 96px;
    min-height: 55vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.hprt-404-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 48px 32px;
    max-width: 620px;
    width: 100%;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}
.hprt-404-code {
    display: inline-block;
    font-size: 72px;
    font-weight: 800;
    line-height: 1;
    color: #f36f2f;
    margin-bottom: 16px;
    letter-spacing: -2px;
}
.hprt-404-title {
    font-size: 26px;
    font-weight: 700;
    color: #111827;
    margin: 0 0 12px;
}
.hprt-404-desc {
    font-size: 15px;
    line-height: 1.6;
    color: #6b7280;
    margin: 0 0 28px;
}
.hprt-404-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
}
.hprt-404-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 26px;
    background: #f36f2f;
    color: #ffffff !important;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.2s;
}
.hprt-404-btn-primary:hover {
    background: #d95a1e;
}
.hprt-404-btn-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 26px;
    background: #f3f4f6;
    color: #374151 !important;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.2s;
}
.hprt-404-btn-secondary:hover {
    background: #e5e7eb;
}
</style>

<main class="hprt-404-wrap">
    <div class="hprt-404-card">
        <div class="hprt-404-code">404</div>
        <h1 class="hprt-404-title">
            <?php echo $is_en ? 'Page Not Found' : 'Không tìm thấy trang'; ?>
        </h1>
        <p class="hprt-404-desc">
            <?php echo $is_en
                ? 'The page you are looking for may have been moved, deleted, or does not exist.'
                : 'Đường dẫn bạn truy cập có thể đã bị thay đổi, xóa hoặc không tồn tại.'; ?>
        </p>
        <div class="hprt-404-actions">
            <a href="<?php echo esc_url($home_url); ?>" class="hprt-404-btn-primary">
                <?php echo $is_en ? 'Back to Home' : 'Về trang chủ'; ?>
            </a>
            <a href="<?php echo esc_url($prods_url); ?>" class="hprt-404-btn-secondary">
                <?php echo $is_en ? 'Browse Products' : 'Xem tất cả sản phẩm'; ?>
            </a>
        </div>
    </div>
</main>

<?php
get_footer();
