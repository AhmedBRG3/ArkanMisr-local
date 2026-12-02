<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * @var $atts
 */


$custom_class = ! empty( $atts['custom_class'] ) ? $atts['custom_class'] : '';
?>

<?php if ( ! empty( $atts['heading_text'] ) ) : ?>
	<h6 class="fw-section-title <?php echo esc_attr( $custom_class  . ' ' . $atts['heading_text_color'] . ' ' . $atts['heading_font_size'] . ' ' . $atts['heading_position'] ); ?>">
		<?php echo wp_kses_post( $atts['heading_text'] ) ?>
	</h6>
<?php endif; ?>
