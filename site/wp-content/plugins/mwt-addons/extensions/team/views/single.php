<?php if (!defined('FW')) {
    die('Forbidden');
}
/**
 * The template for displaying single service
 *
 */

get_header();
$pID = get_the_ID();

//no columns on single service page
$column_classes = fw_ext_extension_get_columns_classes(true);

//getting taxonomy name
$ext_team_settings = fw()->extensions->get('team')->get_settings();
$taxonomy_name = $ext_team_settings['taxonomy_name'];

$atts = fw_get_db_post_option(get_the_ID());

$shortcodes_extension = fw()->extensions->get('shortcodes');

$unique_id = uniqid();


?>
<?php
// Start the Loop.
while (have_posts()) : the_post(); ?>

    <section class="ls s-py-xl-160 s-py-lg-130 s-py-md-90 s-py-60">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <article id="post-<?php the_ID(); ?>">
                        <div class="side-item">
                            <div class="item-media rounded">
                                <img src="<?php echo esc_url($atts['image']['url']); ?>"
                                     alt="<?php echo esc_attr($atts['position']); ?>">
                            </div>
                            <div class="item-content">
                                <?php the_title('<h2>', '</h2>'); ?>
                                <p class="small-text color-main">
                                    <?php echo esc_attr($atts['position']); ?>
                                </p>
                                <div class="divider-30"></div>
                                <?php echo wp_kses_post($atts['bio']); ?>
                                <div class="divider-30"></div>
                                <?php
                                if (!empty($shortcodes_extension)) {
                                    echo fw_ext('shortcodes')->get_shortcode('icons_social')->render(array('social_icons' => $atts['social_icons']));
                                }
                                $term = get_term_by('slug', 'team', 'fw-team-category');
                                ?>
                                <div class="divider-30"></div>
                                <p>
                                    <?php if ( ! empty( json_decode( $atts['form']['json'] )[1] ) ) {
                                        if ( ! empty( $atts['submit_label'] ) ) : ?>
                                            <a href="#"
                                               class="<?php echo esc_html( $atts['submit_color'] . ' ' . $atts['submit_size'] ); ?> team-form-btn"
                                               data-toggle="modal" data-target="#teamForm"
                                            >
                                                <?php echo esc_html( $atts['submit_label'] ); ?>
                                            </a>
                                        <?php endif;
                                    }
                                    if ( ! empty( $atts['text_separator'] ) ) : ?>
                                        <span class="text-divider"><?php echo esc_html( $atts['text_separator'] ); ?></span>
                                    <?php endif;
	                                if ( ! empty( $atts['second_button_label'] ) && ! empty( $atts['second_button_link'] ) ) : ?>
                                        <a href="<?php echo esc_html( $atts['second_button_link'] ); ?>" class="btn btn-with-border">
                                            <?php echo esc_html( $atts['second_button_label'] ); ?>
                                        </a>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
	                    <?php if ( ! empty( json_decode( $atts['form']['json'] )[1] ) ) : ?>
                            <div class="modal fade " id="teamForm" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-body p-0">
                                            <?php echo fw_ext('shortcodes')->get_shortcode('contact_form')->render($atts); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </article><!-- #post-## -->
                </div>
            </div>
        </div>
    </section>
    <?php the_content() ?>


<?php endwhile; ?>
<?php if ($column_classes['sidebar_class']): ?>
    <!-- main aside sidebar -->
    <aside class="<?php echo esc_attr($column_classes['sidebar_class']); ?>">
        <?php get_sidebar(); ?>
    </aside>
    <!-- eof main aside sidebar -->
<?php
endif;
get_footer();