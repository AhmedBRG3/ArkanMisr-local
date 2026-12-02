<?php

if ( !function_exists( 'oktan_unyson_option_responsive_options_array' ) ) :
	function oktan_unyson_option_responsive_options_array() {
		return array(
			'hidden-xs' => array(
				'type'  => 'switch',
				'value' => '',
				'label' => esc_html__('Hide on Extra small screens (below 576px)', 'oktan'),
				'left-choice' => array(
					'value' => '',
					'label' => esc_html__('Show', 'oktan'),
				),
				'right-choice' => array(
					'value' => 'hidden-xs',
					'label' => esc_html__('Hide', 'oktan'),
				),
			),
			'hidden-sm' => array(
				'type'  => 'switch',
				'value' => '',
				'label' => esc_html__('Hide on Small screens (between 576px and 767px)', 'oktan'),
				'left-choice' => array(
					'value' => '',
					'label' => esc_html__('Show', 'oktan'),
				),
				'right-choice' => array(
					'value' => 'hidden-sm',
					'label' => esc_html__('Hide', 'oktan'),
				),
			),
			'hidden-md' => array(
				'type'  => 'switch',
				'value' => '',
				'label' => esc_html__('Hide on Medium screens (between 768px and 991px)', 'oktan'),
				'left-choice' => array(
					'value' => '',
					'label' => esc_html__('Show', 'oktan'),
				),
				'right-choice' => array(
					'value' => 'hidden-md',
					'label' => esc_html__('Hide', 'oktan'),
				),
			),
			'hidden-lg' => array(
				'type'  => 'switch',
				'value' => '',
				'label' => esc_html__('Hide on Large screens (between 992px and 1199px)', 'oktan'),
				'left-choice' => array(
					'value' => '',
					'label' => esc_html__('Show', 'oktan'),
				),
				'right-choice' => array(
					'value' => 'hidden-lg',
					'label' => esc_html__('Hide', 'oktan'),
				),
			),
			'hidden-xl' => array(
				'type'  => 'switch',
				'value' => '',
				'label' => esc_html__('Hide on Extra Large screens (above 1200px)', 'oktan'),
				'left-choice' => array(
					'value' => '',
					'label' => esc_html__('Show', 'oktan'),
				),
				'right-choice' => array(
					'value' => 'hidden-xl',
					'label' => esc_html__('Hide', 'oktan'),
				),
			),
		);
	}
endif; //oktan_unyson_option_responsive_options_array

if ( ! function_exists( 'oktan_get_unyson_icon_type_v2_array_for_special_heading' ) ) :
	function oktan_get_unyson_icon_type_v2_array_for_special_heading( $atts, $key ) {

		if ( !defined( 'FW' ) ) {
			return false;
		}
		if ( empty( $atts['headings'][$key]['heading_icon'] ) ) {
			return false;
		}
		$icon_array = $atts['headings'][$key]['heading_icon'];
		$icon_html  = '';
		$icon_type = false;
		if ( $icon_array['type'] === 'icon-font' ) {
			if($icon_array['icon-class'] !== '') {
				$icon_html = '<i class="' . $icon_array['icon-class'] . '"></i>';
				$icon_type = 'icon';
			}
		} elseif ($icon_array['type'] === 'custom-upload') {
			$icon_html = '<img src="' . $icon_array['url'] . '" alt="' . esc_attr( $atts['headings'][$key]['heading_text'] ) . '" class="special-heading-image">';
			$icon_type = 'image';
		}
		return array(
			'icon_html' => $icon_html,
			'icon_type' => $icon_type,
		);
	}
endif; //oktan_get_unyson_icon_type_v2_array_for_special_heading

if ( !function_exists( 'oktan_unyson_options_get_divider_css_classes' ) ) :
	function oktan_unyson_options_get_divider_css_classes( $options ) {
		$css_class = '';
		$css_class .= ( $options['all'] !== '' ) ? ' divider-' . $options['all'] : '';
		$css_class .= ( $options['sm'] !== '' ) ? ' divider-sm-' . $options['sm'] : '';
		$css_class .= ( $options['md'] !== '' ) ? ' divider-md-' . $options['md'] : '';
		$css_class .= ( $options['lg'] !== '' ) ? ' divider-lg-' . $options['lg'] : '';
		$css_class .= ( $options['xl'] !== '' ) ? ' divider-xl-' . $options['xl'] : '';

		return trim ( $css_class );
	}
endif; //oktan unyson_options_get_responsive_css_classes

