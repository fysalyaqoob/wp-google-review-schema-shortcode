<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package wp-google-review-schema-shortcode
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

$wpdb->query(
	$wpdb->prepare(
		"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
		$wpdb->esc_like( '_transient_grss_place_' ) . '%',
		$wpdb->esc_like( '_transient_timeout_grss_place_' ) . '%'
	)
);
