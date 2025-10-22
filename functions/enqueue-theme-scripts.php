<?php

function enqueue_theme_styles() {
  wp_enqueue_style('main-style', get_stylesheet_uri(), array(), null);
}
add_action('wp_enqueue_scripts', 'enqueue_theme_styles');


function ajouter_css_editor_gutenberg() {
  wp_enqueue_style('editor-css', get_template_directory_uri() . '/editor.css', array(), filemtime(get_template_directory() . '/editor.css'));
}
add_action('enqueue_block_editor_assets', 'ajouter_css_editor_gutenberg');


/**
 * Enqueue le script « special-menu-fixed » uniquement sur les collections.
 */
add_action( 'wp_enqueue_scripts', 'theme_enqueue_special_menu_fixed' );
function theme_enqueue_special_menu_fixed() {
    // On ne charge le script que si on est sur une collection
    if ( ! is_singular( 'collection' ) ) {      // adapte le CPT si besoin
        return;
    }

    wp_enqueue_script(
        'special-menu-fixed',                           // handle
        get_template_directory_uri() . '/assets/js/special-menu-fixed.js',
        array(),                                        // pas de dépendances
        null,
        true                                            // dans le footer
    );
}
