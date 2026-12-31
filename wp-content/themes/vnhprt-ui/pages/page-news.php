<?php
/**
 * HPRT News Page Template (Dynamic WP Posts: VI / EN)
 */

get_template_part('template-parts/about-articles-grid', null, array(
    'active_key'  => 'news',
    'cat_slug_vi' => 'tin-tuc',
    'per_page'    => 10,
));
