<?php
namespace Sunrise;
defined( 'ABSPATH' ) || exit;

/** Persisted administrator powers only; neither passwords nor complete user records enter reports. */
function administrator_privileges( $caps, $roles = null ) {
 if ( ! is_array( $caps ) ) { return array(); }
 $roles = null === $roles ? wp_roles()->roles : $roles; $all = array();
 foreach ( $caps as $role => $enabled ) { if ( $enabled && isset( $roles[ $role ] ) ) { $all = array_merge( $all, $roles[ $role ]['capabilities'] ); } }
 $all = array_merge( $all, $caps ); $privileges = array();
 foreach ( array( 'administrator', 'promote_users', 'edit_users', 'install_plugins', 'edit_plugins', 'edit_themes', 'update_core' ) as $key ) { if ( ! empty( $all[ $key ] ) ) { $privileges[] = $key; } }
 sort( $privileges ); return $privileges;
}

function administrator_user( $id ) {
 global $wpdb;
 $row = $wpdb->get_row( $wpdb->prepare( "SELECT ID,user_login FROM $wpdb->users WHERE ID=%d", $id ) );
 if ( ! $row ) { return null; }
 $caps = get_user_meta( $id, $wpdb->get_blog_prefix() . 'capabilities', true );
 return array( 'user_id' => (int) $id, 'username' => $row->user_login, 'privileges' => administrator_privileges( $caps ) );
}

function administrator_snapshot() {
 global $wpdb;
 $keys = array( 'administrator', 'promote_users', 'edit_users', 'install_plugins', 'edit_plugins', 'edit_themes', 'update_core' );
 foreach ( wp_roles()->roles as $name => $role ) { if ( administrator_privileges( array( $name => true ) ) ) { $keys[] = $name; } }
 $where = array();
 foreach ( array_unique( $keys ) as $key ) { $where[] = $wpdb->prepare( 'm.meta_value LIKE %s', '%' . $wpdb->esc_like( '"' . $key . '";' ) . '%' ); }
 // Direct metadata reconciliation also catches user-list filters and changes made outside normal hooks.
 $rows = $wpdb->get_results( $wpdb->prepare( "SELECT u.ID,u.user_login,m.meta_value FROM $wpdb->users u JOIN $wpdb->usermeta m ON m.user_id=u.ID WHERE m.meta_key=%s AND (" . implode( ' OR ', $where ) . ") AND m.umeta_id=(SELECT min(m2.umeta_id) FROM $wpdb->usermeta m2 WHERE m2.user_id=u.ID AND m2.meta_key=m.meta_key) ORDER BY u.ID LIMIT 501", $wpdb->get_blog_prefix() . 'capabilities' ), ARRAY_A );
 if ( null === $rows || $wpdb->last_error ) { return new \WP_Error( 'sunrise_administrator_snapshot', 'Could not read administrator access.' ); }
 $users = array();
 foreach ( array_slice( $rows, 0, 500 ) as $row ) {
  $caps = @unserialize( $row['meta_value'], array( 'allowed_classes' => false ) );
  $privileges = administrator_privileges( $caps );
  if ( $privileges ) { $users[] = array( 'user_id' => (int) $row['ID'], 'username' => $row['user_login'], 'privileges' => $privileges ); }
 }
 return array( 'users' => $users, 'complete' => count( $rows ) <= 500, 'checked_at' => time() );
}

function administrator_monitor_enabled() { return (bool) get_option( 'sunrise_administrator_monitor_enabled', false ); }
function administrator_queue_report( $delay = 30 ) {
 $at = max( time() + max( 30, (int) $delay ), (int) get_option( 'sunrise_administrator_retry_at', 0 ) );
 $next = wp_next_scheduled( 'sunrise_administrator_report' );
 if ( ! $next || $next < $at - 60 || $next > $at ) { if ( $next ) { wp_unschedule_event( $next, 'sunrise_administrator_report' ); } wp_schedule_single_event( $at, 'sunrise_administrator_report' ); }
}

function administrator_record( $user ) {
 if ( ! $user || ! $user['privileges'] || ! administrator_monitor_enabled() ) { return; }
 $actor = null; $id = get_current_user_id();
 if ( $id ) { $person = get_userdata( $id ); if ( $person ) { $actor = array( 'user_id' => (int) $id, 'username' => $person->user_login ); } }
 $event = array( 'id' => wp_generate_uuid4(), 'user_id' => $user['user_id'], 'username' => $user['username'], 'privileges' => $user['privileges'], 'actor' => $actor, 'occurred_at' => time() );
 if ( add_option( 'sunrise_administrator_event_' . $event['id'], $event, '', false ) ) { $GLOBALS['sunrise_administrator_recorded'][ $user['user_id'] ] = true; administrator_prune_events(); administrator_queue_report(); }
}

