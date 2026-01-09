<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function kks_option_key() {
	return 'kks_settings';
}

function kks_defaults() {
	return array(
		// General
		'autoplay'   => 1,
		'interval'   => 6000,
		'height'     => 380,  // px (dio ekrana, ne full)
		'radius'     => 18,   // px
		'max_width'  => 1100, // px
		'gap'        => 28,   // px
		'show_dots'  => 1,
		'pause_hover'=> 1,

		// Slides
		'slides' => array(
			array(
				'title'       => 'Nova knjiga',
				'text'        => 'Otkrij priču koja ostaje.',
				'button_text' => 'Pogledaj Shop',
				'button_url'  => '/shop/',
				'image_url'   => '',
				'grad_start'  => '#b7791f',
				'grad_end'    => '#0b1220',
			),
		),
	);
}

function kks_get_settings() {
	$opt = get_option( kks_option_key(), array() );
	if ( ! is_array( $opt ) ) $opt = array();
	return array_replace_recursive( kks_defaults(), $opt );
}

function kks_is_hex_color( $v ) {
	return is_string( $v ) && preg_match( '/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', $v );
}
