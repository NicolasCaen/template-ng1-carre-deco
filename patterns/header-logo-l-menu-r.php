<?php
/**
 * Title: Header logo gauche  | menu droite
 * Slug: ng1-base/header-logo-l-menu-r
 * Categories: header
 * Block Types: core/template-part/header
 */
?>
<?php $is_editor = is_admin() || wp_is_json_request() || (function_exists('get_current_screen') && get_current_screen() && get_current_screen()->is_block_editor()); ?>
<!-- wp:group {"className":"site-header","style":{"color":{"gradient":"linear-gradient(360deg,rgba(0,0,0,0) 26%,rgba(0,0,0,0.73) 100%)"}}} -->
<div class="wp-block-group site-header has-background" style="background:linear-gradient(360deg,rgba(0,0,0,0) 26%,rgba(0,0,0,0.73) 100%)"><!-- wp:group {"metadata":{"name":"Header  | logo + Menu | 1 | 2.5"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|2","bottom":"var:preset|spacing|2","left":"var:preset|spacing|5","right":"var:preset|spacing|5"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--2);padding-right:var(--wp--preset--spacing--5);padding-bottom:var(--wp--preset--spacing--2);padding-left:var(--wp--preset--spacing--5)"><!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"right":"0","left":"0"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="padding-right:0;padding-left:0"><!-- wp:html -->
<?php 
if (!$is_editor) {
    echo do_shortcode('[hover_image src=\'/wp-content/themes/ng1-carre-deco/assets/images/logo-large-blanc.svg\' hover=\'/wp-content/themes/ng1-carre-deco/assets/images/logo-mini.svg\' alt=\'Logo du site alternatif\' class=\'mon-bloc\']');
} else {
    echo '[hover_image src=\'/wp-content/themes/ng1-carre-deco/assets/images/logo-large-blanc.svg\' hover=\'/wp-content/themes/ng1-carre-deco/assets/images/logo-mini.svg\' alt=\'Logo du site alternatif\' class=\'mon-bloc\']';
}
?>
<!-- /wp:html -->

<!-- wp:navigation {"ref":8,"textColor":"base","style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"fontSize":"l","layout":{"type":"flex","justifyContent":"right"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->