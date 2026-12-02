<?php
if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
$wide_button = ( ! empty( $atts['wide_button'] ) ? 'wide_button' : '' );
$button_rounded = ( ! empty( $atts['button_rounded'] ) ? $atts['button_rounded'] : '' )
?>
<a href="<?php echo esc_attr( $atts['link'] ) ?>"
	target="<?php echo esc_attr( $atts['target'] ) ?>"
	class="<?php echo esc_attr( $atts['color'] . ' ' . $wide_button .' '. $atts['size'].' '. $button_rounded ); ?>">
	<span><?php echo esc_html( $atts['label'] ); ?></span>
</a>
