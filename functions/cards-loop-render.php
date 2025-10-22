<?php
/**
 * Remplace {{collection-meta}} par le rendu dynamique
 * uniquement à l'intérieur d'un Query Loop.
 */
function ng1_render_collection_card_placeholder( $block_content, $block ) {

	// on ne touche qu'au bloc pattern qui contient notre placeholder
	if ( strpos( $block_content, '{{collection-meta}}' ) === false ) {
		return $block_content;
	}

	// on doit être dans une vraie boucle
	if ( ! in_the_loop() && ! isset( $GLOBALS['post'] ) ) {
		return $block_content;
	}

	$template_data = ng1_get_collection_card_data();
	$rendered_html = ng1_render_collection_card_template( $template_data );

	return str_replace( '{{collection-meta}}', $rendered_html, $block_content );
}

/**
 * Récupère les données pour le template de la carte de collection
 */
function ng1_get_collection_card_data() {
	$post = $GLOBALS['post'];

	$couleurs = get_the_terms( $post->ID, 'couleurs' );
	$nb_col   = ( ! is_wp_error( $couleurs ) && $couleurs ) ? count( $couleurs ) : 0;

	$tailles = get_the_terms( $post->ID, 'dimensions' );
	$nb_tail = ( ! is_wp_error( $tailles ) && $tailles ) ? count( $tailles ) : 0;

	return [
		'titre' => get_the_title( $post ),
		'couleurs_count' => $nb_col,
		'tailles_count' => $nb_tail,
	];
}

/**
 * Génère le HTML pour la carte de collection à partir des données
 */
function ng1_render_collection_card_template( $data ) {
	ob_start();
	?>
	<div class="collection-meta">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="collection-meta__image">
				<?php echo get_the_post_thumbnail( null, 'medium', array( 'alt' => esc_attr( $data['titre'] ) ) ); ?>
			</div>
		<?php endif; ?>
		<div class="collection-meta__title"><?php echo esc_html( $data['titre'] ); ?></div>
		<div class="collection-meta__btns">
			<?php if ( $data['couleurs_count'] > 0 ) : ?>
				<div class="collection-meta__btn" type="div">
					<span class="collection-meta__btn__label">Couleurs</span>
					<span class="collection-meta__btn__count"><?php echo esc_html( $data['couleurs_count'] ); ?></span>
				</div>
			<?php endif; ?>

			<?php if ( $data['tailles_count'] > 0 ) : ?>
				<div class="collection-meta__btn" type="div">
					<span class="collection-meta__btn__label">Tailles</span>
					<span class="collection-meta__btn__count"><?php echo esc_html( $data['tailles_count'] ); ?></span>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

add_filter( 'render_block', 'ng1_render_collection_card_placeholder', 10, 2 );