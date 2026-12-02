<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

//get button to add in a teaser:
$button         = fw_ext( 'shortcodes' )->get_shortcode( 'button' );
$button_options = $button->get_options();
unset( $button_options['link'] );
unset( $button_options['target'] );

$options = array(
	'counter_options' => array(
		'type'    => 'group',
		'options' => array(
			'number'                  => array(
				'type'  => 'text',
				'value' => 10,
				'label' => esc_html__( 'Count To Number', 'oktan' ),
				'desc'  => esc_html__( 'Choose value to count to', 'oktan' ),
			),
			'counter_additional_text' => array(
				'type'  => 'text',
				'value' => '',
				'label' => esc_html__( 'Add some text after counter', 'oktan' ),
				'desc'  => esc_html__( 'You can add "+", "%", decimal values etc.', 'oktan' ),
			),
			'speed'                   => array(
				'type'       => 'slider',
				'value'      => 1000,
				'properties' => array(
					'min'  => 500,
					'max'  => 5000,
					'step' => 100,
				),
				'label'      => esc_html__( 'Counter Speed (counter teaser only)', 'oktan' ),
				'desc'       => esc_html__( 'Choose counter speed (in milliseconds)', 'oktan' ),
			),
		),
	),
	'style'   => array(
		'type'    => 'select',
		'label'   => esc_html__('Box Style', 'oktan'),
		'choices' => array(
			'top' => esc_html__('Icon above title', 'oktan'),
			'left' => esc_html__('Icon to the left of title', 'oktan'),
			'right' => esc_html__('Icon to the right of title', 'oktan')
		)
	),
	'background_color' => array(
		'type'    => 'select',
		'value'   => '',
		'label'   => esc_html__( 'Background color', 'oktan' ),
		'desc'    => esc_html__( 'Select background color', 'oktan' ),
		'help'    => esc_html__( 'Select one of predefined background types', 'oktan' ),
		'choices' => oktan_unyson_option_get_backgrounds_array(),
	),
	'icon'    => array(
		'type'  => 'icon-v2',
		'label' => esc_html__('Choose an Icon', 'oktan'),
	),
	'icon_style' => array(
		'type'    => 'image-picker',
		'value'   => '',
		'label'   => esc_html__( 'Icon Style', 'oktan' ),
		'desc'    => esc_html__( 'Select one of predefined icon styles.', 'oktan' ),
		'choices' => array(
			'' => fw_get_template_customizations_directory_uri() . '/extensions/shortcodes/shortcodes/icon-box/static/img/1.png',
			'bordered' => fw_get_template_customizations_directory_uri() . '/extensions/shortcodes/shortcodes/icon-box/static/img/2.png',
			'rounded bordered' => fw_get_template_customizations_directory_uri() . '/extensions/shortcodes/shortcodes/icon-box/static/img/3.png',
			'round bordered' => fw_get_template_customizations_directory_uri() . '/extensions/shortcodes/shortcodes/icon-box/static/img/4.png',
			'bg-' => fw_get_template_customizations_directory_uri() . '/extensions/shortcodes/shortcodes/icon-box/static/img/5.png',
			'rounded bg-' => fw_get_template_customizations_directory_uri() . '/extensions/shortcodes/shortcodes/icon-box/static/img/6.png',
			'round bg-' => fw_get_template_customizations_directory_uri() . '/extensions/shortcodes/shortcodes/icon-box/static/img/7.png',
		),
		'blank' => false,
	),
	'icon_color' => array(
		'type'    => 'select',
		'label'   => esc_html__('Icon color', 'oktan'),
		'value' => 'color-main',
		'choices' => array(
			''            => esc_html__( 'Dark Color', 'oktan' ),
			'color-main'  => esc_html__( 'Color Main', 'oktan' ),
			'color-main2' => esc_html__( 'Color Main 2', 'oktan' ),
			'color-light'  => esc_html__( 'Light Color', 'oktan' ),
			'color-grey'  => esc_html__( 'Grey Color', 'oktan' ),
		),
	),
	'icon_font_size' => array(
		'type'    => 'select',
		'label'   => esc_html__('Icon Font Size', 'oktan'),
		'value'   => 'fs-20',
		'choices' => array(
			'' => esc_html__('Inherit', 'oktan'),
			'fs-12' => esc_html__('12px', 'oktan'),
			'fs-14' => esc_html__('14px', 'oktan'),
			'fs-16' => esc_html__('16px', 'oktan'),
			'fs-18' => esc_html__('18px', 'oktan'),
			'fs-20' => esc_html__('20px', 'oktan'),
			'fs-24' => esc_html__('24px', 'oktan'),
			'fs-28' => esc_html__('28px', 'oktan'),
			'fs-32' => esc_html__('32px', 'oktan'),
			'fs-36' => esc_html__('36px', 'oktan'),
			'fs-40' => esc_html__('40px', 'oktan'),
			'fs-50' => esc_html__('50px', 'oktan'),
			'fs-56' => esc_html__('56px', 'oktan'),
		),
	),
	'title'   => array(
		'type'  => 'text',
		'label' => esc_html__( 'Title of the Box', 'oktan' ),
	),
	'content' => array(
		'type'  => 'textarea',
		'label' => esc_html__( 'Content', 'oktan' ),
		'desc'  => esc_html__( 'Enter the desired content', 'oktan' ),
	),
	'text_align' => array(
		'type'    => 'select',
		'label'   => esc_html__('Text alignment', 'oktan'),
		'value'   => 'text-left',
		'choices' => array(
			'text-left' => esc_html__('Left', 'oktan'),
			'text-center' => esc_html__('Center', 'oktan'),
			'text-right' => esc_html__('Right', 'oktan'),
		),
	),
	'link'   => array(
		'type'  => 'text',
		'label' => esc_html__( 'Optional teaser link', 'oktan' ),
	),
	'class'   => array(
		'type'  => 'text',
		'label' => esc_html__( 'Optional additional CSS class', 'oktan' ),
	),
	'pattern' => array(
		'type'         => 'switch',
		'label'        => esc_html__( 'Add pattern', 'oktan' ),
		'desc'         => esc_html__( 'Add a pattern to the counter near the counting number', 'oktan' ),
		'left-choice'  => array(
			'value' => true,
			'label' => esc_html__( 'Yes', 'oktan' ),
		),
		'right-choice' => array(
			'value' => false,
			'label' => esc_html__( 'No', 'oktan' ),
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
					'value' => '',
					'label' => esc_html__( 'No', 'oktan' ),
				),
				'right-choice' => array(
					'value' => 'button',
					'label' => esc_html__( 'Yes', 'oktan' ),
				),
			),
		),
		'choices' => array(
			''       => array(),
			'button' => $button_options,
		),
	)
);