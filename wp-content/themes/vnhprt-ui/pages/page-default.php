<?php

get_header();
while (have_posts()) : the_post();
?>
<?php hprt_vn_breadcrumbs(); ?>
<main class="container-fluid" style="padding:36px 0;">
    <div class="container">
        <?php the_content(); ?>
    </div>
</main>
<?php endwhile;
get_footer();
