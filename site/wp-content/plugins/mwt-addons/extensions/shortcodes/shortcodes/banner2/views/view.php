<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * @var array $atts
 */

$icon_array = oktan_get_unyson_icon_type_v2_array( $atts, 'icon' );
$icon_styled_class = oktan_get_unyson_icon_styled_class( $atts );
$title = $atts['title'];
$content = $atts['content'];
$link = $atts['link'];
$show_button = ( ! empty( $link ) && ! empty( $atts['button']['show_button'] ) && ! empty( $atts['button']['button']['label'] ) ) ? true : false;
$button = $atts['button']['button'];
?>

<div class="theme-banner2 s-overlay <?php echo esc_attr( $atts['custom_class'] ); ?>"
    <?php echo ( !empty( $atts['background_image'] ) ) ? 'style="background-image:url('. esc_attr( $atts['background_image']['url'] ) . ')"' : ''; ?>
>
    <div class="icon-box <?php echo esc_attr( trim(  $atts['text_align'] . ' ' . $atts['class'] ) ); ?>">
        <?php if( $link ) : ?>
            <a href="<?php echo esc_url( $link ); ?>">
        <?php endif; ?>
        <div class="icon-styled <?php echo esc_attr( $icon_styled_class ); ?>">
            <?php echo wp_kses_post( $icon_array['icon_html'] ); ?>
        </div>
        <?php if( $link ) : ?>
            </a>
        <?php endif; ?>
        <?php if( $title ) : ?>
            <h6 class="<?php echo esc_attr( $atts['title_text_weight'] );?>">
                <?php if( $link ) : ?>
                    <a href="<?php echo esc_url( $link ); ?>">
                <?php endif; ?>
                <?php echo wp_kses_post( $atts['title'] ); ?>
                <?php if( $link ) : ?>
                    </a>
                <?php endif; ?>
            </h6>
        <?php endif; ?>
        <?php if( $content ) : ?>
            <p class="<?php echo esc_attr($atts['content_text_size']);?>"><?php echo wp_kses_post( $atts['content'] ); ?></p>
        <?php endif; ?>
        <?php if ( $show_button ) : ?>
            <a href="<?php echo esc_url( $link ); ?>"
               class="<?php echo esc_attr( $button['color'] . ' ' . $button['size'] ); ?>"><?php echo esc_html( $button['label'] ); ?></a>
        <?php endif; ?>
    </div><!-- .icon-box -->
</div>