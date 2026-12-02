<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$icon_box         = fw_ext( 'shortcodes' )->get_shortcode( 'icon_box' );
$icon_box_options = $icon_box->get_options();
unset( $icon_box_options['background_color'] );

$options = array(
	'background_image' => array(
		'type'        => 'upload',
		'value'       => '',
		'label'       => esc_html__( 'Background Image', 'oktan' ),
		'desc'        => esc_html__( 'Add banner background image', 'oktan' ),
		'images_only' => true,
	),
	$icon_box_options,
	'custom_class' => array(
		'type'  => 'text',
		'value' => '',
		'label' => esc_html__( 'Custom Class', 'oktan' ),
	),
);