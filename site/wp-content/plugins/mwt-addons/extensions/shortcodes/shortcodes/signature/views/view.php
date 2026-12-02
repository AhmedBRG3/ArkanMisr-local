<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$with_position = ! empty( $atts['position_author'] ) ? 'with-position' : '';

$class = ! empty( $atts['class'] ) ? $atts['class'] : '';

switch ( $atts['layout'] ) :
    case '2' :
?>

    <div class="signature2 <?php echo esc_html( $with_position . ' ' . $class ) ?>">
        <?php if ( ! empty( $atts['image_signature']['url'] ) ) : ?>
            <div class="signature-image">
                <img src="<?php echo esc_url( $atts['image_signature']['url'] ); ?>"
                         alt="<?php echo esc_attr( $atts['image_signature']['url'] ); ?>">
            </div>
        <?php endif; ?>
        <div class="author-content">
            <div class="author-image">
                <?php if ( ! empty( $atts['image_author']['url'] ) ) : ?>
                    <img src="<?php echo esc_url( $atts['image_author']['url'] ); ?>"
                         alt="<?php echo esc_attr( $atts['image_author']['url'] ); ?>">
                <?php endif; ?>
            </div>
            <div class="author-info">
                <?php if ( ! empty( $atts['name_author'] ) ) : ?>
                    <span class="name-author"><?php echo wp_kses_post( $atts['name_author'] ) ?></span>
                <?php endif;
                if ( ! empty( $atts['position_author'] ) ) : ?>
                    <span class="position-author"><?php echo wp_kses_post( $atts['position_author'] ) ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php
	break;
    default:
?>
    <div class="signature <?php echo esc_html( $with_position . ' ' . $class ) ?>">
        <?php if ( ! empty( $atts['image_author']['url'] ) ) : ?>
            <div class="signature-image">
                <img src="<?php echo esc_url( $atts['image_author']['url'] ); ?>"
                     alt="<?php echo esc_attr( $atts['image_author']['url'] ); ?>">
            </div>
        <?php endif; ?>
        <div class="signature-content">
            <?php if ( ! empty( $atts['name_author'] ) ) : ?>
                <span class="name-author"><?php echo wp_kses_post( $atts['name_author'] ) ?></span>
            <?php endif;
            if ( ! empty( $atts['position_author'] ) ) : ?>
                <span class="position-author"><?php echo wp_kses_post( $atts['position_author'] ) ?></span>
			<?php endif;
			if ( ! empty( $atts['image_signature']['url'] ) ) : ?>
                <img src="<?php echo esc_url( $atts['image_signature']['url'] ); ?>"
                     alt="<?php echo esc_attr( $atts['image_signature']['url'] ); ?>">
			<?php endif; ?>
        </div>
    </div>

<?php endswitch; ?>
