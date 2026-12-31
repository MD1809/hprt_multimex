<?php
/**
 * HPRT Featured Articles Page Template (Dynamic WP Posts: VI / EN)
 */

get_template_part('template-parts/about-articles-grid', null, array(
    'active_key'  => 'featured',
    'cat_slug_vi' => 'bai-viet-noi-bat',
    'per_page'    => 10,
));
