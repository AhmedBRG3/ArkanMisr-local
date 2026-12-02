<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'image'           => array(
		'type'  => 'upload',
		'label' => esc_html__( 'Choose Front Image', 'oktan' ),
		'desc'  => esc_html__( 'Either upload a new, or choose an existing image from your media library', 'oktan' )
	),
	'size'            => array(
		'type'    => 'group',
		'options' => array(
			'width'  => array(
				'type'  => 'text',
				'label' => esc_html__( 'Front Width', 'oktan' ),
				'desc'  => esc_html__( 'Set image width', 'oktan' ),
				'value' => 300
			),
			'height' => array(
				'type'  => 'text',
				'label' => esc_html__( 'Front Height', 'oktan' ),
				'desc'  => esc_html__( 'Set image height', 'oktan' ),
				'value' => 200
			)
		)
	),
	'image2'          => array(
		'type'  => 'upload',
		'label' => esc_html__( 'Choose Back Image', 'oktan' ),
		'desc'  => esc_html__( 'Image that is displayed behind the front image', 'oktan' )
	),
	'size2'           => array(
		'type'    => 'group',
		'options' => array(
			'width2'  => array(
				'type'  => 'text',
				'label' => esc_html__( 'Back Width', 'oktan' ),
				'desc'  => esc_html__( 'Set image width', 'oktan' ),
				'value' => 300
			),
			'height2' => array(
				'type'  => 'text',
				'label' => esc_html__( 'Back Height', 'oktan' ),
				'desc'  => esc_html__( 'Set image height', 'oktan' ),
				'value' => 200
			)
		)
	),
	'parallax_layers' => array(
		'type'          => 'addable-popup',
		'label'         => esc_html__( 'Parallax Items', 'oktan' ),
		'popup-title'   => esc_html__( 'Add/Edit parallax items', 'oktan' ),
		'desc'          => esc_html__( 'Add your parallax item', 'oktan' ),
		'template'      => '{{=parallax_layer.url}}',
		'popup-options' => array(
			'parallax_layer' => array(
				'type'  => 'upload',
				'label' => esc_html__( 'Parallax Layer', 'oktan' ),
				'desc'  => esc_html__( 'Either upload a new, or choose an existing image from your media library', 'oktan' )
			),
			'depth_layer'    => array(
				'type'  => 'text',
				'value' => 1,
				'label' => esc_html__( 'Layer Depth', 'oktan' ),
				'desc'  => esc_html__( 'Enter layer motion', 'oktan' )
			),
			
			'position_layerX' => array(
				'type'    => 'radio',
				'value'   => 'top',
				'label'   => esc_html__( 'Layer Position X', 'oktan' ),
				'desc'    => esc_html__( 'Choose layer position by X', 'oktan' ),
				'choices' => array(
					'top'    => esc_html__( 'Top', 'oktan' ),
					'bottom' => esc_html__( 'Bottom', 'oktan' ),
				),
				'inline'  => true,
			),
			'position_layerY' => array(
				'type'    => 'radio',
				'value'   => 'left',
				'label'   => esc_html__( 'Layer Position Y', 'oktan' ),
				'desc'    => esc_html__( 'Choose layer position by Y', 'oktan' ),
				'choices' => array(
					'left'   => esc_html__( 'Left', 'oktan' ),
					'right'  => esc_html__( 'Right', 'oktan' ),
				),
				'inline'  => true,
			),
			'class_layer'           => array(
				'type'  => 'text',
				'label' => esc_html__( 'Layer CSS class', 'oktan' ),
			),
		),
	),
	'class'           => array(
		'type'  => 'text',
		'label' => esc_html__( 'Optional additional CSS class', 'oktan' ),
	),
);