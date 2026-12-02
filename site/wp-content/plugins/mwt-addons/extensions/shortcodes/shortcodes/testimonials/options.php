<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'layout'       => array(
		'label'   => esc_html__( 'Choose testimonials layout', 'oktan' ),
		'type'    => 'select',
		'value'   => '1',
		'choices' => array(
			'1' => esc_html__( 'Default', 'oktan' ),
			'2' => esc_html__( 'Second', 'oktan' ),
			'3' => esc_html__( 'Third', 'oktan' ),
		),
	),
	'testimonials' => array(
		'label'         => esc_html__( 'Testimonials', 'oktan' ),
		'popup-title'   => esc_html__( 'Add/Edit Testimonial', 'oktan' ),
		'desc'          => esc_html__( 'Here you can add, remove and edit your Testimonials.', 'oktan' ),
		'type'          => 'addable-popup',
		'template'      => '{{=author_name}}',
		'popup-options' => array(
			'content'       => array(
				'label' => esc_html__( 'Quote', 'oktan' ),
				'desc'  => esc_html__( 'Enter the testimonial here', 'oktan' ),
				'type'  => 'textarea',
			),
			'author_avatar' => array(
				'label' => esc_html__( 'Image', 'oktan' ),
				'desc'  => esc_html__( 'Either upload a new, or choose an existing image from your media library', 'oktan' ),
				'type'  => 'upload',
			),
			'author_name'   => array(
				'label' => esc_html__( 'Name', 'oktan' ),
				'desc'  => esc_html__( 'Enter the name of the person to quote', 'oktan' ),
				'type'  => 'text'
			),
			'author_position'   => array(
				'label' => esc_html__( 'Position', 'oktan' ),
				'desc'  => esc_html__( 'Enter the position of the person(only for third testimonials layout)', 'oktan' ),
				'type'  => 'text'
			),
			'author_date'   => array(
				'type'            => 'datetime-picker',
				'value'           => '',
				'label'           => esc_html__( 'Date Of Quote', 'oktan' ),
				'desc'            => esc_html__( 'Set date of quote', 'oktan' ),
				'datetime-picker' => array(
					'format'      => 'd.m.Y',
					// Format datetime.
					'maxDate'     => false,
					// By default there is not maximum date , set a date in the datetime format.
					'minDate'     => false,
					// By default minimum date will be current day, set a date in the datetime format.
					'timepicker'  => false,
					// Show timepicker.
					'datepicker'  => true,
					// Show datepicker.
					'defaultTime' => '12:00'
					// If the input value is empty, timepicker will set time use defaultTime.
				),
			),
		)
	)
);