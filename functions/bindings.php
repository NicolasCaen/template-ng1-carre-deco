<?php
/**
 * Plugin Name: Gutenberg Permalink Binding
 * Description: Binding pour exposer le permalien dans les boutons Gutenberg
 * Version: 1.0.0
 */

// Enregistrer la source de binding pour le permalien
function register_permalink_binding_source() {
    if ( function_exists( 'register_block_bindings_source' ) ) {
        register_block_bindings_source(
            'ng1/permalink',
            array(
                'label'              => __( 'Permalien', 'ng1' ),
                'get_value_callback' => 'get_permalink_binding_value',
                'uses_context'       => array( 'postId', 'postType' ),
            )
        );
    }
}
add_action( 'init', 'register_permalink_binding_source' );

/**
 * Callback pour retourner le permalien
 * 
 * @param array $source_args Arguments de la source
 * @param WP_Block $block_instance Instance du bloc
 * @param string $attribute_name Nom de l'attribut (ex: 'link')
 * @return string Le permalien
 */
function get_permalink_binding_value( $source_args, $block_instance, $attribute_name ) {
    // Récupérer l'ID du post depuis le contexte du bloc
    $post_id = $block_instance->context['postId'] ?? get_the_ID();
    
    if ( ! $post_id ) {
        return '';
    }
    
    // Retourner le permalien
    return get_permalink( $post_id );
}



/**
 * Exemple d'utilisation du binding dans un bloc core
 * 
 * <!-- wp:paragraph {
 *   "metadata": {
 *     "bindings": {
 *       "content": {
 *         "source": "ng1/permalien"
 *       }
 *     }
 *   }
 * } -->
 * <p>Ce texte sera remplacé par le permalien</p>
 * <!-- /wp:paragraph -->
 */

// add_filter('get_post_metadata', 'prefix_filtrer_meta_titre_2', 10, 4);

