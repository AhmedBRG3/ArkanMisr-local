<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$portfolio = fw()->extensions->get( 'portfolio' );
if ( empty( $portfolio ) ) {
	return;
}
/**
 * @var array $atts
 * @var array $posts
 */

$unique_id = uniqid();

//get all terms for filter
$terms = get_terms( array( 'post_type ' => 'fw-portfolio-category' ) );
$counter = '1';
if ( count( $terms ) > 1 && $atts['show_filters'] ) { ?>
    <div class="filters gallery-filters isotope_filters-<?php echo esc_attr( $unique_id ); ?> text-center">
		<a href="#" data-filter="*" class="selected"><?php esc_html_e( 'All', 'oktan' ); ?></a>
		<?php
		foreach ( $terms as $term_key => $term_id ) {
			$current_term = get_term( $term_id, 'fw-portfolio-category' );
			?>
            <a href="#"
               data-filter=".<?php echo esc_attr( $current_term->slug ); ?>"><?php echo esc_html( $current_term->name ); ?></a>
			<?php
		}
		?>
	</div>
	<?php
} //count subcategories check
?>

<div class="isotope-wrapper isotope row c-gutter-0 c-mb-0 masonry-layout portfolio"
     data-filters=".isotope_filters-<?php echo esc_attr( $unique_id ); ?>">
	<?php while ( $posts->have_posts() ) : $posts->the_post();
		//get categories slugs for isotope filters
		$post_terms       = get_the_terms( get_the_ID(), 'fw-portfolio-category' );
		$post_terms_class = '';
		if ( ! empty ( $post_terms ) ) :
			foreach ( $post_terms as $post_term ) :
				$post_terms_class .= $post_term->slug . ' ';
			endforeach;
		endif;
		//get item size
		if ( $counter == 4 || $counter == 8 || $counter == 12 ) {
			$column_class = 'col-md-12 col-lg-6';
		} elseif( $counter == 1 || $counter == 2 || $counter == 6 || $counter == 7 || $counter == 9 || $counter == 10 ) {
			$column_class = 'col-md-6 col-lg-3';
		} else {
			$column_class = 'col-md-12 col-lg-6';
		}
		?>

        <div class="isotope-item <?php echo esc_attr( 'item-layout-tile ' . ' ' . $column_class . ' ' . $post_terms_class ); ?>">
			<?php
			//include item layout view file
			if ( has_post_thumbnail() ) { ?>
                <div class="vertical-item content-absolute text-center ds ms">
					<div class="item-media">
						<?php
						$full_image_src = wp_get_attachment_url( get_post_thumbnail_id( get_the_ID() ) );
						$get_image_size = wp_get_attachment_image_src( get_post_thumbnail_id( get_the_ID() ), 'full' );
						if ( $counter == 3 || $counter == 5 || $counter == 11 ) {
							the_post_thumbnail( 'oktan-portfolio-shortcode-tile-half-square' );
						} elseif ( $counter == 1 || $counter == 2 || $counter == 6 || $counter == 7 || $counter == 9 || $counter == 10  ) {
							the_post_thumbnail( array( 480, 411, true ) );
						} else {
							the_post_thumbnail( 'oktan-portfolio-shortcode-tile' );
						}
						?>
					</div>
                    <div class="item-content">
                        <div class="links-wrap absolute-wrap">
                            <a class="link-zoom photoswipe-link"
                               href="<?php echo esc_attr( $full_image_src ); ?>"
                               data-width="<?php echo esc_attr( $get_image_size[1] ) ?>"
                               data-height="<?php echo esc_attr( $get_image_size[2] ) ?>">
                            </a>
                            <a class="link-anchor" href="<?php the_permalink(); ?>"></a>
                        </div>
                    </div>
				</div>
				<?php
			} else {
				include( fw()->extensions->get( 'portfolio' )->locate_view_path( 'item-extended' ) );
			}
			?>
		</div>
		<?php
        $counter++;
		if ( $counter == 13 ) {
			$counter = 1;
		}
        ?>
	<?php endwhile; ?>
	<?php //removed reset the query ?>
</div><!-- eof .istotpe-wrapper -->