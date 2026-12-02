<?php if ( ! defined( 'ABSPATH' ) ) {
	die( 'Direct access forbidden.' );
}
/**
 * Widget Portfolio - regular item layout
 */
?>
<div class="vertical-item gallery-item content-absolute text-center cs">
	<div class="item-media">
		<?php
		$full_image_src = wp_get_attachment_url( get_post_thumbnail_id( get_the_ID() ) );
		if ( function_exists( 'oktan_post_thumbnail' ) ) :
			oktan_post_thumbnail('','','','oktan-small-width');
		else :
			the_post_thumbnail();
		endif;
		?>
		<div class="media-links">
			<div class="links-wrap">
				<a class="link-zoom photoswipe-link"
				   data-gal="prettyPhoto[gal-<?php echo esc_attr( $unique_id ); ?>]"
				   href="<?php echo esc_attr( $full_image_src ); ?>"></a>
				<a class="link-anchor" href="<?php the_permalink(); ?>"></a>
			</div>
		</div>
	</div>
</div>