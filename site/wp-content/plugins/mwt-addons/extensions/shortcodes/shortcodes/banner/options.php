<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'image'                 => array(
		'type'        => 'upload',
		'value'       => '',
		'label'       => esc_html__( 'Image', 'oktan' ),
		'desc'        => esc_html__( 'Add banner image', 'oktan' ),
		'images_only' => true,
	),
	'banner_subtitle'       => array(
		'type'  => 'text',
		'value' => '',
		'label' => esc_html__( 'Banner Subtitle', 'oktan' ),
		'desc'  => esc_html__( 'Text to appear in under banner title', 'oktan' ),
	),
	'banner_title'          => array(
		'type'  => 'text',
		'value' => '',
		'label' => esc_html__( 'Banner Title', 'oktan' ),
		'desc'  => esc_html__( 'Text to appear in banner', 'oktan' ),
	),
	'banner_text_color'     => array(
		'type'    => 'select',
		'value'   => 'color-light',
		'label'   => esc_html__( 'Banner Text Color', 'oktan' ),
		'desc'    => esc_html__( 'Select a color for your text in banner', 'oktan' ),
		'choices' => array(
			'color-light'    => esc_html__( 'Light Color', 'oktan' ),
			'color-main'     => esc_html__( 'Accent color', 'oktan' ),
			'color-main2'    => esc_html__( 'Second accent color', 'oktan' ),
			'color-darkgrey' => esc_html__( 'Dark grey theme color', 'oktan' ),
		),
	),
	'banner_text_position'  => array(
		'type'    => 'radio',
		'value'   => 'content-top',
		'label'   => esc_html__( 'Banner Text Position', 'oktan' ),
		'desc'    => esc_html__( 'Choose banner content position', 'oktan' ),
		'choices' => array(
			'content-top'    => esc_html__( 'Top', 'oktan' ),
			'content-middle' => esc_html__( 'Middle', 'oktan' ),
			'content-bottom' => esc_html__( 'Bottom', 'oktan' ),
		),
		'inline'  => true,
	),
	'banner_text_align'     => array(
		'type'    => 'radio',
		'value'   => 'text-center',
		'label'   => esc_html__( 'Banner Text Alignment', 'oktan' ),
		'desc'    => esc_html__( 'Select banner text alignment', 'oktan' ),
		'choices' => array(
			'text-left'   => esc_html__( 'Left', 'oktan' ),
			'text-center' => esc_html__( 'Center', 'oktan' ),
			'text-right'  => esc_html__( 'Right', 'oktan' ),
		),
		'inline'  => true,
	),
	'banner_link'           => array(
		'type'    => 'multi-picker',
		'label'   => false,
		'desc'    => false,
		'picker'  => array(
			'links' => array(
				'label'   => esc_html__( 'Choose Banner Link', 'oktan' ),
				'type'    => 'radio',
				'desc'    => esc_html__( 'Add link for your banner', 'oktan' ),
				'choices' => array(
					'link'  => esc_html__( 'Simple Link', 'oktan' ),
					'video' => esc_html__( 'Video Link', 'oktan' )
				),
				'inline'  => true,
			)
		),
		'choices' => array(
			'link'  => array(
				'simple_link' => array(
					'type'  => 'text',
					'label' => esc_html__( 'Banner Simple Link', 'oktan' ),
				),
			),
			'video' => array(
				'video_link' => array(
					'type'  => 'text',
					'label' => esc_html__( 'Video Link', 'oktan' ),
				),
			),
		),
	),
	'banner_image'          => array(
		'type'        => 'upload',
		'value'       => '',
		'label'       => esc_html__( 'Banner Image', 'oktan' ),
		'desc'        => esc_html__( 'Image to display in a banner', 'oktan' ),
		'images_only' => true,
	),
	'banner_image_position' => array(
		'type'    => 'radio',
		'value'   => 'content-top',
		'label'   => esc_html__( 'Banner Text Position', 'oktan' ),
		'desc'    => esc_html__( 'Choose banner image position', 'oktan' ),
		'choices' => array(
			'image-middle-left'  => esc_html__( 'Middle Left', 'oktan' ),
			'image-middle-right' => esc_html__( 'Middle Right', 'oktan' ),
			'image-bottom-left'  => esc_html__( 'Bottom Left', 'oktan' ),
			'image-bottom-right' => esc_html__( 'Bottom Right', 'oktan' ),
		),
		'inline'  => true,
	),
	'custom_class'          => array(
		'type'  => 'text',
		'value' => '',
		'label' => esc_html__( 'Custom Class', 'oktan' ),
	),
);