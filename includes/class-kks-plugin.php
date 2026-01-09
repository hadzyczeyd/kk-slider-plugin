<?php
if ( ! defined( 'ABSPATH' ) ) exit;

final class KKS_Plugin {
	private static $instance = null;

	public $assets;
	public $shortcode;
	public $admin;

	public static function instance() {
		if ( self::$instance === null ) self::$instance = new self();
		return self::$instance;
	}

	public static function activate() {
		if ( get_option( kks_option_key(), null ) === null ) {
			add_option( kks_option_key(), kks_defaults(), '', false );
		}
	}

	private function __construct() {
		$this->assets    = new KKS_Assets();
		$this->shortcode = new KKS_Shortcode( $this->assets );

		if ( is_admin() ) {
			$this->admin = new KKS_Admin();
		}
	}
}
