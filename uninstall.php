<?php
/**
 * Aftercare uninstall: removes tables, options and cron events unless the
 * user checked "keep data on uninstall" in settings.
 */

// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- one-off cleanup of the plugin's own tables and options at uninstall; caching is meaningless here.

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$aftercare_settings = get_option( 'aftercare_settings', array() );
if ( is_array( $aftercare_settings ) && ! empty( $aftercare_settings['keep_data_on_uninstall'] ) ) {
	return;
}

global $wpdb;

$aftercare_prefix = $wpdb->prefix . 'aftercare_';
foreach ( array( 'vitals_samples', 'ledger_events', 'incidents', 'reports', 'errors', 'rum_buffer' ) as $aftercare_table ) {
	$wpdb->query( "DROP TABLE IF EXISTS {$aftercare_prefix}{$aftercare_table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.SchemaChange, PluginCheck.Security.DirectDB.UnescapedDBParameter -- both parts are built from $wpdb->prefix and a hardcoded list; no user input.
}

delete_option( 'aftercare_settings' );
delete_option( 'aftercare_schema_version' );
delete_option( 'aftercare_cron_last_run' );
delete_option( 'aftercare_plugin_versions' );
delete_option( 'aftercare_rum_buffer' ); // Buffer option used up to 1.1.0.
delete_option( 'aftercare_onboarding_dismissed' );
delete_option( 'aftercare_activated_at' );
delete_option( 'aftercare_review_request' );
delete_option( 'aftercare_lab_last_error' );
delete_option( 'aftercare_lab_last_success' );
delete_option( 'aftercare_lab_pending' );
delete_option( 'aftercare_lab_change_count' );
delete_option( 'aftercare_availability_state' );
delete_option( 'aftercare_availability_loopback' );

// Transients (CrUX caches and the RUM rate limit).
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_aftercare\\_%' OR option_name LIKE '\\_transient\\_timeout\\_aftercare\\_%'" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery

wp_clear_scheduled_hook( 'aftercare_daily_tasks' );
wp_clear_scheduled_hook( 'aftercare_weekly_digest' );
wp_clear_scheduled_hook( 'aftercare_hourly_tasks' );
wp_unschedule_hook( 'aftercare_lab_url' );
wp_unschedule_hook( 'aftercare_lab_change_check' );
wp_unschedule_hook( 'aftercare_availability_confirm' );
