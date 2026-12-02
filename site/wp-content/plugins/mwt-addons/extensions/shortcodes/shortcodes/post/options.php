<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$post_type = 'post';

$options = array(
	'post'                 => array(
		'type'       => 'multi-select',
		'value'      => array(),
		'label'      => esc_html__( 'Post', 'oktan' ),
		'desc'       => esc_html__( 'Select post to display', 'oktan' ),
		'population' => 'posts',
		'source'     => $post_type,
		'limit'      => 1,
	),
	'post_hide_categories' => array(
		'type'         => 'switch',
		'value'        => false,
		'label'        => esc_html__( 'Hide categories', 'oktan' ),
		'left-choice'  => array(
			'value' => false,
			'label' => esc_html__( 'Show', 'oktan' ),
		),
		'right-choice' => array(
			'value' => true,
			'label' => esc_html__( 'Hide', 'oktan' ),
		),
	),
	'post_hide_date'       => array(
		'type'         => 'switch',
		'value'        => false,
		'label'        => esc_html__( 'Hide date', 'oktan' ),
		'left-choice'  => array(
			'value' => false,
			'label' => esc_html__( 'Show', 'oktan' ),
		),
		'right-choice' => array(
			'value' => true,
			'label' => esc_html__( 'Hide', 'oktan' ),
		),
	),
	'post_hide_author'     => array(
		'type'         => 'switch',
		'value'        => false,
		'label'        => esc_html__( 'Hide author', 'oktan' ),
		'left-choice'  => array(
			'value' => false,
			'label' => esc_html__( 'Show', 'oktan' ),
		),
		'right-choice' => array(
			'value' => true,
			'label' => esc_html__( 'Hide', 'oktan' ),
		),
	),
	'post_hide_excerpt'    => array(
		'type'    => 'multi-picker',
		'label'   => false,
		'desc'    => false,
		'value'   => false,
		'picker'  => array(
			'hide_excerpt' => array(
				'type'         => 'switch',
				'label'        => esc_html__( 'Hide excerpt', 'oktan' ),
				'left-choice'  => array(
					'value' => 'excerpt',
					'label' => esc_html__( 'Show', 'oktan' ),
				),
				'right-choice' => array(
					'value' => '',
					'label' => esc_html__( 'Hide', 'oktan' ),
				),
			),
		),
		'choices' => array(
			'excerpt' => array(
				'excerpt_length' => array(
					'label' => esc_html__( 'Excerpt length', 'oktan' ),
					'desc'  => esc_html__( 'limits words in excerpt ', 'oktan' ),
					'type'  => 'text',
					'value' => 50,
				),
			),
			''        => array(),
		),
	),
	
	'button' => array(
		'type'    => 'multi-picker',
		'label'   => false,
		'desc'    => false,
		'value'   => false,
		'picker'  => array(
			'show_button' => array(
				'type'         => 'switch',
				'label'        => esc_html__( 'Show button', 'oktan' ),
				'left-choice'  => array(
					'value' => 'button',
					'label' => esc_html__( 'Show', 'oktan' ),
				),
				'right-choice' => array(
					'value' => '',
					'label' => esc_html__( 'Hide', 'oktan' ),
				),
			),
		),
		'choices' => array(
			'button' => array(
				'button_label' => array(
					'label' => esc_html__( 'Button Label', 'oktan' ),
					'desc'  => esc_html__( 'This is the text that appears on your button', 'oktan' ),
					'type'  => 'text',
					'value' => esc_html__( 'Submit', 'oktan' ),
				),
			),
			''       => array(),
		),
	),
);