function administrator_before_meta( $check, $id, $key, $value ) {
 global $wpdb;
 if ( administrator_monitor_enabled() && $key === $wpdb->get_blog_prefix() . 'capabilities' ) { $GLOBALS['sunrise_administrator_before'][ $id ] = administrator_privileges( get_user_meta( $id, $key, true ) ); }
 return $check;
}
function administrator_after_meta( $meta_id, $id, $key, $value ) {
 global $wpdb;
 if ( $key !== $wpdb->get_blog_prefix() . 'capabilities' || ! isset( $GLOBALS['sunrise_administrator_before'][ $id ] ) ) { return; }
 $before = $GLOBALS['sunrise_administrator_before'][ $id ]; unset( $GLOBALS['sunrise_administrator_before'][ $id ] );
 if ( ! $before ) { administrator_record( administrator_user( $id ) ); }
}
add_filter( 'add_user_metadata', __NAMESPACE__ . '\\administrator_before_meta', 1, 4 );
add_filter( 'update_user_metadata', __NAMESPACE__ . '\\administrator_before_meta', 1, 4 );
add_action( 'added_user_meta', __NAMESPACE__ . '\\administrator_after_meta', 10, 4 );
add_action( 'updated_user_meta', __NAMESPACE__ . '\\administrator_after_meta', 10, 4 );
add_action( 'user_register', function ( $id ) { if ( empty( $GLOBALS['sunrise_administrator_recorded'][ $id ] ) ) { administrator_record( administrator_user( $id ) ); } }, 20, 1 );
add_action( 'updated_option', function ( $key ) { global $wpdb; if ( administrator_monitor_enabled() && $key === $wpdb->get_blog_prefix() . 'user_roles' ) { administrator_queue_report(); } }, 10, 1 );

function administrator_event_rows( $after = 0, $limit = 100 ) {
 global $wpdb;
 return $wpdb->get_results( $wpdb->prepare( "SELECT option_id,option_name,option_value FROM $wpdb->options WHERE option_name LIKE %s AND option_id>%d ORDER BY option_id LIMIT %d", $wpdb->esc_like( 'sunrise_administrator_event_' ) . '%', $after, $limit ), ARRAY_A );
}
function administrator_last_event() { global $wpdb; return (int) $wpdb->get_var( $wpdb->prepare( "SELECT max(option_id) FROM $wpdb->options WHERE option_name LIKE %s", $wpdb->esc_like( 'sunrise_administrator_event_' ) . '%' ) ); }
function administrator_prune_events() {
 global $wpdb;
 $rows = $wpdb->get_results( $wpdb->prepare( "SELECT option_id,option_name,option_value FROM $wpdb->options WHERE option_name LIKE %s ORDER BY option_id DESC LIMIT 1000", $wpdb->esc_like( 'sunrise_administrator_event_' ) . '%' ), ARRAY_A );
 $through = (int) get_option( 'sunrise_administrator_pruned_through', 0 );
 // A bounded second pass catches multiple concurrent grants, rather than trimming just one excess row.
 $excess = count( $rows ) === 1000 ? $wpdb->get_results( $wpdb->prepare( "SELECT option_id,option_name FROM $wpdb->options WHERE option_name LIKE %s AND option_id<%d ORDER BY option_id LIMIT 1000", $wpdb->esc_like( 'sunrise_administrator_event_' ) . '%', (int) end( $rows )['option_id'] ), ARRAY_A ) : array();
 foreach ( $rows as $row ) { $event = maybe_unserialize( $row['option_value'] ); if ( $event['occurred_at'] < time() - 30 * DAY_IN_SECONDS ) { $excess[] = $row; } }
 foreach ( $excess as $row ) { if ( delete_option( $row['option_name'] ) ) { $through = max( $through, (int) $row['option_id'] ); } }
 if ( count( $excess ) >= 1000 ) { administrator_queue_report( 60 ); }
 update_option( 'sunrise_administrator_pruned_through', $through, false );
}

