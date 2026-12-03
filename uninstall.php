<?php
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

wp_clear_scheduled_hook( 'puc_cron_check_updates-sunrise' );
delete_site_option( 'external_updates-sunrise' );

if ( is_multisite() ) {
	return;
}
delete_option( 'sunrise_control_environment' );

foreach ( get_option( 'sunrise_job_ids', array() ) as $id ) {
	wp_clear_scheduled_hook( 'sunrise_run_job', array( $id ) );
}

global $wpdb;
delete_metadata( 'user', 0, 'sunrise_migration_draft', '', true );
delete_metadata( 'user', 0, 'sunrise_migration_pair_pending', '', true );
wp_unschedule_hook( 'sunrise_check_in' );
wp_unschedule_hook( 'sunrise_wake_check_in' );
	wp_clear_scheduled_hook( 'sunrise_error_report' );
	delete_option( 'sunrise_error_report_retry_at' );
	wp_clear_scheduled_hook( 'sunrise_administrator_report' );
delete_metadata( 'user', 0, 'sunrise_file_pruned_at', '', true );
foreach ( array( 'sunrise_administrator_', 'sunrise_changelog_cache_', 'sunrise_manual_update_', 'sunrise_manual_guard_', 'sunrise_job_', 'sunrise_routine_check_in_', 'sunrise_connections_', 'sunrise_snapshot_', 'sunrise_error_ack_', 'sunrise_last_job_', 'sunrise_database_job_', 'sunrise_migration_nonce_', '_transient_sunrise_notice_', '_transient_timeout_sunrise_notice_' ) as $prefix ) {
	$names = $wpdb->get_col( $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( $prefix ) . '%' ) );
	foreach ( $names as $name ) {
		delete_option( $name );
	}
}
foreach ( array( 'sunrise_agent_interval', 'sunrise_agent_log', 'sunrise_agent_log_version', 'sunrise_hourly_update_at', 'sunrise_hourly_update_attempts', 'sunrise_automatic_update_failures', 'sunrise_automatic_update_activity', 'sunrise_error_groups', 'sunrise_error_capture_lock', 'sunrise_installation', 'sunrise_agents', 'sunrise_agent', 'sunrise_agent_pause', 'sunrise_agent_revoked', 'sunrise_reconnect_errors', 'sunrise_agent.lock', 'sunrise_policy', 'sunrise_last_refresh', 'sunrise_queue.lock', 'sunrise_worker.lock', 'sunrise_policy.lock', 'sunrise_migration_pairs', 'sunrise_database_active', 'sunrise_database_last', 'sunrise_migrations_retired_0310', 'sunrise_control_reauth_required' ) as $name ) {
	delete_option( $name );
}
