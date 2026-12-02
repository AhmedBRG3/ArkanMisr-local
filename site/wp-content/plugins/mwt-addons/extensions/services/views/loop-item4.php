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

<div class=" service-item vertical-item">
	<?php if ( get_the_post_thumbnail() ) : ?>
        <div class="item-media">
                <?php echo get_the_post_thumbnail( '', '' ); ?>
            <div class="media-links">
                    <a class="abs-link" href="<?php the_permalink(); ?>"></a>
                </div>
            </div>
	<?php endif; //eof thumbnail check ?>
    <div class="item-content">
        <div class="media text-center text-sm-left">
            <div class="icon-styled fs-40 color-main">
                <?php if ( $icon_array['icon_html'] ) {
                    echo wp_kses_post( $icon_array['icon_html'] );
                } ?>
            </div>
            <div class="media-body">
                <h6 class="service-title mb-20 mb-lg-30">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h6>
                <?php the_excerpt(); ?>
            </div>
        </div>
    </div>
</div>
