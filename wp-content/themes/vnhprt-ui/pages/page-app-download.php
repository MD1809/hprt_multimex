<?php
/**
 * Template Name: Tải ứng dụng HPRT (APP Downloads)
 */
get_header();
$hero_img = function_exists('hprt_vn_get_apps_hero') ? hprt_vn_get_apps_hero() : '';
$apps     = function_exists('hprt_vn_get_apps') ? hprt_vn_get_apps() : [];

$valid_apps = array_values(array_filter($apps, static function ($app): bool {
    if (!is_array($app)) {
        return false;
    }
    $banner = trim((string) ($app['banner_url'] ?? ''));
    $name   = trim((string) ($app['name'] ?? ''));
    $desc   = trim((string) ($app['description'] ?? ''));
    return $banner !== '' || $name !== '' || $desc !== '';
}));
?>

<?php if ($hero_img === '' && empty($valid_apps)) : ?>
    <main class="container-fluid hprt-empty-page">
        <p><?php echo esc_html(hprt_t('common.empty_data')); ?></p>
    </main>
<?php else : ?>

    <?php if ($hero_img !== '') : ?>
        <section class="container-fluid hprt-app-hero-img">
            <img src="<?php echo esc_url($hero_img); ?>" alt="Tải ứng dụng HPRT">
        </section>
    <?php endif; ?>

    <?php if (!empty($valid_apps)) : ?>
        <section class="container-fluid hprt-app-list-wrap <?php echo $hero_img === '' ? 'no-hero' : ''; ?>">
            <div class="container">
                <div class="hprt-app-cards">
                    <?php foreach ($valid_apps as $idx => $app) :
                        $name   = (string) ($app['name'] ?? '');
                        $banner = (string) ($app['banner_url'] ?? '');
                        $desc   = (string) ($app['description'] ?? '');
                        $link   = (string) ($app['ios_url'] ?? '');
                        $theme_cls = 'is-tone-' . ($idx % 3);
                    ?>
                        <?php if ($banner !== '') : ?>
                            <?php if ($link !== '') : ?>
                                <a href="<?php echo esc_url($link); ?>" target="_blank" rel="noopener" class="hprt-app-banner-link">
                                    <img src="<?php echo esc_url($banner); ?>" alt="<?php echo esc_attr($name ?: 'Ứng dụng HPRT'); ?>" class="hprt-app-full-banner" loading="lazy">
                                </a>
                            <?php else : ?>
                                <div class="hprt-app-banner-link">
                                    <img src="<?php echo esc_url($banner); ?>" alt="<?php echo esc_attr($name ?: 'Ứng dụng HPRT'); ?>" class="hprt-app-full-banner" loading="lazy">
                                </div>
                            <?php endif; ?>
                        <?php else : ?>
                            <article class="hprt-app-card <?php echo esc_attr($theme_cls); ?>">
                                <div class="hprt-app-card-main">
                                    <?php if ($name !== '') : ?>
                                        <h2><?php echo esc_html($name); ?></h2>
                                    <?php endif; ?>
                                    <?php if ($desc !== '') : ?>
                                        <p class="hprt-app-desc"><?php echo esc_html($desc); ?></p>
                                    <?php endif; ?>
                                    <?php if ($link !== '') : ?>
                                        <div class="hprt-app-actions">
                                            <a href="<?php echo esc_url($link); ?>" target="_blank" rel="noopener" class="hprt-app-btn"><?php echo esc_html(hprt_t('dl.btn_download')); ?></a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

<?php endif; ?>

<?php get_footer();
