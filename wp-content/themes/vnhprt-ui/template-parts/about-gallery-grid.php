<?php
/**
 * Shared dynamic grid + lightbox for Gallery and Exhibition (powered by GalleryPageController options).
 */

if (!defined('ABSPATH')) {
    exit;
}

$active_key = isset($args['active_key']) ? (string) $args['active_key'] : 'gallery';
$lang       = function_exists('hprt_lang') ? hprt_lang() : 'vi';
$is_en      = ($lang === 'en');
$theme_uri  = get_template_directory_uri();
$banner     = $theme_uri . '/assets/images/events/banner-news.jpg';

if ($active_key === 'exhibition') {
    $albums = function_exists('hprt_vn_get_exhibition_albums') ? hprt_vn_get_exhibition_albums() : array();
} else {
    $albums = function_exists('hprt_vn_get_gallery_albums') ? hprt_vn_get_gallery_albums() : array();
}

get_header();
?>
<link rel="stylesheet" href="<?php echo esc_url($theme_uri . '/assets/css/gallery-hprt.css?v=1.0'); ?>">

<main class="hprt-gallery-page">
    <?php
    get_template_part('template-parts/about-banner-nav', null, array(
        'banner_img' => $banner,
        'active_key' => $active_key,
    ));
    ?>

    <section class="uc-gallery-1">
        <div class="gallery-container">
            <?php foreach ($albums as $sec) :
                $sec_title = $is_en && !empty($sec['title_en']) ? (string) $sec['title_en'] : (string) ($sec['title'] ?? '');
                $imgs      = is_array($sec['images'] ?? null) ? array_values(array_filter($sec['images'])) : array();
                $total     = count($imgs);
                if ($total === 0) {
                    continue;
                }
            ?>
                <div class="gallery-section">
                    <h2 class="g-titleLine"><b><?php echo esc_html($sec_title); ?></b></h2>
                    <div class="list">
                        <?php foreach ($imgs as $idx => $thumb_url) :
                            $rotated = array();
                            for ($i = 0; $i < $total; $i++) {
                                $rotated[] = $imgs[($idx + $i) % $total];
                            }
                            $browse_attr = implode(',', $rotated);
                        ?>
                            <div class="item" data-browselist="<?php echo esc_attr($browse_attr); ?>">
                                <div class="img-box">
                                    <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($sec_title . ' ' . ($idx + 1)); ?>" loading="lazy">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<div class="hprt-gallery-lightbox" id="hprtGalleryLightbox" role="dialog" aria-modal="true" aria-label="Gallery Preview">
    <div class="hprt-gallery-lightbox__box">
        <button type="button" class="hprt-gallery-lightbox__close" id="hprtGalleryClose" aria-label="Close">&times;</button>
        <div class="hprt-gallery-lightbox__stage">
            <button type="button" class="hprt-gallery-lightbox__prev" id="hprtGalleryPrev" aria-label="Previous">&#8249;</button>
            <img src="" alt="" class="hprt-gallery-lightbox__img" id="hprtGalleryImg">
            <button type="button" class="hprt-gallery-lightbox__next" id="hprtGalleryNext" aria-label="Next">&#8250;</button>
        </div>
        <div class="hprt-gallery-lightbox__dots" id="hprtGalleryDots"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var lightbox = document.getElementById('hprtGalleryLightbox');
    var imgEl = document.getElementById('hprtGalleryImg');
    var dotsEl = document.getElementById('hprtGalleryDots');
    var prevBtn = document.getElementById('hprtGalleryPrev');
    var nextBtn = document.getElementById('hprtGalleryNext');
    var closeBtn = document.getElementById('hprtGalleryClose');

    var slides = [];
    var currentIndex = 0;

    function renderSlide() {
        if (!slides.length) return;
        imgEl.src = slides[currentIndex];
        var dots = dotsEl.querySelectorAll('.hprt-gallery-lightbox__dot');
        dots.forEach(function (d, i) {
            d.classList.toggle('is-active', i === currentIndex);
        });
    }

    function openLightbox(list) {
        slides = list.filter(Boolean);
        if (!slides.length) return;
        currentIndex = 0;
        dotsEl.innerHTML = '';
        slides.forEach(function (_, idx) {
            var dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'hprt-gallery-lightbox__dot' + (idx === 0 ? ' is-active' : '');
            dot.setAttribute('aria-label', 'Slide ' + (idx + 1));
            dot.addEventListener('click', function () {
                currentIndex = idx;
                renderSlide();
            });
            dotsEl.appendChild(dot);
        });
        renderSlide();
        lightbox.classList.add('is-open');
    }

    function closeLightbox() {
        lightbox.classList.remove('is-open');
    }

    document.querySelectorAll('.hprt-gallery-page .uc-gallery-1 .img-box').forEach(function (box) {
        box.addEventListener('click', function () {
            var item = box.closest('.item');
            if (!item) return;
            var raw = item.getAttribute('data-browselist') || '';
            openLightbox(raw.split(','));
        });
    });

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            if (!slides.length) return;
            currentIndex = (currentIndex - 1 + slides.length) % slides.length;
            renderSlide();
        });
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            if (!slides.length) return;
            currentIndex = (currentIndex + 1) % slides.length;
            renderSlide();
        });
    }
    if (closeBtn) {
        closeBtn.addEventListener('click', closeLightbox);
    }
    if (lightbox) {
        lightbox.addEventListener('click', function (e) {
            if (e.target === lightbox) closeLightbox();
        });
    }
    document.addEventListener('keydown', function (e) {
        if (!lightbox || !lightbox.classList.contains('is-open')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft' && prevBtn) prevBtn.click();
        if (e.key === 'ArrowRight' && nextBtn) nextBtn.click();
    });
});
</script>

<?php
get_footer();
