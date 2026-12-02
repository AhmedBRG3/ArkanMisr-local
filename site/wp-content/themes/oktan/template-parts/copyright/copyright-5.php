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
<section class="page_copyright copyright5 <?php echo esc_attr($section['section_class']); ?>" <?php echo (!empty($section['section_id'])) ? 'id="' . esc_attr($section['section_id']) . '"' : ''; ?> <?php echo (!empty($section['section_background_image'])) ? 'style="' . esc_attr($section['section_background_image']) . '"' : ''; ?>>
	<div class="container<?php echo esc_attr($section['section_container_class_suffix']); ?>">
		<div class="row align-items-center">
			<div class="col-lg-6 text-center text-lg-left animate" data-animation="scaleAppear">
				<?php echo (!empty($options['copyright_text']))
					? oktan_get_copyright_text(wp_kses_post($options['copyright_text']))
					: esc_html__('Powered by WordPress', 'oktan') . ' &copy; ' . date('Y'); ?>
			</div>

			<div class="col-lg-6 text-center text-lg-right animate" data-animation="scaleAppear">
				<span class="social-icons">
					<?php
					if (is_array($options['copyright_social_icons'])) {
						foreach ($options['copyright_social_icons'] as $icon) :
					?>
							<a href="<?php echo esc_url($icon['icon_url']) ?>" class="<?php echo esc_attr($icon['icon']); ?>"></a>
					<?php
						endforeach;
					}
					?>
				</span>
			</div>
		</div>
	</div>
</section><!-- .page_copyright -->