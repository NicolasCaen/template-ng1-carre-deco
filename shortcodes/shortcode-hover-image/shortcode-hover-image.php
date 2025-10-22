<?php
/* ----------------------------------------------------------
 *  Shortcode : [hover_image src="imageA.jpg" hover="imageB.jpg" alt="Texte alternatif" class="mon-bloc"]
 * ---------------------------------------------------------- */
add_shortcode( 'hover_image', 'sc_hover_image' );
function sc_hover_image( $atts ) {
    ng1_enqueue_shortcode_assets('shortcode-hover-image');

    // Valeurs par défaut
    $atts = shortcode_atts( [
        'src'   => '',      // image de départ
        'hover' => '',      // image au survol
        'alt'   => '',
        'link'  => '',
        'class' => '',      // classe CSS supplémentaire (optionnel)
        'width' => '',      // largeur fixe (optionnel)
        'height'=> ''       // hauteur fixe (optionnel)
        
    ], $atts, 'hover_image' );
$link=home_url();
    // Identifiant unique pour ce bloc (plusieurs shortcodes possibles dans la même page)
    $uid = 'hi_' . uniqid();

    // Construction des styles inline
    $style  = 'position:relative;display:inline-block;line-height:0;';
    $style .= ( $atts['width']  ? 'width:' . esc_attr( $atts['width'] ) . ';' : '' );
    $style .= ( $atts['height'] ? 'height:' . esc_attr( $atts['height'] ) . ';' : '' );

    // Rendu HTML
    ob_start(); ?>
 <a href="<?php echo esc_url( $link ); ?>" class="hover-image__link <?php echo esc_attr( $atts['class'] ); ?>">
    <figure class="hover-image__wrapper <?php echo esc_attr( $atts['class'] ); ?>" style="<?php echo esc_attr( $style ); ?>">
        <img class="hover-image__img1"
             src="<?php echo esc_url( $atts['src'] ); ?>"
             alt="<?php echo esc_attr( $atts['alt'] ); ?>"><img class="hover-image__img2"
             src="<?php echo esc_url( $atts['hover'] ); ?>"
             alt="<?php echo esc_attr( $atts['alt'] ); ?>">
    </figure>
   
    </a>
    <style>
    <?php
    $base = ".hover-image-wrapper.{$uid}";
    echo "
        {$base} img {
            width: 100%;
            height: auto;
            display: block;
        }
        {$base} .hover-image-top {
            position: absolute;
            top: 0; left: 0;
            opacity: 0;
            transition: opacity .4s ease-in-out;
        }
        {$base}:hover .hover-image-top {
            opacity: 1;
        }
    ";
    ?>
</style>
    <?php
    return ob_get_clean();
}