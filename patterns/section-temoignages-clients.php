<?php
/**
 * Title: Carre Deco | Section Témoignages Clients
 * Slug: ng1-base/section-temoignages-clients
 * Categories: ["text"]
 * Block Types: ["core/group"]
 */
?>
<?php $is_editor = is_admin() || wp_is_json_request() || (function_exists('get_current_screen') && get_current_screen() && get_current_screen()->is_block_editor()); ?>
<!-- wp:group {"metadata":{"name":"Section Témoignages Client"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|8","bottom":"var:preset|spacing|8","left":"var:preset|spacing|2","right":"var:preset|spacing|2"},"blockGap":"var:preset|spacing|4"}},"layout":{"type":"constrained","contentSize":"1200px","wideSize":"1440px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--8);padding-right:var(--wp--preset--spacing--2);padding-bottom:var(--wp--preset--spacing--8);padding-left:var(--wp--preset--spacing--2)"><!-- wp:heading -->
<h2 class="wp-block-heading">Nos clients témoignent</h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
<?php 
if (!$is_editor) {
    echo do_shortcode('[trustindex data-widget-id=caf99c556460195d4c0601fe16f]');
} else {
    echo '[trustindex data-widget-id=caf99c556460195d4c0601fe16f]';
}
?>
<!-- /wp:shortcode --></div>
<!-- /wp:group -->