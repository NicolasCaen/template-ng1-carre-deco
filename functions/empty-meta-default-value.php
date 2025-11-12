<?php

add_filter( 'get_post_metadata', function( $value, $object_id, $meta_key, $single ) {

	// Tableau des metas avec leurs valeurs par défaut
	$defaults = [
		'titre_2'         => "Imaginez. Visualisez. Réalisez...",
		'descriptif_2'      => "Parcourez nos inspirations et laissez-vous guider à travers une multitude d’intérieurs où nos carrelages prennent vie. Découvrez comment chaque modèle s’intègre harmonieusement dans des styles très différents. Que vous recherchiez une ambiance minimaliste, industrielle, naturelle ou audacieuse, nos visuels en situation vous aideront à imaginer le rendu chez vous."
	];

	// Si la meta n'est pas concernée → on sort
	if ( ! array_key_exists( $meta_key, $defaults ) ) {
		return $value;
	}

	// Si une valeur existe déjà (même vide string “0”), on la garde
	if ( $value !== null ) {
		return $value;
	}

	// Retourne la valeur par défaut selon le type (simple ou multiple)
	return $single ? $defaults[ $meta_key ] : [ $defaults[ $meta_key ] ];

}, 10, 4 );
