<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Single service loop item layout
 * also using as a default service view in a shortcode
 */

$ext_team_settings = fw()->extensions->get( 'team' )->get_settings();
$taxonomy_name = $ext_team_settings['taxonomy_name'];

$pID = get_the_ID();
$atts = fw_get_db_post_option($pID);
?>
<div class="vertical-item text-center">
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="item-media">
            <?php
            $full_image_src = wp_get_attachment_url( get_post_thumbnail_id( $pID ) );
            the_post_thumbnail('oktan-small-width');
            ?>
            <div class="media-links">
                <a class="abs-link" href="<?php the_permalink(); ?>"></a>
            </div>
	        <?php if ( ! empty( $atts['social_icons'] ) ) : ?>
                <span class="social-icons">
                    <span class="social-toggle fa"><i class="fa fa-phone color-bg-icon rounded-icon bg-maincolor"></i></span>
                    <?php
                    if ( is_array( $atts['social_icons'] ) ) {
                        foreach ($atts['social_icons'] as $icon) :
                            ?>
                            <a href="<?php echo esc_url($icon['icon_url']) ?>"
                               class="<?php echo esc_attr($icon['icon']); ?> <?php echo esc_attr($icon['icon_class']); ?>"></a>
                        <?php
                        endforeach;
                    }
                    ?>
                </span>
	        <?php endif; //social icons ?>
        </div>
    <?php endif; //has_post_thumbnail ?>
    <div class="item-content">
        <h6>
            
            <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </h6>
        <?php if ( ! empty( $atts['position'] ) ) : ?>
            <p class="small-text"><?php echo wp_kses_post( $atts['position'] ); ?></p>
        <?php endif; //position ?>
    </div>
</div>



