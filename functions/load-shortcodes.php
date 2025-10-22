<?php
/**
 * Autoload des shortcodes du thème.
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Chemins (ajuste si déjà définis)
 */
defined('NG1_SHORTCODES_DIR') or define('NG1_SHORTCODES_DIR', get_stylesheet_directory() . '/shortcodes/');
defined('NG1_SHORTCODES_URI') or define('NG1_SHORTCODES_URI', get_stylesheet_directory_uri() . '/shortcodes/');


/**
 * Charge automatiquement chaque fichier PHP du dossier `shortcodes/`
 * et de ses sous-dossiers (1 niveau) dont le nom commence par "shortcode".
 */
function ng1_autoload_theme_shortcodes(): void {
    $base_dir = NG1_SHORTCODES_DIR;

    if (! is_dir($base_dir)) {
        return;
    }

    // Dossier racine
    foreach (glob($base_dir . 'shortcode*.php') ?: [] as $filepath) {
        require_once $filepath;
    }

    // Sous-dossiers (1 niveau)
    foreach (glob($base_dir . '*/', GLOB_ONLYDIR) as $subdir) {
        foreach (glob($subdir . 'shortcode*.php') ?: [] as $filepath) {
            require_once $filepath;
        }
    }
}

add_action('init', 'ng1_autoload_theme_shortcodes', 5);


/**
 * Scan récursif & register
 */
function ng1_register_shortcode_assets(): void {
    $dir = trailingslashit(NG1_SHORTCODES_DIR);
    $uri = trailingslashit(NG1_SHORTCODES_URI);

    if ( ! is_dir($dir) ) { return; }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ( $iterator as $file ) {
        if ( $file->isFile() ) {
            $basename = $file->getBasename();
            $ext      = $file->getExtension();

            if ( strpos($basename, 'shortcode') !== 0 ) {
                continue; // on ne garde que shortcode*
            }

            $relative = str_replace($dir, '', $file->getPathname());
            $handle   = 'ng1-' . pathinfo($basename, PATHINFO_FILENAME);
            $src      = $uri . $relative;
            $version  = filemtime($file->getPathname());

            if ( $ext === 'css' ) {
                wp_register_style($handle, $src, [], $version);
            } elseif ( $ext === 'js' ) {
                wp_register_script($handle, $src, [], $version, true);
            }
        }
    }
}
add_action('init', 'ng1_register_shortcode_assets', 5);

/**
 * Enqueue rapide les assets enregistrés pour un shortcode donné.
 *
 * @param string $filename  Nom du fichier sans extension (ex. 'shortcode-gallery').
 * @param array  $deps_css  Dépendances CSS supplémentaires (optionnel).
 * @param array  $deps_js   Dépendances JS supplémentaires (optionnel).
 */
function ng1_enqueue_shortcode_assets(string $filename, array $deps_css = [], array $deps_js = []): void {
    $handle = 'ng1-' . $filename;

    // CSS
    if ( wp_style_is($handle, 'registered') ) {
        wp_enqueue_style($handle, null, $deps_css);
    }

    // JS
    if ( wp_script_is($handle, 'registered') ) {
        wp_enqueue_script($handle, null, $deps_js, null, true);
    }
}