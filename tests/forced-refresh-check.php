<?php
/** Offline native provider checks on an enrolled disposable local site. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || ! defined( 'SUNRISE_TEST_SITE' ) || ! SUNRISE_TEST_SITE || 'local' !== wp_get_environment_type() || ! current_user_can( 'manage_options' ) ) { WP_CLI::error( 'Disposable local test administrator required.' ); }
require_once ABSPATH . 'wp-admin/includes/plugin.php';
require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
require_once dirname( __DIR__ ) . '/includes/jobs.php';
$state = Sunrise\agent_state(); $states = Sunrise\agent_states();
if ( empty( $state['site_id'] ) ) { WP_CLI::error( 'Enroll this fixture first.' ); }
$last = get_option( 'sunrise_last_refresh', null ); $saved = array();
foreach ( array( 'core', 'plugins', 'themes' ) as $type ) { $saved[ $type ] = get_site_transient( 'update_' . $type ); }
$calls = array(); $mode = 'success'; $native = has_action( 'wp_maybe_auto_update', 'wp_maybe_auto_update' );
$id = 'sunrise-refresh-fixture/provider.php'; $directory = WP_PLUGIN_DIR . '/sunrise-refresh-fixture';
if ( file_exists( $directory ) ) { WP_CLI::error( 'Fixture directory already exists.' ); }
$assert = function ( $ok, $message ) { if ( ! $ok ) { throw new RuntimeException( $message ); } WP_CLI::line( 'PASS: ' . $message ); };
// Some premium providers stamp the shared timestamp even when only their own product was checked.
$stamp = function ( $cache ) { if ( is_object( $cache ) ) { $cache->last_checked = time(); } return $cache; };
$http = function ( $pre, $args, $url ) use ( &$calls, &$mode, $id, $assert ) {
 $path = wp_parse_url( $url, PHP_URL_PATH );
 if ( 'api.wordpress.org' !== wp_parse_url( $url, PHP_URL_HOST ) || ! in_array( $path, array( '/plugins/update-check/1.1/', '/themes/update-check/1.1/' ), true ) ) { return new WP_Error( 'fixture_offline', 'No real HTTP permitted.' ); }
 $calls[] = $path;
 $assert( false === has_action( 'wp_maybe_auto_update', 'wp_maybe_auto_update' ), 'Offer discovery cannot dispatch native automatic installation' );
 if ( 'failure' === $mode ) { return array( 'headers' => array(), 'response' => array( 'code' => 503 ), 'body' => '' ); }
 $body = false !== strpos( $path, '/plugins/' ) ? array( 'plugins' => array( $id => array( 'plugin' => $id, 'new_version' => '999.0.0', 'package' => 'https://example.invalid/fixture.zip' ) ), 'no_update' => array(), 'translations' => array() ) : array( 'themes' => array(), 'no_update' => array(), 'translations' => array() );
 return array( 'headers' => array(), 'response' => array( 'code' => 200 ), 'body' => wp_json_encode( $body ) );
};
add_filter( 'pre_http_request', $http, PHP_INT_MAX, 3 );
add_filter( 'pre_set_site_transient_update_plugins', $stamp, PHP_INT_MAX );
add_filter( 'pre_set_site_transient_update_themes', $stamp, PHP_INT_MAX );
try {
 wp_mkdir_p( $directory ); file_put_contents( $directory . '/provider.php', "<?php\n/* Plugin Name: Sunrise refresh fixture\nVersion: 1.0 */\n" ); wp_clean_plugins_cache( false );
 $state['update_jobs'] = true; Sunrise\agent_store( $state );
 $cache = (object) array( 'last_checked' => time(), 'checked' => array(), 'response' => array(), 'no_update' => array() );
 foreach ( get_plugins() as $file => $plugin ) { $cache->checked[ $file ] = $plugin['Version']; $cache->no_update[ $file ] = (object) array( 'new_version' => $plugin['Version'] ); }
 set_site_transient( 'update_plugins', $cache );
 $themes = (object) array( 'last_checked' => time(), 'checked' => array(), 'response' => array(), 'no_update' => array() );
 foreach ( wp_get_themes() as $slug => $theme ) { $themes->checked[ $slug ] = $theme->get( 'Version' ); }
 set_site_transient( 'update_themes', $themes );
 delete_option( 'sunrise_last_refresh' );
 $request = array( 'id' => wp_generate_uuid4(), 'expires_at' => time() + 60 );
 $assert( Sunrise\agent_refresh_inventory( $request, $state ), 'The central refresh request executes' );
 $assert( in_array( '/plugins/update-check/1.1/', $calls, true ) && in_array( '/themes/update-check/1.1/', $calls, true ), 'Native plugin and theme requests run despite provider-rewritten fresh timestamps' );
 $items = array_values( array_filter( Sunrise\agent_inventory(), function ( $item ) use ( $id ) { return $id === $item['installed_id']; } ) );
 $assert( true === $items[0]['update_available'] && '999.0.0' === $items[0]['offered_version'], 'The next inventory reports the newly discovered native offer' );
 $before = count( $calls ); $request['id'] = wp_generate_uuid4();
 Sunrise\agent_refresh_inventory( $request, $state );
 $assert( 'refresh_throttled' === $state['refresh_result']['code'] && count( $calls ) === $before, 'The shared five-minute cooldown still prevents repeated provider calls' );
 $mode = 'failure'; delete_option( 'sunrise_last_refresh' ); $request['id'] = wp_generate_uuid4();
 Sunrise\agent_refresh_inventory( $request, $state );
 $assert( 'refresh_attempted' === $state['refresh_result']['code'] && isset( get_site_transient( 'update_plugins' )->response[ $id ] ), 'Provider failure stays attempted and preserves the previous offer' );
 $assert( $native === has_action( 'wp_maybe_auto_update', 'wp_maybe_auto_update' ), 'The native automatic-update callback is restored' );
} finally {
 remove_filter( 'pre_http_request', $http, PHP_INT_MAX );
 remove_filter( 'pre_set_site_transient_update_plugins', $stamp, PHP_INT_MAX );
 remove_filter( 'pre_set_site_transient_update_themes', $stamp, PHP_INT_MAX );
 Sunrise\agent_store_states( $states );
 null === $last ? delete_option( 'sunrise_last_refresh' ) : update_option( 'sunrise_last_refresh', $last, false );
 foreach ( $saved as $type => $value ) { false === $value ? delete_site_transient( 'update_' . $type ) : set_site_transient( 'update_' . $type, $value ); }
 if ( is_file( $directory . '/provider.php' ) ) { unlink( $directory . '/provider.php' ); rmdir( $directory ); } wp_clean_plugins_cache( false );
}
