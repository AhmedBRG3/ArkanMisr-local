<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$cfg = array();

$cfg['page_builder'] = array(
	'title'       => esc_html__( 'Section Title', 'oktan' ),
	'description' => esc_html__( 'Add a title for section', 'oktan' ),
	'tab'         => esc_html__( 'Content Elements', 'oktan' )
);