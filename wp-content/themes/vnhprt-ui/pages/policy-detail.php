<?php
/**
 * HPRT Policy / Support Detail Template (matches hprt.com/Support/Psti-Related)
 */

$lang      = function_exists('hprt_lang') ? hprt_lang() : 'vi';
$is_en     = ($lang === 'en');
$home_url  = function_exists('hprt_url') ? hprt_url('/') : home_url('/');
$blog_url  = function_exists('hprt_url') ? hprt_url('/blog/') : home_url('/blog/');

get_header();
while (have_posts()) : the_post();
?>
<style>
    .hprt-support-crumb-wrap {
        background: #fff;
        padding: 0 15px;
    }
    .hprt-support-crumb-wrap .crumb-inner {
        max-width: 1440px;
        margin: 0 auto;
    }
    .hprt-support-crumb-wrap .g-crumb {
        margin: 10px 0;
        line-height: 2rem;
        font-size: 14px;
        color: #666;
    }
    .hprt-support-crumb-wrap .g-crumb a {
        position: relative;
        padding-right: 1.25rem;
        margin-right: 0.5rem;
        color: #666;
        text-decoration: none;
        transition: color 0.2s;
    }
    .hprt-support-crumb-wrap .g-crumb a:hover {
        color: #f36f2f;
    }
    .hprt-support-crumb-wrap .g-crumb a:after {
        content: '>';
        position: absolute;
        right: 0.15rem;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        font-size: 12px;
    }
    .hprt-support-crumb-wrap .g-crumb a:last-child {
        padding-right: 0;
        color: #333;
    }
    .hprt-support-crumb-wrap .g-crumb a:last-child:after {
        display: none;
    }
    .uc-newsroomDetails-1.uc-bg {
        background-color: #f5f5f5;
        padding: 2rem 15px 3rem;
    }
    .uc-newsroomDetails-1 .newsroom-container {
        background-color: #fff;
        padding: 2rem;
        border-radius: 5px;
        max-width: 1440px;
        margin: 0 auto;
        box-sizing: border-box;
    }
    .uc-newsroomDetails-1 article h1 {
        font-size: 2rem;
        font-weight: 700;
        color: #222;
        margin: 0 0 1rem;
        line-height: 1.3;
    }
    .uc-newsroomDetails-1 article .info {
        border-bottom: #ddd 1px solid;
        padding-bottom: 1rem;
        margin-bottom: 1.5rem;
        line-height: 1.5em;
        display: flex;
        justify-content: space-between;
    }
    .uc-newsroomDetails-1 article .box {
        font-size: 1rem;
        line-height: 1.65rem;
        color: #333;
    }
    .uc-newsroomDetails-1 article .box h2 {
        display: block;
        font-size: 1.5em;
        margin-block-start: 0.83em;
        margin-block-end: 0.83em;
        font-weight: bold;
        color: #111;
    }
    .uc-newsroomDetails-1 article .box h3 {
        font-size: 1.15em;
        font-weight: bold;
        margin-bottom: 1.25rem;
        color: #222;
    }
    .uc-newsroomDetails-1 article .box h4 {
        font-weight: bold;
        margin-bottom: 15px;
    }
    .uc-newsroomDetails-1 article .box p {
        margin-bottom: 1.35rem;
    }
    .uc-newsroomDetails-1 article .box ul,
    .uc-newsroomDetails-1 article .box ol {
        list-style: disc;
        padding-left: 1.5rem;
        margin-bottom: 1.35rem;
    }
    .uc-newsroomDetails-1 article .box td,
    .uc-newsroomDetails-1 article .box th {
        padding: 5px 10px;
        border: 1px solid #ddd;
    }
    .uc-newsroomDetails-1 article .box img {
        display: inline-block;
        padding-right: 10px;
        margin: 0;
        max-width: 100%;
    }
    @media (max-width: 767px) {
        .uc-newsroomDetails-1 .newsroom-container {
            padding: 1.25rem;
        }
        .uc-newsroomDetails-1 article h1 {
            font-size: 1.5rem;
        }
    }
</style>

<section class="hprt-support-crumb-wrap">
    <div class="crumb-inner">
        <div class="g-crumb">
            <a href="<?php echo esc_url($home_url); ?>"><?php echo $is_en ? 'Home' : 'Trang chủ'; ?></a>
            <a href="<?php echo esc_url($blog_url); ?>">Blog</a>
            <a><?php the_title(); ?></a>
        </div>
    </div>
</section>

<section class="uc-newsroomDetails-1 uc-bg">
    <div class="newsroom-container">
        <article>
            <h1><?php the_title(); ?></h1>
            <div class="info"></div>
            <div class="box">
                <?php the_content(); ?>
            </div>
        </article>
    </div>
</section>
<?php endwhile;
get_footer();
