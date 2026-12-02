<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Single service loop item layout
 * also using as a default service view in a shortcode
 */

$ext_services_settings = fw()->extensions->get( 'services' )->get_settings();
$taxonomy_name = $ext_services_settings['taxonomy_name'];

$icon_array = fw_ext_services_get_icon_array();

?>

<div class="icon-box service-single with-icon layout2  ">
	<a class="link-icon" href="<?php the_permalink(); ?>">
		<div class="icon-styled  fs-50">
			<?php echo wp_kses_post( $icon_array['icon_html']); ?>
		</div>
	</a>

		<h5>
			<a href="<?php the_permalink(); ?>">
			<?php the_title(); ?>
			</a>
		</h5>


	<?php
	if( function_exists( 'oktan_the_excerpt' ) ) {
		oktan_the_excerpt( array(
			'length' => 6,
			'before' => '<p>',
			'after'  => '</p>',
			'more'  => '.',
		) );
	} else {
		the_excerpt();
	}
	?>
	<a class="btn btn-outline-darkgrey" href="<?php the_permalink(); ?>">
		<i class="fa fa-chevron-right"></i>
	</a>
</div>



