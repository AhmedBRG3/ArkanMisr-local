<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$class = !empty( $atts['class'] ) ? $atts['class'] : '';

?>
<div class="icon-inline <?php echo esc_html( $class ) ?>">
    <?php if ( $atts['icon'] ): ?>
        <div class="icon-styled icon-top <?php echo esc_attr( $atts['icon_class'] ); ?>">
            <i class="<?php echo esc_attr( $atts['icon'] . ' ' . $atts['icon_style'] ); ?>"></i>
        </div>
    <?php endif; //icon
    ?>
    <p>
        <?php if ( ! empty ( $atts['title'] ) ) : ?>
        <strong class="color-darkgrey">
            <?php echo wp_kses_post( $atts['title'] ); ?>
        </strong>
        <?php endif; ?>
        <?php echo wp_kses_post( $atts['text'] ); ?>
    </p>
</div>
