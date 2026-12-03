<?php
/** Native WordPress users/hooks on a disposable fixture; every HTTP request is intercepted. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || ! defined( 'SUNRISE_TEST_SITE' ) || ! SUNRISE_TEST_SITE || 'local' !== wp_get_environment_type() || ! current_user_can( 'manage_options' ) ) { throw new RuntimeException( 'Disposable local administrator required.' ); }
$owner = get_current_user_id();$state = Sunrise\agent_state();if ( ! $state || empty( $state['site_id'] ) ) { throw new RuntimeException( 'Seeded local agent fixture required.' ); }
$keys = array( 'sunrise_agents', 'sunrise_administrator_monitor_enabled', 'sunrise_administrator_retry_at', 'sunrise_administrator_pruned_through', 'cron' );$saved = array();foreach ( $keys as $key ) { $saved[ $key ] = get_option( $key, null ); }
$journal = Sunrise\administrator_event_rows( 0, 2000 );$ids = array();$role = 'sunrise_privilege_fixture';$password = wp_generate_password( 24 );$requests = array();$mode = 'ok';
$check = function ( $condition, $message ) { if ( ! $condition ) { throw new RuntimeException( $message ); } WP_CLI::line( 'PASS: ' . $message ); };
$transport = function ( $pre, $args, $url ) use ( &$requests, &$mode, $check, $owner, $password ) {
 $check( false !== strpos( $url, '/v1/agent/administrator-access' ), 'Monitoring sends only administrator metadata, without running updates' );
 $check( get_current_user_id() === $owner, 'Reports run as the enrolled owner' );$body = json_decode( $args['body'], true );$requests[] = $body;
 $check( false === strpos( $args['body'], $password ) && false === strpos( $args['body'], 'user_pass' ) && false === strpos( $args['body'], 'user_email' ), 'Passwords, hashes and email addresses are absent from reports' );
 if ( 'lost' === $mode ) { return new WP_Error( 'fixture_lost_response', 'Fixture response lost' ); }
 if ( 'limited' === $mode ) { return array( 'response' => array( 'code' => 429 ), 'headers' => array( 'retry-after' => '300' ), 'body' => '{"error":{"code":"rate_limited"}}' ); }
 return array( 'response' => array( 'code' => 200 ), 'headers' => array(), 'body' => '{"accepted":true}' );
};
$create = function ( $kind ) use ( &$ids, $password ) { $id = wp_insert_user( array( 'user_login' => 'sunrise_admin_fixture_' . wp_generate_password( 10, false ), 'user_pass' => $password, 'role' => $kind ) );if ( is_wp_error( $id ) ) { throw new RuntimeException( 'Could not create fixture user' ); }$ids[] = $id;return $id; };
$count = function () { return count( Sunrise\administrator_event_rows( 0, 2000 ) ); };
try {
 foreach ( $journal as $row ) { delete_option( $row['option_name'] ); }delete_option( 'sunrise_administrator_monitor_enabled' );delete_option( 'sunrise_administrator_pruned_through' );delete_option( 'sunrise_administrator_retry_at' );wp_clear_scheduled_hook( 'sunrise_administrator_report' );
 add_filter( 'pre_http_request', $transport, PHP_INT_MAX, 3 );
 $existing = $create( 'administrator' );$check( 0 === $count(), 'Existing administrators are not retroactively reported before monitoring starts' );
 $state['administrator_access_supported'] = false;$check( true === Sunrise\administrator_report( $state ) && ! $requests, 'Older Control deployments do not receive unsupported reports' );
 $state['administrator_access_supported'] = true;unset( $state['administrator_sequence'], $state['administrator_cursor'], $state['administrator_pending'], $state['administrator_snapshot_hash'] );Sunrise\agent_store( $state );
 $check( true === Sunrise\administrator_report( $state ), 'Initial baseline is acknowledged' );$first = end( $requests );$check( ! $first['events'] && in_array( $existing, array_column( $first['users'], 'user_id' ), true ), 'Initial snapshot includes existing privileged users without creation events' );
 $subscriber = $create( 'subscriber' );$check( 0 === $count(), 'Ordinary registration does not create an administrator alert' );
 $new_admin = $create( 'administrator' );$check( 1 === $count(), 'New administrator creation produces exactly one event across native hooks' );
 $user = new WP_User( $subscriber );$user->set_role( 'administrator' );$check( 2 === $count(), 'Promoting an existing user produces an event' );$user->set_role( 'subscriber' );$check( 2 === $count(), 'Demotion does not create an administrator alert' );$user->set_role( 'administrator' );$check( 3 === $count(), 'A later re-promotion produces a distinct new event' );
 add_role( $role, 'Sunrise fixture privilege', array( 'read' => true, 'install_plugins' => true ) );$user->set_role( $role );$check( 3 === $count(), 'Changing an already privileged user to an equivalent custom role does not duplicate the alert' );
 $direct = $create( 'subscriber' );$direct_user = new WP_User( $direct );$direct_user->add_cap( 'install_plugins' );$check( 4 === $count(), 'A direct administrator-equivalent capability is detected without an administrator role label' );
 $check( wp_next_scheduled( 'sunrise_administrator_report' ) >= time() + 25, 'Grant hooks schedule a short background report without HTTP in the user request' );
 $events = Sunrise\administrator_event_rows( 0, 100 );foreach ( $events as $row ) { $event = maybe_unserialize( $row['option_value'] );$check( $event['actor']['user_id'] === $owner, 'The initiating administrator is recorded when known' ); }
 $mode = 'lost';$check( is_wp_error( Sunrise\administrator_report( $state ) ), 'Uncertain reporting retains a pending payload' );$pending = $state['administrator_pending'];$cursor = $state['administrator_cursor'];
 $later = $create( 'administrator' );$mode = 'ok';$before = count( $requests );$check( true === Sunrise\administrator_report( $state ), 'A pending report can be retried and remaining changes delivered' );$check( $requests[ $before ] === $pending && $state['administrator_cursor'] > $cursor, 'Retry content stays immutable and cursor advances only after acknowledgements' );
 $before = count( $requests );Sunrise\administrator_report( $state );$check( count( $requests ) === $before, 'Unchanged inventory within an hour adds no HTTP traffic' );
 // Simulate a change bypassing observer hooks using normal WordPress APIs, not raw SQL writes.
 remove_filter( 'update_user_metadata', 'Sunrise\\administrator_before_meta', 1 );remove_action( 'updated_user_meta', 'Sunrise\\administrator_after_meta', 10 );$hidden = $create( 'subscriber' );$before = $count();( new WP_User( $hidden ) )->set_role( 'administrator' );add_filter( 'update_user_metadata', 'Sunrise\\administrator_before_meta', 1, 4 );add_action( 'updated_user_meta', 'Sunrise\\administrator_after_meta', 10, 4 );
 $snapshot = Sunrise\administrator_snapshot();$check( $snapshot['complete'] && in_array( $hidden, array_column( $snapshot['users'], 'user_id' ), true ) && $before === $count(), 'Reconciliation finds privileged users even when normal observer hooks did not run' );
 $mode = 'limited';Sunrise\agent_store( $state );wp_set_current_user( 0 );Sunrise\administrator_report_followup();$check( 0 === get_current_user_id(), 'Background reports restore the anonymous cron identity' );$check( wp_next_scheduled( 'sunrise_administrator_report' ) >= time() + 295, 'Administrator reports honor provider Retry-After' );
 wp_set_current_user( $owner );$at = wp_next_scheduled( 'sunrise_administrator_report' );$create( 'administrator' );$check( wp_next_scheduled( 'sunrise_administrator_report' ) === $at, 'Another grant cannot shorten a reporting cooldown' );
 delete_option( 'sunrise_administrator_retry_at' );wp_clear_scheduled_hook( 'sunrise_administrator_report' );require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';$lock = WP_Upgrader::create_lock( 'sunrise_agent', 120 );$check( $lock, 'Fixture owns the connection writer lock' );$before = count( $requests );Sunrise\administrator_report_followup();$check( count( $requests ) === $before && wp_next_scheduled( 'sunrise_administrator_report' ), 'Busy connection work defers administrator reporting' );WP_Upgrader::release_lock( 'sunrise_agent' );
 $check( array() === Sunrise\administrator_privileges( array( 'subscriber' => true ) ), 'Ordinary roles have no administrator classification' );
 $check( array() === Sunrise\administrator_privileges( array( 'custom' => true, 'install_plugins' => false ), array( 'custom' => array( 'capabilities' => array( 'install_plugins' => true ) ) ) ), 'Explicit capability denial overrides a custom role grant' );
 $mode = 'ok';unset( $state['administrator_pending'], $state['administrator_pending_cursor'] );
 for ( $i = 0; $i < 101; $i++ ) { Sunrise\administrator_record( Sunrise\administrator_user( $new_admin ) ); }
 $before = count( $requests );$check( true === Sunrise\administrator_report( $state ), 'A multi-batch journal is delivered successfully' );
 $check( 100 === count( $requests[ $before ]['events'] ) && ! $requests[ $before ]['complete'] && end( $requests )['complete'], 'Snapshot reconciliation waits until all journal batches are reported' );
 $gone = $create( 'administrator' );require_once ABSPATH . 'wp-admin/includes/user.php';wp_delete_user( $gone );$snapshot = Sunrise\administrator_snapshot();Sunrise\administrator_report( $state );$last = end( $requests );
 $check( ! in_array( $gone, array_column( $snapshot['users'], 'user_id' ), true ) && in_array( $gone, array_column( $last['events'], 'user_id' ), true ), 'A new administrator deleted before the next snapshot still leaves its recorded grant' );
 for ( $i = 0; $i < 1001; $i++ ) { Sunrise\administrator_record( Sunrise\administrator_user( $new_admin ) ); }
 Sunrise\administrator_prune_events();$check( 1000 === $count(), 'The local journal is bounded to 1,000 grants' );
 $event = maybe_unserialize( Sunrise\administrator_event_rows( 0, 1 )[0]['option_value'] );$old = 'sunrise_administrator_event_' . wp_generate_uuid4();$event['occurred_at'] = time() - 31 * DAY_IN_SECONDS;add_option( $old, $event, '', false );Sunrise\administrator_prune_events();$check( false === get_option( $old ), 'Journal samples older than 30 days expire' );
 $before = count( $requests );Sunrise\administrator_report( $state );$check( $requests[ $before ]['events_truncated'] && count( $requests ) - $before <= 5 && wp_next_scheduled( 'sunrise_administrator_report' ), 'Pruned unacknowledged grants flag a coverage gap and remaining batches are scheduled' );
} finally {
 remove_filter( 'pre_http_request', $transport, PHP_INT_MAX );wp_set_current_user( $owner );delete_option( 'sunrise_administrator_monitor_enabled' );foreach ( $ids as $id ) { require_once ABSPATH . 'wp-admin/includes/user.php';wp_delete_user( $id ); }remove_role( $role );
 foreach ( Sunrise\administrator_event_rows( 0, 2000 ) as $row ) { delete_option( $row['option_name'] ); }foreach ( $journal as $row ) { add_option( $row['option_name'], maybe_unserialize( $row['option_value'] ), '', false ); }
 foreach ( $saved as $key => $value ) { if ( null === $value ) { delete_option( $key ); } else { update_option( $key, $value, false ); } }
}
