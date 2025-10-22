<?php 

/**
 * Shortcode pour afficher un slider de taxonomies
 * Usage: [categories-slider taxonomy="category" terms="5"]
 */
add_shortcode('categories-slider', 'taxonomy_slider_shortcode');

function taxonomy_slider_shortcode($atts) {
    ng1_enqueue_shortcode_assets('shortcode-categories-slider');
    $atts = shortcode_atts([
        'taxonomy' => 'category',
        'terms'    => -1,
        'orderby'  => 'name',
        'order'    => 'ASC'
    ], $atts);

    $terms = get_terms([
        'taxonomy'   => $atts['taxonomy'],
        'number'     => $atts['terms'],
        'orderby'    => $atts['orderby'],
        'order'      => $atts['order'],
        'hide_empty' => false
    ]);

    if (empty($terms) || is_wp_error($terms)) {
        return '<p class="shortcode-cat-slider__empty">Aucune catégorie trouvée.</p>';
    }

    ob_start();
    ?>
    <div class="shortcode-cat-slider">
        <div class="shortcode-cat-slider__wrapper js-cat-slider">
            <?php foreach ($terms as $term) :
                $link  = esc_url(get_term_link($term));
                $image = get_term_meta($term->term_id, 'taxonomy_image', true);
                ?>
                <div class="shortcode-cat-slider__slide js-cat-slide">
                    <div class="shortcode-cat-slider__content">
                        <div class="shortcode-cat-slider__text">
                            <h2 class="shortcode-cat-slider__title"><?php echo esc_html($term->name); ?></h2>
                            <?php if (!empty($term->description)) : ?>
                                <div class="shortcode-cat-slider__description">
                                    <?php echo wpautop(esc_html($term->description)); ?>
                                </div>
                            <?php endif; ?>
                            <div class="shortcode-cat-slider__btn__wrapper">
                            <a href="<?php echo home_url('contact'); ?>" class="shortcode-cat-slider__btn">
                                Contactez-nous
                            </a>
                            <a href="<?php echo $link; ?>" class="shortcode-cat-slider__btn">
                                En savoir plus
                            </a>
                            </div>
                        </div>

                        <div class="shortcode-cat-slider__img__wrapper">
                            <?php if ($image) : ?>
                                <img src="<?php echo esc_url($image); ?>"
                                     alt="<?php echo esc_attr($term->name); ?>"
                                     class="shortcode-cat-slider__img">
                            <?php else : ?>
                                <div class="shortcode-cat-slider__placeholder">
                                    <span><?php echo esc_html(substr($term->name, 0, 1)); ?></span>
                          
                                        <?php
                                        // Lien d’édition uniquement pour les utilisateurs autorisés
                                        if (current_user_can('edit_post', $term->term_id)) :
                                            $edit_link = get_edit_term_link($term, $term->taxonomy);
                                            ?>
                                            
                                            <a href="<?php echo esc_url($edit_link); ?>" class="shortcode-cat-slider__edit-link">
                                               Ajouter une image à la catégorie
                                            </a>
                                         
                                        <?php endif; ?>
                                    </small>
                                </div>
                            <?php endif; ?>
                            <div class="shortcode-cat-slider__nav">
            <button class="shortcode-cat-slider__arrow shortcode-cat-slider__arrow--prev js-cat-prev"
                    aria-label="Précédent">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </button>
            <button class="shortcode-cat-slider__arrow shortcode-cat-slider__arrow--next js-cat-next"
                    aria-label="Suivant">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </button>
        </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>


    </div>
    <?php
    return ob_get_clean();
}