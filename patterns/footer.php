<?php
/**
 * Title: Footer
 * Slug: ng1-base/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: Footer columns with logo, title, tagline and links.
 *
 * @package WordPress
 * @subpackage ng1-base
 * @since ng1-base 1.0
 */

?>
<!-- wp:group {"className":"site-footer"} -->
<div class="wp-block-group site-footer"><!-- wp:group {"align":"full","className":"footer-grid-4-cols is-style-style-4","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|5","top":"var:preset|spacing|7","right":"var:preset|spacing|2","left":"var:preset|spacing|2"}}},"backgroundColor":"base-3","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull footer-grid-4-cols is-style-style-4 has-base-3-background-color has-background" style="padding-top:var(--wp--preset--spacing--7);padding-right:var(--wp--preset--spacing--2);padding-bottom:var(--wp--preset--spacing--5);padding-left:var(--wp--preset--spacing--2)"><!-- wp:group {"className":"footer-grid-4-cols__grid","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group footer-grid-4-cols__grid"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|5"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":217,"shouldSyncIcon":true,"className":"footer-test"} /-->

<!-- wp:social-links {"iconColor":"contrast","iconColorValue":"#52443C","iconBackgroundColor":"base-3","iconBackgroundColorValue":"#f8f7f4","layout":{"type":"flex","justifyContent":"center"}} -->
<ul class="wp-block-social-links has-icon-color has-icon-background-color"><!-- wp:social-link {"service":"linkedin"} /-->

<!-- wp:social-link {"url":"https://www.instagram.com/carre.deco/","service":"instagram"} /-->

<!-- wp:social-link {"url":"https://www.facebook.com/carreetdeco","service":"facebook"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"placeholder":"Titre","style":{"typography":{"fontStyle":"normal","fontWeight":"700"}},"fontSize":"ml"} -->
<p class="has-ml-font-size" style="font-style:normal;font-weight:700">Produits</p>
<!-- /wp:paragraph -->

<!-- wp:navigation {"ref":167,"overlayMenu":"never","style":{"spacing":{"blockGap":"var:preset|spacing|11"}},"fontSize":"m","layout":{"type":"flex","orientation":"vertical"}} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"},"layout":{"columnSpan":1,"rowSpan":1}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"placeholder":"Titre","style":{"typography":{"fontStyle":"normal","fontWeight":"700"}},"fontSize":"ml"} -->
<p class="has-ml-font-size" style="font-style:normal;font-weight:700">Horaires</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|1"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p>Lundi - Samedi :</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>9h-12h et 14-18h30</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"var:preset|spacing|4"}}}} -->
<p style="margin-top:var(--wp--preset--spacing--4)">Dimanche : Fermé</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"placeholder":"Titre","style":{"typography":{"fontStyle":"normal","fontWeight":"700"}},"fontSize":"ml"} -->
<p class="has-ml-font-size" style="font-style:normal;font-weight:700">Contact</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|1"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.25"}}} -->
<p style="line-height:1.25">Carré et Déco - Fortin Design</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.25"}}} -->
<p style="line-height:1.25">6 Rue de la Metallurgie</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.25"}}} -->
<p style="line-height:1.25">14460 COLOMBELLES</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.25"}}} -->
<p style="line-height:1.25"><a href="tel:0231344050">02 31 34 40 50</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-with-arrow"} -->
<div class="wp-block-button is-style-with-arrow"><a class="wp-block-button__link wp-element-button" href="<?php home_url();?>/contact/">Nous contacter</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:navigation {"ref":120,"overlayMenu":"never"} /-->

<!-- wp:paragraph -->
<p>© Design &amp; Développement Pixelea - 2025</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->