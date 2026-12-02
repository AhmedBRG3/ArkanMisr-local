<?php if ( ! defined( 'ABSPATH' ) ) {
	die( 'Direct access forbidden.' );
}
/**
 *  Portfolio - regular item layout
 */
?>


<div class="vertical-item content-absolute text-center ds">
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="item-media">
			<?php
			$full_image_src = wp_get_attachment_url( get_post_thumbnail_id( get_the_ID() ) );
			the_post_thumbnail('oktan-gallery-3');
			?>
            <div class="media-links">
                <div class="links-wrap">
                    <a class="link-zoom photoswipe-link"
                       href="<?php echo esc_attr( $full_image_src ); ?>"></a>
                    <a class="link-anchor" href="<?php the_permalink(); ?>"></a>
                </div>
            </div>
        </div>
	<?php endif; //has_post_thumbnail ?>
</div>