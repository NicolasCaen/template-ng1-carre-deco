<?php
/**
 * Title: Section Contact Media
 * Slug: ng1-base/section-contact-media
 * Categories: ["text"]
 * Block Types: ["core/group"]
 */
?>
<?php $is_editor = is_admin() || wp_is_json_request() || (function_exists('get_current_screen') && get_current_screen() && get_current_screen()->is_block_editor()); ?>
<!-- wp:group {"metadata":{"name":"Section Contact Media"},"align":"full","className":"section-contact-media","style":{"spacing":{"padding":{"right":"var:preset|spacing|2","left":"var:preset|spacing|2"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section-contact-media" style="padding-right:var(--wp--preset--spacing--2);padding-left:var(--wp--preset--spacing--2)"><!-- wp:media-text {"mediaPosition":"right","mediaId":529,"mediaLink":"https://carre-deco.local/contact/illustration-contact/","mediaType":"image","imageFill":true,"className":"media-text-no-padding-spacing-2-5 section-contact-media"} -->
<div class="wp-block-media-text has-media-on-the-right is-stacked-on-mobile is-image-fill-element media-text-no-padding-spacing-2-5 section-contact-media"><div class="wp-block-media-text__content"><!-- wp:shortcode -->
<?php 
if (!$is_editor) {
    echo do_shortcode('[contact-form-7 id="51da3f8" title="Formulaire de contact 1"]');
} else {
    echo '[contact-form-7 id="51da3f8" title="Formulaire de contact 1"]';
}
?>
<!-- /wp:shortcode --></div><figure class="wp-block-media-text__media"><img src="https://carre-deco.local/wp-content/uploads/2025/10/illustration-contact-1024x687.jpg" alt="illustration contact" class="wp-image-529 size-full" style="object-position:50% 50%"/></figure></div>
<!-- /wp:media-text -->

<!-- wp:spacer {"height":"var:preset|spacing|7"} -->
<div style="height:var(--wp--preset--spacing--7)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer --></div>
<!-- /wp:group -->