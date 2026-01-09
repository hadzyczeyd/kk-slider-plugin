<?php
/**
 * Plugin Name: Kuća Knjige Slider
 * Description: Lagan hero slider (tekst lijevo + slika desno + gradient pozadina) preko shortcode-a, sa settings stranicom.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Synergy Design
 * License: GPLv2 or later
 * Text Domain: kuca-knjige-slider
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'KKS_VERSION', '1.0.0' );
define( 'KKS_FILE', __FILE__ );
define( 'KKS_DIR', plugin_dir_path( __FILE__ ) );
define( 'KKS_URL', plugin_dir_url( __FILE__ ) );

require_once KKS_DIR . 'includes/helpers.php';
require_once KKS_DIR . 'includes/class-kks-plugin.php';
require_once KKS_DIR . 'includes/class-kks-assets.php';
require_once KKS_DIR . 'includes/class-kks-shortcode.php';
require_once KKS_DIR . 'includes/class-kks-admin.php';

register_activation_hook( __FILE__, array( 'KKS_Plugin', 'activate' ) );

add_action( 'plugins_loaded', function() {
	// Bootstrap plugin
	KKS_Plugin::instance();
});
