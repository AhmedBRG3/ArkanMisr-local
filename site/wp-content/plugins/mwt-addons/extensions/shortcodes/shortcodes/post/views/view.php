<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$button = $atts['button']['button'];
$show_button = ( ! empty( $atts['button']['show_button'] ) ) ? true : false;

$excerpt_length = !empty( $atts['post_hide_excerpt']['excerpt']['excerpt_length'] ) ? $atts['post_hide_excerpt']['excerpt']['excerpt_length'] : 55;

?>

<?php while ( $posts->have_posts() ) : $posts->the_post(); ?>
	<article <?php post_class( "single-post-item vertical-item " ); ?>>
        <?php if ( get_the_post_thumbnail() ) : ?>
            <div class="item-media">
                <?php the_post_thumbnail( 'oktan-blog-width' ); ?>
                <div class="media-links">
                    <a class="abs-link" href="<?php the_permalink(); ?>"></a>
                </div>
            </div>
        <?php endif; //eof thumbnail check ?>
        <div class="item-content p-0">
            <div class="entry-meta">
				<div class="byline">
					<?php
					if ( !$atts['post_hide_categories'] ) {
						if ( function_exists( 'oktan_the_categories' ) ) {
							oktan_the_categories( array(
								'before' => '<span class="fw-post-categories">',
								'after'  => '</span>',
							) );
						} else {
							the_category();
						}
					}
                    if ( !$atts['post_hide_date'] ) {
                        if ( function_exists( 'oktan_the_date' ) ) {
                            oktan_the_date( array(
                                'before' => '<span class="fw-post-date">',
                                'after' => '</span>',
                            ) );
                        } else {
                            the_date();
                        }
                    }
					if ( !$atts['post_hide_author'] ) {
                        if ( function_exists( 'oktan_the_author' ) ) {
                            oktan_the_author( array(
                                'before' => '<span class="fw-post-author">' . esc_html__( 'Post by ', 'oktan' ),
                                'after' => '</span>',
                            ) );
                        } else {
                            the_author();
                        }
                    }
					?>
				</div>
	   
			</div>
            <h4 class="item-title">
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h4>
	        <?php
            if ( !empty( $atts['post_hide_excerpt']['hide_excerpt'] ) ) {
                if ( function_exists( 'oktan_the_excerpt' ) ) {
                    oktan_the_excerpt( array(
                        'before' => '<div class="entry-content">',
                        'after' => '</div>',
                        'more' => '...',
                        'length' => $excerpt_length
                    ) );
                }
            }
	        if ( $show_button ) : ?>
                <div class="item-button">
                    <a href="<?php the_permalink(); ?>"
                       class="btn btn-maincolor big-btn"><?php echo esc_html( $button['button_label'] ); ?></a>
                </div>
            <?php
            endif;
            ?>
        </div>
	</article><!-- eof article -->
<?php endwhile; ?>
