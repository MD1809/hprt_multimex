<?php
/**
 * HPRT Events Page Template (Dynamic WP Posts: VI / EN)
 */

$lang      = function_exists('hprt_lang') ? hprt_lang() : 'vi';
$is_en     = ($lang === 'en');
$theme_uri = get_template_directory_uri();
$img_base  = $theme_uri . '/assets/images/events/';

$terms    = get_terms(array(
    'taxonomy'   => 'category',
    'slug'       => 'su-kien-trien-lam',
    'hide_empty' => false,
    'lang'       => '',
    'number'     => 1,
));
$cat_term = (!is_wp_error($terms) && !empty($terms)) ? $terms[0] : null;
$cat_id   = $cat_term ? (int) $cat_term->term_id : 0;
if ($is_en && $cat_id && function_exists('pll_get_term')) {
    $tr_cat = (int) pll_get_term($cat_id, 'en');
    if ($tr_cat > 0) {
        $cat_id = $tr_cat;
    }
}

$events_query = new WP_Query(array(
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'cat'            => $cat_id,
    'lang'           => $lang,
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
));

$t = array(
    'lbl_date'   => $is_en ? 'Date :' : 'Thời gian triển lãm :',
    'lbl_venue'  => $is_en ? 'Venue :' : 'Địa điểm :',
    'lbl_booth'  => $is_en ? 'Booth No:' : 'Số gian hàng:',
    'btn_detail' => $is_en ? 'DETAIL' : 'CHI TIẾT',
);

get_header();
?>
<link rel="stylesheet" href="<?php echo esc_url($theme_uri . '/assets/css/events-hprt.css?v=1.2'); ?>">

<main class="hprt-events-page">
    <?php
    get_template_part('template-parts/about-banner-nav', null, array(
        'banner_img' => $img_base . 'banner-news.jpg',
        'active_key' => 'events',
    ));
    ?>

    <section class="uc-events-1">
        <div class="wp">
            <?php if ($events_query->have_posts()) :
                $idx = 0;
                while ($events_query->have_posts()) :
                    $events_query->the_post();
                    $post_id = get_the_ID();
                    $title   = get_the_title();
                    $raw_txt = has_excerpt() ? get_the_excerpt() : get_the_content();
                    $desc    = trim(wp_strip_all_tags($raw_txt));
                    $date    = (string) get_post_meta($post_id, '_hprt_event_date', true);
                    if ($date === '') {
                        $date = get_the_date('F j, Y');
                    }
                    $venue   = (string) get_post_meta($post_id, '_hprt_event_venue', true);
                    $booth   = (string) get_post_meta($post_id, '_hprt_event_booth', true);
                    $img_url = get_the_post_thumbnail_url($post_id, 'large');
                    if (!$img_url) {
                        $img_url = (string) get_post_meta($post_id, '_hprt_thumb_url', true);
                    }
                    if (!$img_url) {
                        $img_url = $img_base . '202606221525115213.jpg';
                    }
            ?>
                <article class="item"
                    data-title="<?php echo esc_attr($title); ?>"
                    data-img="<?php echo esc_url($img_url); ?>"
                    data-desc="<?php echo esc_attr($desc); ?>"
                    data-date="<?php echo esc_attr($date); ?>"
                    data-venue="<?php echo esc_attr($venue); ?>"
                    data-booth="<?php echo esc_attr($booth); ?>">
                    <div class="img">
                        <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($title); ?>" loading="<?php echo $idx < 3 ? 'eager' : 'lazy'; ?>">
                    </div>
                    <div class="box">
                        <img src="<?php echo esc_url($img_base . 'arrow-l4.png'); ?>" alt="" class="arrow-l4">
                        <img src="<?php echo esc_url($img_base . 'arrow-r4.png'); ?>" alt="" class="arrow-r4">
                        <div class="g-titleLine">
                            <a href="javascript:void(0)" class="js-event-detail"><b><?php echo esc_html($title); ?></b></a>
                        </div>
                        <div class="con">
                            <p class="desc"><?php echo esc_html($desc); ?></p>
                            <div class="meta-list">
                                <?php if ($date !== '') : ?><p>&bull;&nbsp;<?php echo esc_html($t['lbl_date']); ?> <?php echo esc_html($date); ?></p><?php endif; ?>
                                <?php if ($venue !== '') : ?><p>&bull;&nbsp;<?php echo esc_html($t['lbl_venue']); ?> <?php echo esc_html($venue); ?></p><?php endif; ?>
                                <?php if ($booth !== '') : ?><p>&bull;&nbsp;<?php echo esc_html($t['lbl_booth']); ?> <?php echo esc_html($booth); ?></p><?php endif; ?>
                            </div>
                        </div>
                        <div class="operate">
                            <button type="button" class="btn-detail js-event-detail"><?php echo esc_html($t['btn_detail']); ?></button>
                        </div>
                    </div>
                </article>
            <?php
                    $idx++;
                endwhile;
                wp_reset_postdata();
            else : ?>
                <p style="text-align:center;padding:40px 0;color:#666;">
                    <?php echo $is_en ? 'No events found.' : 'Chưa có sự kiện nào.'; ?>
                </p>
            <?php endif; ?>
        </div>
    </section>
