<?php
/**
 * Tools helpers - Extraction des classes de pages
 */

/**
 * 1. RENDU COMPLET DE LA PAGE
 * Fait une vraie requête HTTP pour capturer le HTML complet
 */
if (!function_exists('up_tools_get_full_page_html')) {
    function up_tools_get_full_page_html(int $page_id): string
    {
        $the_post = get_post($page_id);
        if (!$the_post || $the_post->post_type !== 'page') {
            return '';
        }

        // Obtenir l'URL de la page
        $page_url = get_permalink($page_id);
        if (!$page_url) {
            return '';
        }

        // Ajouter un paramètre pour identifier notre requête
        $page_url = add_query_arg('up_class_extraction', '1', $page_url);

        // Faire une requête HTTP interne
        $response = wp_remote_get($page_url, [
            'timeout' => 30,
            'sslverify' => false,
            'headers' => [
                'User-Agent' => 'WordPress/ClassExtractor'
            ]
        ]);

        if (is_wp_error($response)) {
            error_log('up_tools_get_full_page_html error: ' . $response->get_error_message());
            return '';
        }

        $html = wp_remote_retrieve_body($response);
        return $html;
    }
}

/**
 * 2. ANALYSE DES CLASSES
 * Extrait et filtre les classes personnalisées d'un HTML
 */
if (!function_exists('up_tools_get_custom_classes_from_html')) {
    function up_tools_get_custom_classes_from_html(string $html): array
    {
        if (empty($html)) {
            return [];
        }

        // Extraire toutes les classes
        $pattern = '/class\s*=\s*["\']([^"\']+)["\']/i';
        preg_match_all($pattern, $html, $matches);
        
        $all_classes = [];
        if (!empty($matches[1])) {
            foreach ($matches[1] as $class_string) {
                $classes = preg_split('/\s+/', trim($class_string));
                foreach ($classes as $class) {
                    $class = trim($class);
                    if ($class !== '') {
                        $all_classes[$class] = true;
                    }
                }
            }
        }

        // Filtrer pour garder uniquement les classes personnalisées
        $custom_classes = [];
        foreach (array_keys($all_classes) as $class) {
            if (up_tools_is_custom_class($class)) {
                $custom_classes[] = $class;
            }
        }

        sort($custom_classes);
        return array_unique($custom_classes);
    }
}

/**
 * Détermine si une classe est personnalisée (pas WP/Gutenberg)
 */
if (!function_exists('up_tools_is_custom_class')) {
    function up_tools_is_custom_class(string $class): bool
    {
        if ($class === '' || is_numeric($class)) {
            return false;
        }

        // Patterns à exclure
        $exclude_patterns = [
            '/^wp-/',
            '/^has-/',
            '/^size-/',
            '/^align/',
            '/^is-(?!style-)/',
            '/^components-/',
            '/^editor-/',
            '/^block-/',
            '/^post-/',
            '/^page-/',
            '/^type-/',
            '/^status-/',
            '/^hentry/',
            '/^entry-/',
            '/^ast-/',
            '/^elementor-/',
            '/^site-/',
            '/^menu-/',
            '/^nav-/',
            '/^widget-/',
            '/^sidebar-/',
            '/^footer-/',
            '/^header-/',
            '/^logged-/',
            '/^admin-/',
            '/^home$/',
            '/^blog$/',
            '/^archive$/',
            '/^search$/',
            '/^error404$/',
        ];

        foreach ($exclude_patterns as $pattern) {
            if (preg_match($pattern, $class)) {
                return false;
            }
        }

        return true;
    }
}

