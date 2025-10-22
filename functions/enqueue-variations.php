<?php

add_action('enqueue_block_editor_assets', 'ng1_enqueue_variations');

function ng1_enqueue_variations(): void {
    $variation_dir = get_template_directory() . '/variations';
    $variation_uri = get_template_directory_uri() . '/variations';

    if (! is_dir($variation_dir)) {
        return;
    }

    // Racine
    foreach (glob($variation_dir . '/*.js') ?: [] as $file) {
        ng1_enqueue_variation_script($file, $variation_dir, $variation_uri);
    }

    // Sous-dossiers (1 niveau)
    foreach (glob($variation_dir . '/*/', GLOB_ONLYDIR) as $subdir) {
        foreach (glob($subdir . '*.js') ?: [] as $file) {
            ng1_enqueue_variation_script($file, $variation_dir, $variation_uri);
        }
    }
}

/**
 * Enfile le script avec un handle unique basé sur le chemin relatif.
 */
function ng1_enqueue_variation_script(string $filepath, string $base_dir, string $base_uri): void {
    $normalized_base = wp_normalize_path($base_dir);
    $normalized_file = wp_normalize_path($filepath);

    $relative_path = ltrim(str_replace($normalized_base, '', $normalized_file), '/');
    $relative_path = str_replace('\\', '/', $relative_path);

    $handle = 'ng1-var-' . str_replace(['/', '\\'], '-', $relative_path);
    $handle = str_replace('.js', '', $handle); // retirer l'extension

    wp_enqueue_script(
        $handle,
        trailingslashit($base_uri) . $relative_path,
        ['wp-blocks', 'wp-dom-ready', 'wp-edit-post'],
        filemtime($filepath),
        true
    );
}