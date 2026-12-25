<?php

get_header();
while (have_posts()) : the_post();
?>
<?php hprt_vn_breadcrumbs(); ?>
<section class="container-fluid" style="padding:40px 0;">
    <div class="container">
        <div class="row">
            <div class="col-24" style="max-width:920px;margin:0 auto;">
                <p style="color:#888;font-size:13px;margin-bottom:8px;">Ngày đăng: <?php echo esc_html(get_the_date('d/m/Y')); ?> &bull; HPRT Việt Nam (Multimex)</p>
                <h1 style="font-size:28px;color:#222;margin-bottom:20px;"><?php the_title(); ?></h1>
                <div style="font-size:15px;line-height:1.85;color:#333;">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endwhile;
get_footer();
