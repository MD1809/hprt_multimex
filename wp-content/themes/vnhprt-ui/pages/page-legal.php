<?php
/**
 * Template Name: Trang Chính sách & Điều khoản HPRT
 */
get_header();
while (have_posts()) : the_post();
?>
<?php hprt_vn_breadcrumbs(); ?>
<main class="container-fluid hprt-legal-wrap">
    <div class="container">
        <article class="hprt-legal-card">
            <header class="hprt-legal-header">
                <h1><?php the_title(); ?></h1>
                <p class="hprt-legal-meta">
                    Cập nhật lần cuối: <?php echo esc_html(get_the_modified_date('d/m/Y')); ?> &bull;
                    <strong>HPRT Việt Nam (Multimex Việt Nam)</strong>
                </p>
            </header>
            <div class="hprt-legal-content">
                <?php the_content(); ?>
            </div>
        </article>
    </div>
</main>
<?php endwhile;
get_footer();
