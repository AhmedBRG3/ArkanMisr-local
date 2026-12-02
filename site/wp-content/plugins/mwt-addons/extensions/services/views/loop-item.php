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

<div class="icon-box service-single with-icon rounded  ls big-padding">
	<a class="link-icon" href="<?php the_permalink(); ?>">
		<div class="icon-styled bg-icon grey-bg color-darkgrey round fs-30">
			<?php echo wp_kses_post( $icon_array['icon_html']); ?>
		</div>
	</a>
	<a href="<?php the_permalink(); ?>">
		<h5 class="">
			<?php the_title(); ?>
		</h5>
	</a>
	<?php
	if( function_exists( 'oktan_the_excerpt' ) ) {
		oktan_the_excerpt( array(
			'length' => 15,
			'before' => '<p>',
			'after'  => '</p>',
			'more'  => '.',
		) );
	} else {
		the_excerpt();
	}
	?>
	<a class="btn btn-outline-maincolor btn-rounded" href="<?php the_permalink(); ?>">
		<?php echo esc_html('read more');?>
	</a>
</div>


