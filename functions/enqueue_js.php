<?php
add_action('wp_enqueue_scripts', 'ng1_base_block_scripts');
function ng1_base_block_scripts() {
//-- Script des block js ---------
    wp_enqueue_script('vg-section-collection-query', 'https://carre-deco.local/wp-content/themes/ng1-base/assets/js/block/section-collection-query.js', [], null, true);
//--------------------
}