if (!function_exists('up_tools_shortcode_classes_dump')) {
    /**
     * Shortcode: [up_classes_dump id="123"]
     * Var_dump des classes collectées pour une page.
     */
    function up_tools_shortcode_classes_dump($atts = []) {
        $atts = shortcode_atts([
            'id' => 0,
        ], $atts, 'up_classes_dump');

        $page_id = (int) ($atts['id'] ?: get_the_ID());
        if (!$page_id) {
            return '<pre>[up_classes_dump] Aucun ID de page disponible.</pre>';
        }

        // Essayer d'abord la meta
        $meta_classes = get_post_meta($page_id, '_post_class', true);
        
        if (is_array($meta_classes) && !empty($meta_classes)) {
            $data = [
                'all_classes' => $meta_classes,
                '_source'     => 'meta',
            ];
        } else {
            // Si pas de meta, calculer maintenant
            $html = up_tools_get_full_page_html($page_id);
            $classes = up_tools_get_custom_classes_from_html($html);
            
            $data = [
                'all_classes' => $classes,
                '_source' => 'computed',
                '_html_length' => strlen($html),
                '_html_preview' => substr(strip_tags($html), 0, 200) . '...',
            ];
        }

        ob_start();
        echo '<pre>';
        var_dump([
            'page_id'     => $page_id,
            'page_url'    => get_permalink($page_id),
            'all_classes' => $data['all_classes'],
            'count'       => count($data['all_classes']),
            '_source'     => $data['_source'] ?? 'unknown',
            '_html_length' => $data['_html_length'] ?? 'N/A',
            '_html_preview' => $data['_html_preview'] ?? 'N/A',
        ]);
        echo '</pre>';
        return ob_get_clean();
    }
    add_shortcode('up_classes_dump', 'up_tools_shortcode_classes_dump');
}

/**
 * 3. HOOK SAVE_POST avec action différée
 * Planifie l'extraction des classes pour éviter les boucles
 */
if (!function_exists('up_tools_schedule_page_class_update')) {
    function up_tools_schedule_page_class_update($post_id, $post, $update)
    {
        if ($post->post_type !== 'page') return;
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) return;
        if (!current_user_can('edit_page', $post_id)) return;
        if ($post->post_status !== 'publish') return;

        // Vérifier si on est déjà en train de faire l'extraction
        $lock_key = 'up_extracting_classes_' . $post_id;
        if (get_transient($lock_key)) {
            return; // Déjà en cours
        }

        // Planifier l'action avec un délai de 5 secondes
        if (!wp_next_scheduled('up_tools_extract_page_classes', [$post_id])) {
            wp_schedule_single_event(time() + 5, 'up_tools_extract_page_classes', [$post_id]);
        }
    }
    add_action('save_post', 'up_tools_schedule_page_class_update', 20, 3);
}

/**
 * Action planifiée pour extraire les classes
 */
if (!function_exists('up_tools_do_extract_page_classes')) {
    function up_tools_do_extract_page_classes($post_id)
    {
        // Vérifier le lock
        $lock_key = 'up_extracting_classes_' . $post_id;
        if (get_transient($lock_key)) {
            error_log("up_tools: Extraction déjà en cours pour page {$post_id}");
            return;
        }

        // Poser un lock de 2 minutes
        set_transient($lock_key, true, 120);

        try {
            // Extraire les classes
            $html = up_tools_get_full_page_html((int)$post_id);
            $classes = up_tools_get_custom_classes_from_html($html);
            
            // Sauvegarder en meta
            update_post_meta($post_id, '_post_class', $classes);
            
            // Log pour debug
            error_log(sprintf(
                "up_tools: Page %d - %d classes extraites, HTML length: %d",
                $post_id,
                count($classes),
                strlen($html)
            ));
        } finally {
            // Libérer le lock
            delete_transient($lock_key);
        }
    }
    add_action('up_tools_extract_page_classes', 'up_tools_do_extract_page_classes');
}

/**
 * Empêcher l'extraction pendant les requêtes d'extraction
 */
if (!function_exists('up_tools_prevent_extraction_loop')) {
    function up_tools_prevent_extraction_loop() {
        if (isset($_GET['up_class_extraction'])) {
            // Désactiver tous les hooks qui pourraient causer des problèmes
            remove_all_actions('save_post');
            remove_all_actions('wp_insert_post');
        }
    }
    add_action('init', 'up_tools_prevent_extraction_loop', 1);
}

/**
 * 4. Fonction manuelle pour forcer l'extraction
 * Usage: up_tools_manual_extract(123);
 */
if (!function_exists('up_tools_manual_extract')) {
    function up_tools_manual_extract($page_id) {
        $page_id = (int)$page_id;
        
        // Nettoyer les locks existants
        delete_transient('up_extracting_classes_' . $page_id);
        
        // Extraire
        $html = up_tools_get_full_page_html($page_id);
        $classes = up_tools_get_custom_classes_from_html($html);
        
        // Sauvegarder
        update_post_meta($page_id, '_post_class', $classes);
        
        echo "Page {$page_id}: " . count($classes) . " classes extraites\n";
        echo "HTML length: " . strlen($html) . "\n";
        echo "Classes:\n";
        print_r($classes);
        
        return $classes;
    }
}