if ( !function_exists( 'oktan_unyson_options_get_responsive_css_classes' ) ) :
	function oktan_unyson_options_get_responsive_css_classes( $options ) {
		$css_class = '';
		$css_class .= ( !empty( $options['hidden_xs'] ) ) ? ' ' . $options['hidden_xs'] : '';
		$css_class .= ( !empty( $options['hidden_sm'] ) ) ? ' ' . $options['hidden_sm'] : '';
		$css_class .= ( !empty( $options['hidden_md'] ) ) ? ' ' . $options['hidden_md'] : '';
		$css_class .= ( !empty( $options['hidden_lg'] ) ) ? ' ' . $options['hidden_lg'] : '';
		$css_class .= ( !empty( $options['hidden_xl'] ) ) ? ' ' . $options['hidden_xl'] : '';
		return trim ( $css_class );
	}
endif; //oktan_unyson_options_get_responsive_css_classes

if ( !function_exists( 'oktan_unyson_option_get_backgrounds_array' ) ) :
	function oktan_unyson_option_get_backgrounds_array() {
		return array(
			''         => esc_html__( 'Transparent (No Background)', 'oktan' ),
			'ls'  => esc_html__( 'Light', 'oktan' ),
			'ls ms'  => esc_html__( 'Grey', 'oktan' ),
			'ds'       => esc_html__( 'Dark', 'oktan' ),
			'ds ms'    => esc_html__( 'Dark Grey', 'oktan' ),
			'cs'       => esc_html__( 'Main color', 'oktan' ),
			'cs cs2'   => esc_html__( 'Second Main color', 'oktan' ),
			'cs cs3'   => esc_html__( 'Third Main color', 'oktan' ),
			'bordered' => esc_html__( 'Transparent background with border', 'oktan' ),
		);
	}
endif; //oktan_unyson_option_get_backgrounds_array

if ( ! function_exists( 'oktan_get_unyson_icon_type_v2_array' ) ) :
	function oktan_get_unyson_icon_type_v2_array( $atts, $key ) {
		if ( !defined( 'FW' ) ) {
			return array(
				'icon_html' => '',
				'icon_type' => false,
			);
		}
		$icon_array = $atts[$key];
		$icon_html  = '';
		$icon_type = false;
		if ( $icon_array['type'] === 'icon-font' ) {
			if($icon_array['icon-class'] !== '') {
				$icon_html = '<i class="' . $icon_array['icon-class'] . '"></i>';
				$icon_type = 'icon';
			}
		} elseif ($icon_array['type'] === 'custom-upload') {
			$icon_html = '<img src="' . $icon_array['url'] . '" alt="' . esc_attr( $icon_array['type'] ) . '" class="special-heading-image">';
			$icon_type = 'image';
		}
		return array(
			'icon_html' => $icon_html,
			'icon_type' => $icon_type,
		);
	}
endif; //oktan_get_unyson_icon_type_v2_array

if ( ! function_exists( 'oktan_get_unyson_icon_styled_class' ) ) :
	function oktan_get_unyson_icon_styled_class( $atts ) {
		if ( !defined( 'FW' ) ) {
			return '';
		}
		$class = $atts['icon_font_size'];
		$style_cololr_divider = ' ';

		//check if is bg- icon_style
		if( strstr( $atts['icon_style'], 'bg-' ) ) {
			//main colors
			$atts['icon_color'] = str_replace( 'color-main', 'maincolor', $atts['icon_color'] );
			//darkgrey colors
			$atts['icon_color'] = str_replace( 'color-', '', $atts['icon_color'] );

			$style_cololr_divider = '';
		}

		return trim( $class . ' ' . $atts['icon_style'] . $style_cololr_divider . $atts['icon_color'] );
	}
endif; //oktan_get_unyson_icon_styled_class


//set option for wp-scss plugin
if ( !function_exists( 'oktan_action_after_switch_theme_set_wp_scss_directories_options' ) ) :
	function oktan_action_after_switch_theme_set_wp_scss_directories_options() {
		$my_theme = wp_get_theme();
		$my_theme_name = $my_theme->get('Name');
		if ( $my_theme_name !== 'Oktan' ) {
			$wpscss_options = array(
				'scss_dir' => '',
				'css_dir' => '/css/'
			);
			update_option( 'wpscss_options', $wpscss_options );
		}

	}
endif;
add_action('after_switch_theme', 'oktan_action_after_switch_theme_set_wp_scss_directories_options');
