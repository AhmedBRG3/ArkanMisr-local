<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * @var array $atts
 */

//Front Image
$image  = ! empty( $atts['image']['url'] ) ? $atts['image']['url'] : '';
$width  = ( is_numeric( $atts['width'] ) && ( $atts['width'] > 0 ) ) ? $atts['width'] : '';
$height = ( is_numeric( $atts['height'] ) && ( $atts['height'] > 0 ) ) ? $atts['height'] : '';

if ( ! empty( $image ) ) {
	if ( ! empty( $width ) && ! empty( $height ) ) {
		$image = fw_resize( $atts['image']['attachment_id'], $width, $height, true );
	} else {
		$image = $atts['image']['url'];
	}
	
	$alt = get_post_meta( $atts['image']['attachment_id'], '_wp_attachment_image_alt', true );
	
	$img_attributes = array(
		'src'   => $image,
		'alt'   => $alt ? $alt : $image,
		'class' => 'image-front'
	);
}
if ( ! empty( $width ) ) {
	$img_attributes['width'] = $width;
}

if ( ! empty( $height ) ) {
	$img_attributes['height'] = $height;
}

//Back Image
$image2  = ! empty( $atts['image2']['url'] ) ? $atts['image2']['url'] : '';
$width2  = ( is_numeric( $atts['width2'] ) && ( $atts['width2'] > 0 ) ) ? $atts['width2'] : '';
$height2 = ( is_numeric( $atts['height2'] ) && ( $atts['height2'] > 0 ) ) ? $atts['height2'] : '';

if ( ! empty( $image2 ) ) {
	if ( ! empty( $width2 ) && ! empty( $height2 ) ) {
		$image2 = fw_resize( $atts['image2']['attachment_id'], $width2, $height2, true );
	} else {
		$image2 = $atts['image2']['url'];
	}
	
	$alt2 = get_post_meta( $atts['image2']['attachment_id'], '_wp_attachment_image_alt', true );
	
	$img_attributes2 = array(
		'src'   => $image2,
		'alt'   => $alt2 ? $alt2 : $image2,
		'class' => 'image-back'
	);
}

if ( ! empty( $width2 ) ) {
	$img_attributes['width2'] = $width2;
}

if ( ! empty( $height2 ) ) {
	$img_attributes['height2'] = $height2;
}

$layout = ! empty( $image2 ) ? 'img-left' : '';

?>

<div class="parallax-scene <?php echo esc_html( $atts['class'] ) ?>">
    <?php if ( ! empty( $atts['parallax_layers'] ) ) : ?>
        <div class="scene parallax-layers">
            <?php foreach ( $atts['parallax_layers'] as $layer ) :
	            $depth = ! empty( $layer['depth_layer'] ) ? $layer['depth_layer'] : 1;
                $layer_positon = 'scene-' . $layer['position_layerX'] . '-' . $layer['position_layerY'];
	            if ( ! empty( $layer['parallax_layer'] ) ) : ?>
                    <img class="parallax-layer <?php echo esc_html( $layer_positon . ' ' . $layer['class_layer'] ) ?>"
                         src="<?php echo esc_url( $layer['parallax_layer']['url'] ) ?>"
                         alt="<?php echo esc_url( $layer['parallax_layer']['url'] ) ?>"
                         data-depth="<?php echo esc_attr( $depth ) ?>">
	            <?php endif;
            endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="images-wrap-item <?php echo esc_html( $layout ) ?> ">
        <?php if ( ! empty( $image ) ) :
	        echo fw_html_tag( 'img', $img_attributes );
        endif; ?>
        <?php if ( ! empty( $image2 ) ) :
	        echo fw_html_tag( 'img', $img_attributes2 );
        endif; ?>
    </div>
</div>
