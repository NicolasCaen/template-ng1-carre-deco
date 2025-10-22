<?php
/**
 * Shortcode [collection_meta_button] – version boucle
 */
function ng1_cc_collection_meta_shortcode( $atts ) {
    // on force l’utilisation du post en cours dans la boucle
    global $post;

    if ( ! $post instanceof WP_Post ) {
        return '';
    }

    $post_id = $post->ID;

    $out = '<div class="collection-meta">';

    /* Titre */
    $out .= '<h2>' . get_the_title( $post_id ) . '</h2>';

    /* Couleurs */
    $couleurs = get_the_terms( $post_id, 'couleurs' );
    $nb_col   = ( ! is_wp_error( $couleurs ) && $couleurs ) ? count( $couleurs ) : 0;
    $out .= '<p>Couleurs (' . $nb_col . ')</p>';

    /* Tailles */
    $tailles = get_the_terms( $post_id, 'dimensions' );
    $nb_tail = ( ! is_wp_error( $tailles ) && $tailles ) ? count( $tailles ) : 0;
    $out .= '<p>Tailles (' . $nb_tail . ')</p>';

    $out .= '</div>';

    return $out;
}
add_shortcode( 'collection_meta_button', 'ng1_cc_collection_meta_shortcode' );