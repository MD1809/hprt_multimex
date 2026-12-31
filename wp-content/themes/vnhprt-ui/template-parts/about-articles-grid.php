<?php
/**
 * Shared dynamic grid for News, Blog, and Featured Articles (powered by WP `post` + Polylang).
 */

if (!defined('ABSPATH')) {
    exit;
}

$active_key  = isset($args['active_key']) ? (string) $args['active_key'] : 'news';
$cat_slug_vi = isset($args['cat_slug_vi']) ? (string) $args['cat_slug_vi'] : 'tin-tuc';
$per_page    = isset($args['per_page']) ? max(1, (int) $args['per_page']) : 10;

$lang      = function_exists('hprt_lang') ? hprt_lang() : 'vi';
$is_en     = ($lang === 'en');
$theme_uri = get_template_directory_uri();
$banner    = $theme_uri . '/assets/images/events/banner-news.jpg';

$terms    = get_terms(array(
    'taxonomy'   => 'category',
    'slug'       => $cat_slug_vi,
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

$paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
$query = new WP_Query(array(
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'cat'            => $cat_id,
    'lang'           => $lang,
    'posts_per_page' => $per_page,
    'paged'          => $paged,
    'orderby'        => 'date',
    'order'          => 'DESC',
));

get_header();
?>
<link rel="stylesheet" href="<?php echo esc_url($theme_uri . '/assets/css/news-hprt.css?v=1.0'); ?>">

<main class="hprt-news-page">
    <?php
    get_template_part('template-parts/about-banner-nav', null, array(
        'banner_img' => $banner,
        'active_key' => $active_key,
    ));
    ?>

    <section class="uc-news-1">
        <div class="news-container">
            <?php if ($query->have_posts()) : ?>
                <ul class="list">
                    <?php
                    $idx = 0;
                    while ($query->have_posts()) :
                        $query->the_post();
                        $post_id = get_the_ID();
                        $title   = get_the_title();
                        $time    = get_the_date('F j, Y');
                        $raw_txt = has_excerpt() ? get_the_excerpt() : get_the_content();
                        $desc    = trim(wp_strip_all_tags($raw_txt));
                        $img_url = get_the_post_thumbnail_url($post_id, 'large');
                        if (!$img_url) {
                            $img_url = (string) get_post_meta($post_id, '_hprt_thumb_url', true);
                        }
                        if (!$img_url) {
                            $img_url = $theme_uri . '/assets/images/news/202606231427217357.png';
                        }
                    ?>
                        <li class="item"
                            data-title="<?php echo esc_attr($title); ?>"
                            data-img="<?php echo esc_url($img_url); ?>"
                            data-time="<?php echo esc_attr($time); ?>"
                            data-desc="<?php echo esc_attr($desc); ?>">
                            <div class="img-box">
                                <a href="javascript:void(0)" class="js-news-open">
                                    <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($title); ?>" loading="<?php echo $idx < 4 ? 'eager' : 'lazy'; ?>">
                                </a>
                            </div>
                            <div class="btm">
                                <h3 class="g_top_title">
                                    <a href="javascript:void(0)" class="js-news-open" title="<?php echo esc_attr($title); ?>"><?php echo esc_html($title); ?></a>
                                </h3>
                                <div class="time"><?php echo esc_html($time); ?></div>
                                <div class="desc"><?php echo esc_html($desc); ?></div>
                            </div>
                        </li>
                    <?php
                        $idx++;
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </ul>

                <?php
                $total_pages = max(1, (int) $query->max_num_pages);
                if ($total_pages > 1) :
                ?>
                    <div class="uc-prvNxt" aria-label="Pagination">
                        <?php if ($paged > 1) : ?>
                            <a href="<?php echo esc_url(get_pagenum_link($paged - 1)); ?>">&laquo;</a>
                        <?php endif; ?>
                        <?php for ($p = 1; $p <= $total_pages; $p++) : ?>
                            <a class="<?php echo $p === $paged ? 'on' : ''; ?>" href="<?php echo esc_url(get_pagenum_link($p)); ?>"><?php echo (int) $p; ?></a>
                        <?php endfor; ?>
                        <?php if ($paged < $total_pages) : ?>
                            <a href="<?php echo esc_url(get_pagenum_link($paged + 1)); ?>">&raquo;</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php else : ?>
                <p style="text-align:center;padding:40px 0;color:#666;">
                    <?php echo $is_en ? 'No articles found.' : 'Chưa có bài viết nào.'; ?>
                </p>
            <?php endif; ?>
        </div>
    </section>
</main>

<div class="hprt-news-modal" id="hprtNewsModal" role="dialog" aria-modal="true" aria-labelledby="hprtNewsModalTitle">
    <div class="hprt-news-modal__dialog">
        <button type="button" class="hprt-news-modal__close" id="hprtNewsModalClose" aria-label="Close">&times;</button>
        <img src="" alt="" class="hprt-news-modal__img" id="hprtNewsModalImg">
        <div class="hprt-news-modal__body">
            <h3 class="hprt-news-modal__title" id="hprtNewsModalTitle"></h3>
            <div class="hprt-news-modal__time" id="hprtNewsModalTime"></div>
            <p class="hprt-news-modal__desc" id="hprtNewsModalDesc"></p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('hprtNewsModal');
    var closeBtn = document.getElementById('hprtNewsModalClose');
    var modalImg = document.getElementById('hprtNewsModalImg');
    var modalTitle = document.getElementById('hprtNewsModalTitle');
    var modalTime = document.getElementById('hprtNewsModalTime');
    var modalDesc = document.getElementById('hprtNewsModalDesc');

    document.querySelectorAll('.hprt-news-page .js-news-open').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            var item = el.closest('.item');
            if (!item || !modal) return;
            modalImg.src = item.getAttribute('data-img') || '';
            modalImg.alt = item.getAttribute('data-title') || '';
            modalTitle.textContent = item.getAttribute('data-title') || '';
            modalTime.textContent = item.getAttribute('data-time') || '';
            modalDesc.textContent = item.getAttribute('data-desc') || '';
            modal.classList.add('is-open');
        });
    });

    if (closeBtn && modal) {
        closeBtn.addEventListener('click', function () {
            modal.classList.remove('is-open');
        });
        modal.addEventListener('click', function (e) {
            if (e.target === modal) modal.classList.remove('is-open');
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') modal.classList.remove('is-open');
        });
    }
});
</script>

<?php
get_footer();