</main>

<div class="hprt-event-modal" id="hprtEventModal" role="dialog" aria-modal="true" aria-labelledby="hprtEventModalTitle">
    <div class="hprt-event-modal__dialog">
        <button type="button" class="hprt-event-modal__close" id="hprtEventModalClose" aria-label="Close">&times;</button>
        <img src="" alt="" class="hprt-event-modal__img" id="hprtEventModalImg">
        <div class="hprt-event-modal__body">
            <h3 class="hprt-event-modal__title" id="hprtEventModalTitle"></h3>
            <p class="hprt-event-modal__desc" id="hprtEventModalDesc"></p>
            <div class="hprt-event-modal__meta">
                <div>&bull;&nbsp;<strong><?php echo esc_html($t['lbl_date']); ?></strong> <span id="hprtEventModalDate"></span></div>
                <div>&bull;&nbsp;<strong><?php echo esc_html($t['lbl_venue']); ?></strong> <span id="hprtEventModalVenue"></span></div>
                <div>&bull;&nbsp;<strong><?php echo esc_html($t['lbl_booth']); ?></strong> <span id="hprtEventModalBooth"></span></div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('hprtEventModal');
    var closeBtn = document.getElementById('hprtEventModalClose');
    var modalImg = document.getElementById('hprtEventModalImg');
    var modalTitle = document.getElementById('hprtEventModalTitle');
    var modalDesc = document.getElementById('hprtEventModalDesc');
    var modalDate = document.getElementById('hprtEventModalDate');
    var modalVenue = document.getElementById('hprtEventModalVenue');
    var modalBooth = document.getElementById('hprtEventModalBooth');

    document.querySelectorAll('.hprt-events-page .uc-events-1 .arrow-l4, .hprt-events-page .uc-events-1 .arrow-r4').forEach(function (arrow) {
        arrow.addEventListener('click', function (e) {
            e.stopPropagation();
            var item = arrow.closest('.item');
            if (item) {
                item.classList.toggle('on');
            }
        });
    });

    document.querySelectorAll('.hprt-events-page .js-event-detail').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            var item = btn.closest('.item');
            if (!item || !modal) return;
            modalImg.src = item.getAttribute('data-img') || '';
            modalImg.alt = item.getAttribute('data-title') || '';
            modalTitle.textContent = item.getAttribute('data-title') || '';
            modalDesc.textContent = item.getAttribute('data-desc') || '';
            modalDate.textContent = item.getAttribute('data-date') || '';
            modalVenue.textContent = item.getAttribute('data-venue') || '';
            modalBooth.textContent = item.getAttribute('data-booth') || '';
            modal.classList.add('is-open');
        });
    });

    if (closeBtn && modal) {
        closeBtn.addEventListener('click', function () {
            modal.classList.remove('is-open');
        });
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                modal.classList.remove('is-open');
            }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                modal.classList.remove('is-open');
            }
        });
    }
});
</script>

<?php
get_footer();
