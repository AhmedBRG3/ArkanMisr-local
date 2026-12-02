<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}


$options = array(
	'layout'          => array(
		'label'   => esc_html__( 'Choose signature layout', 'oktan' ),
		'type'    => 'short-select',
		'value'   => '1',
		'choices' => array(
			'1' => esc_html__( 'Default', 'oktan' ),
			'2' => esc_html__( 'Second', 'oktan' ),
		),
	),
	'image_author'    => array(
		'type'        => 'upload',
		'value'       => '',
		'label'       => esc_html__( 'Image author', 'oktan' ),
		'image'       => esc_html__( 'Author Image', 'oktan' ),
		'images_only' => true,
	),
	'name_author'     => array(
		'type'  => 'text',
		'value' => '',
		'label' => esc_html__( 'Name', 'oktan' ),
		'desc'  => esc_html__( 'Name of author', 'oktan' ),
	),
	'position_author' => array(
		'type'  => 'text',
		'value' => '',
		'label' => esc_html__( 'Position', 'oktan' ),
		'desc'  => esc_html__( 'Position of author', 'oktan' ),
	),
	'image_signature' => array(
		'type'        => 'upload',
		'value'       => '',
		'label'       => esc_html__( 'Image of signature', 'oktan' ),
		'image'       => esc_html__( 'Signature Image', 'oktan' ),
		'images_only' => true,
	),
	'class'   => array(
		'type'  => 'text',
		'label' => esc_html__( 'Optional additional CSS class', 'oktan' ),
	),
);