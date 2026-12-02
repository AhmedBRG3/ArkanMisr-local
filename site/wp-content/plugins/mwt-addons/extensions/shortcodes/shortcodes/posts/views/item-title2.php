<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Shortcode Posts - title item layout
 */

$terms          = get_the_terms( get_the_ID(), 'category' );
$filter_classes = '';
foreach ( $terms as $term ) {
	$filter_classes .= ' filter-' . $term->slug;
}

//wrapping in div for carousel layout
?>
<article <?php post_class( "side-post-item " . $filter_classes ); ?>>
    <?php if ( get_the_post_thumbnail() ) : ?>
        <div class="item-media">
            <?php echo get_the_post_thumbnail('', 'oktan-small-width'); ?>
            <div class="media-links">
                <a class="abs-link" href="<?php the_permalink(); ?>"></a>
            </div>
        </div>
    <?php endif; //eof thumbnail check ?>
    <div class="item-content text-left">
        <p class="item-title">
            <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </p>
        <div class="side-post-meta">
            <?php if ( function_exists( 'oktan_the_date' ) ) {
                oktan_the_date();
            } ?>
        </div> <!-- eof .post-adds -->
    </div><!-- eof vertical-item -->
</article><!-- eof blog-post-item -->