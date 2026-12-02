<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * @var array $atts
 */

$link          = $atts['banner_link'];
$banner_link   = $link['link']['simple_link'];
$video_link    = $link['video']['video_link'];
$content_class = ! empty( $atts['image'] ) ? 'content-absolute' : '';
$link_class    = $link['links'] === 'link' ? 'banner-with-link' : 'banner-with-video';
global $wp_embed;
$iframe = $wp_embed -> run_shortcode( '[embed]' . trim( $video_link ) . '[/embed]' );
?>

<div class="theme-banner <?php echo esc_attr( $link_class . ' ' . $atts['custom_class'] ); ?>">
    <?php if ( $link['links'] === 'link' && ! empty( $banner_link ) ): ?>
        <a href="<?php echo esc_url( $banner_link ) ?>">
    <?php endif; ?>
    <?php if ( ! empty( $atts['banner_image'] ) ) : ?>
        <div class="image-on-banner <?php echo esc_attr( $atts['banner_image_position'] ); ?>">
            <img src="<?php echo esc_attr( $atts['banner_image']['url'] ); ?>"
                 alt="<?php echo esc_attr( $atts['banner_image']['url'] ); ?>">
        </div>
    <?php endif; ?>
    <?php if ( ! empty( $atts['image'] ) ) : ?>
        <div class="banner-image">
            <img src="<?php echo esc_attr( $atts['image']['url'] ); ?>"
                 alt="<?php echo esc_attr( $atts['image']['url'] ); ?>">
        </div>
    <?php endif; ?>
    <div class="banner-content <?php echo esc_attr( $content_class . ' ' . $atts['banner_text_position'] . ' ' . $atts['banner_text_align'] ); ?>">
       <?php if ( ! empty( $atts['banner_subtitle'] ) ) : ?>
           <p class="banner-subtitle <?php echo esc_attr( $atts['banner_text_color'] ); ?>"><?php echo wp_kses_post( $atts['banner_subtitle'] ) ?></p>
       <?php endif; ?>
		<?php if ( ! empty( $atts['banner_title'] ) ) : ?>
            <h5 class="banner-title <?php echo esc_attr( $atts['banner_text_color'] ); ?>"><?php echo wp_kses_post( $atts['banner_title'] ) ?></h5>
		<?php endif; ?>
	    <?php if ( $link['links'] === 'video' && ! empty( $video_link ) ) : ?>
            <a href="#" data-iframe="<?php echo esc_attr( $iframe ) ?>" class="photoswipe-link video-link">
                <i class="fa fa-play"></i>
            </a>
        <?php endif; ?>
    </div>
    <?php if ( $link['links'] === 'link' && ! empty( $banner_link ) ): ?>
        </a>
    <?php endif; ?>
</div>