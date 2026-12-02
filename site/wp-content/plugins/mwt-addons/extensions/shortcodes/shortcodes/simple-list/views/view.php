<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$list_type = !empty($atts['simple_list_type']) ? $atts['simple_list_type'] : 'list2';
$title = !empty($atts['title']) ? $atts['title'] : '';
$custom_class = !empty($atts['custom_class']) ? $atts['custom_class'] : '';

?>

<?php if ( ! empty( $atts['simple_list'] ) ) : ?>
    <div class="simple-list <?php echo esc_attr( $custom_class ); ?>">
        <?php if ( $title ): ?>
            <h6 class="list-title">
                <?php echo wp_kses_post( $title ); ?>
            </h6>
        <?php endif; ?>
        <ul class="<?php echo esc_attr( $list_type ); ?>">
            <?php foreach ( $atts['simple_list'] as $item ): ?>
                <li class="list-item">
                    <?php if ( ! empty( $item['item_link'] ) ) : ?>
                    <a href="<?php echo esc_url( $item['item_link'] ); ?>">
                    <?php endif; ?>
                    <?php if ( $item['list_item'] ): ?>
	                    <span><?php echo wp_kses_post( $item['list_item'] ); ?></span>
                    <?php endif; ?>
                    <?php if ( ! empty( $item['item_link'] ) ) : ?>
                        </a>
	            <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>