<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Single service loop item layout
 * also using as a default service view in a shortcode
 */

$ext_services_settings = fw() -> extensions -> get( 'services' ) -> get_settings();
$taxonomy_name         = $ext_services_settings['taxonomy_name'];
$pID                   = get_the_ID();

?>

<div class=" service-item vertical-item">
	<?php if ( has_post_thumbnail() ) : ?>
        <div class="item-media rounded">
            <?php
            if ( $count === 3 ) { ?>
                <div class="cover-image">
                      <?php the_post_thumbnail( '' ); ?>
                    <div class="media-links">
                        <a class="abs-link" href="<?php the_permalink(); ?>"></a>
                    </div>
                </div>
            <?php
            } else {
	            the_post_thumbnail( array( 470, 400, true) );
            }
            ?>
            <div class="media-links">
				<a class="abs-link" href="<?php the_permalink(); ?>"></a>
			</div>
		</div>
	<?php endif; //has_post_thumbnail ?>
    <div class="item-content rounded box-shadow2 ls">
		<h6 class="service-title mb-20 mb-lg-30">
			<a href="<?php the_permalink(); ?>">
				<?php the_title(); ?>
			</a>
		</h6>
	</div>
</div>
