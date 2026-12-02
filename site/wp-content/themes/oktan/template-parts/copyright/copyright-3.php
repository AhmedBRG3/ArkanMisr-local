<?php

/**
 * The template part for selected copyrights section
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly
}

$options = oktan_get_options();
$section = oktan_get_section_options($options, 'copyright_');
?>
<section class="page_copyright <?php echo esc_attr($section['section_class']); ?>" <?php echo (!empty($section['section_id'])) ? 'id="' . esc_attr($section['section_id']) . '"' : ''; ?> <?php echo (!empty($section['section_background_image'])) ? 'style="' . esc_attr($section['section_background_image']) . '"' : ''; ?>>
	<div class="container<?php echo esc_attr($section['section_container_class_suffix']); ?>">
		<div class="row align-items-center">
			<div class="col-lg-4 text-center text-lg-left animate" data-animation="scaleAppear">
				<?php echo (!empty($options['copyright_text']))
					? oktan_get_copyright_text(wp_kses_post($options['copyright_text']))
					: esc_html__('Powered by WordPress', 'oktan') . ' &copy; ' . date('Y'); ?>
			</div>

			<div class="col-lg-4 text-center animate" data-animation="scaleAppear">
				<?php if (!empty($options['copyright_logo'])) : ?>
					<img src="<?php echo esc_url($options['copyright_logo']['url']) ?>" alt="<?php esc_attr(bloginfo()); ?>">
				<?php endif; ?>
			</div>

			<div class="col-lg-4 text-center text-lg-right animate" data-animation="scaleAppear">
				<div class="widget widget_nav_menu">
					<?php wp_nav_menu(array(
						'theme_location' => 'copyright',
						'menu_class'     => 'menu',
						'container'      => 'ul',
						'depth' => 1,
						'wp_page_menu' => false,
					)); ?>
				</div>
			</div>
		</div>
	</div>
</section><!-- .page_copyright -->