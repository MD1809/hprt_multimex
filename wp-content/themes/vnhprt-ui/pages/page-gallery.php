<?php
/**
 * Template Name: Thư viện ảnh & Video
 */
get_header();

$albums = function_exists('hprt_vn_get_gallery_albums') ? hprt_vn_get_gallery_albums() : [];
$videos = function_exists('hprt_vn_get_gallery_videos') ? hprt_vn_get_gallery_videos() : [];

$has_photos = !empty($albums);
$has_videos = !empty($videos);
?>
<?php hprt_vn_breadcrumbs(); ?>

<?php if (!$has_photos && !$has_videos) : ?>
    <main class="container-fluid hprt-empty-page">
        <p><?php echo esc_html(hprt_t('common.empty_data')); ?></p>
    </main>
<?php else : ?>
<section class="container-fluid hprt-gallery-page">
    <div class="container">
        <div class="row">
            <div class="col-24 g-title">
                <h2><?php echo esc_html(hprt_t('gallery.title')); ?></h2>
                <p><?php echo esc_html(hprt_t('gallery.sub')); ?></p>
            </div>
        </div>

        <?php if ($has_photos && $has_videos) : ?>
            <div class="hprt-news-tabs" id="hprtGalleryTabs">
                <button type="button" class="hprt-news-tab is-active" data-filter="all"><?php echo esc_html(hprt_t('common.all')); ?></button>
                <button type="button" class="hprt-news-tab" data-filter="photos"><?php echo esc_html(hprt_t('gallery.photos')); ?></button>
                <button type="button" class="hprt-news-tab" data-filter="videos"><?php echo esc_html(hprt_t('gallery.videos')); ?></button>
            </div>
        <?php endif; ?>

        <?php if ($has_photos) : ?>
            <div class="hprt-gallery-section" data-section="photos">
                <?php foreach ($albums as $album) :
                    $album_title = (string) ($album['title'] ?? '');
                    $album_imgs  = is_array($album['images'] ?? null) ? $album['images'] : [];
                    if (empty($album_imgs)) {
                        continue;
                    }
                ?>
                    <div class="hprt-gallery-album">
                        <?php if ($album_title !== '') : ?>
                            <h3 class="hprt-gallery-heading hprt-gallery-album-title"><?php echo esc_html($album_title); ?></h3>
                        <?php endif; ?>
                        <div class="hprt-gallery-grid hprt-gallery-grid-4">
                            <?php foreach ($album_imgs as $img_url) : ?>
                                <div class="hprt-gallery-card hprt-gallery-photo-only" data-full="<?php echo esc_url($img_url); ?>" data-caption="<?php echo esc_attr($album_title); ?>">
                                    <div class="hprt-gallery-thumb">
                                        <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($album_title ?: 'Thư viện ảnh HPRT'); ?>" loading="lazy">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($has_videos) : ?>
            <div class="hprt-gallery-section" data-section="videos" style="<?php echo $has_photos ? 'margin-top:48px;' : ''; ?>">
                <h3 class="hprt-gallery-heading hprt-gallery-album-title"><?php echo esc_html(hprt_t('gallery.videos_heading')); ?></h3>
                <div class="hprt-video-grid">
                    <?php foreach ($videos as $vid) :
                        $v_url   = (string) ($vid['url'] ?? '');
                        $v_title = (string) ($vid['title'] ?? '');
                        $v_desc  = (string) ($vid['desc'] ?? '');
                        $v_thumb = (string) ($vid['thumb'] ?? '');
                    ?>
                        <a href="<?php echo esc_url($v_url ?: '#'); ?>" <?php echo $v_url ? 'target="_blank" rel="noopener"' : ''; ?> class="hprt-video-card">
                            <div class="hprt-video-thumb">
                                <?php if ($v_thumb !== '') : ?>
                                    <img src="<?php echo esc_url($v_thumb); ?>" alt="<?php echo esc_attr($v_title); ?>" loading="lazy">
                                <?php endif; ?>
                                <span class="hprt-video-play" aria-hidden="true">&#9654;</span>
                            </div>
                            <div class="hprt-video-body">
                                <?php if ($v_title !== '') : ?>
                                    <h4><?php echo esc_html($v_title); ?></h4>
                                <?php endif; ?>
                                <?php if ($v_desc !== '') : ?>
                                    <p><?php echo esc_html($v_desc); ?></p>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<div id="hprtLightbox" class="hprt-lightbox" hidden>
    <button type="button" class="hprt-lightbox-close" aria-label="Đóng">&times;</button>
    <div class="hprt-lightbox-inner">
        <img src="" alt="" id="hprtLightboxImg">
        <p id="hprtLightboxCaption"></p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var tabs = document.querySelectorAll('#hprtGalleryTabs .hprt-news-tab');
    var sections = document.querySelectorAll('.hprt-gallery-section');
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (t) { t.classList.remove('is-active'); });
            tab.classList.add('is-active');
            var filter = tab.getAttribute('data-filter');
            sections.forEach(function (sec) {
                if (filter === 'all' || sec.getAttribute('data-section') === filter) {
                    sec.style.display = '';
                } else {
                    sec.style.display = 'none';
                }
            });
        });
    });

    var lightbox = document.getElementById('hprtLightbox');
    var lbImg = document.getElementById('hprtLightboxImg');
    var lbCap = document.getElementById('hprtLightboxCaption');
    var closeBtn = lightbox ? lightbox.querySelector('.hprt-lightbox-close') : null;

    document.querySelectorAll('.hprt-gallery-card').forEach(function (card) {
        card.addEventListener('click', function () {
            if (!lightbox) return;
            lbImg.src = card.getAttribute('data-full') || '';
            lbImg.alt = card.getAttribute('data-caption') || '';
            lbCap.textContent = card.getAttribute('data-caption') || '';
            lightbox.hidden = false;
        });
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', function () { lightbox.hidden = true; });
    }
    if (lightbox) {
        lightbox.addEventListener('click', function (e) {
            if (e.target === lightbox) lightbox.hidden = true;
        });
    }
});
</script>
<?php endif; ?>

<?php get_footer();
