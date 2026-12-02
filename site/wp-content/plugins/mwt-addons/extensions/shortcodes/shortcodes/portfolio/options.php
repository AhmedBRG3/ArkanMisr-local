<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$portfolio = fw()->extensions->get( 'portfolio' );
if ( empty( $portfolio ) ) {
	return;
}

$ext_portfolio_settings = fw()->extensions->get( 'portfolio' )->get_settings();
$taxonomy = $ext_portfolio_settings['taxonomy_name'];

$options = array(
	'layout'        => array(
		'label'   => esc_html__( 'Portfolio Layout', 'oktan' ),
		'desc'    => esc_html__( 'Choose projects layout', 'oktan' ),
		'value'   => 'isotope',
		'type'    => 'select',
		'choices' => array(
			'carousel' => esc_html__( 'Carousel', 'oktan' ),
			'isotope'  => esc_html__( 'Masonry Grid', 'oktan' ),
		)
	),
	'item_layout'   => array(
		'label'   => esc_html__( 'Item layout', 'oktan' ),
		'desc'    => esc_html__( 'Choose Item layout', 'oktan' ),
		'value'   => 'item-regular',
		'type'    => 'select',
		'choices' => array(
			'item-regular'  => esc_html__( 'Regular (just image)', 'oktan' ),
			'item-regular2'  => esc_html__( 'Regular2 (just image)', 'oktan' ),
			'item-title'    => esc_html__( 'Image with title', 'oktan' ),
			'item-extended' => esc_html__( 'Image with title and excerpt', 'oktan' ),
		)
	),
	'number'        => array(
		'type'       => 'slider',
		'value'      => 6,
		'properties' => array(
			'min'  => 1,
			'max'  => 120,
			'step' => 1, // Set slider step. Always > 0. Could be fractional.

		),
		'label'      => esc_html__( 'Items number', 'oktan' ),
		'desc'       => esc_html__( 'Number of portfolio projects tu display', 'oktan' ),
	),
	'margin'        => array(
		'label'   => esc_html__( 'Horizontal item margin (px)', 'oktan' ),
		'desc'    => esc_html__( 'Select horizontal item margin', 'oktan' ),
		'value'   => '30',
		'type'    => 'select',
		'choices' => array(
			'0'  => esc_html__( '0', 'oktan' ),
			'1'  => esc_html__( '1px', 'oktan' ),
			'2'  => esc_html__( '2px', 'oktan' ),
			'10' => esc_html__( '10px', 'oktan' ),
			'30' => esc_html__( '30px', 'oktan' ),
		)
	),
	'responsive_lg' => array(
		'label'   => esc_html__( 'Columns on wide screens', 'oktan' ),
		'desc'    => esc_html__( 'Select items number on wide screens (>1200px)', 'oktan' ),
		'value'   => '4',
		'type'    => 'select',
		'choices' => array(
			'1' => esc_html__( '1', 'oktan' ),
			'2' => esc_html__( '2', 'oktan' ),
			'3' => esc_html__( '3', 'oktan' ),
			'4' => esc_html__( '4', 'oktan' ),
			'6' => esc_html__( '6', 'oktan' ),
		)
	),
	'responsive_md' => array(
		'label'   => esc_html__( 'Columns on middle screens', 'oktan' ),
		'desc'    => esc_html__( 'Select items number on middle screens (>992px)', 'oktan' ),
		'value'   => '3',
		'type'    => 'select',
		'choices' => array(
			'1' => esc_html__( '1', 'oktan' ),
			'2' => esc_html__( '2', 'oktan' ),
			'3' => esc_html__( '3', 'oktan' ),
			'4' => esc_html__( '4', 'oktan' ),
			'6' => esc_html__( '6', 'oktan' ),
		)
	),
	'responsive_sm' => array(
		'label'   => esc_html__( 'Columns on small screens', 'oktan' ),
		'desc'    => esc_html__( 'Select items number on small screens (>768px)', 'oktan' ),
		'value'   => '2',
		'type'    => 'select',
		'choices' => array(
			'1' => esc_html__( '1', 'oktan' ),
			'2' => esc_html__( '2', 'oktan' ),
			'3' => esc_html__( '3', 'oktan' ),
			'4' => esc_html__( '4', 'oktan' ),
			'6' => esc_html__( '6', 'oktan' ),
		)
	),
	'responsive_xs' => array(
		'label'   => esc_html__( 'Columns on extra small screens', 'oktan' ),
		'desc'    => esc_html__( 'Select items number on extra small screens (<767px)', 'oktan' ),
		'value'   => '1',
		'type'    => 'select',
		'choices' => array(
			'1' => esc_html__( '1', 'oktan' ),
			'2' => esc_html__( '2', 'oktan' ),
			'3' => esc_html__( '3', 'oktan' ),
			'4' => esc_html__( '4', 'oktan' ),
			'6' => esc_html__( '6', 'oktan' ),
		)
	),
	'nav'           => array(
		'type'         => 'switch',
		'value'        => 'false',
		'label'        => esc_html__( 'Show Navigation', 'oktan' ),
		'left-choice'  => array(
			'value' => 'false',
			'label' => esc_html__( 'No', 'oktan' ),
		),
		'right-choice' => array(
			'value' => 'true',
			'label' => esc_html__( 'Yes', 'oktan' ),
		),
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
	'show_filters'  => array(
		'type'         => 'switch',
		'value'        => false,
		'label'        => esc_html__( 'Show filters', 'oktan' ),
		'desc'         => esc_html__( 'Hide or show categories filters', 'oktan' ),
		'left-choice'  => array(
			'value' => false,
			'label' => esc_html__( 'No', 'oktan' ),
		),
		'right-choice' => array(
			'value' => true,
			'label' => esc_html__( 'Yes', 'oktan' ),
		),
	),
	'cat' => array(
		'type'  => 'multi-select',
		'label' => esc_html__('Select categories', 'oktan'),
		'desc'  => esc_html__('You can select one or more categories', 'oktan'),
		'population' => 'taxonomy',
		'source' => $taxonomy,
		'prepopulate' => 100,
		'limit' => 100,
	)
);