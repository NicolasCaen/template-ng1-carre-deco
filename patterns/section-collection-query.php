<?php
/**
 * Title: Section Collection Query
 * Slug: ng1-base/section-collection-query
 * Categories: ["layout"]
 * Block Types: ["core/group"]
 */
?>
<!-- wp:group {"tagName":"main","metadata":{"name":"Section Collection Query"},"align":"full","className":"section-collection-query","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"padding":{"right":"var:preset|spacing|2","left":"var:preset|spacing|2"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group alignfull section-collection-query has-link-color" style="margin-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--2);padding-left:var(--wp--preset--spacing--2)"><!-- wp:query {"queryId":2,"query":{"perPage":9,"pages":0,"offset":0,"postType":"collection","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true,"parents":[],"format":[]},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:group {"style":{"position":{"type":"sticky","top":"0px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:buttons {"className":"only-mobile"} -->
<div class="wp-block-buttons only-mobile"><!-- wp:button {"style":{"typography":{"writingMode":"horizontal-tb","letterSpacing":"0.1em"}}} -->
<div class="wp-block-button" id="filters-open" style="writing-mode:horizontal-tb"><a class="wp-block-button__link wp-element-button" style="letter-spacing:0.1em"><strong>Filtrer</strong></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-grid-300-1fr is-style-default","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-grid-300-1fr is-style-default"><!-- wp:group {"className":"filters-container is-style-style-1","style":{"position":{"type":""},"spacing":{"blockGap":"var:preset|spacing|1"},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","layout":{"type":"constrained"}} -->
<div id="filters" class="wp-block-group filters-container is-style-style-1 has-contrast-color has-text-color has-link-color"><!-- wp:buttons {"className":"only-mobile","layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons only-mobile"><!-- wp:button {"backgroundColor":"transparent"} -->
<div class="wp-block-button" id="filters-close"><a class="wp-block-button__link has-transparent-background-color has-background wp-element-button">X</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:search {"label":"Rechercher","width":323,"widthUnit":"px","buttonText":"Rechercher","style":{"elements":{"link":{"color":{"text":"var:preset|color|base-3"}}},"typography":{"fontStyle":"normal","fontWeight":"600"}},"backgroundColor":"contrast","textColor":"base-3","fontSize":"m"} /-->

<!-- wp:query-filter/taxonomy {"taxonomy":"couleurs","emptyLabel":"Effacer","label":"Couleurs","resetPosition":"after","hideZeroCountTerms":false,"markZeroCountInactive":true} /-->

<!-- wp:query-filter/taxonomy {"taxonomy":"effets","emptyLabel":"Effacer","label":"Effets","resetPosition":"after","hideZeroCountTerms":false,"markZeroCountInactive":true} /-->

<!-- wp:query-filter/taxonomy {"taxonomy":"dimensions","emptyLabel":"Effacer","label":"Dimensions","resetPosition":"after","hideZeroCountTerms":false,"markZeroCountInactive":true} /-->

<!-- wp:query-filter/taxonomy {"taxonomy":"epaisseur","emptyLabel":"Effacer","label":"Épaisseurs","resetPosition":"after","hideZeroCountTerms":false,"markZeroCountInactive":true} /--></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:query-filter/active-filters /-->

<!-- wp:post-template {"className":"section-collection-query__items","style":{"spacing":{"blockGap":"var:preset|spacing|3"},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":null}} -->
<!-- wp:group {"className":"section-collection-query__item","style":{"spacing":{"blockGap":"var:preset|spacing|11"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group section-collection-query__item"><!-- wp:post-featured-image {"aspectRatio":"1"} /-->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"m","fontFamily":"first"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|1"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"metadata":{"name":"dimensions_count","bindings":{"content":{"source":"core/post-meta","args":{"key":"couleurs_count"}}}},"style":{"border":{"width":"1px"},"spacing":{"padding":{"top":"var:preset|spacing|1","bottom":"var:preset|spacing|1","left":"var:preset|spacing|1","right":"var:preset|spacing|1"}},"typography":{"textTransform":"uppercase"}},"fontSize":"s","borderColor":"contrast"} -->
<p class="has-border-color has-contrast-border-color has-s-font-size" style="border-width:1px;padding-top:var(--wp--preset--spacing--1);padding-right:var(--wp--preset--spacing--1);padding-bottom:var(--wp--preset--spacing--1);padding-left:var(--wp--preset--spacing--1);text-transform:uppercase"></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"dimensions_count","bindings":{"content":{"source":"core/post-meta","args":{"key":"dimensions_count"}}}},"style":{"border":{"width":"1px"},"spacing":{"padding":{"top":"var:preset|spacing|1","bottom":"var:preset|spacing|1","left":"var:preset|spacing|1","right":"var:preset|spacing|1"}},"typography":{"textTransform":"uppercase"}},"fontSize":"s","borderColor":"contrast"} -->
<p class="has-border-color has-contrast-border-color has-s-font-size" style="border-width:1px;padding-top:var(--wp--preset--spacing--1);padding-right:var(--wp--preset--spacing--1);padding-bottom:var(--wp--preset--spacing--1);padding-left:var(--wp--preset--spacing--1);text-transform:uppercase"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|3","bottom":"var:preset|spacing|3"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--3);padding-bottom:var(--wp--preset--spacing--3)"><!-- wp:query-pagination {"backgroundColor":"transparent","fontSize":"l","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:query-no-results {"align":"wide"} -->
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|7","bottom":"var:preset|spacing|7","left":"var:preset|spacing|2","right":"var:preset|spacing|2"}}},"layout":{"type":"constrained","contentSize":"700px","wideSize":"890px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--7);padding-right:var(--wp--preset--spacing--2);padding-bottom:var(--wp--preset--spacing--7);padding-left:var(--wp--preset--spacing--2)"><!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","level":3,"fontSize":"xl"} -->
<h3 class="wp-block-heading has-text-align-center has-xl-font-size"><strong>Aucun produit ne correspond à vos critères de recherche.</strong></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","layout":{"type":"constrained","justifyContent":"center","contentSize":"600px"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Il semble qu’aucun produit ne corresponde aux filtres que vous avez sélectionnés (effet, texture, couleur, etc.).</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Voici quelques suggestions pour élargir vos résultats :</strong></p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><strong>Réinitialiser les filtres</strong> pour découvrir toutes les collections disponibles.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Modifier un ou plusieurs critères</strong> (par exemple, essayer une autre couleur ou texture).</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Explorer d’autres catégories</strong> (sol, mur, etc.) pour trouver l’inspiration.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Besoin d’aide pour trouver le produit idéal ? <a href="#" target="_blank" rel="noreferrer noopener">Contactez-nous</a> !</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:query-no-results --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:query -->

<!-- wp:spacer {"height":"var:preset|spacing|8"} -->
<div style="height:var(--wp--preset--spacing--8)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer --></main>
<!-- /wp:group -->