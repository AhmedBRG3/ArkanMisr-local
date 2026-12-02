<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * The template for displaying Events Category pages
 *
 */

get_header();
$column_classes = oktan_get_columns_classes();
?>
    <!-- tc: taxonomy -->
	<div id="content" class="<?php echo esc_attr( $column_classes['main_column_class'] ); ?>">

		<?php if ( have_posts() ) : ?>

			<?php
			// Start the Loop.
			while ( have_posts() ) : the_post();

				/*
				 * Include the post format-specific template for the content. If you want to
				 * use this in a child theme, then include a file called called content-___.php
				 * (where esc_html___ is the post format) and that will be used instead.
				 */
				get_template_part( 'template-parts/content', 'event' );

			endwhile;
			?>

			<?php
			// Previous/next page navigation.
			the_posts_pagination();

		else : // If no content, include the "No posts found" template.
		{
			get_template_part( 'content', 'none' );
		}

		endif;
		?>

	</div><!--eof #content -->
    <!-- /tc: taxonomy -->
<?php if ( $column_classes['sidebar_class'] ): ?>
	<!-- main aside sidebar -->
	<aside class="<?php echo esc_attr( $column_classes['sidebar_class'] ); ?>">
		<?php get_sidebar(); ?>
	</aside>
	<!-- eof main aside sidebar -->
	<?php
endif;
get_footer();