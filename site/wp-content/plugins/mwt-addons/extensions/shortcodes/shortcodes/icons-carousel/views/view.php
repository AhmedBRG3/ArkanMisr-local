<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var $atts The shortcode attributes
 */

$items         = $atts['items'];
$loop          = $atts['loop'];
$nav           = $atts['nav'];
$nav_style     = $atts['nav_style'];
$dots          = $atts['dots'];
$center        = $atts['center'];
$autoplay      = $atts['autoplay'];
$responsive_lg = $atts['responsive_lg'];
$responsive_md = $atts['responsive_md'];
$responsive_sm = $atts['responsive_sm'];
$responsive_xs = $atts['responsive_xs'];
$margin        = $atts['margin'];

?>

<?php if ( ! empty( $items ) ) : ?>

    <div class="owl-carousel icons-owl-carousel <?php echo esc_attr( $nav_style ); ?>"
         data-items="<?php echo esc_attr( $responsive_lg ); ?>"
         data-loop="<?php echo esc_attr( $loop ); ?>"
         data-nav="<?php echo esc_attr( $nav ); ?>"
         data-dots="<?php echo esc_attr( $dots ); ?>"
         data-center="<?php echo esc_attr( $center ); ?>"
         data-autoplay="<?php echo esc_attr( $autoplay ); ?>"
         data-responsive-lg="<?php echo esc_attr( $responsive_lg ); ?>"
         data-responsive-md="<?php echo esc_attr( $responsive_md ); ?>"
         data-responsive-sm="<?php echo esc_attr( $responsive_sm ); ?>"
         data-responsive-xs="<?php echo esc_attr( $responsive_xs ); ?>"
         data-margin="<?php echo esc_attr( $margin ); ?>"
    >
        <?php foreach ( $items as $item ) :
	        $link = $item['link'];
	        $icon_array = oktan_get_unyson_icon_type_v2_array( $item, 'icon' );
	        $icon_styled_class = oktan_get_unyson_icon_styled_class( $item );
	        ?>
            <div class="icon-box text-center">
                    <?php if ( $link ) : ?>
                <a href="<?php echo esc_url( $link ); ?>">
                    <?php endif; ?>
                    <div class="icon-styled <?php echo esc_attr( $icon_styled_class ); ?>">
                        <?php echo wp_kses_post( $icon_array['icon_html'] ); ?>
                    </div>
			        <?php if ( $link ) : ?>
                         </a>
	        <?php endif; ?>
		        <?php if ( $item['title'] ) : ?>
                    <h6 class="<?php echo esc_attr( $atts['title_text_weight'] ); ?>">
                            <?php if ( $link ) : ?>
                        <a href="<?php echo esc_url( $link ); ?>">
                            <?php endif; ?>
                            <?php echo wp_kses_post( $item['title'] ); ?>
                            <?php if ( $link ) : ?>
                                </a>
			        <?php endif; ?>
                        </h6>
		        <?php endif; ?>
                </div><!-- .icon-box -->
        <?php endforeach; ?>
    </div>

<?php endif; ?>