/** Caller owns the shared connection lock. The pending report is immutable across uncertain HTTP outcomes. */
function administrator_report( &$state ) {
 if ( empty( $state['administrator_access_supported'] ) ) { return true; }
 $retry = (int) get_option( 'sunrise_administrator_retry_at', 0 );if ( $retry > time() ) { administrator_queue_report( $retry - time() );return true; }
 if ( ! isset( $state['administrator_sequence'] ) ) { $state['administrator_sequence'] = 0; $state['administrator_cursor'] = max( administrator_last_event(), (int) get_option( 'sunrise_administrator_pruned_through', 0 ) ); }
 update_option( 'sunrise_administrator_monitor_enabled', true, false );
 administrator_prune_events();
 for ( $batch = 0; $batch < 5; $batch++ ) {
  if ( empty( $state['administrator_pending'] ) ) {
   $snapshot = administrator_snapshot(); if ( is_wp_error( $snapshot ) ) { return $snapshot; }
   $cursor = (int) ( $state['administrator_cursor'] ?? 0 ); $rows = administrator_event_rows( $cursor ); $events = array();
   foreach ( $rows as $row ) { $events[] = maybe_unserialize( $row['option_value'] ); $cursor = (int) $row['option_id']; }
   // Finish journal delivery before reconciling the snapshot, so later batches cannot duplicate a grant.
   if ( administrator_event_rows( $cursor, 1 ) ) { $snapshot['complete'] = false; }
   $fingerprint = hash( 'sha256', wp_json_encode( array( $snapshot['users'], $snapshot['complete'] ) ) );
   if ( ! $events && ( $state['administrator_snapshot_hash'] ?? '' ) === $fingerprint && ( $state['administrator_reported_at'] ?? 0 ) > time() - HOUR_IN_SECONDS ) { return true; }
   $state['administrator_pending_hash'] = $fingerprint;
   $state['administrator_pending'] = array_merge( $snapshot, array( 'sequence' => $state['administrator_sequence'] + 1, 'events' => $events, 'events_truncated' => (int) get_option( 'sunrise_administrator_pruned_through', 0 ) > (int) ( $state['administrator_cursor'] ?? 0 ) ) );
   $state['administrator_pending_cursor'] = max( $cursor, (int) get_option( 'sunrise_administrator_pruned_through', 0 ) );
   if ( ! agent_store( $state ) ) { return new \WP_Error( 'sunrise_agent_storage', 'Could not retain administrator report.' ); }
  }
  $result = agent_http( 'agent/administrator-access', $state['administrator_pending'], $state );
  if ( is_wp_error( $result ) ) {
   $error = $result->get_error_data();
   if ( is_array( $error ) && 'administrator_sequence_conflict' === ( $error['remote_code'] ?? '' ) && isset( $error['server_sequence'] ) ) { $state['administrator_sequence'] = $error['server_sequence']; unset( $state['administrator_pending'], $state['administrator_pending_cursor'] ); agent_store( $state ); }
   return $result;
  }
  if ( true !== ( $result['accepted'] ?? false ) ) { return new \WP_Error( 'sunrise_administrator_receipt', 'Administrator report was not acknowledged.' ); }
  $state['administrator_snapshot_hash'] = $state['administrator_pending_hash'] ?? ''; $state['administrator_reported_at'] = time();
  $state['administrator_sequence'] = $state['administrator_pending']['sequence']; $state['administrator_cursor'] = $state['administrator_pending_cursor'];
  unset( $state['administrator_pending'], $state['administrator_pending_cursor'] );
  if ( ! agent_store( $state ) ) { return new \WP_Error( 'sunrise_agent_storage', 'Could not retain administrator receipt.' ); }
  if ( ! administrator_event_rows( $state['administrator_cursor'], 1 ) ) { return true; }
 }
 administrator_queue_report( 60 ); return true;
}
function administrator_report_followup() {
 $retry = (int) get_option( 'sunrise_administrator_retry_at', 0 ); if ( $retry > time() ) { administrator_queue_report( $retry - time() ); return; }
 require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
 if ( ! agent_connection_lock() ) { administrator_queue_report( 60 ); return; }
 $previous = get_current_user_id();
 try {
  if ( is_wp_error( installation_guard() ) ) { return; }
  foreach ( agent_states() as $id => $state ) {
   if ( empty( $state['administrator_access_supported'] ) || ! empty( $state['revoked'] ) || ! agent_owner_valid( $state ) || ! agent_service_matches( $state ) ) { continue; }
   wp_set_current_user( (int) $id ); $result = administrator_report( $state );
   if ( is_wp_error( $result ) ) { $error = $result->get_error_data(); $wait = is_array( $error ) ? max( 60, (int) ( $error['retry_after'] ?? 60 ) ) : 60; update_option( 'sunrise_administrator_retry_at', time() + $wait, false ); administrator_queue_report( $wait ); return; }
  }
  delete_option( 'sunrise_administrator_retry_at' );
 } finally { wp_set_current_user( $previous ); \WP_Upgrader::release_lock( 'sunrise_agent' ); }
}
add_action( 'sunrise_administrator_report', __NAMESPACE__ . '\\administrator_report_followup' );
