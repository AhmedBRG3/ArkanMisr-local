<?php
/**
 * The template part for selected footer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

$options = oktan_get_options();
$section = oktan_get_section_options( $options, 'footer_' );

?>
<footer class="page_footer <?php echo esc_attr( $section['section_class'] ); ?>"
	<?php echo ( !empty( $section['section_id'] ) ) ? 'id="'. esc_attr( $section['section_id'] ) . '"' : ''; ?>
	<?php echo ( !empty( $section['section_background_image'] ) ) ? 'style="'. esc_attr( $section['section_background_image'] ) . '"' : ''; ?>
>
	<div class="container<?php echo esc_attr( $section['section_container_class_suffix'] ); ?>">
		<div class="row<?php echo esc_attr( $section['section_row_class_suffix'] ); ?>">
			<div class="col-12 col-md-6 col-lg-3">
				<?php dynamic_sidebar( 'sidebar-footer-1' ); ?>
                <div class="divider-40 divider-lg-0"></div>
            </div>
			<div class="col-12 col-md-6 col-lg-2 ml-auto">
				<?php dynamic_sidebar( 'sidebar-footer-2' ); ?>
                <div class="divider-40 divider-lg-0"></div>
            </div>
			<div class="col-12 col-md-6 col-lg-2">
				<?php dynamic_sidebar( 'sidebar-footer-3' ); ?>
                <div class="divider-40 divider-md-0"></div>
            </div>
			<div class="col-12 col-md-6 col-lg-3">
				<?php dynamic_sidebar( 'sidebar-footer-4' ); ?>
			</div>
		</div>
	</div>
</footer><!-- .page_footer -->