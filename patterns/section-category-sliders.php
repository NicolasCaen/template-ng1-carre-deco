<?php
/**
 * Title: Section Category Sliders
 * Slug: ng1-base/section-category-sliders
 * Categories: [""]
 * Block Types: ["core/group"]
 */
?>
<?php $is_editor = is_admin() || wp_is_json_request() || (function_exists('get_current_screen') && get_current_screen() && get_current_screen()->is_block_editor()); ?>
<!-- wp:group {"metadata":{"name":"Section Categorie Sliders"},"align":"full","className":"section-category-sliders is-style-style-1","style":{"spacing":{"padding":{"top":"var:preset|spacing|7","bottom":"var:preset|spacing|8","left":"var:preset|spacing|2","right":"var:preset|spacing|2"}}},"layout":{"type":"constrained","contentSize":"1200px","wideSize":"1440px"}} -->
<div class="wp-block-group alignfull section-category-sliders is-style-style-1" style="padding-top:var(--wp--preset--spacing--7);padding-right:var(--wp--preset--spacing--2);padding-bottom:var(--wp--preset--spacing--8);padding-left:var(--wp--preset--spacing--2)"><!-- wp:html -->
<?php 
if (!$is_editor) {
    echo do_shortcode('[categories-slider taxonomy="categorie" terms="100"]');
} else {
    echo '[categories-slider taxonomy="categorie" terms="100"]';
}
?>
<!-- /wp:html --></div>
<!-- /wp:group -->