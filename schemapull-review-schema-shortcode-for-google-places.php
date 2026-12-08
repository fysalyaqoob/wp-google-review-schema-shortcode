<?php
/**
 * Plugin Name: SchemaPull – Review Schema Shortcode for Google Places
 * Plugin URI:  https://github.com/fysalyaqoob/wp-google-review-schema-shortcode
 * Description: Lightweight shortcode that outputs cached LocalBusiness and optional WebApplication JSON-LD schema from the Google Places API.
 * Version:     1.0.0
 * Author:      Faisal Yaqoob
 * Author URI:  https://www.fysalyaqoob.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: schemapull-review-schema-shortcode-for-google-places
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SCHEMAPULL_VERSION', '1.0.0' );
define( 'SCHEMAPULL_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

require_once SCHEMAPULL_PLUGIN_DIR . 'includes/shortcode-handler.php';

SchemaPull_Shortcode::init();
