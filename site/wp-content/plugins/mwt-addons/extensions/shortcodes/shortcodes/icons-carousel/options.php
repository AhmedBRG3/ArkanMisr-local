<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	
	'items'         => array(
		'type'            => 'addable-popup',
		'value'           => '',
		'label'           => esc_html__( 'Carousel items', 'oktan' ),
		'sortable'        => true,
		'popup-options'     => array(
			'icon'           => array(
				'type'  => 'icon-v2',
				'label' => esc_html__( 'Choose an Icon', 'oktan' ),
			),
			'icon_style'     => array(
				'type'    => 'image-picker',
				'value'   => '',
				'label'   => esc_html__( 'Icon Style', 'oktan' ),
				'desc'    => esc_html__( 'Select one of predefined icon styles.', 'oktan' ),
				'choices' => array(
					''                 => fw_get_template_customizations_directory_uri() . '/extensions/shortcodes/shortcodes/icon-box/static/img/1.png',
					'bordered'         => fw_get_template_customizations_directory_uri() . '/extensions/shortcodes/shortcodes/icon-box/static/img/2.png',
					'rounded bordered' => fw_get_template_customizations_directory_uri() . '/extensions/shortcodes/shortcodes/icon-box/static/img/3.png',
					'round bordered'   => fw_get_template_customizations_directory_uri() . '/extensions/shortcodes/shortcodes/icon-box/static/img/4.png',
					'bg-'              => fw_get_template_customizations_directory_uri() . '/extensions/shortcodes/shortcodes/icon-box/static/img/5.png',
					'rounded bg-'      => fw_get_template_customizations_directory_uri() . '/extensions/shortcodes/shortcodes/icon-box/static/img/6.png',
					'round bg-'        => fw_get_template_customizations_directory_uri() . '/extensions/shortcodes/shortcodes/icon-box/static/img/7.png',
				),
				'blank'   => false, // (optional) if true, images can be deselected
			),
			'icon_color'     => array(
				'type'    => 'select',
				'label'   => esc_html__( 'Icon color', 'oktan' ),
				'value'   => 'color-main',
				'choices' => array(
					'color-Light'    => esc_html__( 'Light', 'oktan' ),
					'color-darkgrey' => esc_html__( 'Dark grey', 'oktan' ),
					'color-main'     => esc_html__( 'Accent', 'oktan' ),
					'color-main2'    => esc_html__( 'Accent second', 'oktan' ),
					'color-main3'    => esc_html__( 'Accent third', 'oktan' ),
				),
			),
			'icon_font_size' => array(
				'type'    => 'select',
				'label'   => esc_html__( 'Icon Font Size', 'oktan' ),
				'value'   => 'fs-20',
				'choices' => array(
					//12 14 16 18 20 24 28 32 36 40 56
					''      => esc_html__( 'Inherit', 'oktan' ),
					'fs-12' => esc_html__( '12px', 'oktan' ),
					'fs-14' => esc_html__( '14px', 'oktan' ),
					'fs-16' => esc_html__( '16px', 'oktan' ),
					'fs-18' => esc_html__( '18px', 'oktan' ),
					'fs-20' => esc_html__( '20px', 'oktan' ),
					'fs-24' => esc_html__( '24px', 'oktan' ),
					'fs-28' => esc_html__( '28px', 'oktan' ),
					'fs-32' => esc_html__( '32px', 'oktan' ),
					'fs-36' => esc_html__( '36px', 'oktan' ),
					'fs-40' => esc_html__( '40px', 'oktan' ),
					'fs-50' => esc_html__( '50px', 'oktan' ),
					'fs-56' => esc_html__( '56px', 'oktan' ),
					'fs-70' => esc_html__( '70px', 'oktan' ),
				),
			),
			'url'            => array(
				'type'  => 'text',
				'value' => '',
				'label' => esc_html__( 'Icon link', 'oktan' ),
			),
			'title'          => array(
				'type'  => 'text',
				'value' => '',
				'label' => esc_html__( 'Title and Alt text', 'oktan' ),
			),
		),
		'template'        => '{{=title}}',
		'limit'           => 0, // limit the number of popupes that can be added
		'add-button-text' => esc_html__( 'Add', 'oktan' ),
	),
	'loop'          => array(
		'type'         => 'switch',
		'value'        => 'false',
		'label'        => esc_html__( 'Loop carousel', 'oktan' ),
		'left-choice'  => array(
			'value' => 'false',
			'label' => esc_html__( 'No', 'oktan' ),
		),
		'right-choice' => array(
			'value' => 'true',
			'label' => esc_html__( 'Yes', 'oktan' ),
		),
	),
	'nav'           => array(
		'type'         => 'switch',
		'value'        => 'false',
		'label'        => esc_html__( 'Show Nav', 'oktan' ),
		'left-choice'  => array(
			'value' => 'false',
			'label' => esc_html__( 'No', 'oktan' ),
		),
		'right-choice' => array(
			'value' => 'true',
			'label' => esc_html__( 'Yes', 'oktan' ),
		),
	),
	'nav_style'     => array(
		'label'   => esc_html__( 'Nav Style', 'oktan' ),
		'type'    => 'select',
		'choices' => array(
			''           => esc_html__( 'Circle Arrows', 'oktan' ),
			'nav-simple' => esc_html__( 'Simple Arrows', 'oktan' ),
		)
	),
	'dots'          => array(
		'type'         => 'switch',
		'value'        => 'false',
		'label'        => esc_html__( 'Show Dots', 'oktan' ),
		'left-choice'  => array(
			'value' => 'false',
			'label' => esc_html__( 'No', 'oktan' ),
		),
		'right-choice' => array(
			'value' => 'true',
			'label' => esc_html__( 'Yes', 'oktan' ),
		),
	),
	'center'        => array(
		'type'         => 'switch',
		'value'        => 'false',
		'label'        => esc_html__( 'Center carousel', 'oktan' ),
		'left-choice'  => array(
			'value' => 'false',
			'label' => esc_html__( 'No', 'oktan' ),
		),
		'right-choice' => array(
			'value' => 'true',
			'label' => esc_html__( 'Yes', 'oktan' ),
		),
	),
	'autoplay'      => array(
		'type'         => 'switch',
		'value'        => 'false',
		'label'        => esc_html__( 'Autoplay', 'oktan' ),
		'left-choice'  => array(
			'value' => 'false',
			'label' => esc_html__( 'No', 'oktan' ),
		),
		'right-choice' => array(
			'value' => 'true',
			'label' => esc_html__( 'Yes', 'oktan' ),
		),
	),
	'responsive_lg' => array(
		'type'        => 'select',
		'value'       => '4',
		'label'       => esc_html__( 'Items count on ', 'oktan' ) . '<' . esc_html__( '1200px', 'oktan' ),
		'choices'     => array(
			'4' => '4',
			'3' => '3',
			'2' => '2',
			'5' => '5',
			'6' => '6',
			'7' => '7',
			'8' => '8',
			'9' => '9',
			'1' => '1',
		
		),
		'no-validate' => false,
	),
	'responsive_md' => array(
		'type'        => 'select',
		'value'       => '4',
		'label'       => esc_html__( 'Items count on 992px-1200px', 'oktan' ),
		'choices'     => array(
			'3' => '3',
			'4' => '4',
			'2' => '2',
			'5' => '5',
			'6' => '6',
			'1' => '1',
		
		),
		'no-validate' => false,
	),
	'responsive_sm' => array(
		'type'        => 'select',
		'value'       => '3',
		'label'       => esc_html__( 'Items count on 768px-992px', 'oktan' ),
		'choices'     => array(
			'3' => '3',
			'2' => '2',
			'1' => '1',
			'4' => '4',
			'5' => '5',
			'6' => '6',
		
		),
		'no-validate' => false,
	),
	'responsive_xs' => array(
		'type'        => 'select',
		'value'       => '2',
		'label'       => esc_html__( 'Items count on ', 'oktan' ) . '>' . esc_html__( '768px', 'oktan' ),
		'choices'     => array(
			'2' => '2',
			'1' => '1',
			'3' => '3',
			'4' => '4',
			'5' => '5',
			'6' => '6',
		
		),
		'no-validate' => false,
	),
	'margin'        => array(
		'type'        => 'select',
		'value'       => '30',
		'label'       => esc_html__( 'Margin between items', 'oktan' ),
		'choices'     => array(
			'30' => '30px',
			'0'  => '0px',
			'5'  => '5px',
			'10' => '10px',
			'15' => '15px',
			'20' => '20px',
		
		),
		'no-validate' => false,
	),
);