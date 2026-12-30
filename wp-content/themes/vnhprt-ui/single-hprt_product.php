<?php
$slug = get_post_field('post_name', get_queried_object_id());
if (in_array($slug, ['position-printing-machine-da188slpos', 'position-printing-machine-da188slpos-en'], true)) {
    require __DIR__ . '/pages/page-da188slpos.php';
    return;
}
require __DIR__ . '/pages/product-detail.php';
