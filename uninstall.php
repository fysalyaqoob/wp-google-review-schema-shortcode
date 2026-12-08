<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package schemapull-review-schema-shortcode-for-google-places
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Clean up plugin transients on uninstall.
$wpdb->query(
	$wpdb->prepare(
		"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
		$wpdb->esc_like( '_transient_schemapull_place_' ) . '%',
		$wpdb->esc_like( '_transient_timeout_schemapull_place_' ) . '%'
	)
);
