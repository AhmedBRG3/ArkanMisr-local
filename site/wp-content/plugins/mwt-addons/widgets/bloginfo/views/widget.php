<?php if ( ! defined( 'ABSPATH' ) ) {
	die();
}
if ( ! defined( 'FW' ) ) {
	return;
}
/**
 * @var string $before_widget
 * @var string $after_widget
 * @var array $params
 */

//unyson theme shortcodes
$shortcodes_extension = fw()->extensions->get( 'shortcodes' );
$social_icons  = array();
$icons_list  = array();
if ( ! empty( $shortcodes_extension ) ) {
	$shortcode_icons_social = $shortcodes_extension->get_shortcode( 'icons_social' );
	$shortcode_icons_list = $shortcodes_extension->get_shortcode( 'icons_list' );
	
}

$unique_id = uniqid();

$logo = '';
if ( function_exists( 'oktan_get_options' ) ) {
	$options = oktan_get_options();
	$logo = $options['logo_size'];
}

echo wp_kses_post( $before_widget );

if ( ! empty ( $params[ 'title' ] ) ) :
	echo wp_kses_post( $before_title . $params[ 'title' ] . $after_title );
endif; //title

?>
<?php
if ( ! empty( $params['image'] ) ) : ?>
    <a class="blog-info-logo logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"
       target="_blank">
	<img class="<?php echo esc_attr( $logo ) ?>"  src="<?php echo esc_url( $params['image']['url'] ); ?>"
         alt="<?php esc_attr_e( 'Logo', 'mwt' ); ?>">
	<span class="d-flex flex-column">
		<?php if ( ! empty( $params['logo_text'] ) ) : ?>
            <span class="logo-text">
				<?php echo esc_html( $params['logo_text'] ); ?>
			</span>
		<?php endif; //logo_text	?>
		<?php if ( ! empty( $params['logo_subtext'] ) ) : ?>
            <span class="logo-subtext">
				<?php echo esc_html( $params['logo_subtext'] ); ?>
			</span>
		<?php endif; //logo_text	?>

	</span>
</a>
<?php endif; //image

if ( ! empty ( $params[ 'description' ] ) ) : ?>
    <p >
	<?php echo wp_kses_post( $params[ 'description' ] ); ?>
</p>
<?php endif;// description
if ( ! empty( $params[ 'icons' ] ) && ( ! empty ( $shortcode_icons_list ) ) ) :
	echo wp_kses_post( $shortcode_icons_list->render( array( 'icons' => $params[ 'icons' ] ) ) );
endif; //icons list
if ( ! empty( $params[ 'social_icons' ] ) && ( ! empty ( $shortcode_icons_social ) ) ) :
	//get icons-social shortcode to render icons in widget
	echo wp_kses_post( $shortcode_icons_social->render( array ( 'social_icons' => $params[ 'social_icons' ] ) ) );
endif; //social icons

echo wp_kses_post( $after_widget );