<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * @var int    $form_id
 * @var string $submit_button_text
 * @var array  $extra_data
 */

?>

<div class="wrap-forms">
	<div class="row">
		<div class="col-12 col-sm-12 mb-0 <?php echo esc_attr( $extra_data['submit_button_margin'] ); ?>">
			<button type="submit"
                    class="<?php echo esc_attr( $extra_data['submit_button_color'] . ' ' . $extra_data['submit_button_size'] . ' ' . $extra_data['submit_button_rounded'] ) ?>">
                    <?php echo esc_attr( $submit_button_text ) ?>
            </button>
			<?php if ( $extra_data['reset_button_text'] ) : ?>
                <input class="btn btn-darkgrey big-btn" type="reset"
                       value="<?php echo esc_attr( $extra_data['reset_button_text'] ); ?>"/>
			<?php endif; ?>
		</div>
	</div>
</div>