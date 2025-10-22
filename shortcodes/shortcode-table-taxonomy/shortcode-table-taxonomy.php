<?php
/**
 * Shortcode: affiche un tableau listant les termes d'un post pour des taxonomies données.
 * Utilisation : [ng1_taxonomy_table taxonomies="couleurs:Couleurs,effets:Effets" class="custom"].
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'ng1_taxonomy_table', 'ng1_taxonomy_table_shortcode' );

/**
 * Rend un tableau des taxonomies sélectionnées pour le post courant.
 *
 * @param array $atts
 *
 * @return string
 */
function ng1_taxonomy_table_shortcode( $atts ) {
    ng1_enqueue_shortcode_assets('shortcode-table-taxonomy');
	if ( ! is_singular() ) {
		return '';
	}

	$post_id = get_the_ID();
	if ( ! $post_id ) {
		return '';
	}

	$atts = shortcode_atts(
		array(
			'taxonomies' => '',
			'class'      => 'ng1-taxonomy-table',
		),
		$atts,
		'ng1_taxonomy_table'
	);

	$columns = ng1_parse_taxonomy_attributes( $atts['taxonomies'], get_post_type( $post_id ) );

	if ( empty( $columns ) ) {
		return '';
	}

	$class_tokens = preg_split( '/\s+/', $atts['class'] );
	$class_tokens = array_filter( array_map( 'sanitize_html_class', (array) $class_tokens ) );
	$table_class  = $class_tokens ? implode( ' ', $class_tokens ) : 'ng1-taxonomy-table';

	ob_start();
	?>
	<div class="table-taxonomy <?php echo esc_attr( $table_class ); ?>">
		<table class="table-taxonomy__table">
			<thead class="table-taxonomy__header">
				<tr class="table-taxonomy__titles">
<?php foreach ( $columns as $column ) : ?>
					<th class="table-taxonomy__title"><?php echo esc_html( $column['label'] ); ?></th>
<?php endforeach; ?>
				</tr>
			</thead>
			<tbody class="table-taxonomy__body">
<?php
// Récupérer tous les termes pour chaque taxonomie
$all_terms = array();
foreach ( $columns as $column ) {
	$terms = get_the_terms( $post_id, $column['taxonomy'] );
	if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
		$all_terms[$column['taxonomy']] = array_map( function( $term ) {
			return esc_html( $term->name );
		}, $terms );
	} else {
		$all_terms[$column['taxonomy']] = array();
	}
}

// Trouver le nombre maximum de termes
$max_terms = 0;
foreach ( $all_terms as $terms ) {
	$max_terms = max( $max_terms, count( $terms ) );
}

// Créer les lignes
for ( $i = 0; $i < $max_terms; $i++ ) :
?>
				<tr class="table-taxonomy__row">
<?php foreach ( $columns as $column ) : ?>
<?php
	$terms = $all_terms[$column['taxonomy']];
	$term_value = isset( $terms[$i] ) ? $terms[$i] : '';
?>
					<td class="table-taxonomy__term"><?php echo $term_value; ?></td>
<?php endforeach; ?>
				</tr>
<?php endfor; ?>
			</tbody>
		</table>
	</div>
	<?php

	return trim( ob_get_clean() );
}

/**
 * Analyse la chaîne des taxonomies transmises au shortcode.
 *
 * @param string $raw_taxonomies Format "taxonomie:Label,taxonomie2:Label2".
 * @param string $post_type      Post type courant.
 *
 * @return array[]
 */
function ng1_parse_taxonomy_attributes( $raw_taxonomies, $post_type ) {
	$result = array();

	if ( '' === trim( $raw_taxonomies ) ) {
		return $result;
	}

	$available = get_object_taxonomies( $post_type );

	foreach ( explode( ',', $raw_taxonomies ) as $item ) {
		$item = trim( $item );

		if ( '' === $item ) {
			continue;
		}

		$parts = array_map( 'trim', explode( ':', $item, 2 ) );

		$taxonomy = $parts[0];

		if ( ! in_array( $taxonomy, $available, true ) ) {
			continue;
		}

		$label = isset( $parts[1] ) && '' !== $parts[1]
			? $parts[1]
			: ng1_get_taxonomy_label( $taxonomy );

		$result[] = array(
			'taxonomy' => $taxonomy,
			'label'    => $label,
		);
	}

	return $result;
}

/**
 * Retourne le label humain d'une taxonomie.
 *
 * @param string $taxonomy
 *
 * @return string
 */
function ng1_get_taxonomy_label( $taxonomy ) {
	$taxonomy_object = get_taxonomy( $taxonomy );

	if ( $taxonomy_object && isset( $taxonomy_object->labels->singular_name ) ) {
		return $taxonomy_object->labels->singular_name;
	}

	return ucfirst( str_replace( array( '-', '_' ), ' ', $taxonomy ) );
}

/**
 * Génère le contenu d'une cellule du tableau pour une taxonomie donnée.
 *
 * @param int    $post_id
 * @param string $taxonomy
 *
 * @return string
 */
function ng1_render_taxonomy_terms_cell( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return '&mdash;';
	}

	$names = array_map(
		static function ( $term ) {
			return esc_html( $term->name );
		},
		$terms
	);

	return implode( '<br />', $names );
}