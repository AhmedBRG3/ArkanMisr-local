<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Shortcode Posts - extended item layout
 */

$terms          = get_the_terms( get_the_ID(), 'category' );
$filter_classes = '';
if ( ! empty( $terms ) ) :
	foreach ( $terms as $term ) {
		$filter_classes .= ' filter-' . $term -> slug;
	}
endif;
while ( $posts -> have_posts() ) : $posts -> the_post();
	$icon_array = fw_ext_services_get_icon_array();
	?>
    <article <?php post_class( "vertical-item fw-service " . $filter_classes ); ?>>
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
    </article><!-- eof vertical-item -->
<?php endwhile;