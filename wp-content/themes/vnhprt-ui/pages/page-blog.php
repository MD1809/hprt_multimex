<?php
/**
 * HPRT Blog Page Template (Dynamic WP Posts: VI / EN)
 */

get_template_part('template-parts/about-articles-grid', null, array(
    'active_key'  => 'blog',
    'cat_slug_vi' => 'blog-huong-dan',
    'per_page'    => 12,
));
