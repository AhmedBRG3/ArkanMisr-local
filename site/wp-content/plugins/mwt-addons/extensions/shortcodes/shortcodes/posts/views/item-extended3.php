<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Shortcode Posts - extended item layout
 */

$terms          = get_the_terms( get_the_ID(), 'category' );
$filter_classes = '';
foreach ( $terms as $term ) {
	$filter_classes .= ' filter-' . $term -> slug;
}
?>
<div <?php post_class( "vertical-item hero-bg " . $filter_classes ); ?>>
	<?php if ( get_the_post_thumbnail() ) : ?>
        <div class="item-media">
			<?php
			the_post_thumbnail( 'oktan-square' );
			?>
            <div class="media-links">
                <a class="abs-link" href="<?php the_permalink(); ?>"></a>
            </div>
        </div>
	<?php endif; //eof thumbnail check ?>
    <div class="item-content">
        <h6 class="item-title">
            <a href="<?php the_permalink(); ?>">
				<?php the_title(); ?>
            </a>
        </h6>
		<?php
		if ( function_exists( 'oktan_the_categories' ) ) {
			oktan_the_categories( array(
				'before'          => '<span class="cat-links">',
				'after'           => '</span>',
				'items_separator' => '',
			) );
		}
		?>
		<?php if ( function_exists( 'oktan_the_excerpt' ) ) {
			oktan_the_excerpt( array(
				'before' => '<div class="entry-content">',
				'after'  => '</div>',
				'length' => 8,
				'more'   => '',
			) );
		}
		?>
        <div class="post-entry-footer links-grey">
            <?php
            if ( function_exists( 'oktan_the_date' ) ) {
	            oktan_the_date( array(
		            'before'          => '<span class="date-link"> ',
		            'after'           => '</span>',
		            'link_attributes' => 'rel="bookmark"',
		            'time_tag_class'  => 'entry-date'
	            ) );
            }
            if ( function_exists( 'oktan_the_author' ) ) {
	            oktan_the_author( array(
		            'before' => '<span class="fw-post-author">' . esc_html__( 'By ', 'oktan' ),
		            'after'  => '</span>',
	            ) );
            }
            ?>
        </div>
    </div>
</div><!-- eof vertical-item -->