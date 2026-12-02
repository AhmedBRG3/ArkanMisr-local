<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'title'       => array(
		'type'  => 'text',
		'value'   => '',
		'label' => esc_html__( 'Title', 'oktan' ),
	),
	'simple_list' => array(
		'type'          => 'addable-popup',
		'label'         => esc_html__( 'List items', 'oktan' ),
		'popup-title'   => esc_html__( 'Add/Edit item', 'oktan' ),
		'template'      => '{{=list_item}}',
		'popup-options' => array(
			'list_item'       => array(
				'type'  => 'text',
				'value'   => '',
				'label' => esc_html__( 'List item', 'oktan' ),
			),
			'item_link' => array(
				'type'  => 'text',
				'value' => '',
				'label' => esc_html__( 'Item link', 'oktan' ),
			),
		),
	),
	'simple_list_type'    => array(
		'type'    => 'select',
		'value'   => 'list1',
		'label'   => esc_html__( 'List type', 'oktan' ),
		'desc'    => esc_html__( 'Select a style for list', 'oktan' ),
		'choices' => array(
			'list1' => esc_html__( 'Style 1', 'oktan' ),
			'list2' => esc_html__( 'Style 2', 'oktan' ),
		),
	),
	'custom_class' => array(
		'type'  => 'text',
		'value' => '',
		'label' => esc_html__( 'Custom class', 'oktan' ),
		'desc'  => esc_html__( 'Add custom css class', 'oktan' ),
	),
);