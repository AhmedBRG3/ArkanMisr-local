<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Shortcode Posts - extended item layout
 */

$terms          = get_the_terms( get_the_ID(), 'category' );
$filter_classes = '';
foreach ( $terms as $term ) {
	$filter_classes .= ' filter-' . $term->slug;
}
?>
<div <?php post_class( "vertical-item content-padding with-shadow rounded row align-items-center c-gutter-30 c-mb-0" . $filter_classes ); ?>>
	<?php if ( get_the_post_thumbnail() ) : ?>
        <div class="col-12 col-lg-6">
            <div class="item-media rounded">
                <?php the_post_thumbnail( 'oktan-small-width' ); ?>
                <div class="media-links">
                    <a class="abs-link" href="<?php the_permalink(); ?>"></a>
                </div>
            </div>
        </div>
	<?php endif; //eof thumbnail check ?>
    <div class="col-12 col-lg-6">
        <div class="item-content">
            <h6 class="item-title">
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h6>
	        <?php
	        if( function_exists( 'oktan_the_excerpt' ) ) {
		        oktan_the_excerpt( array(
			        'length' => 8,
			        'before' => '<p>',
			        'after'  => '</p>',
			        'more'  => ' ',
		        ) );
	        } else {
		        the_excerpt();
	        }
	        ?>
            <div class="post-entry-footer links-grey">
                <?php
                if ( function_exists( 'oktan_the_date' ) ) {
	                oktan_the_date( array(
		                'before'          => '<span class="date-link"><i class="ico ico-calendar"></i> ',
		                'after'           => '</span>',
		                'link_attributes' => 'rel="bookmark"',
		                'time_tag_class'  => 'entry-date'
	                ) );
                }
                if ( function_exists( 'oktan_the_date' ) ) {
	                oktan_comments_counter( array(
		                'before'              => '<span class="comments-link"><i class="ico ico-comment"></i> ',
		                'after'               => '</span>',
		                'live_a_comment'      => '0',
		                'password_protected'  => false,
		                'comments_are_closed' => false,
		                'comment'             => '',
		                'comments'            => '',
	                ) );
                }
                ?>
            </div>
        </div>
    </div>
    
</div><!-- eof vertical-item -->

