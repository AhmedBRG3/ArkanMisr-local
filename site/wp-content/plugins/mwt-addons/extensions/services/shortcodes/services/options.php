<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$ext_services_settings = fw() -> extensions -> get( 'services' ) -> get_settings();
$taxonomy              = $ext_services_settings['taxonomy_name'];

$options = array(
	'number'        => array(
		'type'       => 'slider',
		'value'      => 6,
		'properties' => array(
			'min'  => 1,
			'max'  => 121,
			'step' => 1, // Set slider step. Always > 0. Could be fractional.
		
		),
		'label'      => esc_html__( 'Items number', 'mwt' ),
		'desc'       => esc_html__( 'Number of posts to display', 'mwt' ),
	),
	'margin'        => array(
		'label'   => esc_html__( 'Horizontal item margin (px)', 'mwt' ),
		'desc'    => esc_html__( 'Select horizontal item margin', 'mwt' ),
		'value'   => '30',
		'type'    => 'select',
		'choices' => array(
			'0'  => esc_html__( '0', 'mwt' ),
			'1'  => esc_html__( '1px', 'mwt' ),
			'2'  => esc_html__( '2px', 'mwt' ),
			'10' => esc_html__( '10px', 'mwt' ),
			'30' => esc_html__( '30px', 'mwt' ),
		)
	),
	'layout'        => array(
		'label'   => esc_html__( 'Layout', 'mwt' ),
		'desc'    => esc_html__( 'Choose layout', 'mwt' ),
		'value'   => 'carousel',
		'type'    => 'select',
		'choices' => array(
			'carousel' => esc_html__( 'Carousel', 'mwt' ),
			'isotope'  => esc_html__( 'Masonry Grid', 'mwt' ),
			'tiled'    => esc_html__( 'Tiled Grid', 'mwt' ),
		)
	),
	'item_style'    => array(
		'label'   => esc_html__( 'Style item', 'mwt' ),
		'desc'    => esc_html__( 'Choose item style', 'mwt' ),
		'value'   => 'loop-item',
		'type'    => 'select',
		'choices' => array(
			'loop-item'  => esc_html__( 'Icon Style 1', 'mwt' ),
			'loop-item2' => esc_html__( 'Icon Style 2', 'mwt' ),
			'loop-item3' => esc_html__( 'Image Style', 'mwt' ),
			'loop-item4' => esc_html__( 'Image And Icon Style', 'mwt' ),
		
		)
	),
	'align'         => array(
		'label'   => esc_html__( 'Align Text', 'mwt' ),
		'desc'    => esc_html__( 'Choose text align', 'mwt' ),
		'value'   => 'text-sm-left text-center',
		'type'    => 'select',
		'choices' => array(
			'text-center'               => esc_html__( 'Center', 'mwt' ),
			'text-sm-left text-center'  => esc_html__( 'Left', 'mwt' ),
			'text-sm-right text-center' => esc_html__( 'Right', 'mwt' ),
		)
	),
	'responsive_lg' => array(
		'label'   => esc_html__( 'Columns on large screens', 'mwt' ),
		'desc'    => esc_html__( 'Select items number on wide screens (>1200px)', 'mwt' ),
		'value'   => '4',
		'type'    => 'select',
		'choices' => array(
			'1' => esc_html__( '1', 'mwt' ),
			'2' => esc_html__( '2', 'mwt' ),
			'3' => esc_html__( '3', 'mwt' ),
			'4' => esc_html__( '4', 'mwt' ),
			'6' => esc_html__( '6', 'mwt' ),
		)
	),
	'responsive_md' => array(
		'label'   => esc_html__( 'Columns on middle screens', 'mwt' ),
		'desc'    => esc_html__( 'Select items number on middle screens (>992px)', 'mwt' ),
		'value'   => '3',
		'type'    => 'select',
		'choices' => array(
			'1' => esc_html__( '1', 'mwt' ),
			'2' => esc_html__( '2', 'mwt' ),
			'3' => esc_html__( '3', 'mwt' ),
			'4' => esc_html__( '4', 'mwt' ),
			'6' => esc_html__( '6', 'mwt' ),
		)
	),
	'responsive_sm' => array(
		'label'   => esc_html__( 'Columns on small screens', 'mwt' ),
		'desc'    => esc_html__( 'Select items number on small screens (>768px)', 'mwt' ),
		'value'   => '2',
		'type'    => 'select',
		'choices' => array(
			'1' => esc_html__( '1', 'mwt' ),
			'2' => esc_html__( '2', 'mwt' ),
			'3' => esc_html__( '3', 'mwt' ),
			'4' => esc_html__( '4', 'mwt' ),
			'6' => esc_html__( '6', 'mwt' ),
		)
	),
	'responsive_xs' => array(
		'label'   => esc_html__( 'Columns on extra small screens', 'mwt' ),
		'desc'    => esc_html__( 'Select items number on extra small screens (<767px)', 'mwt' ),
		'value'   => '1',
		'type'    => 'select',
		'choices' => array(
			'1' => esc_html__( '1', 'mwt' ),
			'2' => esc_html__( '2', 'mwt' ),
			'3' => esc_html__( '3', 'mwt' ),
			'4' => esc_html__( '4', 'mwt' ),
			'6' => esc_html__( '6', 'mwt' ),
		)
	),
	'show_filters'  => array(
		'type'         => 'switch',
		'value'        => false,
		'label'        => esc_html__( 'Show filters', 'mwt' ),
		'desc'         => esc_html__( 'Hide or show categories filters', 'mwt' ),
		'left-choice'  => array(
			'value' => false,
			'label' => esc_html__( 'No', 'mwt' ),
		),
		'right-choice' => array(
			'value' => true,
			'label' => esc_html__( 'Yes', 'mwt' ),
		),
	),
	'cat'           => array(
		'type'        => 'multi-select',
		'label'       => esc_html__( 'Select categories', 'mwt' ),
		'desc'        => esc_html__( 'You can select one or more categories', 'mwt' ),
		'population'  => 'taxonomy',
		'source'      => $taxonomy,
		'prepopulate' => 10,
		'limit'       => 100,
	)
);