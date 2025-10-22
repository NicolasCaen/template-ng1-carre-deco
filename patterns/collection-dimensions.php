<?php
/**
 * Title: Collection | Dimensions
 * Slug: ng1-base/collection-dimensions
 * Categories: ["text"]
 * Block Types: ["core/group"]
 */
?>
<?php $is_editor = is_admin() || wp_is_json_request() || (function_exists('get_current_screen') && get_current_screen() && get_current_screen()->is_block_editor()); ?>
<!-- wp:group {"metadata":{"name":"Collection | Dimensions"},"align":"full","className":"is-style-style-1 collection-dimensions","style":{"spacing":{"padding":{"top":"var:preset|spacing|8","bottom":"var:preset|spacing|8","left":"var:preset|spacing|2","right":"var:preset|spacing|2"}}},"layout":{"type":"constrained","contentSize":"1200px","wideSize":"1440px"}} -->
<div class="wp-block-group alignfull is-style-style-1 collection-dimensions" style="padding-top:var(--wp--preset--spacing--8);padding-right:var(--wp--preset--spacing--2);padding-bottom:var(--wp--preset--spacing--8);padding-left:var(--wp--preset--spacing--2)"><!-- wp:group {"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Dimensions</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Lorem ipsum dolor sit amet consectetur. Neque molestie tempus egestas fames eu ante. Leo orci orci sed consectetur lorem ut aliquet. Nulla congue ullamcorper parturient eget. Ut arcu egestas amet faucibus integer lorem feugiat quis blandit.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<?php 
if (!$is_editor) {
    echo do_shortcode('[ng1_taxonomy_table taxonomies="dimensions:Taille,epaisseur:Épaisseur" class="custom class="custom"]');
} else {
    echo '[ng1_taxonomy_table taxonomies="dimensions:Taille,epaisseur:Épaisseur" class="custom class="custom"]';
}
?>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->