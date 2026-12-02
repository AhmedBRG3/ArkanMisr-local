<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'heading_text'       => array(
		'type'  => 'text',
		'value' => '',
		'label' => esc_html__( 'Heading text', 'oktan' ),
		'desc'  => esc_html__( 'Text to appear in slide layer', 'oktan' ),
	),
	'heading_text_color' => array(
		'type'    => 'select',
		'value'   => '',
		'label'   => esc_html__( 'Heading text color', 'oktan' ),
		'desc'    => esc_html__( 'Select a color for your text in layer', 'oktan' ),
		'choices' => array(
			''               => esc_html__( 'Inherited', 'oktan' ),
			'color-main'     => esc_html__( 'First accent color', 'oktan' ),
			'color-darkgrey' => esc_html__( 'Dark grey color', 'oktan' ),
			'color-light'    => esc_html__( 'Light color', 'oktan' ),
			'color-grey'     => esc_html__( 'Grey color', 'oktan' ),
		
		),
	),
	'heading_font_size'  => array(
		'type'    => 'select',
		'label'   => esc_html__( 'Heading font size', 'oktan' ),
		'value'   => 'fs-170',
		'choices' => array(
			''       => esc_html__( 'Inherit', 'oktan' ),
			'fs-100' => esc_html__( '100px', 'oktan' ),
			'fs-170' => esc_html__( '170px', 'oktan' ),
			'fs-200' => esc_html__( '200px', 'oktan' ),
			'fs-230' => esc_html__( '230px', 'oktan' ),
		),
	),
	'heading_position' => array(
		'type'         => 'switch',
		'value'        => 'heading-right',
		'label'        => esc_html__( 'Heading Position', 'oktan' ),
		'left-choice'  => array(
			'value' => 'heading-right',
			'label' => esc_html__( 'Right', 'oktan' ),
		),
		'right-choice' => array(
			'value' => 'heading-left',
			'label' => esc_html__( 'Left', 'oktan' ),
		),
	),
	'custom_class'       => array(
		'type'  => 'text',
		'value' => '',
		'label' => esc_html__( 'Custom class', 'oktan' ),
		'desc'  => esc_html__( 'Add custom CSS class', 'oktan' ),
	),
);
